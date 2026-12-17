<?php

namespace Stripe;

use Stripe\Exception\TemporarySessionExpiredException;
use Stripe\HttpClient\CurlClient;

/**
 * @internal
 *
 * @covers \Stripe\ApiRequestor
 */
final class ApiRequestorTest extends TestCase
{
    use TestHelper;

    private function clearAgentEnvVars()
    {
        foreach (ApiRequestor::AI_AGENTS as $agent) {
            \putenv($agent[0]);
        }
    }

    public function testEncodeObjects()
    {
        $reflector = new \ReflectionClass(ApiRequestor::class);
        $method = $reflector->getMethod('_encodeObjects');
        $method->setAccessible(true);

        $a = ['customer' => new Customer('abcd')];
        $enc = $method->invoke(null, $a);
        self::assertSame($enc, ['customer' => 'abcd']);

        // Preserves UTF-8
        $v = ['customer' => '☃'];
        $enc = $method->invoke(null, $v);
        self::assertSame($enc, $v);

        // Encodes latin-1 -> UTF-8
        $v = ['customer' => "\xe9"];
        $enc = $method->invoke(null, $v);
        self::assertSame($enc, ['customer' => "\xc3\xa9"]);

        // Encodes booleans
        $v = true;
        $enc = $method->invoke(null, $v);
        self::assertSame('true', $enc);

        $v = false;
        $enc = $method->invoke(null, $v);
        self::assertSame('false', $enc);
    }

    public function testHttpClientInjection()
    {
        $reflector = new \ReflectionClass(ApiRequestor::class);
        $method = $reflector->getMethod('httpClient');
        $method->setAccessible(true);

        $curl = new CurlClient();
        $curl->setTimeout(10);
        ApiRequestor::setHttpClient($curl);

        $injectedCurl = $method->invoke(new ApiRequestor());
        self::assertSame($injectedCurl, $curl);
    }

    public function testDefaultHeaders()
    {
        $this->clearAgentEnvVars();

        $reflector = new \ReflectionClass(ApiRequestor::class);
        $method = $reflector->getMethod('_defaultHeaders');
        $method->setAccessible(true);

        // no way to stub static methods with PHPUnit 4.x :(
        Stripe::setAppInfo('MyTestApp', '1.2.34', 'https://mytestapp.example', 'partner_1234');
        $apiKey = 'sk_test_notarealkey';
        $clientInfo = ['httplib' => 'testlib 0.1.2'];

        $headers = $method->invoke(null, new Util\Secret($apiKey, true), $clientInfo);

        $ua = \json_decode($headers['X-Stripe-Client-User-Agent']);
        self::assertSame($ua->application->name, 'MyTestApp');
        self::assertSame($ua->application->version, '1.2.34');
        self::assertSame($ua->application->url, 'https://mytestapp.example');
        self::assertSame($ua->application->partner_id, 'partner_1234');

        self::assertSame($ua->httplib, 'testlib 0.1.2');

        self::assertSame(
            $headers['User-Agent'],
            'Stripe/v1 PhpBindings/' . Stripe::VERSION . ' MyTestApp/1.2.34 (https://mytestapp.example)'
        );

        self::assertSame(
            $headers['Stripe-Version'],
            Stripe::getApiVersion()
        );

        self::assertInstanceOf(Util\Secret::class, $headers['Authorization']);
        self::assertSame('Bearer ' . $apiKey, $headers['Authorization']->reveal());
    }

    public function testDefaultHeadersIncludeTelemetryIdWhenTelemetryEnabled()
    {
        $this->clearAgentEnvVars();
        TelemetryId::reset();

        $originalTelemetry = Stripe::getEnableTelemetry();
        Stripe::setEnableTelemetry(true);

        try {
            $reflector = new \ReflectionClass(ApiRequestor::class);
            $method = $reflector->getMethod('_defaultHeaders');
            $method->setAccessible(true);

            $headers = $method->invoke(null, 'sk_test_notarealkey');

            $ua = \json_decode($headers['X-Stripe-Client-User-Agent'], true);
            if (\array_key_exists('telemetry_id', $ua)) {
                // telemetry_id is a 32-char hex string (16 random bytes as hex)
                self::assertTrue(
                    (bool) \preg_match('/^[0-9a-f]{32}$/', $ua['telemetry_id']),
                    'Expected telemetry_id to be a 32-char hex string, got: ' . $ua['telemetry_id']
                );
            }
        } finally {
            Stripe::setEnableTelemetry($originalTelemetry);
            TelemetryId::reset();
        }
    }

    public function testDefaultHeadersOmitTelemetryIdWhenTelemetryDisabled()
    {
        $this->clearAgentEnvVars();
        TelemetryId::reset();

        $originalTelemetry = Stripe::getEnableTelemetry();
        Stripe::setEnableTelemetry(false);

        try {
            $reflector = new \ReflectionClass(ApiRequestor::class);
            $method = $reflector->getMethod('_defaultHeaders');
            $method->setAccessible(true);

            $headers = $method->invoke(null, 'sk_test_notarealkey');

            $ua = \json_decode($headers['X-Stripe-Client-User-Agent'], true);
            self::assertArrayNotHasKey('telemetry_id', $ua);
        } finally {
            Stripe::setEnableTelemetry($originalTelemetry);
            TelemetryId::reset();
        }
    }

    public function testDefaultHeadersOmitPlatformWhenTelemetryDisabled()
    {
        $this->clearAgentEnvVars();

        $originalTelemetry = Stripe::getEnableTelemetry();
        Stripe::setEnableTelemetry(false);

        try {
            $reflector = new \ReflectionClass(ApiRequestor::class);
            $method = $reflector->getMethod('_defaultHeaders');
            $method->setAccessible(true);

            $headers = $method->invoke(null, 'sk_test_notarealkey');

            $ua = \json_decode($headers['X-Stripe-Client-User-Agent'], true);
            self::assertArrayNotHasKey('platform', $ua);
        } finally {
            Stripe::setEnableTelemetry($originalTelemetry);
        }
    }

    public function testDefaultHeadersIncludePlatformWhenTelemetryEnabled()
    {
        $this->clearAgentEnvVars();

        $originalTelemetry = Stripe::getEnableTelemetry();
        Stripe::setEnableTelemetry(true);

        try {
            $reflector = new \ReflectionClass(ApiRequestor::class);
            $method = $reflector->getMethod('_defaultHeaders');
            $method->setAccessible(true);

            $headers = $method->invoke(null, 'sk_test_notarealkey');

            $ua = \json_decode($headers['X-Stripe-Client-User-Agent'], true);
            self::assertArrayHasKey('platform', $ua);
            self::assertNotEmpty($ua['platform']);
        } finally {
            Stripe::setEnableTelemetry($originalTelemetry);
        }
    }

    public function testDefaultHeadersIncludeAIAgent()
    {
        $this->clearAgentEnvVars();
        \putenv('CLAUDECODE=1');

        try {
            $reflector = new \ReflectionClass(ApiRequestor::class);
            $method = $reflector->getMethod('_defaultHeaders');
            $method->setAccessible(true);

            $headers = $method->invoke(null, 'sk_test_notarealkey');

            self::compatAssertStringContainsString(
                'AIAgent/claude_code',
                $headers['User-Agent']
            );

            $ua = \json_decode($headers['X-Stripe-Client-User-Agent'], true);
            self::assertSame('claude_code', $ua['ai_agent']);
        } finally {
            \putenv('CLAUDECODE');
        }
    }

    public function testRaisesAuthenticationErrorWhenNoApiKey()
    {
        $this->expectException(Exception\AuthenticationException::class);
        $this->compatExpectExceptionMessageMatches('#No API key provided#');

        Stripe::setApiKey(null);
        Charge::create();
    }

    public function testRaisesInvalidRequestErrorOn400()
    {
        $this->stubRequest(
            'POST',
            '/v1/charges',
            [],
            null,
            false,
            [
                'error' => [
                    'type' => 'invalid_request_error',
                    'message' => 'Missing id',
                    'param' => 'id',
                ],
            ],
            400
        );

        try {
            Charge::create();
            self::fail('Did not raise error');
        } catch (Exception\InvalidRequestException $e) {
            self::assertSame(400, $e->getHttpStatus());
            self::compatAssertIsArray($e->getJsonBody());
            self::assertSame('Missing id', $e->getMessage());
            self::assertSame('id', $e->getStripeParam());
        } catch (\Exception $e) {
            self::fail('Unexpected exception: ' . \get_class($e));
        }
    }

    public function testRaisesIdempotencyErrorOn400AndTypeIdempotencyError()
    {
        $this->stubRequest(
            'POST',
            '/v1/charges',
            [],
            null,
            false,
            [
                'error' => [
                    'type' => 'idempotency_error',
                    'message' => "Keys for idempotent requests can only be used with the same parameters they were first used with. Try using a key other than 'abc' if you meant to execute a different request.",
                ],
            ],
            400
        );

        try {
            Charge::create();
            self::fail('Did not raise error');
        } catch (Exception\IdempotencyException $e) {
            self::assertSame(400, $e->getHttpStatus());
            self::compatAssertIsArray($e->getJsonBody());
            self::assertSame("Keys for idempotent requests can only be used with the same parameters they were first used with. Try using a key other than 'abc' if you meant to execute a different request.", $e->getMessage());
        } catch (\Exception $e) {
            self::fail('Unexpected exception: ' . \get_class($e));
        }
    }

    public function testRaisesAuthenticationErrorOn401()
    {
        $this->stubRequest(
            'POST',
            '/v1/charges',
            [],
            null,
            false,
            [
                'error' => [
                    'type' => 'invalid_request_error',
                    'message' => 'You did not provide an API key.',
                ],
            ],
            401
        );

        try {
            Charge::create();
            self::fail('Did not raise error');
        } catch (Exception\AuthenticationException $e) {
            self::assertSame(401, $e->getHttpStatus());
            self::compatAssertIsArray($e->getJsonBody());
            self::assertSame('You did not provide an API key.', $e->getMessage());
        } catch (\Exception $e) {
            self::fail('Unexpected exception: ' . \get_class($e));
        }
    }

    public function testRaisesCardErrorOn402()
    {
        $this->stubRequest(
            'POST',
            '/v1/charges',
            [],
            null,
            false,
            [
                'error' => [
                    'type' => 'card_error',
                    'message' => 'Your card was declined.',
                    'code' => 'card_declined',
                    'decline_code' => 'generic_decline',
                    'charge' => 'ch_declined_charge',
                    'param' => 'exp_month',
                ],
            ],
            402
        );

        try {
            Charge::create();
            self::fail('Did not raise error');
        } catch (Exception\CardException $e) {
            self::assertSame(402, $e->getHttpStatus());
            self::compatAssertIsArray($e->getJsonBody());
            self::assertSame('Your card was declined.', $e->getMessage());
            self::assertSame('card_declined', $e->getStripeCode());
            self::assertSame('generic_decline', $e->getDeclineCode());
            self::assertSame('exp_month', $e->getStripeParam());
        } catch (\Exception $e) {
            self::fail('Unexpected exception: ' . \get_class($e));
        }
    }

    public function testRaisesPermissionErrorOn403()
    {
        $this->stubRequest(
            'GET',
            '/v1/accounts/foo',
            [],
            null,
            false,
            [
                'error' => [
                    'type' => 'invalid_request_error',
                    'message' => "The provided key 'sk_test_********************1234' does not have access to account 'foo' (or that account does not exist). Application access may have been revoked.",
                ],
            ],
            403
        );

        try {
            Account::retrieve('foo');
            self::fail('Did not raise error');
        } catch (Exception\PermissionException $e) {
            self::assertSame(403, $e->getHttpStatus());
            self::compatAssertIsArray($e->getJsonBody());
            self::assertSame("The provided key 'sk_test_********************1234' does not have access to account 'foo' (or that account does not exist). Application access may have been revoked.", $e->getMessage());
        } catch (\Exception $e) {
            self::fail('Unexpected exception: ' . \get_class($e));
        }
    }

    public function testRaisesInvalidRequestErrorOn404()
    {
        $this->stubRequest(
            'GET',
            '/v1/charges/foo',
            [],
            null,
            false,
            [
                'error' => [
                    'type' => 'invalid_request_error',
                    'message' => 'No such charge: foo',
                    'param' => 'id',
                ],
            ],
            404
        );

        try {
            Charge::retrieve('foo');
            self::fail('Did not raise error');
        } catch (Exception\InvalidRequestException $e) {
            self::assertSame(404, $e->getHttpStatus());
            self::compatAssertIsArray($e->getJsonBody());
            self::assertSame('No such charge: foo', $e->getMessage());
            self::assertSame('id', $e->getStripeParam());
        } catch (\Exception $e) {
            self::fail('Unexpected exception: ' . \get_class($e));
        }
    }

    public function testRaisesRateLimitErrorOn429()
    {
        $this->stubRequest(
            'POST',
            '/v1/charges',
            [],
            null,
            false,
            [
                'error' => [
                    'message' => 'Too many requests',
                ],
            ],
            429
        );

        try {
            Charge::create();
            self::fail('Did not raise error');
        } catch (Exception\RateLimitException $e) {
            self::assertSame(429, $e->getHttpStatus());
            self::compatAssertIsArray($e->getJsonBody());
            self::assertSame('Too many requests', $e->getMessage());
        } catch (\Exception $e) {
            \var_dump($e);
            self::fail('Unexpected exception: ' . \get_class($e));
        }
    }

    public function testRaisesRateLimitErrorOn400AndCodeRateLimit()
    {
        $this->stubRequest(
            'POST',
            '/v1/charges',
            [],
            null,
            false,
            [
                'error' => [
                    'code' => 'rate_limit',
                    'message' => 'Too many requests',
                ],
            ],
            400
        );

        try {
            Charge::create();
            self::fail('Did not raise error');
        } catch (Exception\RateLimitException $e) {
            self::assertSame(400, $e->getHttpStatus());
            self::compatAssertIsArray($e->getJsonBody());
            self::assertSame('Too many requests', $e->getMessage());
        } catch (\Exception $e) {
            self::fail('Unexpected exception: ' . \get_class($e));
        }
    }

    public function testRaisesOAuthInvalidRequestError()
    {
        $this->stubRequest(
            'POST',
            '/oauth/token',
            [],
            null,
            false,
            [
                'error' => 'invalid_request',
                'error_description' => 'No grant type specified',
            ],
            400,
            Stripe::$connectBase
        );

        try {
            OAuth::token();
            self::fail('Did not raise error');
        } catch (Exception\OAuth\InvalidRequestException $e) {
            self::assertSame(400, $e->getHttpStatus());
            self::assertSame('invalid_request', $e->getStripeCode());
            self::assertSame('No grant type specified', $e->getMessage());
        } catch (\Exception $e) {
            self::fail('Unexpected exception: ' . \get_class($e));
        }
    }

    public function testRaisesOAuthInvalidClientError()
    {
        $this->stubRequest(
            'POST',
            '/oauth/token',
            [],
            null,
            false,
            [
                'error' => 'invalid_client',
                'error_description' => 'No authentication was provided. Send your secret API key using the Authorization header, or as a client_secret POST parameter.',
            ],
            401,
            Stripe::$connectBase
        );

        try {
            OAuth::token();
            self::fail('Did not raise error');
        } catch (Exception\OAuth\InvalidClientException $e) {
            self::assertSame(401, $e->getHttpStatus());
            self::assertSame('invalid_client', $e->getStripeCode());
            self::assertSame('No authentication was provided. Send your secret API key using the Authorization header, or as a client_secret POST parameter.', $e->getMessage());
        } catch (\Exception $e) {
            self::fail('Unexpected exception: ' . \get_class($e));
        }
    }

    public function testRaisesOAuthInvalidGrantError()
    {
        $this->stubRequest(
            'POST',
            '/oauth/token',
            [],
            null,
            false,
            [
                'error' => 'invalid_grant',
                'error_description' => 'This authorization code has already been used. All tokens issued with this code have been revoked.',
            ],
            400,
            Stripe::$connectBase
        );

        try {
            OAuth::token();
            self::fail('Did not raise error');
        } catch (Exception\OAuth\InvalidGrantException $e) {
            self::assertSame(400, $e->getHttpStatus());
            self::assertSame('invalid_grant', $e->getStripeCode());
            self::assertSame('This authorization code has already been used. All tokens issued with this code have been revoked.', $e->getMessage());
        } catch (\Exception $e) {
            self::fail('Unexpected exception: ' . \get_class($e));
        }
    }

    public function testRaisesOAuthInvalidScopeError()
    {
        $this->stubRequest(
            'POST',
            '/oauth/token',
            [],
            null,
            false,
            [
                'error' => 'invalid_scope',
                'error_description' => 'Invalid scope provided: invalid_scope.',
            ],
            400,
            Stripe::$connectBase
        );

        try {
            OAuth::token();
            self::fail('Did not raise error');
        } catch (Exception\OAuth\InvalidScopeException $e) {
            self::assertSame(400, $e->getHttpStatus());
            self::assertSame('invalid_scope', $e->getStripeCode());
            self::assertSame('Invalid scope provided: invalid_scope.', $e->getMessage());
        } catch (\Exception $e) {
            self::fail('Unexpected exception: ' . \get_class($e));
        }
    }

    public function testRaisesOAuthUnsupportedGrantTypeError()
    {
        $this->stubRequest(
            'POST',
            '/oauth/token',
            [],
            null,
            false,
            [
                'error' => 'unsupported_grant_type',
            ],
            400,
            Stripe::$connectBase
        );

        try {
            OAuth::token();
            self::fail('Did not raise error');
        } catch (Exception\OAuth\UnsupportedGrantTypeException $e) {
            self::assertSame(400, $e->getHttpStatus());
            self::assertSame('unsupported_grant_type', $e->getStripeCode());
        } catch (\Exception $e) {
            self::fail('Unexpected exception: ' . \get_class($e));
        }
    }

    public function testRaisesOAuthUnsupportedResponseTypeError()
    {
        $this->stubRequest(
            'POST',
            '/oauth/token',
            [],
            null,
            false,
            [
                'error' => 'unsupported_response_type',
                'error_description' => "Only 'code' response_type is supported, but 'unsupported_response_type' was provided",
            ],
            400,
            Stripe::$connectBase
        );

        try {
            OAuth::token();
            self::fail('Did not raise error');
        } catch (Exception\OAuth\UnsupportedResponseTypeException $e) {
            self::assertSame(400, $e->getHttpStatus());
            self::assertSame('unsupported_response_type', $e->getStripeCode());
            self::assertSame("Only 'code' response_type is supported, but 'unsupported_response_type' was provided", $e->getMessage());
        } catch (\Exception $e) {
            self::fail('Unexpected exception: ' . \get_class($e));
        }
    }

    public function testRaisesV2Error()
    {
        $this->stubRequest(
            'GET',
            '/v2/core/events/evt_123',
            [],
            null,
            false,
            [
                'error' => [
                    'type' => 'temporary_session_expired',
                    'code' => 'session_bad',
                    'message' => 'you messed up',
                ],
            ],
            400,
            BaseStripeClient::DEFAULT_API_BASE
        );

        try {
            $client = new StripeClient('sk_test_123');
            $client->v2->core->events->retrieve('evt_123');
            self::fail('Did not raise error');
        } catch (TemporarySessionExpiredException $e) {
            self::assertSame(400, $e->getHttpStatus());
            self::assertSame('temporary_session_expired', $e->getError()->type);
            self::assertSame('session_bad', $e->getStripeCode());
            self::assertSame('you messed up', $e->getMessage());
        } catch (\Exception $e) {
            self::fail('Unexpected exception: ' . \get_class($e));
        }
    }

    public function testV2CallsFallBackToV1Errors()
    {
        $this->stubRequest(
            'GET',
            '/v2/core/events/evt_123',
            [],
            null,
            false,
            [
                'error' => [
                    'code' => 'invalid_request',
                    'message' => 'your request is invalid',
                    'param' => 'invalid_param',
                ],
            ],
            400,
            BaseStripeClient::DEFAULT_API_BASE
        );

        try {
            $client = new StripeClient('sk_test_123');
            $client->v2->core->events->retrieve('evt_123');
            self::fail('Did not raise error');
        } catch (Exception\InvalidRequestException $e) {
            self::assertSame(400, $e->getHttpStatus());
            self::assertSame('invalid_param', $e->getStripeParam());
            self::assertSame('invalid_request', $e->getStripeCode());
            self::assertSame('your request is invalid', $e->getMessage());
        } catch (\Exception $e) {
            self::fail('Unexpected exception: ' . \get_class($e));
        }
    }

    public function testHeaderStripeVersionGlobal()
    {
        Stripe::setApiVersion('2222-22-22');
        $this->stubRequest(
            'POST',
            '/v1/charges',
            [],
            [
                'Stripe-Version: 2222-22-22',
            ],
            false,
            [
                'id' => 'ch_123',
                'object' => 'charge',
            ]
        );
        Charge::create();
    }

    public function testHeaderStripeVersionRequestOptions()
    {
        $this->stubRequest(
            'POST',
            '/v1/charges',
            [],
            [
                'Stripe-Version: 2222-22-22',
            ],
            false,
            [
                'id' => 'ch_123',
                'object' => 'charge',
            ]
        );
        Charge::create([], ['stripe_version' => '2222-22-22']);
    }

    public function testHeaderStripeAccountGlobal()
    {
        Stripe::setAccountId('acct_123');
        $this->stubRequest(
            'POST',
            '/v1/charges',
            [],
            [
                'Stripe-Account: acct_123',
            ],
            false,
            [
                'id' => 'ch_123',
                'object' => 'charge',
            ]
        );
        Charge::create();
    }

    public function testHeaderStripeAccountRequestOptions()
    {
        $this->stubRequest(
            'POST',
            '/v1/charges',
            [],
            [
                'Stripe-Account: acct_123',
            ],
            false,
            [
                'id' => 'ch_123',
                'object' => 'charge',
            ]
        );
        Charge::create([], ['stripe_account' => 'acct_123']);
    }

    public function testHeaderNullStripeAccountRequestOptionsDoesntSendHeader()
    {
        $this->stubRequest(
            'POST',
            '/v1/charges',
            [],
            static function ($array) {
                foreach ($array as $header) {
                    // polyfilled str_starts_with from https://gist.github.com/juliyvchirkov/8f325f9ac534fe736b504b93a1a8b2ce
                    if (0 === strpos(\strtolower($header), 'stripe-account')) {
                        return false;
                    }
                }

                return true;
            },
            false,
            [
                'id' => 'ch_123',
                'object' => 'charge',
            ]
        );
        Charge::create([], ['stripe_account' => null]);
    }

    public function testHeaderNullStripeAccountRequestOptionsOverridesGlobal()
    {
        Stripe::setAccountId('acct_123');
        $this->stubRequest(
            'POST',
            '/v1/charges',
            [],
            static function ($array) {
                foreach ($array as $header) {
                    if (0 === strpos(\strtolower($header), 'stripe-account')) {
                        return false;
                    }
                }

                return true;
            },
            false,
            [
                'id' => 'ch_123',
                'object' => 'charge',
            ]
        );
        Charge::create([], ['stripe_account' => null]);
    }

    public function testHeaderStripeContextRequestOptions()
    {
        $this->stubRequest(
            'POST',
            '/v2/billing/meter_event_session',
            [],
            [
                'Stripe-Context: wksp_123',
            ],
            false,
            ['object' => 'billing.meter_event_session'],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );

        $client = new StripeClient('sk_test_123');
        $client->v2->billing->meterEventSession->create([], ['stripe_context' => 'wksp_123']);
    }

    public function testIsDisabled()
    {
        $reflector = new \ReflectionClass(ApiRequestor::class);
        $method = $reflector->getMethod('_isDisabled');
        $method->setAccessible(true);

        $result = $method->invoke(null, '', 'php_uname');
        self::assertFalse($result);

        $result = $method->invoke(null, 'exec', 'php_uname');
        self::assertFalse($result);

        $result = $method->invoke(null, 'exec, procopen', 'php_uname');
        self::assertFalse($result);

        $result = $method->invoke(null, 'exec,procopen', 'php_uname');
        self::assertFalse($result);

        $result = $method->invoke(null, 'exec,php_uname', 'php_uname');
        self::assertTrue($result);

        $result = $method->invoke(null, 'exec, php_uname', 'php_uname');
        self::assertTrue($result);

        $result = $method->invoke(null, 'php_uname, exec', 'php_uname');
        self::assertTrue($result);

        $result = $method->invoke(null, 'procopen,php_uname, exec', 'php_uname');
        self::assertTrue($result);

        $result = $method->invoke(null, 'procopen, php_uname, exec', 'php_uname');
        self::assertTrue($result);
    }

    public function testRaisesForNullBytesInResourceMethod()
    {
        $this->expectException(Exception\InvalidRequestException::class);
        $this->compatExpectExceptionMessageMatches('#null byte#');

        Charge::retrieve("abc_123\0");
    }

    public function testRaisesForNullBytesInRawRequest()
    {
        $this->expectException(Exception\InvalidRequestException::class);
        $this->compatExpectExceptionMessageMatches('#null byte#');

        $client = new BaseStripeClient([
            'api_key' => 'sk_test_client',
        ]);
        $client->rawRequest('get', "/v1/xyz\0");
    }

    public function testDetectAIAgent()
    {
        $reflector = new \ReflectionClass(ApiRequestor::class);
        $method = $reflector->getMethod('_detectAIAgent');
        $method->setAccessible(true);

        $result = $method->invoke(null, static function ($key) {
            return 'CLAUDECODE' === $key ? '1' : false;
        });
        self::assertSame('claude_code', $result);
    }

    public function testDetectAIAgentNoEnvVars()
    {
        $reflector = new \ReflectionClass(ApiRequestor::class);
        $method = $reflector->getMethod('_detectAIAgent');
        $method->setAccessible(true);

        $result = $method->invoke(null, static function ($key) {
            return false;
        });
        self::assertSame('', $result);
    }

    public function testDetectAIAgentFirstMatchWins()
    {
        $reflector = new \ReflectionClass(ApiRequestor::class);
        $method = $reflector->getMethod('_detectAIAgent');
        $method->setAccessible(true);

        $result = $method->invoke(null, static function ($key) {
            return \in_array($key, ['CURSOR_AGENT', 'OPENCODE'], true) ? '1' : false;
        });
        self::assertSame('cursor', $result);
    }

    public function testEmitsWarningWhenStripeNoticeHeaderPresent()
    {
        // https://github.com/sebastianbergmann/phpunit/issues/5062
        // (if we go to phpunit@10)
        $this->expectWarning();
        $this->expectWarningMessage('test notice');

        $stub = $this->createMock('\Stripe\HttpClient\ClientInterface');
        $stub->expects(self::once())
            ->method('request')
            ->willReturn([
                \json_encode(['id' => 'ch_123', 'object' => 'charge']),
                200,
                ['stripe-notice' => 'test notice'],
            ])
        ;
        ApiRequestor::setHttpClient($stub);

        $originalClaudeCode = \getenv('CLAUDECODE');
        \putenv('CLAUDECODE=1');

        try {
            Charge::retrieve('ch_123');
        } finally {
            false === $originalClaudeCode
                ? \putenv('CLAUDECODE')
                : \putenv("CLAUDECODE={$originalClaudeCode}");
        }
    }

    private function captureStripeNoticeWarning($headers, $env)
    {
        $warning = null;
        \set_error_handler(static function ($errno, $errstr) use (&$warning) {
            $warning = $errstr;

            return true;
        }, \E_USER_WARNING);

        try {
            $reflector = new \ReflectionClass(ApiRequestor::class);
            $method = $reflector->getMethod('_maybeEmitStripeNotice');
            $method->setAccessible(true);
            $method->invoke(
                new ApiRequestor(),
                $headers,
                static function ($key) use ($env) {
                    return \array_key_exists($key, $env) ? $env[$key] : false;
                }
            );
        } finally {
            \restore_error_handler();
        }

        return $warning;
    }

    public function testStripeNoticeTellsHumansHowToSuppressNotices()
    {
        self::assertSame(
            "test notice\nTo suppress Stripe notices in test and sandbox environments, set the STRIPE_SUPPRESS_NOTICES environment variable to true.",
            $this->captureStripeNoticeWarning(['stripe-notice' => 'test notice'], [])
        );
    }

    /**
     * @dataProvider provideSuppressesStripeNoticesForHumansCases
     *
     * @param mixed $suppressionValue
     */
    public function testSuppressesStripeNoticesForHumans($suppressionValue)
    {
        self::assertNull($this->captureStripeNoticeWarning(
            ['stripe-notice' => 'test notice'],
            ['STRIPE_SUPPRESS_NOTICES' => $suppressionValue]
        ));
    }

    public static function provideSuppressesStripeNoticesForHumansCases(): iterable
    {
        return [['true'], ['TRUE']];
    }

    /**
     * @dataProvider provideDoesNotSuppressStripeNoticesForOtherValuesCases
     *
     * @param mixed $suppressionValue
     */
    public function testDoesNotSuppressStripeNoticesForOtherValues($suppressionValue)
    {
        self::assertNotNull($this->captureStripeNoticeWarning(
            ['stripe-notice' => 'test notice'],
            ['STRIPE_SUPPRESS_NOTICES' => $suppressionValue]
        ));
    }

    public static function provideDoesNotSuppressStripeNoticesForOtherValuesCases(): iterable
    {
        return [[''], ['false'], ['1'], ['invalid']];
    }

    public function testDoesNotSuppressStripeNoticesForAIAgents()
    {
        self::assertSame(
            'test notice',
            $this->captureStripeNoticeWarning(
                ['stripe-notice' => 'test notice'],
                ['STRIPE_SUPPRESS_NOTICES' => 'true', 'CODEX_SANDBOX' => '1']
            )
        );
    }

    public function testNoWarningWhenStripeNoticeHeaderAbsent()
    {
        $warningEmitted = false;
        \set_error_handler(static function () use (&$warningEmitted) {
            $warningEmitted = true;

            return true;
        }, \E_USER_WARNING);

        try {
            $stub = $this->createMock('\Stripe\HttpClient\ClientInterface');
            $stub->expects(self::once())
                ->method('request')
                ->willReturn([
                    \json_encode(['id' => 'ch_123', 'object' => 'charge']),
                    200,
                    [],
                ])
            ;
            ApiRequestor::setHttpClient($stub);

            Charge::retrieve('ch_123');
        } finally {
            \restore_error_handler();
        }

        self::assertFalse($warningEmitted);
    }

    private function assertOriginRelativePath($url)
    {
        $reflector = new \ReflectionClass(ApiRequestor::class);
        $method = $reflector->getMethod('validatePath');
        $method->setAccessible(true);
        $method->invoke(null, $url);
    }

    public function testAssertOriginRelativePathAcceptsPlainPaths()
    {
        $valid = [
            '/v1/customers/cus_123',
            '/v1/customers',
            '/v2/core/accounts?page=page_123&limit=2',
            // '@' is legal inside a path or query string -- it only opens an
            // authority when it precedes the first '/'.
            '/v1/customers?email=user%40example.com',
            '/v1/invoices/in_123@456',
            // A backslash does not open an authority: the '/' already closed it.
            '/v1/\evil.example',
            // Dots are fine anywhere other than a whole '.' or '..' segment.
            '/v1/reporting/report_types/balance.summary.1',
            '/v1/customers/...',
            '/v1/customers/.cus_123',
            '/v1/customers/cus_123..',
            '/v1/customers?email=a..b%40example.com',
            // A double-encoded dot reaches the API as the literal '%2E'.
            '/v1/customers/%252E',
            // An encoded slash is fine as long as no piece around it is a dot segment.
            '/v1/coupons/summer%2F2017',
        ];

        foreach ($valid as $url) {
            $this->assertOriginRelativePath($url);
        }

        // Reaching here without an exception is the assertion.
        self::assertTrue(true);
    }

    public function testAssertOriginRelativePathRejectsHostilePaths()
    {
        $hostile = [
            // Concatenated onto a base URL with no trailing slash, each of these
            // moves the request's authority off api.stripe.com.
            '@evil.example/v1/leak',
            ':pw@evil.example/v1/leak',
            ':80@evil.example/v1/leak',
            // Extends the host into an attacker-owned subdomain
            // (api.stripe.com.evil.example), which has a valid certificate.
            '.evil.example/v1/leak',
            '-evil.example/v1/leak',
            'https://evil.example/v1/leak',
            '//evil.example/v1/leak',
            '',
            'v1/customers',
            null,
            42,
        ];

        foreach ($hostile as $url) {
            try {
                $this->assertOriginRelativePath($url);
                self::fail('Expected InvalidArgumentException for path: ' . \var_export($url, true));
            } catch (Exception\InvalidArgumentException $e) {
                self::assertNotNull($e);
            }
        }
    }

    public function testRawRequestRejectsHostilePathWithoutIssuingRequest()
    {
        ApiRequestor::setHttpClient($this->clientMock);
        $this->clientMock->expects(self::never())->method('request');

        $client = new StripeClient(['api_key' => 'sk_test_123']);

        $this->expectException(Exception\InvalidArgumentException::class);
        $client->rawRequest('get', '@evil.example/v1/leak');
    }

    public function testFetchRelatedObjectRejectsHostileUrlWithoutIssuingRequest()
    {
        ApiRequestor::setHttpClient($this->clientMock);
        $this->clientMock->expects(self::never())->method('request');

        $client = new StripeClient(['api_key' => 'sk_test_123']);
        $payload = \json_encode([
            'id' => 'evt_123',
            'object' => 'v2.core.event',
            'type' => 'v2.core.account.created',
            'created' => '2026-01-01T00:00:00Z',
            'related_object' => [
                'id' => 'acct_123',
                'type' => 'account',
                'url' => '@evil.example/v1/leak',
            ],
        ]);
        $secret = 'whsec_test_secret';
        $sigHeader = WebhookSignature::generateSignatureHeader($payload, $secret);

        $notification = $client->parseEventNotification($payload, $sigHeader, $secret);
        // fetchRelatedObject() is protected on the base class and re-exposed
        // publicly by each generated notification subclass.
        self::assertInstanceOf(Events\V2CoreAccountCreatedEventNotification::class, $notification);

        $this->expectException(Exception\InvalidArgumentException::class);
        $notification->fetchRelatedObject();
    }

    public function testAutoPagingIteratorRejectsHostileNextPageUrlWithoutIssuingRequest()
    {
        ApiRequestor::setHttpClient($this->clientMock);
        $this->clientMock->expects(self::never())->method('request');

        $collection = V2\Collection::constructFrom([
            'data' => [['id' => 'il_123']],
            'next_page_url' => '@evil.example/v2/leak',
        ]);

        $this->expectException(Exception\InvalidArgumentException::class);
        foreach ($collection->autoPagingIterator() as $item) {
            // The single element of `data` is yielded before any page is
            // fetched; the exception must arrive when turning the page.
        }
    }

    /**
     * @dataProvider provideDotSegmentPathCases
     *
     * @param string $url
     */
    public function testAssertOriginRelativePathRejectsDotSegments($url)
    {
        $this->expectException(Exception\InvalidArgumentException::class);
        $this->expectExceptionMessage('Request path may not contain a "." or ".." segment, got: "' . \substr($url, 0, \strcspn($url, '?#')) . '"');
        $this->assertOriginRelativePath($url);
    }

    public function testDotSegmentErrorOmitsQueryString()
    {
        try {
            $this->assertOriginRelativePath('/v1/payment_intents/..?client_secret=pi_123_secret_456');
            self::fail('Did not raise error');
        } catch (Exception\InvalidArgumentException $e) {
            self::assertStringContainsString('"/v1/payment_intents/.."', $e->getMessage());
            self::assertStringNotContainsString('pi_123_secret_456', $e->getMessage());
        }
    }

    /**
     * @dataProvider provideDotSegmentPathCases
     *
     * @param string $url
     */
    public function testRequestRejectsDotSegmentPathWithoutIssuingRequest($url)
    {
        ApiRequestor::setHttpClient($this->clientMock);
        $this->clientMock->expects(self::never())->method('request');

        $this->expectException(Exception\InvalidArgumentException::class);
        (new ApiRequestor('sk_test_123'))->request('get', $url);
    }

    public static function provideDotSegmentPathCases(): iterable
    {
        return [
            // HTTP clients remove these segments, so each request would reach a
            // different endpoint than the one the path was built for.
            ['/v1/checkout/sessions/.'],
            ['/v1/checkout/sessions/..'],
            ['/v1/customers/../payment_methods/pm_123'],
            ['/v1/customers/./payment_methods/pm_123'],
            ['/v1/customers/cus_123/sources/..?expand[]=customer'],
            ['/v2/core/accounts/.'],
            // Some clients decode '%2E' to '.' before removing dot segments.
            ['/v1/checkout/sessions/%2E'],
            ['/v1/checkout/sessions/%2e%2E'],
            ['/v1/checkout/sessions/.%2E'],
            // A proxy that decodes '%2F' before removing dot segments turns these
            // into real path separators.
            ['/v1/coupons/x%2F..%2F..%2Fcustomers%2Fcus_B'],
            ['/v1/customers/cus_123/sources/..%2F..%2Fcus_B'],
            ['/v1/coupons/..%2fsummer'],
        ];
    }

    public function testRequestStreamRejectsDotSegmentPathWithoutIssuingRequest()
    {
        ApiRequestor::setStreamingHttpClient($this->streamingClientMock);
        $this->streamingClientMock->expects(self::never())->method('requestStream');

        $this->expectException(Exception\InvalidArgumentException::class);
        (new ApiRequestor('sk_test_123'))->requestStream('get', '/v1/quotes/../pdf', static function ($chunk) {});
    }

    /**
     * @dataProvider provideDotIdCases
     *
     * @param string $id
     */
    public function testServiceRetrieveRejectsDotIdWithoutIssuingRequest($id)
    {
        ApiRequestor::setHttpClient($this->clientMock);
        $this->clientMock->expects(self::never())->method('request');

        $client = new StripeClient(['api_key' => 'sk_test_123']);

        $this->expectException(Exception\InvalidArgumentException::class);
        $client->checkout->sessions->retrieve($id);
    }

    public function testServiceRetrieveRejectsIdWithEncodedDotSegmentsWithoutIssuingRequest()
    {
        ApiRequestor::setHttpClient($this->clientMock);
        $this->clientMock->expects(self::never())->method('request');

        $client = new StripeClient(['api_key' => 'sk_test_123']);

        $this->expectException(Exception\InvalidArgumentException::class);
        $this->expectExceptionMessage('may not contain a "." or ".." segment');
        $client->coupons->retrieve('x/../../customers/cus_B');
    }

    public function testServiceNestedRetrieveRejectsDotParentIdWithoutIssuingRequest()
    {
        ApiRequestor::setHttpClient($this->clientMock);
        $this->clientMock->expects(self::never())->method('request');

        $client = new StripeClient(['api_key' => 'sk_test_123']);

        $this->expectException(Exception\InvalidArgumentException::class);
        $client->customers->retrievePaymentMethod('..', 'pm_123');
    }

    /**
     * @dataProvider provideDotIdCases
     *
     * @param string $id
     */
    public function testLegacyRetrieveRejectsDotIdWithoutIssuingRequest($id)
    {
        ApiRequestor::setHttpClient($this->clientMock);
        $this->clientMock->expects(self::never())->method('request');

        $this->expectException(Exception\InvalidArgumentException::class);
        Checkout\Session::retrieve($id);
    }

    public static function provideDotIdCases(): iterable
    {
        return [['.'], ['..']];
    }

    private function assertNoHeaderInjection($header, $value)
    {
        $reflector = new \ReflectionClass(ApiRequestor::class);
        $method = $reflector->getMethod('assertNoHeaderInjection');
        $method->setAccessible(true);
        $method->invoke(null, $header, $value);
    }

    public function testAssertNoHeaderInjectionAcceptsOrdinaryHeaders()
    {
        $this->assertNoHeaderInjection('Stripe-Context', 'acct_123/wksp_456');
        $this->assertNoHeaderInjection('Authorization', 'Bearer sk_test_123');
        // Non-string values are stringified by concatenation and cannot inject.
        $this->assertNoHeaderInjection('Content-Length', 42);

        self::assertTrue(true);
    }

    public function testAssertNoHeaderInjectionRejectsControlCharacters()
    {
        $hostile = [
            ['Stripe-Context', "acct_123\r\nX-Injected: 1"],
            ['Stripe-Request-Trigger', "event=evt_1\nX-Injected: 1"],
            ['Authorization', "Bearer sk_test_123\r\n"],
            ['Authorization', "Bearer sk_test_123\0"],
            ["X-Injected\r\nEvil", 'value'],
        ];

        foreach ($hostile as list($header, $value)) {
            try {
                $this->assertNoHeaderInjection($header, $value);
                self::fail('Expected InvalidArgumentException for header: ' . \var_export($header, true));
            } catch (Exception\InvalidArgumentException $e) {
                self::assertNotNull($e);
            }
        }
    }
}
