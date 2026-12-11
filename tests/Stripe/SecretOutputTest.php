<?php

namespace Stripe;

use Stripe\Util\RequestOptions;
use Stripe\Util\Secret;
use Symfony\Component\VarDumper\Cloner\VarCloner;
use Symfony\Component\VarDumper\Dumper\CliDumper;

/**
 * @internal
 *
 * @covers \Stripe\AbstractEventNotificationHandler
 * @covers \Stripe\BaseStripeClient
 * @covers \Stripe\StripeEventNotificationHandler
 * @covers \Stripe\StripeEventNotificationHandlerWithoutVerification
 * @covers \Stripe\Util\RequestOptions
 * @covers \Stripe\Util\Secret
 * @covers \Stripe\Webhook
 * @covers \Stripe\WebhookSignature
 */
final class SecretOutputTest extends TestCase
{
    use TestHelper;

    private const KEY = 'sk_test_dummyCredentialUnique0123456789';
    private const SIGNING_SECRET = 'whsec_0123456789012345678901234567abcd';

    public static function discardEvent(): void {}

    public function testSdkObjectsDoNotExposeCredentials(): void
    {
        $client = new StripeClient(self::KEY);
        $service = new Service\CustomerService($client);
        $this->stubRequest('GET', '/v1/customers', [], null, false, [
            'object' => 'list',
            'data' => [['object' => 'customer', 'id' => 'cus_fixture']],
            'url' => '/v1/customers',
            'has_more' => false,
        ], 200, $client->getApiBase());
        $list = $service->all();
        $notification = $client->parseEventNotificationWithoutVerification(
            '{"id":"evt_fixture","object":"v2.core.event","type":"fixture.unknown","livemode":false,"created":"2026-01-01T00:00:00Z","context":"acct_fixture"}'
        );
        $callback = [self::class, 'discardEvent'];
        $objects = [
            $client,
            $service,
            $list,
            $list->data[0],
            $notification,
            $client->notificationHandler(self::SIGNING_SECRET, $callback),
            $client->notificationHandlerWithoutVerification($callback),
            new RequestOptions(self::KEY),
            Secret::protectWebhookSecret(self::SIGNING_SECRET),
        ];
        foreach ($objects as $object) {
            $outputs = self::outputs($object);
            if (!$object instanceof Secret && !$object instanceof AbstractEventNotificationHandler) {
                $outputs['serialize'] = \serialize($object);
            }
            foreach ($outputs as $name => $output) {
                self::assertStringNotContainsString(self::KEY, $output, \get_class($object) . ': ' . $name);
                self::assertStringNotContainsString(self::SIGNING_SECRET, $output, \get_class($object) . ': ' . $name);
            }
        }

        $control = (object) ['key' => self::KEY];
        foreach (self::outputs($control) + ['serialize' => \serialize($control)] as $name => $output) {
            self::assertStringContainsString(self::KEY, $output, 'plaintext control: ' . $name);
        }
    }

    /** @return array<string, string> */
    private static function outputs(object $object): array
    {
        $dumper = new CliDumper();
        $dumper->setColors(false);
        $entries = [];
        foreach ($object as $key => $value) {
            $entries[$key] = $value;
        }

        \ob_start();
        \var_dump($object);
        $varDump = (string) \ob_get_clean();
        \ob_start();
        \debug_zval_dump($object);
        $zvalDump = (string) \ob_get_clean();

        return [
            'VarDumper' => $dumper->dump((new VarCloner())->cloneVar($object), true),
            'var_export' => \var_export($object, true),
            'cast' => \var_export((array) $object, true),
            'get_object_vars' => \var_export(\get_object_vars($object), true),
            'foreach' => \var_export($entries, true),
            'json_encode' => \json_encode($object, \JSON_THROW_ON_ERROR),
            'print_r' => \print_r($object, true),
            'var_dump' => $varDump,
            'debug_zval_dump' => $zvalDump,
        ];
    }

    public function testSecretCloneKeepsValueWhenOriginalIsDestroyed(): void
    {
        $original = new Secret(self::KEY, true);
        $clone = clone $original;
        unset($original);
        \gc_collect_cycles();
        self::assertSame(self::KEY, $clone->reveal());
        self::assertSame('[redacted]', (new Secret('x_y_z', true))->redacted());
        self::assertSame('[redacted]', (new Secret("sk_test_key\n", true))->redacted());
        self::assertSame('[redacted]', (new Secret('sk_test_1234', true))->redacted());

        self::assertStringContainsString('[redacted]', self::outputs(new Secret(self::SIGNING_SECRET))['VarDumper']);
    }

    public function testWebhookSecretDumpsShowOnlyTheMaskedIdentifier(): void
    {
        $client = new StripeClient(self::KEY);
        $secret = Secret::protectWebhookSecret(self::SIGNING_SECRET);
        $handler = $client->notificationHandler(self::SIGNING_SECRET, [self::class, 'discardEvent']);
        foreach ([$secret, $handler] as $object) {
            $outputs = self::outputs($object);
            foreach (['VarDumper', 'var_export', 'print_r', 'var_dump', 'debug_zval_dump'] as $name) {
                self::assertStringContainsString('whsec_...abcd', $outputs[$name], $name);
            }
        }

        self::assertSame('[redacted]', Secret::protectWebhookSecret('whsec_short')->redacted());
    }

    public function testRequestOptionsReadWriteAndCloneKeepStringContract(): void
    {
        $key = self::KEY;
        $options = RequestOptions::parse(['api_key' => &$key]);
        $clone = clone $options;
        list($clone->apiKey) = ['replacement'];
        $clone->apiKey .= '-suffix';
        self::assertSame('replacement-suffix', $clone->apiKey);
        self::assertSame(self::KEY, $options->apiKey);
        self::assertSame(self::KEY, $key);
        self::assertFalse(\property_exists($options, 'apiKey'));
        self::assertTrue(isset($clone->apiKey));
        $clone->apiKey = null;
        self::assertFalse(isset($clone->apiKey));
        self::assertSame(self::KEY, $options->apiKey);
        self::assertSame(RequestOptions::API_KEY_SERIALIZATION_CONSTANT, \unserialize(\serialize($options))->apiKey);
    }

    public function testRequestOptionsSerializeWithoutAuthorization(): void
    {
        $headers = ['aUtHoRiZaTiOn' => 'Bearer ' . self::KEY, 'Stripe-Account' => 'acct_fixture'];
        $options = RequestOptions::parse(['api_key' => self::KEY, 'headers' => $headers]);
        $serialized = \serialize($options);
        self::assertStringNotContainsString(self::KEY, $serialized);
        self::assertSame(['Stripe-Account' => 'acct_fixture'], \unserialize($serialized)->headers);
        self::assertSame($headers, $options->headers);
    }

    public function testProtectingOptionsLeavesCallerHeadersUntouched(): void
    {
        $header = 'Bearer caller-supplied-value';
        $headers = ['Authorization' => &$header];
        $options = new RequestOptions(self::KEY, $headers);

        self::assertSame($options, RequestOptions::protect($options));
        self::assertSame($header, $options->headers['Authorization']);

        $protected = RequestOptions::protect(['api_key' => self::KEY, 'headers' => $headers]);
        self::assertInstanceOf(Secret::class, $protected['api_key']);
        self::assertSame($headers, $protected['headers']);
    }

    public function testGeneratedServiceKeepsOptionsProtectedWhenForwarding(): void
    {
        $service = new class(new StripeClient(self::KEY)) extends Service\CustomerService {
            public $received;

            protected function request($method, $path, $params, $opts, $schemas = null)
            {
                $this->received = $opts;

                return new Customer('cus_fixture');
            }
        };
        $options = ['api_key' => self::KEY, 'stripe_account' => 'acct_fixture'];

        self::assertInstanceOf(Customer::class, $service->create([], $options));
        self::assertStringNotContainsString(self::KEY, \var_export($service->received, true));
        self::assertSame('acct_fixture', $service->received['stripe_account']);
    }

    /** @dataProvider provideNonSerializableObjects */
    public function testSerializationRefusesSecretsAndHandlers(object $object, string $message): void
    {
        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage($message);
        \serialize($object);
    }

    /** @dataProvider provideNonSerializableObjects */
    public function testUnserializationRefusesSecretsAndHandlers(object $object, string $message): void
    {
        $class = \get_class($object);
        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage($message);
        \unserialize(\sprintf('O:%d:"%s":0:{}', \strlen($class), $class));
    }

    /** @return iterable<array{object, string}> */
    public static function provideNonSerializableObjects(): iterable
    {
        $client = new StripeClient(self::KEY);
        $callback = [self::class, 'discardEvent'];

        yield [new Secret(self::SIGNING_SECRET), 'Secrets cannot be serialized or unserialized.'];
        yield [
            $client->notificationHandler(self::SIGNING_SECRET, $callback),
            'Event notification handlers cannot be serialized or unserialized.',
        ];
        yield [
            $client->notificationHandlerWithoutVerification($callback),
            'Event notification handlers cannot be serialized or unserialized.',
        ];
    }

    public function testWebhookTraceDoesNotExposeSigningSecret(): void
    {
        $client = new StripeClient(self::KEY);
        $this->assertProtectedTrace(
            static function () use ($client) {
                $client->parseEventNotification('{}', 'synthetic signature', self::SIGNING_SECRET);
            },
            Exception\SignatureVerificationException::class,
            self::SIGNING_SECRET
        );
        $this->assertProtectedTrace(
            static function () {
                Webhook::constructEvent('{}', 'synthetic signature', self::SIGNING_SECRET);
            },
            Exception\SignatureVerificationException::class,
            self::SIGNING_SECRET
        );
    }

    public function testInvalidClientKeyIsProtectedBeforeValidation(): void
    {
        $this->assertProtectedTrace(
            static function () {
                new StripeClient(['api_key' => self::KEY . "\n"]);
            },
            Exception\InvalidArgumentException::class,
            self::KEY
        );
    }

    public function testRequestOptionsAreProtectedInGeneratedAndDirectClientFrames(): void
    {
        $client = new StripeClient(self::KEY);
        $this->assertProtectedTrace(
            static function () use ($client) {
                $client->customers->create([], ['api_key' => self::KEY, 'unknown_option' => true]);
            },
            Exception\InvalidArgumentException::class,
            self::KEY
        );
        $this->assertProtectedTrace(
            static function () use ($client) {
                $client->rawRequest('get', '/v1/customers', [], ['api_key' => self::KEY]);
            },
            Exception\InvalidArgumentException::class,
            self::KEY
        );
        $this->assertProtectedTrace(
            static function () {
                EphemeralKey::create([], self::KEY);
            },
            Exception\InvalidArgumentException::class,
            self::KEY
        );
    }

    public function testShortSigningSecretDoesNotAppearInDiagnostic(): void
    {
        $short = 'B1C2';
        $header = WebhookTest::generateHeader([
            'signature' => 'synthetic signature',
            'debug_metadata' => ['secret' => '*other'],
        ]);

        try {
            WebhookSignature::verifyHeader('{}', $header, $short);
            self::fail('Expected signature verification to fail.');
        } catch (Exception\SignatureVerificationException $e) {
            self::assertStringNotContainsString($short, $e->getMessage());
        }
    }

    private function assertProtectedTrace(callable $call, string $error, string $marker): void
    {
        $old = \ini_set('zend.exception_ignore_args', '0');

        try {
            try {
                $call();
                self::fail('Expected an SDK exception.');
            } catch (\Throwable $e) {
                self::assertInstanceOf($error, $e);
                $checked = 0;
                foreach ($e->getTrace() as $frame) {
                    if (0 === \strpos($frame['class'] ?? '', 'Stripe\\') && self::class !== ($frame['class'] ?? null)) {
                        self::assertArrayHasKey('args', $frame);
                        self::assertTraceArgumentHidden($frame['args'], $marker);
                        ++$checked;
                    }
                }
                self::assertGreaterThan(0, $checked);
            }
        } finally {
            if (false !== $old) {
                \ini_set('zend.exception_ignore_args', $old);
            }
        }
    }

    private static function assertTraceArgumentHidden($value, string $marker): void
    {
        if ($value instanceof \SensitiveParameterValue) {
            // Check the SDK protection itself even with PHP's built-in backstop.
            self::assertTraceArgumentHidden($value->getValue(), $marker);
        } elseif (\is_array($value)) {
            foreach ($value as $child) {
                self::assertTraceArgumentHidden($child, $marker);
            }
        } elseif (\is_string($value)) {
            self::assertStringNotContainsString($marker, $value);
        }
    }
}
