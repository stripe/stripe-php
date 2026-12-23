<?php

namespace Stripe;

/**
 * @internal
 *
 * @coversNothing
 */
final class StripeTelemetryTest extends TestCase
{
    use TestHelper;

    const TEST_RESOURCE_ID = 'acct_123';
    const TEST_EXTERNALACCOUNT_ID = 'ba_123';
    const TEST_PERSON_ID = 'person_123';

    const FAKE_VALID_RESPONSE = '{
      "data": [],
      "has_more": false,
      "object": "list",
      "url": "/v1/accounts"
    }';

    /**
     * @before
     */
    protected function setUpTelemetry()
    {
        // clear static telemetry data
        ApiRequestor::resetTelemetry();
    }

    public function testNoTelemetrySentIfNotEnabled()
    {
        Stripe::setEnableTelemetry(false);

        $requestheaders = null;

        $stub = $this
            ->getMockBuilder('\Stripe\HttpClient\ClientInterface')
            ->setMethods(['request'])
            ->getMock()
        ;

        $stub->expects(self::any())
            ->method('request')
            ->with(
                self::anything(),
                self::anything(),
                self::callback(static function ($headers) use (&$requestheaders) {
                    foreach ($headers as $index => $header) {
                        // capture the requested headers and format back to into an assoc array
                        $components = \explode(': ', $header, 2);
                        $requestheaders[$components[0]] = $components[1];
                    }

                    return true;
                }),
                self::anything(),
                self::anything()
            )->willReturn([self::FAKE_VALID_RESPONSE, 200, ['request-id' => '123']])
        ;

        ApiRequestor::setHttpClient($stub);

        // make one request to capture its result
        Charge::all();
        self::assertArrayNotHasKey('X-Stripe-Client-Telemetry', $requestheaders);

        // make another request and verify telemetry isn't sent
        Charge::all();
        self::assertArrayNotHasKey('X-Stripe-Client-Telemetry', $requestheaders);

        ApiRequestor::setHttpClient(null);
    }

    public function testTelemetrySetIfEnabledGlobalInterface()
    {
        Stripe::setEnableTelemetry(true);

        $requestheaders = null;

        $stub = $this
            ->getMockBuilder('\Stripe\HttpClient\ClientInterface')
            ->setMethods(['request'])
            ->getMock()
        ;

        $stub->expects(self::any())
            ->method('request')
            ->with(
                self::anything(),
                self::anything(),
                self::callback(static function ($headers) use (&$requestheaders) {
                    // capture the requested headers and format back to into an assoc array
                    foreach ($headers as $index => $header) {
                        $components = \explode(': ', $header, 2);
                        $requestheaders[$components[0]] = $components[1];
                    }

                    return true;
                }),
                self::anything(),
                self::anything()
            )->willReturn([self::FAKE_VALID_RESPONSE, 200, ['request-id' => 'req_123']])
        ;

        ApiRequestor::setHttpClient($stub);

        $cus = new Customer('cus_xyz');
        $cus->description = 'test';
        // make one request to capture its result
        $cus->save();
        self::assertArrayNotHasKey('X-Stripe-Client-Telemetry', $requestheaders);

        // make another request to send the previous
        Charge::all();
        self::assertArrayHasKey('X-Stripe-Client-Telemetry', $requestheaders);

        $data = \json_decode($requestheaders['X-Stripe-Client-Telemetry'], true);
        self::assertSame('req_123', $data['last_request_metrics']['request_id']);
        self::assertSame(['save'], $data['last_request_metrics']['usage']);
        self::assertNotNull($data['last_request_metrics']['request_duration_ms']);

        ApiRequestor::setHttpClient(null);
    }

    public function testTelemetrySetIfEnabledStripeClient()
    {
        Stripe::setEnableTelemetry(true);

        $requestheaders = null;

        $stub = $this
            ->getMockBuilder('\Stripe\HttpClient\ClientInterface')
            ->setMethods(['request'])
            ->getMock()
        ;

        $stub->expects(self::any())
            ->method('request')
            ->with(
                self::anything(),
                self::anything(),
                self::callback(static function ($headers) use (&$requestheaders) {
                    // capture the requested headers and format back to into an assoc array
                    foreach ($headers as $index => $header) {
                        $components = \explode(': ', $header, 2);
                        $requestheaders[$components[0]] = $components[1];
                    }

                    return true;
                }),
                self::anything(),
                self::anything()
            )->willReturn([self::FAKE_VALID_RESPONSE, 200, ['request-id' => 'req_123']])
        ;

        ApiRequestor::setHttpClient($stub);

        $client = new StripeClient('sk_test_123');
        $client->v1->customers->create(['description' => 'test']);
        self::assertArrayNotHasKey('X-Stripe-Client-Telemetry', $requestheaders);
        $client->v1->customers->create(['description' => 'test2']);
        self::assertArrayHasKey('X-Stripe-Client-Telemetry', $requestheaders);
        $data = \json_decode($requestheaders['X-Stripe-Client-Telemetry'], true);
        self::assertSame('req_123', $data['last_request_metrics']['request_id']);
        self::assertSame(['stripe_client', 'sdk_namespace:v1'], $data['last_request_metrics']['usage']);
        self::assertNotNull($data['last_request_metrics']['request_duration_ms']);

        ApiRequestor::setHttpClient(null);
    }

    // TODO(DEVSDK_3434): remove when the root accessors are dropped.
    public function testTelemetrySetIfEnabledStripeClientViaRootAccessorsViaRootAccessors()
    {
        Stripe::setEnableTelemetry(true);

        $requestheaders = null;

        $stub = $this
            ->getMockBuilder('\Stripe\HttpClient\ClientInterface')
            ->setMethods(['request'])
            ->getMock()
        ;

        $stub->expects(self::any())
            ->method('request')
            ->with(
                self::anything(),
                self::anything(),
                self::callback(static function ($headers) use (&$requestheaders) {
                    // capture the requested headers and format back to into an assoc array
                    foreach ($headers as $index => $header) {
                        $components = \explode(': ', $header, 2);
                        $requestheaders[$components[0]] = $components[1];
                    }

                    return true;
                }),
                self::anything(),
                self::anything()
            )->willReturn([self::FAKE_VALID_RESPONSE, 200, ['request-id' => 'req_123']])
        ;

        ApiRequestor::setHttpClient($stub);

        $client = new StripeClient('sk_test_123');
        $client->customers->create(['description' => 'test']);
        self::assertArrayNotHasKey('X-Stripe-Client-Telemetry', $requestheaders);
        $client->customers->create(['description' => 'test2']);
        self::assertArrayHasKey('X-Stripe-Client-Telemetry', $requestheaders);
        $data = \json_decode($requestheaders['X-Stripe-Client-Telemetry'], true);
        self::assertSame('req_123', $data['last_request_metrics']['request_id']);
        self::assertSame(['stripe_client', 'sdk_namespace:root'], $data['last_request_metrics']['usage']);
        self::assertNotNull($data['last_request_metrics']['request_duration_ms']);

        ApiRequestor::setHttpClient(null);
    }

    public function testTelemetryReportsSuccessfulOutcome()
    {
        $client = $this->useFakeClient([
            [self::FAKE_VALID_RESPONSE, 200, ['request-id' => 'req_123'], 2],
            [self::FAKE_VALID_RESPONSE, 200, ['request-id' => 'req_456']],
        ]);

        $before = \round(\microtime(true) * 1000);
        Charge::all();
        Charge::all();

        $metrics = $this->telemetryFromRequest($client, 1);
        self::assertSame(
            ['request_id', 'http_status', 'request_start_ms', 'retry_count', 'request_duration_ms', 'request_metric_id'],
            \array_keys($metrics)
        );
        self::assertSame('req_123', $metrics['request_id']);
        self::assertSame(200, $metrics['http_status']);
        self::assertSame(2, $metrics['retry_count']);
        self::assertGreaterThanOrEqual($before, $metrics['request_start_ms']);
        self::assertGreaterThanOrEqual(0, $metrics['request_duration_ms']);
        self::compatAssertMatchesRegularExpression(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/',
            $metrics['request_metric_id']
        );
    }

    public function testTelemetryReportsResponseWithoutRequestId()
    {
        $client = $this->useFakeClient([
            [self::FAKE_VALID_RESPONSE, 200, []],
            [self::FAKE_VALID_RESPONSE, 200, []],
        ]);

        Charge::all();
        Charge::all();

        $metrics = $this->telemetryFromRequest($client, 1);
        self::assertArrayNotHasKey('request_id', $metrics);
        self::assertSame(200, $metrics['http_status']);
        self::assertArrayNotHasKey('error', $metrics);
        self::assertArrayNotHasKey('retry_count', $metrics);
    }

    public function testTelemetryReportsApiError()
    {
        $client = $this->useFakeClient([
            ['{"error": {"type": "invalid_request_error", "message": "secret-message"}}', 400, ['request-id' => 'req_err']],
            [self::FAKE_VALID_RESPONSE, 200, []],
        ]);

        try {
            Charge::all();
            self::fail('Expected an exception');
        } catch (Exception\InvalidRequestException $e) {
            // expected
        }
        Charge::all();

        $metrics = $this->telemetryFromRequest($client, 1);
        self::assertSame('api_error', $metrics['error']);
        self::assertSame(400, $metrics['http_status']);
        self::assertSame('req_err', $metrics['request_id']);
        self::assertStringNotContainsString('secret-message', $client->headers[1]['X-Stripe-Client-Telemetry']);
    }

    public function testTelemetryReportsInvalidResponse()
    {
        $client = $this->useFakeClient([
            ['<html>bad gateway</html>', 502, []],
            [self::FAKE_VALID_RESPONSE, 200, []],
        ]);

        try {
            Charge::all();
            self::fail('Expected an exception');
        } catch (Exception\UnexpectedValueException $e) {
            // expected
        }
        Charge::all();

        $metrics = $this->telemetryFromRequest($client, 1);
        self::assertSame('invalid_response', $metrics['error']);
        self::assertSame(502, $metrics['http_status']);
        self::assertArrayNotHasKey('request_id', $metrics);
    }

    public function testTelemetryReportsConnectionFailures()
    {
        $timeout = new Exception\ApiConnectionException('timed out');
        $timeout->setTimeout(true);
        $timeout->setRetryCount(3);

        foreach ([
            [$timeout, 'timeout', 3],
            [new Exception\ApiConnectionException('refused'), 'connection_error', null],
            [new \RuntimeException('private-message'), 'connection_error', null],
        ] as list($failure, $expectedError, $expectedRetries)) {
            ApiRequestor::resetTelemetry();
            $client = $this->useFakeClient([$failure, [self::FAKE_VALID_RESPONSE, 200, []]]);

            try {
                Charge::all();
                self::fail('Expected an exception');
            } catch (\Exception $e) {
                self::assertSame($failure, $e);
            }
            Charge::all();

            $metrics = $this->telemetryFromRequest($client, 1);
            self::assertSame($expectedError, $metrics['error']);
            self::assertArrayNotHasKey('request_id', $metrics);
            self::assertArrayNotHasKey('http_status', $metrics);
            self::assertSame($expectedRetries, isset($metrics['retry_count']) ? $metrics['retry_count'] : null);
            self::assertArrayHasKey('request_metric_id', $metrics);
            self::assertStringNotContainsString('private-message', $client->headers[1]['X-Stripe-Client-Telemetry']);
        }
    }

    public function testTelemetryMetricIdIsUniquePerRequest()
    {
        $client = $this->useFakeClient([
            [self::FAKE_VALID_RESPONSE, 200, []],
            [self::FAKE_VALID_RESPONSE, 200, []],
            [self::FAKE_VALID_RESPONSE, 200, []],
        ]);

        Charge::all();
        Charge::all();
        Charge::all();

        self::assertNotSame(
            $this->telemetryFromRequest($client, 1)['request_metric_id'],
            $this->telemetryFromRequest($client, 2)['request_metric_id']
        );
    }

    public function testTelemetryNotRecordedWhenDisabled()
    {
        $client = $this->useFakeClient([
            new Exception\ApiConnectionException('refused'),
            [self::FAKE_VALID_RESPONSE, 200, []],
        ]);
        Stripe::setEnableTelemetry(false);

        try {
            Charge::all();
        } catch (Exception\ApiConnectionException $e) {
            // expected
        }
        Charge::all();

        self::assertArrayNotHasKey('X-Stripe-Client-Telemetry', $client->headers[1]);
    }

    public function testNamespaceLabelsSeparateAccessors()
    {
        $responses = [];
        foreach ([1, 2, 3, 4, 5, 6] as $n) {
            $responses[] = [self::FAKE_VALID_RESPONSE, 200, ['request-id' => "req_{$n}"]];
        }
        $client = $this->useFakeClient($responses);
        $stripe = new StripeClient('sk_test_123');
        $savedRoot = $stripe->customers;

        $stripe->customers->all();
        $stripe->v1->customers->all();
        $savedRoot->all();
        Charge::all();
        $stripe->rawRequest('get', '/v1/custom');
        Charge::all();

        $usage = [];
        for ($i = 1; $i <= 5; ++$i) {
            $metrics = $this->telemetryFromRequest($client, $i);
            $usage[$metrics['request_id']] = $metrics['usage'] ?? null;
        }

        self::assertSame(['stripe_client', 'sdk_namespace:root'], $usage['req_1']);
        self::assertSame(['stripe_client', 'sdk_namespace:v1'], $usage['req_2']);
        self::assertSame(['stripe_client', 'sdk_namespace:root'], $usage['req_3']);
        self::assertNull($usage['req_4']);
        self::assertSame(['raw_request'], $usage['req_5']);
    }

    public function testAccessorViewsAreStableAndDistinct()
    {
        $stripe = new StripeClient('sk_test_123');

        self::assertSame($stripe->customers, $stripe->customers);
        self::assertSame($stripe->v1->customers, $stripe->v1->customers);
        self::assertNotSame($stripe->customers, $stripe->v1->customers);
    }

    public function testPaginationKeepsNamespace()
    {
        $page = static function ($id, $hasMore) {
            return '{"object":"list","data":[{"id":"' . $id . '","object":"customer"}],"has_more":' . $hasMore . ',"url":"/v1/customers"}';
        };
        $client = $this->useFakeClient([
            [$page('cus_1', 'true'), 200, ['request-id' => 'req_1']],
            [$page('cus_2', 'false'), 200, ['request-id' => 'req_2']],
            [self::FAKE_VALID_RESPONSE, 200, ['request-id' => 'req_3']],
        ]);
        $stripe = new StripeClient('sk_test_123');

        \iterator_to_array($stripe->v1->customers->all()->autoPagingIterator(), false);
        Charge::all();

        foreach ([1, 2] as $i) {
            self::assertSame(
                ['stripe_client', 'sdk_namespace:v1'],
                $this->telemetryFromRequest($client, $i)['usage']
            );
        }
    }

    public function testPaginationKeepsNamespaceBeyondSecondPage()
    {
        $page = static function ($id, $hasMore) {
            return '{"object":"list","data":[{"id":"' . $id . '","object":"customer"}],"has_more":' . $hasMore . ',"url":"/v1/customers"}';
        };
        $client = $this->useFakeClient([
            [$page('cus_1', 'true'), 200, ['request-id' => 'req_1']],
            [$page('cus_2', 'true'), 200, ['request-id' => 'req_2']],
            [$page('cus_3', 'false'), 200, ['request-id' => 'req_3']],
            [self::FAKE_VALID_RESPONSE, 200, ['request-id' => 'req_4']],
        ]);
        $stripe = new StripeClient('sk_test_123');

        \iterator_to_array($stripe->v1->customers->all()->autoPagingIterator(), false);
        Charge::all();

        foreach ([1, 2, 3] as $i) {
            self::assertSame(
                ['stripe_client', 'sdk_namespace:v1'],
                $this->telemetryFromRequest($client, $i)['usage']
            );
        }
    }

    public function testEmbeddedCollectionPaginationKeepsNamespace()
    {
        $invoice = '{"id":"in_123","object":"invoice","lines":{"object":"list","data":[{"id":"il_1","object":"line_item"}],"has_more":true,"url":"/v1/invoices/in_123/lines"}}';
        $client = $this->useFakeClient([
            [$invoice, 200, ['request-id' => 'req_1']],
            [self::FAKE_VALID_RESPONSE, 200, ['request-id' => 'req_2']],
            [self::FAKE_VALID_RESPONSE, 200, ['request-id' => 'req_3']],
        ]);
        $stripe = new StripeClient('sk_test_123');

        $stripe->v1->invoices->retrieve('in_123')->lines->nextPage();
        Charge::all();

        foreach ([1, 2] as $i) {
            self::assertSame(
                ['stripe_client', 'sdk_namespace:v1'],
                $this->telemetryFromRequest($client, $i)['usage']
            );
        }
    }

    public function testTelemetryReportsStreamingOutcome()
    {
        $client = $this->useFakeClient([
            [null, 200, []],
            [self::FAKE_VALID_RESPONSE, 200, []],
        ]);

        $stripe = new StripeClient('sk_test_123');
        $stripe->requestStream('get', '/v1/files/file_123/contents', static function ($chunk) {}, [], []);
        Charge::all();

        $metrics = $this->telemetryFromRequest($client, 1);
        self::assertSame(200, $metrics['http_status']);
        self::assertArrayNotHasKey('request_id', $metrics);
        self::assertArrayNotHasKey('error', $metrics);
    }

    /**
     * Installs a fake HTTP client that returns (or throws) the given items in order.
     *
     * @param array $responses
     *
     * @return object
     */
    private function useFakeClient($responses)
    {
        Stripe::setEnableTelemetry(true);
        $client = new class implements HttpClient\ClientInterface, HttpClient\StreamingClientInterface {
            public $responses = [];
            public $headers = [];

            public function request($method, $absUrl, $headers, $params, $hasFile, $apiMode = 'v1', $maxNetworkRetries = null)
            {
                return $this->next($headers);
            }

            public function requestStream($method, $absUrl, $headers, $params, $hasFile, $readBodyChunkCallable, $apiMode = 'v1', $maxNetworkRetries = null)
            {
                return $this->next($headers);
            }

            private function next($rawHeaders)
            {
                $headers = [];
                foreach ($rawHeaders as $header) {
                    $components = \explode(': ', $header, 2);
                    $headers[$components[0]] = $components[1];
                }
                $this->headers[] = $headers;
                $response = \array_shift($this->responses);
                if ($response instanceof \Throwable) {
                    throw $response;
                }

                return $response;
            }
        };
        $client->responses = $responses;
        ApiRequestor::setHttpClient($client);
        ApiRequestor::setStreamingHttpClient($client);

        return $client;
    }

    private function telemetryFromRequest($client, $index)
    {
        self::assertArrayHasKey('X-Stripe-Client-Telemetry', $client->headers[$index]);
        $data = \json_decode($client->headers[$index]['X-Stripe-Client-Telemetry'], true);

        return $data['last_request_metrics'];
    }

    /**
     * @after
     */
    protected function tearDownFakeClient()
    {
        ApiRequestor::setHttpClient(null);
        ApiRequestor::setStreamingHttpClient(null);
        Stripe::setEnableTelemetry(false);
    }
}
