<?php

namespace Stripe;

class StripeEventNotificationHandler extends AbstractEventNotificationHandler
{
    /** @var null|Util\Secret */
    private $webhookSecret;

    /**
     * Constructor for StripeEventNotificationHandler.
     *
     * @param StripeClient $client The Stripe client to use for API interactions
     * @param string $webhookSecret The webhook secret for verifying signatures
     * @param callable(V2\Core\EventNotification, StripeClient, UnhandledNotificationDetails): void $fallbackCallback A callback that's invoked for unhandled events
     */
    public function __construct(
        $client,
        #[\SensitiveParameter]
        $webhookSecret,
        $fallbackCallback
    ) {
        $webhookSecret = Util\Secret::protect($webhookSecret);
        if (empty(Util\Secret::unwrap($webhookSecret))) {
            throw new Exception\InvalidArgumentException('webhookSecret must be a non-empty string');
        }

        parent::__construct($client, $fallbackCallback);
        $this->webhookSecret = $webhookSecret;
    }

    public function __unserialize(
        #[\SensitiveParameter]
        array $data
    ): void {
        $data = Util\Util::unmangleSerializedProperties($data);
        $value = $data['webhookSecret'] ?? null;
        $this->webhookSecret = $value instanceof Util\Secret ? $value : null;
        unset($data['webhookSecret'], $data['clientConfig']);
        parent::__unserialize($data);
    }

    /**
     * Creates a handler that processes events without webhook signature verification.
     * Intended for pre-authenticated channels like AWS EventBridge or Azure Event Grid.
     *
     * @param StripeClient $client The Stripe client to use for API interactions
     * @param callable(V2\Core\EventNotification, StripeClient, UnhandledNotificationDetails): void $fallbackCallback A callback that's invoked for unhandled events
     *
     * @return StripeEventNotificationHandlerWithoutVerification
     */
    public static function withoutVerification($client, $fallbackCallback)
    {
        return new StripeEventNotificationHandlerWithoutVerification($client, $fallbackCallback);
    }

    /**
     * Handles an incoming webhook payload by dispatching to the appropriate registered handler, if available.
     *
     * @param string $payload The raw webhook payload
     * @param string $sigHeader The value of the Stripe-Signature header
     *
     * @return void
     *
     * @throws Exception\UnexpectedValueException if no handler is registered for the event type
     * @throws \Exception any exception that may be thrown by a registered function
     */
    public function handle($payload, $sigHeader)
    {
        $this->assertRuntimeHandler();

        // we're ok with this write being naiive because the expectation is that users register functions
        $this->hasHandledEvents = true;

        $notif = $this->client->parseEventNotification(
            $payload,
            $sigHeader,
            \in_array(\get_class($this->client), [StripeClient::class, BaseStripeClient::class], true)
                ? $this->webhookSecret
                : Util\Secret::unwrap($this->webhookSecret)
        );

        $this->dispatch($notif);
    }
}
