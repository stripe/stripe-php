<?php

namespace Stripe\HttpClient;

use Stripe\ApiRequestor;
use Stripe\Exception;
use Stripe\Stripe;
use Stripe\Util;

// @codingStandardsIgnoreStart
// PSR2 requires all constants be upper case. Sadly, the CURL_SSLVERSION
// constants do not abide by those rules.

// Note the values come from their position in the enums that
// defines them in cURL's source code.

// Available since PHP 5.5.19 and 5.6.3
if (!\defined('CURL_SSLVERSION_TLSv1_2')) {
    \define('CURL_SSLVERSION_TLSv1_2', 6);
}
// @codingStandardsIgnoreEnd

// Available since PHP 7.0.7 and cURL 7.47.0
if (!\defined('CURL_HTTP_VERSION_2TLS')) {
    \define('CURL_HTTP_VERSION_2TLS', 4);
}

class CurlClient implements ClientInterface, StreamingClientInterface
{
    protected static $instance;

    public static function instance()
    {
        if (!static::$instance) {
            static::$instance = new static();
        }

        return static::$instance;
    }

    protected $defaultOptions;

    /** @var Util\RandomGenerator */
    protected $randomGenerator;

    protected $userAgentInfo;

    protected $enablePersistentConnections = true;

    protected $enableHttp2;

    protected $curlHandle;

    protected $requestStatusCallback;

    /**
     * CurlClient constructor.
     *
     * Pass in a callable to $defaultOptions that returns an array of CURLOPT_* values to start
     * off a request with, or an flat array with the same format used by curl_setopt_array() to
     * provide a static set of options. Note that many options are overridden later in the request
     * call, including timeouts, which can be set via setTimeout() and setConnectTimeout().
     *
     * Note that request() will silently ignore a non-callable, non-array $defaultOptions, and will
     * throw an exception if $defaultOptions returns a non-array value.
     *
     * @param null|array|callable $defaultOptions
     * @param null|Util\RandomGenerator $randomGenerator
     */
    public function __construct($defaultOptions = null, $randomGenerator = null)
    {
        $this->defaultOptions = $defaultOptions;
        $this->randomGenerator = $randomGenerator ?: new Util\RandomGenerator();
        $this->initUserAgentInfo();

        $this->enableHttp2 = $this->canSafelyUseHttp2();
    }

    public function __destruct()
    {
        $this->closeCurlHandle();
    }

    public function initUserAgentInfo()
    {
        $curlVersion = \curl_version();
        $this->userAgentInfo = [
            'httplib' => 'curl ' . $curlVersion['version'],
            'ssllib' => $curlVersion['ssl_version'],
        ];
    }

    public function getDefaultOptions()
    {
        return $this->defaultOptions;
    }

    public function getUserAgentInfo()
    {
        return $this->userAgentInfo;
    }

    /**
     * @return bool
     */
    public function getEnablePersistentConnections()
    {
        return $this->enablePersistentConnections;
    }

    /**
     * @param bool $enable
     */
    public function setEnablePersistentConnections($enable)
    {
        $this->enablePersistentConnections = $enable;
    }

    /**
     * @return bool
     */
    public function getEnableHttp2()
    {
        return $this->enableHttp2;
    }

    /**
     * @param bool $enable
     */
    public function setEnableHttp2($enable)
    {
        $this->enableHttp2 = $enable;
    }

    /**
     * @return null|callable
     */
    public function getRequestStatusCallback()
    {
        return $this->requestStatusCallback;
    }

    /**
     * Sets a callback that is called after each request. The callback will
     * receive the following parameters:
     * <ol>
     *   <li>string $rbody The response body</li>
     *   <li>integer $rcode The response status code</li>
     *   <li>\Stripe\Util\CaseInsensitiveArray $rheaders The response headers</li>
     *   <li>integer $errno The curl error number</li>
     *   <li>string|null $message The curl error message</li>
     *   <li>boolean $shouldRetry Whether the request will be retried</li>
     *   <li>integer $numRetries The number of the retry attempt</li>
     * </ol>.
     *
     * @param null|callable $requestStatusCallback
     */
    public function setRequestStatusCallback($requestStatusCallback)
    {
        $this->requestStatusCallback = $requestStatusCallback;
    }

    // USER DEFINED TIMEOUTS

    const DEFAULT_TIMEOUT = 80;
    const DEFAULT_CONNECT_TIMEOUT = 30;

    private $timeout = self::DEFAULT_TIMEOUT;
    private $connectTimeout = self::DEFAULT_CONNECT_TIMEOUT;

    public function setTimeout($seconds)
    {
        $this->timeout = (int) \max($seconds, 0);

        return $this;
    }

    public function setConnectTimeout($seconds)
    {
        $this->connectTimeout = (int) \max($seconds, 0);

        return $this;
    }

    public function getTimeout()
    {
        return $this->timeout;
    }

    public function getConnectTimeout()
    {
        return $this->connectTimeout;
    }

    // END OF USER DEFINED TIMEOUTS

    /**
     * @param 'delete'|'get'|'post' $method
     * @param string $absUrl
     * @param array $params
     * @param bool $hasFile
     * @param 'v1'|'v2' $apiMode
     */
    private function constructUrlAndBody($method, $absUrl, $params, $hasFile, $apiMode)
    {
        // For V2 POST bodies, preserve null values so they serialize to JSON
        // null (the V2 mechanism for clearing fields / metadata keys).
        // For all other cases (V1, GET/DELETE query params), strip nulls as
        // before — null values become empty strings in query params which
        // causes server errors.
        $serializeNull = ('post' === $method && 'v2' === $apiMode);
        $params = Util\Util::objectsToIds($params, $serializeNull);
        if ('post' === $method) {
            $absUrl = Util\Util::utf8($absUrl);
            if ($hasFile) {
                return [$absUrl, $params];
            }
            if ('v2' === $apiMode) {
                if (\is_array($params) && 0 === \count($params)) {
                    // Send a request with empty body if we have no params set
                    // Setting the second parameter as null prevents the CURLOPT_POSTFIELDS
                    // from being set with the '[]', which is result of `json_encode([]).
                    return [$absUrl, null];
                }

                $body = \json_encode(ApiRequestor::forExternalClientParams($params));

                return [
                    $absUrl,
                    ($params['client_secret'] ?? null) instanceof Util\Secret ? Util\Secret::protect($body) : $body,
                ];
            }

            return [$absUrl, self::encodeParameters($params)];
        }
        if ($hasFile) {
            throw new Exception\UnexpectedValueException("Unexpected. {$method} methods don't support file attachments");
        }
        if (0 === \count($params)) {
            return [Util\Util::utf8($absUrl), null];
        }
        $encoded = Util\Secret::unwrap(self::encodeParameters($params, $apiMode));

        $absUrl = "{$absUrl}?{$encoded}";
        $absUrl = Util\Util::utf8($absUrl);

        return [$absUrl, null];
    }

    /**
     * @param array $params
     * @param 'v1'|'v2' $apiMode
     *
     * @return string|Util\Secret
     */
    private static function encodeParameters($params, $apiMode = 'v1')
    {
        if (!($params['client_secret'] ?? null) instanceof Util\Secret) {
            return Util\Util::encodeParameters($params, $apiMode);
        }

        $pieces = [];
        foreach (Util\Util::flattenParams($params, null, $apiMode) as [$key, $value]) {
            if ($value instanceof Util\Secret) {
                // Match Util::urlEncode without forwarding the plaintext to another SDK frame.
                $encoded = \str_replace(['%5B', '%5D'], ['[', ']'], \urlencode($value->reveal()));
            } else {
                $encoded = Util\Util::urlEncode($value);
            }
            $pieces[] = Util\Util::urlEncode($key) . '=' . $encoded;
        }

        return new Util\Secret(\implode('&', $pieces));
    }

    private static function protectHeaders(
        #[\SensitiveParameter]
        $headers
    ) {
        if (\is_array($headers)) {
            foreach ($headers as $key => $line) {
                if (\is_string($line) && 0 === \strncasecmp($line, 'Authorization:', \strlen('Authorization:'))) {
                    $headers = \array_replace($headers, [$key => new Util\Secret($line)]);
                }
            }
        }

        return $headers;
    }

    private static function protectCurlOptions(
        #[\SensitiveParameter]
        $opts
    ) {
        if (\is_array($opts) && \array_key_exists(\CURLOPT_HTTPHEADER, $opts)) {
            $opts = \array_replace($opts, [\CURLOPT_HTTPHEADER => self::protectHeaders($opts[\CURLOPT_HTTPHEADER])]);
        }
        $body = $opts[\CURLOPT_POSTFIELDS] ?? null;
        if (\is_array($body)) {
            $opts = \array_replace($opts, [\CURLOPT_POSTFIELDS => ApiRequestor::protectOAuthParams('/oauth/token', $body)]);
        } elseif (\is_string($body) && 1 === \preg_match('/(?:\A|&)client_secret=/', $body)) {
            $opts = \array_replace($opts, [\CURLOPT_POSTFIELDS => new Util\Secret($body)]);
        }

        return $opts;
    }

    private static function forExternalCurlOptions($opts)
    {
        if (\is_array($opts[\CURLOPT_HTTPHEADER] ?? null)) {
            $opts = \array_replace($opts, [
                \CURLOPT_HTTPHEADER => \array_map([Util\Secret::class, 'unwrap'], $opts[\CURLOPT_HTTPHEADER]),
            ]);
        }
        $body = $opts[\CURLOPT_POSTFIELDS] ?? null;
        if ($body instanceof Util\Secret) {
            $opts = \array_replace($opts, [\CURLOPT_POSTFIELDS => $body->reveal()]);
        } elseif (\is_array($body)) {
            $opts = \array_replace($opts, [\CURLOPT_POSTFIELDS => ApiRequestor::forExternalClientParams($body)]);
        }

        return $opts;
    }

    private function calculateDefaultOptions($method, $absUrl, $headers, $params, $hasFile)
    {
        if (\is_callable($this->defaultOptions)) { // call defaultOptions callback, set options to return value
            $ret = \call_user_func_array($this->defaultOptions, [
                $method,
                $absUrl,
                \is_array($headers) ? \array_map([Util\Secret::class, 'unwrap'], $headers) : $headers,
                ApiRequestor::forExternalClientParams($params),
                $hasFile,
            ]);
            if (!\is_array($ret)) {
                throw new Exception\UnexpectedValueException('Non-array value returned by defaultOptions CurlClient callback');
            }

            return self::protectCurlOptions($ret);
        }
        if (\is_array($this->defaultOptions)) { // set default curlopts from array
            return self::protectCurlOptions($this->defaultOptions);
        }

        return [];
    }

    private function getMaxNetworkRetries($maxNetworkRetries)
    {
        return null === $maxNetworkRetries
            ? Stripe::getMaxNetworkRetries()
            : $maxNetworkRetries;
    }

    private function constructCurlOptions($method, $absUrl, $headers, $body, $opts, $apiMode, $maxNetworkRetries)
    {
        if ('get' === $method) {
            $opts[\CURLOPT_HTTPGET] = 1;
        } elseif ('post' === $method) {
            $opts[\CURLOPT_POST] = 1;
        } elseif ('delete' === $method) {
            $opts[\CURLOPT_CUSTOMREQUEST] = 'DELETE';
        } else {
            throw new Exception\UnexpectedValueException("Unrecognized method {$method}");
        }

        if ($body) {
            $opts[\CURLOPT_POSTFIELDS] = $body;
        }
        // inspired by https://github.com/stripe/stripe-php/issues/1817#issuecomment-2670463182
        elseif (isset($opts[\CURLOPT_POST]) && 1 === $opts[\CURLOPT_POST]) {
            $opts[\CURLOPT_POSTFIELDS] = '';
        }

        // this is a little verbose, but makes v1 vs v2 behavior really clear
        if (!$this->hasHeader($headers, 'Idempotency-Key')) {
            // all v2 requests should have an IK
            if ('v2' === $apiMode) {
                if ('post' === $method || 'delete' === $method) {
                    $headers[] = 'Idempotency-Key: ' . $this->randomGenerator->uuid();
                }
            } else {
                // v1 requests should keep old behavior for consistency
                if ('post' === $method && $this->getMaxNetworkRetries($maxNetworkRetries) > 0) {
                    $headers[] = 'Idempotency-Key: ' . $this->randomGenerator->uuid();
                }
            }
        }

        // By default for large request body sizes (> 1024 bytes), cURL will
        // send a request without a body and with a `Expect: 100-continue`
        // header, which gives the server a chance to respond with an error
        // status code in cases where one can be determined right away (say
        // on an authentication problem for example), and saves the "large"
        // request body from being ever sent.
        //
        // Unfortunately, the bindings don't currently correctly handle the
        // success case (in which the server sends back a 100 CONTINUE), so
        // we'll error under that condition. To compensate for that problem
        // for the time being, override cURL's behavior by simply always
        // sending an empty `Expect:` header.
        $headers[] = 'Expect: ';

        $opts[\CURLOPT_URL] = $absUrl;
        $opts[\CURLOPT_RETURNTRANSFER] = true;
        $opts[\CURLOPT_CONNECTTIMEOUT] = $this->connectTimeout;
        $opts[\CURLOPT_TIMEOUT] = $this->timeout;
        $opts[\CURLOPT_HTTPHEADER] = $headers;
        $opts[\CURLOPT_CAINFO] = Stripe::getCABundlePath();
        if (!Stripe::getVerifySslCerts()) {
            $opts[\CURLOPT_SSL_VERIFYPEER] = false;
        }

        if (!isset($opts[\CURLOPT_HTTP_VERSION]) && $this->getEnableHttp2()) {
            // For HTTPS requests, enable HTTP/2, if supported
            $opts[\CURLOPT_HTTP_VERSION] = \CURL_HTTP_VERSION_2TLS;
        }

        return $opts;
    }

    /**
     * @param 'delete'|'get'|'post' $method
     * @param string $absUrl
     * @param array $headers
     * @param array $params
     * @param bool $hasFile
     * @param 'v1'|'v2' $apiMode
     * @param null|int $maxNetworkRetries
     */
    private function constructRequest($method, $absUrl, $headers, $params, $hasFile, $apiMode, $maxNetworkRetries)
    {
        $method = \strtolower($method);

        $opts = $this->calculateDefaultOptions($method, $absUrl, $headers, $params, $hasFile);
        list($absUrl, $body) = $this->constructUrlAndBody($method, $absUrl, $params, $hasFile, $apiMode);
        $opts = $this->constructCurlOptions($method, $absUrl, $headers, $body, $opts, $apiMode, $maxNetworkRetries);

        return [$opts, $absUrl];
    }

    /**
     * @param 'delete'|'get'|'post' $method
     * @param string $absUrl
     * @param array $headers
     * @param array $params
     * @param bool $hasFile
     * @param 'v1'|'v2' $apiMode
     * @param null|int $maxNetworkRetries
     */
    public function request(
        $method,
        $absUrl,
        #[\SensitiveParameter]
        $headers,
        #[\SensitiveParameter]
        $params,
        $hasFile,
        $apiMode = 'v1',
        $maxNetworkRetries = null
    ) {
        $headers = self::protectHeaders($headers);
        $params = ApiRequestor::protectOAuthParams($absUrl, $params);
        list($opts, $absUrl) = $this->constructRequest($method, $absUrl, $headers, $params, $hasFile, $apiMode, $maxNetworkRetries);

        return $this->executeRequestWithRetries(
            self::class === static::class ? $opts : self::forExternalCurlOptions($opts),
            $absUrl,
            $maxNetworkRetries
        );
    }

    /**
     * @param 'delete'|'get'|'post' $method
     * @param string $absUrl
     * @param array $headers
     * @param array $params
     * @param bool $hasFile
     * @param callable $readBodyChunk
     * @param 'v1'|'v2' $apiMode
     * @param null|int $maxNetworkRetries
     */
    public function requestStream(
        $method,
        $absUrl,
        #[\SensitiveParameter]
        $headers,
        #[\SensitiveParameter]
        $params,
        $hasFile,
        $readBodyChunk,
        $apiMode = 'v1',
        $maxNetworkRetries = null
    ) {
        $headers = self::protectHeaders($headers);
        $params = ApiRequestor::protectOAuthParams($absUrl, $params);
        list($opts, $absUrl) = $this->constructRequest($method, $absUrl, $headers, $params, $hasFile, $apiMode, $maxNetworkRetries);
        $opts[\CURLOPT_RETURNTRANSFER] = false;

        return $this->executeStreamingRequestWithRetries(
            self::class === static::class ? $opts : self::forExternalCurlOptions($opts),
            $absUrl,
            $readBodyChunk,
            $maxNetworkRetries
        );
    }

    /**
     * Curl permits sending \CURLOPT_HEADERFUNCTION, which is called with lines
     * from the header and \CURLOPT_WRITEFUNCTION, which is called with bytes
     * from the body. You usually want to handle the body differently depending
     * on what was in the header.
     *
     * This function makes it easier to specify different callbacks depending
     * on the contents of the heeder. After the header has been completely read
     * and the body begins to stream, it will call $determineWriteCallback with
     * the array of headers. $determineWriteCallback should, based on the
     * headers it receives, return a "writeCallback" that describes what to do
     * with the incoming HTTP response body.
     *
     * @param array $opts
     * @param callable $determineWriteCallback
     *
     * @return array
     */
    private function useHeadersToDetermineWriteCallback($opts, $determineWriteCallback)
    {
        $rheaders = new Util\CaseInsensitiveArray();
        $headerCallback = static function ($curl, $header_line) use (&$rheaders) {
            return self::parseLineIntoHeaderArray($header_line, $rheaders);
        };

        $writeCallback = null;
        $writeCallbackWrapper = static function ($curl, $data) use (&$writeCallback, &$rheaders, &$determineWriteCallback) {
            if (null === $writeCallback) {
                $writeCallback = \call_user_func_array($determineWriteCallback, [$rheaders]);
            }

            return \call_user_func_array($writeCallback, [$curl, $data]);
        };

        return [$headerCallback, $writeCallbackWrapper];
    }

    private static function parseLineIntoHeaderArray($line, &$headers)
    {
        if (false === \strpos($line, ':')) {
            return \strlen($line);
        }
        list($key, $value) = \explode(':', \trim($line), 2);
        $headers[\trim($key)] = \trim($value);

        return \strlen($line);
    }

    /**
     * Like `executeRequestWithRetries` except:
     *   1. Does not buffer the body of a successful (status code < 300)
     *      response into memory -- instead, calls the caller-provided
     *      $readBodyChunk with each chunk of incoming data.
     *   2. Does not retry if a network error occurs while streaming the
     *      body of a successful response.
     *
     * @param array $opts cURL options
     * @param string $absUrl
     * @param callable $readBodyChunk
     * @param null|int $maxNetworkRetries
     *
     * @return array
     */
    public function executeStreamingRequestWithRetries(
        #[\SensitiveParameter]
        $opts,
        $absUrl,
        $readBodyChunk,
        $maxNetworkRetries = null
    ) {
        $opts = self::protectCurlOptions($opts);
        /** @var bool */
        $shouldRetry = false;
        /** @var int */
        $numRetries = 0;

        // Will contain the bytes of the body of the last request
        // if it was not successful and should not be retries
        /** @var null|string */
        $rbody = null;

        // Status code of the last request
        /** @var null|bool */
        $rcode = null;

        // Array of headers from the last request
        /** @var null|array */
        $lastRHeaders = null;

        $errno = null;
        $message = null;

        $determineWriteCallback = function ($rheaders) use (&$readBodyChunk, &$shouldRetry, &$rbody, &$numRetries, &$rcode, &$lastRHeaders, &$errno, &$maxNetworkRetries) {
            $lastRHeaders = $rheaders;
            $errno = \curl_errno($this->curlHandle);

            $rcode = \curl_getinfo($this->curlHandle, \CURLINFO_HTTP_CODE);

            // Send the bytes from the body of a successful request to the caller-provided $readBodyChunk.
            if ($rcode < 300) {
                $rbody = null;

                return static function ($curl, $data) use (&$readBodyChunk) {
                    // Don't expose the $curl handle to the user, and don't require them to
                    // return the length of $data.
                    \call_user_func_array($readBodyChunk, [$data]);

                    return \strlen($data);
                };
            }

            $shouldRetry = $this->shouldRetry($errno, $rcode, $rheaders, $numRetries, $maxNetworkRetries);

            // Discard the body from an unsuccessful request that should be retried.
            if ($shouldRetry) {
                return static function ($curl, $data) {
                    return \strlen($data);
                };
            } else {
                // Otherwise, buffer the body into $rbody. It will need to be parsed to determine
                // which exception to throw to the user.
                $rbody = '';

                return static function ($curl, $data) use (&$rbody) {
                    $rbody .= $data;

                    return \strlen($data);
                };
            }
        };

        while (true) {
            list($headerCallback, $writeCallback) = $this->useHeadersToDetermineWriteCallback($opts, $determineWriteCallback);
            $opts[\CURLOPT_HEADERFUNCTION] = $headerCallback;
            $opts[\CURLOPT_WRITEFUNCTION] = $writeCallback;

            $shouldRetry = false;
            $rbody = null;
            $this->resetCurlHandle();
            \curl_setopt_array($this->curlHandle, self::forExternalCurlOptions($opts));
            $result = \curl_exec($this->curlHandle);
            $errno = \curl_errno($this->curlHandle);
            if (0 !== $errno) {
                $message = \curl_error($this->curlHandle);
            }
            if (!$this->getEnablePersistentConnections()) {
                $this->closeCurlHandle();
            }

            if (\is_callable($this->getRequestStatusCallback())) {
                \call_user_func_array(
                    $this->getRequestStatusCallback(),
                    [$rbody, $rcode, $lastRHeaders, $errno, $message, $shouldRetry, $numRetries]
                );
            }

            if ($shouldRetry) {
                ++$numRetries;
                $sleepSeconds = $this->sleepTime($numRetries);
                \usleep((int) ($sleepSeconds * 1000000));
            } else {
                break;
            }
        }

        if (0 !== $errno) {
            $this->handleCurlError($absUrl, $errno, $message, $numRetries);
        }

        return [$rbody, $rcode, $lastRHeaders, $numRetries];
    }

    /**
     * @param array $opts cURL options
     * @param string $absUrl
     * @param null|int $maxNetworkRetries
     */
    public function executeRequestWithRetries(
        #[\SensitiveParameter]
        $opts,
        $absUrl,
        $maxNetworkRetries = null
    ) {
        $opts = self::protectCurlOptions($opts);
        $numRetries = 0;

        while (true) {
            $rcode = 0;
            $errno = 0;
            $message = null;

            // Create a callback to capture HTTP headers for the response
            $rheaders = new Util\CaseInsensitiveArray();
            $headerCallback = static function ($curl, $header_line) use (&$rheaders) {
                return CurlClient::parseLineIntoHeaderArray($header_line, $rheaders);
            };
            $opts[\CURLOPT_HEADERFUNCTION] = $headerCallback;

            $this->resetCurlHandle();
            \curl_setopt_array($this->curlHandle, self::forExternalCurlOptions($opts));
            $rbody = \curl_exec($this->curlHandle);

            if (false === $rbody) {
                $errno = \curl_errno($this->curlHandle);
                $message = \curl_error($this->curlHandle);
            } else {
                $rcode = \curl_getinfo($this->curlHandle, \CURLINFO_HTTP_CODE);
            }
            if (!$this->getEnablePersistentConnections()) {
                $this->closeCurlHandle();
            }

            $shouldRetry = $this->shouldRetry($errno, $rcode, $rheaders, $numRetries, $maxNetworkRetries);

            if (\is_callable($this->getRequestStatusCallback())) {
                \call_user_func_array(
                    $this->getRequestStatusCallback(),
                    [$rbody, $rcode, $rheaders, $errno, $message, $shouldRetry, $numRetries]
                );
            }

            if ($shouldRetry) {
                ++$numRetries;
                $sleepSeconds = $this->sleepTime($numRetries);
                \usleep((int) ($sleepSeconds * 1000000));
            } else {
                break;
            }
        }

        if (false === $rbody) {
            $this->handleCurlError($absUrl, $errno, $message, $numRetries);
        }

        return [$rbody, $rcode, $rheaders, $numRetries];
    }

    /**
     * @param string $url
     * @param int $errno
     * @param string $message
     * @param int $numRetries
     *
     * @throws Exception\ApiConnectionException
     */
    private function handleCurlError($url, $errno, $message, $numRetries)
    {
        switch ($errno) {
            case \CURLE_COULDNT_CONNECT:
            case \CURLE_COULDNT_RESOLVE_HOST:
            case \CURLE_OPERATION_TIMEOUTED:
                $msg = "Could not connect to Stripe ({$url}).  Please check your "
                    . 'internet connection and try again.  If this problem persists, '
                    . "you should check Stripe's service status at "
                    . 'https://twitter.com/stripestatus, or';

                break;

            case \CURLE_SSL_CACERT:
            case \CURLE_SSL_PEER_CERTIFICATE:
                $msg = "Could not verify Stripe's SSL certificate.  Please make sure "
                    . 'that your network is not intercepting certificates.  '
                    . "(Try going to {$url} in your browser.)  "
                    . 'If this problem persists,';

                break;

            default:
                $msg = 'Unexpected error communicating with Stripe.  '
                    . 'If this problem persists,';
        }
        $msg .= ' let us know at support@stripe.com.';

        $msg .= "\n\n(Network error [errno {$errno}]: {$message})";

        if ($numRetries > 0) {
            $msg .= "\n\nRequest was retried {$numRetries} times.";
        }

        $exception = new Exception\ApiConnectionException($msg);
        $exception->setTimeout(\CURLE_OPERATION_TIMEOUTED === $errno);
        $exception->setRetryCount($numRetries);

        throw $exception;
    }

    /**
     * Checks if an error is a problem that we should retry on. This includes both
     * socket errors that may represent an intermittent problem and some special
     * HTTP statuses.
     *
     * @param int $errno
     * @param int $rcode
     * @param array|Util\CaseInsensitiveArray $rheaders
     * @param int $numRetries
     * @param null|int $maxNetworkRetries
     *
     * @return bool
     */
    private function shouldRetry($errno, $rcode, $rheaders, $numRetries, $maxNetworkRetries)
    {
        if ($numRetries >= $this->getMaxNetworkRetries($maxNetworkRetries)) {
            return false;
        }

        // Retry on timeout-related problems (either on open or read).
        if (\CURLE_OPERATION_TIMEOUTED === $errno) {
            return true;
        }

        // Destination refused the connection, the connection was reset, or a
        // variety of other connection failures. This could occur from a single
        // saturated server, so retry in case it's intermittent.
        if (\CURLE_COULDNT_CONNECT === $errno) {
            return true;
        }

        // The API may ask us not to retry (eg; if doing so would be a no-op)
        // or advise us to retry (eg; in cases of lock timeouts); we defer to that.
        if (isset($rheaders['stripe-should-retry'])) {
            if ('false' === $rheaders['stripe-should-retry']) {
                return false;
            }
            if ('true' === $rheaders['stripe-should-retry']) {
                return true;
            }
        }

        // 409 Conflict
        if (409 === $rcode) {
            return true;
        }

        // Retry on 500, 503, and other internal errors.
        //
        // Note that we expect the stripe-should-retry header to be false
        // in most cases when a 500 is returned, since our idempotency framework
        // would typically replay it anyway.
        if ($rcode >= 500) {
            return true;
        }

        return false;
    }

    /**
     * Provides the number of seconds to wait before retrying a request.
     *
     * @param int $numRetries
     *
     * @return int
     */
    private function sleepTime($numRetries)
    {
        // Apply exponential backoff with $initialNetworkRetryDelay on the
        // number of $numRetries so far as inputs. Do not allow the number to exceed
        // $maxNetworkRetryDelay.
        $sleepSeconds = \min(
            Stripe::getInitialNetworkRetryDelay() * 1.0 * 2 ** ($numRetries - 1),
            Stripe::getMaxNetworkRetryDelay()
        );

        // Apply some jitter by randomizing the value in the range of
        // ($sleepSeconds / 2) to ($sleepSeconds).
        // But never sleep less than the base sleep seconds.
        return \max(Stripe::getInitialNetworkRetryDelay(), $sleepSeconds * 0.5 * (1 + $this->randomGenerator->randFloat()));
    }

    /**
     * Initializes the curl handle. If already initialized, the handle is closed first.
     */
    private function initCurlHandle()
    {
        $this->closeCurlHandle();
        $this->curlHandle = \curl_init();
    }

    /**
     * Closes the curl handle if initialized. Do nothing if already closed.
     */
    private function closeCurlHandle()
    {
        if (null !== $this->curlHandle) {
            if (PHP_VERSION_ID < 80000) {
                \curl_close($this->curlHandle);
            }
            $this->curlHandle = null;
        }
    }

    /**
     * Resets the curl handle. If the handle is not already initialized, or if persistent
     * connections are disabled, the handle is reinitialized instead.
     */
    private function resetCurlHandle()
    {
        if (null !== $this->curlHandle && $this->getEnablePersistentConnections()) {
            \curl_reset($this->curlHandle);
        } else {
            $this->initCurlHandle();
        }
    }

    /**
     * Indicates whether it is safe to use HTTP/2 or not.
     *
     * @return bool
     */
    private function canSafelyUseHttp2()
    {
        // Versions of curl older than 7.60.0 don't respect GOAWAY frames
        // (cf. https://github.com/curl/curl/issues/2416), which Stripe use.
        $curlVersion = \curl_version()['version'];

        return \version_compare($curlVersion, '7.60.0') >= 0;
    }

    /**
     * Checks if a list of headers contains a specific header name.
     *
     * @param (string|Util\Secret)[] $headers
     * @param string $name
     *
     * @return bool
     */
    private function hasHeader($headers, $name)
    {
        foreach ($headers as $header) {
            if (0 === \strncasecmp(Util\Secret::unwrap($header), "{$name}: ", \strlen($name) + 2)) {
                return true;
            }
        }

        return false;
    }
}
