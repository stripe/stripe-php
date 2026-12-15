<?php

namespace Stripe;

use Stripe\Events\UnknownEventNotification;
use Stripe\Events\V1BillingMeterErrorReportTriggeredEventNotification;
use Stripe\Events\V1ProductUpdatedEvent;
use Stripe\Events\V1ProductUpdatedEventNotification;
use Stripe\Util\ApiVersion;

/**
 * @internal
 *
 * @covers \Stripe\BaseStripeClient
 */
final class BaseStripeClientTest extends TestCase
{
    use TestHelper;

    /** @var \ReflectionProperty */
    private $optsReflector;

    /** @var \ReflectionClass */
    private $apiRequestorReflector;

    private $curlClientStub;

    protected function headerStartsWith($header, $name)
    {
        return substr($header, 0, \strlen($name)) === $name;
    }

    /** @before */
    protected function setUpOptsReflector()
    {
        $this->optsReflector = new \ReflectionProperty(StripeObject::class, '_opts');
        $this->optsReflector->setAccessible(true);
    }

    /** @before */
    protected function setUpApiRequestorReflector()
    {
        $this->apiRequestorReflector = new \ReflectionClass(ApiRequestor::class);
    }

    /** @before */
    protected function setUpCurlClientStub()
    {
        $this->curlClientStub = $this->getMockBuilder(HttpClient\CurlClient::class)
            ->setMethods(['executeRequestWithRetries'])
            ->getMock()
        ;
    }

    /**
     * @dataProvider provideSearchDispatchesOnceCases
     *
     * @param mixed $method
     * @param mixed $path
     * @param mixed $params
     * @param mixed $expectedPath
     * @param mixed $body
     * @param mixed $v2
     */
    public function testSearchDispatchesOnce($method, $path, $params, $expectedPath, $body, $v2)
    {
        $client = $this->getMockBuilder(BaseStripeClient::class)->setMethods(['request'])->getMock();
        $result = $v2 ? new V2\SearchResult() : new SearchResult();
        $opts = ['stripe_account' => 'acct_123'];
        $original = $params;
        $client->expects(self::once())->method('request')
            ->with($method, $expectedPath, $body, $opts)->willReturn($result)
        ;
        self::assertSame($result, $client->requestSearchResult($method, $path, $params, $opts));
        self::assertSame($original, $params);
        if ($v2) {
            $filters = new \ReflectionProperty(V2\SearchResult::class, 'filters');
            $filters->setAccessible(true);
            self::assertSame(null === $params ? [] : $params, $filters->getValue($result));
        } else {
            self::assertSame($params, $result->getFilters());
        }
    }

    public static function provideSearchDispatchesOnceCases(): iterable
    {
        return [
            ['get', '/v1/widgets/search', ['limit' => 2], '/v1/widgets/search', ['limit' => 2], false],
            ['post', '/v2/widgets/search', ['query' => 'widgets', 'limit' => 2], '/v2/widgets/search?limit=2', ['query' => 'widgets'], true],
            ['post', '/v2/widgets/search', ['query' => 'widgets'], '/v2/widgets/search', ['query' => 'widgets'], true],
            ['post', '/v2/widgets/search', null, '/v2/widgets/search', [], true],
            ['post', '/v2/widgets/search?page=2&limit=2', ['query' => 'widgets', 'limit' => 9], '/v2/widgets/search?limit=9', ['query' => 'widgets'], true],
            ['post', '/v2/widgets/search?page=2', ['query' => 'widgets', 'limit' => 9], '/v2/widgets/search?limit=9', ['query' => 'widgets'], true],
            ['post', '/v2/widgets/search?limit=2&unused=value', ['query' => 'widgets'], '/v2/widgets/search', ['query' => 'widgets'], true],
            ['post', '/v2/widgets/search?limit=2', null, '/v2/widgets/search', [], true],
        ];
    }

    public function testSearchPropagatesErrorWithoutAnotherDispatch()
    {
        $client = $this->getMockBuilder(BaseStripeClient::class)->setMethods(['request'])->getMock();
        $client->expects(self::once())->method('request')
            ->with('post', '/v2/widgets/search?limit=2', ['query' => 'widgets'], [])
            ->willThrowException(new Exception\InvalidRequestException('search failed'))
        ;
        $this->expectException(Exception\InvalidRequestException::class);
        $client->requestSearchResult('post', '/v2/widgets/search', ['limit' => 2, 'query' => 'widgets'], []);
    }

    public function testCtorDoesNotThrowWhenNoParams()
    {
        $client = new BaseStripeClient();
        self::assertNotNull($client);
        self::assertNull($client->getApiKey());
    }

    public function testCtorThrowsIfConfigIsUnexpectedType()
    {
        $this->expectException(Exception\InvalidArgumentException::class);
        $this->expectExceptionMessage('$config must be a string or an array');

        $client = new BaseStripeClient(234);
    }

    public function testCtorThrowsIfApiKeyIsEmpty()
    {
        $this->expectException(Exception\InvalidArgumentException::class);
        $this->expectExceptionMessage('api_key cannot be the empty string');

        $client = new BaseStripeClient('');
    }

    public function testCtorThrowsIfApiKeyContainsWhitespace()
    {
        $this->expectException(Exception\InvalidArgumentException::class);
        $this->expectExceptionMessage('api_key cannot contain whitespace');

        $client = new BaseStripeClient("sk_test_123\n");
    }

    public function testCtorThrowsIfApiKeyIsUnexpectedType()
    {
        $this->expectException(Exception\InvalidArgumentException::class);
        $this->expectExceptionMessage('api_key must be null or a string');

        $client = new BaseStripeClient(['api_key' => 234]);
    }

    public function testCtorThrowsIfContextIsUnexpectedType()
    {
        $this->expectException(Exception\InvalidArgumentException::class);
        $this->expectExceptionMessage('stripe_context must be null, a string, or a StripeContext instance');

        new BaseStripeClient(['stripe_context' => 234]);
    }

    public function testCtorAcceptsStripeClientClass()
    {
        $client = new BaseStripeClient(['stripe_context' => new StripeContext()]);
        self::assertInstanceOf(StripeContext::class, $client->getStripeContext());
    }

    public function testCtorAcceptsStripeClientString()
    {
        $client = new BaseStripeClient(['stripe_context' => 'test_context']);
        self::assertSame('test_context', $client->getStripeContext());
    }

    public function testCtorThrowsIfConfigArrayContainsUnexpectedKey()
    {
        $this->expectException(Exception\InvalidArgumentException::class);
        $this->expectExceptionMessage('Found unknown key(s) in configuration array: \'foo\', \'foo2\'');

        $client = new BaseStripeClient(['foo' => 'bar', 'foo2' => 'bar2']);
    }

    public function testRequestWithClientApiKey()
    {
        $client = new BaseStripeClient(['api_key' => 'sk_test_client', 'api_base' => MOCK_URL]);
        $charge = $client->request('get', '/v1/charges/ch_123', [], []);
        self::assertNotNull($charge);
        self::assertSame('sk_test_client', $this->optsReflector->getValue($charge)->apiKey);
    }

    public function testRequestWithOptsApiKey()
    {
        $client = new BaseStripeClient(['api_base' => MOCK_URL]);
        $charge = $client->request('get', '/v1/charges/ch_123', [], ['api_key' => 'sk_test_opts']);
        self::assertNotNull($charge);
        self::assertSame('sk_test_opts', $this->optsReflector->getValue($charge)->apiKey);
    }

    public function testClientMaxNetworkRetriesReachCurlClient()
    {
        $this->curlClientStub->expects(self::once())
            ->method('executeRequestWithRetries')
            ->with(self::callback(function ($opts) {
                self::assertNotEmpty(\array_filter($opts[\CURLOPT_HTTPHEADER], function ($header) {
                    return $this->headerStartsWith($header, 'Idempotency-Key: ');
                }));

                return true;
            }), MOCK_URL . '/v1/charges', 3)
            ->willReturn(['{"object": "charge"}', 200, []])
        ;
        ApiRequestor::setHttpClient($this->curlClientStub);
        $client = new BaseStripeClient([
            'api_key' => 'test_key',
            'api_base' => MOCK_URL,
            'max_network_retries' => 3,
        ]);

        $client->request('post', '/v1/charges', [], []);
    }

    public function testClientMaxNetworkRetriesReachStreamingCurlClient()
    {
        $curlClientStub = $this->getMockBuilder(HttpClient\CurlClient::class)
            ->setMethods(['executeStreamingRequestWithRetries'])
            ->getMock()
        ;
        $curlClientStub->expects(self::once())
            ->method('executeStreamingRequestWithRetries')
            ->with(self::callback(function ($opts) {
                self::assertNotEmpty(\array_filter($opts[\CURLOPT_HTTPHEADER], function ($header) {
                    return $this->headerStartsWith($header, 'Idempotency-Key: ');
                }));

                return true;
            }), MOCK_URL . '/v1/charges', self::anything(), 3)
            ->willReturn(['', 200, []])
        ;
        ApiRequestor::setStreamingHttpClient($curlClientStub);
        $client = new BaseStripeClient([
            'api_key' => 'test_key',
            'api_base' => MOCK_URL,
            'max_network_retries' => 3,
        ]);

        $client->requestStream('post', '/v1/charges', static function () {}, [], []);
    }

    public function testRequestThrowsIfNoApiKeyInClientAndOpts()
    {
        $this->expectException(Exception\AuthenticationException::class);
        $this->expectExceptionMessage('No API key provided.');

        $client = new BaseStripeClient(['api_base' => MOCK_URL]);
        $charge = $client->request('get', '/v1/charges/ch_123', [], []);
        self::assertNotNull($charge);
        self::assertSame('ch_123', $charge->id);
    }

    public function testRequestThrowsIfOptsIsString()
    {
        $this->expectException(Exception\InvalidArgumentException::class);
        $this->compatExpectExceptionMessageMatches('#Do not pass a string for request options.#');

        $client = new BaseStripeClient(['api_base' => MOCK_URL]);
        $charge = $client->request('get', '/v1/charges/ch_123', [], 'foo');
        self::assertNotNull($charge);
        self::assertSame('ch_123', $charge->id);
    }

    public function testRequestThrowsIfOptsIsArrayWithUnexpectedKeys()
    {
        $this->expectException(Exception\InvalidArgumentException::class);
        $this->expectExceptionMessage('Got unexpected keys in options array: foo');

        $client = new BaseStripeClient(['api_base' => MOCK_URL]);
        $charge = $client->request('get', '/v1/charges/ch_123', [], ['foo' => 'bar']);
        self::assertNotNull($charge);
        self::assertSame('ch_123', $charge->id);
    }

    public function testRequestWithClientStripeVersion()
    {
        $client = new BaseStripeClient([
            'api_key' => 'sk_test_client',
            'stripe_version' => '2020-03-02',
            'api_base' => MOCK_URL,
        ]);
        $charge = $client->request('get', '/v1/charges/ch_123', [], []);
        self::assertNotNull($charge);
        self::assertSame('2020-03-02', $this->optsReflector->getValue($charge)->headers['Stripe-Version']);
    }

    public function testRequestWithOptsStripeVersion()
    {
        $client = new BaseStripeClient([
            'api_key' => 'sk_test_client',
            'stripe_version' => '2020-03-02',
            'api_base' => MOCK_URL,
        ]);
        $charge = $client->request('get', '/v1/charges/ch_123', [], ['stripe_version' => '2019-12-03']);
        self::assertNotNull($charge);
        self::assertSame('2019-12-03', $this->optsReflector->getValue($charge)->headers['Stripe-Version']);
    }

    public function testRequestWithClientStripeAccount()
    {
        $client = new BaseStripeClient([
            'api_key' => 'sk_test_client',
            'stripe_account' => 'acct_123',
            'api_base' => MOCK_URL,
        ]);
        $charge = $client->request('get', '/v1/charges/ch_123', [], []);
        self::assertNotNull($charge);
        self::assertSame('acct_123', $this->optsReflector->getValue($charge)->headers['Stripe-Account']);
    }

    public function testRequestWithOptsStripeAccount()
    {
        $client = new BaseStripeClient([
            'api_key' => 'sk_test_client',
            'stripe_account' => 'acct_123',
            'api_base' => MOCK_URL,
        ]);
        $charge = $client->request('get', '/v1/charges/ch_123', [], ['stripe_account' => 'acct_456']);
        self::assertNotNull($charge);
        self::assertSame('acct_456', $this->optsReflector->getValue($charge)->headers['Stripe-Account']);
    }

    public function testRequestWithBareClientDoesNotInheritGlobalStripeAccount()
    {
        Stripe::setAccountId('acct_global');

        $this->curlClientStub->expects(self::once())
            ->method('executeRequestWithRetries')
            ->willReturnCallback(static function ($opts, $url) {
                self::assertContains('Authorization: Bearer sk_test_client', $opts[\CURLOPT_HTTPHEADER]);
                foreach ($opts[\CURLOPT_HTTPHEADER] as $header) {
                    self::assertStringStartsNotWith('Stripe-Account', $header);
                }

                return [json_encode(['id' => 'ch_123', 'object' => 'charge']), 200, []];
            })
        ;
        ApiRequestor::setHttpClient($this->curlClientStub);

        $client = new BaseStripeClient(['api_key' => 'sk_test_client', 'api_base' => MOCK_URL]);
        $client->request('get', '/v1/charges/ch_123', [], []);
    }

    public function testRequestWithClientStripeAccountNullDoesNotInheritGlobalStripeAccount()
    {
        Stripe::setAccountId('acct_global');

        $this->curlClientStub->expects(self::once())
            ->method('executeRequestWithRetries')
            ->willReturnCallback(static function ($opts, $url) {
                self::assertContains('Authorization: Bearer sk_test_client', $opts[\CURLOPT_HTTPHEADER]);
                foreach ($opts[\CURLOPT_HTTPHEADER] as $header) {
                    self::assertStringStartsNotWith('Stripe-Account', $header);
                }

                return [json_encode(['id' => 'ch_123', 'object' => 'charge']), 200, []];
            })
        ;
        ApiRequestor::setHttpClient($this->curlClientStub);

        $client = new BaseStripeClient([
            'api_key' => 'sk_test_client',
            'stripe_account' => null,
            'api_base' => MOCK_URL,
        ]);
        $client->request('get', '/v1/charges/ch_123', [], []);
    }

    public function testRequestWithOptsStripeAccountNullDoesNotInheritGlobalStripeAccount()
    {
        Stripe::setAccountId('acct_global');

        $this->curlClientStub->expects(self::once())
            ->method('executeRequestWithRetries')
            ->willReturnCallback(static function ($opts, $url) {
                self::assertContains('Authorization: Bearer sk_test_client', $opts[\CURLOPT_HTTPHEADER]);
                foreach ($opts[\CURLOPT_HTTPHEADER] as $header) {
                    self::assertStringStartsNotWith('Stripe-Account', $header);
                }

                return [json_encode(['id' => 'ch_123', 'object' => 'charge']), 200, []];
            })
        ;
        ApiRequestor::setHttpClient($this->curlClientStub);

        $client = new BaseStripeClient(['api_key' => 'sk_test_client', 'api_base' => MOCK_URL]);
        $client->request('get', '/v1/charges/ch_123', [], ['stripe_account' => null]);
    }

    public function testRequestCollectionWithClientApiKey()
    {
        $client = new BaseStripeClient(['api_key' => 'sk_test_client', 'api_base' => MOCK_URL]);
        $charges = $client->requestCollection('get', '/v1/charges', [], []);
        self::assertNotNull($charges);
        self::assertSame('sk_test_client', $this->optsReflector->getValue($charges)->apiKey);
    }

    public function testRequestCollectionThrowsForNonList()
    {
        $this->expectException(Exception\UnexpectedValueException::class);
        $this->expectExceptionMessage('Expected to receive `Stripe\Collection` object from Stripe API. Instead received `Stripe\Charge`.');

        $client = new BaseStripeClient(['api_key' => 'sk_test_client', 'api_base' => MOCK_URL]);
        $client->requestCollection('get', '/v1/charges/ch_123', [], []);
    }

    public function testRequestWithOptsInParamsWarns()
    {
        $this->compatExpectWarning(self::compatWarningClass());
        $this->expectExceptionMessage('Options found in $params: api_key, stripe_account, api_base. Options should be '
            . 'passed in their own array after $params. (HINT: pass an empty array to $params if you do not have any.)');
        $client = new BaseStripeClient([
            'api_key' => 'sk_test_client',
            'stripe_account' => 'acct_123',
            'api_base' => MOCK_URL,
        ]);
        $charge = $client->request(
            'get',
            '/v1/charges/ch_123',
            [
                'api_key' => 'sk_test_client',
                'stripe_account' => 'acct_123',
                'api_base' => MOCK_URL,
            ],
            ['stripe_account' => 'acct_456']
        );
        self::assertNotNull($charge);
        self::assertSame('acct_456', $this->optsReflector->getValue($charge)->headers['Stripe-Account']);
    }

    public function testRequestWithNoVersionDefaultsToPinnedVersion()
    {
        $client = new BaseStripeClient([
            'api_key' => 'sk_test_client',
            'api_base' => MOCK_URL,
        ]);
        $this->expectsRequest('get', '/v1/charges/ch_123', null, [
            'Stripe-Version: ' . ApiVersion::CURRENT,
        ]);
        $charge = $client->request(
            'get',
            '/v1/charges/ch_123',
            [],
            []
        );
    }

    public function testJsonRawRequestGetWithURLParams()
    {
        $this->curlClientStub->method('executeRequestWithRetries')
            ->willReturn(['{}', 200, []])
        ;

        $opts = null;
        $this->curlClientStub->expects(self::once())
            ->method('executeRequestWithRetries')
            ->with(self::callback(static function ($opts_) use (&$opts) {
                $opts = $opts_;

                return true;
            }), MOCK_URL . '/v1/xyz?foo=bar')
        ;

        ApiRequestor::setHttpClient($this->curlClientStub);
        $client = new BaseStripeClient([
            'api_key' => 'sk_test_client',
            'stripe_account' => 'acct_123',
            'api_base' => MOCK_URL,
        ]);
        $client->rawRequest('get', '/v1/xyz?foo=bar', null, []);
        self::assertArrayNotHasKey(\CURLOPT_POST, $opts);
        self::assertArrayNotHasKey(\CURLOPT_POSTFIELDS, $opts);
        $content_type = null;
        $stripe_version = null;
        foreach ($opts[\CURLOPT_HTTPHEADER] as $header) {
            if (self::headerStartsWith($header, 'Content-Type:')) {
                $content_type = $header;
            }
            if (self::headerStartsWith($header, 'Stripe-Version:')) {
                $stripe_version = $header;
            }
        }
        // The library sends Content-Type even with no body, so assert this
        // But it would be more correct to not send Content-Type
        self::assertSame('Content-Type: application/x-www-form-urlencoded', $content_type);
        self::assertSame('Stripe-Version: ' . ApiVersion::CURRENT, $stripe_version);
    }

    public function testRawRequestUsageTelemetry()
    {
        Stripe::setEnableTelemetry(true);
        $this->curlClientStub->method('executeRequestWithRetries')
            ->willReturn(['{}', 200, ['request-id' => 'req_123']])
        ;

        $this->curlClientStub->expects(self::once())
            ->method('executeRequestWithRetries')
            ->with(self::callback(static function ($opts) {
                return true;
            }), MOCK_URL . '/v1/xyz')
        ;
        ApiRequestor::setHttpClient($this->curlClientStub);
        $client = new BaseStripeClient([
            'api_key' => 'sk_test_client',
            'api_base' => MOCK_URL,
        ]);
        $client->rawRequest('post', '/v1/xyz', [], []);
        // Can't use ->getStaticPropertyValue because this has a bug until PHP 7.4.9: https://bugs.php.net/bug.php?id=69804
        self::assertSame(['raw_request', 'sdk_namespace:not_applicable'], $this->apiRequestorReflector->getStaticProperties()['requestTelemetry']->usage);
    }

    public function testJsonRawRequestPost()
    {
        $this->curlClientStub->method('executeRequestWithRetries')
            ->willReturn(['{"object": "xyz", "isPHPBestLanguage": true, "abc": {"object": "abc", "a": 2}}', 200, []])
        ;

        $this->curlClientStub->expects(self::once())
            ->method('executeRequestWithRetries')
            ->with(self::callback(function ($opts) {
                $this->assertSame(1, $opts[\CURLOPT_POST]);
                $this->assertSame('{"foo":"bar","baz":{"qux":false}}', $opts[\CURLOPT_POSTFIELDS]);
                $this->assertContains('Content-Type: application/json', $opts[\CURLOPT_HTTPHEADER]);

                return true;
            }), MOCK_URL . '/v2/xyz')
        ;

        ApiRequestor::setHttpClient($this->curlClientStub);
        $client = new BaseStripeClient([
            'api_key' => 'sk_test_client',
            'stripe_account' => 'acct_123',
            'api_base' => MOCK_URL,
        ]);
        $params = ['foo' => 'bar', 'baz' => ['qux' => false]];
        $resp = $client->rawRequest('post', '/v2/xyz', $params, []);

        $xyz = $client->deserialize($resp->body, 'v2');

        self::assertSame('xyz', $xyz->object); // @phpstan-ignore-line
        self::assertTrue($xyz->isPHPBestLanguage); // @phpstan-ignore-line
        self::assertSame(2, $xyz->abc->a); // @phpstan-ignore-line
        self::assertInstanceof(StripeObject::class, $xyz->abc); // @phpstan-ignore-line
    }

    public function testFormRawRequestPost()
    {
        $this->curlClientStub->method('executeRequestWithRetries')
            ->willReturn(['{}', 200, []])
        ;

        $this->curlClientStub->expects(self::once())
            ->method('executeRequestWithRetries')
            ->with(self::callback(function ($opts) {
                $this->assertSame(1, $opts[\CURLOPT_POST]);
                $this->assertSame('foo=bar&baz[qux]=false', $opts[\CURLOPT_POSTFIELDS]);
                $this->assertContains('Content-Type: application/x-www-form-urlencoded', $opts[\CURLOPT_HTTPHEADER]);

                return true;
            }), MOCK_URL . '/v1/xyz')
        ;

        ApiRequestor::setHttpClient($this->curlClientStub);
        $client = new BaseStripeClient([
            'api_key' => 'sk_test_client',
            'stripe_account' => 'acct_123',
            'api_base' => MOCK_URL,
        ]);
        $params = ['foo' => 'bar', 'baz' => ['qux' => false]];
        $client->rawRequest('post', '/v1/xyz', $params, []);
    }

    public function testJsonRawRequestGetWithNonNullParams()
    {
        $client = new BaseStripeClient([
            'api_key' => 'sk_test_client',
            'stripe_account' => 'acct_123',
            'api_base' => MOCK_URL,
        ]);
        $params = [];
        $this->expectException(Exception\InvalidArgumentException::class);
        $this->expectExceptionMessage('Error: rawRequest only supports $params on post requests. Please pass null and add your parameters to $path');
        $client->rawRequest('get', '/v2/xyz', $params, []);
    }

    public function testRawRequestWithStripeContextOption()
    {
        $this->curlClientStub->method('executeRequestWithRetries')
            ->willReturn(['{}', 200, []])
        ;

        $this->curlClientStub->expects(self::once())
            ->method('executeRequestWithRetries')
            ->with(self::callback(function ($opts) {
                $this->assertContains('Stripe-Context: acct_456', $opts[\CURLOPT_HTTPHEADER]);

                return true;
            }), MOCK_URL . '/v2/xyz')
        ;

        ApiRequestor::setHttpClient($this->curlClientStub);
        $client = new BaseStripeClient([
            'api_key' => 'sk_test_client',
            'stripe_account' => 'acct_123',
            'api_base' => MOCK_URL,
        ]);
        $params = [];
        $client->rawRequest('post', '/v2/xyz', $params, [
            'stripe_context' => 'acct_456',
        ]);
    }

    public function testReqOverridesClientContext()
    {
        $this->curlClientStub->method('executeRequestWithRetries')
            ->willReturn(['{}', 200, []])
        ;

        $this->curlClientStub->expects(self::once())
            ->method('executeRequestWithRetries')
            ->with(self::callback(function ($opts) {
                foreach ($opts[\CURLOPT_HTTPHEADER] as $header) {
                    $this->assertStringStartsNotWith('Stripe-Context: ', $header);
                }

                return true;
            }), MOCK_URL . '/v2/xyz')
        ;

        ApiRequestor::setHttpClient($this->curlClientStub);
        $client = new BaseStripeClient([
            'api_key' => 'sk_test_client',
            'stripe_context' => new StripeContext(['acct_123']),
            'api_base' => MOCK_URL,
        ]);
        $params = [];
        $client->rawRequest('post', '/v2/xyz', $params, [
            // this should unset the header
            'stripe_context' => new StripeContext(),
        ]);
    }

    public function testV2GetRequest()
    {
        $this->curlClientStub->method('executeRequestWithRetries')
            ->willReturn(['{"object": "v2.billing.meter_event_session"}', 200, []])
        ;

        $this->curlClientStub->expects(self::once())
            ->method('executeRequestWithRetries')
            ->with(self::callback(function ($opts) {
                $this->assertSame(1, $opts[\CURLOPT_HTTPGET]);

                // The library sends Content-Type even with no body, so assert this
                // But it would be more correct to not send Content-Type
                $this->assertContains('Content-Type: application/json', $opts[\CURLOPT_HTTPHEADER]);

                return true;
            }), MOCK_URL . '/v2/billing/meter_event_session')
        ;

        ApiRequestor::setHttpClient($this->curlClientStub);
        $client = new BaseStripeClient([
            'api_key' => 'sk_test_client',
            'stripe_version' => '2222-22-22.preview-v2',
            'api_base' => MOCK_URL,
        ]);
        $meterEventSession = $client->request('get', '/v2/billing/meter_event_session', [], []);
        self::assertNotNull($meterEventSession);
        self::assertInstanceOf(V2\Billing\MeterEventSession::class, $meterEventSession);
    }

    public function testV2GetRequestUnsetContext()
    {
        $this->curlClientStub->method('executeRequestWithRetries')
            ->willReturn(['{"object": "v2.billing.meter_event_session"}', 200, []])
        ;

        $this->curlClientStub->expects(self::once())
            ->method('executeRequestWithRetries')
            ->with(self::callback(function ($opts) {
                foreach ($opts[\CURLOPT_HTTPHEADER] as $header) {
                    $this->assertStringStartsNotWith('Stripe-Context: ', $header);
                }

                return true;
            }), MOCK_URL . '/v2/billing/meter_event_session')
        ;

        ApiRequestor::setHttpClient($this->curlClientStub);
        $client = new BaseStripeClient([
            'api_key' => 'sk_test_client',
            'stripe_version' => '2222-22-22.preview-v2',
            'api_base' => MOCK_URL,
            'stripe_context' => new StripeContext(['acct_123']),
        ]);
        $meterEventSession = $client->request('get', '/v2/billing/meter_event_session', [], [
            'stripe_context' => new StripeContext(),
        ]);
        self::assertNotNull($meterEventSession);
        self::assertInstanceOf(V2\Billing\MeterEventSession::class, $meterEventSession);
    }

    public function testV2GetRequestOverwritesContext()
    {
        $this->curlClientStub->method('executeRequestWithRetries')
            ->willReturn(['{"object": "v2.billing.meter_event_session"}', 200, []])
        ;

        $this->curlClientStub->expects(self::once())
            ->method('executeRequestWithRetries')
            ->with(self::callback(function ($opts) {
                $this->assertContains('Stripe-Context: acct_456', $opts[\CURLOPT_HTTPHEADER]);

                return true;
            }), MOCK_URL . '/v2/billing/meter_event_session')
        ;

        ApiRequestor::setHttpClient($this->curlClientStub);
        $client = new BaseStripeClient([
            'api_key' => 'sk_test_client',
            'stripe_version' => '2222-22-22.preview-v2',
            'api_base' => MOCK_URL,
            'stripe_context' => new StripeContext(['acct_123']),
        ]);
        $meterEventSession = $client->request('get', '/v2/billing/meter_event_session', [], [
            'stripe_context' => new StripeContext(['acct_456']),
        ]);
        self::assertNotNull($meterEventSession);
        self::assertInstanceOf(V2\Billing\MeterEventSession::class, $meterEventSession);
    }

    public function testV2PostRequest()
    {
        $this->curlClientStub->method('executeRequestWithRetries')
            ->willReturn(['{"object": "v2.billing.meter_event_session"}', 200, []])
        ;

        $this->curlClientStub->expects(self::once())
            ->method('executeRequestWithRetries')
            ->with(self::callback(function ($opts) {
                $this->assertSame(1, $opts[\CURLOPT_POST]);
                $this->assertSame('{"foo":"bar"}', $opts[\CURLOPT_POSTFIELDS]);
                $this->assertContains('Content-Type: application/json', $opts[\CURLOPT_HTTPHEADER]);

                return true;
            }), MOCK_URL . '/v2/billing/meter_event_session')
        ;

        ApiRequestor::setHttpClient($this->curlClientStub);
        $client = new BaseStripeClient([
            'api_key' => 'sk_test_client',
            'stripe_version' => '2222-22-22.preview-v2',
            'api_base' => MOCK_URL,
        ]);

        $meterEventSession = $client->request('post', '/v2/billing/meter_event_session', ['foo' => 'bar'], []);
        self::assertNotNull($meterEventSession);
        self::assertInstanceOf(V2\Billing\MeterEventSession::class, $meterEventSession);
    }

    public function testV2PostRequestWithEmptyParams()
    {
        $this->curlClientStub->method('executeRequestWithRetries')
            ->willReturn(['{"object": "v2.billing.meter_event_session"}', 200, []])
        ;

        $this->curlClientStub->expects(self::once())
            ->method('executeRequestWithRetries')
            ->with(self::callback(function ($opts) {
                $this->assertSame(1, $opts[\CURLOPT_POST]);
                $this->assertSame('', $opts[\CURLOPT_POSTFIELDS]);
                $this->assertContains('Content-Type: application/json', $opts[\CURLOPT_HTTPHEADER]);

                return true;
            }), MOCK_URL . '/v2/billing/meter_event_session')
        ;

        ApiRequestor::setHttpClient($this->curlClientStub);
        $client = new BaseStripeClient([
            'api_key' => 'sk_test_client',
            'stripe_version' => '2222-22-22.preview-v2',
            'api_base' => MOCK_URL,
        ]);

        $meterEventSession = $client->request('post', '/v2/billing/meter_event_session', [], []);
        self::assertNotNull($meterEventSession);
        self::assertInstanceOf(V2\Billing\MeterEventSession::class, $meterEventSession);
    }

    public function testV2RequestWithClientStripeContext()
    {
        $this->curlClientStub->method('executeRequestWithRetries')
            ->willReturn(['{"object": "account"}', 200, []])
        ;

        $this->curlClientStub->expects(self::once())
            ->method('executeRequestWithRetries')
            ->with(self::callback(function ($opts) {
                $this->assertContains('Stripe-Context: acct_123', $opts[\CURLOPT_HTTPHEADER]);

                return true;
            }), MOCK_URL . '/v2/accounts')
        ;

        ApiRequestor::setHttpClient($this->curlClientStub);
        $client = new BaseStripeClient([
            'api_key' => 'sk_test_client',
            'stripe_context' => 'acct_123',
            'api_base' => MOCK_URL,
        ]);

        $client->request('post', '/v2/accounts', [], []);
    }

    public function testV2RequestWithOptsStripeContext()
    {
        $this->curlClientStub->method('executeRequestWithRetries')
            ->willReturn(['{"object": "account"}', 200, []])
        ;

        $this->curlClientStub->expects(self::once())
            ->method('executeRequestWithRetries')
            ->with(self::callback(function ($opts) {
                $this->assertContains('Stripe-Context: acct_456', $opts[\CURLOPT_HTTPHEADER]);

                return true;
            }), MOCK_URL . '/v2/accounts')
        ;

        ApiRequestor::setHttpClient($this->curlClientStub);
        $client = new BaseStripeClient([
            'api_key' => 'sk_test_client',
            'stripe_context' => 'acct_123',
            'api_base' => MOCK_URL,
        ]);

        $client->request('post', '/v2/accounts', [], ['stripe_context' => 'acct_456']);
    }

    private function assertAppInfo($ua, $ua_dict, $headers)
    {
        self::assertContains($ua, $headers);
        foreach ($headers as $element) {
            if (strpos($element, 'X-Stripe-Client-User-Agent')) {
                self::assertStringContainsString($ua_dict, $element);

                break;
            }
        }
    }

    public function testSetClientAppInfo()
    {
        $curlClientStub = $this->getMockBuilder(HttpClient\CurlClient::class)
            ->setMethods(['executeRequestWithRetries'])
            ->getMock()
        ;

        $curlClientStub->method('executeRequestWithRetries')
            ->willReturn(['{"object": "charge"}', 200, []])
        ;

        $curlClientStub->expects(self::once())
            ->method('executeRequestWithRetries')
            ->with(self::callback(function ($opts) {
                $this->assertAppInfo(
                    'User-Agent: Stripe/v1 PhpBindings/' . Stripe::VERSION . ' MyTestApp/1.2.34 (https://mytestapp.example)',
                    '{"name": "MyTestApp","version":"1.2.34","url":"https://mytestapp.example","partner_id":"partner_1234"}',
                    $opts[\CURLOPT_HTTPHEADER]
                );

                return true;
            }), MOCK_URL . '/v1/charges/ch_123')
        ;
        $appInfo = [
            'name' => 'MyTestApp',
            'version' => '1.2.34',
            'url' => 'https://mytestapp.example',
            'partner_id' => 'partner_1234',
        ];
        ApiRequestor::setHttpClient($curlClientStub);
        $client = new BaseStripeClient([
            'api_key' => 'sk_test_appinfo',
            'api_base' => MOCK_URL,
            'app_info' => $appInfo,
        ]);

        $client->request('get', '/v1/charges/ch_123', [], []);
    }

    public function testSetClientAppInfoOnlyName()
    {
        $curlClientStub = $this->getMockBuilder(HttpClient\CurlClient::class)
            ->setMethods(['executeRequestWithRetries'])
            ->getMock()
        ;

        $curlClientStub->method('executeRequestWithRetries')
            ->willReturn(['{"object": "charge"}', 200, []])
        ;

        $curlClientStub->expects(self::once())
            ->method('executeRequestWithRetries')
            ->with(self::callback(function ($opts) {
                $this->assertAppInfo(
                    'User-Agent: Stripe/v1 PhpBindings/' . Stripe::VERSION . ' MyTestApp',
                    '{"name": "MyTestApp"}',
                    $opts[\CURLOPT_HTTPHEADER]
                );

                return true;
            }), MOCK_URL . '/v1/charges/ch_123')
        ;
        ApiRequestor::setHttpClient($curlClientStub);
        $client = new BaseStripeClient([
            'api_key' => 'sk_test_appinfo',
            'api_base' => MOCK_URL,
            'app_info' => [
                'name' => 'MyTestApp',
            ],
        ]);
        $client->request('get', '/v1/charges/ch_123', [], []);
    }

    public function testClientAppInfoFallsBackToGlobal()
    {
        $curlClientStub = $this->getMockBuilder(HttpClient\CurlClient::class)
            ->setMethods(['executeRequestWithRetries'])
            ->getMock()
        ;

        $curlClientStub->method('executeRequestWithRetries')
            ->willReturn(['{"object": "charge"}', 200, []])
        ;

        $curlClientStub->expects(self::once())
            ->method('executeRequestWithRetries')
            ->with(self::callback(function ($opts) {
                $this->assertAppInfo(
                    'User-Agent: Stripe/v1 PhpBindings/' . Stripe::VERSION . ' MyTestApp/1.2.34 (https://mytestapp.example)',
                    '{"name": "MyTestApp","version":"1.2.34","url":"https://mytestapp.example"}',
                    $opts[\CURLOPT_HTTPHEADER]
                );

                return true;
            }), MOCK_URL . '/v1/charges/ch_123')
        ;
        ApiRequestor::setHttpClient($curlClientStub);
        Stripe::setAppInfo('MyTestApp', '1.2.34', 'https://mytestapp.example');
        $client = new BaseStripeClient([
            'api_key' => 'sk_test_appinfo',
            'api_base' => MOCK_URL,
        ]);
        $client->request('get', '/v1/charges/ch_123', [], []);
    }

    public function testClientAppInfoOverridesGlobal()
    {
        $curlClientStub = $this->getMockBuilder(HttpClient\CurlClient::class)
            ->setMethods(['executeRequestWithRetries'])
            ->getMock()
        ;

        $curlClientStub->method('executeRequestWithRetries')
            ->willReturn(['{"object": "charge"}', 200, []])
        ;

        $curlClientStub->expects(self::once())
            ->method('executeRequestWithRetries')
            ->with(self::callback(function ($opts) {
                $headers = $opts[\CURLOPT_HTTPHEADER];
                $this->assertAppInfo(
                    'User-Agent: Stripe/v1 PhpBindings/' . Stripe::VERSION . ' MyTestApp/2.3.45 (https://mytestapp.example)',
                    '{"name": "MyTestApp","version":"2.3.45","url":"https://mytestapp.example"}',
                    $opts[\CURLOPT_HTTPHEADER]
                );

                return true;
            }), MOCK_URL . '/v1/charges/ch_123')
        ;

        ApiRequestor::setHttpClient($curlClientStub);
        Stripe::setAppInfo('NotMyTestApp', '1.2.34', 'https://notmytestapp.example');
        $client = new BaseStripeClient([
            'api_key' => 'sk_test_appinfo',
            'api_base' => MOCK_URL,
            'app_info' => [
                'name' => 'MyTestApp',
                'version' => '2.3.45',
                'url' => 'https://mytestapp.example',
            ],
        ]);

        $client->request('get', '/v1/charges/ch_123', [], []);
    }

    public function testConfigValidationFindsExtraAppInfoKeys()
    {
        $this->expectException(Exception\InvalidArgumentException::class);
        $client = new BaseStripeClient([
            'api_key' => 'sk_test_appinfo',
            'app_info' => [
                'name' => 'MyTestApp',
                'foo' => 'bar',
            ],
        ]);
    }

    public function testParseEventNotification()
    {
        $jsonEvent = [
            'id' => 'evt_234',
            'object' => 'v2.core.event',
            'type' => 'v1.billing.meter.error_report_triggered',
            'created' => '2022-02-15T00:27:45.330Z',
            'context' => 'acct_123',
            'livemode' => false,
            'related_object' => [
                'id' => 'meter_123',
                'type' => 'billing.meter',
                'url' => '/v1/financial_accounts/meter_123',
            ],
        ];

        $eventData = json_encode($jsonEvent);
        $client = new BaseStripeClient(['api_key' => 'sk_test_client', 'api_base' => MOCK_URL, 'stripe_account' => 'acc_123']);

        $sigHeader = WebhookSignature::generateSignatureHeader($eventData, WebhookTest::SECRET);
        $event = $client->parseEventNotification($eventData, $sigHeader, WebhookTest::SECRET);

        self::assertSame('evt_234', $event->id);
        self::assertSame('v2.core.event', $event->object);
        self::assertSame('v1.billing.meter.error_report_triggered', $event->type);
        self::assertSame('acct_123', (string) $event->context);
        self::assertSame('2022-02-15T00:27:45.330Z', $event->created);
        self::assertFalse($event->livemode);

        self::assertInstanceOf(V1BillingMeterErrorReportTriggeredEventNotification::class, $event);

        // @var V1BillingMeterErrorReportTriggeredEventNotification $event
        self::assertInstanceOf(RelatedObject::class, $event->related_object);
        self::assertSame('meter_123', $event->related_object->id);
    }

    public function testEventFetchedRelatedObjectRetainsContext()
    {
        $requests = [];
        $this->curlClientStub->expects(self::exactly(2))
            ->method('executeRequestWithRetries')
            ->willReturnCallback(static function ($opts, $url) use (&$requests) {
                $requests[] = [$opts, $url];
                $deleted = false !== strpos($url, '/v1/products/prod_shared')
                    && isset($opts[\CURLOPT_CUSTOMREQUEST])
                    && 'DELETE' === $opts[\CURLOPT_CUSTOMREQUEST];

                return [json_encode([
                    'id' => 'prod_shared',
                    'object' => 'product',
                    'deleted' => $deleted,
                ]), 200, []];
            })
        ;
        ApiRequestor::setHttpClient($this->curlClientStub);

        $payload = json_encode([
            'id' => 'evt_123',
            'object' => 'v2.core.event',
            'type' => 'v1.product.updated',
            'created' => '2022-02-15T00:27:45.330Z',
            'context' => 'acct_child',
            'related_object' => [
                'id' => 'prod_shared',
                'type' => 'product',
                'url' => '/v1/products/prod_shared',
            ],
        ]);
        $client = new BaseStripeClient([
            'api_key' => 'sk_test_client',
            'api_base' => MOCK_URL,
            'stripe_account' => 'acct_platform',
            'stripe_context' => 'ctx_platform',
        ]);
        $signature = WebhookSignature::generateSignatureHeader($payload, WebhookTest::SECRET);

        $notification = $client->parseEventNotification($payload, $signature, WebhookTest::SECRET);
        self::assertInstanceOf(V1ProductUpdatedEventNotification::class, $notification);
        $product = $notification->fetchRelatedObject();
        $product->delete();

        self::assertCount(2, $requests);
        foreach ($requests as [$opts, $url]) {
            self::assertSame(MOCK_URL . '/v1/products/prod_shared', $url);
            self::assertContains('Authorization: Bearer sk_test_client', $opts[\CURLOPT_HTTPHEADER]);
            self::assertContains('Stripe-Context: acct_child', $opts[\CURLOPT_HTTPHEADER]);
            self::assertNotContains('Stripe-Account: acct_platform', $opts[\CURLOPT_HTTPHEADER]);
        }
    }

    public function testEventRetrievedDirectlyFetchedRelatedObjectRetainsContext()
    {
        $requests = [];
        $this->curlClientStub->expects(self::exactly(3))
            ->method('executeRequestWithRetries')
            ->willReturnCallback(static function ($opts, $url) use (&$requests) {
                $requests[] = [$opts, $url];
                if (false !== strpos($url, '/v2/core/events/')) {
                    return [json_encode([
                        'id' => 'evt_123',
                        'object' => 'v2.core.event',
                        'type' => 'v1.product.updated',
                        'created' => '2022-02-15T00:27:45.330Z',
                        'context' => 'acct_child',
                        'related_object' => [
                            'id' => 'prod_shared',
                            'type' => 'product',
                            'url' => '/v1/products/prod_shared',
                        ],
                    ]), 200, []];
                }

                $deleted = isset($opts[\CURLOPT_CUSTOMREQUEST]) && 'DELETE' === $opts[\CURLOPT_CUSTOMREQUEST];

                return [json_encode([
                    'id' => 'prod_shared',
                    'object' => 'product',
                    'deleted' => $deleted,
                ]), 200, []];
            })
        ;
        ApiRequestor::setHttpClient($this->curlClientStub);

        $client = new BaseStripeClient([
            'api_key' => 'sk_test_client',
            'api_base' => MOCK_URL,
            'stripe_account' => 'acct_platform',
            'stripe_context' => 'ctx_platform',
        ]);

        // Unlike testEventFetchedRelatedObjectRetainsContext above, this event is
        // fetched directly by ID rather than parsed from a webhook payload.
        $event = $client->request('get', '/v2/core/events/evt_123', [], null);
        self::assertInstanceOf(V1ProductUpdatedEvent::class, $event);

        $product = $event->fetchRelatedObject();
        $product->delete();

        self::assertCount(3, $requests);
        // Skip $requests[0], the initial retrieval of the event itself, which
        // legitimately uses the client's own default account and context.
        foreach (\array_slice($requests, 1) as [$opts, $url]) {
            self::assertSame(MOCK_URL . '/v1/products/prod_shared', $url);
            self::assertContains('Authorization: Bearer sk_test_client', $opts[\CURLOPT_HTTPHEADER]);
            self::assertContains('Stripe-Context: acct_child', $opts[\CURLOPT_HTTPHEADER]);
            self::assertNotContains('Stripe-Account: acct_platform', $opts[\CURLOPT_HTTPHEADER]);
        }
    }

    public function testEventRetrievedDirectlyFetchedRelatedObjectDoesNotInheritGlobalStripeAccount()
    {
        // Unlike testEventRetrievedDirectlyFetchedRelatedObjectRetainsContext above, this
        // covers the process-global Stripe::$accountId, not the client's own stripe_account.
        // Event::refreshFrom() clears the carried-over Stripe-Account header so it doesn't
        // leak the client's own account onto the event's scoped context; this test confirms
        // that clearing isn't itself silently refilled by the global fallback.
        Stripe::setAccountId('acct_global');

        $requests = [];
        $this->curlClientStub->expects(self::exactly(2))
            ->method('executeRequestWithRetries')
            ->willReturnCallback(static function ($opts, $url) use (&$requests) {
                $requests[] = [$opts, $url];
                if (false !== strpos($url, '/v2/core/events/')) {
                    return [json_encode([
                        'id' => 'evt_123',
                        'object' => 'v2.core.event',
                        'type' => 'v1.product.updated',
                        'created' => '2022-02-15T00:27:45.330Z',
                        'context' => 'acct_child',
                        'related_object' => [
                            'id' => 'prod_shared',
                            'type' => 'product',
                            'url' => '/v1/products/prod_shared',
                        ],
                    ]), 200, []];
                }

                return [json_encode([
                    'id' => 'prod_shared',
                    'object' => 'product',
                ]), 200, []];
            })
        ;
        ApiRequestor::setHttpClient($this->curlClientStub);

        $client = new BaseStripeClient(['api_key' => 'sk_test_client', 'api_base' => MOCK_URL]);

        $event = $client->request('get', '/v2/core/events/evt_123', [], null);
        self::assertInstanceOf(V1ProductUpdatedEvent::class, $event);

        $event->fetchRelatedObject();

        self::assertCount(2, $requests);
        [$opts, $url] = $requests[1];
        self::assertSame(MOCK_URL . '/v1/products/prod_shared', $url);
        self::assertContains('Stripe-Context: acct_child', $opts[\CURLOPT_HTTPHEADER]);
        foreach ($opts[\CURLOPT_HTTPHEADER] as $header) {
            self::assertStringStartsNotWith('Stripe-Account', $header);
        }
    }

    /**
     * Codegen emits `const RELATED_OBJECT_CLASS = \Stripe\RelatedSingletonObject::class`
     * on singleton event notifications. No such event exists in the spec yet, so stand in
     * for one with the same shape codegen produces and check the base constructor's late
     * static binding picks it up.
     */
    public function testRelatedObjectClassOverrideSelectsSingletonObject()
    {
        $json = [
            'id' => 'evt_234',
            'object' => 'v2.core.event',
            'type' => 'v1.balance.available',
            'created' => '2022-02-15T00:27:45.330Z',
            'livemode' => false,
            'related_object' => [
                'id' => null,
                'type' => 'balance',
                'url' => '/v1/balance',
            ],
        ];
        $client = new BaseStripeClient(['api_key' => 'sk_test_client', 'api_base' => MOCK_URL]);

        $notification = new class($json, $client) extends V2\Core\EventNotification {
            const RELATED_OBJECT_CLASS = RelatedSingletonObject::class;
            public $related_object;
        };

        self::assertInstanceOf(RelatedSingletonObject::class, $notification->related_object);
        self::assertSame('balance', $notification->related_object->type);
        self::assertSame('/v1/balance', $notification->related_object->url);

        // the base class default is unaffected
        self::assertSame(RelatedObject::class, V2\Core\EventNotification::RELATED_OBJECT_CLASS);
    }

    public function testRelatedSingletonObjectExposesNoId()
    {
        $related = new RelatedSingletonObject([
            'type' => 'balance',
            'url' => '/v1/balance',
        ]);

        self::assertSame('balance', $related->type);
        self::assertSame('/v1/balance', $related->url);
        self::assertFalse(property_exists($related, 'id'));
        self::assertSame(['type', 'url'], array_keys(get_object_vars($related)));
    }

    public function testParseUnknownEventNotification()
    {
        $jsonEvent = [
            'id' => 'evt_234',
            'object' => 'v2.core.event',
            'type' => 'imaginary',
            'livemode' => true,
            'created' => '2022-02-15T00:27:45.330Z',
        ];

        $eventData = json_encode($jsonEvent);
        $client = new BaseStripeClient(['api_key' => 'sk_test_client', 'api_base' => MOCK_URL, 'stripe_account' => 'acc_123']);

        $sigHeader = WebhookSignature::generateSignatureHeader($eventData, WebhookTest::SECRET);
        $event = $client->parseEventNotification($eventData, $sigHeader, WebhookTest::SECRET);

        self::assertSame('evt_234', $event->id);
        self::assertSame('imaginary', $event->type);
        self::assertNull($event->context);
        self::assertSame('2022-02-15T00:27:45.330Z', $event->created);
        self::assertTrue($event->livemode);

        self::assertInstanceOf(UnknownEventNotification::class, $event);
        // @var UnknownEventNotification $event
        self::assertNull($event->related_object);
        self::assertNull($event->fetchRelatedObject());
    }

    public function testEventNotificationSerializationAndDebugOutputOmitApiKey()
    {
        $notification = $this->parseMeterEventNotification('sk_test_notification_secret');

        foreach ($this->serializedAndDebugOutputs($notification) as $label => $output) {
            self::assertFalse(false !== \strpos($output, 'sk_test_notification_secret'), "{$label} contains the API key");
        }
        self::compatAssertStringContainsString('evt_234', \print_r($notification, true));
    }

    public function testUnserializedEventNotificationKeepsFieldsButCannotMakeRequests()
    {
        $restored = \unserialize(\serialize($this->parseMeterEventNotification('sk_test_notification_secret')));

        self::assertInstanceOf(V1BillingMeterErrorReportTriggeredEventNotification::class, $restored);
        self::assertSame('evt_234', $restored->id);
        self::assertSame('v1.billing.meter.error_report_triggered', $restored->type);
        self::assertSame('acct_123', (string) $restored->context);
        self::assertSame('/v1/billing/meters/meter_123', $restored->related_object->url);

        foreach (['fetchEvent', 'fetchRelatedObject'] as $method) {
            try {
                $restored->{$method}();
                self::fail("{$method} should throw on a restored notification");
            } catch (Exception\AuthenticationException $e) {
                self::compatAssertStringContainsString('parseEventNotification()', $e->getMessage());
            }
        }
    }

    public function testClientSerializationAndDebugOutputOmitApiKey()
    {
        $client = new StripeClient(['api_key' => 'sk_test_1234567890abcdefghijklmn']);

        foreach ($this->serializedAndDebugOutputs($client) as $label => $output) {
            self::assertFalse(false !== \strpos($output, 'sk_test_1234567890abcdefghijklmn'), "{$label} contains the API key");
        }
        self::compatAssertStringContainsString('sk_test_********************klmn', \print_r($client, true));
        self::assertNull(\unserialize(\serialize($client))->getApiKey());
    }

    public function testUnserializingLegacyClientDataDiscardsApiKey()
    {
        // Mirrors the default format older versions produced, before
        // BaseStripeClient defined __serialize().
        $config = \array_merge(BaseStripeClient::DEFAULT_CONFIG, ['api_key' => 'sk_test_legacy_secret']);
        $properties = [
            "\0Stripe\\BaseStripeClient\0config" => $config,
            "\0Stripe\\BaseStripeClient\0defaultOpts" => Util\RequestOptions::parse([]),
        ];
        $legacy = 'O:' . \strlen(StripeClient::class) . ':"' . StripeClient::class . '"' . \substr(\serialize($properties), 1);

        $restored = \unserialize($legacy);

        self::assertInstanceOf(StripeClient::class, $restored);
        self::assertNull($restored->getApiKey());
        self::assertSame(BaseStripeClient::DEFAULT_API_BASE, $restored->getApiBase());
    }

    public function testParseEventNotificationRejectsV1Payload()
    {
        $jsonEvent = [
            'id' => 'evt_234',
            'object' => 'event',
            'type' => 'charge.succeeded',
            'data' => ['object' => ['id' => 'ch_123', 'object' => 'charge']],
        ];

        $eventData = json_encode($jsonEvent);
        $client = new BaseStripeClient(['api_key' => 'sk_test_client', 'api_base' => MOCK_URL, 'stripe_account' => 'acc_123']);

        $sigHeader = WebhookSignature::generateSignatureHeader($eventData, WebhookTest::SECRET);

        try {
            $client->parseEventNotification($eventData, $sigHeader, WebhookTest::SECRET);
            self::fail('Expected UnexpectedValueException was not thrown');
        } catch (Exception\UnexpectedValueException $e) {
            self::compatAssertStringContainsString('constructEvent', $e->getMessage());
        }
    }

    public function testV2OverridesPreviewVersionIfPassedInRawRequestOptions()
    {
        $this->curlClientStub->method('executeRequestWithRetries')
            ->willReturn(['{"object": "account"}', 200, []])
        ;

        $this->curlClientStub->expects(self::once())
            ->method('executeRequestWithRetries')
            ->with(self::callback(function ($opts) {
                $this->assertContains('Stripe-Version: 2222-22-22.preview-v2', $opts[\CURLOPT_HTTPHEADER]);

                return true;
            }), MOCK_URL . '/v2/accounts/acct_123')
        ;

        ApiRequestor::setHttpClient($this->curlClientStub);
        $client = new BaseStripeClient([
            'api_key' => 'sk_test_client',
            'api_base' => MOCK_URL,
        ]);
        $params = [];
        $client->rawRequest('post', '/v2/accounts/acct_123', $params, [
            'stripe_version' => '2222-22-22.preview-v2',
        ]);
    }

    public function testV2OverridesPreviewVersionIfPassedInRequestOptions()
    {
        $this->curlClientStub->method('executeRequestWithRetries')
            ->willReturn(['{"object": "v2.billing.meter_event_session"}', 200, []])
        ;

        $this->curlClientStub->expects(self::once())
            ->method('executeRequestWithRetries')
            ->with(self::callback(function ($opts) {
                $this->assertContains('Stripe-Version: 2222-22-22.preview-v2', $opts[\CURLOPT_HTTPHEADER]);

                return true;
            }), MOCK_URL . '/v2/billing/meter_event_session/bmes_123')
        ;

        ApiRequestor::setHttpClient($this->curlClientStub);
        $client = new BaseStripeClient([
            'api_key' => 'sk_test_client',
            'api_base' => MOCK_URL,
        ]);
        $meterEventSession = $client->request('get', '/v2/billing/meter_event_session/bmes_123', [], ['stripe_version' => '2222-22-22.preview-v2']);
        self::assertNotNull($meterEventSession);
        self::assertInstanceOf(V2\Billing\MeterEventSession::class, $meterEventSession);
    }

    public function testV1AndV2Request()
    {
        $this->curlClientStub->method('executeRequestWithRetries')
            ->willReturnOnConsecutiveCalls(['{"object": "v2.billing.meter_event_session"}', 200, []], ['{"object": "billing.meter_event"}', 200, []])
        ;

        $this->curlClientStub
            ->method('executeRequestWithRetries')
            ->withConsecutive([self::callback(function ($opts) {
                $this->assertContains('Stripe-Version: ' . ApiVersion::CURRENT, $opts[\CURLOPT_HTTPHEADER]);

                return true;
            }), MOCK_URL . '/v2/billing/meter_event_session/bmes_123'], [
                self::callback(function ($opts) {
                    $this->assertContains('Stripe-Version: ' . ApiVersion::CURRENT, $opts[\CURLOPT_HTTPHEADER]);

                    return true;
                }),
                MOCK_URL . '/v1/billing/meter_event/bmes_123',
            ])
        ;

        ApiRequestor::setHttpClient($this->curlClientStub);
        $client = new BaseStripeClient([
            'api_key' => 'sk_test_client',
            'api_base' => MOCK_URL,
        ]);
        $meterEventSession = $client->request('get', '/v2/billing/meter_event_session/bmes_123', [], []);
        self::assertNotNull($meterEventSession);
        self::assertInstanceOf(V2\Billing\MeterEventSession::class, $meterEventSession);

        $meterEvent = $client->request('get', '/v1/billing/meter_event/bmes_123', [], []);
        self::assertNotNull($meterEvent);
        self::assertInstanceOf(Billing\MeterEvent::class, $meterEvent);
    }

    public function testV2RequestWithEmptyResponse()
    {
        $this->curlClientStub->method('executeRequestWithRetries')
            ->willReturn(['{}', 200, []])
        ;

        $this->curlClientStub->expects(self::once())
            ->method('executeRequestWithRetries')
            ->with(self::callback(static function ($opts) {
                return true;
            }), MOCK_URL . '/v2/billing/meter_event_stream')
        ;

        ApiRequestor::setHttpClient($this->curlClientStub);
        $client = new BaseStripeClient([
            'api_key' => 'sk_test_client',
            'stripe_version' => '2222-22-22.preview-v2',
            'api_base' => MOCK_URL,
        ]);

        $meterEventStream = $client->request('post', '/v2/billing/meter_event_stream', [], []);
        self::assertNotNull($meterEventStream);
        self::assertInstanceOf(StripeObject::class, $meterEventStream);
    }

    public function testRetriesIs0ByDefault()
    {
        $client = new BaseStripeClient('sk_test_123');
        self::assertSame(0, $client->getMaxNetworkRetries());
    }

    public function testClientReadsGlobalRetriesIfNoneProvided()
    {
        Stripe::setMaxNetworkRetries(2);
        $client = new BaseStripeClient('sk_test_123');

        self::assertSame(2, $client->getMaxNetworkRetries());
    }

    public function testClientPrefersLocalConfig()
    {
        Stripe::setMaxNetworkRetries(2);
        $client = new BaseStripeClient(['max_network_retries' => 3, 'api_key' => 'sk_test_123']);

        self::assertSame(3, $client->getMaxNetworkRetries());
    }

    public function testClientThrowsForNullRetriesValue()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->compatExpectExceptionMessageMatches('/max_network_retries.*int/');

        new BaseStripeClient(['max_network_retries' => null, 'stripe_api_key' => 'sk_test_123']);
    }

    private function parseMeterEventNotification($apiKey)
    {
        $payload = \json_encode([
            'id' => 'evt_234',
            'object' => 'v2.core.event',
            'type' => 'v1.billing.meter.error_report_triggered',
            'created' => '2022-02-15T00:27:45.330Z',
            'context' => 'acct_123',
            'livemode' => false,
            'related_object' => [
                'id' => 'meter_123',
                'type' => 'billing.meter',
                'url' => '/v1/billing/meters/meter_123',
            ],
        ]);
        $client = new StripeClient(['api_key' => $apiKey, 'api_base' => MOCK_URL]);
        $sigHeader = WebhookSignature::generateSignatureHeader($payload, WebhookTest::SECRET);

        return $client->parseEventNotification($payload, $sigHeader, WebhookTest::SECRET);
    }

    /**
     * @param object $value
     *
     * @return array<string, string>
     */
    private function serializedAndDebugOutputs($value)
    {
        \ob_start();
        \var_dump($value);
        $varDump = \ob_get_clean();

        return [
            'serialize' => \serialize($value),
            'print_r' => \print_r($value, true),
            'var_dump' => $varDump,
        ];
    }
}
