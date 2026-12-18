<?php

namespace Stripe;

use Stripe\Util\RequestOptions;
use Stripe\Util\Secret;
use Stripe\Util\Util;
use Stripe\V2\Core\EventNotification;

class BaseStripeClient implements StripeClientInterface, StripeStreamingClientInterface
{
    /** @var string default base URL for Stripe's API */
    const DEFAULT_API_BASE = 'https://api.stripe.com';

    /** @var string default base URL for Stripe's OAuth API */
    const DEFAULT_CONNECT_BASE = 'https://connect.stripe.com';

    /** @var string default base URL for Stripe's Files API */
    const DEFAULT_FILES_BASE = 'https://files.stripe.com';

    /** @var string default base URL for Stripe's Meter Events API */
    const DEFAULT_METER_EVENTS_BASE = 'https://meter-events.stripe.com';

    /** @var array<string, null|int|string> */
    const DEFAULT_CONFIG = [
        'api_key' => null,
        'app_info' => null,
        'client_id' => null,
        'stripe_account' => null,
        'stripe_context' => null,
        'stripe_version' => \Stripe\Util\ApiVersion::CURRENT,
        'api_base' => self::DEFAULT_API_BASE,
        'connect_base' => self::DEFAULT_CONNECT_BASE,
        'files_base' => self::DEFAULT_FILES_BASE,
        'meter_events_base' => self::DEFAULT_METER_EVENTS_BASE,
        // inherit from global
        'max_network_retries' => null,
    ];

    /** @var array<string, mixed> */
    private $config;

    /** @var RequestOptions */
    private $defaultOpts;

    /** @var null|string */
    private $sdkNamespace;

    /**
     * Initializes a new instance of the {@link BaseStripeClient} class.
     *
     * The constructor takes a single argument. The argument can be a string, in which case it
     * should be the API key. It can also be an array with various configuration settings.
     *
     * Configuration settings include the following options:
     *
     * - api_key (null|string): the Stripe API key, to be used in regular API requests.
     * - app_info (null|array): information to identify a plugin that integrates Stripe using this library.
     *                          Expects: array{name: string, version?: string, url?: string, partner_id?: string}
     * - client_id (null|string): the Stripe client ID, to be used in OAuth requests.
     * - stripe_account (null|string): a Stripe account ID. If set, all requests sent by the client
     *   will automatically use the {@code Stripe-Account} header with that account ID.
     * - stripe_context (null|string|\Stripe\StripeContext): a Stripe account or compartment ID. If set, all requests sent by the client
     *   will automatically use the {@code Stripe-Context} header with that ID.
     * - stripe_version (null|string): a Stripe API version. If set, all requests sent by the client
     *   will include the {@code Stripe-Version} header with that API version.
     * - max_network_retries (null|int): the number of times this client should retry API failures; defaults to 0.
     *
     * The following configuration settings are also available, though setting these should rarely be necessary
     * (only useful if you want to send requests to a mock server like stripe-mock):
     *
     * - api_base (string): the base URL for regular API requests. Defaults to
     *   {@link DEFAULT_API_BASE}.
     * - connect_base (string): the base URL for OAuth requests. Defaults to
     *   {@link DEFAULT_CONNECT_BASE}.
     * - files_base (string): the base URL for file creation requests. Defaults to
     *   {@link DEFAULT_FILES_BASE}.
     * - meter_events_base (string): the base URL for high throughput requests. Defaults to
     *   {@link DEFAULT_METER_EVENTS_BASE}.
     *
     * @param array<string, mixed>|string $config the API key as a string, or an array containing
     *   the client configuration settings
     */
    public function __construct(
        #[\SensitiveParameter]
        $config = []
    ) {
        if (\is_string($config)) {
            $config = ['api_key' => $config];
        } elseif (!\is_array($config)) {
            throw new Exception\InvalidArgumentException('$config must be a string or an array');
        }

        if (!\array_key_exists('max_network_retries', $config)) {
            // if no value is passed, inherit the global value at the time of client creation
            $config['max_network_retries'] = Stripe::getMaxNetworkRetries();
        }

        if (\array_key_exists('api_key', $config)) {
            $config = \array_replace($config, ['api_key' => Secret::protect($config['api_key'], true)]);
        }

        $config = \array_merge(self::DEFAULT_CONFIG, $config);
        $this->validateConfig($config);

        $this->config = $config;

        $this->defaultOpts = RequestOptions::parse([
            'stripe_account' => $config['stripe_account'],
            'stripe_context' => $config['stripe_context'],
            'stripe_version' => $config['stripe_version'],
            'max_network_retries' => $config['max_network_retries'],
        ]);

        \Stripe\Util\AgentPluginHint::maybeEmit();
    }

    /**
     * Serializes the client without its API key. Clients end up in sessions,
     * caches, and queued jobs (often inside an EventNotification), which
     * aren't protected like secrets.
     */
    public function __serialize(): array
    {
        $config = $this->config;
        $config['api_key'] = null;

        return [
            'config' => $config,
            'defaultOpts' => $this->defaultOpts,
        ];
    }

    /**
     * Restores a client without an API key, discarding keys embedded by older
     * SDK versions too.
     */
    public function __unserialize(array $data): void
    {
        $data = Util::unmangleSerializedProperties($data);
        $config = $data['config'] ?? self::DEFAULT_CONFIG;
        $config['api_key'] = null;
        $this->config = $config;
        $this->defaultOpts = $data['defaultOpts'] ?? RequestOptions::parse([]);
    }

    /**
     * @return array<string, mixed>
     */
    public function __debugInfo()
    {
        $config = $this->config;
        $config['api_key'] = $config['api_key'] ? $config['api_key']->redacted() : '';

        return [
            'config' => $config,
            'defaultOpts' => $this->defaultOpts,
        ];
    }

    /**
     * Gets the API key used by the client to send requests.
     *
     * @return null|string the API key used by the client to send requests
     */
    public function getApiKey()
    {
        return Secret::unwrap($this->config['api_key']);
    }

    /**
     * Gets the client ID used by the client in OAuth requests.
     *
     * @return null|string the client ID used by the client in OAuth requests
     */
    public function getClientId()
    {
        return $this->config['client_id'];
    }

    /**
     * Gets the Stripe account ID used by the client to send requests.
     *
     * @return null|string the Stripe account ID used by the client to send requests
     */
    public function getStripeAccount()
    {
        return $this->config['stripe_account'];
    }

    /**
     * Gets the Stripe Context ID used by the client to send requests.
     *
     * @return null|string|StripeContext the Stripe Context ID used by the client to send requests
     */
    public function getStripeContext()
    {
        return $this->config['stripe_context'];
    }

    /**
     * FOR INTERNAL USE ONLY. MAY CHANGE WITHOUT WARNING. Gets the Stripe Context used by the client to send requests.
     *
     * @return null|string the Stripe Context used by the client to send requests
     */
    public function getStripeContextHeader()
    {
        // use opts instead of config because we modify the default opts and want to make sure we get fresh reads
        if (!isset($this->defaultOpts->headers['Stripe-Context'])) {
            return null;
        }

        return $this->defaultOpts->headers['Stripe-Context'];
    }

    /**
     * Returns a new client with the same configuration, scoped to the given Stripe Context.
     *
     * @param null|string|StripeContext $context
     *
     * @return static
     */
    public function withStripeContext($context)
    {
        $config = $this->config;
        $config['stripe_account'] = null;
        $config['stripe_context'] = $context;

        if (self::class !== static::class && StripeClient::class !== static::class) {
            $config['api_key'] = Secret::unwrap($config['api_key']);
        }

        return new static($config);
    }

    /**
     * Gets the Stripe Version used by the client to send requests.
     *
     * @return null|string the Stripe Context ID used by the client to send requests
     */
    public function getStripeVersion()
    {
        return $this->config['stripe_version'];
    }

    /**
     * Gets the base URL for Stripe's API.
     *
     * @return string the base URL for Stripe's API
     */
    public function getApiBase()
    {
        return $this->config['api_base'];
    }

    /**
     * Gets the base URL for Stripe's OAuth API.
     *
     * @return string the base URL for Stripe's OAuth API
     */
    public function getConnectBase()
    {
        return $this->config['connect_base'];
    }

    /**
     * Gets the base URL for Stripe's Files API.
     *
     * @return string the base URL for Stripe's Files API
     */
    public function getFilesBase()
    {
        return $this->config['files_base'];
    }

    /**
     * Gets the base URL for Stripe's Meter Events API.
     *
     * @return string the base URL for Stripe's Meter Events API
     */
    public function getMeterEventsBase()
    {
        return $this->config['meter_events_base'];
    }

    /**
     * Gets the configured number of retries.
     *
     * @return int the number of times this client will retry failed requests
     */
    public function getMaxNetworkRetries()
    {
        return $this->config['max_network_retries'];
    }

    /**
     * Gets the app info for this client.
     *
     * @return null|array information to identify a plugin that integrates Stripe using this library
     */
    public function getAppInfo()
    {
        return $this->config['app_info'];
    }

    /**
     * Returns a copy of this client that tags its requests with the given
     * namespace (root, v1 or v2).
     *
     * @internal
     *
     * @param string $sdkNamespace
     *
     * @return static
     */
    public function withSdkNamespace($sdkNamespace)
    {
        $scoped = clone $this;
        $scoped->sdkNamespace = $sdkNamespace;

        return $scoped;
    }

    private function clientUsage()
    {
        return ['stripe_client', 'sdk_namespace:' . ($this->sdkNamespace ?: 'unknown')];
    }

    /**
     * Sends a request to Stripe's API.
     *
     * @param 'delete'|'get'|'post' $method the HTTP method
     * @param string $path the path of the request
     * @param array $params the parameters of the request
     * @param array|RequestOptions $opts the special modifiers of the request
     *
     * @return StripeObject the object returned by Stripe's API
     */
    public function request(
        $method,
        $path,
        #[\SensitiveParameter]
        $params,
        #[\SensitiveParameter]
        $opts
    ) {
        $opts = RequestOptions::protect($opts);
        $params = ApiRequestor::protectOAuthParams($path, $params);
        $defaultRequestOpts = $this->defaultOpts;
        $apiMode = Util::getApiMode($path);

        $opts = $defaultRequestOpts->merge($opts, true);

        $baseUrl = $opts->apiBase ?: $this->getApiBase();
        $opts->apiBase = $baseUrl;
        $requestor = new ApiRequestor($this->apiKeyForRequest($opts), $baseUrl, $this->getAppInfo());
        list($response, $opts->apiKey) = $requestor->request($method, $path, $params, $opts->headers, $apiMode, $this->clientUsage(), $opts->maxNetworkRetries);
        $opts->discardNonPersistentHeaders();
        $obj = Util::convertToStripeObject($response->json, $opts, $apiMode, Util::isV2DeleteRequest($method, $apiMode));
        if (\is_array($obj)) {
            // Edge case for v2 endpoints that return empty/void response
            // Example: client->v2->billing->meterEventStream->create
            $obj = new StripeObject();
        }
        $obj->setLastResponse($response);
        $this->propagateUsage($obj);

        return $obj;
    }

    /**
     * Embedded collections are hydrated without going
     * through requestCollection, so they need the usage set here to be read
     * during pagination.
     *
     * @param mixed $value
     */
    private function propagateUsage($value)
    {
        if (\is_array($value)) {
            foreach ($value as $item) {
                $this->propagateUsage($item);
            }

            return;
        }
        if (!$value instanceof StripeObject) {
            return;
        }
        if (\method_exists($value, 'setSdkUsage')) {
            $value->setSdkUsage($this->clientUsage());
        }
        foreach ($value->values() as $child) {
            $this->propagateUsage($child);
        }
    }

    /**
     * Sends a raw request to Stripe's API. This is the lowest level method for interacting
     * with the Stripe API. This method is useful for interacting with endpoints that are not
     * covered yet in stripe-php.
     *
     * @param 'delete'|'get'|'post' $method the HTTP method
     * @param string $path the path of the request
     * @param null|array $params the parameters of the request
     * @param array $opts the special modifiers of the request
     * @param null|int $maxNetworkRetries
     * @param null|mixed $usage used internally by the SDK
     *
     * @return ApiResponse
     */
    public function rawRequest(
        $method,
        $path,
        #[\SensitiveParameter]
        $params = null,
        #[\SensitiveParameter]
        $opts = [],
        $maxNetworkRetries = null,
        $usage = null
    ) {
        $opts = RequestOptions::protect($opts);
        $params = ApiRequestor::protectOAuthParams($path, $params);
        if ('post' !== $method && null !== $params) {
            throw new Exception\InvalidArgumentException('Error: rawRequest only supports $params on post requests. Please pass null and add your parameters to $path');
        }
        $apiMode = Util::getApiMode($path);
        $headers = [];
        if (\is_array($opts) && \array_key_exists('headers', $opts)) {
            $headers = $opts['headers'] ?: [];
            unset($opts['headers']);
        }

        $defaultRawRequestOpts = $this->defaultOpts;

        $opts = $defaultRawRequestOpts->merge($opts, true);

        // Concatenate $headers to $opts->headers, removing duplicates.
        $opts->headers = \array_merge($opts->headers, $headers);
        $baseUrl = $opts->apiBase ?: $this->getApiBase();
        $requestor = new ApiRequestor($this->apiKeyForRequest($opts), $baseUrl);

        if (null === $usage) {
            $usage = ['raw_request'];
        }

        list($response) = $requestor->request($method, $path, $params, $opts->headers, $apiMode, $usage, $maxNetworkRetries);

        return $response;
    }

    /**
     * Sends a request to Stripe's API, passing chunks of the streamed response
     * into a user-provided $readBodyChunkCallable callback.
     *
     * @param 'delete'|'get'|'post' $method the HTTP method
     * @param string $path the path of the request
     * @param callable $readBodyChunkCallable a function that will be called
     * @param array $params the parameters of the request
     * @param array|RequestOptions $opts the special modifiers of the request
     *
     * with chunks of bytes from the body if the request is successful
     */
    public function requestStream(
        $method,
        $path,
        $readBodyChunkCallable,
        #[\SensitiveParameter]
        $params,
        #[\SensitiveParameter]
        $opts
    ) {
        $opts = RequestOptions::protect($opts);
        $params = ApiRequestor::protectOAuthParams($path, $params);
        $opts = $this->defaultOpts->merge($opts, true);
        $baseUrl = $opts->apiBase ?: $this->getApiBase();
        $requestor = new ApiRequestor($this->apiKeyForRequest($opts), $baseUrl, $this->getAppInfo());
        $apiMode = Util::getApiMode($path);
        list($response, $opts->apiKey) = $requestor->requestStream($method, $path, $readBodyChunkCallable, $params, $opts->headers, $apiMode, $this->clientUsage(), $opts->maxNetworkRetries);
    }

    /**
     * Sends a request to Stripe's API.
     *
     * @param 'delete'|'get'|'post' $method the HTTP method
     * @param string $path the path of the request
     * @param array $params the parameters of the request
     * @param array|RequestOptions $opts the special modifiers of the request
     *
     * @return Collection|V2\Collection of ApiResources
     */
    public function requestCollection(
        $method,
        $path,
        #[\SensitiveParameter]
        $params,
        #[\SensitiveParameter]
        $opts
    ) {
        $opts = RequestOptions::protect($opts);
        $params = ApiRequestor::protectOAuthParams($path, $params);
        $obj = $this->request($method, $path, $this->paramsForRequest($params), $this->optionsForRequest($opts));
        $apiMode = Util::getApiMode($path);
        if ('v1' === $apiMode) {
            if (!$obj instanceof Collection) {
                $received_class = \get_class($obj);
                $msg = "Expected to receive `Stripe\\Collection` object from Stripe API. Instead received `{$received_class}`.";

                throw new Exception\UnexpectedValueException($msg);
            }
            $obj->setFilters($params);
        } else {
            if (!$obj instanceof V2\Collection) {
                $received_class = \get_class($obj);
                $msg = "Expected to receive `Stripe\\V2\\Collection` object from Stripe API. Instead received `{$received_class}`.";

                throw new Exception\UnexpectedValueException($msg);
            }
        }

        $obj->setSdkUsage($this->clientUsage());

        return $obj;
    }

    /**
     * Sends a request to Stripe's API.
     *
     * @param 'delete'|'get'|'post' $method the HTTP method
     * @param string $path the path of the request
     * @param array $params the parameters of the request
     * @param array|RequestOptions $opts the special modifiers of the request
     *
     * @return SearchResult of ApiResources
     */
    public function requestSearchResult(
        $method,
        $path,
        #[\SensitiveParameter]
        $params,
        #[\SensitiveParameter]
        $opts
    ) {
        $opts = RequestOptions::protect($opts);
        $params = ApiRequestor::protectOAuthParams($path, $params);
        $apiMode = Util::getApiMode($path);
        if ('v1' === $apiMode) {
            $obj = $this->request($method, $path, $this->paramsForRequest($params), $this->optionsForRequest($opts));
            if (!$obj instanceof SearchResult) {
                $received_class = \get_class($obj);
                $msg = "Expected to receive `Stripe\\SearchResult` object from Stripe API. Instead received `{$received_class}`.";

                throw new Exception\UnexpectedValueException($msg);
            }
            $obj->setFilters($params);
        } else {
            $params = null === $params ? [] : $params;
            $filters = $params;
            $path = \explode('?', $path, 2)[0];
            if (\array_key_exists('limit', $params)) {
                $path .= '?limit=' . \rawurlencode((string) $params['limit']);
                unset($params['limit']);
            }
            $obj = $this->request($method, $path, $this->paramsForRequest($params), $this->optionsForRequest($opts));
            if (!$obj instanceof V2\SearchResult) {
                $received_class = \get_class($obj);
                $msg = "Expected to receive `Stripe\\V2\\SearchResult` object from Stripe API. Instead received `{$received_class}`.";

                throw new Exception\UnexpectedValueException($msg);
            }
            $obj->setFilters($filters);
        }
        $obj->setSdkUsage($this->clientUsage());

        return $obj;
    }

    private function paramsForRequest($params)
    {
        return self::class === static::class || StripeClient::class === static::class
            ? $params
            : ApiRequestor::forExternalClientParams($params);
    }

    private function optionsForRequest($opts)
    {
        return self::class === static::class || StripeClient::class === static::class
            ? $opts
            : RequestOptions::forExternalClient($opts);
    }

    /**
     * @param RequestOptions $opts
     *
     * @return string
     *
     * @throws Exception\AuthenticationException
     */
    private function apiKeyForRequest($opts)
    {
        $apiKey = $opts->apiKeySecret();
        if (!Secret::unwrap($apiKey)) {
            $apiKey = self::class === static::class || StripeClient::class === static::class
                ? $this->config['api_key']
                : Secret::protect($this->getApiKey(), true);
        }

        if (null === $apiKey) {
            $msg = 'No API key provided. Set your API key when constructing the '
                . 'StripeClient instance, or provide it on a per-request basis '
                . 'using the `api_key` key in the $opts argument.';

            throw new Exception\AuthenticationException($msg);
        }

        return $apiKey;
    }

    /**
     * @param array<string, mixed> $config
     *
     * @throws Exception\InvalidArgumentException
     */
    private function validateConfig($config)
    {
        // api_key
        if (null !== $config['api_key'] && !$config['api_key'] instanceof Secret) {
            throw new Exception\InvalidArgumentException('api_key must be null or a string');
        }

        $apiKey = Secret::unwrap($config['api_key']);
        if ('' === $apiKey) {
            $msg = 'api_key cannot be the empty string';

            throw new Exception\InvalidArgumentException($msg);
        }

        if (null !== $apiKey && \preg_match('/\s/', $apiKey)) {
            $msg = 'api_key cannot contain whitespace';

            throw new Exception\InvalidArgumentException($msg);
        }

        // client_id
        if (null !== $config['client_id'] && !\is_string($config['client_id'])) {
            throw new Exception\InvalidArgumentException('client_id must be null or a string');
        }

        // stripe_account
        if (null !== $config['stripe_account'] && !\is_string($config['stripe_account'])) {
            throw new Exception\InvalidArgumentException('stripe_account must be null or a string');
        }

        // stripe_context
        if (null !== $config['stripe_context'] && !\is_string($config['stripe_context']) && !($config['stripe_context'] instanceof StripeContext)) {
            throw new Exception\InvalidArgumentException('stripe_context must be null, a string, or a StripeContext instance');
        }

        // stripe_version
        if (null !== $config['stripe_version'] && !\is_string($config['stripe_version'])) {
            throw new Exception\InvalidArgumentException('stripe_version must be null or a string');
        }

        // api_base
        if (!\is_string($config['api_base'])) {
            throw new Exception\InvalidArgumentException('api_base must be a string');
        }

        // connect_base
        if (!\is_string($config['connect_base'])) {
            throw new Exception\InvalidArgumentException('connect_base must be a string');
        }

        // files_base
        if (!\is_string($config['files_base'])) {
            throw new Exception\InvalidArgumentException('files_base must be a string');
        }

        // app info
        if (null !== $config['app_info'] && !\is_array($config['app_info'])) {
            throw new Exception\InvalidArgumentException('app_info must be an array');
        }

        // max_network_retries
        if (!\is_int($config['max_network_retries'])) {
            throw new Exception\InvalidArgumentException('max_network_retries must an int');
        }

        $appInfoKeys = ['name', 'version', 'url', 'partner_id'];
        if (null !== $config['app_info'] && array_diff_key($config['app_info'], array_flip($appInfoKeys))) {
            $msg = 'app_info must be of type array{name: string, version?: string, url?: string, partner_id?: string}';

            throw new Exception\InvalidArgumentException($msg);
        }

        // check absence of extra keys
        $extraConfigKeys = \array_diff(\array_keys($config), \array_keys(self::DEFAULT_CONFIG));
        if (!empty($extraConfigKeys)) {
            // Wrap in single quote to more easily catch trailing spaces errors
            $invalidKeys = "'" . \implode("', '", $extraConfigKeys) . "'";

            throw new Exception\InvalidArgumentException('Found unknown key(s) in configuration array: ' . $invalidKeys);
        }
    }

    /**
     * Deserializes the raw JSON string returned by rawRequest into a similar class.
     *
     * @param string $json
     * @param 'v1'|'v2' $apiMode
     *
     * @return StripeObject
     * */
    public function deserialize($json, $apiMode = 'v1')
    {
        $opts = clone $this->defaultOpts;
        $opts->apiKey = $this->getApiKey();
        $opts->apiBase = $this->getApiBase();
        $opts->discardNonPersistentHeaders();

        return Util::convertToStripeObject(\json_decode($json, true), $opts, $apiMode);
    }

    /**
     * Constructs a {@link https://docs.stripe.com/event-destinations#snapshot-payload snapshot event} from an incoming webhook without first verifying its authenticity.
     * Should be used after calling {@see WebhookSignature::verifyHeader()} or with input from a trusted source (such as {@link https://docs.stripe.com/event-destinations/eventbridge AWS EventBridge}, or {@link https://docs.stripe.com/event-destinations/eventgrid Azure Event Grid} payload).
     * Or, to verify & construct in a single call, use {@see Webhook::constructEvent()} instead.
     *
     * @param string $payload the JSON payload
     *
     * @return Event
     *
     * @throws Exception\UnexpectedValueException if the payload is not valid JSON or is a v2 thin event
     */
    public function constructEventWithoutVerification($payload)
    {
        return Webhook::constructEventWithoutVerification($payload);
    }

    /**
     * Constructs a {@link https://docs.stripe.com/event-destinations#thin-payload thin event notification} from an incoming webhook after verifying its authenticity.
     * To work with a webhook that has already been verified (i.e. one from a cloud provider, an asynchronous queue, or during testing), see {@see BaseStripeClient::parseEventNotificationWithoutVerification()}.
     *
     * @param string $payload the payload sent by Stripe
     * @param string $sigHeader the contents of the signature header sent by Stripe
     * @param string $secret secret used to generate the signature
     * @param int $tolerance maximum difference allowed between the header's
     *  timestamp and the current time. Defaults to 300 seconds (5 min)
     *
     * @return EventNotification
     *
     * @throws Exception\SignatureVerificationException if the verification fails for any reason
     * @throws Exception\UnexpectedValueException if the payload is not valid JSON or is a v1 event
     */
    public function parseEventNotification(
        $payload,
        $sigHeader,
        #[\SensitiveParameter]
        $secret,
        $tolerance = Webhook::DEFAULT_TOLERANCE
    ) {
        $secret = Secret::protectWebhookSecret($secret);
        WebhookSignature::verifyHeader($payload, $sigHeader, $secret, $tolerance);

        return EventNotification::fromJson(Util::utf8($payload), $this);
    }

    /**
     * Constructs a {@link https://docs.stripe.com/event-destinations#thin-payload thin event notification} from an incoming webhook without first verifying its authenticity.
     * Should be used after calling {@see WebhookSignature::verifyHeader()} or with input from a trusted source (such as {@link https://docs.stripe.com/event-destinations/eventbridge AWS EventBridge}, or {@link https://docs.stripe.com/event-destinations/eventgrid Azure Event Grid} payload).
     * Or, to verify & parse in a single call, use {@see BaseStripeClient::parseEventNotification()} instead.
     *
     * @param string $payload the JSON payload
     *
     * @return EventNotification
     *
     * @throws Exception\UnexpectedValueException if the payload is not valid JSON or is a v1 event
     */
    public function parseEventNotificationWithoutVerification($payload)
    {
        return EventNotification::fromJson(Webhook::maybeExtractFromCloudProviderEnvelope($payload), $this);
    }

    /**
     * Creates a new StripeEventNotificationHandler associated with this client.
     *
     * @param string $webhookSecret The webhook secret to use for verifying incoming webhook signatures
     * @param callable(EventNotification, StripeClient, UnhandledNotificationDetails): void $fallbackCallback a function to call if no other handler processes an event notification
     *
     * @return StripeEventNotificationHandler A new StripeEventNotificationHandler instance
     */
    public function notificationHandler(
        #[\SensitiveParameter]
        $webhookSecret,
        $fallbackCallback
    ) {
        $webhookSecret = Secret::protectWebhookSecret($webhookSecret);

        return new StripeEventNotificationHandler($this, $webhookSecret, $fallbackCallback);
    }

    /**
     * Creates a handler that processes events without webhook signature verification.
     * Intended for pre-authenticated channels like AWS EventBridge or Azure Event Grid.
     *
     * @param callable(EventNotification, StripeClient, UnhandledNotificationDetails): void $fallbackCallback A callback that's invoked for unhandled events
     *
     * @return StripeEventNotificationHandlerWithoutVerification
     */
    public function notificationHandlerWithoutVerification($fallbackCallback)
    {
        return StripeEventNotificationHandler::withoutVerification($this, $fallbackCallback);
    }
}
