<?php

namespace Stripe;

/**
 * Shared registration and dispatch machinery for StripeEventNotificationHandler and
 * StripeEventNotificationHandlerWithoutVerification.
 *
 * Deliberately declares no handle(). PHP requires an override to stay compatible with
 * the parent's parameter list, so neither handler can subclass the other without
 * carrying a parameter it doesn't want; as siblings, each declares its own signature.
 *
 * @internal implementation detail; do not depend on this class directly
 */
abstract class AbstractEventNotificationHandler
{
    /** @var array<string, callable> */
    protected $registeredHandlers = [];
    /** @var StripeClient */
    protected $client;
    protected $hasHandledEvents = false;
    /** @var callable(V2\Core\EventNotification, StripeClient, UnhandledNotificationDetails): void */
    protected $fallbackCallback;
    /** @var null|callable(V2\Core\EventNotification, StripeClient): bool */
    protected $preHandleCallback = null;

    /**
     * @param StripeClient $client The Stripe client to use for API interactions
     * @param callable(V2\Core\EventNotification, StripeClient, UnhandledNotificationDetails): void $fallbackCallback A callback that's invoked for unhandled events. It receives the notification as parsed, so it's a specific subclass for event types this SDK knows about and an Events\UnknownEventNotification otherwise; check UnhandledNotificationDetails::$isKnownEventType or use instanceof to narrow
     */
    public function __construct($client, $fallbackCallback)
    {
        $this->client = $client;
        $this->fallbackCallback = $fallbackCallback;
    }

    public function __debugInfo(): array
    {
        return [
            'registeredEventTypes' => $this->getRegisteredHandlers(),
            'client' => $this->client,
        ];
    }

    public function __serialize(): array
    {
        throw new \LogicException('Event notification handlers cannot be serialized or unserialized. Build a new handler at runtime.');
    }

    public function __unserialize(
        #[\SensitiveParameter]
        array $data
    ): void {
        $data = [];

        throw new \LogicException('Event notification handlers cannot be serialized or unserialized. Build a new handler at runtime.');
    }

    /**
     * Returns a sorted list of registered event types.
     *
     * @return string[] List of registered event type strings
     */
    public function getRegisteredHandlers()
    {
        $eventTypes = array_keys($this->registeredHandlers);
        \sort($eventTypes);

        return $eventTypes;
    }

    /**
     * Dispatches a parsed event notification to the appropriate handler.
     *
     * @param V2\Core\EventNotification $notif The parsed event notification
     *
     * @return void
     */
    protected function dispatch($notif)
    {
        $eventType = $notif->type;

        // Create a new client instance with the event's context instead of modifying the shared client
        $eventClient = $this->createClientWithContext($notif->context);

        if (null !== $this->preHandleCallback && !\call_user_func($this->preHandleCallback, $notif, $eventClient)) {
            return;
        }

        if (isset($this->registeredHandlers[$eventType])) {
            \call_user_func($this->registeredHandlers[$eventType], $notif, $eventClient);
        } else {
            \call_user_func($this->fallbackCallback, $notif, $eventClient, new UnhandledNotificationDetails(!$notif instanceof Events\UnknownEventNotification));
        }
    }

    /**
     * Creates a new StripeClient instance with the specified stripe_context.
     *
     * @param null|string $context The stripe_context to use for the new client
     *
     * @return StripeClient A new StripeClient instance with the specified context
     */
    protected function createClientWithContext($context)
    {
        return $this->client->withStripeContext($context);
    }

    /**
     * Callbacks are expected to be registered on startup, so registering anything
     * after handling an event indicates a bug.
     *
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    private function assertHasntHandledYet()
    {
        if ($this->hasHandledEvents) {
            throw new Exception\BadMethodCallException('Cannot register new callbacks after an event has been handled. This is indicative of a bug.');
        }
    }

    /**
     * Registers a handler for a specific event type.
     *
     * @param string $eventType The event type to register the handler for
     * @param callable $handler The handler function to call when the event is received
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    protected function register($eventType, $handler)
    {
        $this->assertHasntHandledYet();
        if (isset($this->registeredHandlers[$eventType])) {
            throw new Exception\InvalidArgumentException("Callback for event type \"{$eventType}\" is already registered");
        }

        $this->registeredHandlers[$eventType] = $handler;
    }

    /**
     * Registers a function that will be run before any event-specific callbacks. A useful place to
     * store event-agnostic logic, such as logging or checking for
     * [duplicate event deliveries](https://docs.stripe.com/webhooks#handle-duplicate-events).
     *
     * Returning `true` causes handling to continue as normal; returning `false` returns from
     * `.handle()` immediately, so neither the registered callback nor the fallback callback are called.
     *
     * @param callable(V2\Core\EventNotification, StripeClient): bool $handler Return false to stop handling before any callback runs
     *
     * @throws Exception\InvalidArgumentException if a pre-handle hook is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function preHandle($handler)
    {
        $this->assertHasntHandledYet();
        if (null !== $this->preHandleCallback) {
            throw new Exception\InvalidArgumentException('A preHandle callback is already registered');
        }

        $this->preHandleCallback = $handler;
    }

    // event-handler-methods: The beginning of the section generated from our OpenAPI spec
    /**
     * Registers a handler for the "v1.account.application.authorized" event.
     *
     * @param callable(Events\V1AccountApplicationAuthorizedEventNotification, StripeClient): void $handler Handles v1.account.application.authorized events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1AccountApplicationAuthorized($handler)
    {
        $this->register('v1.account.application.authorized', $handler);
    }

    /**
     * Registers a handler for the "v1.account.application.deauthorized" event.
     *
     * @param callable(Events\V1AccountApplicationDeauthorizedEventNotification, StripeClient): void $handler Handles v1.account.application.deauthorized events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1AccountApplicationDeauthorized($handler)
    {
        $this->register('v1.account.application.deauthorized', $handler);
    }

    /**
     * Registers a handler for the "v1.account.business_type_changed" event.
     *
     * @param callable(Events\V1AccountBusinessTypeChangedEventNotification, StripeClient): void $handler Handles v1.account.business_type_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1AccountBusinessTypeChanged($handler)
    {
        $this->register('v1.account.business_type_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.account.details_submitted" event.
     *
     * @param callable(Events\V1AccountDetailsSubmittedEventNotification, StripeClient): void $handler Handles v1.account.details_submitted events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1AccountDetailsSubmitted($handler)
    {
        $this->register('v1.account.details_submitted', $handler);
    }

    /**
     * Registers a handler for the "v1.account.external_account.created" event.
     *
     * @param callable(Events\V1AccountExternalAccountCreatedEventNotification, StripeClient): void $handler Handles v1.account.external_account.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1AccountExternalAccountCreated($handler)
    {
        $this->register('v1.account.external_account.created', $handler);
    }

    /**
     * Registers a handler for the "v1.account.external_account.default_for_currency_changed" event.
     *
     * @param callable(Events\V1AccountExternalAccountDefaultForCurrencyChangedEventNotification, StripeClient): void $handler Handles v1.account.external_account.default_for_currency_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1AccountExternalAccountDefaultForCurrencyChanged($handler)
    {
        $this->register(
            'v1.account.external_account.default_for_currency_changed',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.account.external_account.deleted" event.
     *
     * @param callable(Events\V1AccountExternalAccountDeletedEventNotification, StripeClient): void $handler Handles v1.account.external_account.deleted events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1AccountExternalAccountDeleted($handler)
    {
        $this->register('v1.account.external_account.deleted', $handler);
    }

    /**
     * Registers a handler for the "v1.account.external_account.errored" event.
     *
     * @param callable(Events\V1AccountExternalAccountErroredEventNotification, StripeClient): void $handler Handles v1.account.external_account.errored events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1AccountExternalAccountErrored($handler)
    {
        $this->register('v1.account.external_account.errored', $handler);
    }

    /**
     * Registers a handler for the "v1.account.external_account.payout_method_added" event.
     *
     * @param callable(Events\V1AccountExternalAccountPayoutMethodAddedEventNotification, StripeClient): void $handler Handles v1.account.external_account.payout_method_added events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1AccountExternalAccountPayoutMethodAdded($handler)
    {
        $this->register(
            'v1.account.external_account.payout_method_added',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.account.external_account.payout_method_removed" event.
     *
     * @param callable(Events\V1AccountExternalAccountPayoutMethodRemovedEventNotification, StripeClient): void $handler Handles v1.account.external_account.payout_method_removed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1AccountExternalAccountPayoutMethodRemoved($handler)
    {
        $this->register(
            'v1.account.external_account.payout_method_removed',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.account.external_account.tokenized_account_number_deactivated" event.
     *
     * @param callable(Events\V1AccountExternalAccountTokenizedAccountNumberDeactivatedEventNotification, StripeClient): void $handler Handles v1.account.external_account.tokenized_account_number_deactivated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1AccountExternalAccountTokenizedAccountNumberDeactivated(
        $handler
    ) {
        $this->register(
            'v1.account.external_account.tokenized_account_number_deactivated',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.account.external_account.updated" event.
     *
     * @param callable(Events\V1AccountExternalAccountUpdatedEventNotification, StripeClient): void $handler Handles v1.account.external_account.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1AccountExternalAccountUpdated($handler)
    {
        $this->register('v1.account.external_account.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.account.external_account.verification_failed" event.
     *
     * @param callable(Events\V1AccountExternalAccountVerificationFailedEventNotification, StripeClient): void $handler Handles v1.account.external_account.verification_failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1AccountExternalAccountVerificationFailed($handler)
    {
        $this->register(
            'v1.account.external_account.verification_failed',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.account.requirements_changed" event.
     *
     * @param callable(Events\V1AccountRequirementsChangedEventNotification, StripeClient): void $handler Handles v1.account.requirements_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1AccountRequirementsChanged($handler)
    {
        $this->register('v1.account.requirements_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.account.tos_acceptance_changed" event.
     *
     * @param callable(Events\V1AccountTosAcceptanceChangedEventNotification, StripeClient): void $handler Handles v1.account.tos_acceptance_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1AccountTosAcceptanceChanged($handler)
    {
        $this->register('v1.account.tos_acceptance_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.account.updated" event.
     *
     * @param callable(Events\V1AccountUpdatedEventNotification, StripeClient): void $handler Handles v1.account.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1AccountUpdated($handler)
    {
        $this->register('v1.account.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.account_signals[delinquency].created" event.
     *
     * @param callable(Events\V1AccountSignalsIncludingDelinquencyCreatedEventNotification, StripeClient): void $handler Handles v1.account_signals[delinquency].created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1AccountSignalsIncludingDelinquencyCreated($handler)
    {
        $this->register('v1.account_signals[delinquency].created', $handler);
    }

    /**
     * Registers a handler for the "v1.application_fee.created" event.
     *
     * @param callable(Events\V1ApplicationFeeCreatedEventNotification, StripeClient): void $handler Handles v1.application_fee.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ApplicationFeeCreated($handler)
    {
        $this->register('v1.application_fee.created', $handler);
    }

    /**
     * Registers a handler for the "v1.application_fee.refund.updated" event.
     *
     * @param callable(Events\V1ApplicationFeeRefundUpdatedEventNotification, StripeClient): void $handler Handles v1.application_fee.refund.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ApplicationFeeRefundUpdated($handler)
    {
        $this->register('v1.application_fee.refund.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.application_fee.refunded" event.
     *
     * @param callable(Events\V1ApplicationFeeRefundedEventNotification, StripeClient): void $handler Handles v1.application_fee.refunded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ApplicationFeeRefunded($handler)
    {
        $this->register('v1.application_fee.refunded', $handler);
    }

    /**
     * Registers a handler for the "v1.balance.available" event.
     *
     * @param callable(Events\V1BalanceAvailableEventNotification, StripeClient): void $handler Handles v1.balance.available events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1BalanceAvailable($handler)
    {
        $this->register('v1.balance.available', $handler);
    }

    /**
     * Registers a handler for the "v1.balance_settings.updated" event.
     *
     * @param callable(Events\V1BalanceSettingsUpdatedEventNotification, StripeClient): void $handler Handles v1.balance_settings.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1BalanceSettingsUpdated($handler)
    {
        $this->register('v1.balance_settings.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.billing.alert.triggered" event.
     *
     * @param callable(Events\V1BillingAlertTriggeredEventNotification, StripeClient): void $handler Handles v1.billing.alert.triggered events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1BillingAlertTriggered($handler)
    {
        $this->register('v1.billing.alert.triggered', $handler);
    }

    /**
     * Registers a handler for the "v1.billing.credit_balance_transaction.created" event.
     *
     * @param callable(Events\V1BillingCreditBalanceTransactionCreatedEventNotification, StripeClient): void $handler Handles v1.billing.credit_balance_transaction.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1BillingCreditBalanceTransactionCreated($handler)
    {
        $this->register('v1.billing.credit_balance_transaction.created', $handler);
    }

    /**
     * Registers a handler for the "v1.billing.credit_grant.created" event.
     *
     * @param callable(Events\V1BillingCreditGrantCreatedEventNotification, StripeClient): void $handler Handles v1.billing.credit_grant.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1BillingCreditGrantCreated($handler)
    {
        $this->register('v1.billing.credit_grant.created', $handler);
    }

    /**
     * Registers a handler for the "v1.billing.credit_grant.expires_at_changed" event.
     *
     * @param callable(Events\V1BillingCreditGrantExpiresAtChangedEventNotification, StripeClient): void $handler Handles v1.billing.credit_grant.expires_at_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1BillingCreditGrantExpiresAtChanged($handler)
    {
        $this->register('v1.billing.credit_grant.expires_at_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.billing.credit_grant.updated" event.
     *
     * @param callable(Events\V1BillingCreditGrantUpdatedEventNotification, StripeClient): void $handler Handles v1.billing.credit_grant.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1BillingCreditGrantUpdated($handler)
    {
        $this->register('v1.billing.credit_grant.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.billing.credit_grant.voided" event.
     *
     * @param callable(Events\V1BillingCreditGrantVoidedEventNotification, StripeClient): void $handler Handles v1.billing.credit_grant.voided events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1BillingCreditGrantVoided($handler)
    {
        $this->register('v1.billing.credit_grant.voided', $handler);
    }

    /**
     * Registers a handler for the "v1.billing.meter.created" event.
     *
     * @param callable(Events\V1BillingMeterCreatedEventNotification, StripeClient): void $handler Handles v1.billing.meter.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1BillingMeterCreated($handler)
    {
        $this->register('v1.billing.meter.created', $handler);
    }

    /**
     * Registers a handler for the "v1.billing.meter.deactivated" event.
     *
     * @param callable(Events\V1BillingMeterDeactivatedEventNotification, StripeClient): void $handler Handles v1.billing.meter.deactivated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1BillingMeterDeactivated($handler)
    {
        $this->register('v1.billing.meter.deactivated', $handler);
    }

    /**
     * Registers a handler for the "v1.billing.meter.error_report_triggered" event.
     *
     * @param callable(Events\V1BillingMeterErrorReportTriggeredEventNotification, StripeClient): void $handler Handles v1.billing.meter.error_report_triggered events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1BillingMeterErrorReportTriggered($handler)
    {
        $this->register('v1.billing.meter.error_report_triggered', $handler);
    }

    /**
     * Registers a handler for the "v1.billing.meter.no_meter_found" event.
     *
     * @param callable(Events\V1BillingMeterNoMeterFoundEventNotification, StripeClient): void $handler Handles v1.billing.meter.no_meter_found events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1BillingMeterNoMeterFound($handler)
    {
        $this->register('v1.billing.meter.no_meter_found', $handler);
    }

    /**
     * Registers a handler for the "v1.billing.meter.reactivated" event.
     *
     * @param callable(Events\V1BillingMeterReactivatedEventNotification, StripeClient): void $handler Handles v1.billing.meter.reactivated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1BillingMeterReactivated($handler)
    {
        $this->register('v1.billing.meter.reactivated', $handler);
    }

    /**
     * Registers a handler for the "v1.billing.meter.updated" event.
     *
     * @param callable(Events\V1BillingMeterUpdatedEventNotification, StripeClient): void $handler Handles v1.billing.meter.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1BillingMeterUpdated($handler)
    {
        $this->register('v1.billing.meter.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.billing_portal.configuration.created" event.
     *
     * @param callable(Events\V1BillingPortalConfigurationCreatedEventNotification, StripeClient): void $handler Handles v1.billing_portal.configuration.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1BillingPortalConfigurationCreated($handler)
    {
        $this->register('v1.billing_portal.configuration.created', $handler);
    }

    /**
     * Registers a handler for the "v1.billing_portal.configuration.deactivated" event.
     *
     * @param callable(Events\V1BillingPortalConfigurationDeactivatedEventNotification, StripeClient): void $handler Handles v1.billing_portal.configuration.deactivated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1BillingPortalConfigurationDeactivated($handler)
    {
        $this->register('v1.billing_portal.configuration.deactivated', $handler);
    }

    /**
     * Registers a handler for the "v1.billing_portal.configuration.features_changed" event.
     *
     * @param callable(Events\V1BillingPortalConfigurationFeaturesChangedEventNotification, StripeClient): void $handler Handles v1.billing_portal.configuration.features_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1BillingPortalConfigurationFeaturesChanged($handler)
    {
        $this->register(
            'v1.billing_portal.configuration.features_changed',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.billing_portal.configuration.reactivated" event.
     *
     * @param callable(Events\V1BillingPortalConfigurationReactivatedEventNotification, StripeClient): void $handler Handles v1.billing_portal.configuration.reactivated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1BillingPortalConfigurationReactivated($handler)
    {
        $this->register('v1.billing_portal.configuration.reactivated', $handler);
    }

    /**
     * Registers a handler for the "v1.billing_portal.configuration.updated" event.
     *
     * @param callable(Events\V1BillingPortalConfigurationUpdatedEventNotification, StripeClient): void $handler Handles v1.billing_portal.configuration.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1BillingPortalConfigurationUpdated($handler)
    {
        $this->register('v1.billing_portal.configuration.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.billing_portal.session.created" event.
     *
     * @param callable(Events\V1BillingPortalSessionCreatedEventNotification, StripeClient): void $handler Handles v1.billing_portal.session.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1BillingPortalSessionCreated($handler)
    {
        $this->register('v1.billing_portal.session.created', $handler);
    }

    /**
     * Registers a handler for the "v1.capability.active" event.
     *
     * @param callable(Events\V1CapabilityActiveEventNotification, StripeClient): void $handler Handles v1.capability.active events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CapabilityActive($handler)
    {
        $this->register('v1.capability.active', $handler);
    }

    /**
     * Registers a handler for the "v1.capability.inactive" event.
     *
     * @param callable(Events\V1CapabilityInactiveEventNotification, StripeClient): void $handler Handles v1.capability.inactive events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CapabilityInactive($handler)
    {
        $this->register('v1.capability.inactive', $handler);
    }

    /**
     * Registers a handler for the "v1.capability.requirements_changed" event.
     *
     * @param callable(Events\V1CapabilityRequirementsChangedEventNotification, StripeClient): void $handler Handles v1.capability.requirements_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CapabilityRequirementsChanged($handler)
    {
        $this->register('v1.capability.requirements_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.capability.unrequested" event.
     *
     * @param callable(Events\V1CapabilityUnrequestedEventNotification, StripeClient): void $handler Handles v1.capability.unrequested events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CapabilityUnrequested($handler)
    {
        $this->register('v1.capability.unrequested', $handler);
    }

    /**
     * Registers a handler for the "v1.capability.updated" event.
     *
     * @param callable(Events\V1CapabilityUpdatedEventNotification, StripeClient): void $handler Handles v1.capability.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CapabilityUpdated($handler)
    {
        $this->register('v1.capability.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.cash_balance.funds_available" event.
     *
     * @param callable(Events\V1CashBalanceFundsAvailableEventNotification, StripeClient): void $handler Handles v1.cash_balance.funds_available events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CashBalanceFundsAvailable($handler)
    {
        $this->register('v1.cash_balance.funds_available', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.balance_transaction_created" event.
     *
     * @param callable(Events\V1ChargeBalanceTransactionCreatedEventNotification, StripeClient): void $handler Handles v1.charge.balance_transaction_created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeBalanceTransactionCreated($handler)
    {
        $this->register('v1.charge.balance_transaction_created', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.captured" event.
     *
     * @param callable(Events\V1ChargeCapturedEventNotification, StripeClient): void $handler Handles v1.charge.captured events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeCaptured($handler)
    {
        $this->register('v1.charge.captured', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.dispute.appeal_needs_response" event.
     *
     * @param callable(Events\V1ChargeDisputeAppealNeedsResponseEventNotification, StripeClient): void $handler Handles v1.charge.dispute.appeal_needs_response events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeDisputeAppealNeedsResponse($handler)
    {
        $this->register('v1.charge.dispute.appeal_needs_response', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.dispute.appeal_under_review" event.
     *
     * @param callable(Events\V1ChargeDisputeAppealUnderReviewEventNotification, StripeClient): void $handler Handles v1.charge.dispute.appeal_under_review events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeDisputeAppealUnderReview($handler)
    {
        $this->register('v1.charge.dispute.appeal_under_review', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.dispute.closed" event.
     *
     * @param callable(Events\V1ChargeDisputeClosedEventNotification, StripeClient): void $handler Handles v1.charge.dispute.closed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeDisputeClosed($handler)
    {
        $this->register('v1.charge.dispute.closed', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.dispute.created" event.
     *
     * @param callable(Events\V1ChargeDisputeCreatedEventNotification, StripeClient): void $handler Handles v1.charge.dispute.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeDisputeCreated($handler)
    {
        $this->register('v1.charge.dispute.created', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.dispute.enhanced_eligibility_changed" event.
     *
     * @param callable(Events\V1ChargeDisputeEnhancedEligibilityChangedEventNotification, StripeClient): void $handler Handles v1.charge.dispute.enhanced_eligibility_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeDisputeEnhancedEligibilityChanged($handler)
    {
        $this->register('v1.charge.dispute.enhanced_eligibility_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.dispute.evidence_due_by_changed" event.
     *
     * @param callable(Events\V1ChargeDisputeEvidenceDueByChangedEventNotification, StripeClient): void $handler Handles v1.charge.dispute.evidence_due_by_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeDisputeEvidenceDueByChanged($handler)
    {
        $this->register('v1.charge.dispute.evidence_due_by_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.dispute.funds_reinstated" event.
     *
     * @param callable(Events\V1ChargeDisputeFundsReinstatedEventNotification, StripeClient): void $handler Handles v1.charge.dispute.funds_reinstated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeDisputeFundsReinstated($handler)
    {
        $this->register('v1.charge.dispute.funds_reinstated', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.dispute.funds_withdrawn" event.
     *
     * @param callable(Events\V1ChargeDisputeFundsWithdrawnEventNotification, StripeClient): void $handler Handles v1.charge.dispute.funds_withdrawn events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeDisputeFundsWithdrawn($handler)
    {
        $this->register('v1.charge.dispute.funds_withdrawn', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.dispute.lost" event.
     *
     * @param callable(Events\V1ChargeDisputeLostEventNotification, StripeClient): void $handler Handles v1.charge.dispute.lost events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeDisputeLost($handler)
    {
        $this->register('v1.charge.dispute.lost', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.dispute.needs_response" event.
     *
     * @param callable(Events\V1ChargeDisputeNeedsResponseEventNotification, StripeClient): void $handler Handles v1.charge.dispute.needs_response events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeDisputeNeedsResponse($handler)
    {
        $this->register('v1.charge.dispute.needs_response', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.dispute.prevented" event.
     *
     * @param callable(Events\V1ChargeDisputePreventedEventNotification, StripeClient): void $handler Handles v1.charge.dispute.prevented events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeDisputePrevented($handler)
    {
        $this->register('v1.charge.dispute.prevented', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.dispute.smart_disputes_available" event.
     *
     * @param callable(Events\V1ChargeDisputeSmartDisputesAvailableEventNotification, StripeClient): void $handler Handles v1.charge.dispute.smart_disputes_available events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeDisputeSmartDisputesAvailable($handler)
    {
        $this->register('v1.charge.dispute.smart_disputes_available', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.dispute.smart_disputes_requires_evidence" event.
     *
     * @param callable(Events\V1ChargeDisputeSmartDisputesRequiresEvidenceEventNotification, StripeClient): void $handler Handles v1.charge.dispute.smart_disputes_requires_evidence events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeDisputeSmartDisputesRequiresEvidence($handler)
    {
        $this->register(
            'v1.charge.dispute.smart_disputes_requires_evidence',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.charge.dispute.smart_disputes_unavailable" event.
     *
     * @param callable(Events\V1ChargeDisputeSmartDisputesUnavailableEventNotification, StripeClient): void $handler Handles v1.charge.dispute.smart_disputes_unavailable events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeDisputeSmartDisputesUnavailable($handler)
    {
        $this->register('v1.charge.dispute.smart_disputes_unavailable', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.dispute.under_review" event.
     *
     * @param callable(Events\V1ChargeDisputeUnderReviewEventNotification, StripeClient): void $handler Handles v1.charge.dispute.under_review events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeDisputeUnderReview($handler)
    {
        $this->register('v1.charge.dispute.under_review', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.dispute.updated" event.
     *
     * @param callable(Events\V1ChargeDisputeUpdatedEventNotification, StripeClient): void $handler Handles v1.charge.dispute.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeDisputeUpdated($handler)
    {
        $this->register('v1.charge.dispute.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.dispute.warning_closed" event.
     *
     * @param callable(Events\V1ChargeDisputeWarningClosedEventNotification, StripeClient): void $handler Handles v1.charge.dispute.warning_closed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeDisputeWarningClosed($handler)
    {
        $this->register('v1.charge.dispute.warning_closed', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.dispute.warning_needs_response" event.
     *
     * @param callable(Events\V1ChargeDisputeWarningNeedsResponseEventNotification, StripeClient): void $handler Handles v1.charge.dispute.warning_needs_response events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeDisputeWarningNeedsResponse($handler)
    {
        $this->register('v1.charge.dispute.warning_needs_response', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.dispute.warning_under_review" event.
     *
     * @param callable(Events\V1ChargeDisputeWarningUnderReviewEventNotification, StripeClient): void $handler Handles v1.charge.dispute.warning_under_review events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeDisputeWarningUnderReview($handler)
    {
        $this->register('v1.charge.dispute.warning_under_review', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.dispute.won" event.
     *
     * @param callable(Events\V1ChargeDisputeWonEventNotification, StripeClient): void $handler Handles v1.charge.dispute.won events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeDisputeWon($handler)
    {
        $this->register('v1.charge.dispute.won', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.disputed" event.
     *
     * @param callable(Events\V1ChargeDisputedEventNotification, StripeClient): void $handler Handles v1.charge.disputed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeDisputed($handler)
    {
        $this->register('v1.charge.disputed', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.expired" event.
     *
     * @param callable(Events\V1ChargeExpiredEventNotification, StripeClient): void $handler Handles v1.charge.expired events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeExpired($handler)
    {
        $this->register('v1.charge.expired', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.failed" event.
     *
     * @param callable(Events\V1ChargeFailedEventNotification, StripeClient): void $handler Handles v1.charge.failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeFailed($handler)
    {
        $this->register('v1.charge.failed', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.fraud_details_updated" event.
     *
     * @param callable(Events\V1ChargeFraudDetailsUpdatedEventNotification, StripeClient): void $handler Handles v1.charge.fraud_details_updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeFraudDetailsUpdated($handler)
    {
        $this->register('v1.charge.fraud_details_updated', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.pending" event.
     *
     * @param callable(Events\V1ChargePendingEventNotification, StripeClient): void $handler Handles v1.charge.pending events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargePending($handler)
    {
        $this->register('v1.charge.pending', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.reauthorization_failed" event.
     *
     * @param callable(Events\V1ChargeReauthorizationFailedEventNotification, StripeClient): void $handler Handles v1.charge.reauthorization_failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeReauthorizationFailed($handler)
    {
        $this->register('v1.charge.reauthorization_failed', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.reauthorization_succeeded" event.
     *
     * @param callable(Events\V1ChargeReauthorizationSucceededEventNotification, StripeClient): void $handler Handles v1.charge.reauthorization_succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeReauthorizationSucceeded($handler)
    {
        $this->register('v1.charge.reauthorization_succeeded', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.refund.updated" event.
     *
     * @param callable(Events\V1ChargeRefundUpdatedEventNotification, StripeClient): void $handler Handles v1.charge.refund.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeRefundUpdated($handler)
    {
        $this->register('v1.charge.refund.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.refunded" event.
     *
     * @param callable(Events\V1ChargeRefundedEventNotification, StripeClient): void $handler Handles v1.charge.refunded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeRefunded($handler)
    {
        $this->register('v1.charge.refunded', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.succeeded" event.
     *
     * @param callable(Events\V1ChargeSucceededEventNotification, StripeClient): void $handler Handles v1.charge.succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeSucceeded($handler)
    {
        $this->register('v1.charge.succeeded', $handler);
    }

    /**
     * Registers a handler for the "v1.charge.updated" event.
     *
     * @param callable(Events\V1ChargeUpdatedEventNotification, StripeClient): void $handler Handles v1.charge.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ChargeUpdated($handler)
    {
        $this->register('v1.charge.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.checkout.session.async_payment_failed" event.
     *
     * @param callable(Events\V1CheckoutSessionAsyncPaymentFailedEventNotification, StripeClient): void $handler Handles v1.checkout.session.async_payment_failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CheckoutSessionAsyncPaymentFailed($handler)
    {
        $this->register('v1.checkout.session.async_payment_failed', $handler);
    }

    /**
     * Registers a handler for the "v1.checkout.session.async_payment_succeeded" event.
     *
     * @param callable(Events\V1CheckoutSessionAsyncPaymentSucceededEventNotification, StripeClient): void $handler Handles v1.checkout.session.async_payment_succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CheckoutSessionAsyncPaymentSucceeded($handler)
    {
        $this->register('v1.checkout.session.async_payment_succeeded', $handler);
    }

    /**
     * Registers a handler for the "v1.checkout.session.completed" event.
     *
     * @param callable(Events\V1CheckoutSessionCompletedEventNotification, StripeClient): void $handler Handles v1.checkout.session.completed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CheckoutSessionCompleted($handler)
    {
        $this->register('v1.checkout.session.completed', $handler);
    }

    /**
     * Registers a handler for the "v1.checkout.session.created" event.
     *
     * @param callable(Events\V1CheckoutSessionCreatedEventNotification, StripeClient): void $handler Handles v1.checkout.session.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CheckoutSessionCreated($handler)
    {
        $this->register('v1.checkout.session.created', $handler);
    }

    /**
     * Registers a handler for the "v1.checkout.session.expired" event.
     *
     * @param callable(Events\V1CheckoutSessionExpiredEventNotification, StripeClient): void $handler Handles v1.checkout.session.expired events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CheckoutSessionExpired($handler)
    {
        $this->register('v1.checkout.session.expired', $handler);
    }

    /**
     * Registers a handler for the "v1.climate.order.canceled" event.
     *
     * @param callable(Events\V1ClimateOrderCanceledEventNotification, StripeClient): void $handler Handles v1.climate.order.canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ClimateOrderCanceled($handler)
    {
        $this->register('v1.climate.order.canceled', $handler);
    }

    /**
     * Registers a handler for the "v1.climate.order.created" event.
     *
     * @param callable(Events\V1ClimateOrderCreatedEventNotification, StripeClient): void $handler Handles v1.climate.order.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ClimateOrderCreated($handler)
    {
        $this->register('v1.climate.order.created', $handler);
    }

    /**
     * Registers a handler for the "v1.climate.order.delayed" event.
     *
     * @param callable(Events\V1ClimateOrderDelayedEventNotification, StripeClient): void $handler Handles v1.climate.order.delayed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ClimateOrderDelayed($handler)
    {
        $this->register('v1.climate.order.delayed', $handler);
    }

    /**
     * Registers a handler for the "v1.climate.order.delivered" event.
     *
     * @param callable(Events\V1ClimateOrderDeliveredEventNotification, StripeClient): void $handler Handles v1.climate.order.delivered events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ClimateOrderDelivered($handler)
    {
        $this->register('v1.climate.order.delivered', $handler);
    }

    /**
     * Registers a handler for the "v1.climate.order.product_substituted" event.
     *
     * @param callable(Events\V1ClimateOrderProductSubstitutedEventNotification, StripeClient): void $handler Handles v1.climate.order.product_substituted events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ClimateOrderProductSubstituted($handler)
    {
        $this->register('v1.climate.order.product_substituted', $handler);
    }

    /**
     * Registers a handler for the "v1.climate.product.created" event.
     *
     * @param callable(Events\V1ClimateProductCreatedEventNotification, StripeClient): void $handler Handles v1.climate.product.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ClimateProductCreated($handler)
    {
        $this->register('v1.climate.product.created', $handler);
    }

    /**
     * Registers a handler for the "v1.climate.product.pricing_updated" event.
     *
     * @param callable(Events\V1ClimateProductPricingUpdatedEventNotification, StripeClient): void $handler Handles v1.climate.product.pricing_updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ClimateProductPricingUpdated($handler)
    {
        $this->register('v1.climate.product.pricing_updated', $handler);
    }

    /**
     * Registers a handler for the "v1.coupon.created" event.
     *
     * @param callable(Events\V1CouponCreatedEventNotification, StripeClient): void $handler Handles v1.coupon.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CouponCreated($handler)
    {
        $this->register('v1.coupon.created', $handler);
    }

    /**
     * Registers a handler for the "v1.coupon.deleted" event.
     *
     * @param callable(Events\V1CouponDeletedEventNotification, StripeClient): void $handler Handles v1.coupon.deleted events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CouponDeleted($handler)
    {
        $this->register('v1.coupon.deleted', $handler);
    }

    /**
     * Registers a handler for the "v1.coupon.updated" event.
     *
     * @param callable(Events\V1CouponUpdatedEventNotification, StripeClient): void $handler Handles v1.coupon.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CouponUpdated($handler)
    {
        $this->register('v1.coupon.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.credit_note.created" event.
     *
     * @param callable(Events\V1CreditNoteCreatedEventNotification, StripeClient): void $handler Handles v1.credit_note.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CreditNoteCreated($handler)
    {
        $this->register('v1.credit_note.created', $handler);
    }

    /**
     * Registers a handler for the "v1.credit_note.updated" event.
     *
     * @param callable(Events\V1CreditNoteUpdatedEventNotification, StripeClient): void $handler Handles v1.credit_note.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CreditNoteUpdated($handler)
    {
        $this->register('v1.credit_note.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.credit_note.voided" event.
     *
     * @param callable(Events\V1CreditNoteVoidedEventNotification, StripeClient): void $handler Handles v1.credit_note.voided events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CreditNoteVoided($handler)
    {
        $this->register('v1.credit_note.voided', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.address_changed" event.
     *
     * @param callable(Events\V1CustomerAddressChangedEventNotification, StripeClient): void $handler Handles v1.customer.address_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerAddressChanged($handler)
    {
        $this->register('v1.customer.address_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.created" event.
     *
     * @param callable(Events\V1CustomerCreatedEventNotification, StripeClient): void $handler Handles v1.customer.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerCreated($handler)
    {
        $this->register('v1.customer.created', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.default_source_changed" event.
     *
     * @param callable(Events\V1CustomerDefaultSourceChangedEventNotification, StripeClient): void $handler Handles v1.customer.default_source_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerDefaultSourceChanged($handler)
    {
        $this->register('v1.customer.default_source_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.deleted" event.
     *
     * @param callable(Events\V1CustomerDeletedEventNotification, StripeClient): void $handler Handles v1.customer.deleted events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerDeleted($handler)
    {
        $this->register('v1.customer.deleted', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.delinquent" event.
     *
     * @param callable(Events\V1CustomerDelinquentEventNotification, StripeClient): void $handler Handles v1.customer.delinquent events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerDelinquent($handler)
    {
        $this->register('v1.customer.delinquent', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.discount.source_changed" event.
     *
     * @param callable(Events\V1CustomerDiscountSourceChangedEventNotification, StripeClient): void $handler Handles v1.customer.discount.source_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerDiscountSourceChanged($handler)
    {
        $this->register('v1.customer.discount.source_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.invoice_settings_changed" event.
     *
     * @param callable(Events\V1CustomerInvoiceSettingsChangedEventNotification, StripeClient): void $handler Handles v1.customer.invoice_settings_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerInvoiceSettingsChanged($handler)
    {
        $this->register('v1.customer.invoice_settings_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.no_longer_delinquent" event.
     *
     * @param callable(Events\V1CustomerNoLongerDelinquentEventNotification, StripeClient): void $handler Handles v1.customer.no_longer_delinquent events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerNoLongerDelinquent($handler)
    {
        $this->register('v1.customer.no_longer_delinquent', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.no_longer_tax_exempt" event.
     *
     * @param callable(Events\V1CustomerNoLongerTaxExemptEventNotification, StripeClient): void $handler Handles v1.customer.no_longer_tax_exempt events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerNoLongerTaxExempt($handler)
    {
        $this->register('v1.customer.no_longer_tax_exempt', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.source.errored" event.
     *
     * @param callable(Events\V1CustomerSourceErroredEventNotification, StripeClient): void $handler Handles v1.customer.source.errored events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerSourceErrored($handler)
    {
        $this->register('v1.customer.source.errored', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.source.expiration_changed" event.
     *
     * @param callable(Events\V1CustomerSourceExpirationChangedEventNotification, StripeClient): void $handler Handles v1.customer.source.expiration_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerSourceExpirationChanged($handler)
    {
        $this->register('v1.customer.source.expiration_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.source.tokenized_account_number_deactivated" event.
     *
     * @param callable(Events\V1CustomerSourceTokenizedAccountNumberDeactivatedEventNotification, StripeClient): void $handler Handles v1.customer.source.tokenized_account_number_deactivated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerSourceTokenizedAccountNumberDeactivated($handler)
    {
        $this->register(
            'v1.customer.source.tokenized_account_number_deactivated',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.customer.source.validated" event.
     *
     * @param callable(Events\V1CustomerSourceValidatedEventNotification, StripeClient): void $handler Handles v1.customer.source.validated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerSourceValidated($handler)
    {
        $this->register('v1.customer.source.validated', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.source.verification_failed" event.
     *
     * @param callable(Events\V1CustomerSourceVerificationFailedEventNotification, StripeClient): void $handler Handles v1.customer.source.verification_failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerSourceVerificationFailed($handler)
    {
        $this->register('v1.customer.source.verification_failed', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.source.verified" event.
     *
     * @param callable(Events\V1CustomerSourceVerifiedEventNotification, StripeClient): void $handler Handles v1.customer.source.verified events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerSourceVerified($handler)
    {
        $this->register('v1.customer.source.verified', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.subscription.active" event.
     *
     * @param callable(Events\V1CustomerSubscriptionActiveEventNotification, StripeClient): void $handler Handles v1.customer.subscription.active events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerSubscriptionActive($handler)
    {
        $this->register('v1.customer.subscription.active', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.subscription.cancel_at_changed" event.
     *
     * @param callable(Events\V1CustomerSubscriptionCancelAtChangedEventNotification, StripeClient): void $handler Handles v1.customer.subscription.cancel_at_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerSubscriptionCancelAtChanged($handler)
    {
        $this->register('v1.customer.subscription.cancel_at_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.subscription.created" event.
     *
     * @param callable(Events\V1CustomerSubscriptionCreatedEventNotification, StripeClient): void $handler Handles v1.customer.subscription.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerSubscriptionCreated($handler)
    {
        $this->register('v1.customer.subscription.created', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.subscription.default_payment_method_changed" event.
     *
     * @param callable(Events\V1CustomerSubscriptionDefaultPaymentMethodChangedEventNotification, StripeClient): void $handler Handles v1.customer.subscription.default_payment_method_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerSubscriptionDefaultPaymentMethodChanged($handler)
    {
        $this->register(
            'v1.customer.subscription.default_payment_method_changed',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.customer.subscription.deleted" event.
     *
     * @param callable(Events\V1CustomerSubscriptionDeletedEventNotification, StripeClient): void $handler Handles v1.customer.subscription.deleted events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerSubscriptionDeleted($handler)
    {
        $this->register('v1.customer.subscription.deleted', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.subscription.incomplete" event.
     *
     * @param callable(Events\V1CustomerSubscriptionIncompleteEventNotification, StripeClient): void $handler Handles v1.customer.subscription.incomplete events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerSubscriptionIncomplete($handler)
    {
        $this->register('v1.customer.subscription.incomplete', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.subscription.incomplete_expired" event.
     *
     * @param callable(Events\V1CustomerSubscriptionIncompleteExpiredEventNotification, StripeClient): void $handler Handles v1.customer.subscription.incomplete_expired events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerSubscriptionIncompleteExpired($handler)
    {
        $this->register('v1.customer.subscription.incomplete_expired', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.subscription.item_added" event.
     *
     * @param callable(Events\V1CustomerSubscriptionItemAddedEventNotification, StripeClient): void $handler Handles v1.customer.subscription.item_added events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerSubscriptionItemAdded($handler)
    {
        $this->register('v1.customer.subscription.item_added', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.subscription.item_price_changed" event.
     *
     * @param callable(Events\V1CustomerSubscriptionItemPriceChangedEventNotification, StripeClient): void $handler Handles v1.customer.subscription.item_price_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerSubscriptionItemPriceChanged($handler)
    {
        $this->register('v1.customer.subscription.item_price_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.subscription.item_quantity_changed" event.
     *
     * @param callable(Events\V1CustomerSubscriptionItemQuantityChangedEventNotification, StripeClient): void $handler Handles v1.customer.subscription.item_quantity_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerSubscriptionItemQuantityChanged($handler)
    {
        $this->register('v1.customer.subscription.item_quantity_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.subscription.item_removed" event.
     *
     * @param callable(Events\V1CustomerSubscriptionItemRemovedEventNotification, StripeClient): void $handler Handles v1.customer.subscription.item_removed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerSubscriptionItemRemoved($handler)
    {
        $this->register('v1.customer.subscription.item_removed', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.subscription.item_tax_rates_changed" event.
     *
     * @param callable(Events\V1CustomerSubscriptionItemTaxRatesChangedEventNotification, StripeClient): void $handler Handles v1.customer.subscription.item_tax_rates_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerSubscriptionItemTaxRatesChanged($handler)
    {
        $this->register(
            'v1.customer.subscription.item_tax_rates_changed',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.customer.subscription.past_due" event.
     *
     * @param callable(Events\V1CustomerSubscriptionPastDueEventNotification, StripeClient): void $handler Handles v1.customer.subscription.past_due events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerSubscriptionPastDue($handler)
    {
        $this->register('v1.customer.subscription.past_due', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.subscription.paused" event.
     *
     * @param callable(Events\V1CustomerSubscriptionPausedEventNotification, StripeClient): void $handler Handles v1.customer.subscription.paused events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerSubscriptionPaused($handler)
    {
        $this->register('v1.customer.subscription.paused', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.subscription.pending_update_applied" event.
     *
     * @param callable(Events\V1CustomerSubscriptionPendingUpdateAppliedEventNotification, StripeClient): void $handler Handles v1.customer.subscription.pending_update_applied events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerSubscriptionPendingUpdateApplied($handler)
    {
        $this->register(
            'v1.customer.subscription.pending_update_applied',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.customer.subscription.pending_update_expired" event.
     *
     * @param callable(Events\V1CustomerSubscriptionPendingUpdateExpiredEventNotification, StripeClient): void $handler Handles v1.customer.subscription.pending_update_expired events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerSubscriptionPendingUpdateExpired($handler)
    {
        $this->register(
            'v1.customer.subscription.pending_update_expired',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.customer.subscription.resumed" event.
     *
     * @param callable(Events\V1CustomerSubscriptionResumedEventNotification, StripeClient): void $handler Handles v1.customer.subscription.resumed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerSubscriptionResumed($handler)
    {
        $this->register('v1.customer.subscription.resumed', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.subscription.trial_end_changed" event.
     *
     * @param callable(Events\V1CustomerSubscriptionTrialEndChangedEventNotification, StripeClient): void $handler Handles v1.customer.subscription.trial_end_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerSubscriptionTrialEndChanged($handler)
    {
        $this->register('v1.customer.subscription.trial_end_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.subscription.trial_will_end" event.
     *
     * @param callable(Events\V1CustomerSubscriptionTrialWillEndEventNotification, StripeClient): void $handler Handles v1.customer.subscription.trial_will_end events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerSubscriptionTrialWillEnd($handler)
    {
        $this->register('v1.customer.subscription.trial_will_end', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.subscription.trialing" event.
     *
     * @param callable(Events\V1CustomerSubscriptionTrialingEventNotification, StripeClient): void $handler Handles v1.customer.subscription.trialing events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerSubscriptionTrialing($handler)
    {
        $this->register('v1.customer.subscription.trialing', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.subscription.unpaid" event.
     *
     * @param callable(Events\V1CustomerSubscriptionUnpaidEventNotification, StripeClient): void $handler Handles v1.customer.subscription.unpaid events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerSubscriptionUnpaid($handler)
    {
        $this->register('v1.customer.subscription.unpaid', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.subscription.updated" event.
     *
     * @param callable(Events\V1CustomerSubscriptionUpdatedEventNotification, StripeClient): void $handler Handles v1.customer.subscription.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerSubscriptionUpdated($handler)
    {
        $this->register('v1.customer.subscription.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.tax_exempt" event.
     *
     * @param callable(Events\V1CustomerTaxExemptEventNotification, StripeClient): void $handler Handles v1.customer.tax_exempt events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerTaxExempt($handler)
    {
        $this->register('v1.customer.tax_exempt', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.tax_exempt_reverse" event.
     *
     * @param callable(Events\V1CustomerTaxExemptReverseEventNotification, StripeClient): void $handler Handles v1.customer.tax_exempt_reverse events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerTaxExemptReverse($handler)
    {
        $this->register('v1.customer.tax_exempt_reverse', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.tax_id.created" event.
     *
     * @param callable(Events\V1CustomerTaxIdCreatedEventNotification, StripeClient): void $handler Handles v1.customer.tax_id.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerTaxIdCreated($handler)
    {
        $this->register('v1.customer.tax_id.created', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.tax_id.deleted" event.
     *
     * @param callable(Events\V1CustomerTaxIdDeletedEventNotification, StripeClient): void $handler Handles v1.customer.tax_id.deleted events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerTaxIdDeleted($handler)
    {
        $this->register('v1.customer.tax_id.deleted', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.tax_id.unavailable" event.
     *
     * @param callable(Events\V1CustomerTaxIdUnavailableEventNotification, StripeClient): void $handler Handles v1.customer.tax_id.unavailable events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerTaxIdUnavailable($handler)
    {
        $this->register('v1.customer.tax_id.unavailable', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.tax_id.unverified" event.
     *
     * @param callable(Events\V1CustomerTaxIdUnverifiedEventNotification, StripeClient): void $handler Handles v1.customer.tax_id.unverified events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerTaxIdUnverified($handler)
    {
        $this->register('v1.customer.tax_id.unverified', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.tax_id.updated" event.
     *
     * @param callable(Events\V1CustomerTaxIdUpdatedEventNotification, StripeClient): void $handler Handles v1.customer.tax_id.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerTaxIdUpdated($handler)
    {
        $this->register('v1.customer.tax_id.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.tax_id.verified" event.
     *
     * @param callable(Events\V1CustomerTaxIdVerifiedEventNotification, StripeClient): void $handler Handles v1.customer.tax_id.verified events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerTaxIdVerified($handler)
    {
        $this->register('v1.customer.tax_id.verified', $handler);
    }

    /**
     * Registers a handler for the "v1.customer.updated" event.
     *
     * @param callable(Events\V1CustomerUpdatedEventNotification, StripeClient): void $handler Handles v1.customer.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerUpdated($handler)
    {
        $this->register('v1.customer.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.customer_cash_balance_transaction.created" event.
     *
     * @param callable(Events\V1CustomerCashBalanceTransactionCreatedEventNotification, StripeClient): void $handler Handles v1.customer_cash_balance_transaction.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1CustomerCashBalanceTransactionCreated($handler)
    {
        $this->register('v1.customer_cash_balance_transaction.created', $handler);
    }

    /**
     * Registers a handler for the "v1.entitlements.active_entitlement_summary.entitlement_added" event.
     *
     * @param callable(Events\V1EntitlementsActiveEntitlementSummaryEntitlementAddedEventNotification, StripeClient): void $handler Handles v1.entitlements.active_entitlement_summary.entitlement_added events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1EntitlementsActiveEntitlementSummaryEntitlementAdded(
        $handler
    ) {
        $this->register(
            'v1.entitlements.active_entitlement_summary.entitlement_added',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.entitlements.active_entitlement_summary.entitlement_removed" event.
     *
     * @param callable(Events\V1EntitlementsActiveEntitlementSummaryEntitlementRemovedEventNotification, StripeClient): void $handler Handles v1.entitlements.active_entitlement_summary.entitlement_removed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1EntitlementsActiveEntitlementSummaryEntitlementRemoved(
        $handler
    ) {
        $this->register(
            'v1.entitlements.active_entitlement_summary.entitlement_removed',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.entitlements.active_entitlement_summary.updated" event.
     *
     * @param callable(Events\V1EntitlementsActiveEntitlementSummaryUpdatedEventNotification, StripeClient): void $handler Handles v1.entitlements.active_entitlement_summary.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1EntitlementsActiveEntitlementSummaryUpdated($handler)
    {
        $this->register(
            'v1.entitlements.active_entitlement_summary.updated',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.file.created" event.
     *
     * @param callable(Events\V1FileCreatedEventNotification, StripeClient): void $handler Handles v1.file.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1FileCreated($handler)
    {
        $this->register('v1.file.created', $handler);
    }

    /**
     * Registers a handler for the "v1.financial_connections.account.account_numbers_updated" event.
     *
     * @param callable(Events\V1FinancialConnectionsAccountAccountNumbersUpdatedEventNotification, StripeClient): void $handler Handles v1.financial_connections.account.account_numbers_updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1FinancialConnectionsAccountAccountNumbersUpdated(
        $handler
    ) {
        $this->register(
            'v1.financial_connections.account.account_numbers_updated',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.financial_connections.account.balance_refresh_failed" event.
     *
     * @param callable(Events\V1FinancialConnectionsAccountBalanceRefreshFailedEventNotification, StripeClient): void $handler Handles v1.financial_connections.account.balance_refresh_failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1FinancialConnectionsAccountBalanceRefreshFailed($handler)
    {
        $this->register(
            'v1.financial_connections.account.balance_refresh_failed',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.financial_connections.account.balance_refresh_succeeded" event.
     *
     * @param callable(Events\V1FinancialConnectionsAccountBalanceRefreshSucceededEventNotification, StripeClient): void $handler Handles v1.financial_connections.account.balance_refresh_succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1FinancialConnectionsAccountBalanceRefreshSucceeded(
        $handler
    ) {
        $this->register(
            'v1.financial_connections.account.balance_refresh_succeeded',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.financial_connections.account.created" event.
     *
     * @param callable(Events\V1FinancialConnectionsAccountCreatedEventNotification, StripeClient): void $handler Handles v1.financial_connections.account.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1FinancialConnectionsAccountCreated($handler)
    {
        $this->register('v1.financial_connections.account.created', $handler);
    }

    /**
     * Registers a handler for the "v1.financial_connections.account.deactivated" event.
     *
     * @param callable(Events\V1FinancialConnectionsAccountDeactivatedEventNotification, StripeClient): void $handler Handles v1.financial_connections.account.deactivated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1FinancialConnectionsAccountDeactivated($handler)
    {
        $this->register('v1.financial_connections.account.deactivated', $handler);
    }

    /**
     * Registers a handler for the "v1.financial_connections.account.disconnected" event.
     *
     * @param callable(Events\V1FinancialConnectionsAccountDisconnectedEventNotification, StripeClient): void $handler Handles v1.financial_connections.account.disconnected events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1FinancialConnectionsAccountDisconnected($handler)
    {
        $this->register('v1.financial_connections.account.disconnected', $handler);
    }

    /**
     * Registers a handler for the "v1.financial_connections.account.expected_deactivation_date_updated" event.
     *
     * @param callable(Events\V1FinancialConnectionsAccountExpectedDeactivationDateUpdatedEventNotification, StripeClient): void $handler Handles v1.financial_connections.account.expected_deactivation_date_updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1FinancialConnectionsAccountExpectedDeactivationDateUpdated(
        $handler
    ) {
        $this->register(
            'v1.financial_connections.account.expected_deactivation_date_updated',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.financial_connections.account.inferred_balances_refresh_failed" event.
     *
     * @param callable(Events\V1FinancialConnectionsAccountInferredBalancesRefreshFailedEventNotification, StripeClient): void $handler Handles v1.financial_connections.account.inferred_balances_refresh_failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1FinancialConnectionsAccountInferredBalancesRefreshFailed(
        $handler
    ) {
        $this->register(
            'v1.financial_connections.account.inferred_balances_refresh_failed',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.financial_connections.account.inferred_balances_refresh_succeeded" event.
     *
     * @param callable(Events\V1FinancialConnectionsAccountInferredBalancesRefreshSucceededEventNotification, StripeClient): void $handler Handles v1.financial_connections.account.inferred_balances_refresh_succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1FinancialConnectionsAccountInferredBalancesRefreshSucceeded(
        $handler
    ) {
        $this->register(
            'v1.financial_connections.account.inferred_balances_refresh_succeeded',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.financial_connections.account.ownership_refresh_failed" event.
     *
     * @param callable(Events\V1FinancialConnectionsAccountOwnershipRefreshFailedEventNotification, StripeClient): void $handler Handles v1.financial_connections.account.ownership_refresh_failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1FinancialConnectionsAccountOwnershipRefreshFailed(
        $handler
    ) {
        $this->register(
            'v1.financial_connections.account.ownership_refresh_failed',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.financial_connections.account.ownership_refresh_succeeded" event.
     *
     * @param callable(Events\V1FinancialConnectionsAccountOwnershipRefreshSucceededEventNotification, StripeClient): void $handler Handles v1.financial_connections.account.ownership_refresh_succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1FinancialConnectionsAccountOwnershipRefreshSucceeded(
        $handler
    ) {
        $this->register(
            'v1.financial_connections.account.ownership_refresh_succeeded',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.financial_connections.account.reactivated" event.
     *
     * @param callable(Events\V1FinancialConnectionsAccountReactivatedEventNotification, StripeClient): void $handler Handles v1.financial_connections.account.reactivated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1FinancialConnectionsAccountReactivated($handler)
    {
        $this->register('v1.financial_connections.account.reactivated', $handler);
    }

    /**
     * Registers a handler for the "v1.financial_connections.account.refreshed_balance" event.
     *
     * @param callable(Events\V1FinancialConnectionsAccountRefreshedBalanceEventNotification, StripeClient): void $handler Handles v1.financial_connections.account.refreshed_balance events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1FinancialConnectionsAccountRefreshedBalance($handler)
    {
        $this->register(
            'v1.financial_connections.account.refreshed_balance',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.financial_connections.account.refreshed_ownership" event.
     *
     * @param callable(Events\V1FinancialConnectionsAccountRefreshedOwnershipEventNotification, StripeClient): void $handler Handles v1.financial_connections.account.refreshed_ownership events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1FinancialConnectionsAccountRefreshedOwnership($handler)
    {
        $this->register(
            'v1.financial_connections.account.refreshed_ownership',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.financial_connections.account.refreshed_transactions" event.
     *
     * @param callable(Events\V1FinancialConnectionsAccountRefreshedTransactionsEventNotification, StripeClient): void $handler Handles v1.financial_connections.account.refreshed_transactions events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1FinancialConnectionsAccountRefreshedTransactions(
        $handler
    ) {
        $this->register(
            'v1.financial_connections.account.refreshed_transactions',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.financial_connections.account.risk_intelligence_refresh_failed" event.
     *
     * @param callable(Events\V1FinancialConnectionsAccountRiskIntelligenceRefreshFailedEventNotification, StripeClient): void $handler Handles v1.financial_connections.account.risk_intelligence_refresh_failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1FinancialConnectionsAccountRiskIntelligenceRefreshFailed(
        $handler
    ) {
        $this->register(
            'v1.financial_connections.account.risk_intelligence_refresh_failed',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.financial_connections.account.risk_intelligence_refresh_succeeded" event.
     *
     * @param callable(Events\V1FinancialConnectionsAccountRiskIntelligenceRefreshSucceededEventNotification, StripeClient): void $handler Handles v1.financial_connections.account.risk_intelligence_refresh_succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1FinancialConnectionsAccountRiskIntelligenceRefreshSucceeded(
        $handler
    ) {
        $this->register(
            'v1.financial_connections.account.risk_intelligence_refresh_succeeded',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.financial_connections.account.supported_payment_method_types_updated" event.
     *
     * @param callable(Events\V1FinancialConnectionsAccountSupportedPaymentMethodTypesUpdatedEventNotification, StripeClient): void $handler Handles v1.financial_connections.account.supported_payment_method_types_updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1FinancialConnectionsAccountSupportedPaymentMethodTypesUpdated(
        $handler
    ) {
        $this->register(
            'v1.financial_connections.account.supported_payment_method_types_updated',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.financial_connections.account.transactions_refresh_failed" event.
     *
     * @param callable(Events\V1FinancialConnectionsAccountTransactionsRefreshFailedEventNotification, StripeClient): void $handler Handles v1.financial_connections.account.transactions_refresh_failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1FinancialConnectionsAccountTransactionsRefreshFailed(
        $handler
    ) {
        $this->register(
            'v1.financial_connections.account.transactions_refresh_failed',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.financial_connections.account.transactions_refresh_succeeded" event.
     *
     * @param callable(Events\V1FinancialConnectionsAccountTransactionsRefreshSucceededEventNotification, StripeClient): void $handler Handles v1.financial_connections.account.transactions_refresh_succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1FinancialConnectionsAccountTransactionsRefreshSucceeded(
        $handler
    ) {
        $this->register(
            'v1.financial_connections.account.transactions_refresh_succeeded',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.financial_connections.account.upcoming_account_number_expiry" event.
     *
     * @param callable(Events\V1FinancialConnectionsAccountUpcomingAccountNumberExpiryEventNotification, StripeClient): void $handler Handles v1.financial_connections.account.upcoming_account_number_expiry events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1FinancialConnectionsAccountUpcomingAccountNumberExpiry(
        $handler
    ) {
        $this->register(
            'v1.financial_connections.account.upcoming_account_number_expiry',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.financial_connections.account.upcoming_deactivation" event.
     *
     * @param callable(Events\V1FinancialConnectionsAccountUpcomingDeactivationEventNotification, StripeClient): void $handler Handles v1.financial_connections.account.upcoming_deactivation events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1FinancialConnectionsAccountUpcomingDeactivation($handler)
    {
        $this->register(
            'v1.financial_connections.account.upcoming_deactivation',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.identity.verification_session.canceled" event.
     *
     * @param callable(Events\V1IdentityVerificationSessionCanceledEventNotification, StripeClient): void $handler Handles v1.identity.verification_session.canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IdentityVerificationSessionCanceled($handler)
    {
        $this->register('v1.identity.verification_session.canceled', $handler);
    }

    /**
     * Registers a handler for the "v1.identity.verification_session.created" event.
     *
     * @param callable(Events\V1IdentityVerificationSessionCreatedEventNotification, StripeClient): void $handler Handles v1.identity.verification_session.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IdentityVerificationSessionCreated($handler)
    {
        $this->register('v1.identity.verification_session.created', $handler);
    }

    /**
     * Registers a handler for the "v1.identity.verification_session.processing" event.
     *
     * @param callable(Events\V1IdentityVerificationSessionProcessingEventNotification, StripeClient): void $handler Handles v1.identity.verification_session.processing events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IdentityVerificationSessionProcessing($handler)
    {
        $this->register('v1.identity.verification_session.processing', $handler);
    }

    /**
     * Registers a handler for the "v1.identity.verification_session.redacted" event.
     *
     * @param callable(Events\V1IdentityVerificationSessionRedactedEventNotification, StripeClient): void $handler Handles v1.identity.verification_session.redacted events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IdentityVerificationSessionRedacted($handler)
    {
        $this->register('v1.identity.verification_session.redacted', $handler);
    }

    /**
     * Registers a handler for the "v1.identity.verification_session.requires_input" event.
     *
     * @param callable(Events\V1IdentityVerificationSessionRequiresInputEventNotification, StripeClient): void $handler Handles v1.identity.verification_session.requires_input events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IdentityVerificationSessionRequiresInput($handler)
    {
        $this->register(
            'v1.identity.verification_session.requires_input',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.identity.verification_session.verified" event.
     *
     * @param callable(Events\V1IdentityVerificationSessionVerifiedEventNotification, StripeClient): void $handler Handles v1.identity.verification_session.verified events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IdentityVerificationSessionVerified($handler)
    {
        $this->register('v1.identity.verification_session.verified', $handler);
    }

    /**
     * Registers a handler for the "v1.invoice.created" event.
     *
     * @param callable(Events\V1InvoiceCreatedEventNotification, StripeClient): void $handler Handles v1.invoice.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoiceCreated($handler)
    {
        $this->register('v1.invoice.created', $handler);
    }

    /**
     * Registers a handler for the "v1.invoice.deleted" event.
     *
     * @param callable(Events\V1InvoiceDeletedEventNotification, StripeClient): void $handler Handles v1.invoice.deleted events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoiceDeleted($handler)
    {
        $this->register('v1.invoice.deleted', $handler);
    }

    /**
     * Registers a handler for the "v1.invoice.discount_added" event.
     *
     * @param callable(Events\V1InvoiceDiscountAddedEventNotification, StripeClient): void $handler Handles v1.invoice.discount_added events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoiceDiscountAdded($handler)
    {
        $this->register('v1.invoice.discount_added', $handler);
    }

    /**
     * Registers a handler for the "v1.invoice.discount_removed" event.
     *
     * @param callable(Events\V1InvoiceDiscountRemovedEventNotification, StripeClient): void $handler Handles v1.invoice.discount_removed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoiceDiscountRemoved($handler)
    {
        $this->register('v1.invoice.discount_removed', $handler);
    }

    /**
     * Registers a handler for the "v1.invoice.finalization_failed" event.
     *
     * @param callable(Events\V1InvoiceFinalizationFailedEventNotification, StripeClient): void $handler Handles v1.invoice.finalization_failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoiceFinalizationFailed($handler)
    {
        $this->register('v1.invoice.finalization_failed', $handler);
    }

    /**
     * Registers a handler for the "v1.invoice.finalized" event.
     *
     * @param callable(Events\V1InvoiceFinalizedEventNotification, StripeClient): void $handler Handles v1.invoice.finalized events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoiceFinalized($handler)
    {
        $this->register('v1.invoice.finalized', $handler);
    }

    /**
     * Registers a handler for the "v1.invoice.line_item_added" event.
     *
     * @param callable(Events\V1InvoiceLineItemAddedEventNotification, StripeClient): void $handler Handles v1.invoice.line_item_added events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoiceLineItemAdded($handler)
    {
        $this->register('v1.invoice.line_item_added', $handler);
    }

    /**
     * Registers a handler for the "v1.invoice.line_item_pricing_changed" event.
     *
     * @param callable(Events\V1InvoiceLineItemPricingChangedEventNotification, StripeClient): void $handler Handles v1.invoice.line_item_pricing_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoiceLineItemPricingChanged($handler)
    {
        $this->register('v1.invoice.line_item_pricing_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.invoice.line_item_quantity_changed" event.
     *
     * @param callable(Events\V1InvoiceLineItemQuantityChangedEventNotification, StripeClient): void $handler Handles v1.invoice.line_item_quantity_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoiceLineItemQuantityChanged($handler)
    {
        $this->register('v1.invoice.line_item_quantity_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.invoice.line_item_removed" event.
     *
     * @param callable(Events\V1InvoiceLineItemRemovedEventNotification, StripeClient): void $handler Handles v1.invoice.line_item_removed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoiceLineItemRemoved($handler)
    {
        $this->register('v1.invoice.line_item_removed', $handler);
    }

    /**
     * Registers a handler for the "v1.invoice.marked_uncollectible" event.
     *
     * @param callable(Events\V1InvoiceMarkedUncollectibleEventNotification, StripeClient): void $handler Handles v1.invoice.marked_uncollectible events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoiceMarkedUncollectible($handler)
    {
        $this->register('v1.invoice.marked_uncollectible', $handler);
    }

    /**
     * Registers a handler for the "v1.invoice.overdue" event.
     *
     * @param callable(Events\V1InvoiceOverdueEventNotification, StripeClient): void $handler Handles v1.invoice.overdue events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoiceOverdue($handler)
    {
        $this->register('v1.invoice.overdue', $handler);
    }

    /**
     * Registers a handler for the "v1.invoice.overpaid" event.
     *
     * @param callable(Events\V1InvoiceOverpaidEventNotification, StripeClient): void $handler Handles v1.invoice.overpaid events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoiceOverpaid($handler)
    {
        $this->register('v1.invoice.overpaid', $handler);
    }

    /**
     * Registers a handler for the "v1.invoice.paid" event.
     *
     * @param callable(Events\V1InvoicePaidEventNotification, StripeClient): void $handler Handles v1.invoice.paid events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoicePaid($handler)
    {
        $this->register('v1.invoice.paid', $handler);
    }

    /**
     * Registers a handler for the "v1.invoice.payment_action_required" event.
     *
     * @param callable(Events\V1InvoicePaymentActionRequiredEventNotification, StripeClient): void $handler Handles v1.invoice.payment_action_required events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoicePaymentActionRequired($handler)
    {
        $this->register('v1.invoice.payment_action_required', $handler);
    }

    /**
     * Registers a handler for the "v1.invoice.payment_attempt_required" event.
     *
     * @param callable(Events\V1InvoicePaymentAttemptRequiredEventNotification, StripeClient): void $handler Handles v1.invoice.payment_attempt_required events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoicePaymentAttemptRequired($handler)
    {
        $this->register('v1.invoice.payment_attempt_required', $handler);
    }

    /**
     * Registers a handler for the "v1.invoice.payment_failed" event.
     *
     * @param callable(Events\V1InvoicePaymentFailedEventNotification, StripeClient): void $handler Handles v1.invoice.payment_failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoicePaymentFailed($handler)
    {
        $this->register('v1.invoice.payment_failed', $handler);
    }

    /**
     * Registers a handler for the "v1.invoice.payment_succeeded" event.
     *
     * @param callable(Events\V1InvoicePaymentSucceededEventNotification, StripeClient): void $handler Handles v1.invoice.payment_succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoicePaymentSucceeded($handler)
    {
        $this->register('v1.invoice.payment_succeeded', $handler);
    }

    /**
     * Registers a handler for the "v1.invoice.sent" event.
     *
     * @param callable(Events\V1InvoiceSentEventNotification, StripeClient): void $handler Handles v1.invoice.sent events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoiceSent($handler)
    {
        $this->register('v1.invoice.sent', $handler);
    }

    /**
     * Registers a handler for the "v1.invoice.upcoming" event.
     *
     * @param callable(Events\V1InvoiceUpcomingEventNotification, StripeClient): void $handler Handles v1.invoice.upcoming events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoiceUpcoming($handler)
    {
        $this->register('v1.invoice.upcoming', $handler);
    }

    /**
     * Registers a handler for the "v1.invoice.updated" event.
     *
     * @param callable(Events\V1InvoiceUpdatedEventNotification, StripeClient): void $handler Handles v1.invoice.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoiceUpdated($handler)
    {
        $this->register('v1.invoice.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.invoice.voided" event.
     *
     * @param callable(Events\V1InvoiceVoidedEventNotification, StripeClient): void $handler Handles v1.invoice.voided events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoiceVoided($handler)
    {
        $this->register('v1.invoice.voided', $handler);
    }

    /**
     * Registers a handler for the "v1.invoice.will_be_due" event.
     *
     * @param callable(Events\V1InvoiceWillBeDueEventNotification, StripeClient): void $handler Handles v1.invoice.will_be_due events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoiceWillBeDue($handler)
    {
        $this->register('v1.invoice.will_be_due', $handler);
    }

    /**
     * Registers a handler for the "v1.invoice_payment.canceled" event.
     *
     * @param callable(Events\V1InvoicePaymentCanceledEventNotification, StripeClient): void $handler Handles v1.invoice_payment.canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoicePaymentCanceled($handler)
    {
        $this->register('v1.invoice_payment.canceled', $handler);
    }

    /**
     * Registers a handler for the "v1.invoice_payment.open" event.
     *
     * @param callable(Events\V1InvoicePaymentOpenEventNotification, StripeClient): void $handler Handles v1.invoice_payment.open events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoicePaymentOpen($handler)
    {
        $this->register('v1.invoice_payment.open', $handler);
    }

    /**
     * Registers a handler for the "v1.invoice_payment.paid" event.
     *
     * @param callable(Events\V1InvoicePaymentPaidEventNotification, StripeClient): void $handler Handles v1.invoice_payment.paid events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoicePaymentPaid($handler)
    {
        $this->register('v1.invoice_payment.paid', $handler);
    }

    /**
     * Registers a handler for the "v1.invoiceitem.amount_changed" event.
     *
     * @param callable(Events\V1InvoiceitemAmountChangedEventNotification, StripeClient): void $handler Handles v1.invoiceitem.amount_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoiceitemAmountChanged($handler)
    {
        $this->register('v1.invoiceitem.amount_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.invoiceitem.created" event.
     *
     * @param callable(Events\V1InvoiceitemCreatedEventNotification, StripeClient): void $handler Handles v1.invoiceitem.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoiceitemCreated($handler)
    {
        $this->register('v1.invoiceitem.created', $handler);
    }

    /**
     * Registers a handler for the "v1.invoiceitem.deleted" event.
     *
     * @param callable(Events\V1InvoiceitemDeletedEventNotification, StripeClient): void $handler Handles v1.invoiceitem.deleted events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoiceitemDeleted($handler)
    {
        $this->register('v1.invoiceitem.deleted', $handler);
    }

    /**
     * Registers a handler for the "v1.invoiceitem.discount_added" event.
     *
     * @param callable(Events\V1InvoiceitemDiscountAddedEventNotification, StripeClient): void $handler Handles v1.invoiceitem.discount_added events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoiceitemDiscountAdded($handler)
    {
        $this->register('v1.invoiceitem.discount_added', $handler);
    }

    /**
     * Registers a handler for the "v1.invoiceitem.discount_removed" event.
     *
     * @param callable(Events\V1InvoiceitemDiscountRemovedEventNotification, StripeClient): void $handler Handles v1.invoiceitem.discount_removed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1InvoiceitemDiscountRemoved($handler)
    {
        $this->register('v1.invoiceitem.discount_removed', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_authorization.closed" event.
     *
     * @param callable(Events\V1IssuingAuthorizationClosedEventNotification, StripeClient): void $handler Handles v1.issuing_authorization.closed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingAuthorizationClosed($handler)
    {
        $this->register('v1.issuing_authorization.closed', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_authorization.created" event.
     *
     * @param callable(Events\V1IssuingAuthorizationCreatedEventNotification, StripeClient): void $handler Handles v1.issuing_authorization.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingAuthorizationCreated($handler)
    {
        $this->register('v1.issuing_authorization.created', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_authorization.expired" event.
     *
     * @param callable(Events\V1IssuingAuthorizationExpiredEventNotification, StripeClient): void $handler Handles v1.issuing_authorization.expired events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingAuthorizationExpired($handler)
    {
        $this->register('v1.issuing_authorization.expired', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_authorization.request" event.
     *
     * @param callable(Events\V1IssuingAuthorizationRequestEventNotification, StripeClient): void $handler Handles v1.issuing_authorization.request events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingAuthorizationRequest($handler)
    {
        $this->register('v1.issuing_authorization.request', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_authorization.reversed" event.
     *
     * @param callable(Events\V1IssuingAuthorizationReversedEventNotification, StripeClient): void $handler Handles v1.issuing_authorization.reversed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingAuthorizationReversed($handler)
    {
        $this->register('v1.issuing_authorization.reversed', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_authorization.updated" event.
     *
     * @param callable(Events\V1IssuingAuthorizationUpdatedEventNotification, StripeClient): void $handler Handles v1.issuing_authorization.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingAuthorizationUpdated($handler)
    {
        $this->register('v1.issuing_authorization.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_card.activated" event.
     *
     * @param callable(Events\V1IssuingCardActivatedEventNotification, StripeClient): void $handler Handles v1.issuing_card.activated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingCardActivated($handler)
    {
        $this->register('v1.issuing_card.activated', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_card.canceled" event.
     *
     * @param callable(Events\V1IssuingCardCanceledEventNotification, StripeClient): void $handler Handles v1.issuing_card.canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingCardCanceled($handler)
    {
        $this->register('v1.issuing_card.canceled', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_card.card_delivered" event.
     *
     * @param callable(Events\V1IssuingCardCardDeliveredEventNotification, StripeClient): void $handler Handles v1.issuing_card.card_delivered events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingCardCardDelivered($handler)
    {
        $this->register('v1.issuing_card.card_delivered', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_card.card_delivery_failed" event.
     *
     * @param callable(Events\V1IssuingCardCardDeliveryFailedEventNotification, StripeClient): void $handler Handles v1.issuing_card.card_delivery_failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingCardCardDeliveryFailed($handler)
    {
        $this->register('v1.issuing_card.card_delivery_failed', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_card.card_returned" event.
     *
     * @param callable(Events\V1IssuingCardCardReturnedEventNotification, StripeClient): void $handler Handles v1.issuing_card.card_returned events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingCardCardReturned($handler)
    {
        $this->register('v1.issuing_card.card_returned', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_card.card_shipped" event.
     *
     * @param callable(Events\V1IssuingCardCardShippedEventNotification, StripeClient): void $handler Handles v1.issuing_card.card_shipped events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingCardCardShipped($handler)
    {
        $this->register('v1.issuing_card.card_shipped', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_card.created" event.
     *
     * @param callable(Events\V1IssuingCardCreatedEventNotification, StripeClient): void $handler Handles v1.issuing_card.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingCardCreated($handler)
    {
        $this->register('v1.issuing_card.created', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_card.deactivated" event.
     *
     * @param callable(Events\V1IssuingCardDeactivatedEventNotification, StripeClient): void $handler Handles v1.issuing_card.deactivated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingCardDeactivated($handler)
    {
        $this->register('v1.issuing_card.deactivated', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_card.offline_pin_active" event.
     *
     * @param callable(Events\V1IssuingCardOfflinePinActiveEventNotification, StripeClient): void $handler Handles v1.issuing_card.offline_pin_active events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingCardOfflinePinActive($handler)
    {
        $this->register('v1.issuing_card.offline_pin_active', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_card.offline_pin_blocked" event.
     *
     * @param callable(Events\V1IssuingCardOfflinePinBlockedEventNotification, StripeClient): void $handler Handles v1.issuing_card.offline_pin_blocked events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingCardOfflinePinBlocked($handler)
    {
        $this->register('v1.issuing_card.offline_pin_blocked', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_card.offline_pin_updating" event.
     *
     * @param callable(Events\V1IssuingCardOfflinePinUpdatingEventNotification, StripeClient): void $handler Handles v1.issuing_card.offline_pin_updating events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingCardOfflinePinUpdating($handler)
    {
        $this->register('v1.issuing_card.offline_pin_updating', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_card.online_pin_active" event.
     *
     * @param callable(Events\V1IssuingCardOnlinePinActiveEventNotification, StripeClient): void $handler Handles v1.issuing_card.online_pin_active events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingCardOnlinePinActive($handler)
    {
        $this->register('v1.issuing_card.online_pin_active', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_card.online_pin_blocked" event.
     *
     * @param callable(Events\V1IssuingCardOnlinePinBlockedEventNotification, StripeClient): void $handler Handles v1.issuing_card.online_pin_blocked events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingCardOnlinePinBlocked($handler)
    {
        $this->register('v1.issuing_card.online_pin_blocked', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_card.replaced" event.
     *
     * @param callable(Events\V1IssuingCardReplacedEventNotification, StripeClient): void $handler Handles v1.issuing_card.replaced events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingCardReplaced($handler)
    {
        $this->register('v1.issuing_card.replaced', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_card.updated" event.
     *
     * @param callable(Events\V1IssuingCardUpdatedEventNotification, StripeClient): void $handler Handles v1.issuing_card.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingCardUpdated($handler)
    {
        $this->register('v1.issuing_card.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_cardholder.activated" event.
     *
     * @param callable(Events\V1IssuingCardholderActivatedEventNotification, StripeClient): void $handler Handles v1.issuing_cardholder.activated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingCardholderActivated($handler)
    {
        $this->register('v1.issuing_cardholder.activated', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_cardholder.billing_address_changed" event.
     *
     * @param callable(Events\V1IssuingCardholderBillingAddressChangedEventNotification, StripeClient): void $handler Handles v1.issuing_cardholder.billing_address_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingCardholderBillingAddressChanged($handler)
    {
        $this->register('v1.issuing_cardholder.billing_address_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_cardholder.blocked" event.
     *
     * @param callable(Events\V1IssuingCardholderBlockedEventNotification, StripeClient): void $handler Handles v1.issuing_cardholder.blocked events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingCardholderBlocked($handler)
    {
        $this->register('v1.issuing_cardholder.blocked', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_cardholder.created" event.
     *
     * @param callable(Events\V1IssuingCardholderCreatedEventNotification, StripeClient): void $handler Handles v1.issuing_cardholder.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingCardholderCreated($handler)
    {
        $this->register('v1.issuing_cardholder.created', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_cardholder.deactivated" event.
     *
     * @param callable(Events\V1IssuingCardholderDeactivatedEventNotification, StripeClient): void $handler Handles v1.issuing_cardholder.deactivated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingCardholderDeactivated($handler)
    {
        $this->register('v1.issuing_cardholder.deactivated', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_cardholder.requirements_changed" event.
     *
     * @param callable(Events\V1IssuingCardholderRequirementsChangedEventNotification, StripeClient): void $handler Handles v1.issuing_cardholder.requirements_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingCardholderRequirementsChanged($handler)
    {
        $this->register('v1.issuing_cardholder.requirements_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_cardholder.spending_controls_changed" event.
     *
     * @param callable(Events\V1IssuingCardholderSpendingControlsChangedEventNotification, StripeClient): void $handler Handles v1.issuing_cardholder.spending_controls_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingCardholderSpendingControlsChanged($handler)
    {
        $this->register(
            'v1.issuing_cardholder.spending_controls_changed',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.issuing_cardholder.updated" event.
     *
     * @param callable(Events\V1IssuingCardholderUpdatedEventNotification, StripeClient): void $handler Handles v1.issuing_cardholder.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingCardholderUpdated($handler)
    {
        $this->register('v1.issuing_cardholder.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_dispute.closed" event.
     *
     * @param callable(Events\V1IssuingDisputeClosedEventNotification, StripeClient): void $handler Handles v1.issuing_dispute.closed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingDisputeClosed($handler)
    {
        $this->register('v1.issuing_dispute.closed', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_dispute.created" event.
     *
     * @param callable(Events\V1IssuingDisputeCreatedEventNotification, StripeClient): void $handler Handles v1.issuing_dispute.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingDisputeCreated($handler)
    {
        $this->register('v1.issuing_dispute.created', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_dispute.expired" event.
     *
     * @param callable(Events\V1IssuingDisputeExpiredEventNotification, StripeClient): void $handler Handles v1.issuing_dispute.expired events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingDisputeExpired($handler)
    {
        $this->register('v1.issuing_dispute.expired', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_dispute.funds_reinstated" event.
     *
     * @param callable(Events\V1IssuingDisputeFundsReinstatedEventNotification, StripeClient): void $handler Handles v1.issuing_dispute.funds_reinstated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingDisputeFundsReinstated($handler)
    {
        $this->register('v1.issuing_dispute.funds_reinstated', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_dispute.funds_rescinded" event.
     *
     * @param callable(Events\V1IssuingDisputeFundsRescindedEventNotification, StripeClient): void $handler Handles v1.issuing_dispute.funds_rescinded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingDisputeFundsRescinded($handler)
    {
        $this->register('v1.issuing_dispute.funds_rescinded', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_dispute.lost" event.
     *
     * @param callable(Events\V1IssuingDisputeLostEventNotification, StripeClient): void $handler Handles v1.issuing_dispute.lost events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingDisputeLost($handler)
    {
        $this->register('v1.issuing_dispute.lost', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_dispute.submitted" event.
     *
     * @param callable(Events\V1IssuingDisputeSubmittedEventNotification, StripeClient): void $handler Handles v1.issuing_dispute.submitted events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingDisputeSubmitted($handler)
    {
        $this->register('v1.issuing_dispute.submitted', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_dispute.updated" event.
     *
     * @param callable(Events\V1IssuingDisputeUpdatedEventNotification, StripeClient): void $handler Handles v1.issuing_dispute.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingDisputeUpdated($handler)
    {
        $this->register('v1.issuing_dispute.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_dispute.won" event.
     *
     * @param callable(Events\V1IssuingDisputeWonEventNotification, StripeClient): void $handler Handles v1.issuing_dispute.won events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingDisputeWon($handler)
    {
        $this->register('v1.issuing_dispute.won', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_personalization_design.activated" event.
     *
     * @param callable(Events\V1IssuingPersonalizationDesignActivatedEventNotification, StripeClient): void $handler Handles v1.issuing_personalization_design.activated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingPersonalizationDesignActivated($handler)
    {
        $this->register('v1.issuing_personalization_design.activated', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_personalization_design.created" event.
     *
     * @param callable(Events\V1IssuingPersonalizationDesignCreatedEventNotification, StripeClient): void $handler Handles v1.issuing_personalization_design.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingPersonalizationDesignCreated($handler)
    {
        $this->register('v1.issuing_personalization_design.created', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_personalization_design.deactivated" event.
     *
     * @param callable(Events\V1IssuingPersonalizationDesignDeactivatedEventNotification, StripeClient): void $handler Handles v1.issuing_personalization_design.deactivated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingPersonalizationDesignDeactivated($handler)
    {
        $this->register('v1.issuing_personalization_design.deactivated', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_personalization_design.rejected" event.
     *
     * @param callable(Events\V1IssuingPersonalizationDesignRejectedEventNotification, StripeClient): void $handler Handles v1.issuing_personalization_design.rejected events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingPersonalizationDesignRejected($handler)
    {
        $this->register('v1.issuing_personalization_design.rejected', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_personalization_design.updated" event.
     *
     * @param callable(Events\V1IssuingPersonalizationDesignUpdatedEventNotification, StripeClient): void $handler Handles v1.issuing_personalization_design.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingPersonalizationDesignUpdated($handler)
    {
        $this->register('v1.issuing_personalization_design.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_token.activated" event.
     *
     * @param callable(Events\V1IssuingTokenActivatedEventNotification, StripeClient): void $handler Handles v1.issuing_token.activated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingTokenActivated($handler)
    {
        $this->register('v1.issuing_token.activated', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_token.created" event.
     *
     * @param callable(Events\V1IssuingTokenCreatedEventNotification, StripeClient): void $handler Handles v1.issuing_token.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingTokenCreated($handler)
    {
        $this->register('v1.issuing_token.created', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_token.deleted" event.
     *
     * @param callable(Events\V1IssuingTokenDeletedEventNotification, StripeClient): void $handler Handles v1.issuing_token.deleted events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingTokenDeleted($handler)
    {
        $this->register('v1.issuing_token.deleted', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_token.migrated" event.
     *
     * @param callable(Events\V1IssuingTokenMigratedEventNotification, StripeClient): void $handler Handles v1.issuing_token.migrated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingTokenMigrated($handler)
    {
        $this->register('v1.issuing_token.migrated', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_token.suspended" event.
     *
     * @param callable(Events\V1IssuingTokenSuspendedEventNotification, StripeClient): void $handler Handles v1.issuing_token.suspended events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingTokenSuspended($handler)
    {
        $this->register('v1.issuing_token.suspended', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_token.updated" event.
     *
     * @param callable(Events\V1IssuingTokenUpdatedEventNotification, StripeClient): void $handler Handles v1.issuing_token.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingTokenUpdated($handler)
    {
        $this->register('v1.issuing_token.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_transaction.created" event.
     *
     * @param callable(Events\V1IssuingTransactionCreatedEventNotification, StripeClient): void $handler Handles v1.issuing_transaction.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingTransactionCreated($handler)
    {
        $this->register('v1.issuing_transaction.created', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_transaction.dispute_linked" event.
     *
     * @param callable(Events\V1IssuingTransactionDisputeLinkedEventNotification, StripeClient): void $handler Handles v1.issuing_transaction.dispute_linked events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingTransactionDisputeLinked($handler)
    {
        $this->register('v1.issuing_transaction.dispute_linked', $handler);
    }

    /**
     * Registers a handler for the "v1.issuing_transaction.purchase_details_receipt_updated" event.
     *
     * @param callable(Events\V1IssuingTransactionPurchaseDetailsReceiptUpdatedEventNotification, StripeClient): void $handler Handles v1.issuing_transaction.purchase_details_receipt_updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingTransactionPurchaseDetailsReceiptUpdated($handler)
    {
        $this->register(
            'v1.issuing_transaction.purchase_details_receipt_updated',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.issuing_transaction.updated" event.
     *
     * @param callable(Events\V1IssuingTransactionUpdatedEventNotification, StripeClient): void $handler Handles v1.issuing_transaction.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1IssuingTransactionUpdated($handler)
    {
        $this->register('v1.issuing_transaction.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.mandate.active" event.
     *
     * @param callable(Events\V1MandateActiveEventNotification, StripeClient): void $handler Handles v1.mandate.active events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1MandateActive($handler)
    {
        $this->register('v1.mandate.active', $handler);
    }

    /**
     * Registers a handler for the "v1.mandate.inactive" event.
     *
     * @param callable(Events\V1MandateInactiveEventNotification, StripeClient): void $handler Handles v1.mandate.inactive events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1MandateInactive($handler)
    {
        $this->register('v1.mandate.inactive', $handler);
    }

    /**
     * Registers a handler for the "v1.mandate.pending" event.
     *
     * @param callable(Events\V1MandatePendingEventNotification, StripeClient): void $handler Handles v1.mandate.pending events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1MandatePending($handler)
    {
        $this->register('v1.mandate.pending', $handler);
    }

    /**
     * Registers a handler for the "v1.mandate.updated" event.
     *
     * @param callable(Events\V1MandateUpdatedEventNotification, StripeClient): void $handler Handles v1.mandate.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1MandateUpdated($handler)
    {
        $this->register('v1.mandate.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.payment_attempt_record_entry.anomalous_guaranteed" event.
     *
     * @param callable(Events\V1PaymentAttemptRecordEntryAnomalousGuaranteedEventNotification, StripeClient): void $handler Handles v1.payment_attempt_record_entry.anomalous_guaranteed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentAttemptRecordEntryAnomalousGuaranteed($handler)
    {
        $this->register(
            'v1.payment_attempt_record_entry.anomalous_guaranteed',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.payment_attempt_record_entry.authenticated" event.
     *
     * @param callable(Events\V1PaymentAttemptRecordEntryAuthenticatedEventNotification, StripeClient): void $handler Handles v1.payment_attempt_record_entry.authenticated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentAttemptRecordEntryAuthenticated($handler)
    {
        $this->register('v1.payment_attempt_record_entry.authenticated', $handler);
    }

    /**
     * Registers a handler for the "v1.payment_attempt_record_entry.authorized" event.
     *
     * @param callable(Events\V1PaymentAttemptRecordEntryAuthorizedEventNotification, StripeClient): void $handler Handles v1.payment_attempt_record_entry.authorized events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentAttemptRecordEntryAuthorized($handler)
    {
        $this->register('v1.payment_attempt_record_entry.authorized', $handler);
    }

    /**
     * Registers a handler for the "v1.payment_attempt_record_entry.canceled" event.
     *
     * @param callable(Events\V1PaymentAttemptRecordEntryCanceledEventNotification, StripeClient): void $handler Handles v1.payment_attempt_record_entry.canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentAttemptRecordEntryCanceled($handler)
    {
        $this->register('v1.payment_attempt_record_entry.canceled', $handler);
    }

    /**
     * Registers a handler for the "v1.payment_attempt_record_entry.capture_initiated" event.
     *
     * @param callable(Events\V1PaymentAttemptRecordEntryCaptureInitiatedEventNotification, StripeClient): void $handler Handles v1.payment_attempt_record_entry.capture_initiated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentAttemptRecordEntryCaptureInitiated($handler)
    {
        $this->register(
            'v1.payment_attempt_record_entry.capture_initiated',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.payment_attempt_record_entry.capture_settled" event.
     *
     * @param callable(Events\V1PaymentAttemptRecordEntryCaptureSettledEventNotification, StripeClient): void $handler Handles v1.payment_attempt_record_entry.capture_settled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentAttemptRecordEntryCaptureSettled($handler)
    {
        $this->register(
            'v1.payment_attempt_record_entry.capture_settled',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.payment_attempt_record_entry.failed" event.
     *
     * @param callable(Events\V1PaymentAttemptRecordEntryFailedEventNotification, StripeClient): void $handler Handles v1.payment_attempt_record_entry.failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentAttemptRecordEntryFailed($handler)
    {
        $this->register('v1.payment_attempt_record_entry.failed', $handler);
    }

    /**
     * Registers a handler for the "v1.payment_attempt_record_entry.guaranteed" event.
     *
     * @param callable(Events\V1PaymentAttemptRecordEntryGuaranteedEventNotification, StripeClient): void $handler Handles v1.payment_attempt_record_entry.guaranteed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentAttemptRecordEntryGuaranteed($handler)
    {
        $this->register('v1.payment_attempt_record_entry.guaranteed', $handler);
    }

    /**
     * Registers a handler for the "v1.payment_attempt_record_entry.initiated" event.
     *
     * @param callable(Events\V1PaymentAttemptRecordEntryInitiatedEventNotification, StripeClient): void $handler Handles v1.payment_attempt_record_entry.initiated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentAttemptRecordEntryInitiated($handler)
    {
        $this->register('v1.payment_attempt_record_entry.initiated', $handler);
    }

    /**
     * Registers a handler for the "v1.payment_attempt_record_entry.refund_failed" event.
     *
     * @param callable(Events\V1PaymentAttemptRecordEntryRefundFailedEventNotification, StripeClient): void $handler Handles v1.payment_attempt_record_entry.refund_failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentAttemptRecordEntryRefundFailed($handler)
    {
        $this->register('v1.payment_attempt_record_entry.refund_failed', $handler);
    }

    /**
     * Registers a handler for the "v1.payment_attempt_record_entry.refund_initiated" event.
     *
     * @param callable(Events\V1PaymentAttemptRecordEntryRefundInitiatedEventNotification, StripeClient): void $handler Handles v1.payment_attempt_record_entry.refund_initiated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentAttemptRecordEntryRefundInitiated($handler)
    {
        $this->register(
            'v1.payment_attempt_record_entry.refund_initiated',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.payment_attempt_record_entry.refunded" event.
     *
     * @param callable(Events\V1PaymentAttemptRecordEntryRefundedEventNotification, StripeClient): void $handler Handles v1.payment_attempt_record_entry.refunded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentAttemptRecordEntryRefunded($handler)
    {
        $this->register('v1.payment_attempt_record_entry.refunded', $handler);
    }

    /**
     * Registers a handler for the "v1.payment_intent.amount_capturable_updated" event.
     *
     * @param callable(Events\V1PaymentIntentAmountCapturableUpdatedEventNotification, StripeClient): void $handler Handles v1.payment_intent.amount_capturable_updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentIntentAmountCapturableUpdated($handler)
    {
        $this->register('v1.payment_intent.amount_capturable_updated', $handler);
    }

    /**
     * Registers a handler for the "v1.payment_intent.canceled" event.
     *
     * @param callable(Events\V1PaymentIntentCanceledEventNotification, StripeClient): void $handler Handles v1.payment_intent.canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentIntentCanceled($handler)
    {
        $this->register('v1.payment_intent.canceled', $handler);
    }

    /**
     * Registers a handler for the "v1.payment_intent.created" event.
     *
     * @param callable(Events\V1PaymentIntentCreatedEventNotification, StripeClient): void $handler Handles v1.payment_intent.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentIntentCreated($handler)
    {
        $this->register('v1.payment_intent.created', $handler);
    }

    /**
     * Registers a handler for the "v1.payment_intent.partially_funded" event.
     *
     * @param callable(Events\V1PaymentIntentPartiallyFundedEventNotification, StripeClient): void $handler Handles v1.payment_intent.partially_funded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentIntentPartiallyFunded($handler)
    {
        $this->register('v1.payment_intent.partially_funded', $handler);
    }

    /**
     * Registers a handler for the "v1.payment_intent.payment_failed" event.
     *
     * @param callable(Events\V1PaymentIntentPaymentFailedEventNotification, StripeClient): void $handler Handles v1.payment_intent.payment_failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentIntentPaymentFailed($handler)
    {
        $this->register('v1.payment_intent.payment_failed', $handler);
    }

    /**
     * Registers a handler for the "v1.payment_intent.processing" event.
     *
     * @param callable(Events\V1PaymentIntentProcessingEventNotification, StripeClient): void $handler Handles v1.payment_intent.processing events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentIntentProcessing($handler)
    {
        $this->register('v1.payment_intent.processing', $handler);
    }

    /**
     * Registers a handler for the "v1.payment_intent.requires_action" event.
     *
     * @param callable(Events\V1PaymentIntentRequiresActionEventNotification, StripeClient): void $handler Handles v1.payment_intent.requires_action events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentIntentRequiresAction($handler)
    {
        $this->register('v1.payment_intent.requires_action', $handler);
    }

    /**
     * Registers a handler for the "v1.payment_intent.requires_capture" event.
     *
     * @param callable(Events\V1PaymentIntentRequiresCaptureEventNotification, StripeClient): void $handler Handles v1.payment_intent.requires_capture events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentIntentRequiresCapture($handler)
    {
        $this->register('v1.payment_intent.requires_capture', $handler);
    }

    /**
     * Registers a handler for the "v1.payment_intent.requires_reauthorization" event.
     *
     * @param callable(Events\V1PaymentIntentRequiresReauthorizationEventNotification, StripeClient): void $handler Handles v1.payment_intent.requires_reauthorization events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentIntentRequiresReauthorization($handler)
    {
        $this->register('v1.payment_intent.requires_reauthorization', $handler);
    }

    /**
     * Registers a handler for the "v1.payment_intent.succeeded" event.
     *
     * @param callable(Events\V1PaymentIntentSucceededEventNotification, StripeClient): void $handler Handles v1.payment_intent.succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentIntentSucceeded($handler)
    {
        $this->register('v1.payment_intent.succeeded', $handler);
    }

    /**
     * Registers a handler for the "v1.payment_link.activated" event.
     *
     * @param callable(Events\V1PaymentLinkActivatedEventNotification, StripeClient): void $handler Handles v1.payment_link.activated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentLinkActivated($handler)
    {
        $this->register('v1.payment_link.activated', $handler);
    }

    /**
     * Registers a handler for the "v1.payment_link.created" event.
     *
     * @param callable(Events\V1PaymentLinkCreatedEventNotification, StripeClient): void $handler Handles v1.payment_link.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentLinkCreated($handler)
    {
        $this->register('v1.payment_link.created', $handler);
    }

    /**
     * Registers a handler for the "v1.payment_link.deactivated" event.
     *
     * @param callable(Events\V1PaymentLinkDeactivatedEventNotification, StripeClient): void $handler Handles v1.payment_link.deactivated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentLinkDeactivated($handler)
    {
        $this->register('v1.payment_link.deactivated', $handler);
    }

    /**
     * Registers a handler for the "v1.payment_link.updated" event.
     *
     * @param callable(Events\V1PaymentLinkUpdatedEventNotification, StripeClient): void $handler Handles v1.payment_link.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentLinkUpdated($handler)
    {
        $this->register('v1.payment_link.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.payment_method.allow_redisplay_changed" event.
     *
     * @param callable(Events\V1PaymentMethodAllowRedisplayChangedEventNotification, StripeClient): void $handler Handles v1.payment_method.allow_redisplay_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentMethodAllowRedisplayChanged($handler)
    {
        $this->register('v1.payment_method.allow_redisplay_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.payment_method.attached" event.
     *
     * @param callable(Events\V1PaymentMethodAttachedEventNotification, StripeClient): void $handler Handles v1.payment_method.attached events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentMethodAttached($handler)
    {
        $this->register('v1.payment_method.attached', $handler);
    }

    /**
     * Registers a handler for the "v1.payment_method.automatically_updated" event.
     *
     * @param callable(Events\V1PaymentMethodAutomaticallyUpdatedEventNotification, StripeClient): void $handler Handles v1.payment_method.automatically_updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentMethodAutomaticallyUpdated($handler)
    {
        $this->register('v1.payment_method.automatically_updated', $handler);
    }

    /**
     * Registers a handler for the "v1.payment_method.created" event.
     *
     * @param callable(Events\V1PaymentMethodCreatedEventNotification, StripeClient): void $handler Handles v1.payment_method.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentMethodCreated($handler)
    {
        $this->register('v1.payment_method.created', $handler);
    }

    /**
     * Registers a handler for the "v1.payment_method.detached" event.
     *
     * @param callable(Events\V1PaymentMethodDetachedEventNotification, StripeClient): void $handler Handles v1.payment_method.detached events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentMethodDetached($handler)
    {
        $this->register('v1.payment_method.detached', $handler);
    }

    /**
     * Registers a handler for the "v1.payment_method.updated" event.
     *
     * @param callable(Events\V1PaymentMethodUpdatedEventNotification, StripeClient): void $handler Handles v1.payment_method.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PaymentMethodUpdated($handler)
    {
        $this->register('v1.payment_method.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.payout.canceled" event.
     *
     * @param callable(Events\V1PayoutCanceledEventNotification, StripeClient): void $handler Handles v1.payout.canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PayoutCanceled($handler)
    {
        $this->register('v1.payout.canceled', $handler);
    }

    /**
     * Registers a handler for the "v1.payout.created" event.
     *
     * @param callable(Events\V1PayoutCreatedEventNotification, StripeClient): void $handler Handles v1.payout.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PayoutCreated($handler)
    {
        $this->register('v1.payout.created', $handler);
    }

    /**
     * Registers a handler for the "v1.payout.failed" event.
     *
     * @param callable(Events\V1PayoutFailedEventNotification, StripeClient): void $handler Handles v1.payout.failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PayoutFailed($handler)
    {
        $this->register('v1.payout.failed', $handler);
    }

    /**
     * Registers a handler for the "v1.payout.in_transit" event.
     *
     * @param callable(Events\V1PayoutInTransitEventNotification, StripeClient): void $handler Handles v1.payout.in_transit events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PayoutInTransit($handler)
    {
        $this->register('v1.payout.in_transit', $handler);
    }

    /**
     * Registers a handler for the "v1.payout.paid" event.
     *
     * @param callable(Events\V1PayoutPaidEventNotification, StripeClient): void $handler Handles v1.payout.paid events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PayoutPaid($handler)
    {
        $this->register('v1.payout.paid', $handler);
    }

    /**
     * Registers a handler for the "v1.payout.reconciliation_completed" event.
     *
     * @param callable(Events\V1PayoutReconciliationCompletedEventNotification, StripeClient): void $handler Handles v1.payout.reconciliation_completed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PayoutReconciliationCompleted($handler)
    {
        $this->register('v1.payout.reconciliation_completed', $handler);
    }

    /**
     * Registers a handler for the "v1.payout.updated" event.
     *
     * @param callable(Events\V1PayoutUpdatedEventNotification, StripeClient): void $handler Handles v1.payout.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PayoutUpdated($handler)
    {
        $this->register('v1.payout.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.person.address_changed" event.
     *
     * @param callable(Events\V1PersonAddressChangedEventNotification, StripeClient): void $handler Handles v1.person.address_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PersonAddressChanged($handler)
    {
        $this->register('v1.person.address_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.person.created" event.
     *
     * @param callable(Events\V1PersonCreatedEventNotification, StripeClient): void $handler Handles v1.person.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PersonCreated($handler)
    {
        $this->register('v1.person.created', $handler);
    }

    /**
     * Registers a handler for the "v1.person.deleted" event.
     *
     * @param callable(Events\V1PersonDeletedEventNotification, StripeClient): void $handler Handles v1.person.deleted events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PersonDeleted($handler)
    {
        $this->register('v1.person.deleted', $handler);
    }

    /**
     * Registers a handler for the "v1.person.id_number_changed" event.
     *
     * @param callable(Events\V1PersonIdNumberChangedEventNotification, StripeClient): void $handler Handles v1.person.id_number_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PersonIdNumberChanged($handler)
    {
        $this->register('v1.person.id_number_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.person.relationship_changed" event.
     *
     * @param callable(Events\V1PersonRelationshipChangedEventNotification, StripeClient): void $handler Handles v1.person.relationship_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PersonRelationshipChanged($handler)
    {
        $this->register('v1.person.relationship_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.person.requirements_changed" event.
     *
     * @param callable(Events\V1PersonRequirementsChangedEventNotification, StripeClient): void $handler Handles v1.person.requirements_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PersonRequirementsChanged($handler)
    {
        $this->register('v1.person.requirements_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.person.updated" event.
     *
     * @param callable(Events\V1PersonUpdatedEventNotification, StripeClient): void $handler Handles v1.person.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PersonUpdated($handler)
    {
        $this->register('v1.person.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.plan.created" event.
     *
     * @param callable(Events\V1PlanCreatedEventNotification, StripeClient): void $handler Handles v1.plan.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PlanCreated($handler)
    {
        $this->register('v1.plan.created', $handler);
    }

    /**
     * Registers a handler for the "v1.plan.deleted" event.
     *
     * @param callable(Events\V1PlanDeletedEventNotification, StripeClient): void $handler Handles v1.plan.deleted events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PlanDeleted($handler)
    {
        $this->register('v1.plan.deleted', $handler);
    }

    /**
     * Registers a handler for the "v1.plan.updated" event.
     *
     * @param callable(Events\V1PlanUpdatedEventNotification, StripeClient): void $handler Handles v1.plan.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PlanUpdated($handler)
    {
        $this->register('v1.plan.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.price.activated" event.
     *
     * @param callable(Events\V1PriceActivatedEventNotification, StripeClient): void $handler Handles v1.price.activated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PriceActivated($handler)
    {
        $this->register('v1.price.activated', $handler);
    }

    /**
     * Registers a handler for the "v1.price.created" event.
     *
     * @param callable(Events\V1PriceCreatedEventNotification, StripeClient): void $handler Handles v1.price.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PriceCreated($handler)
    {
        $this->register('v1.price.created', $handler);
    }

    /**
     * Registers a handler for the "v1.price.deactivated" event.
     *
     * @param callable(Events\V1PriceDeactivatedEventNotification, StripeClient): void $handler Handles v1.price.deactivated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PriceDeactivated($handler)
    {
        $this->register('v1.price.deactivated', $handler);
    }

    /**
     * Registers a handler for the "v1.price.deleted" event.
     *
     * @param callable(Events\V1PriceDeletedEventNotification, StripeClient): void $handler Handles v1.price.deleted events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PriceDeleted($handler)
    {
        $this->register('v1.price.deleted', $handler);
    }

    /**
     * Registers a handler for the "v1.price.lookup_key_changed" event.
     *
     * @param callable(Events\V1PriceLookupKeyChangedEventNotification, StripeClient): void $handler Handles v1.price.lookup_key_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PriceLookupKeyChanged($handler)
    {
        $this->register('v1.price.lookup_key_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.price.tax_behavior_changed" event.
     *
     * @param callable(Events\V1PriceTaxBehaviorChangedEventNotification, StripeClient): void $handler Handles v1.price.tax_behavior_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PriceTaxBehaviorChanged($handler)
    {
        $this->register('v1.price.tax_behavior_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.price.updated" event.
     *
     * @param callable(Events\V1PriceUpdatedEventNotification, StripeClient): void $handler Handles v1.price.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PriceUpdated($handler)
    {
        $this->register('v1.price.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.product.activated" event.
     *
     * @param callable(Events\V1ProductActivatedEventNotification, StripeClient): void $handler Handles v1.product.activated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ProductActivated($handler)
    {
        $this->register('v1.product.activated', $handler);
    }

    /**
     * Registers a handler for the "v1.product.created" event.
     *
     * @param callable(Events\V1ProductCreatedEventNotification, StripeClient): void $handler Handles v1.product.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ProductCreated($handler)
    {
        $this->register('v1.product.created', $handler);
    }

    /**
     * Registers a handler for the "v1.product.deactivated" event.
     *
     * @param callable(Events\V1ProductDeactivatedEventNotification, StripeClient): void $handler Handles v1.product.deactivated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ProductDeactivated($handler)
    {
        $this->register('v1.product.deactivated', $handler);
    }

    /**
     * Registers a handler for the "v1.product.default_price_changed" event.
     *
     * @param callable(Events\V1ProductDefaultPriceChangedEventNotification, StripeClient): void $handler Handles v1.product.default_price_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ProductDefaultPriceChanged($handler)
    {
        $this->register('v1.product.default_price_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.product.deleted" event.
     *
     * @param callable(Events\V1ProductDeletedEventNotification, StripeClient): void $handler Handles v1.product.deleted events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ProductDeleted($handler)
    {
        $this->register('v1.product.deleted', $handler);
    }

    /**
     * Registers a handler for the "v1.product.tax_code_changed" event.
     *
     * @param callable(Events\V1ProductTaxCodeChangedEventNotification, StripeClient): void $handler Handles v1.product.tax_code_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ProductTaxCodeChanged($handler)
    {
        $this->register('v1.product.tax_code_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.product.updated" event.
     *
     * @param callable(Events\V1ProductUpdatedEventNotification, StripeClient): void $handler Handles v1.product.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ProductUpdated($handler)
    {
        $this->register('v1.product.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.promotion_code.created" event.
     *
     * @param callable(Events\V1PromotionCodeCreatedEventNotification, StripeClient): void $handler Handles v1.promotion_code.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PromotionCodeCreated($handler)
    {
        $this->register('v1.promotion_code.created', $handler);
    }

    /**
     * Registers a handler for the "v1.promotion_code.fully_redeemed" event.
     *
     * @param callable(Events\V1PromotionCodeFullyRedeemedEventNotification, StripeClient): void $handler Handles v1.promotion_code.fully_redeemed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PromotionCodeFullyRedeemed($handler)
    {
        $this->register('v1.promotion_code.fully_redeemed', $handler);
    }

    /**
     * Registers a handler for the "v1.promotion_code.updated" event.
     *
     * @param callable(Events\V1PromotionCodeUpdatedEventNotification, StripeClient): void $handler Handles v1.promotion_code.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1PromotionCodeUpdated($handler)
    {
        $this->register('v1.promotion_code.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.quote.accepted" event.
     *
     * @param callable(Events\V1QuoteAcceptedEventNotification, StripeClient): void $handler Handles v1.quote.accepted events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1QuoteAccepted($handler)
    {
        $this->register('v1.quote.accepted', $handler);
    }

    /**
     * Registers a handler for the "v1.quote.canceled" event.
     *
     * @param callable(Events\V1QuoteCanceledEventNotification, StripeClient): void $handler Handles v1.quote.canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1QuoteCanceled($handler)
    {
        $this->register('v1.quote.canceled', $handler);
    }

    /**
     * Registers a handler for the "v1.quote.created" event.
     *
     * @param callable(Events\V1QuoteCreatedEventNotification, StripeClient): void $handler Handles v1.quote.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1QuoteCreated($handler)
    {
        $this->register('v1.quote.created', $handler);
    }

    /**
     * Registers a handler for the "v1.quote.finalized" event.
     *
     * @param callable(Events\V1QuoteFinalizedEventNotification, StripeClient): void $handler Handles v1.quote.finalized events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1QuoteFinalized($handler)
    {
        $this->register('v1.quote.finalized', $handler);
    }

    /**
     * Registers a handler for the "v1.radar.early_fraud_warning.actionable_changed" event.
     *
     * @param callable(Events\V1RadarEarlyFraudWarningActionableChangedEventNotification, StripeClient): void $handler Handles v1.radar.early_fraud_warning.actionable_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1RadarEarlyFraudWarningActionableChanged($handler)
    {
        $this->register(
            'v1.radar.early_fraud_warning.actionable_changed',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.radar.early_fraud_warning.created" event.
     *
     * @param callable(Events\V1RadarEarlyFraudWarningCreatedEventNotification, StripeClient): void $handler Handles v1.radar.early_fraud_warning.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1RadarEarlyFraudWarningCreated($handler)
    {
        $this->register('v1.radar.early_fraud_warning.created', $handler);
    }

    /**
     * Registers a handler for the "v1.radar.early_fraud_warning.updated" event.
     *
     * @param callable(Events\V1RadarEarlyFraudWarningUpdatedEventNotification, StripeClient): void $handler Handles v1.radar.early_fraud_warning.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1RadarEarlyFraudWarningUpdated($handler)
    {
        $this->register('v1.radar.early_fraud_warning.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.refund.canceled" event.
     *
     * @param callable(Events\V1RefundCanceledEventNotification, StripeClient): void $handler Handles v1.refund.canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1RefundCanceled($handler)
    {
        $this->register('v1.refund.canceled', $handler);
    }

    /**
     * Registers a handler for the "v1.refund.created" event.
     *
     * @param callable(Events\V1RefundCreatedEventNotification, StripeClient): void $handler Handles v1.refund.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1RefundCreated($handler)
    {
        $this->register('v1.refund.created', $handler);
    }

    /**
     * Registers a handler for the "v1.refund.failed" event.
     *
     * @param callable(Events\V1RefundFailedEventNotification, StripeClient): void $handler Handles v1.refund.failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1RefundFailed($handler)
    {
        $this->register('v1.refund.failed', $handler);
    }

    /**
     * Registers a handler for the "v1.refund.pending" event.
     *
     * @param callable(Events\V1RefundPendingEventNotification, StripeClient): void $handler Handles v1.refund.pending events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1RefundPending($handler)
    {
        $this->register('v1.refund.pending', $handler);
    }

    /**
     * Registers a handler for the "v1.refund.requires_action" event.
     *
     * @param callable(Events\V1RefundRequiresActionEventNotification, StripeClient): void $handler Handles v1.refund.requires_action events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1RefundRequiresAction($handler)
    {
        $this->register('v1.refund.requires_action', $handler);
    }

    /**
     * Registers a handler for the "v1.refund.succeeded" event.
     *
     * @param callable(Events\V1RefundSucceededEventNotification, StripeClient): void $handler Handles v1.refund.succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1RefundSucceeded($handler)
    {
        $this->register('v1.refund.succeeded', $handler);
    }

    /**
     * Registers a handler for the "v1.refund.updated" event.
     *
     * @param callable(Events\V1RefundUpdatedEventNotification, StripeClient): void $handler Handles v1.refund.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1RefundUpdated($handler)
    {
        $this->register('v1.refund.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.reporting.report_type.data_available" event.
     *
     * @param callable(Events\V1ReportingReportTypeDataAvailableEventNotification, StripeClient): void $handler Handles v1.reporting.report_type.data_available events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ReportingReportTypeDataAvailable($handler)
    {
        $this->register('v1.reporting.report_type.data_available', $handler);
    }

    /**
     * Registers a handler for the "v1.reserve.hold.release_schedule_changed" event.
     *
     * @param callable(Events\V1ReserveHoldReleaseScheduleChangedEventNotification, StripeClient): void $handler Handles v1.reserve.hold.release_schedule_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ReserveHoldReleaseScheduleChanged($handler)
    {
        $this->register('v1.reserve.hold.release_schedule_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.reserve.plan.percent_changed" event.
     *
     * @param callable(Events\V1ReservePlanPercentChangedEventNotification, StripeClient): void $handler Handles v1.reserve.plan.percent_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ReservePlanPercentChanged($handler)
    {
        $this->register('v1.reserve.plan.percent_changed', $handler);
    }

    /**
     * Registers a handler for the "v1.review.approved" event.
     *
     * @param callable(Events\V1ReviewApprovedEventNotification, StripeClient): void $handler Handles v1.review.approved events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ReviewApproved($handler)
    {
        $this->register('v1.review.approved', $handler);
    }

    /**
     * Registers a handler for the "v1.review.closed" event.
     *
     * @param callable(Events\V1ReviewClosedEventNotification, StripeClient): void $handler Handles v1.review.closed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ReviewClosed($handler)
    {
        $this->register('v1.review.closed', $handler);
    }

    /**
     * Registers a handler for the "v1.review.opened" event.
     *
     * @param callable(Events\V1ReviewOpenedEventNotification, StripeClient): void $handler Handles v1.review.opened events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1ReviewOpened($handler)
    {
        $this->register('v1.review.opened', $handler);
    }

    /**
     * Registers a handler for the "v1.setup_intent.canceled" event.
     *
     * @param callable(Events\V1SetupIntentCanceledEventNotification, StripeClient): void $handler Handles v1.setup_intent.canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SetupIntentCanceled($handler)
    {
        $this->register('v1.setup_intent.canceled', $handler);
    }

    /**
     * Registers a handler for the "v1.setup_intent.created" event.
     *
     * @param callable(Events\V1SetupIntentCreatedEventNotification, StripeClient): void $handler Handles v1.setup_intent.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SetupIntentCreated($handler)
    {
        $this->register('v1.setup_intent.created', $handler);
    }

    /**
     * Registers a handler for the "v1.setup_intent.processing" event.
     *
     * @param callable(Events\V1SetupIntentProcessingEventNotification, StripeClient): void $handler Handles v1.setup_intent.processing events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SetupIntentProcessing($handler)
    {
        $this->register('v1.setup_intent.processing', $handler);
    }

    /**
     * Registers a handler for the "v1.setup_intent.requires_action" event.
     *
     * @param callable(Events\V1SetupIntentRequiresActionEventNotification, StripeClient): void $handler Handles v1.setup_intent.requires_action events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SetupIntentRequiresAction($handler)
    {
        $this->register('v1.setup_intent.requires_action', $handler);
    }

    /**
     * Registers a handler for the "v1.setup_intent.requires_confirmation" event.
     *
     * @param callable(Events\V1SetupIntentRequiresConfirmationEventNotification, StripeClient): void $handler Handles v1.setup_intent.requires_confirmation events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SetupIntentRequiresConfirmation($handler)
    {
        $this->register('v1.setup_intent.requires_confirmation', $handler);
    }

    /**
     * Registers a handler for the "v1.setup_intent.requires_payment_method" event.
     *
     * @param callable(Events\V1SetupIntentRequiresPaymentMethodEventNotification, StripeClient): void $handler Handles v1.setup_intent.requires_payment_method events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SetupIntentRequiresPaymentMethod($handler)
    {
        $this->register('v1.setup_intent.requires_payment_method', $handler);
    }

    /**
     * Registers a handler for the "v1.setup_intent.setup_failed" event.
     *
     * @param callable(Events\V1SetupIntentSetupFailedEventNotification, StripeClient): void $handler Handles v1.setup_intent.setup_failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SetupIntentSetupFailed($handler)
    {
        $this->register('v1.setup_intent.setup_failed', $handler);
    }

    /**
     * Registers a handler for the "v1.setup_intent.succeeded" event.
     *
     * @param callable(Events\V1SetupIntentSucceededEventNotification, StripeClient): void $handler Handles v1.setup_intent.succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SetupIntentSucceeded($handler)
    {
        $this->register('v1.setup_intent.succeeded', $handler);
    }

    /**
     * Registers a handler for the "v1.sigma.scheduled_query_run.created" event.
     *
     * @param callable(Events\V1SigmaScheduledQueryRunCreatedEventNotification, StripeClient): void $handler Handles v1.sigma.scheduled_query_run.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SigmaScheduledQueryRunCreated($handler)
    {
        $this->register('v1.sigma.scheduled_query_run.created', $handler);
    }

    /**
     * Registers a handler for the "v1.source.canceled" event.
     *
     * @param callable(Events\V1SourceCanceledEventNotification, StripeClient): void $handler Handles v1.source.canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SourceCanceled($handler)
    {
        $this->register('v1.source.canceled', $handler);
    }

    /**
     * Registers a handler for the "v1.source.chargeable" event.
     *
     * @param callable(Events\V1SourceChargeableEventNotification, StripeClient): void $handler Handles v1.source.chargeable events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SourceChargeable($handler)
    {
        $this->register('v1.source.chargeable', $handler);
    }

    /**
     * Registers a handler for the "v1.source.consumed" event.
     *
     * @param callable(Events\V1SourceConsumedEventNotification, StripeClient): void $handler Handles v1.source.consumed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SourceConsumed($handler)
    {
        $this->register('v1.source.consumed', $handler);
    }

    /**
     * Registers a handler for the "v1.source.failed" event.
     *
     * @param callable(Events\V1SourceFailedEventNotification, StripeClient): void $handler Handles v1.source.failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SourceFailed($handler)
    {
        $this->register('v1.source.failed', $handler);
    }

    /**
     * Registers a handler for the "v1.source.mandate_notification.pending" event.
     *
     * @param callable(Events\V1SourceMandateNotificationPendingEventNotification, StripeClient): void $handler Handles v1.source.mandate_notification.pending events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SourceMandateNotificationPending($handler)
    {
        $this->register('v1.source.mandate_notification.pending', $handler);
    }

    /**
     * Registers a handler for the "v1.source.mandate_notification.submitted" event.
     *
     * @param callable(Events\V1SourceMandateNotificationSubmittedEventNotification, StripeClient): void $handler Handles v1.source.mandate_notification.submitted events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SourceMandateNotificationSubmitted($handler)
    {
        $this->register('v1.source.mandate_notification.submitted', $handler);
    }

    /**
     * Registers a handler for the "v1.source.mandate_revoked" event.
     *
     * @param callable(Events\V1SourceMandateRevokedEventNotification, StripeClient): void $handler Handles v1.source.mandate_revoked events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SourceMandateRevoked($handler)
    {
        $this->register('v1.source.mandate_revoked', $handler);
    }

    /**
     * Registers a handler for the "v1.source.pending" event.
     *
     * @param callable(Events\V1SourcePendingEventNotification, StripeClient): void $handler Handles v1.source.pending events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SourcePending($handler)
    {
        $this->register('v1.source.pending', $handler);
    }

    /**
     * Registers a handler for the "v1.source.refund_attributes_required" event.
     *
     * @param callable(Events\V1SourceRefundAttributesRequiredEventNotification, StripeClient): void $handler Handles v1.source.refund_attributes_required events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SourceRefundAttributesRequired($handler)
    {
        $this->register('v1.source.refund_attributes_required', $handler);
    }

    /**
     * Registers a handler for the "v1.source.transaction.failed" event.
     *
     * @param callable(Events\V1SourceTransactionFailedEventNotification, StripeClient): void $handler Handles v1.source.transaction.failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SourceTransactionFailed($handler)
    {
        $this->register('v1.source.transaction.failed', $handler);
    }

    /**
     * Registers a handler for the "v1.source.transaction.pending" event.
     *
     * @param callable(Events\V1SourceTransactionPendingEventNotification, StripeClient): void $handler Handles v1.source.transaction.pending events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SourceTransactionPending($handler)
    {
        $this->register('v1.source.transaction.pending', $handler);
    }

    /**
     * Registers a handler for the "v1.source.transaction.succeeded" event.
     *
     * @param callable(Events\V1SourceTransactionSucceededEventNotification, StripeClient): void $handler Handles v1.source.transaction.succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SourceTransactionSucceeded($handler)
    {
        $this->register('v1.source.transaction.succeeded', $handler);
    }

    /**
     * Registers a handler for the "v1.subscription_schedule.aborted" event.
     *
     * @param callable(Events\V1SubscriptionScheduleAbortedEventNotification, StripeClient): void $handler Handles v1.subscription_schedule.aborted events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SubscriptionScheduleAborted($handler)
    {
        $this->register('v1.subscription_schedule.aborted', $handler);
    }

    /**
     * Registers a handler for the "v1.subscription_schedule.canceled" event.
     *
     * @param callable(Events\V1SubscriptionScheduleCanceledEventNotification, StripeClient): void $handler Handles v1.subscription_schedule.canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SubscriptionScheduleCanceled($handler)
    {
        $this->register('v1.subscription_schedule.canceled', $handler);
    }

    /**
     * Registers a handler for the "v1.subscription_schedule.completed" event.
     *
     * @param callable(Events\V1SubscriptionScheduleCompletedEventNotification, StripeClient): void $handler Handles v1.subscription_schedule.completed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SubscriptionScheduleCompleted($handler)
    {
        $this->register('v1.subscription_schedule.completed', $handler);
    }

    /**
     * Registers a handler for the "v1.subscription_schedule.created" event.
     *
     * @param callable(Events\V1SubscriptionScheduleCreatedEventNotification, StripeClient): void $handler Handles v1.subscription_schedule.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SubscriptionScheduleCreated($handler)
    {
        $this->register('v1.subscription_schedule.created', $handler);
    }

    /**
     * Registers a handler for the "v1.subscription_schedule.expiring" event.
     *
     * @param callable(Events\V1SubscriptionScheduleExpiringEventNotification, StripeClient): void $handler Handles v1.subscription_schedule.expiring events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SubscriptionScheduleExpiring($handler)
    {
        $this->register('v1.subscription_schedule.expiring', $handler);
    }

    /**
     * Registers a handler for the "v1.subscription_schedule.phase_added" event.
     *
     * @param callable(Events\V1SubscriptionSchedulePhaseAddedEventNotification, StripeClient): void $handler Handles v1.subscription_schedule.phase_added events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SubscriptionSchedulePhaseAdded($handler)
    {
        $this->register('v1.subscription_schedule.phase_added', $handler);
    }

    /**
     * Registers a handler for the "v1.subscription_schedule.phase_default_tax_rates_changed" event.
     *
     * @param callable(Events\V1SubscriptionSchedulePhaseDefaultTaxRatesChangedEventNotification, StripeClient): void $handler Handles v1.subscription_schedule.phase_default_tax_rates_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SubscriptionSchedulePhaseDefaultTaxRatesChanged($handler)
    {
        $this->register(
            'v1.subscription_schedule.phase_default_tax_rates_changed',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.subscription_schedule.phase_end_date_changed" event.
     *
     * @param callable(Events\V1SubscriptionSchedulePhaseEndDateChangedEventNotification, StripeClient): void $handler Handles v1.subscription_schedule.phase_end_date_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SubscriptionSchedulePhaseEndDateChanged($handler)
    {
        $this->register(
            'v1.subscription_schedule.phase_end_date_changed',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.subscription_schedule.phase_removed" event.
     *
     * @param callable(Events\V1SubscriptionSchedulePhaseRemovedEventNotification, StripeClient): void $handler Handles v1.subscription_schedule.phase_removed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SubscriptionSchedulePhaseRemoved($handler)
    {
        $this->register('v1.subscription_schedule.phase_removed', $handler);
    }

    /**
     * Registers a handler for the "v1.subscription_schedule.phase_started" event.
     *
     * @param callable(Events\V1SubscriptionSchedulePhaseStartedEventNotification, StripeClient): void $handler Handles v1.subscription_schedule.phase_started events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SubscriptionSchedulePhaseStarted($handler)
    {
        $this->register('v1.subscription_schedule.phase_started', $handler);
    }

    /**
     * Registers a handler for the "v1.subscription_schedule.phase_trial_end_changed" event.
     *
     * @param callable(Events\V1SubscriptionSchedulePhaseTrialEndChangedEventNotification, StripeClient): void $handler Handles v1.subscription_schedule.phase_trial_end_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SubscriptionSchedulePhaseTrialEndChanged($handler)
    {
        $this->register(
            'v1.subscription_schedule.phase_trial_end_changed',
            $handler
        );
    }

    /**
     * Registers a handler for the "v1.subscription_schedule.released" event.
     *
     * @param callable(Events\V1SubscriptionScheduleReleasedEventNotification, StripeClient): void $handler Handles v1.subscription_schedule.released events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SubscriptionScheduleReleased($handler)
    {
        $this->register('v1.subscription_schedule.released', $handler);
    }

    /**
     * Registers a handler for the "v1.subscription_schedule.updated" event.
     *
     * @param callable(Events\V1SubscriptionScheduleUpdatedEventNotification, StripeClient): void $handler Handles v1.subscription_schedule.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1SubscriptionScheduleUpdated($handler)
    {
        $this->register('v1.subscription_schedule.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.tax.settings.active" event.
     *
     * @param callable(Events\V1TaxSettingsActiveEventNotification, StripeClient): void $handler Handles v1.tax.settings.active events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1TaxSettingsActive($handler)
    {
        $this->register('v1.tax.settings.active', $handler);
    }

    /**
     * Registers a handler for the "v1.tax.settings.pending" event.
     *
     * @param callable(Events\V1TaxSettingsPendingEventNotification, StripeClient): void $handler Handles v1.tax.settings.pending events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1TaxSettingsPending($handler)
    {
        $this->register('v1.tax.settings.pending', $handler);
    }

    /**
     * Registers a handler for the "v1.tax.settings.updated" event.
     *
     * @param callable(Events\V1TaxSettingsUpdatedEventNotification, StripeClient): void $handler Handles v1.tax.settings.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1TaxSettingsUpdated($handler)
    {
        $this->register('v1.tax.settings.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.tax_rate.activated" event.
     *
     * @param callable(Events\V1TaxRateActivatedEventNotification, StripeClient): void $handler Handles v1.tax_rate.activated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1TaxRateActivated($handler)
    {
        $this->register('v1.tax_rate.activated', $handler);
    }

    /**
     * Registers a handler for the "v1.tax_rate.created" event.
     *
     * @param callable(Events\V1TaxRateCreatedEventNotification, StripeClient): void $handler Handles v1.tax_rate.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1TaxRateCreated($handler)
    {
        $this->register('v1.tax_rate.created', $handler);
    }

    /**
     * Registers a handler for the "v1.tax_rate.deactivated" event.
     *
     * @param callable(Events\V1TaxRateDeactivatedEventNotification, StripeClient): void $handler Handles v1.tax_rate.deactivated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1TaxRateDeactivated($handler)
    {
        $this->register('v1.tax_rate.deactivated', $handler);
    }

    /**
     * Registers a handler for the "v1.tax_rate.updated" event.
     *
     * @param callable(Events\V1TaxRateUpdatedEventNotification, StripeClient): void $handler Handles v1.tax_rate.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1TaxRateUpdated($handler)
    {
        $this->register('v1.tax_rate.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.terminal.reader.action_failed" event.
     *
     * @param callable(Events\V1TerminalReaderActionFailedEventNotification, StripeClient): void $handler Handles v1.terminal.reader.action_failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1TerminalReaderActionFailed($handler)
    {
        $this->register('v1.terminal.reader.action_failed', $handler);
    }

    /**
     * Registers a handler for the "v1.terminal.reader.action_succeeded" event.
     *
     * @param callable(Events\V1TerminalReaderActionSucceededEventNotification, StripeClient): void $handler Handles v1.terminal.reader.action_succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1TerminalReaderActionSucceeded($handler)
    {
        $this->register('v1.terminal.reader.action_succeeded', $handler);
    }

    /**
     * Registers a handler for the "v1.terminal.reader.action_updated" event.
     *
     * @param callable(Events\V1TerminalReaderActionUpdatedEventNotification, StripeClient): void $handler Handles v1.terminal.reader.action_updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1TerminalReaderActionUpdated($handler)
    {
        $this->register('v1.terminal.reader.action_updated', $handler);
    }

    /**
     * Registers a handler for the "v1.test_helpers.test_clock.advancing" event.
     *
     * @param callable(Events\V1TestHelpersTestClockAdvancingEventNotification, StripeClient): void $handler Handles v1.test_helpers.test_clock.advancing events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1TestHelpersTestClockAdvancing($handler)
    {
        $this->register('v1.test_helpers.test_clock.advancing', $handler);
    }

    /**
     * Registers a handler for the "v1.test_helpers.test_clock.created" event.
     *
     * @param callable(Events\V1TestHelpersTestClockCreatedEventNotification, StripeClient): void $handler Handles v1.test_helpers.test_clock.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1TestHelpersTestClockCreated($handler)
    {
        $this->register('v1.test_helpers.test_clock.created', $handler);
    }

    /**
     * Registers a handler for the "v1.test_helpers.test_clock.deleted" event.
     *
     * @param callable(Events\V1TestHelpersTestClockDeletedEventNotification, StripeClient): void $handler Handles v1.test_helpers.test_clock.deleted events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1TestHelpersTestClockDeleted($handler)
    {
        $this->register('v1.test_helpers.test_clock.deleted', $handler);
    }

    /**
     * Registers a handler for the "v1.test_helpers.test_clock.internal_failure" event.
     *
     * @param callable(Events\V1TestHelpersTestClockInternalFailureEventNotification, StripeClient): void $handler Handles v1.test_helpers.test_clock.internal_failure events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1TestHelpersTestClockInternalFailure($handler)
    {
        $this->register('v1.test_helpers.test_clock.internal_failure', $handler);
    }

    /**
     * Registers a handler for the "v1.test_helpers.test_clock.ready" event.
     *
     * @param callable(Events\V1TestHelpersTestClockReadyEventNotification, StripeClient): void $handler Handles v1.test_helpers.test_clock.ready events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1TestHelpersTestClockReady($handler)
    {
        $this->register('v1.test_helpers.test_clock.ready', $handler);
    }

    /**
     * Registers a handler for the "v1.topup.canceled" event.
     *
     * @param callable(Events\V1TopupCanceledEventNotification, StripeClient): void $handler Handles v1.topup.canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1TopupCanceled($handler)
    {
        $this->register('v1.topup.canceled', $handler);
    }

    /**
     * Registers a handler for the "v1.topup.created" event.
     *
     * @param callable(Events\V1TopupCreatedEventNotification, StripeClient): void $handler Handles v1.topup.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1TopupCreated($handler)
    {
        $this->register('v1.topup.created', $handler);
    }

    /**
     * Registers a handler for the "v1.topup.failed" event.
     *
     * @param callable(Events\V1TopupFailedEventNotification, StripeClient): void $handler Handles v1.topup.failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1TopupFailed($handler)
    {
        $this->register('v1.topup.failed', $handler);
    }

    /**
     * Registers a handler for the "v1.topup.reversed" event.
     *
     * @param callable(Events\V1TopupReversedEventNotification, StripeClient): void $handler Handles v1.topup.reversed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1TopupReversed($handler)
    {
        $this->register('v1.topup.reversed', $handler);
    }

    /**
     * Registers a handler for the "v1.topup.succeeded" event.
     *
     * @param callable(Events\V1TopupSucceededEventNotification, StripeClient): void $handler Handles v1.topup.succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1TopupSucceeded($handler)
    {
        $this->register('v1.topup.succeeded', $handler);
    }

    /**
     * Registers a handler for the "v1.transfer.created" event.
     *
     * @param callable(Events\V1TransferCreatedEventNotification, StripeClient): void $handler Handles v1.transfer.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1TransferCreated($handler)
    {
        $this->register('v1.transfer.created', $handler);
    }

    /**
     * Registers a handler for the "v1.transfer.reversed" event.
     *
     * @param callable(Events\V1TransferReversedEventNotification, StripeClient): void $handler Handles v1.transfer.reversed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1TransferReversed($handler)
    {
        $this->register('v1.transfer.reversed', $handler);
    }

    /**
     * Registers a handler for the "v1.transfer.updated" event.
     *
     * @param callable(Events\V1TransferUpdatedEventNotification, StripeClient): void $handler Handles v1.transfer.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1TransferUpdated($handler)
    {
        $this->register('v1.transfer.updated', $handler);
    }

    /**
     * Registers a handler for the "v1.treasury.received_debit.failed" event.
     *
     * @param callable(Events\V1TreasuryReceivedDebitFailedEventNotification, StripeClient): void $handler Handles v1.treasury.received_debit.failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1TreasuryReceivedDebitFailed($handler)
    {
        $this->register('v1.treasury.received_debit.failed', $handler);
    }

    /**
     * Registers a handler for the "v1.treasury.received_debit.succeeded" event.
     *
     * @param callable(Events\V1TreasuryReceivedDebitSucceededEventNotification, StripeClient): void $handler Handles v1.treasury.received_debit.succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV1TreasuryReceivedDebitSucceeded($handler)
    {
        $this->register('v1.treasury.received_debit.succeeded', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.contract.activated" event.
     *
     * @param callable(Events\V2BillingContractActivatedEventNotification, StripeClient): void $handler Handles v2.billing.contract.activated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingContractActivated($handler)
    {
        $this->register('v2.billing.contract.activated', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.contract.canceled" event.
     *
     * @param callable(Events\V2BillingContractCanceledEventNotification, StripeClient): void $handler Handles v2.billing.contract.canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingContractCanceled($handler)
    {
        $this->register('v2.billing.contract.canceled', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.contract.collection_blocked" event.
     *
     * @param callable(Events\V2BillingContractCollectionBlockedEventNotification, StripeClient): void $handler Handles v2.billing.contract.collection_blocked events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingContractCollectionBlocked($handler)
    {
        $this->register('v2.billing.contract.collection_blocked', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.contract.collection_current" event.
     *
     * @param callable(Events\V2BillingContractCollectionCurrentEventNotification, StripeClient): void $handler Handles v2.billing.contract.collection_current events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingContractCollectionCurrent($handler)
    {
        $this->register('v2.billing.contract.collection_current', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.contract.collection_past_due" event.
     *
     * @param callable(Events\V2BillingContractCollectionPastDueEventNotification, StripeClient): void $handler Handles v2.billing.contract.collection_past_due events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingContractCollectionPastDue($handler)
    {
        $this->register('v2.billing.contract.collection_past_due', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.contract.collection_unpaid" event.
     *
     * @param callable(Events\V2BillingContractCollectionUnpaidEventNotification, StripeClient): void $handler Handles v2.billing.contract.collection_unpaid events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingContractCollectionUnpaid($handler)
    {
        $this->register('v2.billing.contract.collection_unpaid', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.contract.created" event.
     *
     * @param callable(Events\V2BillingContractCreatedEventNotification, StripeClient): void $handler Handles v2.billing.contract.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingContractCreated($handler)
    {
        $this->register('v2.billing.contract.created', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.contract.ended" event.
     *
     * @param callable(Events\V2BillingContractEndedEventNotification, StripeClient): void $handler Handles v2.billing.contract.ended events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingContractEnded($handler)
    {
        $this->register('v2.billing.contract.ended', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.contract.updated" event.
     *
     * @param callable(Events\V2BillingContractUpdatedEventNotification, StripeClient): void $handler Handles v2.billing.contract.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingContractUpdated($handler)
    {
        $this->register('v2.billing.contract.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.contract_term.created" event.
     *
     * @param callable(Events\V2BillingContractTermCreatedEventNotification, StripeClient): void $handler Handles v2.billing.contract_term.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingContractTermCreated($handler)
    {
        $this->register('v2.billing.contract_term.created', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.contract_term.deleted" event.
     *
     * @param callable(Events\V2BillingContractTermDeletedEventNotification, StripeClient): void $handler Handles v2.billing.contract_term.deleted events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingContractTermDeleted($handler)
    {
        $this->register('v2.billing.contract_term.deleted', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.contract_term.pricing_override_ended" event.
     *
     * @param callable(Events\V2BillingContractTermPricingOverrideEndedEventNotification, StripeClient): void $handler Handles v2.billing.contract_term.pricing_override_ended events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingContractTermPricingOverrideEnded($handler)
    {
        $this->register(
            'v2.billing.contract_term.pricing_override_ended',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.billing.contract_term.pricing_override_started" event.
     *
     * @param callable(Events\V2BillingContractTermPricingOverrideStartedEventNotification, StripeClient): void $handler Handles v2.billing.contract_term.pricing_override_started events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingContractTermPricingOverrideStarted($handler)
    {
        $this->register(
            'v2.billing.contract_term.pricing_override_started',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.billing.contract_term.recurring_price_ended" event.
     *
     * @param callable(Events\V2BillingContractTermRecurringPriceEndedEventNotification, StripeClient): void $handler Handles v2.billing.contract_term.recurring_price_ended events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingContractTermRecurringPriceEnded($handler)
    {
        $this->register('v2.billing.contract_term.recurring_price_ended', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.contract_term.recurring_price_started" event.
     *
     * @param callable(Events\V2BillingContractTermRecurringPriceStartedEventNotification, StripeClient): void $handler Handles v2.billing.contract_term.recurring_price_started events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingContractTermRecurringPriceStarted($handler)
    {
        $this->register(
            'v2.billing.contract_term.recurring_price_started',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.billing.contract_term.scheduled_fee_service_period_ended" event.
     *
     * @param callable(Events\V2BillingContractTermScheduledFeeServicePeriodEndedEventNotification, StripeClient): void $handler Handles v2.billing.contract_term.scheduled_fee_service_period_ended events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingContractTermScheduledFeeServicePeriodEnded(
        $handler
    ) {
        $this->register(
            'v2.billing.contract_term.scheduled_fee_service_period_ended',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.billing.contract_term.scheduled_fee_service_period_started" event.
     *
     * @param callable(Events\V2BillingContractTermScheduledFeeServicePeriodStartedEventNotification, StripeClient): void $handler Handles v2.billing.contract_term.scheduled_fee_service_period_started events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingContractTermScheduledFeeServicePeriodStarted(
        $handler
    ) {
        $this->register(
            'v2.billing.contract_term.scheduled_fee_service_period_started',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.billing.contract_term.updated" event.
     *
     * @param callable(Events\V2BillingContractTermUpdatedEventNotification, StripeClient): void $handler Handles v2.billing.contract_term.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingContractTermUpdated($handler)
    {
        $this->register('v2.billing.contract_term.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.license_fee.created" event.
     *
     * @param callable(Events\V2BillingLicenseFeeCreatedEventNotification, StripeClient): void $handler Handles v2.billing.license_fee.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingLicenseFeeCreated($handler)
    {
        $this->register('v2.billing.license_fee.created', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.license_fee.updated" event.
     *
     * @param callable(Events\V2BillingLicenseFeeUpdatedEventNotification, StripeClient): void $handler Handles v2.billing.license_fee.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingLicenseFeeUpdated($handler)
    {
        $this->register('v2.billing.license_fee.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.license_fee_version.created" event.
     *
     * @param callable(Events\V2BillingLicenseFeeVersionCreatedEventNotification, StripeClient): void $handler Handles v2.billing.license_fee_version.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingLicenseFeeVersionCreated($handler)
    {
        $this->register('v2.billing.license_fee_version.created', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.licensed_item.created" event.
     *
     * @param callable(Events\V2BillingLicensedItemCreatedEventNotification, StripeClient): void $handler Handles v2.billing.licensed_item.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingLicensedItemCreated($handler)
    {
        $this->register('v2.billing.licensed_item.created', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.licensed_item.updated" event.
     *
     * @param callable(Events\V2BillingLicensedItemUpdatedEventNotification, StripeClient): void $handler Handles v2.billing.licensed_item.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingLicensedItemUpdated($handler)
    {
        $this->register('v2.billing.licensed_item.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.metered_item.created" event.
     *
     * @param callable(Events\V2BillingMeteredItemCreatedEventNotification, StripeClient): void $handler Handles v2.billing.metered_item.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingMeteredItemCreated($handler)
    {
        $this->register('v2.billing.metered_item.created', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.metered_item.updated" event.
     *
     * @param callable(Events\V2BillingMeteredItemUpdatedEventNotification, StripeClient): void $handler Handles v2.billing.metered_item.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingMeteredItemUpdated($handler)
    {
        $this->register('v2.billing.metered_item.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.pricing_plan.created" event.
     *
     * @param callable(Events\V2BillingPricingPlanCreatedEventNotification, StripeClient): void $handler Handles v2.billing.pricing_plan.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingPricingPlanCreated($handler)
    {
        $this->register('v2.billing.pricing_plan.created', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.pricing_plan.updated" event.
     *
     * @param callable(Events\V2BillingPricingPlanUpdatedEventNotification, StripeClient): void $handler Handles v2.billing.pricing_plan.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingPricingPlanUpdated($handler)
    {
        $this->register('v2.billing.pricing_plan.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.pricing_plan_component.created" event.
     *
     * @param callable(Events\V2BillingPricingPlanComponentCreatedEventNotification, StripeClient): void $handler Handles v2.billing.pricing_plan_component.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingPricingPlanComponentCreated($handler)
    {
        $this->register('v2.billing.pricing_plan_component.created', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.pricing_plan_component.updated" event.
     *
     * @param callable(Events\V2BillingPricingPlanComponentUpdatedEventNotification, StripeClient): void $handler Handles v2.billing.pricing_plan_component.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingPricingPlanComponentUpdated($handler)
    {
        $this->register('v2.billing.pricing_plan_component.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.pricing_plan_subscription.collection_awaiting_customer_action" event.
     *
     * @param callable(Events\V2BillingPricingPlanSubscriptionCollectionAwaitingCustomerActionEventNotification, StripeClient): void $handler Handles v2.billing.pricing_plan_subscription.collection_awaiting_customer_action events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingPricingPlanSubscriptionCollectionAwaitingCustomerAction(
        $handler
    ) {
        $this->register(
            'v2.billing.pricing_plan_subscription.collection_awaiting_customer_action',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.billing.pricing_plan_subscription.collection_current" event.
     *
     * @param callable(Events\V2BillingPricingPlanSubscriptionCollectionCurrentEventNotification, StripeClient): void $handler Handles v2.billing.pricing_plan_subscription.collection_current events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingPricingPlanSubscriptionCollectionCurrent($handler)
    {
        $this->register(
            'v2.billing.pricing_plan_subscription.collection_current',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.billing.pricing_plan_subscription.collection_past_due" event.
     *
     * @param callable(Events\V2BillingPricingPlanSubscriptionCollectionPastDueEventNotification, StripeClient): void $handler Handles v2.billing.pricing_plan_subscription.collection_past_due events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingPricingPlanSubscriptionCollectionPastDue($handler)
    {
        $this->register(
            'v2.billing.pricing_plan_subscription.collection_past_due',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.billing.pricing_plan_subscription.collection_paused" event.
     *
     * @param callable(Events\V2BillingPricingPlanSubscriptionCollectionPausedEventNotification, StripeClient): void $handler Handles v2.billing.pricing_plan_subscription.collection_paused events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingPricingPlanSubscriptionCollectionPaused($handler)
    {
        $this->register(
            'v2.billing.pricing_plan_subscription.collection_paused',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.billing.pricing_plan_subscription.collection_unpaid" event.
     *
     * @param callable(Events\V2BillingPricingPlanSubscriptionCollectionUnpaidEventNotification, StripeClient): void $handler Handles v2.billing.pricing_plan_subscription.collection_unpaid events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingPricingPlanSubscriptionCollectionUnpaid($handler)
    {
        $this->register(
            'v2.billing.pricing_plan_subscription.collection_unpaid',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.billing.pricing_plan_subscription.servicing_activated" event.
     *
     * @param callable(Events\V2BillingPricingPlanSubscriptionServicingActivatedEventNotification, StripeClient): void $handler Handles v2.billing.pricing_plan_subscription.servicing_activated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingPricingPlanSubscriptionServicingActivated(
        $handler
    ) {
        $this->register(
            'v2.billing.pricing_plan_subscription.servicing_activated',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.billing.pricing_plan_subscription.servicing_canceled" event.
     *
     * @param callable(Events\V2BillingPricingPlanSubscriptionServicingCanceledEventNotification, StripeClient): void $handler Handles v2.billing.pricing_plan_subscription.servicing_canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingPricingPlanSubscriptionServicingCanceled($handler)
    {
        $this->register(
            'v2.billing.pricing_plan_subscription.servicing_canceled',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.billing.pricing_plan_subscription.servicing_paused" event.
     *
     * @param callable(Events\V2BillingPricingPlanSubscriptionServicingPausedEventNotification, StripeClient): void $handler Handles v2.billing.pricing_plan_subscription.servicing_paused events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingPricingPlanSubscriptionServicingPaused($handler)
    {
        $this->register(
            'v2.billing.pricing_plan_subscription.servicing_paused',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.billing.pricing_plan_version.created" event.
     *
     * @param callable(Events\V2BillingPricingPlanVersionCreatedEventNotification, StripeClient): void $handler Handles v2.billing.pricing_plan_version.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingPricingPlanVersionCreated($handler)
    {
        $this->register('v2.billing.pricing_plan_version.created', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.rate_card.created" event.
     *
     * @param callable(Events\V2BillingRateCardCreatedEventNotification, StripeClient): void $handler Handles v2.billing.rate_card.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingRateCardCreated($handler)
    {
        $this->register('v2.billing.rate_card.created', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.rate_card.updated" event.
     *
     * @param callable(Events\V2BillingRateCardUpdatedEventNotification, StripeClient): void $handler Handles v2.billing.rate_card.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingRateCardUpdated($handler)
    {
        $this->register('v2.billing.rate_card.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.rate_card_custom_pricing_unit_overage_rate.created" event.
     *
     * @param callable(Events\V2BillingRateCardCustomPricingUnitOverageRateCreatedEventNotification, StripeClient): void $handler Handles v2.billing.rate_card_custom_pricing_unit_overage_rate.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingRateCardCustomPricingUnitOverageRateCreated(
        $handler
    ) {
        $this->register(
            'v2.billing.rate_card_custom_pricing_unit_overage_rate.created',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.billing.rate_card_rate.created" event.
     *
     * @param callable(Events\V2BillingRateCardRateCreatedEventNotification, StripeClient): void $handler Handles v2.billing.rate_card_rate.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingRateCardRateCreated($handler)
    {
        $this->register('v2.billing.rate_card_rate.created', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.rate_card_subscription.activated" event.
     *
     * @param callable(Events\V2BillingRateCardSubscriptionActivatedEventNotification, StripeClient): void $handler Handles v2.billing.rate_card_subscription.activated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingRateCardSubscriptionActivated($handler)
    {
        $this->register('v2.billing.rate_card_subscription.activated', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.rate_card_subscription.canceled" event.
     *
     * @param callable(Events\V2BillingRateCardSubscriptionCanceledEventNotification, StripeClient): void $handler Handles v2.billing.rate_card_subscription.canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingRateCardSubscriptionCanceled($handler)
    {
        $this->register('v2.billing.rate_card_subscription.canceled', $handler);
    }

    /**
     * Registers a handler for the "v2.billing.rate_card_subscription.collection_awaiting_customer_action" event.
     *
     * @param callable(Events\V2BillingRateCardSubscriptionCollectionAwaitingCustomerActionEventNotification, StripeClient): void $handler Handles v2.billing.rate_card_subscription.collection_awaiting_customer_action events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingRateCardSubscriptionCollectionAwaitingCustomerAction(
        $handler
    ) {
        $this->register(
            'v2.billing.rate_card_subscription.collection_awaiting_customer_action',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.billing.rate_card_subscription.collection_current" event.
     *
     * @param callable(Events\V2BillingRateCardSubscriptionCollectionCurrentEventNotification, StripeClient): void $handler Handles v2.billing.rate_card_subscription.collection_current events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingRateCardSubscriptionCollectionCurrent($handler)
    {
        $this->register(
            'v2.billing.rate_card_subscription.collection_current',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.billing.rate_card_subscription.collection_past_due" event.
     *
     * @param callable(Events\V2BillingRateCardSubscriptionCollectionPastDueEventNotification, StripeClient): void $handler Handles v2.billing.rate_card_subscription.collection_past_due events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingRateCardSubscriptionCollectionPastDue($handler)
    {
        $this->register(
            'v2.billing.rate_card_subscription.collection_past_due',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.billing.rate_card_subscription.collection_paused" event.
     *
     * @param callable(Events\V2BillingRateCardSubscriptionCollectionPausedEventNotification, StripeClient): void $handler Handles v2.billing.rate_card_subscription.collection_paused events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingRateCardSubscriptionCollectionPaused($handler)
    {
        $this->register(
            'v2.billing.rate_card_subscription.collection_paused',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.billing.rate_card_subscription.collection_unpaid" event.
     *
     * @param callable(Events\V2BillingRateCardSubscriptionCollectionUnpaidEventNotification, StripeClient): void $handler Handles v2.billing.rate_card_subscription.collection_unpaid events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingRateCardSubscriptionCollectionUnpaid($handler)
    {
        $this->register(
            'v2.billing.rate_card_subscription.collection_unpaid',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.billing.rate_card_subscription.servicing_activated" event.
     *
     * @param callable(Events\V2BillingRateCardSubscriptionServicingActivatedEventNotification, StripeClient): void $handler Handles v2.billing.rate_card_subscription.servicing_activated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingRateCardSubscriptionServicingActivated($handler)
    {
        $this->register(
            'v2.billing.rate_card_subscription.servicing_activated',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.billing.rate_card_subscription.servicing_canceled" event.
     *
     * @param callable(Events\V2BillingRateCardSubscriptionServicingCanceledEventNotification, StripeClient): void $handler Handles v2.billing.rate_card_subscription.servicing_canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingRateCardSubscriptionServicingCanceled($handler)
    {
        $this->register(
            'v2.billing.rate_card_subscription.servicing_canceled',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.billing.rate_card_subscription.servicing_paused" event.
     *
     * @param callable(Events\V2BillingRateCardSubscriptionServicingPausedEventNotification, StripeClient): void $handler Handles v2.billing.rate_card_subscription.servicing_paused events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingRateCardSubscriptionServicingPaused($handler)
    {
        $this->register(
            'v2.billing.rate_card_subscription.servicing_paused',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.billing.rate_card_version.created" event.
     *
     * @param callable(Events\V2BillingRateCardVersionCreatedEventNotification, StripeClient): void $handler Handles v2.billing.rate_card_version.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2BillingRateCardVersionCreated($handler)
    {
        $this->register('v2.billing.rate_card_version.created', $handler);
    }

    /**
     * Registers a handler for the "v2.commerce.product_catalog.imports.failed" event.
     *
     * @param callable(Events\V2CommerceProductCatalogImportsFailedEventNotification, StripeClient): void $handler Handles v2.commerce.product_catalog.imports.failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CommerceProductCatalogImportsFailed($handler)
    {
        $this->register('v2.commerce.product_catalog.imports.failed', $handler);
    }

    /**
     * Registers a handler for the "v2.commerce.product_catalog.imports.processing" event.
     *
     * @param callable(Events\V2CommerceProductCatalogImportsProcessingEventNotification, StripeClient): void $handler Handles v2.commerce.product_catalog.imports.processing events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CommerceProductCatalogImportsProcessing($handler)
    {
        $this->register('v2.commerce.product_catalog.imports.processing', $handler);
    }

    /**
     * Registers a handler for the "v2.commerce.product_catalog.imports.succeeded" event.
     *
     * @param callable(Events\V2CommerceProductCatalogImportsSucceededEventNotification, StripeClient): void $handler Handles v2.commerce.product_catalog.imports.succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CommerceProductCatalogImportsSucceeded($handler)
    {
        $this->register('v2.commerce.product_catalog.imports.succeeded', $handler);
    }

    /**
     * Registers a handler for the "v2.commerce.product_catalog.imports.succeeded_with_errors" event.
     *
     * @param callable(Events\V2CommerceProductCatalogImportsSucceededWithErrorsEventNotification, StripeClient): void $handler Handles v2.commerce.product_catalog.imports.succeeded_with_errors events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CommerceProductCatalogImportsSucceededWithErrors(
        $handler
    ) {
        $this->register(
            'v2.commerce.product_catalog.imports.succeeded_with_errors',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.core.account.closed" event.
     *
     * @param callable(Events\V2CoreAccountClosedEventNotification, StripeClient): void $handler Handles v2.core.account.closed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreAccountClosed($handler)
    {
        $this->register('v2.core.account.closed', $handler);
    }

    /**
     * Registers a handler for the "v2.core.account.connected" event.
     *
     * @param callable(Events\V2CoreAccountConnectedEventNotification, StripeClient): void $handler Handles v2.core.account.connected events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreAccountConnected($handler)
    {
        $this->register('v2.core.account.connected', $handler);
    }

    /**
     * Registers a handler for the "v2.core.account.created" event.
     *
     * @param callable(Events\V2CoreAccountCreatedEventNotification, StripeClient): void $handler Handles v2.core.account.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreAccountCreated($handler)
    {
        $this->register('v2.core.account.created', $handler);
    }

    /**
     * Registers a handler for the "v2.core.account.disconnected" event.
     *
     * @param callable(Events\V2CoreAccountDisconnectedEventNotification, StripeClient): void $handler Handles v2.core.account.disconnected events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreAccountDisconnected($handler)
    {
        $this->register('v2.core.account.disconnected', $handler);
    }

    /**
     * Registers a handler for the "v2.core.account.updated" event.
     *
     * @param callable(Events\V2CoreAccountUpdatedEventNotification, StripeClient): void $handler Handles v2.core.account.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreAccountUpdated($handler)
    {
        $this->register('v2.core.account.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.core.account[configuration.card_creator].capability_status_updated" event.
     *
     * @param callable(Events\V2CoreAccountIncludingConfigurationCardCreatorCapabilityStatusUpdatedEventNotification, StripeClient): void $handler Handles v2.core.account[configuration.card_creator].capability_status_updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreAccountIncludingConfigurationCardCreatorCapabilityStatusUpdated(
        $handler
    ) {
        $this->register(
            'v2.core.account[configuration.card_creator].capability_status_updated',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.core.account[configuration.card_creator].updated" event.
     *
     * @param callable(Events\V2CoreAccountIncludingConfigurationCardCreatorUpdatedEventNotification, StripeClient): void $handler Handles v2.core.account[configuration.card_creator].updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreAccountIncludingConfigurationCardCreatorUpdated(
        $handler
    ) {
        $this->register(
            'v2.core.account[configuration.card_creator].updated',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.core.account[configuration.customer].capability_status_updated" event.
     *
     * @param callable(Events\V2CoreAccountIncludingConfigurationCustomerCapabilityStatusUpdatedEventNotification, StripeClient): void $handler Handles v2.core.account[configuration.customer].capability_status_updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreAccountIncludingConfigurationCustomerCapabilityStatusUpdated(
        $handler
    ) {
        $this->register(
            'v2.core.account[configuration.customer].capability_status_updated',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.core.account[configuration.customer].updated" event.
     *
     * @param callable(Events\V2CoreAccountIncludingConfigurationCustomerUpdatedEventNotification, StripeClient): void $handler Handles v2.core.account[configuration.customer].updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreAccountIncludingConfigurationCustomerUpdated(
        $handler
    ) {
        $this->register(
            'v2.core.account[configuration.customer].updated',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.core.account[configuration.merchant].capability_status_updated" event.
     *
     * @param callable(Events\V2CoreAccountIncludingConfigurationMerchantCapabilityStatusUpdatedEventNotification, StripeClient): void $handler Handles v2.core.account[configuration.merchant].capability_status_updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreAccountIncludingConfigurationMerchantCapabilityStatusUpdated(
        $handler
    ) {
        $this->register(
            'v2.core.account[configuration.merchant].capability_status_updated',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.core.account[configuration.merchant].updated" event.
     *
     * @param callable(Events\V2CoreAccountIncludingConfigurationMerchantUpdatedEventNotification, StripeClient): void $handler Handles v2.core.account[configuration.merchant].updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreAccountIncludingConfigurationMerchantUpdated(
        $handler
    ) {
        $this->register(
            'v2.core.account[configuration.merchant].updated',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.core.account[configuration.money_manager].capability_status_updated" event.
     *
     * @param callable(Events\V2CoreAccountIncludingConfigurationMoneyManagerCapabilityStatusUpdatedEventNotification, StripeClient): void $handler Handles v2.core.account[configuration.money_manager].capability_status_updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreAccountIncludingConfigurationMoneyManagerCapabilityStatusUpdated(
        $handler
    ) {
        $this->register(
            'v2.core.account[configuration.money_manager].capability_status_updated',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.core.account[configuration.money_manager].updated" event.
     *
     * @param callable(Events\V2CoreAccountIncludingConfigurationMoneyManagerUpdatedEventNotification, StripeClient): void $handler Handles v2.core.account[configuration.money_manager].updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreAccountIncludingConfigurationMoneyManagerUpdated(
        $handler
    ) {
        $this->register(
            'v2.core.account[configuration.money_manager].updated',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.core.account[configuration.recipient].capability_status_updated" event.
     *
     * @param callable(Events\V2CoreAccountIncludingConfigurationRecipientCapabilityStatusUpdatedEventNotification, StripeClient): void $handler Handles v2.core.account[configuration.recipient].capability_status_updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreAccountIncludingConfigurationRecipientCapabilityStatusUpdated(
        $handler
    ) {
        $this->register(
            'v2.core.account[configuration.recipient].capability_status_updated',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.core.account[configuration.recipient].updated" event.
     *
     * @param callable(Events\V2CoreAccountIncludingConfigurationRecipientUpdatedEventNotification, StripeClient): void $handler Handles v2.core.account[configuration.recipient].updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreAccountIncludingConfigurationRecipientUpdated(
        $handler
    ) {
        $this->register(
            'v2.core.account[configuration.recipient].updated',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.core.account[defaults].updated" event.
     *
     * @param callable(Events\V2CoreAccountIncludingDefaultsUpdatedEventNotification, StripeClient): void $handler Handles v2.core.account[defaults].updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreAccountIncludingDefaultsUpdated($handler)
    {
        $this->register('v2.core.account[defaults].updated', $handler);
    }

    /**
     * Registers a handler for the "v2.core.account[future_requirements].updated" event.
     *
     * @param callable(Events\V2CoreAccountIncludingFutureRequirementsUpdatedEventNotification, StripeClient): void $handler Handles v2.core.account[future_requirements].updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreAccountIncludingFutureRequirementsUpdated($handler)
    {
        $this->register('v2.core.account[future_requirements].updated', $handler);
    }

    /**
     * Registers a handler for the "v2.core.account[identity].updated" event.
     *
     * @param callable(Events\V2CoreAccountIncludingIdentityUpdatedEventNotification, StripeClient): void $handler Handles v2.core.account[identity].updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreAccountIncludingIdentityUpdated($handler)
    {
        $this->register('v2.core.account[identity].updated', $handler);
    }

    /**
     * Registers a handler for the "v2.core.account[requirements].updated" event.
     *
     * @param callable(Events\V2CoreAccountIncludingRequirementsUpdatedEventNotification, StripeClient): void $handler Handles v2.core.account[requirements].updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreAccountIncludingRequirementsUpdated($handler)
    {
        $this->register('v2.core.account[requirements].updated', $handler);
    }

    /**
     * Registers a handler for the "v2.core.account_link.returned" event.
     *
     * @param callable(Events\V2CoreAccountLinkReturnedEventNotification, StripeClient): void $handler Handles v2.core.account_link.returned events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreAccountLinkReturned($handler)
    {
        $this->register('v2.core.account_link.returned', $handler);
    }

    /**
     * Registers a handler for the "v2.core.account_merge.created" event.
     *
     * @param callable(Events\V2CoreAccountMergeCreatedEventNotification, StripeClient): void $handler Handles v2.core.account_merge.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreAccountMergeCreated($handler)
    {
        $this->register('v2.core.account_merge.created', $handler);
    }

    /**
     * Registers a handler for the "v2.core.account_merge.failed" event.
     *
     * @param callable(Events\V2CoreAccountMergeFailedEventNotification, StripeClient): void $handler Handles v2.core.account_merge.failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreAccountMergeFailed($handler)
    {
        $this->register('v2.core.account_merge.failed', $handler);
    }

    /**
     * Registers a handler for the "v2.core.account_merge.pending" event.
     *
     * @param callable(Events\V2CoreAccountMergePendingEventNotification, StripeClient): void $handler Handles v2.core.account_merge.pending events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreAccountMergePending($handler)
    {
        $this->register('v2.core.account_merge.pending', $handler);
    }

    /**
     * Registers a handler for the "v2.core.account_merge.reverted" event.
     *
     * @param callable(Events\V2CoreAccountMergeRevertedEventNotification, StripeClient): void $handler Handles v2.core.account_merge.reverted events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreAccountMergeReverted($handler)
    {
        $this->register('v2.core.account_merge.reverted', $handler);
    }

    /**
     * Registers a handler for the "v2.core.account_merge.succeeded" event.
     *
     * @param callable(Events\V2CoreAccountMergeSucceededEventNotification, StripeClient): void $handler Handles v2.core.account_merge.succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreAccountMergeSucceeded($handler)
    {
        $this->register('v2.core.account_merge.succeeded', $handler);
    }

    /**
     * Registers a handler for the "v2.core.account_merge.updated" event.
     *
     * @param callable(Events\V2CoreAccountMergeUpdatedEventNotification, StripeClient): void $handler Handles v2.core.account_merge.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreAccountMergeUpdated($handler)
    {
        $this->register('v2.core.account_merge.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.core.account_person.created" event.
     *
     * @param callable(Events\V2CoreAccountPersonCreatedEventNotification, StripeClient): void $handler Handles v2.core.account_person.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreAccountPersonCreated($handler)
    {
        $this->register('v2.core.account_person.created', $handler);
    }

    /**
     * Registers a handler for the "v2.core.account_person.deleted" event.
     *
     * @param callable(Events\V2CoreAccountPersonDeletedEventNotification, StripeClient): void $handler Handles v2.core.account_person.deleted events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreAccountPersonDeleted($handler)
    {
        $this->register('v2.core.account_person.deleted', $handler);
    }

    /**
     * Registers a handler for the "v2.core.account_person.updated" event.
     *
     * @param callable(Events\V2CoreAccountPersonUpdatedEventNotification, StripeClient): void $handler Handles v2.core.account_person.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreAccountPersonUpdated($handler)
    {
        $this->register('v2.core.account_person.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.core.account_signals.fraudulent_website_ready" event.
     *
     * @param callable(Events\V2CoreAccountSignalsFraudulentWebsiteReadyEventNotification, StripeClient): void $handler Handles v2.core.account_signals.fraudulent_website_ready events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreAccountSignalsFraudulentWebsiteReady($handler)
    {
        $this->register(
            'v2.core.account_signals.fraudulent_website_ready',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.core.approval_request.approved" event.
     *
     * @param callable(Events\V2CoreApprovalRequestApprovedEventNotification, StripeClient): void $handler Handles v2.core.approval_request.approved events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreApprovalRequestApproved($handler)
    {
        $this->register('v2.core.approval_request.approved', $handler);
    }

    /**
     * Registers a handler for the "v2.core.approval_request.canceled" event.
     *
     * @param callable(Events\V2CoreApprovalRequestCanceledEventNotification, StripeClient): void $handler Handles v2.core.approval_request.canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreApprovalRequestCanceled($handler)
    {
        $this->register('v2.core.approval_request.canceled', $handler);
    }

    /**
     * Registers a handler for the "v2.core.approval_request.created" event.
     *
     * @param callable(Events\V2CoreApprovalRequestCreatedEventNotification, StripeClient): void $handler Handles v2.core.approval_request.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreApprovalRequestCreated($handler)
    {
        $this->register('v2.core.approval_request.created', $handler);
    }

    /**
     * Registers a handler for the "v2.core.approval_request.expired" event.
     *
     * @param callable(Events\V2CoreApprovalRequestExpiredEventNotification, StripeClient): void $handler Handles v2.core.approval_request.expired events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreApprovalRequestExpired($handler)
    {
        $this->register('v2.core.approval_request.expired', $handler);
    }

    /**
     * Registers a handler for the "v2.core.approval_request.failed" event.
     *
     * @param callable(Events\V2CoreApprovalRequestFailedEventNotification, StripeClient): void $handler Handles v2.core.approval_request.failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreApprovalRequestFailed($handler)
    {
        $this->register('v2.core.approval_request.failed', $handler);
    }

    /**
     * Registers a handler for the "v2.core.approval_request.rejected" event.
     *
     * @param callable(Events\V2CoreApprovalRequestRejectedEventNotification, StripeClient): void $handler Handles v2.core.approval_request.rejected events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreApprovalRequestRejected($handler)
    {
        $this->register('v2.core.approval_request.rejected', $handler);
    }

    /**
     * Registers a handler for the "v2.core.approval_request.succeeded" event.
     *
     * @param callable(Events\V2CoreApprovalRequestSucceededEventNotification, StripeClient): void $handler Handles v2.core.approval_request.succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreApprovalRequestSucceeded($handler)
    {
        $this->register('v2.core.approval_request.succeeded', $handler);
    }

    /**
     * Registers a handler for the "v2.core.batch_job.batch_failed" event.
     *
     * @param callable(Events\V2CoreBatchJobBatchFailedEventNotification, StripeClient): void $handler Handles v2.core.batch_job.batch_failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreBatchJobBatchFailed($handler)
    {
        $this->register('v2.core.batch_job.batch_failed', $handler);
    }

    /**
     * Registers a handler for the "v2.core.batch_job.canceled" event.
     *
     * @param callable(Events\V2CoreBatchJobCanceledEventNotification, StripeClient): void $handler Handles v2.core.batch_job.canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreBatchJobCanceled($handler)
    {
        $this->register('v2.core.batch_job.canceled', $handler);
    }

    /**
     * Registers a handler for the "v2.core.batch_job.completed" event.
     *
     * @param callable(Events\V2CoreBatchJobCompletedEventNotification, StripeClient): void $handler Handles v2.core.batch_job.completed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreBatchJobCompleted($handler)
    {
        $this->register('v2.core.batch_job.completed', $handler);
    }

    /**
     * Registers a handler for the "v2.core.batch_job.created" event.
     *
     * @param callable(Events\V2CoreBatchJobCreatedEventNotification, StripeClient): void $handler Handles v2.core.batch_job.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreBatchJobCreated($handler)
    {
        $this->register('v2.core.batch_job.created', $handler);
    }

    /**
     * Registers a handler for the "v2.core.batch_job.ready_for_upload" event.
     *
     * @param callable(Events\V2CoreBatchJobReadyForUploadEventNotification, StripeClient): void $handler Handles v2.core.batch_job.ready_for_upload events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreBatchJobReadyForUpload($handler)
    {
        $this->register('v2.core.batch_job.ready_for_upload', $handler);
    }

    /**
     * Registers a handler for the "v2.core.batch_job.timeout" event.
     *
     * @param callable(Events\V2CoreBatchJobTimeoutEventNotification, StripeClient): void $handler Handles v2.core.batch_job.timeout events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreBatchJobTimeout($handler)
    {
        $this->register('v2.core.batch_job.timeout', $handler);
    }

    /**
     * Registers a handler for the "v2.core.batch_job.updated" event.
     *
     * @param callable(Events\V2CoreBatchJobUpdatedEventNotification, StripeClient): void $handler Handles v2.core.batch_job.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreBatchJobUpdated($handler)
    {
        $this->register('v2.core.batch_job.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.core.batch_job.upload_timeout" event.
     *
     * @param callable(Events\V2CoreBatchJobUploadTimeoutEventNotification, StripeClient): void $handler Handles v2.core.batch_job.upload_timeout events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreBatchJobUploadTimeout($handler)
    {
        $this->register('v2.core.batch_job.upload_timeout', $handler);
    }

    /**
     * Registers a handler for the "v2.core.batch_job.validating" event.
     *
     * @param callable(Events\V2CoreBatchJobValidatingEventNotification, StripeClient): void $handler Handles v2.core.batch_job.validating events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreBatchJobValidating($handler)
    {
        $this->register('v2.core.batch_job.validating', $handler);
    }

    /**
     * Registers a handler for the "v2.core.batch_job.validation_failed" event.
     *
     * @param callable(Events\V2CoreBatchJobValidationFailedEventNotification, StripeClient): void $handler Handles v2.core.batch_job.validation_failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreBatchJobValidationFailed($handler)
    {
        $this->register('v2.core.batch_job.validation_failed', $handler);
    }

    /**
     * Registers a handler for the "v2.core.claimable_sandbox.claimed" event.
     *
     * @param callable(Events\V2CoreClaimableSandboxClaimedEventNotification, StripeClient): void $handler Handles v2.core.claimable_sandbox.claimed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreClaimableSandboxClaimed($handler)
    {
        $this->register('v2.core.claimable_sandbox.claimed', $handler);
    }

    /**
     * Registers a handler for the "v2.core.claimable_sandbox.created" event.
     *
     * @param callable(Events\V2CoreClaimableSandboxCreatedEventNotification, StripeClient): void $handler Handles v2.core.claimable_sandbox.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreClaimableSandboxCreated($handler)
    {
        $this->register('v2.core.claimable_sandbox.created', $handler);
    }

    /**
     * Registers a handler for the "v2.core.claimable_sandbox.expired" event.
     *
     * @param callable(Events\V2CoreClaimableSandboxExpiredEventNotification, StripeClient): void $handler Handles v2.core.claimable_sandbox.expired events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreClaimableSandboxExpired($handler)
    {
        $this->register('v2.core.claimable_sandbox.expired', $handler);
    }

    /**
     * Registers a handler for the "v2.core.claimable_sandbox.expiring" event.
     *
     * @param callable(Events\V2CoreClaimableSandboxExpiringEventNotification, StripeClient): void $handler Handles v2.core.claimable_sandbox.expiring events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreClaimableSandboxExpiring($handler)
    {
        $this->register('v2.core.claimable_sandbox.expiring', $handler);
    }

    /**
     * Registers a handler for the "v2.core.claimable_sandbox.updated" event.
     *
     * @param callable(Events\V2CoreClaimableSandboxUpdatedEventNotification, StripeClient): void $handler Handles v2.core.claimable_sandbox.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreClaimableSandboxUpdated($handler)
    {
        $this->register('v2.core.claimable_sandbox.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.core.event_destination.ping" event.
     *
     * @param callable(Events\V2CoreEventDestinationPingEventNotification, StripeClient): void $handler Handles v2.core.event_destination.ping events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreEventDestinationPing($handler)
    {
        $this->register('v2.core.event_destination.ping', $handler);
    }

    /**
     * Registers a handler for the "v2.core.health.api_error.firing" event.
     *
     * @param callable(Events\V2CoreHealthApiErrorFiringEventNotification, StripeClient): void $handler Handles v2.core.health.api_error.firing events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthApiErrorFiring($handler)
    {
        $this->register('v2.core.health.api_error.firing', $handler);
    }

    /**
     * Registers a handler for the "v2.core.health.api_error.resolved" event.
     *
     * @param callable(Events\V2CoreHealthApiErrorResolvedEventNotification, StripeClient): void $handler Handles v2.core.health.api_error.resolved events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthApiErrorResolved($handler)
    {
        $this->register('v2.core.health.api_error.resolved', $handler);
    }

    /**
     * Registers a handler for the "v2.core.health.api_latency.firing" event.
     *
     * @param callable(Events\V2CoreHealthApiLatencyFiringEventNotification, StripeClient): void $handler Handles v2.core.health.api_latency.firing events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthApiLatencyFiring($handler)
    {
        $this->register('v2.core.health.api_latency.firing', $handler);
    }

    /**
     * Registers a handler for the "v2.core.health.api_latency.resolved" event.
     *
     * @param callable(Events\V2CoreHealthApiLatencyResolvedEventNotification, StripeClient): void $handler Handles v2.core.health.api_latency.resolved events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthApiLatencyResolved($handler)
    {
        $this->register('v2.core.health.api_latency.resolved', $handler);
    }

    /**
     * Registers a handler for the "v2.core.health.authorization_rate_drop.firing" event.
     *
     * @param callable(Events\V2CoreHealthAuthorizationRateDropFiringEventNotification, StripeClient): void $handler Handles v2.core.health.authorization_rate_drop.firing events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthAuthorizationRateDropFiring($handler)
    {
        $this->register('v2.core.health.authorization_rate_drop.firing', $handler);
    }

    /**
     * Registers a handler for the "v2.core.health.authorization_rate_drop.resolved" event.
     *
     * @param callable(Events\V2CoreHealthAuthorizationRateDropResolvedEventNotification, StripeClient): void $handler Handles v2.core.health.authorization_rate_drop.resolved events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthAuthorizationRateDropResolved($handler)
    {
        $this->register(
            'v2.core.health.authorization_rate_drop.resolved',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.core.health.custom_payment_method_adapter_degraded.firing" event.
     *
     * @param callable(Events\V2CoreHealthCustomPaymentMethodAdapterDegradedFiringEventNotification, StripeClient): void $handler Handles v2.core.health.custom_payment_method_adapter_degraded.firing events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthCustomPaymentMethodAdapterDegradedFiring(
        $handler
    ) {
        $this->register(
            'v2.core.health.custom_payment_method_adapter_degraded.firing',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.core.health.custom_payment_method_adapter_degraded.resolved" event.
     *
     * @param callable(Events\V2CoreHealthCustomPaymentMethodAdapterDegradedResolvedEventNotification, StripeClient): void $handler Handles v2.core.health.custom_payment_method_adapter_degraded.resolved events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthCustomPaymentMethodAdapterDegradedResolved(
        $handler
    ) {
        $this->register(
            'v2.core.health.custom_payment_method_adapter_degraded.resolved',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.core.health.elements_error.firing" event.
     *
     * @param callable(Events\V2CoreHealthElementsErrorFiringEventNotification, StripeClient): void $handler Handles v2.core.health.elements_error.firing events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthElementsErrorFiring($handler)
    {
        $this->register('v2.core.health.elements_error.firing', $handler);
    }

    /**
     * Registers a handler for the "v2.core.health.elements_error.resolved" event.
     *
     * @param callable(Events\V2CoreHealthElementsErrorResolvedEventNotification, StripeClient): void $handler Handles v2.core.health.elements_error.resolved events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthElementsErrorResolved($handler)
    {
        $this->register('v2.core.health.elements_error.resolved', $handler);
    }

    /**
     * Registers a handler for the "v2.core.health.event_generation_failure.resolved" event.
     *
     * @param callable(Events\V2CoreHealthEventGenerationFailureResolvedEventNotification, StripeClient): void $handler Handles v2.core.health.event_generation_failure.resolved events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthEventGenerationFailureResolved($handler)
    {
        $this->register(
            'v2.core.health.event_generation_failure.resolved',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.core.health.fraud_rate.increased" event.
     *
     * @param callable(Events\V2CoreHealthFraudRateIncreasedEventNotification, StripeClient): void $handler Handles v2.core.health.fraud_rate.increased events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthFraudRateIncreased($handler)
    {
        $this->register('v2.core.health.fraud_rate.increased', $handler);
    }

    /**
     * Registers a handler for the "v2.core.health.invoice_count_dropped.firing" event.
     *
     * @param callable(Events\V2CoreHealthInvoiceCountDroppedFiringEventNotification, StripeClient): void $handler Handles v2.core.health.invoice_count_dropped.firing events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthInvoiceCountDroppedFiring($handler)
    {
        $this->register('v2.core.health.invoice_count_dropped.firing', $handler);
    }

    /**
     * Registers a handler for the "v2.core.health.invoice_count_dropped.resolved" event.
     *
     * @param callable(Events\V2CoreHealthInvoiceCountDroppedResolvedEventNotification, StripeClient): void $handler Handles v2.core.health.invoice_count_dropped.resolved events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthInvoiceCountDroppedResolved($handler)
    {
        $this->register('v2.core.health.invoice_count_dropped.resolved', $handler);
    }

    /**
     * Registers a handler for the "v2.core.health.issuing_authorization_request_errors.firing" event.
     *
     * @param callable(Events\V2CoreHealthIssuingAuthorizationRequestErrorsFiringEventNotification, StripeClient): void $handler Handles v2.core.health.issuing_authorization_request_errors.firing events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthIssuingAuthorizationRequestErrorsFiring(
        $handler
    ) {
        $this->register(
            'v2.core.health.issuing_authorization_request_errors.firing',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.core.health.issuing_authorization_request_errors.resolved" event.
     *
     * @param callable(Events\V2CoreHealthIssuingAuthorizationRequestErrorsResolvedEventNotification, StripeClient): void $handler Handles v2.core.health.issuing_authorization_request_errors.resolved events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthIssuingAuthorizationRequestErrorsResolved(
        $handler
    ) {
        $this->register(
            'v2.core.health.issuing_authorization_request_errors.resolved',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.core.health.issuing_authorization_request_timeout.firing" event.
     *
     * @param callable(Events\V2CoreHealthIssuingAuthorizationRequestTimeoutFiringEventNotification, StripeClient): void $handler Handles v2.core.health.issuing_authorization_request_timeout.firing events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthIssuingAuthorizationRequestTimeoutFiring(
        $handler
    ) {
        $this->register(
            'v2.core.health.issuing_authorization_request_timeout.firing',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.core.health.issuing_authorization_request_timeout.resolved" event.
     *
     * @param callable(Events\V2CoreHealthIssuingAuthorizationRequestTimeoutResolvedEventNotification, StripeClient): void $handler Handles v2.core.health.issuing_authorization_request_timeout.resolved events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthIssuingAuthorizationRequestTimeoutResolved(
        $handler
    ) {
        $this->register(
            'v2.core.health.issuing_authorization_request_timeout.resolved',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.core.health.meter_event_summaries_delayed.firing" event.
     *
     * @param callable(Events\V2CoreHealthMeterEventSummariesDelayedFiringEventNotification, StripeClient): void $handler Handles v2.core.health.meter_event_summaries_delayed.firing events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthMeterEventSummariesDelayedFiring($handler)
    {
        $this->register(
            'v2.core.health.meter_event_summaries_delayed.firing',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.core.health.meter_event_summaries_delayed.resolved" event.
     *
     * @param callable(Events\V2CoreHealthMeterEventSummariesDelayedResolvedEventNotification, StripeClient): void $handler Handles v2.core.health.meter_event_summaries_delayed.resolved events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthMeterEventSummariesDelayedResolved($handler)
    {
        $this->register(
            'v2.core.health.meter_event_summaries_delayed.resolved',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.core.health.metronome_notification_latency.firing" event.
     *
     * @param callable(Events\V2CoreHealthMetronomeNotificationLatencyFiringEventNotification, StripeClient): void $handler Handles v2.core.health.metronome_notification_latency.firing events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthMetronomeNotificationLatencyFiring($handler)
    {
        $this->register(
            'v2.core.health.metronome_notification_latency.firing',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.core.health.metronome_notification_latency.resolved" event.
     *
     * @param callable(Events\V2CoreHealthMetronomeNotificationLatencyResolvedEventNotification, StripeClient): void $handler Handles v2.core.health.metronome_notification_latency.resolved events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthMetronomeNotificationLatencyResolved($handler)
    {
        $this->register(
            'v2.core.health.metronome_notification_latency.resolved',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.core.health.payment_method_error.firing" event.
     *
     * @param callable(Events\V2CoreHealthPaymentMethodErrorFiringEventNotification, StripeClient): void $handler Handles v2.core.health.payment_method_error.firing events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthPaymentMethodErrorFiring($handler)
    {
        $this->register('v2.core.health.payment_method_error.firing', $handler);
    }

    /**
     * Registers a handler for the "v2.core.health.payment_method_error.resolved" event.
     *
     * @param callable(Events\V2CoreHealthPaymentMethodErrorResolvedEventNotification, StripeClient): void $handler Handles v2.core.health.payment_method_error.resolved events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthPaymentMethodErrorResolved($handler)
    {
        $this->register('v2.core.health.payment_method_error.resolved', $handler);
    }

    /**
     * Registers a handler for the "v2.core.health.payment_method_maintenance_window.rescheduled" event.
     *
     * @param callable(Events\V2CoreHealthPaymentMethodMaintenanceWindowRescheduledEventNotification, StripeClient): void $handler Handles v2.core.health.payment_method_maintenance_window.rescheduled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthPaymentMethodMaintenanceWindowRescheduled(
        $handler
    ) {
        $this->register(
            'v2.core.health.payment_method_maintenance_window.rescheduled',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.core.health.payment_method_maintenance_window.scheduled" event.
     *
     * @param callable(Events\V2CoreHealthPaymentMethodMaintenanceWindowScheduledEventNotification, StripeClient): void $handler Handles v2.core.health.payment_method_maintenance_window.scheduled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthPaymentMethodMaintenanceWindowScheduled(
        $handler
    ) {
        $this->register(
            'v2.core.health.payment_method_maintenance_window.scheduled',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.core.health.sepa_debit_delayed.firing" event.
     *
     * @param callable(Events\V2CoreHealthSepaDebitDelayedFiringEventNotification, StripeClient): void $handler Handles v2.core.health.sepa_debit_delayed.firing events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthSepaDebitDelayedFiring($handler)
    {
        $this->register('v2.core.health.sepa_debit_delayed.firing', $handler);
    }

    /**
     * Registers a handler for the "v2.core.health.sepa_debit_delayed.resolved" event.
     *
     * @param callable(Events\V2CoreHealthSepaDebitDelayedResolvedEventNotification, StripeClient): void $handler Handles v2.core.health.sepa_debit_delayed.resolved events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthSepaDebitDelayedResolved($handler)
    {
        $this->register('v2.core.health.sepa_debit_delayed.resolved', $handler);
    }

    /**
     * Registers a handler for the "v2.core.health.traffic_volume_drop.firing" event.
     *
     * @param callable(Events\V2CoreHealthTrafficVolumeDropFiringEventNotification, StripeClient): void $handler Handles v2.core.health.traffic_volume_drop.firing events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthTrafficVolumeDropFiring($handler)
    {
        $this->register('v2.core.health.traffic_volume_drop.firing', $handler);
    }

    /**
     * Registers a handler for the "v2.core.health.traffic_volume_drop.resolved" event.
     *
     * @param callable(Events\V2CoreHealthTrafficVolumeDropResolvedEventNotification, StripeClient): void $handler Handles v2.core.health.traffic_volume_drop.resolved events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthTrafficVolumeDropResolved($handler)
    {
        $this->register('v2.core.health.traffic_volume_drop.resolved', $handler);
    }

    /**
     * Registers a handler for the "v2.core.health.webhook_latency.firing" event.
     *
     * @param callable(Events\V2CoreHealthWebhookLatencyFiringEventNotification, StripeClient): void $handler Handles v2.core.health.webhook_latency.firing events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthWebhookLatencyFiring($handler)
    {
        $this->register('v2.core.health.webhook_latency.firing', $handler);
    }

    /**
     * Registers a handler for the "v2.core.health.webhook_latency.resolved" event.
     *
     * @param callable(Events\V2CoreHealthWebhookLatencyResolvedEventNotification, StripeClient): void $handler Handles v2.core.health.webhook_latency.resolved events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreHealthWebhookLatencyResolved($handler)
    {
        $this->register('v2.core.health.webhook_latency.resolved', $handler);
    }

    /**
     * Registers a handler for the "v2.core.vault.network_token.activated" event.
     *
     * @param callable(Events\V2CoreVaultNetworkTokenActivatedEventNotification, StripeClient): void $handler Handles v2.core.vault.network_token.activated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreVaultNetworkTokenActivated($handler)
    {
        $this->register('v2.core.vault.network_token.activated', $handler);
    }

    /**
     * Registers a handler for the "v2.core.vault.network_token.authorization_requirements_changed" event.
     *
     * @param callable(Events\V2CoreVaultNetworkTokenAuthorizationRequirementsChangedEventNotification, StripeClient): void $handler Handles v2.core.vault.network_token.authorization_requirements_changed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreVaultNetworkTokenAuthorizationRequirementsChanged(
        $handler
    ) {
        $this->register(
            'v2.core.vault.network_token.authorization_requirements_changed',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.core.vault.network_token.deactivated" event.
     *
     * @param callable(Events\V2CoreVaultNetworkTokenDeactivatedEventNotification, StripeClient): void $handler Handles v2.core.vault.network_token.deactivated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreVaultNetworkTokenDeactivated($handler)
    {
        $this->register('v2.core.vault.network_token.deactivated', $handler);
    }

    /**
     * Registers a handler for the "v2.core.vault.network_token.details_updated" event.
     *
     * @param callable(Events\V2CoreVaultNetworkTokenDetailsUpdatedEventNotification, StripeClient): void $handler Handles v2.core.vault.network_token.details_updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreVaultNetworkTokenDetailsUpdated($handler)
    {
        $this->register('v2.core.vault.network_token.details_updated', $handler);
    }

    /**
     * Registers a handler for the "v2.core.vault.network_token.suspended" event.
     *
     * @param callable(Events\V2CoreVaultNetworkTokenSuspendedEventNotification, StripeClient): void $handler Handles v2.core.vault.network_token.suspended events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreVaultNetworkTokenSuspended($handler)
    {
        $this->register('v2.core.vault.network_token.suspended', $handler);
    }

    /**
     * Registers a handler for the "v2.core.vault.network_token.underlying_card_updated" event.
     *
     * @param callable(Events\V2CoreVaultNetworkTokenUnderlyingCardUpdatedEventNotification, StripeClient): void $handler Handles v2.core.vault.network_token.underlying_card_updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreVaultNetworkTokenUnderlyingCardUpdated($handler)
    {
        $this->register(
            'v2.core.vault.network_token.underlying_card_updated',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.core.vault.outbound_route.created" event.
     *
     * @param callable(Events\V2CoreVaultOutboundRouteCreatedEventNotification, StripeClient): void $handler Handles v2.core.vault.outbound_route.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreVaultOutboundRouteCreated($handler)
    {
        $this->register('v2.core.vault.outbound_route.created', $handler);
    }

    /**
     * Registers a handler for the "v2.core.vault.outbound_route.deleted" event.
     *
     * @param callable(Events\V2CoreVaultOutboundRouteDeletedEventNotification, StripeClient): void $handler Handles v2.core.vault.outbound_route.deleted events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreVaultOutboundRouteDeleted($handler)
    {
        $this->register('v2.core.vault.outbound_route.deleted', $handler);
    }

    /**
     * Registers a handler for the "v2.core.vault.outbound_route.updated" event.
     *
     * @param callable(Events\V2CoreVaultOutboundRouteUpdatedEventNotification, StripeClient): void $handler Handles v2.core.vault.outbound_route.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2CoreVaultOutboundRouteUpdated($handler)
    {
        $this->register('v2.core.vault.outbound_route.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.data.query_run.created" event.
     *
     * @param callable(Events\V2DataQueryRunCreatedEventNotification, StripeClient): void $handler Handles v2.data.query_run.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2DataQueryRunCreated($handler)
    {
        $this->register('v2.data.query_run.created', $handler);
    }

    /**
     * Registers a handler for the "v2.data.query_run.failed" event.
     *
     * @param callable(Events\V2DataQueryRunFailedEventNotification, StripeClient): void $handler Handles v2.data.query_run.failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2DataQueryRunFailed($handler)
    {
        $this->register('v2.data.query_run.failed', $handler);
    }

    /**
     * Registers a handler for the "v2.data.query_run.succeeded" event.
     *
     * @param callable(Events\V2DataQueryRunSucceededEventNotification, StripeClient): void $handler Handles v2.data.query_run.succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2DataQueryRunSucceeded($handler)
    {
        $this->register('v2.data.query_run.succeeded', $handler);
    }

    /**
     * Registers a handler for the "v2.data.query_run.updated" event.
     *
     * @param callable(Events\V2DataQueryRunUpdatedEventNotification, StripeClient): void $handler Handles v2.data.query_run.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2DataQueryRunUpdated($handler)
    {
        $this->register('v2.data.query_run.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.data.report_run.created" event.
     *
     * @param callable(Events\V2DataReportRunCreatedEventNotification, StripeClient): void $handler Handles v2.data.report_run.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2DataReportRunCreated($handler)
    {
        $this->register('v2.data.report_run.created', $handler);
    }

    /**
     * Registers a handler for the "v2.data.report_run.failed" event.
     *
     * @param callable(Events\V2DataReportRunFailedEventNotification, StripeClient): void $handler Handles v2.data.report_run.failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2DataReportRunFailed($handler)
    {
        $this->register('v2.data.report_run.failed', $handler);
    }

    /**
     * Registers a handler for the "v2.data.report_run.succeeded" event.
     *
     * @param callable(Events\V2DataReportRunSucceededEventNotification, StripeClient): void $handler Handles v2.data.report_run.succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2DataReportRunSucceeded($handler)
    {
        $this->register('v2.data.report_run.succeeded', $handler);
    }

    /**
     * Registers a handler for the "v2.data.report_run.updated" event.
     *
     * @param callable(Events\V2DataReportRunUpdatedEventNotification, StripeClient): void $handler Handles v2.data.report_run.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2DataReportRunUpdated($handler)
    {
        $this->register('v2.data.report_run.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.data.reporting.query_run.created" event.
     *
     * @param callable(Events\V2DataReportingQueryRunCreatedEventNotification, StripeClient): void $handler Handles v2.data.reporting.query_run.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2DataReportingQueryRunCreated($handler)
    {
        $this->register('v2.data.reporting.query_run.created', $handler);
    }

    /**
     * Registers a handler for the "v2.data.reporting.query_run.failed" event.
     *
     * @param callable(Events\V2DataReportingQueryRunFailedEventNotification, StripeClient): void $handler Handles v2.data.reporting.query_run.failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2DataReportingQueryRunFailed($handler)
    {
        $this->register('v2.data.reporting.query_run.failed', $handler);
    }

    /**
     * Registers a handler for the "v2.data.reporting.query_run.succeeded" event.
     *
     * @param callable(Events\V2DataReportingQueryRunSucceededEventNotification, StripeClient): void $handler Handles v2.data.reporting.query_run.succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2DataReportingQueryRunSucceeded($handler)
    {
        $this->register('v2.data.reporting.query_run.succeeded', $handler);
    }

    /**
     * Registers a handler for the "v2.data.reporting.query_run.updated" event.
     *
     * @param callable(Events\V2DataReportingQueryRunUpdatedEventNotification, StripeClient): void $handler Handles v2.data.reporting.query_run.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2DataReportingQueryRunUpdated($handler)
    {
        $this->register('v2.data.reporting.query_run.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.extend.extension_run.failed" event.
     *
     * @param callable(Events\V2ExtendExtensionRunFailedEventNotification, StripeClient): void $handler Handles v2.extend.extension_run.failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2ExtendExtensionRunFailed($handler)
    {
        $this->register('v2.extend.extension_run.failed', $handler);
    }

    /**
     * Registers a handler for the "v2.extend.object_definition.created" event.
     *
     * @param callable(Events\V2ExtendObjectDefinitionCreatedEventNotification, StripeClient): void $handler Handles v2.extend.object_definition.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2ExtendObjectDefinitionCreated($handler)
    {
        $this->register('v2.extend.object_definition.created', $handler);
    }

    /**
     * Registers a handler for the "v2.extend.object_definition_version.created" event.
     *
     * @param callable(Events\V2ExtendObjectDefinitionVersionCreatedEventNotification, StripeClient): void $handler Handles v2.extend.object_definition_version.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2ExtendObjectDefinitionVersionCreated($handler)
    {
        $this->register('v2.extend.object_definition_version.created', $handler);
    }

    /**
     * Registers a handler for the "v2.extend.workflow_run.failed" event.
     *
     * @param callable(Events\V2ExtendWorkflowRunFailedEventNotification, StripeClient): void $handler Handles v2.extend.workflow_run.failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2ExtendWorkflowRunFailed($handler)
    {
        $this->register('v2.extend.workflow_run.failed', $handler);
    }

    /**
     * Registers a handler for the "v2.extend.workflow_run.started" event.
     *
     * @param callable(Events\V2ExtendWorkflowRunStartedEventNotification, StripeClient): void $handler Handles v2.extend.workflow_run.started events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2ExtendWorkflowRunStarted($handler)
    {
        $this->register('v2.extend.workflow_run.started', $handler);
    }

    /**
     * Registers a handler for the "v2.extend.workflow_run.succeeded" event.
     *
     * @param callable(Events\V2ExtendWorkflowRunSucceededEventNotification, StripeClient): void $handler Handles v2.extend.workflow_run.succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2ExtendWorkflowRunSucceeded($handler)
    {
        $this->register('v2.extend.workflow_run.succeeded', $handler);
    }

    /**
     * Registers a handler for the "v2.iam.api_key.created" event.
     *
     * @param callable(Events\V2IamApiKeyCreatedEventNotification, StripeClient): void $handler Handles v2.iam.api_key.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2IamApiKeyCreated($handler)
    {
        $this->register('v2.iam.api_key.created', $handler);
    }

    /**
     * Registers a handler for the "v2.iam.api_key.default_secret_revealed" event.
     *
     * @param callable(Events\V2IamApiKeyDefaultSecretRevealedEventNotification, StripeClient): void $handler Handles v2.iam.api_key.default_secret_revealed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2IamApiKeyDefaultSecretRevealed($handler)
    {
        $this->register('v2.iam.api_key.default_secret_revealed', $handler);
    }

    /**
     * Registers a handler for the "v2.iam.api_key.expired" event.
     *
     * @param callable(Events\V2IamApiKeyExpiredEventNotification, StripeClient): void $handler Handles v2.iam.api_key.expired events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2IamApiKeyExpired($handler)
    {
        $this->register('v2.iam.api_key.expired', $handler);
    }

    /**
     * Registers a handler for the "v2.iam.api_key.permissions_updated" event.
     *
     * @param callable(Events\V2IamApiKeyPermissionsUpdatedEventNotification, StripeClient): void $handler Handles v2.iam.api_key.permissions_updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2IamApiKeyPermissionsUpdated($handler)
    {
        $this->register('v2.iam.api_key.permissions_updated', $handler);
    }

    /**
     * Registers a handler for the "v2.iam.api_key.rotated" event.
     *
     * @param callable(Events\V2IamApiKeyRotatedEventNotification, StripeClient): void $handler Handles v2.iam.api_key.rotated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2IamApiKeyRotated($handler)
    {
        $this->register('v2.iam.api_key.rotated', $handler);
    }

    /**
     * Registers a handler for the "v2.iam.api_key.updated" event.
     *
     * @param callable(Events\V2IamApiKeyUpdatedEventNotification, StripeClient): void $handler Handles v2.iam.api_key.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2IamApiKeyUpdated($handler)
    {
        $this->register('v2.iam.api_key.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.iam.stripe_access_grant.approved" event.
     *
     * @param callable(Events\V2IamStripeAccessGrantApprovedEventNotification, StripeClient): void $handler Handles v2.iam.stripe_access_grant.approved events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2IamStripeAccessGrantApproved($handler)
    {
        $this->register('v2.iam.stripe_access_grant.approved', $handler);
    }

    /**
     * Registers a handler for the "v2.iam.stripe_access_grant.canceled" event.
     *
     * @param callable(Events\V2IamStripeAccessGrantCanceledEventNotification, StripeClient): void $handler Handles v2.iam.stripe_access_grant.canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2IamStripeAccessGrantCanceled($handler)
    {
        $this->register('v2.iam.stripe_access_grant.canceled', $handler);
    }

    /**
     * Registers a handler for the "v2.iam.stripe_access_grant.denied" event.
     *
     * @param callable(Events\V2IamStripeAccessGrantDeniedEventNotification, StripeClient): void $handler Handles v2.iam.stripe_access_grant.denied events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2IamStripeAccessGrantDenied($handler)
    {
        $this->register('v2.iam.stripe_access_grant.denied', $handler);
    }

    /**
     * Registers a handler for the "v2.iam.stripe_access_grant.removed" event.
     *
     * @param callable(Events\V2IamStripeAccessGrantRemovedEventNotification, StripeClient): void $handler Handles v2.iam.stripe_access_grant.removed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2IamStripeAccessGrantRemoved($handler)
    {
        $this->register('v2.iam.stripe_access_grant.removed', $handler);
    }

    /**
     * Registers a handler for the "v2.iam.stripe_access_grant.requested" event.
     *
     * @param callable(Events\V2IamStripeAccessGrantRequestedEventNotification, StripeClient): void $handler Handles v2.iam.stripe_access_grant.requested events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2IamStripeAccessGrantRequested($handler)
    {
        $this->register('v2.iam.stripe_access_grant.requested', $handler);
    }

    /**
     * Registers a handler for the "v2.iam.stripe_access_grant.updated" event.
     *
     * @param callable(Events\V2IamStripeAccessGrantUpdatedEventNotification, StripeClient): void $handler Handles v2.iam.stripe_access_grant.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2IamStripeAccessGrantUpdated($handler)
    {
        $this->register('v2.iam.stripe_access_grant.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.adjustment.created" event.
     *
     * @param callable(Events\V2MoneyManagementAdjustmentCreatedEventNotification, StripeClient): void $handler Handles v2.money_management.adjustment.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementAdjustmentCreated($handler)
    {
        $this->register('v2.money_management.adjustment.created', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.debit_dispute.failed" event.
     *
     * @param callable(Events\V2MoneyManagementDebitDisputeFailedEventNotification, StripeClient): void $handler Handles v2.money_management.debit_dispute.failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementDebitDisputeFailed($handler)
    {
        $this->register('v2.money_management.debit_dispute.failed', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.debit_dispute.submitted" event.
     *
     * @param callable(Events\V2MoneyManagementDebitDisputeSubmittedEventNotification, StripeClient): void $handler Handles v2.money_management.debit_dispute.submitted events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementDebitDisputeSubmitted($handler)
    {
        $this->register('v2.money_management.debit_dispute.submitted', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.debit_dispute.succeeded" event.
     *
     * @param callable(Events\V2MoneyManagementDebitDisputeSucceededEventNotification, StripeClient): void $handler Handles v2.money_management.debit_dispute.succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementDebitDisputeSucceeded($handler)
    {
        $this->register('v2.money_management.debit_dispute.succeeded', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.dispute.created" event.
     *
     * @param callable(Events\V2MoneyManagementDisputeCreatedEventNotification, StripeClient): void $handler Handles v2.money_management.dispute.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementDisputeCreated($handler)
    {
        $this->register('v2.money_management.dispute.created', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.dispute.lost" event.
     *
     * @param callable(Events\V2MoneyManagementDisputeLostEventNotification, StripeClient): void $handler Handles v2.money_management.dispute.lost events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementDisputeLost($handler)
    {
        $this->register('v2.money_management.dispute.lost', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.dispute.updated" event.
     *
     * @param callable(Events\V2MoneyManagementDisputeUpdatedEventNotification, StripeClient): void $handler Handles v2.money_management.dispute.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementDisputeUpdated($handler)
    {
        $this->register('v2.money_management.dispute.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.dispute.won" event.
     *
     * @param callable(Events\V2MoneyManagementDisputeWonEventNotification, StripeClient): void $handler Handles v2.money_management.dispute.won events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementDisputeWon($handler)
    {
        $this->register('v2.money_management.dispute.won', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.dispute_adjustment.created" event.
     *
     * @param callable(Events\V2MoneyManagementDisputeAdjustmentCreatedEventNotification, StripeClient): void $handler Handles v2.money_management.dispute_adjustment.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementDisputeAdjustmentCreated($handler)
    {
        $this->register('v2.money_management.dispute_adjustment.created', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.earned_credit.succeeded" event.
     *
     * @param callable(Events\V2MoneyManagementEarnedCreditSucceededEventNotification, StripeClient): void $handler Handles v2.money_management.earned_credit.succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementEarnedCreditSucceeded($handler)
    {
        $this->register('v2.money_management.earned_credit.succeeded', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.financial_account.created" event.
     *
     * @param callable(Events\V2MoneyManagementFinancialAccountCreatedEventNotification, StripeClient): void $handler Handles v2.money_management.financial_account.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementFinancialAccountCreated($handler)
    {
        $this->register('v2.money_management.financial_account.created', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.financial_account.updated" event.
     *
     * @param callable(Events\V2MoneyManagementFinancialAccountUpdatedEventNotification, StripeClient): void $handler Handles v2.money_management.financial_account.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementFinancialAccountUpdated($handler)
    {
        $this->register('v2.money_management.financial_account.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.financial_account.wallet_export.completed" event.
     *
     * @param callable(Events\V2MoneyManagementFinancialAccountWalletExportCompletedEventNotification, StripeClient): void $handler Handles v2.money_management.financial_account.wallet_export.completed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementFinancialAccountWalletExportCompleted(
        $handler
    ) {
        $this->register(
            'v2.money_management.financial_account.wallet_export.completed',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.financial_account.wallet_export.pending" event.
     *
     * @param callable(Events\V2MoneyManagementFinancialAccountWalletExportPendingEventNotification, StripeClient): void $handler Handles v2.money_management.financial_account.wallet_export.pending events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementFinancialAccountWalletExportPending(
        $handler
    ) {
        $this->register(
            'v2.money_management.financial_account.wallet_export.pending',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.financial_account.wallet_export.ready" event.
     *
     * @param callable(Events\V2MoneyManagementFinancialAccountWalletExportReadyEventNotification, StripeClient): void $handler Handles v2.money_management.financial_account.wallet_export.ready events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementFinancialAccountWalletExportReady(
        $handler
    ) {
        $this->register(
            'v2.money_management.financial_account.wallet_export.ready',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.financial_account_statement.created" event.
     *
     * @param callable(Events\V2MoneyManagementFinancialAccountStatementCreatedEventNotification, StripeClient): void $handler Handles v2.money_management.financial_account_statement.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementFinancialAccountStatementCreated($handler)
    {
        $this->register(
            'v2.money_management.financial_account_statement.created',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.financial_account_statement.restated" event.
     *
     * @param callable(Events\V2MoneyManagementFinancialAccountStatementRestatedEventNotification, StripeClient): void $handler Handles v2.money_management.financial_account_statement.restated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementFinancialAccountStatementRestated(
        $handler
    ) {
        $this->register(
            'v2.money_management.financial_account_statement.restated',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.financial_address.activated" event.
     *
     * @param callable(Events\V2MoneyManagementFinancialAddressActivatedEventNotification, StripeClient): void $handler Handles v2.money_management.financial_address.activated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementFinancialAddressActivated($handler)
    {
        $this->register(
            'v2.money_management.financial_address.activated',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.financial_address.failed" event.
     *
     * @param callable(Events\V2MoneyManagementFinancialAddressFailedEventNotification, StripeClient): void $handler Handles v2.money_management.financial_address.failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementFinancialAddressFailed($handler)
    {
        $this->register('v2.money_management.financial_address.failed', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.funding_intent.canceled" event.
     *
     * @param callable(Events\V2MoneyManagementFundingIntentCanceledEventNotification, StripeClient): void $handler Handles v2.money_management.funding_intent.canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementFundingIntentCanceled($handler)
    {
        $this->register('v2.money_management.funding_intent.canceled', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.funding_intent.created" event.
     *
     * @param callable(Events\V2MoneyManagementFundingIntentCreatedEventNotification, StripeClient): void $handler Handles v2.money_management.funding_intent.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementFundingIntentCreated($handler)
    {
        $this->register('v2.money_management.funding_intent.created', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.funding_intent.processing" event.
     *
     * @param callable(Events\V2MoneyManagementFundingIntentProcessingEventNotification, StripeClient): void $handler Handles v2.money_management.funding_intent.processing events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementFundingIntentProcessing($handler)
    {
        $this->register('v2.money_management.funding_intent.processing', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.funding_intent.requires_action" event.
     *
     * @param callable(Events\V2MoneyManagementFundingIntentRequiresActionEventNotification, StripeClient): void $handler Handles v2.money_management.funding_intent.requires_action events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementFundingIntentRequiresAction($handler)
    {
        $this->register(
            'v2.money_management.funding_intent.requires_action',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.funding_intent.requires_confirmation" event.
     *
     * @param callable(Events\V2MoneyManagementFundingIntentRequiresConfirmationEventNotification, StripeClient): void $handler Handles v2.money_management.funding_intent.requires_confirmation events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementFundingIntentRequiresConfirmation(
        $handler
    ) {
        $this->register(
            'v2.money_management.funding_intent.requires_confirmation',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.funding_intent.succeeded" event.
     *
     * @param callable(Events\V2MoneyManagementFundingIntentSucceededEventNotification, StripeClient): void $handler Handles v2.money_management.funding_intent.succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementFundingIntentSucceeded($handler)
    {
        $this->register('v2.money_management.funding_intent.succeeded', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.funding_intent.updated" event.
     *
     * @param callable(Events\V2MoneyManagementFundingIntentUpdatedEventNotification, StripeClient): void $handler Handles v2.money_management.funding_intent.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementFundingIntentUpdated($handler)
    {
        $this->register('v2.money_management.funding_intent.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.funding_intent.validating" event.
     *
     * @param callable(Events\V2MoneyManagementFundingIntentValidatingEventNotification, StripeClient): void $handler Handles v2.money_management.funding_intent.validating events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementFundingIntentValidating($handler)
    {
        $this->register('v2.money_management.funding_intent.validating', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.inbound_funding.available" event.
     *
     * @param callable(Events\V2MoneyManagementInboundFundingAvailableEventNotification, StripeClient): void $handler Handles v2.money_management.inbound_funding.available events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementInboundFundingAvailable($handler)
    {
        $this->register('v2.money_management.inbound_funding.available', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.inbound_funding.check_failed" event.
     *
     * @param callable(Events\V2MoneyManagementInboundFundingCheckFailedEventNotification, StripeClient): void $handler Handles v2.money_management.inbound_funding.check_failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementInboundFundingCheckFailed($handler)
    {
        $this->register(
            'v2.money_management.inbound_funding.check_failed',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.inbound_funding.check_processing" event.
     *
     * @param callable(Events\V2MoneyManagementInboundFundingCheckProcessingEventNotification, StripeClient): void $handler Handles v2.money_management.inbound_funding.check_processing events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementInboundFundingCheckProcessing($handler)
    {
        $this->register(
            'v2.money_management.inbound_funding.check_processing',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.inbound_funding.check_queued" event.
     *
     * @param callable(Events\V2MoneyManagementInboundFundingCheckQueuedEventNotification, StripeClient): void $handler Handles v2.money_management.inbound_funding.check_queued events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementInboundFundingCheckQueued($handler)
    {
        $this->register(
            'v2.money_management.inbound_funding.check_queued',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.inbound_funding.check_returned" event.
     *
     * @param callable(Events\V2MoneyManagementInboundFundingCheckReturnedEventNotification, StripeClient): void $handler Handles v2.money_management.inbound_funding.check_returned events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementInboundFundingCheckReturned($handler)
    {
        $this->register(
            'v2.money_management.inbound_funding.check_returned',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.inbound_funding.check_succeeded" event.
     *
     * @param callable(Events\V2MoneyManagementInboundFundingCheckSucceededEventNotification, StripeClient): void $handler Handles v2.money_management.inbound_funding.check_succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementInboundFundingCheckSucceeded($handler)
    {
        $this->register(
            'v2.money_management.inbound_funding.check_succeeded',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.inbound_funding.created" event.
     *
     * @param callable(Events\V2MoneyManagementInboundFundingCreatedEventNotification, StripeClient): void $handler Handles v2.money_management.inbound_funding.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementInboundFundingCreated($handler)
    {
        $this->register('v2.money_management.inbound_funding.created', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.inbound_funding.updated" event.
     *
     * @param callable(Events\V2MoneyManagementInboundFundingUpdatedEventNotification, StripeClient): void $handler Handles v2.money_management.inbound_funding.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementInboundFundingUpdated($handler)
    {
        $this->register('v2.money_management.inbound_funding.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.inbound_transfer.available" event.
     *
     * @param callable(Events\V2MoneyManagementInboundTransferAvailableEventNotification, StripeClient): void $handler Handles v2.money_management.inbound_transfer.available events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementInboundTransferAvailable($handler)
    {
        $this->register('v2.money_management.inbound_transfer.available', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.inbound_transfer.bank_debit_failed" event.
     *
     * @param callable(Events\V2MoneyManagementInboundTransferBankDebitFailedEventNotification, StripeClient): void $handler Handles v2.money_management.inbound_transfer.bank_debit_failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementInboundTransferBankDebitFailed($handler)
    {
        $this->register(
            'v2.money_management.inbound_transfer.bank_debit_failed',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.inbound_transfer.bank_debit_processing" event.
     *
     * @param callable(Events\V2MoneyManagementInboundTransferBankDebitProcessingEventNotification, StripeClient): void $handler Handles v2.money_management.inbound_transfer.bank_debit_processing events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementInboundTransferBankDebitProcessing(
        $handler
    ) {
        $this->register(
            'v2.money_management.inbound_transfer.bank_debit_processing',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.inbound_transfer.bank_debit_queued" event.
     *
     * @param callable(Events\V2MoneyManagementInboundTransferBankDebitQueuedEventNotification, StripeClient): void $handler Handles v2.money_management.inbound_transfer.bank_debit_queued events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementInboundTransferBankDebitQueued($handler)
    {
        $this->register(
            'v2.money_management.inbound_transfer.bank_debit_queued',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.inbound_transfer.bank_debit_returned" event.
     *
     * @param callable(Events\V2MoneyManagementInboundTransferBankDebitReturnedEventNotification, StripeClient): void $handler Handles v2.money_management.inbound_transfer.bank_debit_returned events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementInboundTransferBankDebitReturned($handler)
    {
        $this->register(
            'v2.money_management.inbound_transfer.bank_debit_returned',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.inbound_transfer.bank_debit_succeeded" event.
     *
     * @param callable(Events\V2MoneyManagementInboundTransferBankDebitSucceededEventNotification, StripeClient): void $handler Handles v2.money_management.inbound_transfer.bank_debit_succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementInboundTransferBankDebitSucceeded(
        $handler
    ) {
        $this->register(
            'v2.money_management.inbound_transfer.bank_debit_succeeded',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.inbound_transfer_mandate.activated" event.
     *
     * @param callable(Events\V2MoneyManagementInboundTransferMandateActivatedEventNotification, StripeClient): void $handler Handles v2.money_management.inbound_transfer_mandate.activated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementInboundTransferMandateActivated($handler)
    {
        $this->register(
            'v2.money_management.inbound_transfer_mandate.activated',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.inbound_transfer_mandate.created" event.
     *
     * @param callable(Events\V2MoneyManagementInboundTransferMandateCreatedEventNotification, StripeClient): void $handler Handles v2.money_management.inbound_transfer_mandate.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementInboundTransferMandateCreated($handler)
    {
        $this->register(
            'v2.money_management.inbound_transfer_mandate.created',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.inbound_transfer_mandate.expired" event.
     *
     * @param callable(Events\V2MoneyManagementInboundTransferMandateExpiredEventNotification, StripeClient): void $handler Handles v2.money_management.inbound_transfer_mandate.expired events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementInboundTransferMandateExpired($handler)
    {
        $this->register(
            'v2.money_management.inbound_transfer_mandate.expired',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.inbound_transfer_mandate.refused" event.
     *
     * @param callable(Events\V2MoneyManagementInboundTransferMandateRefusedEventNotification, StripeClient): void $handler Handles v2.money_management.inbound_transfer_mandate.refused events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementInboundTransferMandateRefused($handler)
    {
        $this->register(
            'v2.money_management.inbound_transfer_mandate.refused',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.inbound_transfer_mandate.revoked" event.
     *
     * @param callable(Events\V2MoneyManagementInboundTransferMandateRevokedEventNotification, StripeClient): void $handler Handles v2.money_management.inbound_transfer_mandate.revoked events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementInboundTransferMandateRevoked($handler)
    {
        $this->register(
            'v2.money_management.inbound_transfer_mandate.revoked',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.outbound_payment.canceled" event.
     *
     * @param callable(Events\V2MoneyManagementOutboundPaymentCanceledEventNotification, StripeClient): void $handler Handles v2.money_management.outbound_payment.canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementOutboundPaymentCanceled($handler)
    {
        $this->register('v2.money_management.outbound_payment.canceled', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.outbound_payment.created" event.
     *
     * @param callable(Events\V2MoneyManagementOutboundPaymentCreatedEventNotification, StripeClient): void $handler Handles v2.money_management.outbound_payment.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementOutboundPaymentCreated($handler)
    {
        $this->register('v2.money_management.outbound_payment.created', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.outbound_payment.failed" event.
     *
     * @param callable(Events\V2MoneyManagementOutboundPaymentFailedEventNotification, StripeClient): void $handler Handles v2.money_management.outbound_payment.failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementOutboundPaymentFailed($handler)
    {
        $this->register('v2.money_management.outbound_payment.failed', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.outbound_payment.posted" event.
     *
     * @param callable(Events\V2MoneyManagementOutboundPaymentPostedEventNotification, StripeClient): void $handler Handles v2.money_management.outbound_payment.posted events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementOutboundPaymentPosted($handler)
    {
        $this->register('v2.money_management.outbound_payment.posted', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.outbound_payment.returned" event.
     *
     * @param callable(Events\V2MoneyManagementOutboundPaymentReturnedEventNotification, StripeClient): void $handler Handles v2.money_management.outbound_payment.returned events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementOutboundPaymentReturned($handler)
    {
        $this->register('v2.money_management.outbound_payment.returned', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.outbound_payment.under_review" event.
     *
     * @param callable(Events\V2MoneyManagementOutboundPaymentUnderReviewEventNotification, StripeClient): void $handler Handles v2.money_management.outbound_payment.under_review events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementOutboundPaymentUnderReview($handler)
    {
        $this->register(
            'v2.money_management.outbound_payment.under_review',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.outbound_payment.updated" event.
     *
     * @param callable(Events\V2MoneyManagementOutboundPaymentUpdatedEventNotification, StripeClient): void $handler Handles v2.money_management.outbound_payment.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementOutboundPaymentUpdated($handler)
    {
        $this->register('v2.money_management.outbound_payment.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.outbound_transfer.canceled" event.
     *
     * @param callable(Events\V2MoneyManagementOutboundTransferCanceledEventNotification, StripeClient): void $handler Handles v2.money_management.outbound_transfer.canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementOutboundTransferCanceled($handler)
    {
        $this->register('v2.money_management.outbound_transfer.canceled', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.outbound_transfer.created" event.
     *
     * @param callable(Events\V2MoneyManagementOutboundTransferCreatedEventNotification, StripeClient): void $handler Handles v2.money_management.outbound_transfer.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementOutboundTransferCreated($handler)
    {
        $this->register('v2.money_management.outbound_transfer.created', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.outbound_transfer.failed" event.
     *
     * @param callable(Events\V2MoneyManagementOutboundTransferFailedEventNotification, StripeClient): void $handler Handles v2.money_management.outbound_transfer.failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementOutboundTransferFailed($handler)
    {
        $this->register('v2.money_management.outbound_transfer.failed', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.outbound_transfer.posted" event.
     *
     * @param callable(Events\V2MoneyManagementOutboundTransferPostedEventNotification, StripeClient): void $handler Handles v2.money_management.outbound_transfer.posted events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementOutboundTransferPosted($handler)
    {
        $this->register('v2.money_management.outbound_transfer.posted', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.outbound_transfer.returned" event.
     *
     * @param callable(Events\V2MoneyManagementOutboundTransferReturnedEventNotification, StripeClient): void $handler Handles v2.money_management.outbound_transfer.returned events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementOutboundTransferReturned($handler)
    {
        $this->register('v2.money_management.outbound_transfer.returned', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.outbound_transfer.under_review" event.
     *
     * @param callable(Events\V2MoneyManagementOutboundTransferUnderReviewEventNotification, StripeClient): void $handler Handles v2.money_management.outbound_transfer.under_review events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementOutboundTransferUnderReview($handler)
    {
        $this->register(
            'v2.money_management.outbound_transfer.under_review',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.outbound_transfer.updated" event.
     *
     * @param callable(Events\V2MoneyManagementOutboundTransferUpdatedEventNotification, StripeClient): void $handler Handles v2.money_management.outbound_transfer.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementOutboundTransferUpdated($handler)
    {
        $this->register('v2.money_management.outbound_transfer.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.payout_intent.canceled" event.
     *
     * @param callable(Events\V2MoneyManagementPayoutIntentCanceledEventNotification, StripeClient): void $handler Handles v2.money_management.payout_intent.canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementPayoutIntentCanceled($handler)
    {
        $this->register('v2.money_management.payout_intent.canceled', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.payout_intent.created" event.
     *
     * @param callable(Events\V2MoneyManagementPayoutIntentCreatedEventNotification, StripeClient): void $handler Handles v2.money_management.payout_intent.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementPayoutIntentCreated($handler)
    {
        $this->register('v2.money_management.payout_intent.created', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.payout_intent.pending" event.
     *
     * @param callable(Events\V2MoneyManagementPayoutIntentPendingEventNotification, StripeClient): void $handler Handles v2.money_management.payout_intent.pending events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementPayoutIntentPending($handler)
    {
        $this->register('v2.money_management.payout_intent.pending', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.payout_intent.posted" event.
     *
     * @param callable(Events\V2MoneyManagementPayoutIntentPostedEventNotification, StripeClient): void $handler Handles v2.money_management.payout_intent.posted events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementPayoutIntentPosted($handler)
    {
        $this->register('v2.money_management.payout_intent.posted', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.payout_intent.processing" event.
     *
     * @param callable(Events\V2MoneyManagementPayoutIntentProcessingEventNotification, StripeClient): void $handler Handles v2.money_management.payout_intent.processing events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementPayoutIntentProcessing($handler)
    {
        $this->register('v2.money_management.payout_intent.processing', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.payout_intent.requires_action" event.
     *
     * @param callable(Events\V2MoneyManagementPayoutIntentRequiresActionEventNotification, StripeClient): void $handler Handles v2.money_management.payout_intent.requires_action events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementPayoutIntentRequiresAction($handler)
    {
        $this->register(
            'v2.money_management.payout_intent.requires_action',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.payout_intent.updated" event.
     *
     * @param callable(Events\V2MoneyManagementPayoutIntentUpdatedEventNotification, StripeClient): void $handler Handles v2.money_management.payout_intent.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementPayoutIntentUpdated($handler)
    {
        $this->register('v2.money_management.payout_intent.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.payout_method.created" event.
     *
     * @param callable(Events\V2MoneyManagementPayoutMethodCreatedEventNotification, StripeClient): void $handler Handles v2.money_management.payout_method.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementPayoutMethodCreated($handler)
    {
        $this->register('v2.money_management.payout_method.created', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.payout_method.updated" event.
     *
     * @param callable(Events\V2MoneyManagementPayoutMethodUpdatedEventNotification, StripeClient): void $handler Handles v2.money_management.payout_method.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementPayoutMethodUpdated($handler)
    {
        $this->register('v2.money_management.payout_method.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.received_credit.available" event.
     *
     * @param callable(Events\V2MoneyManagementReceivedCreditAvailableEventNotification, StripeClient): void $handler Handles v2.money_management.received_credit.available events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementReceivedCreditAvailable($handler)
    {
        $this->register('v2.money_management.received_credit.available', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.received_credit.failed" event.
     *
     * @param callable(Events\V2MoneyManagementReceivedCreditFailedEventNotification, StripeClient): void $handler Handles v2.money_management.received_credit.failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementReceivedCreditFailed($handler)
    {
        $this->register('v2.money_management.received_credit.failed', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.received_credit.returned" event.
     *
     * @param callable(Events\V2MoneyManagementReceivedCreditReturnedEventNotification, StripeClient): void $handler Handles v2.money_management.received_credit.returned events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementReceivedCreditReturned($handler)
    {
        $this->register('v2.money_management.received_credit.returned', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.received_credit.succeeded" event.
     *
     * @param callable(Events\V2MoneyManagementReceivedCreditSucceededEventNotification, StripeClient): void $handler Handles v2.money_management.received_credit.succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementReceivedCreditSucceeded($handler)
    {
        $this->register('v2.money_management.received_credit.succeeded', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.received_debit.canceled" event.
     *
     * @param callable(Events\V2MoneyManagementReceivedDebitCanceledEventNotification, StripeClient): void $handler Handles v2.money_management.received_debit.canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementReceivedDebitCanceled($handler)
    {
        $this->register('v2.money_management.received_debit.canceled', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.received_debit.created" event.
     *
     * @param callable(Events\V2MoneyManagementReceivedDebitCreatedEventNotification, StripeClient): void $handler Handles v2.money_management.received_debit.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementReceivedDebitCreated($handler)
    {
        $this->register('v2.money_management.received_debit.created', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.received_debit.failed" event.
     *
     * @param callable(Events\V2MoneyManagementReceivedDebitFailedEventNotification, StripeClient): void $handler Handles v2.money_management.received_debit.failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementReceivedDebitFailed($handler)
    {
        $this->register('v2.money_management.received_debit.failed', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.received_debit.pending" event.
     *
     * @param callable(Events\V2MoneyManagementReceivedDebitPendingEventNotification, StripeClient): void $handler Handles v2.money_management.received_debit.pending events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementReceivedDebitPending($handler)
    {
        $this->register('v2.money_management.received_debit.pending', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.received_debit.scheduled" event.
     *
     * @param callable(Events\V2MoneyManagementReceivedDebitScheduledEventNotification, StripeClient): void $handler Handles v2.money_management.received_debit.scheduled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementReceivedDebitScheduled($handler)
    {
        $this->register('v2.money_management.received_debit.scheduled', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.received_debit.succeeded" event.
     *
     * @param callable(Events\V2MoneyManagementReceivedDebitSucceededEventNotification, StripeClient): void $handler Handles v2.money_management.received_debit.succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementReceivedDebitSucceeded($handler)
    {
        $this->register('v2.money_management.received_debit.succeeded', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.received_debit.updated" event.
     *
     * @param callable(Events\V2MoneyManagementReceivedDebitUpdatedEventNotification, StripeClient): void $handler Handles v2.money_management.received_debit.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementReceivedDebitUpdated($handler)
    {
        $this->register('v2.money_management.received_debit.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.received_debit_mandate.canceled" event.
     *
     * @param callable(Events\V2MoneyManagementReceivedDebitMandateCanceledEventNotification, StripeClient): void $handler Handles v2.money_management.received_debit_mandate.canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementReceivedDebitMandateCanceled($handler)
    {
        $this->register(
            'v2.money_management.received_debit_mandate.canceled',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.received_debit_mandate.created" event.
     *
     * @param callable(Events\V2MoneyManagementReceivedDebitMandateCreatedEventNotification, StripeClient): void $handler Handles v2.money_management.received_debit_mandate.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementReceivedDebitMandateCreated($handler)
    {
        $this->register(
            'v2.money_management.received_debit_mandate.created',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.received_debit_mandate.expired" event.
     *
     * @param callable(Events\V2MoneyManagementReceivedDebitMandateExpiredEventNotification, StripeClient): void $handler Handles v2.money_management.received_debit_mandate.expired events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementReceivedDebitMandateExpired($handler)
    {
        $this->register(
            'v2.money_management.received_debit_mandate.expired',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.received_debit_mandate.pending_cancellation" event.
     *
     * @param callable(Events\V2MoneyManagementReceivedDebitMandatePendingCancellationEventNotification, StripeClient): void $handler Handles v2.money_management.received_debit_mandate.pending_cancellation events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementReceivedDebitMandatePendingCancellation(
        $handler
    ) {
        $this->register(
            'v2.money_management.received_debit_mandate.pending_cancellation',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.received_debit_mandate.updated" event.
     *
     * @param callable(Events\V2MoneyManagementReceivedDebitMandateUpdatedEventNotification, StripeClient): void $handler Handles v2.money_management.received_debit_mandate.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementReceivedDebitMandateUpdated($handler)
    {
        $this->register(
            'v2.money_management.received_debit_mandate.updated',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.recipient_verification.created" event.
     *
     * @param callable(Events\V2MoneyManagementRecipientVerificationCreatedEventNotification, StripeClient): void $handler Handles v2.money_management.recipient_verification.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementRecipientVerificationCreated($handler)
    {
        $this->register(
            'v2.money_management.recipient_verification.created',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.recipient_verification.updated" event.
     *
     * @param callable(Events\V2MoneyManagementRecipientVerificationUpdatedEventNotification, StripeClient): void $handler Handles v2.money_management.recipient_verification.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementRecipientVerificationUpdated($handler)
    {
        $this->register(
            'v2.money_management.recipient_verification.updated',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.reward_program.reward_earned" event.
     *
     * @param callable(Events\V2MoneyManagementRewardProgramRewardEarnedEventNotification, StripeClient): void $handler Handles v2.money_management.reward_program.reward_earned events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementRewardProgramRewardEarned($handler)
    {
        $this->register(
            'v2.money_management.reward_program.reward_earned',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.reward_program.reward_reversed" event.
     *
     * @param callable(Events\V2MoneyManagementRewardProgramRewardReversedEventNotification, StripeClient): void $handler Handles v2.money_management.reward_program.reward_reversed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementRewardProgramRewardReversed($handler)
    {
        $this->register(
            'v2.money_management.reward_program.reward_reversed',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.spending_mandate.canceled" event.
     *
     * @param callable(Events\V2MoneyManagementSpendingMandateCanceledEventNotification, StripeClient): void $handler Handles v2.money_management.spending_mandate.canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementSpendingMandateCanceled($handler)
    {
        $this->register('v2.money_management.spending_mandate.canceled', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.spending_mandate.created" event.
     *
     * @param callable(Events\V2MoneyManagementSpendingMandateCreatedEventNotification, StripeClient): void $handler Handles v2.money_management.spending_mandate.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementSpendingMandateCreated($handler)
    {
        $this->register('v2.money_management.spending_mandate.created', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.spending_mandate.expired" event.
     *
     * @param callable(Events\V2MoneyManagementSpendingMandateExpiredEventNotification, StripeClient): void $handler Handles v2.money_management.spending_mandate.expired events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementSpendingMandateExpired($handler)
    {
        $this->register('v2.money_management.spending_mandate.expired', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.spending_mandate.pending_cancellation" event.
     *
     * @param callable(Events\V2MoneyManagementSpendingMandatePendingCancellationEventNotification, StripeClient): void $handler Handles v2.money_management.spending_mandate.pending_cancellation events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementSpendingMandatePendingCancellation(
        $handler
    ) {
        $this->register(
            'v2.money_management.spending_mandate.pending_cancellation',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.money_management.spending_mandate.updated" event.
     *
     * @param callable(Events\V2MoneyManagementSpendingMandateUpdatedEventNotification, StripeClient): void $handler Handles v2.money_management.spending_mandate.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementSpendingMandateUpdated($handler)
    {
        $this->register('v2.money_management.spending_mandate.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.transaction.created" event.
     *
     * @param callable(Events\V2MoneyManagementTransactionCreatedEventNotification, StripeClient): void $handler Handles v2.money_management.transaction.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementTransactionCreated($handler)
    {
        $this->register('v2.money_management.transaction.created', $handler);
    }

    /**
     * Registers a handler for the "v2.money_management.transaction.updated" event.
     *
     * @param callable(Events\V2MoneyManagementTransactionUpdatedEventNotification, StripeClient): void $handler Handles v2.money_management.transaction.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2MoneyManagementTransactionUpdated($handler)
    {
        $this->register('v2.money_management.transaction.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.orchestrated_commerce.agreement.confirmed" event.
     *
     * @param callable(Events\V2OrchestratedCommerceAgreementConfirmedEventNotification, StripeClient): void $handler Handles v2.orchestrated_commerce.agreement.confirmed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2OrchestratedCommerceAgreementConfirmed($handler)
    {
        $this->register('v2.orchestrated_commerce.agreement.confirmed', $handler);
    }

    /**
     * Registers a handler for the "v2.orchestrated_commerce.agreement.created" event.
     *
     * @param callable(Events\V2OrchestratedCommerceAgreementCreatedEventNotification, StripeClient): void $handler Handles v2.orchestrated_commerce.agreement.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2OrchestratedCommerceAgreementCreated($handler)
    {
        $this->register('v2.orchestrated_commerce.agreement.created', $handler);
    }

    /**
     * Registers a handler for the "v2.orchestrated_commerce.agreement.partially_confirmed" event.
     *
     * @param callable(Events\V2OrchestratedCommerceAgreementPartiallyConfirmedEventNotification, StripeClient): void $handler Handles v2.orchestrated_commerce.agreement.partially_confirmed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2OrchestratedCommerceAgreementPartiallyConfirmed($handler)
    {
        $this->register(
            'v2.orchestrated_commerce.agreement.partially_confirmed',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.orchestrated_commerce.agreement.terminated" event.
     *
     * @param callable(Events\V2OrchestratedCommerceAgreementTerminatedEventNotification, StripeClient): void $handler Handles v2.orchestrated_commerce.agreement.terminated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2OrchestratedCommerceAgreementTerminated($handler)
    {
        $this->register('v2.orchestrated_commerce.agreement.terminated', $handler);
    }

    /**
     * Registers a handler for the "v2.payments.off_session_payment.attempt_failed" event.
     *
     * @param callable(Events\V2PaymentsOffSessionPaymentAttemptFailedEventNotification, StripeClient): void $handler Handles v2.payments.off_session_payment.attempt_failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2PaymentsOffSessionPaymentAttemptFailed($handler)
    {
        $this->register('v2.payments.off_session_payment.attempt_failed', $handler);
    }

    /**
     * Registers a handler for the "v2.payments.off_session_payment.attempt_started" event.
     *
     * @param callable(Events\V2PaymentsOffSessionPaymentAttemptStartedEventNotification, StripeClient): void $handler Handles v2.payments.off_session_payment.attempt_started events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2PaymentsOffSessionPaymentAttemptStarted($handler)
    {
        $this->register(
            'v2.payments.off_session_payment.attempt_started',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.payments.off_session_payment.canceled" event.
     *
     * @param callable(Events\V2PaymentsOffSessionPaymentCanceledEventNotification, StripeClient): void $handler Handles v2.payments.off_session_payment.canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2PaymentsOffSessionPaymentCanceled($handler)
    {
        $this->register('v2.payments.off_session_payment.canceled', $handler);
    }

    /**
     * Registers a handler for the "v2.payments.off_session_payment.created" event.
     *
     * @param callable(Events\V2PaymentsOffSessionPaymentCreatedEventNotification, StripeClient): void $handler Handles v2.payments.off_session_payment.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2PaymentsOffSessionPaymentCreated($handler)
    {
        $this->register('v2.payments.off_session_payment.created', $handler);
    }

    /**
     * Registers a handler for the "v2.payments.off_session_payment.failed" event.
     *
     * @param callable(Events\V2PaymentsOffSessionPaymentFailedEventNotification, StripeClient): void $handler Handles v2.payments.off_session_payment.failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2PaymentsOffSessionPaymentFailed($handler)
    {
        $this->register('v2.payments.off_session_payment.failed', $handler);
    }

    /**
     * Registers a handler for the "v2.payments.off_session_payment.paused" event.
     *
     * @param callable(Events\V2PaymentsOffSessionPaymentPausedEventNotification, StripeClient): void $handler Handles v2.payments.off_session_payment.paused events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2PaymentsOffSessionPaymentPaused($handler)
    {
        $this->register('v2.payments.off_session_payment.paused', $handler);
    }

    /**
     * Registers a handler for the "v2.payments.off_session_payment.resumed" event.
     *
     * @param callable(Events\V2PaymentsOffSessionPaymentResumedEventNotification, StripeClient): void $handler Handles v2.payments.off_session_payment.resumed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2PaymentsOffSessionPaymentResumed($handler)
    {
        $this->register('v2.payments.off_session_payment.resumed', $handler);
    }

    /**
     * Registers a handler for the "v2.payments.off_session_payment.succeeded" event.
     *
     * @param callable(Events\V2PaymentsOffSessionPaymentSucceededEventNotification, StripeClient): void $handler Handles v2.payments.off_session_payment.succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2PaymentsOffSessionPaymentSucceeded($handler)
    {
        $this->register('v2.payments.off_session_payment.succeeded', $handler);
    }

    /**
     * Registers a handler for the "v2.payments.settlement_allocation_intent.canceled" event.
     *
     * @param callable(Events\V2PaymentsSettlementAllocationIntentCanceledEventNotification, StripeClient): void $handler Handles v2.payments.settlement_allocation_intent.canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2PaymentsSettlementAllocationIntentCanceled($handler)
    {
        $this->register(
            'v2.payments.settlement_allocation_intent.canceled',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.payments.settlement_allocation_intent.created" event.
     *
     * @param callable(Events\V2PaymentsSettlementAllocationIntentCreatedEventNotification, StripeClient): void $handler Handles v2.payments.settlement_allocation_intent.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2PaymentsSettlementAllocationIntentCreated($handler)
    {
        $this->register(
            'v2.payments.settlement_allocation_intent.created',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.payments.settlement_allocation_intent.errored" event.
     *
     * @param callable(Events\V2PaymentsSettlementAllocationIntentErroredEventNotification, StripeClient): void $handler Handles v2.payments.settlement_allocation_intent.errored events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2PaymentsSettlementAllocationIntentErrored($handler)
    {
        $this->register(
            'v2.payments.settlement_allocation_intent.errored',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.payments.settlement_allocation_intent.funds_not_received" event.
     *
     * @param callable(Events\V2PaymentsSettlementAllocationIntentFundsNotReceivedEventNotification, StripeClient): void $handler Handles v2.payments.settlement_allocation_intent.funds_not_received events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2PaymentsSettlementAllocationIntentFundsNotReceived(
        $handler
    ) {
        $this->register(
            'v2.payments.settlement_allocation_intent.funds_not_received',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.payments.settlement_allocation_intent.matched" event.
     *
     * @param callable(Events\V2PaymentsSettlementAllocationIntentMatchedEventNotification, StripeClient): void $handler Handles v2.payments.settlement_allocation_intent.matched events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2PaymentsSettlementAllocationIntentMatched($handler)
    {
        $this->register(
            'v2.payments.settlement_allocation_intent.matched',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.payments.settlement_allocation_intent.not_found" event.
     *
     * @param callable(Events\V2PaymentsSettlementAllocationIntentNotFoundEventNotification, StripeClient): void $handler Handles v2.payments.settlement_allocation_intent.not_found events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2PaymentsSettlementAllocationIntentNotFound($handler)
    {
        $this->register(
            'v2.payments.settlement_allocation_intent.not_found',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.payments.settlement_allocation_intent.settled" event.
     *
     * @param callable(Events\V2PaymentsSettlementAllocationIntentSettledEventNotification, StripeClient): void $handler Handles v2.payments.settlement_allocation_intent.settled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2PaymentsSettlementAllocationIntentSettled($handler)
    {
        $this->register(
            'v2.payments.settlement_allocation_intent.settled',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.payments.settlement_allocation_intent.submitted" event.
     *
     * @param callable(Events\V2PaymentsSettlementAllocationIntentSubmittedEventNotification, StripeClient): void $handler Handles v2.payments.settlement_allocation_intent.submitted events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2PaymentsSettlementAllocationIntentSubmitted($handler)
    {
        $this->register(
            'v2.payments.settlement_allocation_intent.submitted',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.payments.settlement_allocation_intent_split.canceled" event.
     *
     * @param callable(Events\V2PaymentsSettlementAllocationIntentSplitCanceledEventNotification, StripeClient): void $handler Handles v2.payments.settlement_allocation_intent_split.canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2PaymentsSettlementAllocationIntentSplitCanceled($handler)
    {
        $this->register(
            'v2.payments.settlement_allocation_intent_split.canceled',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.payments.settlement_allocation_intent_split.created" event.
     *
     * @param callable(Events\V2PaymentsSettlementAllocationIntentSplitCreatedEventNotification, StripeClient): void $handler Handles v2.payments.settlement_allocation_intent_split.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2PaymentsSettlementAllocationIntentSplitCreated($handler)
    {
        $this->register(
            'v2.payments.settlement_allocation_intent_split.created',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.payments.settlement_allocation_intent_split.settled" event.
     *
     * @param callable(Events\V2PaymentsSettlementAllocationIntentSplitSettledEventNotification, StripeClient): void $handler Handles v2.payments.settlement_allocation_intent_split.settled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2PaymentsSettlementAllocationIntentSplitSettled($handler)
    {
        $this->register(
            'v2.payments.settlement_allocation_intent_split.settled',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.reporting.report_run.created" event.
     *
     * @param callable(Events\V2ReportingReportRunCreatedEventNotification, StripeClient): void $handler Handles v2.reporting.report_run.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2ReportingReportRunCreated($handler)
    {
        $this->register('v2.reporting.report_run.created', $handler);
    }

    /**
     * Registers a handler for the "v2.reporting.report_run.failed" event.
     *
     * @param callable(Events\V2ReportingReportRunFailedEventNotification, StripeClient): void $handler Handles v2.reporting.report_run.failed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2ReportingReportRunFailed($handler)
    {
        $this->register('v2.reporting.report_run.failed', $handler);
    }

    /**
     * Registers a handler for the "v2.reporting.report_run.succeeded" event.
     *
     * @param callable(Events\V2ReportingReportRunSucceededEventNotification, StripeClient): void $handler Handles v2.reporting.report_run.succeeded events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2ReportingReportRunSucceeded($handler)
    {
        $this->register('v2.reporting.report_run.succeeded', $handler);
    }

    /**
     * Registers a handler for the "v2.reporting.report_run.updated" event.
     *
     * @param callable(Events\V2ReportingReportRunUpdatedEventNotification, StripeClient): void $handler Handles v2.reporting.report_run.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2ReportingReportRunUpdated($handler)
    {
        $this->register('v2.reporting.report_run.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.risk.evaluation_outcome.delinquency_ready" event.
     *
     * @param callable(Events\V2RiskEvaluationOutcomeDelinquencyReadyEventNotification, StripeClient): void $handler Handles v2.risk.evaluation_outcome.delinquency_ready events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2RiskEvaluationOutcomeDelinquencyReady($handler)
    {
        $this->register('v2.risk.evaluation_outcome.delinquency_ready', $handler);
    }

    /**
     * Registers a handler for the "v2.signals.account_evaluation.complete" event.
     *
     * @param callable(Events\V2SignalsAccountEvaluationCompleteEventNotification, StripeClient): void $handler Handles v2.signals.account_evaluation.complete events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2SignalsAccountEvaluationComplete($handler)
    {
        $this->register('v2.signals.account_evaluation.complete', $handler);
    }

    /**
     * Registers a handler for the "v2.signals.account_signal.customer_risk_ready" event.
     *
     * @param callable(Events\V2SignalsAccountSignalCustomerRiskReadyEventNotification, StripeClient): void $handler Handles v2.signals.account_signal.customer_risk_ready events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2SignalsAccountSignalCustomerRiskReady($handler)
    {
        $this->register('v2.signals.account_signal.customer_risk_ready', $handler);
    }

    /**
     * Registers a handler for the "v2.signals.account_signal.fraudulent_merchant_ready" event.
     *
     * @param callable(Events\V2SignalsAccountSignalFraudulentMerchantReadyEventNotification, StripeClient): void $handler Handles v2.signals.account_signal.fraudulent_merchant_ready events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2SignalsAccountSignalFraudulentMerchantReady($handler)
    {
        $this->register(
            'v2.signals.account_signal.fraudulent_merchant_ready',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.signals.account_signal.fraudulent_website_ready" event.
     *
     * @param callable(Events\V2SignalsAccountSignalFraudulentWebsiteReadyEventNotification, StripeClient): void $handler Handles v2.signals.account_signal.fraudulent_website_ready events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2SignalsAccountSignalFraudulentWebsiteReady($handler)
    {
        $this->register(
            'v2.signals.account_signal.fraudulent_website_ready',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.signals.account_signal.merchant_delinquency_ready" event.
     *
     * @param callable(Events\V2SignalsAccountSignalMerchantDelinquencyReadyEventNotification, StripeClient): void $handler Handles v2.signals.account_signal.merchant_delinquency_ready events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2SignalsAccountSignalMerchantDelinquencyReady($handler)
    {
        $this->register(
            'v2.signals.account_signal.merchant_delinquency_ready',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.signals.account_signal.payment_delinquency_exposure_ready" event.
     *
     * @param callable(Events\V2SignalsAccountSignalPaymentDelinquencyExposureReadyEventNotification, StripeClient): void $handler Handles v2.signals.account_signal.payment_delinquency_exposure_ready events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2SignalsAccountSignalPaymentDelinquencyExposureReady(
        $handler
    ) {
        $this->register(
            'v2.signals.account_signal.payment_delinquency_exposure_ready',
            $handler
        );
    }

    /**
     * Registers a handler for the "v2.signals.payment_retry_evaluation.canceled" event.
     *
     * @param callable(Events\V2SignalsPaymentRetryEvaluationCanceledEventNotification, StripeClient): void $handler Handles v2.signals.payment_retry_evaluation.canceled events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2SignalsPaymentRetryEvaluationCanceled($handler)
    {
        $this->register('v2.signals.payment_retry_evaluation.canceled', $handler);
    }

    /**
     * Registers a handler for the "v2.signals.payment_retry_evaluation.completed" event.
     *
     * @param callable(Events\V2SignalsPaymentRetryEvaluationCompletedEventNotification, StripeClient): void $handler Handles v2.signals.payment_retry_evaluation.completed events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2SignalsPaymentRetryEvaluationCompleted($handler)
    {
        $this->register('v2.signals.payment_retry_evaluation.completed', $handler);
    }

    /**
     * Registers a handler for the "v2.signals.payment_retry_evaluation.created" event.
     *
     * @param callable(Events\V2SignalsPaymentRetryEvaluationCreatedEventNotification, StripeClient): void $handler Handles v2.signals.payment_retry_evaluation.created events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2SignalsPaymentRetryEvaluationCreated($handler)
    {
        $this->register('v2.signals.payment_retry_evaluation.created', $handler);
    }

    /**
     * Registers a handler for the "v2.signals.payment_retry_evaluation.expired" event.
     *
     * @param callable(Events\V2SignalsPaymentRetryEvaluationExpiredEventNotification, StripeClient): void $handler Handles v2.signals.payment_retry_evaluation.expired events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2SignalsPaymentRetryEvaluationExpired($handler)
    {
        $this->register('v2.signals.payment_retry_evaluation.expired', $handler);
    }

    /**
     * Registers a handler for the "v2.signals.payment_retry_evaluation.updated" event.
     *
     * @param callable(Events\V2SignalsPaymentRetryEvaluationUpdatedEventNotification, StripeClient): void $handler Handles v2.signals.payment_retry_evaluation.updated events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2SignalsPaymentRetryEvaluationUpdated($handler)
    {
        $this->register('v2.signals.payment_retry_evaluation.updated', $handler);
    }

    /**
     * Registers a handler for the "v2.signals.payment_retry_evaluations.retry_recommended" event.
     *
     * @param callable(Events\V2SignalsPaymentRetryEvaluationsRetryRecommendedEventNotification, StripeClient): void $handler Handles v2.signals.payment_retry_evaluations.retry_recommended events
     *
     * @throws Exception\InvalidArgumentException if this event type is already registered
     * @throws Exception\BadMethodCallException if the `.handle()` method has already been called on this handler.
     */
    public function onV2SignalsPaymentRetryEvaluationsRetryRecommended($handler)
    {
        $this->register(
            'v2.signals.payment_retry_evaluations.retry_recommended',
            $handler
        );
    }
    // event-handler-methods: The end of the section generated from our OpenAPI spec
}
