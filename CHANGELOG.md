<!--
THIS IS A GENERATED FILE. Any changes you make to it directly will be blown away.
Instead, edit a corresponding `.change.md` file and run `hark build`.
-->

# Changelog

## <a id="24-0-0"></a>24.0.0 - 2026-12-17
This release changes the pinned API version to `2026-12-16.endive`.

* Prefix request ID to the error message as `[req_xxx]` if a request ID exists <!-- .hark/changes/2026-11-18_markisaackogan_prefix-reqid-to-error-message.change.md -->

  `getMessage()` now returns `[req_xxx] message`, and `__toString()` no longer repeats the request ID as `(Request req_xxx)`.
* Add a v1 namespace for API services <!-- .hark/changes/2026-11-19_markisaackogan_add-v1-namespace.change.md -->

  All top-level, non-[v2 API services](https://docs.stripe.com/api-v2-overview) on `StripeClient` are made available under the new `v1` namespace. For example, you can now write:

  ```php
   $stripe = new \Stripe\StripeClient($STRIPE_API_KEY);
   $customers = $stripe->v1->customers->all(); // recommended way to access v1 endpoints
  ```

  The existing accessor:
  ```php
  $customers = $stripe->customers->all(); // existing way to access v1 endpoints
  ```

  remains supported but will be marked as deprecated in the next major release.
* URL-encode the nested ID in legacy nested resource methods such as Customer::retrieveSource, matching StripeClient services <!-- .hark/changes/2026-11-20_zacchua_encode-nested-resource-ids.change.md -->
* Reject request paths with a "." or ".." segment, such as an ID of ".", instead of letting HTTP clients send the request to a different endpoint <!-- .hark/changes/2026-11-20_zacchua_reject-dot-segments.change.md -->
* Encode `decimal_string` floats in fixed-point notation, since V2 endpoints reject exponent notation such as `1.0E-5` <!-- .hark/changes/2026-11-23_zacchua_decimal-string-fixed-point.change.md -->
* Make `refresh()` use the `api_base` configured on `StripeClient` <!-- .hark/changes/2026-11-30_jar_refresh-api-base.change.md -->

  Completes [#2181](https://github.com/stripe/stripe-php/pull/2181), which kept the client's `api_base` for paginated requests but not for `refresh()` on objects returned by `StripeClient`.
* Fix `refreshFrom()` corrupting an object when a removed response field shares a name with an internal property such as `_opts` <!-- .hark/changes/2026-11-30_jar_refresh-removes-internal-names.change.md -->
* Report request outcome in client telemetry <!-- .hark/changes/2026-12-02_markisaackogan_telemetry-request-outcome.change.md -->

  Client telemetry now includes `http_status`, `error`, `request_start_ms`, `retry_count`, and `request_metric_id`, and is also recorded for requests that fail without a response (timeouts and connection errors). `request_id` is omitted when the response has none.

  `CurlClient::request()` and `CurlClient::requestStream()` now return the retry count as an optional fourth element of their result.
* ⚠️ Keep API keys and webhook signing secrets out of SDK diagnostics <!-- .hark/changes/2026-12-03_jar_protect-credentials-in-sdk-output.change.md -->
  - Public API methods that could accept an API key or secret have been marked with #[\SensitiveParameter].
  - An opaque Secret type is used to hold API keys and webhook signing secrets. This is similar to PHP's SensitiveParameterValue, but with support across all supported PHP versions.
  - StripeEventNotificationHandler can no longer be serialized.
  - RequestOptions API keys are no longer declared properties.  They can be accessed in a similar way but cannot be bound like normal properties.
* Add namespace origin of requests in telemetry usage to disinguish use of root and v1 namespaces <!-- .hark/changes/2026-12-16_markisaackogan_emit-namespace-origin-in-usage-for-telemetry.change.md -->
  - Add an `SdkUsage` trait on list and search result objects, so follow-up page requests they make themselves keep the same labels
  - Add an `SdkNamespaceTrait` which exists on services and is either `v1`, `v2`, `root`, or `not_applicable`
  - Add `createService` function so top level services get an sdkNamespace parameter based on the service name (nested services will just inherit the sdkNamespace of their parent)
  - Add `withSdkNamespace()` in BaseStripeClient and use in AbstractService so services can attach their namespace to their clients and subsequent requests
* [#2215](https://github.com/stripe/stripe-php/pull/2215) Update generated code <!-- .hark/changes/2026-12-17_stripe-openapi_0515f0e3.change.md -->
  * Add support for new resources `Terminal.DeployPlan`, `Terminal.DeviceAssetVersion`, `Terminal.DeviceAsset`, `Terminal.DeviceDeployGroup`, `V2.Signals.AccountActivity`, `V2.Signals.AccountEvaluation`, and `V2.Signals.AccountSignal`
  * Add support for `activate`, `advance`, `all`, `create`, `pause`, and `retrieve` methods on resource `Terminal.DeployPlan`
  * Add support for `all`, `archive`, `create`, `retrieve`, `unarchive`, and `update` methods on resource `Terminal.DeviceAssetVersion`
  * Add support for `all`, `archive`, `create`, `retrieve`, and `unarchive` methods on resource `Terminal.DeviceAsset`
  * Add support for `all`, `create`, `delete`, `retrieve`, and `update` methods on resource `Terminal.DeviceDeployGroup`
  * Add support for `all` and `retrieve` methods on resource `V2.Signals.AccountSignal`
  * Add support for `create` and `retrieve` methods on resource `V2.Signals.AccountEvaluation`
  * Add support for `create`, `delete`, and `retrieve` methods on resource `V2.Signals.AccountActivity`
  * Add support for `reject` and `unreject` methods on resource `V2.Core.Account`
  * Add support for new values `gb_bank_transfer`, `mx_bank_transfer`, and `us_bank_transfer` on enum `FundingInstructions.bank_transfer.type`
  * Add support for `collection_threshold` on `Reserve.Plan`
  * Add support for `vipps_payments` on `Account.capabilities`, `Account.create().$params.capability`, and `Account.update().$params.capability`
  * Add support for `proof_of_registration` on `Account.create().$params.document`
  * Add support for `settlement_currencies` on `BalanceSettings.payments` and `BalanceSettings.update().$params.payment`
  * Add support for `default_settlement_currency` on `BalanceSettings.payments`
  * Add support for `browser_binding` on `BillingPortal.Configuration.features`, `BillingPortal\Configuration.create().$params.feature`, and `BillingPortal\Configuration.update().$params.feature`
  * Add support for `wero` on `Charge.payment_method_details`, `ConfirmationToken.create().$params.payment_method_datum`, `ConfirmationToken.payment_method_preview`, `PaymentAttemptRecord.payment_method_details`, `PaymentIntent.confirm().$params.payment_method_datum`, `PaymentIntent.confirm().$params.payment_method_option`, `PaymentIntent.create().$params.payment_method_datum`, `PaymentIntent.create().$params.payment_method_option`, `PaymentIntent.payment_method_options`, `PaymentIntent.update().$params.payment_method_datum`, `PaymentIntent.update().$params.payment_method_option`, `PaymentMethod.create().$params`, `PaymentMethodConfiguration.create().$params`, `PaymentMethodConfiguration.update().$params`, `PaymentMethodConfiguration`, `PaymentMethod`, `PaymentRecord.payment_method_details`, `SetupIntent.confirm().$params.payment_method_datum`, `SetupIntent.create().$params.payment_method_datum`, and `SetupIntent.update().$params.payment_method_datum`
  * Change `Charge.payment_method_details.pix.bank_transaction_id`, `PaymentAttemptRecord.payment_method_details.pix.bank_transaction_id`, and `PaymentRecord.payment_method_details.pix.bank_transaction_id` to be required
  * Add support for `token` on `ConfirmationToken.create().$params.payment_method_datum.us_bank_account`, `PaymentIntent.confirm().$params.payment_method_datum.us_bank_account`, `PaymentIntent.create().$params.payment_method_datum.us_bank_account`, `PaymentIntent.update().$params.payment_method_datum.us_bank_account`, `PaymentMethod.create().$params.us_bank_account`, `SetupIntent.confirm().$params.payment_method_datum.us_bank_account`, `SetupIntent.create().$params.payment_method_datum.us_bank_account`, `SetupIntent.update().$params.payment_method_datum.us_bank_account`, and `Treasury\OutboundPayment.create().$params.destination_payment_method_datum.us_bank_account`
  * Add support for new value `wero` on enums `ConfirmationToken.payment_method_preview.type` and `PaymentMethod.type`
  * Add support for `appeal_method` on `Dispute.evidence_details`
  * Add support for `dispute_id` on `Dispute.payment_method_details.klarna`
  * Add support for new values `terminal.device_asset_version.app_review_approved`, `terminal.device_asset_version.app_review_rejected`, `terminal.reader.deployment_deferred`, `terminal.reader.deployment_failed`, and `terminal.reader.deployment_succeeded` on enum `Event.type`
  * Add support for new value `australia_post` on enum `Issuing.Card.shipping.carrier`
  * Add support for `funding_source_group` on `PaymentAttemptRecord.payment_method_details.card.wallet.link` and `PaymentRecord.payment_method_details.card.wallet.link`
  * Add support for `funding_sources` on `PaymentAttemptRecord.payment_method_details.link` and `PaymentRecord.payment_method_details.link`
  * Add support for `is_free_trial` on `PaymentIntent.confirm().$params.radar_option` and `PaymentIntent.create().$params.radar_option`
  * Add support for new value `wero` on enums `PaymentIntent.excluded_payment_method_types` and `SetupIntent.excluded_payment_method_types`
  * Change `PaymentIntent.next_action.pix_display_qr_code.data` to be required
  * Change `PaymentIntent.next_action.pix_display_qr_code.expires_at` to be required
  * Change `PaymentIntent.next_action.pix_display_qr_code.hosted_instructions_url` to be required
  * Change `PaymentIntent.next_action.pix_display_qr_code.image_url_png` to be required
  * Change `PaymentIntent.next_action.pix_display_qr_code.image_url_svg` to be required
  * Add support for new value `wero` on enum `PaymentLink.payment_method_types`
  * Add support for `requested_signals` on `Radar\PaymentEvaluation.create().$params`
  * Add support for `additional_details` on `Radar.PaymentEvaluation`
  * Add support for `bot` and `card_testing` on `Radar.PaymentEvaluation.signals`
  * Add support for `radar_options` on `SetupIntent.confirm().$params` and `SetupIntent.create().$params`
  * Add support for `collection_details` on `Subscription`
  * Add support for `device_deploy_groups` on `Terminal.Location` and `Terminal\Location.update().$params`
  * Add support for `device_deploy_group` on `Terminal.Reader`, `Terminal\Location.all().$params`, and `Terminal\Reader.all().$params`
  * Add support for `device_deploy_group_details` on `Terminal.Location`
  * Add support for `deployment_details` on `Terminal.Reader` and `Terminal\Reader.all().$params`
  * Add support for `last_reported_at` and `software` on `Terminal.Reader`
  * Add support for `rejection` on `V2.Core.Account`
  * Add support for `wero_payments` on `V2.Core.Account.configuration.merchant.capabilities`, `V2\Core\Account.create().$params.configuration.merchant.capability`, and `V2\Core\Account.update().$params.configuration.merchant.capability`
  * Add support for `sepa_instant` on `V2.Core.Account.configuration.recipient.capabilities.bank_accounts`, `V2\Core\Account.create().$params.configuration.recipient.capability.bank_account`, and `V2\Core\Account.update().$params.configuration.recipient.capability.bank_account`
  * Add support for `application_controller` on `V2.Core.Account.defaults.responsibilities`
  * Add support for new values `bank_accounts.sepa_instant` and `wero_payments` on enums `V2.Core.Account.future_requirements.entries[].impact.restricts_capabilities[].capability` and `V2.Core.Account.requirements.entries[].impact.restricts_capabilities[].capability`
  * Add support for new value `rs_jmbg` on enums `V2.Core.Account.identity.individual.id_numbers[].type` and `V2.Core.AccountPerson.id_numbers[].type`
  * Add support for `metadata` on `V2.MoneyManagement.InboundTransfer` and `V2\MoneyManagement\InboundTransfer.create().$params`
  * Add support for new value `sepa_instant` on enums `V2.MoneyManagement.OutboundPayment.to.payout_method_options.bank_account.preferred_networks` and `V2.MoneyManagement.PayoutIntent.to.payout_method_options.bank_account.preferred_networks`
  * Add support for new value `sepa_instant` on enum `V2.MoneyManagement.PayoutIntent.estimated_fees[].network_fee_details.network`
  * Add support for `failure_message` on `V2.MoneyManagement.PayoutIntent.next_action.handle_failure`
  * Add support for new value `transaction_limit_exceeded` on enum `V2.MoneyManagement.PayoutIntent.next_action.handle_failure.failure_reason`
  * Add support for `card` on `V2\MoneyManagement\OutboundSetupIntent.create().$params.payout_method_datum` and `V2\MoneyManagement\OutboundSetupIntent.update().$params.payout_method_datum`
  * Add support for `status` on `V2\Core\EventDestination.create().$params`
  * Add support for new values `momo_payments` and `wero_payments` on enum `EventsV2CoreAccountIncludingConfigurationMerchantCapabilityStatusUpdatedEvent.updated_capability`
  * Add support for new value `bank_accounts.sepa_instant` on enum `EventsV2CoreAccountIncludingConfigurationRecipientCapabilityStatusUpdatedEvent.updated_capability`
  * Add support for snapshot events `TERMINAL_DEVICE_ASSET_VERSION_APP_REVIEW_APPROVED` and `TERMINAL_DEVICE_ASSET_VERSION_APP_REVIEW_REJECTED` with resource `Terminal.DeviceAssetVersion`
  * Add support for snapshot events `TERMINAL_READER_DEPLOYMENT_DEFERRED`, `TERMINAL_READER_DEPLOYMENT_FAILED`, and `TERMINAL_READER_DEPLOYMENT_SUCCEEDED` with resource `Terminal.Reader`
  * Add support for event notifications `V1AccountBusinessTypeChangedEvent`, `V1AccountDetailsSubmittedEvent`, `V1AccountRequirementsChangedEvent`, and `V1AccountTosAcceptanceChangedEvent` with related object `Account`
  * Add support for event notifications `V1AccountExternalAccountDefaultForCurrencyChangedEvent`, `V1AccountExternalAccountErroredEvent`, `V1AccountExternalAccountPayoutMethodAddedEvent`, `V1AccountExternalAccountPayoutMethodRemovedEvent`, `V1AccountExternalAccountTokenizedAccountNumberDeactivatedEvent`, `V1AccountExternalAccountVerificationFailedEvent`, `V1CustomerSourceErroredEvent`, `V1CustomerSourceExpirationChangedEvent`, `V1CustomerSourceTokenizedAccountNumberDeactivatedEvent`, `V1CustomerSourceValidatedEvent`, `V1CustomerSourceVerificationFailedEvent`, `V1CustomerSourceVerifiedEvent`, `V1PaymentAttemptRecordEntryAnomalousGuaranteedEvent`, `V1PaymentAttemptRecordEntryAuthenticatedEvent`, `V1PaymentAttemptRecordEntryAuthorizedEvent`, `V1PaymentAttemptRecordEntryCanceledEvent`, `V1PaymentAttemptRecordEntryCaptureInitiatedEvent`, `V1PaymentAttemptRecordEntryCaptureSettledEvent`, `V1PaymentAttemptRecordEntryFailedEvent`, `V1PaymentAttemptRecordEntryGuaranteedEvent`, `V1PaymentAttemptRecordEntryInitiatedEvent`, `V1PaymentAttemptRecordEntryRefundFailedEvent`, `V1PaymentAttemptRecordEntryRefundInitiatedEvent`, `V1PaymentAttemptRecordEntryRefundedEvent`, `V1ReserveHoldReleaseScheduleChangedEvent`, `V1ReservePlanPercentChangedEvent`, `V1SourceMandateNotificationPendingEvent`, `V1SourceMandateNotificationSubmittedEvent`, `V1SourceTransactionFailedEvent`, `V1SourceTransactionPendingEvent`, and `V1SourceTransactionSucceededEvent`
  * Add support for event notifications `V1BillingCreditGrantExpiresAtChangedEvent` and `V1BillingCreditGrantVoidedEvent` with related object `Billing.CreditGrant`
  * Add support for event notifications `V1BillingPortalConfigurationDeactivatedEvent`, `V1BillingPortalConfigurationFeaturesChangedEvent`, and `V1BillingPortalConfigurationReactivatedEvent` with related object `BillingPortal.Configuration`
  * Add support for event notifications `V1CapabilityActiveEvent`, `V1CapabilityInactiveEvent`, `V1CapabilityRequirementsChangedEvent`, and `V1CapabilityUnrequestedEvent` with related object `Capability`
  * Add support for event notifications `V1ChargeBalanceTransactionCreatedEvent`, `V1ChargeDisputedEvent`, `V1ChargeFraudDetailsUpdatedEvent`, `V1ChargeReauthorizationFailedEvent`, and `V1ChargeReauthorizationSucceededEvent` with related object `Charge`
  * Add support for event notifications `V1ChargeDisputeAppealNeedsResponseEvent`, `V1ChargeDisputeAppealUnderReviewEvent`, `V1ChargeDisputeEnhancedEligibilityChangedEvent`, `V1ChargeDisputeEvidenceDueByChangedEvent`, `V1ChargeDisputeLostEvent`, `V1ChargeDisputeNeedsResponseEvent`, `V1ChargeDisputePreventedEvent`, `V1ChargeDisputeSmartDisputesAvailableEvent`, `V1ChargeDisputeSmartDisputesRequiresEvidenceEvent`, `V1ChargeDisputeSmartDisputesUnavailableEvent`, `V1ChargeDisputeUnderReviewEvent`, `V1ChargeDisputeWarningClosedEvent`, `V1ChargeDisputeWarningNeedsResponseEvent`, `V1ChargeDisputeWarningUnderReviewEvent`, and `V1ChargeDisputeWonEvent` with related object `Dispute`
  * Add support for event notification `V1CheckoutSessionCreatedEvent` with related object `Checkout.Session`
  * Add support for event notifications `V1CustomerAddressChangedEvent`, `V1CustomerDefaultSourceChangedEvent`, `V1CustomerDelinquentEvent`, `V1CustomerInvoiceSettingsChangedEvent`, `V1CustomerNoLongerDelinquentEvent`, `V1CustomerNoLongerTaxExemptEvent`, `V1CustomerTaxExemptEvent`, and `V1CustomerTaxExemptReverseEvent` with related object `Customer`
  * Add support for event notification `V1CustomerSubscriptionTrialEndChangedEvent` with related object `Subscription`
  * Add support for event notifications `V1CustomerTaxIdUnavailableEvent`, `V1CustomerTaxIdUnverifiedEvent`, and `V1CustomerTaxIdVerifiedEvent` with related object `TaxId`
  * Add support for event notifications `V1IssuingAuthorizationClosedEvent`, `V1IssuingAuthorizationExpiredEvent`, and `V1IssuingAuthorizationReversedEvent` with related object `Issuing.Authorization`
  * Add support for event notifications `V1IssuingCardActivatedEvent`, `V1IssuingCardCanceledEvent`, `V1IssuingCardCardDeliveredEvent`, `V1IssuingCardCardDeliveryFailedEvent`, `V1IssuingCardCardReturnedEvent`, `V1IssuingCardCardShippedEvent`, `V1IssuingCardDeactivatedEvent`, `V1IssuingCardOfflinePinActiveEvent`, `V1IssuingCardOfflinePinBlockedEvent`, `V1IssuingCardOfflinePinUpdatingEvent`, `V1IssuingCardOnlinePinActiveEvent`, `V1IssuingCardOnlinePinBlockedEvent`, and `V1IssuingCardReplacedEvent` with related object `Issuing.Card`
  * Add support for event notifications `V1IssuingCardholderActivatedEvent`, `V1IssuingCardholderBillingAddressChangedEvent`, `V1IssuingCardholderBlockedEvent`, `V1IssuingCardholderDeactivatedEvent`, `V1IssuingCardholderRequirementsChangedEvent`, and `V1IssuingCardholderSpendingControlsChangedEvent` with related object `Issuing.Cardholder`
  * Add support for event notifications `V1IssuingDisputeExpiredEvent`, `V1IssuingDisputeLostEvent`, and `V1IssuingDisputeWonEvent` with related object `Issuing.Dispute`
  * Add support for event notification `V1IssuingPersonalizationDesignCreatedEvent` with related object `Issuing.PersonalizationDesign`
  * Add support for event notifications `V1IssuingTokenActivatedEvent`, `V1IssuingTokenDeletedEvent`, `V1IssuingTokenMigratedEvent`, and `V1IssuingTokenSuspendedEvent` with related object `Issuing.Token`
  * Add support for event notification `V1IssuingTransactionDisputeLinkedEvent` with related object `Issuing.Transaction`
  * Add support for event notifications `V1MandateActiveEvent`, `V1MandateInactiveEvent`, and `V1MandatePendingEvent` with related object `Mandate`
  * Add support for event notifications `V1PaymentIntentRequiresCaptureEvent` and `V1PaymentIntentRequiresReauthorizationEvent` with related object `PaymentIntent`
  * Add support for event notifications `V1PaymentLinkActivatedEvent` and `V1PaymentLinkDeactivatedEvent` with related object `PaymentLink`
  * Add support for event notifications `V1PaymentMethodAllowRedisplayChangedEvent` and `V1PaymentMethodCreatedEvent` with related object `PaymentMethod`
  * Add support for event notification `V1PayoutInTransitEvent` with related object `Payout`
  * Add support for event notifications `V1PersonAddressChangedEvent`, `V1PersonIdNumberChangedEvent`, `V1PersonRelationshipChangedEvent`, and `V1PersonRequirementsChangedEvent` with related object `Person`
  * Add support for event notification `V1RadarEarlyFraudWarningActionableChangedEvent` with related object `Radar.EarlyFraudWarning`
  * Add support for event notifications `V1RefundCanceledEvent`, `V1RefundPendingEvent`, `V1RefundRequiresActionEvent`, and `V1RefundSucceededEvent` with related object `Refund`
  * Add support for event notification `V1ReportingReportTypeDataAvailableEvent` with related object `Reporting.ReportType`
  * Add support for event notification `V1ReviewApprovedEvent` with related object `Review`
  * Add support for event notifications `V1SetupIntentProcessingEvent`, `V1SetupIntentRequiresConfirmationEvent`, and `V1SetupIntentRequiresPaymentMethodEvent` with related object `SetupIntent`
  * Add support for event notifications `V1SourceConsumedEvent`, `V1SourceMandateRevokedEvent`, and `V1SourcePendingEvent` with related object `Source`
  * Add support for event notification `V1SubscriptionSchedulePhaseStartedEvent` with related object `SubscriptionSchedule`
  * Add support for event notifications `V1TaxSettingsActiveEvent` and `V1TaxSettingsPendingEvent` with related object `Tax.Settings`
  * Add support for event notifications `V1TaxRateActivatedEvent` and `V1TaxRateDeactivatedEvent` with related object `TaxRate`
  * Add support for event notifications `V1TreasuryReceivedDebitFailedEvent` and `V1TreasuryReceivedDebitSucceededEvent` with related object `Treasury.ReceivedDebit`
  * Add support for event notifications `V2CoreAccountConnectedEvent` and `V2CoreAccountDisconnectedEvent` with related object `V2.Core.Account`
  * Add support for event notification `V2SignalsAccountEvaluationCompleteEvent` with related object `V2.Signals.AccountEvaluation`
  * Add support for event notifications `V2SignalsAccountSignalFraudulentMerchantReadyEvent` and `V2SignalsAccountSignalFraudulentWebsiteReadyEvent` with related object `V2.Signals.AccountSignal`
  * Add support for error code `billing_cycle_anchor_invalid_timestamp` on `Invoice.last_finalization_error`, `PaymentIntent.last_payment_error`, `SetupAttempt.setup_error`, `SetupIntent.last_setup_error`, `StripeError`, and `Terminal.Reader.action.api_error`

## <a id="23-1-0"></a>23.1.0 - 2026-11-18
This release changes the pinned API version to `2026-11-18.endive`.

* [#2181](https://github.com/stripe/stripe-php/pull/2181) Preserve custom `api_base` configuration across paginated requests <!-- .hark/changes/2026-10-26_zacchua_preserve-api-base-pagination.change.md -->

  Ensure `nextPage()`, `previousPage()`, and `autoPagingIterator()` continue using the `api_base` configured on `StripeClient`.
* [#2203](https://github.com/stripe/stripe-php/pull/2203) Keep API keys out of serialized and dumped clients and event notifications <!-- .hark/changes/2026-11-12_zacchua_omit-api-keys-from-event-notification-serialization.change.md -->

  `serialize()`, `print_r()`, and `var_dump()` of an `EventNotification` or `StripeClient` no longer include the API key. `print_r()` and `var_dump()` show the client's key redacted. An unserialized notification keeps its fields but has no client, so `fetchEvent()` and `fetchRelatedObject()` throw `\Stripe\Exception\AuthenticationException`. Parse the original payload with `StripeClient::parseEventNotification()` to make requests. An unserialized client has no API key, including clients serialized by earlier SDK versions.
* [#2204](https://github.com/stripe/stripe-php/pull/2204) Update generated code <!-- .hark/changes/2026-11-19_stripe-openapi_4bc2b3ce.change.md -->
  * Add support for new resource `V2.Core.ClaimableSandbox`
  * Add support for `create`, `renew_onboarding_link`, and `retrieve` methods on resource `V2.Core.ClaimableSandbox`
  * Add support for `funding_sources` on `Charge.payment_method_details.card.wallet.link` and `Charge.payment_method_details.link`
  * Add support for new value `tron` on enums `Charge.payment_method_details.crypto.network`, `PaymentAttemptRecord.payment_method_details.crypto.network`, and `PaymentRecord.payment_method_details.crypto.network`
  * Add support for `fingerprint` on `Charge.payment_method_details.paypay`, `PaymentAttemptRecord.payment_method_details.paypay`, and `PaymentRecord.payment_method_details.paypay`
  * Add support for `address_collection_precision` on `Checkout.Session.automatic_tax` and `Checkout\Session.create().$params.automatic_tax`
  * Change `Dispute.evidence.appeal` to be required
  * Change `Issuing.Card.shipping.delivered_at` to be required
  * Change `Issuing.Card.shipping.shipped_at` to be required
  * Change `PaymentAttemptRecord.payment_method_details.card.stored_credential_usage` and `PaymentRecord.payment_method_details.card.stored_credential_usage` to be required
  * Add support for `car_rental_data` and `lodging_data` on `PaymentIntent.capture().$params.payment_detail`, `PaymentIntent.confirm().$params.payment_detail`, `PaymentIntent.create().$params.payment_detail`, `PaymentIntent.payment_details`, and `PaymentIntent.update().$params.payment_detail`
  * Change type of `PaymentLink.create().$params.payment_intent_datum.capture_method` from `enum('automatic'|'automatic_async'|'manual')` to `emptyable(enum('automatic'|'automatic_async'|'manual'))`
  * Add support for `capture_method` on `PaymentLink.update().$params.payment_intent_datum`
  * Add support for `loss_message` on `Product.create().$params.marketing_feature`, `Product.marketing_features[]`, and `Product.update().$params.marketing_feature`
  * Add support for `application` on `Refund`
  * Add support for `bizum` and `upi` on `Refund.destination_details`
  * Add support for `tax_invoice_month` on `Reporting.ReportRun.parameters` and `Reporting\ReportRun.create().$params.parameter`
  * Add support for `igic` on `Tax.Registration.country_options.es` and `Tax\Registration.create().$params.country_option.e`
  * Add support for new value `igic` on enum `Tax.Registration.country_options.es.type`
  * Add support for new values `stripe_s700_devkit`, `stripe_s710_devkit`, `stripe_t600_devkit`, `verifone_ux700_devkit`, and `verifone_v660p_devkit` on enum `Terminal.Reader.device_type`
  * Add support for `network_details` on `Treasury.InboundTransfer.failure_details`, `Treasury.OutboundPayment.returned_details`, `Treasury.OutboundTransfer.returned_details`, and `Treasury\InboundTransfer.fail().$params.failure_detail`
  * Add support for `failure_details` on `Treasury\InboundTransfer.return_inbound_transfer().$params`
  * Add support for `account_dashboard` on `V2.Core.AccountLink.use_case` and `V2\Core\AccountLink.create().$params.use_case`
  * Add support for new value `account_dashboard` on enum `V2.Core.AccountLink.use_case.type`
  * Add support for `paypay_payments` on `V2.Core.Account.configuration.merchant.capabilities`, `V2.Core.Account.configuration.merchant`, `V2\Core\Account.create().$params.configuration.merchant.capability`, `V2\Core\Account.create().$params.configuration.merchant`, `V2\Core\Account.update().$params.configuration.merchant.capability`, and `V2\Core\Account.update().$params.configuration.merchant`
  * Add support for `billie_payments`, `mb_way_payments`, `nz_bank_account_becs_debit_payments`, and `pix_payments` on `V2.Core.Account.configuration.merchant.capabilities`, `V2\Core\Account.create().$params.configuration.merchant.capability`, and `V2\Core\Account.update().$params.configuration.merchant.capability`
  * Add support for `additional_material` on `V2.Core.Account.configuration.merchant.konbini_payments`, `V2\Core\Account.create().$params.configuration.merchant.konbini_payment`, and `V2\Core\Account.update().$params.configuration.merchant.konbini_payment`
  * Add support for new values `billie_payments`, `mb_way_payments`, `nz_bank_account_becs_debit_payments`, `paypay_payments`, and `pix_payments` on enums `V2.Core.Account.future_requirements.entries[].impact.restricts_capabilities[].capability` and `V2.Core.Account.requirements.entries[].impact.restricts_capabilities[].capability`
  * Add support for new values `billie_payments`, `mb_way_payments`, `nz_bank_account_becs_debit_payments`, `paypay_payments`, and `pix_payments` on enum `EventsV2CoreAccountIncludingConfigurationMerchantCapabilityStatusUpdatedEvent.updated_capability`
  * Add support for event notifications `V2CoreClaimableSandboxClaimedEvent`, `V2CoreClaimableSandboxCreatedEvent`, `V2CoreClaimableSandboxExpiredEvent`, `V2CoreClaimableSandboxExpiringEvent`, and `V2CoreClaimableSandboxUpdatedEvent` with related object `V2.Core.ClaimableSandbox`
  * Add support for error code `inactive_api_operation_confirmation_required` on `Invoice.last_finalization_error`, `PaymentIntent.last_payment_error`, `SetupAttempt.setup_error`, `SetupIntent.last_setup_error`, `StripeError`, and `Terminal.Reader.action.api_error`

## <a id="23-0-0"></a>23.0.0 - 2026-11-11
* [#2185](https://github.com/stripe/stripe-php/pull/2185) Improve webhook signature verification error messages <!-- .hark/changes/2026-10-12_orrc_webhook-signature-diagnostics.change.md -->
  - When diagnostic metadata is present in the `Stripe-Signature` header, error messages help identify an incorrect signing secret or altered request body.
* ⚠️ [#2186](https://github.com/stripe/stripe-php/pull/2186) Omit API keys from native PHP serialization <!-- .hark/changes/2026-10-30_zacchua_omit-api-keys-from-native-serialization.change.md -->

  Native PHP serialization of SDK resources no longer preserves API keys. Deserialization also discards keys embedded by earlier SDK versions. Before making requests through a restored resource, call `reattachApiKey($apiKey)`. This also reattaches API keys to nested objects.

  See the [v23 migration guide](https://github.com/stripe/stripe-php/wiki/Migration-guide-for-v23#api-keys-no-longer-survive-native-php-serialization) for details.
* [#2187](https://github.com/stripe/stripe-php/pull/2187) Fix issue where v2 search requests can send multiple API requests <!-- .hark/changes/2026-10-31_owner_v2-search-single-dispatch.change.md -->
* [#2193](https://github.com/stripe/stripe-php/pull/2193) Preserve event context when fetching related objects from a directly retrieved Event <!-- .hark/changes/2026-11-06_jar_fix-event-related-object-context.change.md -->
* ⚠️ [#2196](https://github.com/stripe/stripe-php/pull/2196) StripeClient no longer inherits the legacy global Stripe::$accountId <!-- .hark/changes/2026-11-06_jar_stripeclient-no-inherit-global-account.change.md -->

  ⚠️ `StripeClient` no longer inherits the global account set by `Stripe::setAccountId()`. Previously, a client without a configured `stripe_account` could send requests under an unrelated account set elsewhere in the process.

  If you relied on this behavior, pass `['stripe_account' => $accountId]` when constructing the client or making a request.

  An explicit `['stripe_account' => null]` now clears the account for a request, overriding both the client's configured account and the global account. Legacy static API calls still inherit the global account when `stripe_account` is omitted.

## <a id="22-1-0"></a>22.1.0 - 2026-10-29
This release changes the pinned API version to `2026-10-28.endive`.

* [#2172](https://github.com/stripe/stripe-php/pull/2172) Reject ASCII-whitespace-only webhook secrets <!-- .hark/changes/2026-10-02_zacchua_reject-blank-webhook-secrets.change.md -->
  - Reject webhook signing secrets made entirely of ASCII whitespace instead of using them as HMAC keys.
* [#2175](https://github.com/stripe/stripe-php/pull/2175) Ensure idempotency key is set for retries when `max_network_retries` is configured on `StripeClient` <!-- .hark/changes/2026-10-05_unknown_fix-client-retry-idempotency.change.md -->

  Previously, `CurlClient` would only check `Stripe::getMaxNetworkRetries()` when determining whether to set the idempotency key.

  This also fixes an issue where streaming requests would not receive the configured retry count due to a missing `$apiMode` argument.
* [#2171](https://github.com/stripe/stripe-php/pull/2171) Add API v2 Search support <!-- .hark/changes/2026-10-08_jar_v2-search-support.change.md -->

  Adds `Stripe\V2\SearchResult<T>` and support for auto pagination of search results.
* [#2184](https://github.com/stripe/stripe-php/pull/2184) Replace the bundled CA certificates with Stripe's updated trusted root certificates. <!-- .hark/changes/2026-10-27_jar_ca-bundle-patch.change.md -->
  - The previous bundle contained several certificates not used by Stripe, including emSign ECC Root CA - G3, whose intermediate CAs were compromised.
  - See https://docs.stripe.com/tls-certificates for more info.
* [#2183](https://github.com/stripe/stripe-php/pull/2183) Preserve event context on fetched related objects <!-- .hark/changes/2026-10-27_zacchua_preserve-event-context.change.md -->
* [#2182](https://github.com/stripe/stripe-php/pull/2182) Update generated code <!-- .hark/changes/2026-10-29_stripe-openapi_571382a7.change.md -->
  * Add support for new resources `V2.Core.Vault.GbBankAccount`, `V2.Core.Vault.UsBankAccount`, `V2.MoneyManagement.Adjustment`, `V2.MoneyManagement.FinancialAccount`, `V2.MoneyManagement.FinancialAddressCreditSimulation`, `V2.MoneyManagement.FinancialAddress`, `V2.MoneyManagement.InboundTransfer`, `V2.MoneyManagement.OutboundPayment`, `V2.MoneyManagement.OutboundSetupIntent`, `V2.MoneyManagement.PayoutIntent`, `V2.MoneyManagement.PayoutMethod`, `V2.MoneyManagement.PayoutMethodsBankAccountSpec`, `V2.MoneyManagement.ReceivedCredit`, `V2.MoneyManagement.RecipientVerification`, `V2.MoneyManagement.TransactionEntry`, and `V2.MoneyManagement.Transaction`
  * Add support for `acknowledge`, `create`, `recipient_verifications`, and `retrieve` methods on resource `V2.MoneyManagement.RecipientVerification`
  * Add support for `all` and `retrieve` methods on resources `V2.MoneyManagement.Adjustment`, `V2.MoneyManagement.ReceivedCredit`, and `V2.MoneyManagement.TransactionEntry`
  * Add support for `all`, `refresh_regulatory_receipt`, `retrieve`, and `update` methods on resource `V2.MoneyManagement.Transaction`
  * Add support for `credit` method on resource `V2.MoneyManagement.FinancialAddressCreditSimulation`
  * Add support for `retrieve` method on resource `V2.MoneyManagement.PayoutMethodsBankAccountSpec`
  * Add support for `all`, `archive`, `retrieve`, and `unarchive` methods on resource `V2.MoneyManagement.PayoutMethod`
  * Add support for `all`, `cancel`, `confirm`, `create`, `refresh_fx_quote`, `refresh_recipient_verification`, `retrieve`, and `update` methods on resource `V2.MoneyManagement.PayoutIntent`
  * Add support for `all`, `cancel`, `create`, `retrieve`, and `update` methods on resource `V2.MoneyManagement.OutboundSetupIntent`
  * Add support for `all`, `cancel`, `create`, and `retrieve` methods on resource `V2.MoneyManagement.OutboundPayment`
  * Add support for `all`, `create`, and `retrieve` methods on resources `V2.MoneyManagement.FinancialAddress` and `V2.MoneyManagement.InboundTransfer`
  * Add support for `all`, `retrieve`, and `update` methods on resource `V2.MoneyManagement.FinancialAccount`
  * Add support for `all`, `archive`, `confirm_microdeposits`, `create`, `retrieve`, `send_microdeposits`, `unarchive`, and `update` methods on resource `V2.Core.Vault.UsBankAccount`
  * Add support for `all`, `archive`, `create`, `retrieve`, and `unarchive` methods on resource `V2.Core.Vault.GbBankAccount`
  * Add support for new values `get_fund` and `nhil` on enums `Tax.Calculation.shipping_cost.tax_breakdown[].tax_rate_details.tax_type`, `Tax.Calculation.tax_breakdown[].tax_rate_details.tax_type`, `Tax.CalculationLineItem.tax_breakdown[].tax_rate_details.tax_type`, and `Tax.Transaction.shipping_cost.tax_breakdown[].tax_rate_details.tax_type`
  * Add support for `reporting_chart`, `terminal_hardware_orders`, and `terminal_hardware_shop` on `AccountSession.components` and `AccountSession.create().$params.component`
  * Add support for `wero_payments` on `Account.capabilities`, `Account.create().$params.capability`, and `Account.update().$params.capability`
  * Add support for `physical_address` on `Account.company`, `Account.create().$params.company`, `Account.update().$params.company`, and `Token.create().$params.account.company`
  * Add support for `proof_of_business_presence` on `Account.create().$params.document` and `Account.update().$params.document`
  * Add support for `subscription_pause` on `BillingPortal.Configuration.features`, `BillingPortal.Session.flow`, `BillingPortal\Configuration.create().$params.feature`, `BillingPortal\Configuration.update().$params.feature`, and `BillingPortal\Session.create().$params.flow_datum`
  * Add support for `after_expiration` on `BillingPortal.Session` and `BillingPortal\Session.create().$params`
  * Add support for new value `subscription_pause` on enum `BillingPortal.Session.flow.type`
  * Add support for `setup_credential_usage` on `Charge.payment_method_details.card`, `PaymentIntent.confirm().$params.payment_method_option.card`, `PaymentIntent.create().$params.payment_method_option.card`, `PaymentIntent.payment_method_options.card`, `PaymentIntent.update().$params.payment_method_option.card`, `SetupIntent.confirm().$params.payment_method_option.card`, `SetupIntent.create().$params.payment_method_option.card`, `SetupIntent.payment_method_options.card`, and `SetupIntent.update().$params.payment_method_option.card`
  * Add support for `stored_credential_usage` on `Charge.payment_method_details.card`, `PaymentAttemptRecord.payment_method_details.card`, `PaymentIntent.confirm().$params.payment_method_option.card`, `PaymentIntent.create().$params.payment_method_option.card`, `PaymentIntent.payment_method_options.card`, `PaymentIntent.update().$params.payment_method_option.card`, and `PaymentRecord.payment_method_details.card`
  * Add support for new value `ousd` on enums `Charge.payment_method_details.crypto.token_currency`, `PaymentAttemptRecord.payment_method_details.crypto.token_currency`, and `PaymentRecord.payment_method_details.crypto.token_currency`
  * Add support for `account_tax_ids`, `custom_fields`, `description`, and `footer` on `Checkout\Session.create().$params.subscription_datum.invoice_setting`, `PaymentLink.create().$params.subscription_datum.invoice_setting`, `PaymentLink.subscription_data.invoice_settings`, and `PaymentLink.update().$params.subscription_datum.invoice_setting`
  * Add support for `payment_intent_data` on `Checkout\Session.update().$params`
  * Add support for new values `au_acn`, `au_wpn`, `bw_vat`, `ci_vat`, `cz_dic`, `fr_siren`, `fr_siret`, `fr_spi`, `gh_tin`, `is_kt`, `md_cf`, `mu_vat`, `mz_nuit`, `nz_bn`, `pt_nif`, `sm_coe`, `tt_bir`, and `tt_vat` on enums `Checkout.Session.customer_details.tax_ids[].type`, `Invoice.customer_tax_ids[].type`, `Tax.Calculation.customer_details.tax_ids[].type`, `Tax.Transaction.customer_details.tax_ids[].type`, and `TaxId.type`
  * Add support for new values `fednow` and `rtp` on enum `CustomerCashBalanceTransaction.funded.bank_transfer.us_bank_transfer.network`
  * Add support for `intended_submission_method` on `Dispute.update().$params` and `Dispute`
  * Add support for `appeal` on `Dispute.evidence` and `Dispute.update().$params.evidence`
  * Add support for `submission_method` on `Dispute.evidence_details`
  * Add support for new values `appeal_needs_response` and `appeal_under_review` on enum `Dispute.status`
  * Add support for new values `three_d_secure.authentication.canceled`, `three_d_secure.authentication.challenge_started`, `three_d_secure.authentication.errored`, `three_d_secure.authentication.failed`, `three_d_secure.authentication.requires_challenge`, `three_d_secure.authentication.requires_submission`, and `three_d_secure.authentication.succeeded` on enum `Event.type`
  * Add support for `pause_schedules` on `Invoice.create_preview().$params.schedule_detail`
  * Add support for new value `sequra` on enums `Invoice.payment_settings.payment_method_types` and `Subscription.payment_settings.payment_method_types`
  * Add support for `financial_account` on `Issuing\Card.update().$params`
  * Add support for `delivered_at` and `shipped_at` on `Issuing.Card.shipping`
  * Add support for new value `scalapay` on enum `PaymentLink.payment_method_types`
  * Add support for `reference_status` and `reference` on `Refund.destination_details.afterpay_clearpay`, `Refund.destination_details.klarna`, and `Refund.destination_details.paypal`
  * Change `SubscriptionSchedule.pause_schedules` to be required
  * Add support for `bw`, `ci`, `gh`, and `mu` on `Tax.Registration.country_options` and `Tax\Registration.create().$params.country_option`
  * Add support for `utility_users_tax` on `Tax.Registration.country_options.us` and `Tax\Registration.create().$params.country_option.me`
  * Add support for new values `digital_excise_tax` and `utility_users_tax` on enum `Tax.Registration.country_options.us.type`
  * Add support for new values `admissions_tax`, `attendance_tax`, `entertainment_tax`, `get_fund`, `gross_receipts_tax`, `hospitality_tax`, `luxury_tax`, `nhil`, `resort_tax`, and `tourism_tax` on enum `TaxRate.tax_type`
  * Add support for `reader_security` and `stripe_t600` on `Terminal.Configuration`, `Terminal\Configuration.create().$params`, and `Terminal\Configuration.update().$params`
  * Add support for new values `simulated_stripe_t600` and `stripe_t600` on enum `Terminal.Reader.device_type`
  * Add support for `bank_accounts` and `cards` on `V2.Core.Account.configuration.recipient.capabilities`, `V2\Core\Account.create().$params.configuration.recipient.capability`, and `V2\Core\Account.update().$params.configuration.recipient.capability`
  * Add support for `payout_methods` on `V2.Core.Account.defaults` and `V2\Core\Account.update().$params.default`
  * Add support for `alternatives` on `V2.Core.Account.future_requirements` and `V2.Core.Account.requirements`
  * Add support for new values `bank_accounts.ach`, `bank_accounts.fedwire`, `bank_accounts.fps`, `bank_accounts.rtp`, `bank_accounts.sepa`, and `bank_accounts.swift` on enums `V2.Core.Account.future_requirements.entries[].impact.restricts_capabilities[].capability` and `V2.Core.Account.requirements.entries[].impact.restricts_capabilities[].capability`
  * Add support for `customer` and `subscription` on `EventsV1InvoiceUpcomingEvent`
  * Add support for new values `bank_accounts.ach`, `bank_accounts.fedwire`, `bank_accounts.fps`, `bank_accounts.rtp`, `bank_accounts.sepa`, and `bank_accounts.swift` on enum `EventsV2CoreAccountIncludingConfigurationRecipientCapabilityStatusUpdatedEvent.updated_capability`
  * Add support for snapshot events `THREE_D_SECURE_AUTHENTICATION_CANCELED`, `THREE_D_SECURE_AUTHENTICATION_CHALLENGE_STARTED`, `THREE_D_SECURE_AUTHENTICATION_ERRORED`, `THREE_D_SECURE_AUTHENTICATION_FAILED`, `THREE_D_SECURE_AUTHENTICATION_REQUIRES_CHALLENGE`, `THREE_D_SECURE_AUTHENTICATION_REQUIRES_SUBMISSION`, and `THREE_D_SECURE_AUTHENTICATION_SUCCEEDED` with resource `ThreeDSecure.Authentication`
  * Add support for event notifications `V1CustomerDiscountSourceChangedEvent`, `V1EntitlementsActiveEntitlementSummaryEntitlementAddedEvent`, and `V1EntitlementsActiveEntitlementSummaryEntitlementRemovedEvent`
  * Add support for event notifications `V1CustomerSubscriptionActiveEvent`, `V1CustomerSubscriptionCancelAtChangedEvent`, `V1CustomerSubscriptionDefaultPaymentMethodChangedEvent`, `V1CustomerSubscriptionIncompleteEvent`, `V1CustomerSubscriptionIncompleteExpiredEvent`, `V1CustomerSubscriptionItemAddedEvent`, `V1CustomerSubscriptionItemPriceChangedEvent`, `V1CustomerSubscriptionItemQuantityChangedEvent`, `V1CustomerSubscriptionItemRemovedEvent`, `V1CustomerSubscriptionItemTaxRatesChangedEvent`, `V1CustomerSubscriptionPastDueEvent`, `V1CustomerSubscriptionTrialingEvent`, and `V1CustomerSubscriptionUnpaidEvent` with related object `Subscription`
  * Add support for event notifications `V1FinancialConnectionsAccountBalanceRefreshFailedEvent`, `V1FinancialConnectionsAccountBalanceRefreshSucceededEvent`, `V1FinancialConnectionsAccountInferredBalancesRefreshFailedEvent`, `V1FinancialConnectionsAccountInferredBalancesRefreshSucceededEvent`, `V1FinancialConnectionsAccountOwnershipRefreshFailedEvent`, `V1FinancialConnectionsAccountOwnershipRefreshSucceededEvent`, `V1FinancialConnectionsAccountRiskIntelligenceRefreshFailedEvent`, `V1FinancialConnectionsAccountRiskIntelligenceRefreshSucceededEvent`, `V1FinancialConnectionsAccountTransactionsRefreshFailedEvent`, and `V1FinancialConnectionsAccountTransactionsRefreshSucceededEvent` with related object `FinancialConnections.Account`
  * Add support for event notifications `V1InvoiceDiscountAddedEvent`, `V1InvoiceDiscountRemovedEvent`, `V1InvoiceLineItemAddedEvent`, `V1InvoiceLineItemPricingChangedEvent`, `V1InvoiceLineItemQuantityChangedEvent`, and `V1InvoiceLineItemRemovedEvent` with related object `Invoice`
  * Add support for event notifications `V1InvoicePaymentCanceledEvent` and `V1InvoicePaymentOpenEvent` with related object `InvoicePayment`
  * Add support for event notifications `V1InvoiceitemAmountChangedEvent`, `V1InvoiceitemDiscountAddedEvent`, and `V1InvoiceitemDiscountRemovedEvent` with related object `InvoiceItem`
  * Add support for event notifications `V1PriceActivatedEvent`, `V1PriceDeactivatedEvent`, `V1PriceLookupKeyChangedEvent`, and `V1PriceTaxBehaviorChangedEvent` with related object `Price`
  * Add support for event notifications `V1ProductActivatedEvent`, `V1ProductDeactivatedEvent`, `V1ProductDefaultPriceChangedEvent`, and `V1ProductTaxCodeChangedEvent` with related object `Product`
  * Add support for event notification `V1PromotionCodeFullyRedeemedEvent` with related object `PromotionCode`
  * Add support for event notifications `V1SubscriptionSchedulePhaseAddedEvent`, `V1SubscriptionSchedulePhaseDefaultTaxRatesChangedEvent`, `V1SubscriptionSchedulePhaseEndDateChangedEvent`, `V1SubscriptionSchedulePhaseRemovedEvent`, and `V1SubscriptionSchedulePhaseTrialEndChangedEvent` with related object `SubscriptionSchedule`
  * Add support for event notification `V2MoneyManagementAdjustmentCreatedEvent` with related object `V2.MoneyManagement.Adjustment`
  * Add support for event notifications `V2MoneyManagementFinancialAccountCreatedEvent` and `V2MoneyManagementFinancialAccountUpdatedEvent` with related object `V2.MoneyManagement.FinancialAccount`
  * Add support for event notifications `V2MoneyManagementFinancialAddressActivatedEvent` and `V2MoneyManagementFinancialAddressFailedEvent` with related object `V2.MoneyManagement.FinancialAddress`
  * Add support for event notifications `V2MoneyManagementInboundTransferAvailableEvent`, `V2MoneyManagementInboundTransferBankDebitFailedEvent`, `V2MoneyManagementInboundTransferBankDebitProcessingEvent`, `V2MoneyManagementInboundTransferBankDebitQueuedEvent`, `V2MoneyManagementInboundTransferBankDebitReturnedEvent`, and `V2MoneyManagementInboundTransferBankDebitSucceededEvent` with related object `V2.MoneyManagement.InboundTransfer`
  * Add support for event notifications `V2MoneyManagementOutboundPaymentCanceledEvent`, `V2MoneyManagementOutboundPaymentCreatedEvent`, `V2MoneyManagementOutboundPaymentFailedEvent`, `V2MoneyManagementOutboundPaymentPostedEvent`, `V2MoneyManagementOutboundPaymentReturnedEvent`, `V2MoneyManagementOutboundPaymentUnderReviewEvent`, and `V2MoneyManagementOutboundPaymentUpdatedEvent` with related object `V2.MoneyManagement.OutboundPayment`
  * Add support for event notifications `V2MoneyManagementPayoutIntentCanceledEvent`, `V2MoneyManagementPayoutIntentCreatedEvent`, `V2MoneyManagementPayoutIntentPendingEvent`, `V2MoneyManagementPayoutIntentPostedEvent`, `V2MoneyManagementPayoutIntentProcessingEvent`, `V2MoneyManagementPayoutIntentRequiresActionEvent`, and `V2MoneyManagementPayoutIntentUpdatedEvent` with related object `V2.MoneyManagement.PayoutIntent`
  * Add support for event notifications `V2MoneyManagementPayoutMethodCreatedEvent` and `V2MoneyManagementPayoutMethodUpdatedEvent` with related object `V2.MoneyManagement.PayoutMethod`
  * Add support for event notifications `V2MoneyManagementReceivedCreditAvailableEvent`, `V2MoneyManagementReceivedCreditFailedEvent`, `V2MoneyManagementReceivedCreditReturnedEvent`, and `V2MoneyManagementReceivedCreditSucceededEvent` with related object `V2.MoneyManagement.ReceivedCredit`
  * Add support for event notifications `V2MoneyManagementRecipientVerificationCreatedEvent` and `V2MoneyManagementRecipientVerificationUpdatedEvent` with related object `V2.MoneyManagement.RecipientVerification`
  * Add support for event notifications `V2MoneyManagementTransactionCreatedEvent` and `V2MoneyManagementTransactionUpdatedEvent` with related object `V2.MoneyManagement.Transaction`
  * Add support for error types `AlreadyCanceledException`, `BlockedByStripeException`, `CannotProceedException`, `CapabilityNotEnabledException`, `ControlledByAlternateResourceException`, `FeatureNotEnabledException`, `FinancialAccountNotOpenException`, `FxQuoteNeedsRefreshException`, `InsufficientFundsException`, `InvalidPaymentMethodException`, `InvalidPayoutMethodException`, `InvalidVaultedCredentialException`, `NotCancelableException`, `QuotaExceededException`, `RecipientNotNotifiableException`, `VerificationAttemptFailedException`, `VerificationExpiredException`, and `VerificationNotInitiatedException`
  * Add support for error codes `smart_disputes_not_available`, `subscription_update_trial_after_billing_cycle_anchor`, `three_d_secure_authentication_not_supported`, and `three_d_secure_authentication_upstream_error` on `Invoice.last_finalization_error`, `PaymentIntent.last_payment_error`, `SetupAttempt.setup_error`, `SetupIntent.last_setup_error`, `StripeError`, and `Terminal.Reader.action.api_error`

## <a id="22-0-0"></a>22.0.0 - 2026-09-30
This release changes the pinned API version to `2026-09-30.endive`.

* [#2144](https://github.com/stripe/stripe-php/pull/2144) Support `EventNotification`s with singleton related objects <!-- .hark/changes/2026-09-11_xavdid_singleton-related-object.change.md -->
* ⚠️ [#2148](https://github.com/stripe/stripe-php/pull/2148) Expand PHPDoc union parameter shapes <!-- .hark/changes/2026-09-15_unknown_expand-phpdoc-union-shapes.change.md -->
  - Request-parameter PHPDoc now describes the complete object and list shapes in unions instead of using a generic `array` type. This change affects documentation and static analysis only, but may produce new PHPStan or IDE diagnostics for arrays that do not match the documented types.
* [#2149](https://github.com/stripe/stripe-php/pull/2149) Allow suppressing Stripe notices <!-- .hark/changes/2026-09-15_zacchua_add-stripe-suppress-notices.change.md -->

  Set the `STRIPE_SUPPRESS_NOTICES` environment variable to `true` to suppress Stripe notices in test and sandbox environments when not running under a detected AI agent. Notices remain enabled by default and continue to be shown to AI agents.
* [#2151](https://github.com/stripe/stripe-php/pull/2151) Fix account scoping for event notification handler callback clients <!-- .hark/changes/2026-09-16_zacchua_fix-event-handler-account-scoping.change.md -->
  - Fix callback clients to use the event's Stripe context and preserve the original client's non-account configuration.
  - Fix API errors when using an event notification handler with a client configured with a Stripe account.
* ⚠️ [#2159](https://github.com/stripe/stripe-php/pull/2159) Drop support for PHP 7.2 and 7.3 <!-- .hark/changes/2026-09-25_unknown_drop-support-php-7-2-7-3.change.md -->
* ⚠️ [#2140](https://github.com/stripe/stripe-php/pull/2140) Update generated code <!-- .hark/changes/2026-09-30_stripe-openapi_3bd8c3a1.change.md -->
  * Add support for new resources `Apps.Install`, `ProductCatalog.TrialOffer`, `Tax.Location`, and `ThreeDSecure.Authentication`
  * Add support for `all`, `create`, `retrieve`, `uninstall`, and `update` methods on resource `Apps.Install`
  * Add support for `all`, `create`, `retrieve`, and `update` methods on resource `ProductCatalog.TrialOffer`
  * Add support for `all`, `create`, and `retrieve` methods on resource `Tax.Location`
  * Add support for `all`, `cancel`, `create`, `retrieve`, and `submit` methods on resource `ThreeDSecure.Authentication`
  * Add support for `pause` method on resource `Subscription`
  * Add support for new values `invalid_address_cmra_address` and `invalid_address_registered_agent_address` on enums `Account.future_requirements.errors[].code`, `Account.requirements.errors[].code`, `BankAccount.future_requirements.errors[].code`, `BankAccount.requirements.errors[].code`, `Capability.future_requirements.errors[].code`, `Capability.requirements.errors[].code`, `Person.future_requirements.errors[].code`, and `Person.requirements.errors[].code`
  * Add support for `performance_location` on `Tax.CalculationLineItem` and `Tax\Calculation.create().$params.line_item`
  * Add support for new value `performance` on enums `Tax.Calculation.shipping_cost.tax_breakdown[].sourcing`, `Tax.CalculationLineItem.tax_breakdown[].sourcing`, and `Tax.Transaction.shipping_cost.tax_breakdown[].sourcing`
  * Add support for new values `admissions_tax`, `attendance_tax`, `digital_excise_tax`, `entertainment_tax`, `gross_receipts_tax`, `hospitality_tax`, `luxury_tax`, `recycling_fee`, `resort_tax`, `tourism_tax`, and `utility_users_tax` on enums `Tax.Calculation.shipping_cost.tax_breakdown[].tax_rate_details.tax_type`, `Tax.Calculation.tax_breakdown[].tax_rate_details.tax_type`, `Tax.CalculationLineItem.tax_breakdown[].tax_rate_details.tax_type`, and `Tax.Transaction.shipping_cost.tax_breakdown[].tax_rate_details.tax_type`
  * Add support for `destination` on `Reserve.Hold`, `Reserve.Plan`, and `Reserve.Release`
  * Add support for `manual_release` on `Reserve.Plan`
  * Add support for new value `other` on enum `Reserve.Plan.status`
  * Add support for new values `manual_release` and `other` on enum `Reserve.Plan.type`
  * ⚠️ Add support for new value `hold_expired` on enum `Reserve.Release.reason`
  * ⚠️ Remove support for value `bulk_hold_expiry` from enum `Reserve.Release.reason`
  * Add support for `specified_commercial_transactions_act_url` on `Account.business_profile`, `Account.create().$params.business_profile`, and `Account.update().$params.business_profile`
  * Add support for `blik_recurring_payments` and `sequra_payments` on `Account.capabilities`, `Account.create().$params.capability`, `Account.update().$params.capability`, `V2.Core.Account.configuration.merchant.capabilities`, `V2\Core\Account.create().$params.configuration.merchant.capability`, and `V2\Core\Account.update().$params.configuration.merchant.capability`
  * Add support for `paypay_payments` on `Account.capabilities`, `Account.create().$params.capability`, `Account.create().$params.setting`, `Account.settings`, `Account.update().$params.capability`, and `Account.update().$params.setting`
  * Add support for `sepa_debit_payments` on `Account.create().$params.setting`, `V2\Core\Account.create().$params.configuration.merchant`, and `V2\Core\Account.update().$params.configuration.merchant`
  * Add support for new values `issuing_dispute_provisional_credit_reversal` and `issuing_dispute_provisional_credit` on enum `BalanceTransaction.type`
  * Add support for `paypay` on `Charge.payment_method_details`, `ConfirmationToken.create().$params.payment_method_datum`, `ConfirmationToken.payment_method_preview`, `PaymentAttemptRecord.payment_method_details`, `PaymentIntent.confirm().$params.payment_method_datum`, `PaymentIntent.confirm().$params.payment_method_option`, `PaymentIntent.create().$params.payment_method_datum`, `PaymentIntent.create().$params.payment_method_option`, `PaymentIntent.payment_method_options`, `PaymentIntent.update().$params.payment_method_datum`, `PaymentIntent.update().$params.payment_method_option`, `PaymentMethod.create().$params`, `PaymentMethodConfiguration.create().$params`, `PaymentMethodConfiguration.update().$params`, `PaymentMethodConfiguration`, `PaymentMethod`, `PaymentRecord.payment_method_details`, `SetupIntent.confirm().$params.payment_method_datum`, `SetupIntent.create().$params.payment_method_datum`, and `SetupIntent.update().$params.payment_method_datum`
  * Add support for `sequra` on `Charge.payment_method_details`, `Checkout.Session.payment_method_options`, `Checkout\Session.create().$params.payment_method_option`, `ConfirmationToken.create().$params.payment_method_datum`, `ConfirmationToken.payment_method_preview`, `PaymentAttemptRecord.payment_method_details`, `PaymentIntent.confirm().$params.payment_method_datum`, `PaymentIntent.confirm().$params.payment_method_option`, `PaymentIntent.create().$params.payment_method_datum`, `PaymentIntent.create().$params.payment_method_option`, `PaymentIntent.payment_method_options`, `PaymentIntent.update().$params.payment_method_datum`, `PaymentIntent.update().$params.payment_method_option`, `PaymentMethod.create().$params`, `PaymentMethodConfiguration.create().$params`, `PaymentMethodConfiguration.update().$params`, `PaymentMethodConfiguration`, `PaymentMethod`, `PaymentRecord.payment_method_details`, `SetupIntent.confirm().$params.payment_method_datum`, `SetupIntent.create().$params.payment_method_datum`, and `SetupIntent.update().$params.payment_method_datum`
  * Add support for `electronic_commerce_indicator` on `Charge.payment_method_details.card`
  * Change type of `Charge.payment_method_details.card.mandate` from `string` to `expandable($Mandate)`
  * Add support for `allowed_payment_method_types` on `Checkout.Session` and `Checkout\Session.create().$params`
  * ⚠️ Remove support for `payment_method_types` on `Checkout\Session.create().$params`, `PaymentIntent.confirm().$params`, `PaymentIntent.create().$params`, `PaymentIntent.update().$params`, `SetupIntent.create().$params`, and `SetupIntent.update().$params`
  * Add support for `tax_details` on `Checkout\Session.create().$params.line_item.price_datum.product_datum`, `Checkout\Session.update().$params.line_item.price_datum.product_datum`, `Invoice.add_lines().$params.line.price_datum.product_datum`, `Invoice.update_lines().$params.line.price_datum.product_datum`, `InvoiceLineItem.update().$params.price_datum.product_datum`, `PaymentLink.create().$params.line_item.price_datum.product_datum`, `Plan.create().$params.product`, `Price.create().$params.product_datum`, `Product.create().$params`, `Product.update().$params`, and `Product`
  * Add support for `blik` on `Checkout\Session.create().$params.payment_method_option`, `Invoice.create().$params.payment_setting.payment_method_option`, `Invoice.payment_settings.payment_method_options`, `Invoice.update().$params.payment_setting.payment_method_option`, `Mandate.payment_method_details`, `SetupAttempt.payment_method_details`, `SetupIntent.confirm().$params.payment_method_option`, `SetupIntent.create().$params.payment_method_option`, `SetupIntent.payment_method_options`, `SetupIntent.update().$params.payment_method_option`, `Subscription.create().$params.payment_setting.payment_method_option`, `Subscription.payment_settings.payment_method_options`, and `Subscription.update().$params.payment_setting.payment_method_option`
  * Change type of `Checkout\Session.create().$params.payment_method_option.bancontact.setup_future_usage`, `PaymentIntent.confirm().$params.payment_method_option.blik.setup_future_usage`, `PaymentIntent.create().$params.payment_method_option.blik.setup_future_usage`, and `PaymentIntent.update().$params.payment_method_option.blik.setup_future_usage` from `literal('none')` to `enum('none'|'off_session')`
  * ⚠️ Change type of `Checkout.Session.payment_method_options.bancontact.setup_future_usage` and `PaymentIntent.payment_method_options.blik.setup_future_usage` from `literal('none')` to `enum('none'|'off_session')`
  * Add support for new values `paypay` and `sequra` on enums `ConfirmationToken.payment_method_preview.type` and `PaymentMethod.type`
  * Add support for new values `apps.install.created`, `apps.install.deleted`, and `apps.install.updated` on enum `Event.type`
  * Add support for new values `expired` and `pending` on enum `FinancialConnections.Account.account_numbers[].status`
  * Add support for `country` on `FinancialConnections\Session.create().$params.filter`
  * ⚠️ Remove support for `countries` on `FinancialConnections.Session.filters` and `FinancialConnections\Session.create().$params.filter`
  * Add support for `invoicing_rules` on `InvoiceItem.update().$params` and `InvoiceItem`
  * Add support for `company_details` on `Invoice.create().$params.payment_setting.payment_method_option.billie`, `Invoice.payment_settings.payment_method_options.billie`, `Invoice.update().$params.payment_setting.payment_method_option.billie`, `PaymentIntent.confirm().$params.payment_method_option.billie`, `PaymentIntent.create().$params.payment_method_option.billie`, `PaymentIntent.payment_method_options.billie`, `PaymentIntent.update().$params.payment_method_option.billie`, `Subscription.create().$params.payment_setting.payment_method_option.billie`, `Subscription.payment_settings.payment_method_options.billie`, and `Subscription.update().$params.payment_setting.payment_method_option.billie`
  * Add support for `reference` on `Invoice.create().$params.payment_setting.payment_method_option.billie`, `Invoice.payment_settings.payment_method_options.billie`, `Invoice.update().$params.payment_setting.payment_method_option.billie`, `PaymentIntent.confirm().$params.payment_method_option.billie`, `PaymentIntent.create().$params.payment_method_option.billie`, `PaymentIntent.payment_method_options.billie`, and `PaymentIntent.update().$params.payment_method_option.billie`
  * Add support for `pause` on `Invoice.create_preview().$params.subscription_detail`
  * ⚠️ Change type of `Invoice.create_preview().$params.subscription_detail.billing_cycle_anchor` from `enum('now'|'unchanged') | DateTime` to `billing_cycle_anchor_param`
  * Add support for `current_trial` on `Invoice.create_preview().$params.subscription_detail.item`, `Subscription.create().$params.item`, `Subscription.update().$params.item`, `SubscriptionItem.create().$params`, `SubscriptionItem.update().$params`, and `SubscriptionItem`
  * Add support for `status_details` on `Invoice` and `Subscription`
  * Add support for new value `blik` on enums `Invoice.payment_settings.payment_method_types` and `Subscription.payment_settings.payment_method_types`
  * Add support for `india` on `Mandate.payment_method_details.card`
  * Add support for `momo` on `PaymentAttemptRecord.payment_method_details` and `PaymentRecord.payment_method_details`
  * Add support for new values `2.3.0` and `2.3.1` on enums `PaymentAttemptRecord.payment_method_details.card.three_d_secure.version` and `PaymentRecord.payment_method_details.card.three_d_secure.version`
  * Add support for `link` on `PaymentAttemptRecord.payment_method_details.card.wallet` and `PaymentRecord.payment_method_details.card.wallet`
  * Add support for `funding_source_group` on `PaymentAttemptRecord.payment_method_details.link` and `PaymentRecord.payment_method_details.link`
  * Add support for `mandate_options` on `PaymentIntent.confirm().$params.payment_method_option.blik`, `PaymentIntent.create().$params.payment_method_option.blik`, `PaymentIntent.payment_method_options.blik`, and `PaymentIntent.update().$params.payment_method_option.blik`
  * Add support for `payment_record` on `PaymentIntent`
  * Add support for new values `card_present` and `interac_present` on enums `PaymentIntent.allowed_payment_method_types` and `SetupIntent.allowed_payment_method_types`
  * Add support for new values `paypay` and `sequra` on enums `PaymentIntent.excluded_payment_method_types` and `SetupIntent.excluded_payment_method_types`
  * Add support for `expires_at` on `PaymentIntent.next_action.swish_handle_redirect_or_display_qr_code.qr_code`
  * Add support for new values `paypay` and `sequra` on enum `PaymentLink.payment_method_types`
  * ⚠️ Remove support for `payto` on `PaymentMethod.update().$params`
  * Add support for `canceled` on `PaymentRecord.report_payment().$params` and `PaymentRecord.report_payment_attempt().$params`
  * Add support for new value `rerouted` on enum `Radar.PaymentEvaluation.outcome.type`
  * Add support for `early_fraud_warning` and `fraudulent_dispute` on `Radar.PaymentEvaluation.signals`
  * ⚠️ Change type of `Radar.PaymentEvaluation.signals.fraudulent_payment.score` from `number` to `nullable(number)`
  * Add support for `pause_schedules` on `SubscriptionSchedule.create().$params`, `SubscriptionSchedule.update().$params`, and `SubscriptionSchedule`
  * ⚠️ Change type of `Subscription.resume().$params.billing_cycle_anchor` and `Subscription.update().$params.billing_cycle_anchor` from `enum('now'|'unchanged')` to `billing_cycle_anchor_param`
  * Add support for `billing_cycle_anchor` on `Subscription.create().$params.trial_setting.end_behavior`, `Subscription.trial_settings.end_behavior`, and `Subscription.update().$params.trial_setting.end_behavior`
  * Change `Subscription.create().$params.trial_setting.end_behavior.missing_payment_method` and `Subscription.update().$params.trial_setting.end_behavior.missing_payment_method` to be optional
  * Add support for `payment_behavior` on `Subscription.resume().$params`
  * Add support for `cancel_at_period_end` on `Subscription.pending_update`
  * ⚠️ Remove support for `igic` on `Tax.Registration.country_options.at`, `Tax.Registration.country_options.be`, `Tax.Registration.country_options.bg`, `Tax.Registration.country_options.cy`, `Tax.Registration.country_options.cz`, `Tax.Registration.country_options.de`, `Tax.Registration.country_options.dk`, `Tax.Registration.country_options.ee`, `Tax.Registration.country_options.es`, `Tax.Registration.country_options.fi`, `Tax.Registration.country_options.fr`, `Tax.Registration.country_options.gr`, `Tax.Registration.country_options.hr`, `Tax.Registration.country_options.hu`, `Tax.Registration.country_options.ie`, `Tax.Registration.country_options.it`, `Tax.Registration.country_options.lt`, `Tax.Registration.country_options.lu`, `Tax.Registration.country_options.lv`, `Tax.Registration.country_options.mt`, `Tax.Registration.country_options.nl`, `Tax.Registration.country_options.pl`, `Tax.Registration.country_options.pt`, `Tax.Registration.country_options.ro`, `Tax.Registration.country_options.se`, `Tax.Registration.country_options.si`, `Tax.Registration.country_options.sk`, `Tax\Registration.create().$params.country_option.at`, `Tax\Registration.create().$params.country_option.be`, `Tax\Registration.create().$params.country_option.bg`, `Tax\Registration.create().$params.country_option.cy`, `Tax\Registration.create().$params.country_option.cz`, `Tax\Registration.create().$params.country_option.de`, `Tax\Registration.create().$params.country_option.dk`, `Tax\Registration.create().$params.country_option.e`, `Tax\Registration.create().$params.country_option.ee`, `Tax\Registration.create().$params.country_option.fi`, `Tax\Registration.create().$params.country_option.fr`, `Tax\Registration.create().$params.country_option.gr`, `Tax\Registration.create().$params.country_option.hr`, `Tax\Registration.create().$params.country_option.hu`, `Tax\Registration.create().$params.country_option.ie`, `Tax\Registration.create().$params.country_option.it`, `Tax\Registration.create().$params.country_option.lt`, `Tax\Registration.create().$params.country_option.lu`, `Tax\Registration.create().$params.country_option.lv`, `Tax\Registration.create().$params.country_option.mt`, `Tax\Registration.create().$params.country_option.nl`, `Tax\Registration.create().$params.country_option.pl`, `Tax\Registration.create().$params.country_option.pt`, `Tax\Registration.create().$params.country_option.ro`, `Tax\Registration.create().$params.country_option.se`, `Tax\Registration.create().$params.country_option.si`, and `Tax\Registration.create().$params.country_option.sk`
  * Add support for `admissions_tax`, `attendance_tax`, `entertainment_tax`, `gross_receipts_tax`, `hospitality_tax`, `luxury_tax`, `resort_tax`, and `tourism_tax` on `Tax.Registration.country_options.us` and `Tax\Registration.create().$params.country_option.me`
  * Add support for new values `admissions_tax`, `attendance_tax`, `entertainment_tax`, `gross_receipts_tax`, `hospitality_tax`, `luxury_tax`, `resort_tax`, and `tourism_tax` on enum `Tax.Registration.country_options.us.type`
  * Add support for `requirements` on `TaxCode`
  * Add support for new values `digital_excise_tax` and `utility_users_tax` on enum `TaxRate.tax_type`
  * Add support for new value `rtp` on enum `Treasury.FinancialAccount.financial_addresses[].supported_networks`
  * Add support for new value `rtp` on enum `Treasury.ReceivedCredit.network`
  * ⚠️ Remove support for `configurations` on `V2.Core.AccountLink.use_case.account_onboarding`, `V2.Core.AccountLink.use_case.account_update`, `V2\Core\AccountLink.create().$params.use_case.account_onboarding`, and `V2\Core\AccountLink.create().$params.use_case.account_update`
  * Add support for new value `rejected` on enums `V2.Core.Account.configuration.customer.capabilities.automatic_indirect_tax.status`, `V2.Core.Account.configuration.merchant.capabilities.ach_debit_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.acss_debit_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.affirm_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.afterpay_clearpay_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.alma_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.amazon_pay_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.au_becs_debit_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.bacs_debit_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.bancontact_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.blik_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.boleto_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.card_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.cartes_bancaires_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.cashapp_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.eps_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.fpx_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.gb_bank_transfer_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.grabpay_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.ideal_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.jcb_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.jp_bank_transfer_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.kakao_pay_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.klarna_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.konbini_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.kr_card_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.link_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.mobilepay_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.multibanco_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.mx_bank_transfer_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.naver_pay_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.oxxo_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.p24_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.pay_by_bank_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.payco_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.paynow_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.promptpay_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.revolut_pay_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.samsung_pay_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.sepa_bank_transfer_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.sepa_debit_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.stripe_balance.payouts.status`, `V2.Core.Account.configuration.merchant.capabilities.sunbit_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.swish_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.twint_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.us_bank_transfer_payments.status`, `V2.Core.Account.configuration.merchant.capabilities.zip_payments.status`, `V2.Core.Account.configuration.recipient.capabilities.stripe_balance.payouts.status`, and `V2.Core.Account.configuration.recipient.capabilities.stripe_balance.stripe_transfers.status`
  * Add support for new values `rejected_fraud`, `rejected_incomplete_verification`, `rejected_listed`, `rejected_other`, `rejected_platform_fraud`, `rejected_platform_other`, `rejected_platform_terms_of_service`, and `rejected_terms_of_service` on enums `V2.Core.Account.configuration.customer.capabilities.automatic_indirect_tax.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.ach_debit_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.acss_debit_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.affirm_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.afterpay_clearpay_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.alma_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.amazon_pay_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.au_becs_debit_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.bacs_debit_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.bancontact_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.blik_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.boleto_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.card_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.cartes_bancaires_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.cashapp_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.eps_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.fpx_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.gb_bank_transfer_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.grabpay_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.ideal_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.jcb_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.jp_bank_transfer_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.kakao_pay_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.klarna_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.konbini_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.kr_card_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.link_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.mobilepay_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.multibanco_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.mx_bank_transfer_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.naver_pay_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.oxxo_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.p24_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.pay_by_bank_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.payco_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.paynow_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.promptpay_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.revolut_pay_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.samsung_pay_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.sepa_bank_transfer_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.sepa_debit_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.stripe_balance.payouts.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.sunbit_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.swish_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.twint_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.us_bank_transfer_payments.status_details[].code`, `V2.Core.Account.configuration.merchant.capabilities.zip_payments.status_details[].code`, `V2.Core.Account.configuration.recipient.capabilities.stripe_balance.payouts.status_details[].code`, and `V2.Core.Account.configuration.recipient.capabilities.stripe_balance.stripe_transfers.status_details[].code`
  * Add support for `satispay_payments` on `V2.Core.Account.configuration.merchant.capabilities`, `V2\Core\Account.create().$params.configuration.merchant.capability`, and `V2\Core\Account.update().$params.configuration.merchant.capability`
  * Add support for new values `invalid_address_cmra_address` and `invalid_address_registered_agent_address` on enums `V2.Core.Account.future_requirements.entries[].errors[].code` and `V2.Core.Account.requirements.entries[].errors[].code`
  * Add support for new values `blik_recurring_payments` and `satispay_payments` on enums `V2.Core.Account.future_requirements.entries[].impact.restricts_capabilities[].capability` and `V2.Core.Account.requirements.entries[].impact.restricts_capabilities[].capability`
  * Add support for `snapshot_event` on `V2.Core.Event`
  * Add support for new values `blik_recurring_payments`, `satispay_payments`, and `sequra_payments` on enum `EventsV2CoreAccountIncludingConfigurationMerchantCapabilityStatusUpdatedEvent.updated_capability`
  * Add support for snapshot events `APPS_INSTALL_CREATED`, `APPS_INSTALL_DELETED`, and `APPS_INSTALL_UPDATED` with resource `Apps.Install`
  * Add support for event notifications `V1AccountApplicationAuthorizedEvent`, `V1AccountApplicationDeauthorizedEvent`, `V1AccountExternalAccountCreatedEvent`, `V1AccountExternalAccountDeletedEvent`, `V1AccountExternalAccountUpdatedEvent`, `V1BillingPortalSessionCreatedEvent`, and `V1EntitlementsActiveEntitlementSummaryUpdatedEvent`
  * Add support for event notification `V1AccountUpdatedEvent` with related object `Account`
  * Add support for event notifications `V1ApplicationFeeCreatedEvent` and `V1ApplicationFeeRefundedEvent` with related object `ApplicationFee`
  * Add support for event notification `V1ApplicationFeeRefundUpdatedEvent` with related object `ApplicationFeeRefund`
  * Add support for event notification `V1BalanceAvailableEvent` with related object `Balance`
  * Add support for event notification `V1BalanceSettingsUpdatedEvent` with related object `BalanceSettings`
  * Add support for event notification `V1BillingAlertTriggeredEvent` with related object `Billing.Alert`
  * Add support for event notification `V1BillingCreditBalanceTransactionCreatedEvent` with related object `Billing.CreditBalanceTransaction`
  * Add support for event notifications `V1BillingCreditGrantCreatedEvent` and `V1BillingCreditGrantUpdatedEvent` with related object `Billing.CreditGrant`
  * Add support for event notifications `V1BillingMeterCreatedEvent`, `V1BillingMeterDeactivatedEvent`, `V1BillingMeterReactivatedEvent`, and `V1BillingMeterUpdatedEvent` with related object `Billing.Meter`
  * Add support for event notifications `V1BillingPortalConfigurationCreatedEvent` and `V1BillingPortalConfigurationUpdatedEvent` with related object `BillingPortal.Configuration`
  * Add support for event notification `V1CapabilityUpdatedEvent` with related object `Capability`
  * Add support for event notification `V1CashBalanceFundsAvailableEvent` with related object `CashBalance`
  * Add support for event notifications `V1ChargeCapturedEvent`, `V1ChargeExpiredEvent`, `V1ChargeFailedEvent`, `V1ChargePendingEvent`, `V1ChargeRefundedEvent`, `V1ChargeSucceededEvent`, and `V1ChargeUpdatedEvent` with related object `Charge`
  * Add support for event notifications `V1ChargeDisputeClosedEvent`, `V1ChargeDisputeCreatedEvent`, `V1ChargeDisputeFundsReinstatedEvent`, `V1ChargeDisputeFundsWithdrawnEvent`, and `V1ChargeDisputeUpdatedEvent` with related object `Dispute`
  * Add support for event notifications `V1ChargeRefundUpdatedEvent`, `V1RefundCreatedEvent`, `V1RefundFailedEvent`, and `V1RefundUpdatedEvent` with related object `Refund`
  * Add support for event notifications `V1CheckoutSessionAsyncPaymentFailedEvent`, `V1CheckoutSessionAsyncPaymentSucceededEvent`, `V1CheckoutSessionCompletedEvent`, and `V1CheckoutSessionExpiredEvent` with related object `Checkout.Session`
  * Add support for event notifications `V1ClimateOrderCanceledEvent`, `V1ClimateOrderCreatedEvent`, `V1ClimateOrderDelayedEvent`, `V1ClimateOrderDeliveredEvent`, and `V1ClimateOrderProductSubstitutedEvent` with related object `Climate.Order`
  * Add support for event notifications `V1ClimateProductCreatedEvent` and `V1ClimateProductPricingUpdatedEvent` with related object `Climate.Product`
  * Add support for event notifications `V1CouponCreatedEvent`, `V1CouponDeletedEvent`, and `V1CouponUpdatedEvent` with related object `Coupon`
  * Add support for event notifications `V1CreditNoteCreatedEvent`, `V1CreditNoteUpdatedEvent`, and `V1CreditNoteVoidedEvent` with related object `CreditNote`
  * Add support for event notifications `V1CustomerCreatedEvent`, `V1CustomerDeletedEvent`, and `V1CustomerUpdatedEvent` with related object `Customer`
  * Add support for event notifications `V1CustomerDiscountCreatedEvent`, `V1CustomerDiscountDeletedEvent`, and `V1CustomerDiscountUpdatedEvent` with related object `Discount`
  * Add support for event notifications `V1CustomerSubscriptionCreatedEvent`, `V1CustomerSubscriptionDeletedEvent`, `V1CustomerSubscriptionPausedEvent`, `V1CustomerSubscriptionPendingUpdateAppliedEvent`, `V1CustomerSubscriptionPendingUpdateExpiredEvent`, `V1CustomerSubscriptionResumedEvent`, `V1CustomerSubscriptionTrialWillEndEvent`, and `V1CustomerSubscriptionUpdatedEvent` with related object `Subscription`
  * Add support for event notifications `V1CustomerTaxIdCreatedEvent`, `V1CustomerTaxIdDeletedEvent`, and `V1CustomerTaxIdUpdatedEvent` with related object `TaxId`
  * Add support for event notification `V1CustomerCashBalanceTransactionCreatedEvent` with related object `CustomerCashBalanceTransaction`
  * Add support for event notification `V1FileCreatedEvent` with related object `File`
  * Add support for event notifications `V1FinancialConnectionsAccountAccountNumbersUpdatedEvent`, `V1FinancialConnectionsAccountCreatedEvent`, `V1FinancialConnectionsAccountDeactivatedEvent`, `V1FinancialConnectionsAccountDisconnectedEvent`, `V1FinancialConnectionsAccountExpectedDeactivationDateUpdatedEvent`, `V1FinancialConnectionsAccountReactivatedEvent`, `V1FinancialConnectionsAccountRefreshedBalanceEvent`, `V1FinancialConnectionsAccountRefreshedOwnershipEvent`, `V1FinancialConnectionsAccountRefreshedTransactionsEvent`, `V1FinancialConnectionsAccountSupportedPaymentMethodTypesUpdatedEvent`, `V1FinancialConnectionsAccountUpcomingAccountNumberExpiryEvent`, and `V1FinancialConnectionsAccountUpcomingDeactivationEvent` with related object `FinancialConnections.Account`
  * Add support for event notifications `V1IdentityVerificationSessionCanceledEvent`, `V1IdentityVerificationSessionCreatedEvent`, `V1IdentityVerificationSessionProcessingEvent`, `V1IdentityVerificationSessionRedactedEvent`, `V1IdentityVerificationSessionRequiresInputEvent`, and `V1IdentityVerificationSessionVerifiedEvent` with related object `Identity.VerificationSession`
  * Add support for event notifications `V1InvoiceCreatedEvent`, `V1InvoiceDeletedEvent`, `V1InvoiceFinalizationFailedEvent`, `V1InvoiceFinalizedEvent`, `V1InvoiceMarkedUncollectibleEvent`, `V1InvoiceOverdueEvent`, `V1InvoiceOverpaidEvent`, `V1InvoicePaidEvent`, `V1InvoicePaymentActionRequiredEvent`, `V1InvoicePaymentAttemptRequiredEvent`, `V1InvoicePaymentFailedEvent`, `V1InvoicePaymentSucceededEvent`, `V1InvoiceSentEvent`, `V1InvoiceUpcomingEvent`, `V1InvoiceUpdatedEvent`, `V1InvoiceVoidedEvent`, and `V1InvoiceWillBeDueEvent` with related object `Invoice`
  * Add support for event notification `V1InvoicePaymentPaidEvent` with related object `InvoicePayment`
  * Add support for event notifications `V1InvoiceitemCreatedEvent` and `V1InvoiceitemDeletedEvent` with related object `InvoiceItem`
  * Add support for event notifications `V1IssuingAuthorizationCreatedEvent`, `V1IssuingAuthorizationRequestEvent`, and `V1IssuingAuthorizationUpdatedEvent` with related object `Issuing.Authorization`
  * Add support for event notifications `V1IssuingCardCreatedEvent` and `V1IssuingCardUpdatedEvent` with related object `Issuing.Card`
  * Add support for event notifications `V1IssuingCardholderCreatedEvent` and `V1IssuingCardholderUpdatedEvent` with related object `Issuing.Cardholder`
  * Add support for event notifications `V1IssuingDisputeClosedEvent`, `V1IssuingDisputeCreatedEvent`, `V1IssuingDisputeFundsReinstatedEvent`, `V1IssuingDisputeFundsRescindedEvent`, `V1IssuingDisputeSubmittedEvent`, and `V1IssuingDisputeUpdatedEvent` with related object `Issuing.Dispute`
  * Add support for event notifications `V1IssuingPersonalizationDesignActivatedEvent`, `V1IssuingPersonalizationDesignDeactivatedEvent`, `V1IssuingPersonalizationDesignRejectedEvent`, and `V1IssuingPersonalizationDesignUpdatedEvent` with related object `Issuing.PersonalizationDesign`
  * Add support for event notifications `V1IssuingTokenCreatedEvent` and `V1IssuingTokenUpdatedEvent` with related object `Issuing.Token`
  * Add support for event notifications `V1IssuingTransactionCreatedEvent`, `V1IssuingTransactionPurchaseDetailsReceiptUpdatedEvent`, and `V1IssuingTransactionUpdatedEvent` with related object `Issuing.Transaction`
  * Add support for event notification `V1MandateUpdatedEvent` with related object `Mandate`
  * Add support for event notifications `V1PaymentIntentAmountCapturableUpdatedEvent`, `V1PaymentIntentCanceledEvent`, `V1PaymentIntentCreatedEvent`, `V1PaymentIntentPartiallyFundedEvent`, `V1PaymentIntentPaymentFailedEvent`, `V1PaymentIntentProcessingEvent`, `V1PaymentIntentRequiresActionEvent`, and `V1PaymentIntentSucceededEvent` with related object `PaymentIntent`
  * Add support for event notifications `V1PaymentLinkCreatedEvent` and `V1PaymentLinkUpdatedEvent` with related object `PaymentLink`
  * Add support for event notifications `V1PaymentMethodAttachedEvent`, `V1PaymentMethodAutomaticallyUpdatedEvent`, `V1PaymentMethodDetachedEvent`, and `V1PaymentMethodUpdatedEvent` with related object `PaymentMethod`
  * Add support for event notifications `V1PayoutCanceledEvent`, `V1PayoutCreatedEvent`, `V1PayoutFailedEvent`, `V1PayoutPaidEvent`, `V1PayoutReconciliationCompletedEvent`, and `V1PayoutUpdatedEvent` with related object `Payout`
  * Add support for event notifications `V1PersonCreatedEvent`, `V1PersonDeletedEvent`, and `V1PersonUpdatedEvent` with related object `Person`
  * Add support for event notifications `V1PlanCreatedEvent`, `V1PlanDeletedEvent`, and `V1PlanUpdatedEvent` with related object `Plan`
  * Add support for event notifications `V1PriceCreatedEvent`, `V1PriceDeletedEvent`, and `V1PriceUpdatedEvent` with related object `Price`
  * Add support for event notifications `V1ProductCreatedEvent`, `V1ProductDeletedEvent`, and `V1ProductUpdatedEvent` with related object `Product`
  * Add support for event notifications `V1PromotionCodeCreatedEvent` and `V1PromotionCodeUpdatedEvent` with related object `PromotionCode`
  * Add support for event notifications `V1QuoteAcceptedEvent`, `V1QuoteCanceledEvent`, `V1QuoteCreatedEvent`, and `V1QuoteFinalizedEvent` with related object `Quote`
  * Add support for event notifications `V1RadarEarlyFraudWarningCreatedEvent` and `V1RadarEarlyFraudWarningUpdatedEvent` with related object `Radar.EarlyFraudWarning`
  * Add support for event notifications `V1ReviewClosedEvent` and `V1ReviewOpenedEvent` with related object `Review`
  * Add support for event notifications `V1SetupIntentCanceledEvent`, `V1SetupIntentCreatedEvent`, `V1SetupIntentRequiresActionEvent`, `V1SetupIntentSetupFailedEvent`, and `V1SetupIntentSucceededEvent` with related object `SetupIntent`
  * Add support for event notification `V1SigmaScheduledQueryRunCreatedEvent` with related object `Sigma.ScheduledQueryRun`
  * Add support for event notifications `V1SourceCanceledEvent`, `V1SourceChargeableEvent`, `V1SourceFailedEvent`, and `V1SourceRefundAttributesRequiredEvent` with related object `Source`
  * Add support for event notifications `V1SubscriptionScheduleAbortedEvent`, `V1SubscriptionScheduleCanceledEvent`, `V1SubscriptionScheduleCompletedEvent`, `V1SubscriptionScheduleCreatedEvent`, `V1SubscriptionScheduleExpiringEvent`, `V1SubscriptionScheduleReleasedEvent`, and `V1SubscriptionScheduleUpdatedEvent` with related object `SubscriptionSchedule`
  * Add support for event notification `V1TaxSettingsUpdatedEvent` with related object `Tax.Settings`
  * Add support for event notifications `V1TaxRateCreatedEvent` and `V1TaxRateUpdatedEvent` with related object `TaxRate`
  * Add support for event notifications `V1TerminalReaderActionFailedEvent`, `V1TerminalReaderActionSucceededEvent`, and `V1TerminalReaderActionUpdatedEvent` with related object `Terminal.Reader`
  * Add support for event notifications `V1TestHelpersTestClockAdvancingEvent`, `V1TestHelpersTestClockCreatedEvent`, `V1TestHelpersTestClockDeletedEvent`, `V1TestHelpersTestClockInternalFailureEvent`, and `V1TestHelpersTestClockReadyEvent` with related object `TestHelpers.TestClock`
  * Add support for event notifications `V1TopupCanceledEvent`, `V1TopupCreatedEvent`, `V1TopupFailedEvent`, `V1TopupReversedEvent`, and `V1TopupSucceededEvent` with related object `Topup`
  * Add support for event notifications `V1TransferCreatedEvent`, `V1TransferReversedEvent`, and `V1TransferUpdatedEvent` with related object `Transfer`
  * Add support for error codes `dispute_evidence_page_limit_exceeded`, `financial_connections_consent_locale_invalid`, `financial_connections_consent_locale_unsupported`, and `payment_evaluation_on_api_version_not_supported` on `Invoice.last_finalization_error`, `PaymentIntent.last_payment_error`, `SetupAttempt.setup_error`, `SetupIntent.last_setup_error`, `StripeError`, and `Terminal.Reader.action.api_error`
* [#2165](https://github.com/stripe/stripe-php/pull/2165) Update generated code <!-- .hark/changes/2026-09-30_stripe-openapi_5155e3a7.change.md -->
  * Release specs are identical.

## <a id="21-3-2"></a>21.3.2 - 2026-09-09
* [#2142](https://github.com/stripe/stripe-php/pull/2142) Validate that webhook secrets are non-empty <!-- .hark/changes/2026-09-09_xavdid_validate-webhook-secrets.change.md -->

## <a id="21-3-1"></a>21.3.1 - 2026-09-01
* [#2138](https://github.com/stripe/stripe-php/pull/2138) Harden API requestor code against malicious URLs <!-- .hark/changes/2026-08-31_xavdid_harden-api-requestor.change.md -->

## <a id="21-3-0"></a>21.3.0 - 2026-08-26
This release changes the pinned API version to `2026-08-26.dahlia`.

* [#2124](https://github.com/stripe/stripe-php/pull/2124) Add new `EventNotificationHandler` class for better thin event management <!-- .hark/changes/2026-08-19_xavdid_add-new-eventnotific.change.md -->
  - We've been putting a lot of time into rethinking the event handling experience in the SDKs. This new class is the culmination [of that effort](https://stripe.dev/blog/event-notification-handlers-thin-events).
  - They're designed for a tight coupling with both `StripeClient` and the fully-typed nature of [thin events](https://docs.stripe.com/events/how-events-work#thin-events). This delivers painless event destination upgrades, in-editor checks for common mistakes, and better code modularity.
  - Now that we've released [thin event notifications for v1 objects](https://docs.stripe.com/changelog#2026-08-26.dahlia), these new handlers are our recommended path for all integrations using thin event notifications.
  - See more detailed docs here: https://docs.stripe.com/events/manage-webhook-endpoints#event-notification-handlers
* [#2113](https://github.com/stripe/stripe-php/pull/2113) Support discriminated unions in the V2 runtime and fix array coercion <!-- .hark/changes/2026-08-25_jar_support-discriminate-unions.change.md -->
  - Adds support for `nullable` and `discriminatedUnion` field encodings in the V2 coercion runtime, so `int64` and `decimal` fields wrapped in those schema kinds convert correctly.
  - Encoding a V2 request throws `\Stripe\Exception\InvalidArgumentException` when a polymorphic (discriminated union) parameter is missing its discriminator field, or that field is not a string.
  - Fixes `int64_string` and `decimal_string` fields inside arrays not being coerced in either direction.
* ⚠️ [#2118](https://github.com/stripe/stripe-php/pull/2118) Update generated code <!-- .hark/changes/2026-08-26_stripe-openapi_update-generated-code.change.md -->
  * Add support for new resource `Billing.FeedbackOption`
  * Add support for `all`, `create`, `deactivate`, `retrieve`, and `update` methods on resource `Billing.FeedbackOption`
  * Add support for `payment_method_settings` on `AccountSession.components` and `AccountSession.create().$params.component`
  * Add support for `feedback_options` on `BillingPortal.Configuration.features.subscription_cancel.cancellation_reason`, `BillingPortal\Configuration.create().$params.feature.subscription_cancel.cancellation_reason`, and `BillingPortal\Configuration.update().$params.feature.subscription_cancel.cancellation_reason`
  * Add support for `customer_update` on `BillingPortal.Session.flow`
  * Add support for new value `customer_update` on enum `BillingPortal.Session.flow.type`
  * Add support for `funding_source_group` on `Charge.payment_method_details.card.wallet.link` and `Charge.payment_method_details.link`
  * Add support for `funding_types_blocked` on `Checkout.Session.payment_method_options.card.restrictions` and `Checkout\Session.create().$params.payment_method_option.card.restriction`
  * Add support for `metadata` on `ConfirmationToken`
  * Add support for `active_entitlements` and `customer_portal` on `CustomerSession.components` and `CustomerSession.create().$params.component`
  * Add support for `country` on `FinancialConnections.Session.filters`
  * Add support for `frozen_fields` on `InvoiceItem`
  * Add support for `billie` on `Invoice.create().$params.payment_setting.payment_method_option`, `Invoice.payment_settings.payment_method_options`, `Invoice.update().$params.payment_setting.payment_method_option`, `Subscription.create().$params.payment_setting.payment_method_option`, `Subscription.payment_settings.payment_method_options`, and `Subscription.update().$params.payment_setting.payment_method_option`
  * Add support for new value `billie` on enums `Invoice.payment_settings.payment_method_types` and `Subscription.payment_settings.payment_method_types`
  * ⚠️ Remove support for `cryptogram` on `PaymentAttemptRecord.payment_method_details.card.three_d_secure` and `PaymentRecord.payment_method_details.card.three_d_secure`
  * Add support for new value `touch_n_go` on enums `PaymentIntent.allowed_payment_method_types` and `SetupIntent.allowed_payment_method_types`
  * Change `PaymentIntent.allowed_payment_method_types` and `SetupIntent.allowed_payment_method_types` to be required
  * Add support for `application_fee_amount`, `application_fee_percent`, `on_behalf_of`, and `transfer_data` on `PaymentLink.update().$params`
  * Add support for `feedback_option` on `Subscription.cancel().$params.cancellation_detail`, `Subscription.cancellation_details`, and `Subscription.update().$params.cancellation_detail`
  * Add support for `igic` on `Tax.Registration.country_options.at`, `Tax.Registration.country_options.be`, `Tax.Registration.country_options.bg`, `Tax.Registration.country_options.cy`, `Tax.Registration.country_options.cz`, `Tax.Registration.country_options.de`, `Tax.Registration.country_options.dk`, `Tax.Registration.country_options.ee`, `Tax.Registration.country_options.es`, `Tax.Registration.country_options.fi`, `Tax.Registration.country_options.fr`, `Tax.Registration.country_options.gr`, `Tax.Registration.country_options.hr`, `Tax.Registration.country_options.hu`, `Tax.Registration.country_options.ie`, `Tax.Registration.country_options.it`, `Tax.Registration.country_options.lt`, `Tax.Registration.country_options.lu`, `Tax.Registration.country_options.lv`, `Tax.Registration.country_options.mt`, `Tax.Registration.country_options.nl`, `Tax.Registration.country_options.pl`, `Tax.Registration.country_options.pt`, `Tax.Registration.country_options.ro`, `Tax.Registration.country_options.se`, `Tax.Registration.country_options.si`, `Tax.Registration.country_options.sk`, `Tax\Registration.create().$params.country_option.at`, `Tax\Registration.create().$params.country_option.be`, `Tax\Registration.create().$params.country_option.bg`, `Tax\Registration.create().$params.country_option.cy`, `Tax\Registration.create().$params.country_option.cz`, `Tax\Registration.create().$params.country_option.de`, `Tax\Registration.create().$params.country_option.dk`, `Tax\Registration.create().$params.country_option.e`, `Tax\Registration.create().$params.country_option.ee`, `Tax\Registration.create().$params.country_option.fi`, `Tax\Registration.create().$params.country_option.fr`, `Tax\Registration.create().$params.country_option.gr`, `Tax\Registration.create().$params.country_option.hr`, `Tax\Registration.create().$params.country_option.hu`, `Tax\Registration.create().$params.country_option.ie`, `Tax\Registration.create().$params.country_option.it`, `Tax\Registration.create().$params.country_option.lt`, `Tax\Registration.create().$params.country_option.lu`, `Tax\Registration.create().$params.country_option.lv`, `Tax\Registration.create().$params.country_option.mt`, `Tax\Registration.create().$params.country_option.nl`, `Tax\Registration.create().$params.country_option.pl`, `Tax\Registration.create().$params.country_option.pt`, `Tax\Registration.create().$params.country_option.ro`, `Tax\Registration.create().$params.country_option.se`, `Tax\Registration.create().$params.country_option.si`, and `Tax\Registration.create().$params.country_option.sk`
  * Add support for error codes `authentication_failure`, `capability_not_active`, `expired_payment_method`, `incorrect_postal_code`, `invalid_canceled_subscription_fields`, and `payment_method_restricted` on `Invoice.last_finalization_error`, `PaymentIntent.last_payment_error`, `SetupAttempt.setup_error`, `SetupIntent.last_setup_error`, `StripeError`, and `Terminal.Reader.action.api_error`

## <a id="21-2-1"></a>21.2.1 - 2026-08-20
* [#2126](https://github.com/stripe/stripe-php/pull/2126) Don't emit agent hint during tests. <!-- .hark/changes/2026-08-20_xavdid_don-t-emit.change.md -->

## <a id="21-2-0"></a>21.2.0 - 2026-08-10
* [#2112](https://github.com/stripe/stripe-php/pull/2112) Add `stripe.major_api_version` constant <!-- .hark/changes/2026-07-31_xavdid_add-stripe-majorapivers.change.md -->
* [#2117](https://github.com/stripe/stripe-php/pull/2117) Emit Claude Code plugin hint at module load time <!-- .hark/changes/2026-08-07_johno_emit-claude-code.change.md -->
* [#2105](https://github.com/stripe/stripe-php/pull/2105) add/adjust event parsing helpers <!-- .hark/changes/2026-08-07_xavdid_add-adjust-event.change.md -->
  - Added methods that return their respective `Event`/`EventNotification` class instances without verifying authenticity. Use them when you've previously verified an event (e.g. you verified, put the event in a queue, and are now processing). Supports events from [AWS EventBridge](https://docs.stripe.com/event-destinations/eventbridge) and [Azure Event Grid](https://docs.stripe.com/event-destinations/eventgrid) natively.
    - `Webhook::constructEventWithoutVerification($payload)`
    - `BaseStripeClient::constructEventWithoutVerification($payload)`
    - `BaseStripeClient::parseEventNotificationWithoutVerification($payload)`
  - Added `WebhookSignature::generateSignatureHeader($payload, $secret, $timestamp = null)`, which computes a full `Stripe-Signature` header for the given payload. Useful for unit tests!
* [#2119](https://github.com/stripe/stripe-php/pull/2119) Surface `object` property on `EventNotification` <!-- .hark/changes/2026-08-07_xavdid_surface-object-property.change.md -->
* [#2115](https://github.com/stripe/stripe-php/pull/2115) Fix v2 timestamp phpdoc type annotations <!-- .hark/changes/2026-08-07_zacchua_fix-v2-timestamp.change.md -->

## <a id="21-1-1"></a>21.1.1 - 2026-07-30
* [#2110](https://github.com/stripe/stripe-php/pull/2110) suppress warnings when we can't access a directory <!-- .hark/changes/2026-07-30_xavdid_suppress-warnings-can.change.md -->

## <a id="21-1-0"></a>21.1.0 - 2026-07-29
This release changes the pinned API version to `2026-07-29.dahlia`.

* [#2106](https://github.com/stripe/stripe-php/pull/2106) Update generated code <!-- .hark/changes/2026-07-29_stripe-openapi_update-generated-code.change.md -->
  * Add support for new resource `FinancialConnections.Authorization`
  * Add support for `unreject` method on resource `Account`
  * Add support for `all` method on resource `PaymentRecord`
  * Add support for new values `mass_transit_parking_tax` and `parking_tax` on enums `Tax.Calculation.shipping_cost.tax_breakdown[].tax_rate_details.tax_type`, `Tax.Calculation.tax_breakdown[].tax_rate_details.tax_type`, `Tax.CalculationLineItem.tax_breakdown[].tax_rate_details.tax_type`, `Tax.Transaction.shipping_cost.tax_breakdown[].tax_rate_details.tax_type`, and `TaxRate.tax_type`
  * Add support for new value `chaps` on enums `FundingInstructions.bank_transfer.financial_addresses[].supported_networks` and `PaymentIntent.next_action.display_bank_transfer_instructions.financial_addresses[].supported_networks`
  * Add support for `smart_disputes_management` on `AccountSession.components.disputes_list.features`, `AccountSession.components.payment_details.features`, `AccountSession.components.payment_disputes.features`, `AccountSession.components.payments.features`, `AccountSession.create().$params.component.disputes_list.feature`, `AccountSession.create().$params.component.payment.feature`, `AccountSession.create().$params.component.payment_detail.feature`, and `AccountSession.create().$params.component.payment_dispute.feature`
  * Add support for `administrative_address` and `principal_place_of_business` on `Account.company`, `Account.create().$params.company`, `Account.update().$params.company`, and `Token.create().$params.account.company`
  * Add support for `sepa_debit_payments` on `Account.update().$params.setting`
  * Remove support for `proof_of_registration` on `Account.create().$params.document`.  This field was limited-use and is being deprecated.
  * Add support for `payouts_action` on `Account.reject().$params`
  * Add support for new value `data_share_only` on enums `Charge.payment_method_details.card.three_d_secure.result`, `PaymentAttemptRecord.payment_method_details.card.three_d_secure.result`, `PaymentRecord.payment_method_details.card.three_d_secure.result`, and `SetupAttempt.payment_method_details.card.three_d_secure.result`
  * Add support for new values `bnp_paribas`, `citibank`, and `mbsb_bank` on enums `Charge.payment_method_details.fpx.bank`, `ConfirmationToken.payment_method_preview.fpx.bank`, `PaymentAttemptRecord.payment_method_details.fpx.bank`, `PaymentMethod.fpx.bank`, and `PaymentRecord.payment_method_details.fpx.bank`
  * Remove support for `dynamic_tax_rates` on `Checkout\Session.create().$params.line_item`.  This field was limited-use and is being deprecated.
  * Add support for `setup_future_usage` on `Checkout.Session.payment_method_options.payco`, `Checkout.Session.payment_method_options.samsung_pay`, `Checkout\Session.create().$params.payment_method_option.payco`, `Checkout\Session.create().$params.payment_method_option.samsung_pay`, `PaymentIntent.confirm().$params.payment_method_option.payco`, `PaymentIntent.confirm().$params.payment_method_option.samsung_pay`, `PaymentIntent.create().$params.payment_method_option.payco`, `PaymentIntent.create().$params.payment_method_option.samsung_pay`, `PaymentIntent.payment_method_options.payco`, `PaymentIntent.payment_method_options.samsung_pay`, `PaymentIntent.update().$params.payment_method_option.payco`, `PaymentIntent.update().$params.payment_method_option.samsung_pay`, and `PaymentLink.update().$params.payment_intent_datum`
  * Add support for new value `ic_nif` on enums `Checkout.Session.customer_details.tax_ids[].type`, `Invoice.customer_tax_ids[].type`, `Tax.Calculation.customer_details.tax_ids[].type`, `Tax.Transaction.customer_details.tax_ids[].type`, and `TaxId.type`
  * Add support for `network` on `Dispute.payment_method_details.card`
  * Add support for new values `financial_connections.account.expected_deactivation_date_updated`, `financial_connections.account.supported_payment_method_types_updated`, `financial_connections.account.upcoming_deactivation`, `financial_connections.authorization.expected_deactivation_date_updated`, and `financial_connections.authorization.upcoming_deactivation` on enum `Event.type`
  * Add support for `limits` and `manual_entry` on `FinancialConnections.Session` and `FinancialConnections\Session.create().$params`
  * Add support for `require_payment_method_support` on `FinancialConnections.Session.filters` and `FinancialConnections\Session.create().$params.filter`
  * Add support for `bank_account_token` on `FinancialConnections.Session`
  * Add support for `metadata` on `Invoice.create_preview().$params.subscription_detail`
  * Add support for new values `alipay` and `mb_way` on enums `Invoice.payment_settings.payment_method_types` and `Subscription.payment_settings.payment_method_types`
  * Add support for new value `stripe_internal_error` on enum `Issuing.Authorization.request_history[].reason`
  * Add support for `business_name` on `Issuing.Card.shipping`, `Issuing\Card.create().$params.shipping`, and `Issuing\Card.update().$params.shipping`
  * Add support for new value `correos` on enum `Issuing.Card.shipping.carrier`
  * Add support for `allowed_payment_method_types` on `PaymentIntent.confirm().$params`, `PaymentIntent.create().$params`, `PaymentIntent.update().$params`, `PaymentIntent`, `SetupIntent.confirm().$params`, `SetupIntent.create().$params`, `SetupIntent.update().$params`, and `SetupIntent`
  * Add support for `referrer` on `PaymentIntent.confirm().$params.radar_option` and `PaymentIntent.create().$params.radar_option`
  * Add support for `consent_collection` and `shipping_options` on `PaymentLink.update().$params`
  * Add support for `custom_fields`, `description`, and `footer` on `Quote.create().$params.invoice_setting`, `Quote.invoice_settings`, `Quote.update().$params.invoice_setting`, `SubscriptionSchedule.create().$params.default_setting.invoice_setting`, `SubscriptionSchedule.create().$params.phase.invoice_setting`, `SubscriptionSchedule.default_settings.invoice_settings`, `SubscriptionSchedule.phases[].invoice_settings`, `SubscriptionSchedule.update().$params.default_setting.invoice_setting`, and `SubscriptionSchedule.update().$params.phase.invoice_setting`
  * Add support for `customer_account` and `customer` on `Refund`
  * Add support for `payment_method` on `Refund` and `Topup`
  * Add support for `trial` on `SubscriptionSchedule.phases[]`
  * Add support for `mass_transit_parking_tax` and `parking_tax` on `Tax.Registration.country_options.us` and `Tax\Registration.create().$params.country_option.me`
  * Add support for new values `mass_transit_parking_tax` and `parking_tax` on enum `Tax.Registration.country_options.us.type`
  * Add support for `initiated_by` and `payment_method_options` on `Topup`
  * Add support for `additional_addresses` on `V2.Core.Account.identity.business_details`, `V2\Core\Account.create().$params.identity.business_detail`, `V2\Core\Account.update().$params.identity.business_detail`, and `V2\Core\AccountToken.create().$params.identity.business_detail`
  * Add support for snapshot events `FINANCIAL_CONNECTIONS_ACCOUNT_EXPECTED_DEACTIVATION_DATE_UPDATED`, `FINANCIAL_CONNECTIONS_ACCOUNT_SUPPORTED_PAYMENT_METHOD_TYPES_UPDATED`, and `FINANCIAL_CONNECTIONS_ACCOUNT_UPCOMING_DEACTIVATION` with resource `FinancialConnections.Account`
  * Add support for snapshot events `FINANCIAL_CONNECTIONS_AUTHORIZATION_EXPECTED_DEACTIVATION_DATE_UPDATED` and `FINANCIAL_CONNECTIONS_AUTHORIZATION_UPCOMING_DEACTIVATION` with resource `FinancialConnections.Authorization`

## <a id="21-0-0"></a>21.0.0 - 2026-07-15
This release **does not** change the pinned API version. It's still `2026-06-24.dahlia`. 

We're releasing it as a major out of an abundance of caution, but it should be functionally a patch release for most users. See below.

* [#2095](https://github.com/stripe/stripe-php/pull/2095) Remove unused Retry-After header support <!-- .hark/changes/2026-07-10_xavdid_remove-unused-retry.change.md -->
* ⚠️ [#2097](https://github.com/stripe/stripe-php/pull/2097) Correctly type properties on `ErrorObject` <!-- .hark/changes/2026-07-13_xavdid_correctly-type-properties.change.md -->
  * the properties of `ErrorObject` were typed as `string` when many of them should have been `null|string`. If you (or your typechecker) were treating these as plain strings, you'll need to be more defensive in your code.
  * to be clear: no runtime code has changed, we've just made the types more accurate. We didn't want to break any builds in a patch version, so this is released as a major
* [#2098](https://github.com/stripe/stripe-php/pull/2098) Replace source hash with Telemetry UUID <!-- .hark/changes/2026-07-16_xavdid_replace-source-hash.change.md -->

## <a id="20-3-1"></a>20.3.1 - 2026-07-09
* [#2093](https://github.com/stripe/stripe-php/pull/2093) Add TStripeObject to iterator PHPDoc comments <!-- .hark/changes/2026-07-08_zacchua_add-tstripeobjec-iterator.change.md -->
  - Fixed: PHPStan no longer infers iterated Collection values as `mixed`; loop variables are now correctly typed as the collection's generic type parameter

## <a id="20-3-0"></a>20.3.0 - 2026-06-24
This release changes the pinned API version to `2026-06-24.dahlia`.

* ⚠️ [#2088](https://github.com/stripe/stripe-php/pull/2088) Update generated code <!-- .hark/changes/2026-06-24_stripe-openapi_update-generated-code.change.md -->
  * Add support for `release_details` on `Reserve.Hold`
  * Add support for new value `tax_fund` on enum `BalanceTransaction.type`
  * Change `Billing.CreditGrant.priority` to be required
  * Add support for `buyer_id` on `Charge.payment_method_details.bizum`, `ConfirmationToken.payment_method_preview.bizum`, `ConfirmationToken.payment_method_preview.blik`, `PaymentAttemptRecord.payment_method_details.bizum`, `PaymentMethod.bizum`, `PaymentMethod.blik`, and `PaymentRecord.payment_method_details.bizum`
  * Add support for `transaction_link_id` on `Charge.payment_method_details.card`
  * Add support for new value `sui` on enums `Charge.payment_method_details.crypto.network`, `PaymentAttemptRecord.payment_method_details.crypto.network`, and `PaymentRecord.payment_method_details.crypto.network`
  * Add support for new value `usdsui` on enums `Charge.payment_method_details.crypto.token_currency`, `PaymentAttemptRecord.payment_method_details.crypto.token_currency`, and `PaymentRecord.payment_method_details.crypto.token_currency`
  * Add support for `fingerprint` on `Charge.payment_method_details.pix`, `ConfirmationToken.payment_method_preview.pix`, `PaymentMethod.pix`, and `SetupAttempt.payment_method_details.pix`
  * Add support for `sunbit` on `Checkout.Session.payment_method_options`, `Checkout\Session.create().$params.payment_method_option`, `PaymentIntent.confirm().$params.payment_method_option`, `PaymentIntent.create().$params.payment_method_option`, `PaymentIntent.payment_method_options`, and `PaymentIntent.update().$params.payment_method_option`
  * Add support for `billing_cycle_anchor_config` on `Checkout\Session.create().$params.subscription_datum`
  * Add support for `wechat_pay` on `Checkout.Session.payment_method_options`
  * Add support for `mastercard_compliance` on `Dispute.evidence.enhanced_evidence`, `Dispute.evidence_details.enhanced_eligibility`, and `Dispute.update().$params.evidence.enhanced_evidence`
  * Add support for new value `mastercard_compliance` on enum `Dispute.enhanced_eligibility_types`
  * Add support for `status_details` on `FinancialConnections.Account`
  * Add support for new value `validated` on enum `Identity.VerificationSession.redaction.status`
  * Add support for new value `satispay` on enums `Invoice.payment_settings.payment_method_types` and `Subscription.payment_settings.payment_method_types`
  * ⚠️ Remove support for `stored_credential_usage` on `PaymentAttemptRecord.payment_method_details.card` and `PaymentRecord.payment_method_details.card`
  * ⚠️ Change `PaymentAttemptRecord.payment_method_details.card.description` and `PaymentRecord.payment_method_details.card.description` to be optional
  * ⚠️ Change `PaymentAttemptRecord.payment_method_details.card.iin` and `PaymentRecord.payment_method_details.card.iin` to be optional
  * ⚠️ Change `PaymentAttemptRecord.payment_method_details.card.issuer` and `PaymentRecord.payment_method_details.card.issuer` to be optional
  * Add support for `setup_future_usage` on `PaymentIntent.confirm().$params.payment_method_option.satispay`, `PaymentIntent.create().$params.payment_method_option.satispay`, `PaymentIntent.payment_method_options.satispay`, and `PaymentIntent.update().$params.payment_method_option.satispay`
  * Change `PaymentRecord.report_refund().$params.refunded` to be optional
  * Add support for `satispay` on `SetupAttempt.payment_method_details`
  * Add support for `custom_fields`, `description`, and `footer` on `Subscription.create().$params.invoice_setting`, `Subscription.invoice_settings`, and `Subscription.update().$params.invoice_setting`
  * Add support for `payment_method_options` and `payment_method` on `Topup.create().$params`
  * Add support for `mode` on `V2.Commerce.ProductCatalogImport`
  * Add support for new value `promotion` on enum `V2.Commerce.ProductCatalogImport.feed_type`
  * Add support for `sunbit_payments` on `V2.Core.Account.configuration.merchant.capabilities`, `V2\Core\Account.create().$params.configuration.merchant.capability`, and `V2\Core\Account.update().$params.configuration.merchant.capability`
  * Add support for `crypto_money_manager` and `money_manager` on `V2\Core\Account.update().$params.identity.attestation.terms_of_service`
  * ⚠️ Remove support for `crypto_storer` and `storer` on `V2\Core\Account.update().$params.identity.attestation.terms_of_service`
  * Add support for new value `sunbit_payments` on enum `EventsV2CoreAccountIncludingConfigurationMerchantCapabilityStatusUpdatedEvent.updated_capability`
  * Add support for error codes `anomalous_money_movement_request`, `failed_tax_calculation`, `financial_account_balance_does_not_support_currency`, `financial_account_capability_not_enabled`, and `financial_account_capability_restricted` on `Invoice.last_finalization_error`, `PaymentIntent.last_payment_error`, `SetupAttempt.setup_error`, `SetupIntent.last_setup_error`, `StripeError`, and `Terminal.Reader.action.api_error`

## <a id="20-2-1"></a>20.2.1 - 2026-06-12
* [#2079](https://github.com/stripe/stripe-php/pull/2079) Add "source" field to user-agent header <!-- .hark/changes/2026-06-05_xavdid_add-source-field.change.md -->

## <a id="20-2-0"></a>20.2.0 - 2026-05-27
This release changes the pinned API version to `2026-05-27.dahlia`.

* [#2071](https://github.com/stripe/stripe-php/pull/2071) Emit warning when `stripe-notify` header is present in response <!-- .hark/changes/2026-05-26_xavdid_emit-warning-stripe.change.md -->
* ⚠️ [#2072](https://github.com/stripe/stripe-php/pull/2072) Update generated code <!-- .hark/changes/2026-05-27_stripe-openapi_update-generated-code.change.md -->
  * Add support for new resource `V2.Commerce.ProductCatalogImport`
  * Add support for `create` and `retrieve` methods on resource `V2.Commerce.ProductCatalogImport`
  * Add support for `bizum_payments` and `scalapay_payments` on `Account.capabilities`, `Account.create().$params.capability`, and `Account.update().$params.capability`
  * Add support for `automatic_transfer_rules_by_currency` on `BalanceSettings.payments.payouts` and `BalanceSettings.update().$params.payment.payout`
  * Add support for `start_of_day` on `BalanceSettings.payments.settlement_timing` and `BalanceSettings.update().$params.payment.settlement_timing`
  * Add support for `description` on `Charge.create().$params.transfer_datum`, `PaymentIntent.create().$params.transfer_datum`, `PaymentIntent.transfer_data`, and `PaymentIntent.update().$params.transfer_datum`
  * Add support for `bizum` on `Charge.payment_method_details`, `ConfirmationToken.create().$params.payment_method_datum`, `ConfirmationToken.payment_method_preview`, `PaymentAttemptRecord.payment_method_details`, `PaymentIntent.confirm().$params.payment_method_datum`, `PaymentIntent.confirm().$params.payment_method_option`, `PaymentIntent.create().$params.payment_method_datum`, `PaymentIntent.create().$params.payment_method_option`, `PaymentIntent.payment_method_options`, `PaymentIntent.update().$params.payment_method_datum`, `PaymentIntent.update().$params.payment_method_option`, `PaymentMethod.create().$params`, `PaymentMethodConfiguration.create().$params`, `PaymentMethodConfiguration.update().$params`, `PaymentMethodConfiguration`, `PaymentMethod`, `PaymentRecord.payment_method_details`, `SetupIntent.confirm().$params.payment_method_datum`, `SetupIntent.confirm().$params.payment_method_option`, `SetupIntent.create().$params.payment_method_datum`, `SetupIntent.create().$params.payment_method_option`, `SetupIntent.payment_method_options`, `SetupIntent.update().$params.payment_method_datum`, and `SetupIntent.update().$params.payment_method_option`
  * Add support for `scalapay` on `Charge.payment_method_details`, `Checkout.Session.payment_method_options`, `Checkout\Session.create().$params.payment_method_option`, `ConfirmationToken.create().$params.payment_method_datum`, `ConfirmationToken.payment_method_preview`, `PaymentAttemptRecord.payment_method_details`, `PaymentIntent.confirm().$params.payment_method_datum`, `PaymentIntent.confirm().$params.payment_method_option`, `PaymentIntent.create().$params.payment_method_datum`, `PaymentIntent.create().$params.payment_method_option`, `PaymentIntent.payment_method_options`, `PaymentIntent.update().$params.payment_method_datum`, `PaymentIntent.update().$params.payment_method_option`, `PaymentMethod.create().$params`, `PaymentMethodConfiguration.create().$params`, `PaymentMethodConfiguration.update().$params`, `PaymentMethodConfiguration`, `PaymentMethod`, `PaymentRecord.payment_method_details`, `Refund.destination_details`, `SetupIntent.confirm().$params.payment_method_datum`, `SetupIntent.create().$params.payment_method_datum`, and `SetupIntent.update().$params.payment_method_datum`
  * Add support for `mandate` on `Charge.payment_method_details.twint`, `PaymentAttemptRecord.payment_method_details.twint`, and `PaymentRecord.payment_method_details.twint`
  * Change type of `Checkout\Session.create().$params.payment_method_option.twint.setup_future_usage`, `PaymentIntent.confirm().$params.payment_method_option.twint.setup_future_usage`, `PaymentIntent.create().$params.payment_method_option.twint.setup_future_usage`, and `PaymentIntent.update().$params.payment_method_option.twint.setup_future_usage` from `literal('none')` to `enum('none'|'off_session')`
  * ⚠️ Change type of `Checkout.Session.payment_method_options.twint.setup_future_usage` and `PaymentIntent.payment_method_options.twint.setup_future_usage` from `literal('none')` to `enum('none'|'off_session')`
  * Add support for new values `bizum` and `scalapay` on enums `ConfirmationToken.payment_method_preview.type` and `PaymentMethod.type`
  * Add support for `credited_items` on `InvoiceItem.proration_details`
  * Add support for `discountable` on `Invoice.create_preview().$params.schedule_detail.phase.add_invoice_item`, `Subscription.create().$params.add_invoice_item`, `Subscription.update().$params.add_invoice_item`, `SubscriptionSchedule.create().$params.phase.add_invoice_item`, `SubscriptionSchedule.phases[].add_invoice_items[]`, and `SubscriptionSchedule.update().$params.phase.add_invoice_item`
  * Add support for `billing_schedules` on `Invoice.create_preview().$params.subscription_detail`, `Subscription.create().$params`, `Subscription.update().$params`, and `Subscription`
  * Add support for `amount_paid_off_stripe` on `Invoice`
  * Add support for new value `twint` on enums `Invoice.payment_settings.payment_method_types` and `Subscription.payment_settings.payment_method_types`
  * Add support for `twint` on `Mandate.payment_method_details` and `SetupAttempt.payment_method_details`
  * Add support for `metadata` on `PaymentIntent.create().$params.transfer_datum`, `PaymentIntent.transfer_data`, `PaymentIntent.update().$params.transfer_datum`, and `Subscription.pending_update`
  * Add support for `payment_data` on `PaymentIntent.create().$params.transfer_datum`, `PaymentIntent.transfer_data`, and `PaymentIntent.update().$params.transfer_datum`
  * Add support for new values `bizum` and `scalapay` on enums `PaymentIntent.excluded_payment_method_types` and `SetupIntent.excluded_payment_method_types`
  * Add support for `blik_authorize` on `PaymentIntent.next_action` and `SetupIntent.next_action`
  * Add support for `payment_method_options` on `PaymentLink.create().$params`, `PaymentLink.update().$params`, and `PaymentLink`
  * Add support for new value `bizum` on enum `PaymentLink.payment_method_types`
  * Add support for `active` on `PaymentMethodConfiguration.all().$params`
  * Add support for `billed_until` on `SubscriptionItem`
  * Add support for `discount` and `discounts` on `Subscription.pending_update`
  * Add support for `verifone_m425`, `verifone_p630`, `verifone_ux700`, and `verifone_v660p` on `Terminal.Configuration`, `Terminal\Configuration.create().$params`, and `Terminal\Configuration.update().$params`
  * Add support for `api_error` and `print_content` on `Terminal.Reader.action`
  * Add support for new value `print_content` on enum `Terminal.Reader.action.type`
  * Add support for new values `simulated_verifone_m425`, `simulated_verifone_p630`, `simulated_verifone_ux700`, `simulated_verifone_v660p`, `verifone_m425`, `verifone_p630`, `verifone_ux700`, and `verifone_v660p` on enum `Terminal.Reader.device_type`
  * Add support for `customer` on `TestHelpers\TestClock.create().$params`
  * Add support for `signer` on `V2.Core.Account.identity.business_details.documents.proof_of_registration`, `V2.Core.Account.identity.business_details.documents.proof_of_ultimate_beneficial_ownership`, `V2\Core\Account.create().$params.identity.business_detail.document.proof_of_registration`, `V2\Core\Account.create().$params.identity.business_detail.document.proof_of_ultimate_beneficial_ownership`, `V2\Core\Account.update().$params.identity.business_detail.document.proof_of_registration`, `V2\Core\Account.update().$params.identity.business_detail.document.proof_of_ultimate_beneficial_ownership`, `V2\Core\AccountToken.create().$params.identity.business_detail.document.proof_of_registration`, and `V2\Core\AccountToken.create().$params.identity.business_detail.document.proof_of_ultimate_beneficial_ownership`
  * Add support for `azure_event_grid` on `V2.Core.EventDestination` and `V2\Core\EventDestination.create().$params`
  * Add support for new value `no_azure_partner_topic_exists` on enum `V2.Core.EventDestination.status_details.disabled.reason`
  * Add support for new value `azure_event_grid` on enum `V2.Core.EventDestination.type`
  * Add support for new value `meter_event_value_too_many_digits` on enums `EventsV1BillingMeterErrorReportTriggeredEvent.reason.error_types[].code` and `EventsV1BillingMeterNoMeterFoundEvent.reason.error_types[].code`
  * Add support for event notifications `V2CommerceProductCatalogImportsFailedEvent`, `V2CommerceProductCatalogImportsProcessingEvent`, `V2CommerceProductCatalogImportsSucceededEvent`, and `V2CommerceProductCatalogImportsSucceededWithErrorsEvent` with related object `V2.Commerce.ProductCatalogImport`
  * Add support for error codes `payment_method_microdeposit_processing_error` and `siret_invalid` on `Invoice.last_finalization_error`, `PaymentIntent.last_payment_error`, `SetupAttempt.setup_error`, `SetupIntent.last_setup_error`, and `StripeError`

## <a id="20-1-0"></a>20.1.0 - 2026-04-23
This release changes the pinned API version to `2026-04-22.dahlia`.

* [#2052](https://github.com/stripe/stripe-php/pull/2052) Fix 2D array parameter encoding <!-- .hark/changes/2026-04-01_jar_fix-2d-array.change.md -->
  - Fixes an issue encoding two-dimensional array request params where the SDK incorrectly flattens the array.
* ⚠️ [#2056](https://github.com/stripe/stripe-php/pull/2056) Update generated code <!-- .hark/changes/2026-04-23_stripe-openapi_update-generated-code.change.md -->
  * Add support for `balance_report` and `payout_reconciliation_report` on `AccountSession.components` and `AccountSession.create().$params.component`
  * Add support for `app_distribution` and `sunbit_payments` on `Account.capabilities`, `Account.create().$params.capability`, and `Account.update().$params.capability`
  * Add support for new values `fee_credit_funding`, `inbound_transfer_reversal`, and `inbound_transfer` on enum `BalanceTransaction.type`
  * Add support for `sunbit` on `Charge.payment_method_details`, `ConfirmationToken.create().$params.payment_method_datum`, `ConfirmationToken.payment_method_preview`, `PaymentAttemptRecord.payment_method_details`, `PaymentIntent.confirm().$params.payment_method_datum`, `PaymentIntent.create().$params.payment_method_datum`, `PaymentIntent.update().$params.payment_method_datum`, `PaymentMethod.create().$params`, `PaymentMethodConfiguration.create().$params`, `PaymentMethodConfiguration.update().$params`, `PaymentMethodConfiguration`, `PaymentMethod`, `PaymentRecord.payment_method_details`, `SetupIntent.confirm().$params.payment_method_datum`, `SetupIntent.create().$params.payment_method_datum`, and `SetupIntent.update().$params.payment_method_datum`
  * Add support for new values `phantom_cash` and `usdt` on enums `Charge.payment_method_details.crypto.token_currency`, `PaymentAttemptRecord.payment_method_details.crypto.token_currency`, and `PaymentRecord.payment_method_details.crypto.token_currency`
  * Add support for `location` and `reader` on `Charge.payment_method_details.klarna`, `PaymentAttemptRecord.payment_method_details.klarna`, and `PaymentRecord.payment_method_details.klarna`
  * Add support for `mandate` on `Charge.payment_method_details.pix`, `PaymentAttemptRecord.payment_method_details.pix`, and `PaymentRecord.payment_method_details.pix`
  * Add support for `managed_payments` on `Checkout.Session`, `Checkout\Session.create().$params`, `PaymentIntent`, `PaymentLink.create().$params`, `PaymentLink`, `SetupIntent`, and `Subscription`
  * Add support for `mandate_options` on `Checkout.Session.payment_method_options.pix`, `Checkout\Session.create().$params.payment_method_option.pix`, `PaymentIntent.confirm().$params.payment_method_option.pix`, `PaymentIntent.create().$params.payment_method_option.pix`, `PaymentIntent.payment_method_options.pix`, and `PaymentIntent.update().$params.payment_method_option.pix`
  * Change type of `Checkout\Session.create().$params.payment_method_option.pix.setup_future_usage`, `PaymentIntent.confirm().$params.payment_method_option.pix.setup_future_usage`, `PaymentIntent.create().$params.payment_method_option.pix.setup_future_usage`, and `PaymentIntent.update().$params.payment_method_option.pix.setup_future_usage` from `literal('none')` to `enum('none'|'off_session')`
  * Add support for new values `fo_vat`, `gi_tin`, `it_cf`, and `py_ruc` on enums `Checkout.Session.customer_details.tax_ids[].type`, `Invoice.customer_tax_ids[].type`, `Tax.Calculation.customer_details.tax_ids[].type`, `Tax.Transaction.customer_details.tax_ids[].type`, and `TaxId.type`
  * ⚠️ Change type of `Checkout.Session.payment_method_options.pix.setup_future_usage` and `PaymentIntent.payment_method_options.pix.setup_future_usage` from `literal('none')` to `enum('none'|'off_session')`
  * Add support for new value `sunbit` on enums `ConfirmationToken.payment_method_preview.type` and `PaymentMethod.type`
  * Add support for `pix` on `Invoice.create().$params.payment_setting.payment_method_option`, `Invoice.payment_settings.payment_method_options`, `Invoice.update().$params.payment_setting.payment_method_option`, `Mandate.payment_method_details`, `SetupAttempt.payment_method_details`, `SetupIntent.confirm().$params.payment_method_option`, `SetupIntent.create().$params.payment_method_option`, `SetupIntent.payment_method_options`, `SetupIntent.update().$params.payment_method_option`, `Subscription.create().$params.payment_setting.payment_method_option`, `Subscription.payment_settings.payment_method_options`, and `Subscription.update().$params.payment_setting.payment_method_option`
  * Add support for `upi` on `Invoice.create().$params.payment_setting.payment_method_option`, `Invoice.payment_settings.payment_method_options`, `Invoice.update().$params.payment_setting.payment_method_option`, `Subscription.create().$params.payment_setting.payment_method_option`, `Subscription.payment_settings.payment_method_options`, and `Subscription.update().$params.payment_setting.payment_method_option`
  * Add support for new values `pix` and `upi` on enums `Invoice.payment_settings.payment_method_types` and `Subscription.payment_settings.payment_method_types`
  * Add support for `card_presence` on `Issuing.Authorization`
  * Add support for `allowed_card_presences` and `blocked_card_presences` on `Issuing.Card.spending_controls`, `Issuing.Cardholder.spending_controls`, `Issuing\Card.create().$params.spending_control`, `Issuing\Card.update().$params.spending_control`, `Issuing\Cardholder.create().$params.spending_control`, and `Issuing\Cardholder.update().$params.spending_control`
  * Add support for new value `fulfillment_error` on enum `Issuing.Card.cancellation_reason`
  * Add support for new value `fulfillment_error` on enum `Issuing.Card.replacement_reason`
  * Add support for `amount` and `currency` on `Mandate.multi_use`
  * Add support for `amount_to_confirm` on `PaymentIntent.confirm().$params`
  * Add support for new value `sunbit` on enums `PaymentIntent.excluded_payment_method_types` and `SetupIntent.excluded_payment_method_types`
  * Add support for `klarna_display_qr_code` on `PaymentIntent.next_action`
  * Add support for new value `sunbit` on enum `PaymentLink.payment_method_types`
  * Add support for new values `low`, `not_assessed`, and `unknown` on enum `Radar.PaymentEvaluation.signals.fraudulent_payment.risk_level`
  * Add support for new value `account` on enum `Radar.ValueList.item_type`
  * Add support for `moto` on `SetupAttempt.payment_method_details.card`
  * Add support for `pix_display_qr_code` on `SetupIntent.next_action`
  * Add support for error codes `action_blocked` and `approval_required` on `Invoice.last_finalization_error`, `PaymentIntent.last_payment_error`, `SetupAttempt.setup_error`, `SetupIntent.last_setup_error`, and `StripeError`

## <a id="20-0-0"></a>20.0.0 - 2026-03-25
This release changes the pinned API version to `2026-03-25.dahlia`.

This release contains breaking changes (prefixed with ⚠️ below). There's also a [detailed migration guide](https://github.com/stripe/stripe-php/wiki/Migration-guide-for-v20) to simplify your upgrade process.

Please review details for the breaking changes and alternatives in the [Stripe API changelog](https://docs.stripe.com/changelog/dahlia) before upgrading.

* [#2033](https://github.com/stripe/stripe-php/pull/2033) Add runtime support for V2 int64 string-encoded fields <!-- .hark/changes/2026-03-18_mbroshi_add-runtime-support.change.md -->
* [#2011](https://github.com/stripe/stripe-php/pull/2011) Ensure that `previous_attributes` is always an instance of `StripeObject` <!-- .hark/changes/2026-03-18_xavdid_ensure-previousattr-always.change.md -->
* ⚠️ [#2038](https://github.com/stripe/stripe-php/pull/2038) Drop support for PHP < 7.2. <!-- .hark/changes/2026-03-19_xavdid_drop-support-php.change.md -->

  This is also the **last major version to support PHP 7.2 and 7.3**. Please upgrade to 7.4+ before September 2026. See the [versioning policy](https://docs.stripe.com/sdks/versioning?lang=php#stripe-sdk-language-version-support-policy) for more information.
* ⚠️ [#2042](https://github.com/stripe/stripe-php/pull/2042) Preserve null values in v2 JSON request bodies <!-- .hark/changes/2026-03-24_jar_preserve-null-values.change.md -->
  - The SDK now preserves and sends `null` when set in V2 API metadata and params, enabling you to clear metadata entries and some unsettable properties for V2 APIs.
  - ⚠️ The `Util::objectsToIds()` method now has a required `$serializeNull` parameter to indicate if null values set in the object should be output in the resulting hash. This is relevant for V2 POST APIs to let callers clear emptyable values.
* [#1917](https://github.com/stripe/stripe-php/pull/1917) Avoid using func_get_args <!-- .hark/changes/2026-03-24_xavdid_avoid-using-funcgetargs.change.md -->

### ⚠️ Breaking changes due to changes in the Stripe API
* ⚠️ [#2041](https://github.com/stripe/stripe-php/pull/2041) Throw an error when using the wrong webhook parsing method <!-- .hark/changes/2026-03-23_xavdid_throw-error-using.change.md -->
* ⚠️ Generated changes from #2046, #2044, #2025 <!-- .hark/changes/2026-03-25_unknown_generated-changes-2046.change.md -->
  * Add support for `upi_payments` on `Account.capabilities`, `Account.create().$params.capability`, and `Account.update().$params.capability`
  * Add support for `upi` on `Charge.payment_method_details`, `Checkout.Session.payment_method_options`, `Checkout\Session.create().$params.payment_method_option`, `ConfirmationToken.create().$params.payment_method_datum`, `ConfirmationToken.payment_method_preview`, `Mandate.payment_method_details`, `PaymentAttemptRecord.payment_method_details`, `PaymentIntent.confirm().$params.payment_method_datum`, `PaymentIntent.confirm().$params.payment_method_option`, `PaymentIntent.create().$params.payment_method_datum`, `PaymentIntent.create().$params.payment_method_option`, `PaymentIntent.payment_method_options`, `PaymentIntent.update().$params.payment_method_datum`, `PaymentIntent.update().$params.payment_method_option`, `PaymentMethod.create().$params`, `PaymentMethodConfiguration.create().$params`, `PaymentMethodConfiguration.update().$params`, `PaymentMethodConfiguration`, `PaymentMethod`, `PaymentRecord.payment_method_details`, `SetupAttempt.payment_method_details`, `SetupIntent.confirm().$params.payment_method_datum`, `SetupIntent.confirm().$params.payment_method_option`, `SetupIntent.create().$params.payment_method_datum`, `SetupIntent.create().$params.payment_method_option`, `SetupIntent.payment_method_options`, `SetupIntent.update().$params.payment_method_datum`, and `SetupIntent.update().$params.payment_method_option`
  * Add support for new value `tempo` on enums `Charge.payment_method_details.crypto.network`, `PaymentAttemptRecord.payment_method_details.crypto.network`, and `PaymentRecord.payment_method_details.crypto.network`
  * Add support for `integration_identifier` on `Checkout.Session` and `Checkout\Session.create().$params`
  * Add support for `crypto` on `Checkout\Session.create().$params.payment_method_option`
  * Add support for `pending_invoice_item_interval` on `Checkout\Session.create().$params.subscription_datum`
  * Add support for new values `elements`, `embedded_page`, `form`, and `hosted_page` on enum `Checkout.Session.ui_mode`
  * Add support for new value `marine_carbon_removal` on enum `Climate.Supplier.removal_pathway`
  * Add support for new value `upi` on enums `ConfirmationToken.payment_method_preview.type` and `PaymentMethod.type`
  * Add support for `metadata` on `CreditNote.create().$params.line`, `CreditNote.preview().$params.line`, `CreditNote.preview_lines().$params.line`, and `CreditNoteLineItem`
  * Add support for `quantity_decimal` on `Invoice.add_lines().$params.line`, `Invoice.create_preview().$params.invoice_item`, `Invoice.update_lines().$params.line`, `InvoiceItem.create().$params`, `InvoiceItem.update().$params`, `InvoiceItem`, `InvoiceLineItem.update().$params`, and `InvoiceLineItem`
  * ⚠️ Add support for `level` on `Issuing\Authorization.create().$params.risk_assessment.card_testing_risk` and `Issuing\Authorization.create().$params.risk_assessment.merchant_dispute_risk`
  * ⚠️ Remove support for `risk_level` on `Issuing\Authorization.create().$params.risk_assessment.card_testing_risk` and `Issuing\Authorization.create().$params.risk_assessment.merchant_dispute_risk`
  * Add support for `lifecycle_controls` on `Issuing.Card` and `Issuing\Card.create().$params`
  * ⚠️ Change type of `Issuing.Token.network_data.visa.card_reference_id` from `string` to `nullable(string)`
  * ⚠️ Change type of `PaymentAttemptRecord.payment_method_details.card.brand` and `PaymentRecord.payment_method_details.card.brand` from `enum` to `nullable(enum)`
  * ⚠️ Change type of `PaymentAttemptRecord.payment_method_details.card.exp_month` and `PaymentRecord.payment_method_details.card.exp_month` from `longInteger` to `nullable(longInteger)`
  * ⚠️ Change type of `PaymentAttemptRecord.payment_method_details.card.exp_year` and `PaymentRecord.payment_method_details.card.exp_year` from `longInteger` to `nullable(longInteger)`
  * ⚠️ Change type of `PaymentAttemptRecord.payment_method_details.card.funding` and `PaymentRecord.payment_method_details.card.funding` from `enum('credit'|'debit'|'prepaid'|'unknown')` to `nullable(enum('credit'|'debit'|'prepaid'|'unknown'))`
  * ⚠️ Change type of `PaymentAttemptRecord.payment_method_details.card.last4` and `PaymentRecord.payment_method_details.card.last4` from `string` to `nullable(string)`
  * ⚠️ Change type of `PaymentAttemptRecord.payment_method_details.card.moto` and `PaymentRecord.payment_method_details.card.moto` from `boolean` to `nullable(boolean)`
  * Add support for `cryptogram`, `electronic_commerce_indicator`, `exemption_indicator_applied`, and `exemption_indicator` on `PaymentAttemptRecord.payment_method_details.card.three_d_secure` and `PaymentRecord.payment_method_details.card.three_d_secure`
  * Add support for new value `upi` on enums `PaymentIntent.excluded_payment_method_types` and `SetupIntent.excluded_payment_method_types`
  * Add support for `upi_handle_redirect_or_display_qr_code` on `PaymentIntent.next_action` and `SetupIntent.next_action`
  * Add support for new value `upi` on enum `PaymentLink.payment_method_types`
  * Add support for `recommended_action` and `signals` on `Radar.PaymentEvaluation`
  * ⚠️ Remove support for `insights` on `Radar.PaymentEvaluation`
  * Add support for new value `crypto_fingerprint` on enum `Radar.ValueList.item_type`
  * Add support for new value `canceled_by_retention_policy` on enum `Subscription.cancellation_details.reason`
  * ⚠️ Change type of `V2.Core.EventDestination.events_from` from `enum('other_accounts'|'self')` to `string`
  * Add support for error code `service_period_coupon_with_metered_tiered_item_unsupported` on `Invoice.last_finalization_error`, `PaymentIntent.last_payment_error`, `SetupAttempt.setup_error`, `SetupIntent.last_setup_error`, and `StripeError`

## <a id="19-4-1"></a>19.4.1 - 2026-03-06
* [#2022](https://github.com/stripe/stripe-php/pull/2022) Add agent information to UserAgent <!-- .hark/changes/2026-03-03_xavdid_add-agent-information.change.md -->
* [#2024](https://github.com/stripe/stripe-php/pull/2024) Add Stripe-Request-Trigger header <!-- .hark/changes/2026-03-05_xavdid_add-stripe-request.change.md -->

## <a id="19-4-0"></a>19.4.0 - 2026-02-25
This release changes the pinned API version to `2026-02-25.clover`.

* [#2016](https://github.com/stripe/stripe-php/pull/2016) Update generated code <!-- .hark/changes/2026-02-23_stripe-openapi_update-generated-code.change.md -->
  * Add support for new resources `Reserve.Hold`, `Reserve.Plan`, and `Reserve.Release`
  * Add support for `location` and `reader` on `Charge.payment_method_details.card_present`, `Charge.payment_method_details.interac_present`, `ConfirmationToken.payment_method_preview.card.generated_from.payment_method_details.card_present`, `PaymentAttemptRecord.payment_method_details.card_present`, `PaymentAttemptRecord.payment_method_details.interac_present`, `PaymentMethod.card.generated_from.payment_method_details.card_present`, `PaymentRecord.payment_method_details.card_present`, and `PaymentRecord.payment_method_details.interac_present`
  * Add support for new value `lk_vat` on enums `Checkout.Session.customer_details.tax_ids[].type`, `Invoice.customer_tax_ids[].type`, `Tax.Calculation.customer_details.tax_ids[].type`, `Tax.Transaction.customer_details.tax_ids[].type`, and `TaxId.type`
  * Add support for new values `reserve.hold.created`, `reserve.hold.updated`, `reserve.plan.created`, `reserve.plan.disabled`, `reserve.plan.expired`, `reserve.plan.updated`, and `reserve.release.created` on enum `Event.type`
  * Add support for new values `terminal_wifi_certificate` and `terminal_wifi_private_key` on enum `File.purpose`
  * Add support for new value `pay_by_bank` on enums `Invoice.payment_settings.payment_method_types` and `Subscription.payment_settings.payment_method_types`
  * Add support for `display_name` and `service_user_number` on `Mandate.payment_method_details.bacs_debit`
  * Change type of `PaymentAttemptRecord.payment_method_details.boleto.tax_id` and `PaymentRecord.payment_method_details.boleto.tax_id` from `string` to `nullable(string)`
  * Change type of `PaymentAttemptRecord.payment_method_details.us_bank_account.expected_debit_date` and `PaymentRecord.payment_method_details.us_bank_account.expected_debit_date` from `nullable(string)` to `string`
  * Add support for `transaction_purpose` on `PaymentIntent.confirm().$params.payment_method_option.us_bank_account`, `PaymentIntent.create().$params.payment_method_option.us_bank_account`, `PaymentIntent.payment_method_options.us_bank_account`, and `PaymentIntent.update().$params.payment_method_option.us_bank_account`
  * Add support for `optional_items` on `PaymentLink.update().$params`
  * Remove support for unused `card_issuer_decline` on `Radar.PaymentEvaluation.insights`
  * Add support for `payment_behavior` on `SubscriptionItem.delete().$params`
  * Add support for `lk` on `Tax.Registration.country_options` and `Tax\Registration.create().$params.country_option`
  * Add support for `cellular` and `stripe_s710` on `Terminal.Configuration`, `Terminal\Configuration.create().$params`, and `Terminal\Configuration.update().$params`
  * Add support for new values `simulated_stripe_s710` and `stripe_s710` on enum `Terminal.Reader.device_type`
  * Add support for snapshot events `RESERVE_HOLD_CREATED` and `RESERVE_HOLD_UPDATED` with resource `Reserve.Hold`
  * Add support for snapshot events `RESERVE_PLAN_CREATED`, `RESERVE_PLAN_DISABLED`, `RESERVE_PLAN_EXPIRED`, and `RESERVE_PLAN_UPDATED` with resource `Reserve.Plan`
  * Add support for snapshot event `RESERVE_RELEASE_CREATED` with resource `Reserve.Release`
  * Add support for error codes `storer_capability_missing` and `storer_capability_not_active` on `Invoice.last_finalization_error`, `PaymentIntent.last_payment_error`, `SetupAttempt.setup_error`, `SetupIntent.last_setup_error`, and `StripeError`

## <a id="19-3-0"></a>19.3.0 - 2026-01-28
This release changes the pinned API version to `2026-01-28.clover`.

* [#2000](https://github.com/stripe/stripe-php/pull/2000) Add guidance for undocumented API parameters <!-- .hark/changes/2026-01-19_ramya_add-guidance-undocumented.change.md -->
* [#2001](https://github.com/stripe/stripe-php/pull/2001) Update generated code <!-- .hark/changes/2026-01-28_stripe-openapi_update-generated-code.change.md -->
  * Add support for new resource `Radar.PaymentEvaluation`
  * Add support for `create` method on resource `Radar.PaymentEvaluation`
  * Add support for `adjustable_quantity` on `LineItem`
  * Add support for new value `risk_reserved` on enum `BalanceTransaction.balance_type`
  * Add support for new values `reserve_hold` and `reserve_release` on enum `BalanceTransaction.type`
  * Add support for new values `2.3.0` and `2.3.1` on enums `Charge.payment_method_details.card.three_d_secure.version` and `SetupAttempt.payment_method_details.card.three_d_secure.version`
  * Add support for new value `adyen` on enums `Charge.payment_method_details.ideal.bank`, `ConfirmationToken.payment_method_preview.ideal.bank`, `PaymentAttemptRecord.payment_method_details.ideal.bank`, `PaymentMethod.ideal.bank`, `PaymentRecord.payment_method_details.ideal.bank`, and `SetupAttempt.payment_method_details.ideal.bank`
  * Add support for new value `ADYBNL2A` on enums `Charge.payment_method_details.ideal.bic`, `ConfirmationToken.payment_method_preview.ideal.bic`, `PaymentAttemptRecord.payment_method_details.ideal.bic`, `PaymentMethod.ideal.bic`, `PaymentRecord.payment_method_details.ideal.bic`, and `SetupAttempt.payment_method_details.ideal.bic`
  * Add support for new value `pl_nip` on enums `Checkout.Session.customer_details.tax_ids[].type`, `Invoice.customer_tax_ids[].type`, `Tax.Calculation.customer_details.tax_ids[].type`, `Tax.Transaction.customer_details.tax_ids[].type`, and `TaxId.type`
  * Change `Invoice.payment_settings.payment_method_options.payto` and `Subscription.payment_settings.payment_method_options.payto` to be required
  * Add support for `enforce_arithmetic_validation` on `PaymentIntent.capture().$params.amount_detail`, `PaymentIntent.confirm().$params.amount_detail`, `PaymentIntent.create().$params.amount_detail`, `PaymentIntent.increment_authorization().$params.amount_detail`, and `PaymentIntent.update().$params.amount_detail`
  * Add support for `error` on `PaymentIntent.amount_details`
  * Remove support for `bgn` on `Terminal.Configuration.tipping`, `Terminal\Configuration.create().$params.tipping`, and `Terminal\Configuration.update().$params.tipping`
  * Add support for `topup` on `Treasury.ReceivedDebit.linked_flows`
  * Add support for `contact_phone` on `V2.Core.Account`, `V2\Core\Account.create().$params`, `V2\Core\Account.update().$params`, and `V2\Core\AccountToken.create().$params`
  * Add support for `registration_date` on `V2.Core.Account.identity.business_details`, `V2\Core\Account.create().$params.identity.business_detail`, `V2\Core\Account.update().$params.identity.business_detail`, and `V2\Core\AccountToken.create().$params.identity.business_detail`
  * Add support for new value `gb_vat` on enum `V2.Core.Account.identity.business_details.id_numbers[].type`
  * Add support for error code `request_blocked` on `Invoice.last_finalization_error`, `PaymentIntent.last_payment_error`, `SetupAttempt.setup_error`, `SetupIntent.last_setup_error`, and `StripeError`

## <a id="19-2-0"></a>19.2.0 - 2026-01-16
* [#1984](https://github.com/stripe/stripe-php/pull/1984) Improve webhook signature validation doc block <!-- .hark/changes/2026-01-05_prathmesh_improve-webhook-signature.change.md -->
* [#1997](https://github.com/stripe/stripe-php/pull/1997) Update generated code <!-- .hark/changes/2026-01-15_stripe-openapi_update-generated-code.change.md -->
  * Add support for event notifications `V2CoreAccountClosedEvent`, `V2CoreAccountCreatedEvent`, `V2CoreAccountIncludingConfigurationCustomerCapabilityStatusUpdatedEvent`, `V2CoreAccountIncludingConfigurationCustomerUpdatedEvent`, `V2CoreAccountIncludingConfigurationMerchantCapabilityStatusUpdatedEvent`, `V2CoreAccountIncludingConfigurationMerchantUpdatedEvent`, `V2CoreAccountIncludingConfigurationRecipientCapabilityStatusUpdatedEvent`, `V2CoreAccountIncludingConfigurationRecipientUpdatedEvent`, `V2CoreAccountIncludingDefaultsUpdatedEvent`, `V2CoreAccountIncludingFutureRequirementsUpdatedEvent`, `V2CoreAccountIncludingIdentityUpdatedEvent`, `V2CoreAccountIncludingRequirementsUpdatedEvent`, and `V2CoreAccountUpdatedEvent` with related object `V2.Core.Account`
  * Add support for event notification `V2CoreAccountLinkReturnedEvent`
  * Add support for event notifications `V2CoreAccountPersonCreatedEvent`, `V2CoreAccountPersonDeletedEvent`, and `V2CoreAccountPersonUpdatedEvent` with related object `V2.Core.AccountPerson`

## <a id="19-1-0"></a>19.1.0 - 2025-12-16
This release changes the pinned API version to `2025-12-15.clover`.

* [#1973](https://github.com/stripe/stripe-php/pull/1973) Remove deprecated usage of curl_close() for PHP versions > 8.0 <!-- .hark/changes/2025-11-25_ramya_remove-deprecated-usage.change.md -->
* [#1976](https://github.com/stripe/stripe-php/pull/1976) Updated bundled CA certs <!-- .hark/changes/2025-12-08_prathmesh_updated-bundled-ca.change.md -->
* [#1975](https://github.com/stripe/stripe-php/pull/1975) Update generated code <!-- .hark/changes/2025-12-15_stripe-openapi_update-generated-code.change.md -->
  * Add support for new resources `V2.Core.AccountLink`, `V2.Core.AccountPersonToken`, `V2.Core.AccountPerson`, `V2.Core.AccountToken`, and `V2.Core.Account`
  * Add support for `create` and `retrieve` methods on resources `V2.Core.AccountPersonToken` and `V2.Core.AccountToken`
  * Add support for `create` method on resource `V2.Core.AccountLink`
  * Add support for `all`, `close`, `create`, `retrieve`, and `update` methods on resource `V2.Core.Account`
  * Add support for `all`, `create`, `delete`, `retrieve`, and `update` methods on resource `V2.Core.AccountPerson`
  * Add support for `customer_account` on `Billing.CreditBalanceSummary`, `Billing.CreditGrant`, `BillingPortal.Session`, `BillingPortal\Session.create().$params`, `Billing\CreditBalanceSummary.retrieve().$params`, `Billing\CreditBalanceTransaction.all().$params`, `Billing\CreditGrant.all().$params`, `Billing\CreditGrant.create().$params`, `CashBalance`, `Checkout.Session`, `Checkout\Session.all().$params`, `Checkout\Session.create().$params`, `ConfirmationToken.payment_method_preview`, `CreditNote.all().$params`, `CreditNote`, `CustomerBalanceTransaction`, `CustomerCashBalanceTransaction`, `CustomerSession.create().$params`, `CustomerSession`, `Customer`, `Discount`, `FinancialConnections.Account.account_holder`, `FinancialConnections.Session.account_holder`, `FinancialConnections\Account.all().$params.account_holder`, `FinancialConnections\Session.create().$params.account_holder`, `Invoice.all().$params`, `Invoice.create().$params`, `Invoice.create_preview().$params`, `InvoiceItem.all().$params`, `InvoiceItem.create().$params`, `InvoiceItem`, `Invoice`, `PaymentIntent.all().$params`, `PaymentIntent.create().$params`, `PaymentIntent.update().$params`, `PaymentIntent`, `PaymentMethod.all().$params`, `PaymentMethod.attach().$params`, `PaymentMethod`, `PromotionCode.all().$params`, `PromotionCode.create().$params`, `PromotionCode`, `Quote.all().$params`, `Quote.create().$params`, `Quote.update().$params`, `Quote`, `SetupAttempt`, `SetupIntent.all().$params`, `SetupIntent.create().$params`, `SetupIntent.update().$params`, `SetupIntent`, `Subscription.all().$params`, `Subscription.create().$params`, `SubscriptionSchedule.all().$params`, `SubscriptionSchedule.create().$params`, `SubscriptionSchedule`, `Subscription`, `TaxId.all().$params.owner`, `TaxId.create().$params.owner`, `TaxId.owner`, and `TaxId`
  * Add support for `metadata` on `Checkout\Session.create().$params.line_item` and `LineItem`
  * Add support for `payto_payments` on `Account.capabilities`, `Account.create().$params.capability`, and `Account.update().$params.capability`
  * Add support for `signer` on `Account.create().$params.document.proof_of_registration`, `Account.create().$params.document.proof_of_ultimate_beneficial_ownership`, `Account.update().$params.document.proof_of_registration`, and `Account.update().$params.document.proof_of_ultimate_beneficial_ownership`
  * Change `BillingPortal\Session.create().$params.customer`, `Billing\CreditBalanceSummary.retrieve().$params.customer`, `Billing\CreditBalanceTransaction.all().$params.customer`, `Billing\CreditGrant.create().$params.customer`, `CustomerSession.create().$params.customer`, `InvoiceItem.create().$params.customer`, `PaymentMethod.attach().$params.customer`, and `Subscription.create().$params.customer` to be optional
  * Add support for `billing_cycle_anchor` on `BillingPortal.Configuration.features.subscription_update`, `BillingPortal\Configuration.create().$params.feature.subscription_update`, and `BillingPortal\Configuration.update().$params.feature.subscription_update`
  * Add support for `payto` on `Charge.payment_method_details`, `Checkout.Session.payment_method_options`, `Checkout\Session.create().$params.payment_method_option`, `ConfirmationToken.create().$params.payment_method_datum`, `ConfirmationToken.payment_method_preview`, `Invoice.create().$params.payment_setting.payment_method_option`, `Invoice.payment_settings.payment_method_options`, `Invoice.update().$params.payment_setting.payment_method_option`, `Mandate.payment_method_details`, `PaymentAttemptRecord.payment_method_details`, `PaymentIntent.confirm().$params.payment_method_datum`, `PaymentIntent.confirm().$params.payment_method_option`, `PaymentIntent.create().$params.payment_method_datum`, `PaymentIntent.create().$params.payment_method_option`, `PaymentIntent.payment_method_options`, `PaymentIntent.update().$params.payment_method_datum`, `PaymentIntent.update().$params.payment_method_option`, `PaymentMethod.create().$params`, `PaymentMethod.update().$params`, `PaymentMethodConfiguration.create().$params`, `PaymentMethodConfiguration.update().$params`, `PaymentMethodConfiguration`, `PaymentMethod`, `PaymentRecord.payment_method_details`, `SetupAttempt.payment_method_details`, `SetupIntent.confirm().$params.payment_method_datum`, `SetupIntent.confirm().$params.payment_method_option`, `SetupIntent.create().$params.payment_method_datum`, `SetupIntent.create().$params.payment_method_option`, `SetupIntent.payment_method_options`, `SetupIntent.update().$params.payment_method_datum`, `SetupIntent.update().$params.payment_method_option`, `Subscription.create().$params.payment_setting.payment_method_option`, `Subscription.payment_settings.payment_method_options`, and `Subscription.update().$params.payment_setting.payment_method_option`
  * Add support for `expected_debit_date` on `Charge.payment_method_details.acss_debit`, `Charge.payment_method_details.au_becs_debit`, `Charge.payment_method_details.bacs_debit`, `Charge.payment_method_details.nz_bank_account`, `Charge.payment_method_details.sepa_debit`, `Charge.payment_method_details.us_bank_account`, `PaymentAttemptRecord.payment_method_details.acss_debit`, `PaymentAttemptRecord.payment_method_details.au_becs_debit`, `PaymentAttemptRecord.payment_method_details.bacs_debit`, `PaymentAttemptRecord.payment_method_details.nz_bank_account`, `PaymentAttemptRecord.payment_method_details.sepa_debit`, `PaymentAttemptRecord.payment_method_details.us_bank_account`, `PaymentRecord.payment_method_details.acss_debit`, `PaymentRecord.payment_method_details.au_becs_debit`, `PaymentRecord.payment_method_details.bacs_debit`, `PaymentRecord.payment_method_details.nz_bank_account`, `PaymentRecord.payment_method_details.sepa_debit`, and `PaymentRecord.payment_method_details.us_bank_account`
  * Add support for new value `mollie` on enums `Charge.payment_method_details.ideal.bank`, `ConfirmationToken.payment_method_preview.ideal.bank`, `PaymentAttemptRecord.payment_method_details.ideal.bank`, `PaymentMethod.ideal.bank`, `PaymentRecord.payment_method_details.ideal.bank`, and `SetupAttempt.payment_method_details.ideal.bank`
  * Add support for new value `MLLENL2A` on enums `Charge.payment_method_details.ideal.bic`, `ConfirmationToken.payment_method_preview.ideal.bic`, `PaymentAttemptRecord.payment_method_details.ideal.bic`, `PaymentMethod.ideal.bic`, `PaymentRecord.payment_method_details.ideal.bic`, and `SetupAttempt.payment_method_details.ideal.bic`
  * Add support for `line_items` on `Checkout\Session.update().$params`
  * Add support for new value `payto` on enums `ConfirmationToken.payment_method_preview.type` and `PaymentMethod.type`
  * Add support for `invoice` on `CustomerBalanceTransaction.all().$params`
  * Add support for `related_customer_account` on `Identity.VerificationSession`, `Identity\VerificationSession.all().$params`, and `Identity\VerificationSession.create().$params`
  * Change type of `InvoiceItem.pricing.price_details.price` and `InvoiceLineItem.pricing.price_details.price` from `string` to `expandable($Price)`
  * Add support for new value `payto` on enums `Invoice.payment_settings.payment_method_types` and `Subscription.payment_settings.payment_method_types`
  * Add support for `subtotal` on `InvoiceLineItem`
  * Add support for `authorization_code`, `description`, `iin`, `installments`, `issuer`, `network_advice_code`, `network_decline_code`, and `stored_credential_usage` on `PaymentAttemptRecord.payment_method_details.card` and `PaymentRecord.payment_method_details.card`
  * Add support for new value `payto` on enums `PaymentIntent.excluded_payment_method_types` and `SetupIntent.excluded_payment_method_types`
  * Change `PaymentIntent.transfer_data` to be optional
  * Add support for new value `payto` on enum `PaymentLink.payment_method_types`
  * Add support for `allow_redisplay` on `PaymentMethod.all().$params`
  * Add support for `reported_by` on `PaymentRecord`
  * Change `Product.tax_code` to be optional
  * Add support for `changes` on `V2.Core.Event`
  * Add support for error code `account_token_required_for_v2_account` on `Invoice.last_finalization_error`, `PaymentIntent.last_payment_error`, `SetupAttempt.setup_error`, `SetupIntent.last_setup_error`, and `StripeError`

## <a id="19-0-0"></a>19.0.0 - 2025-11-18
This release changes the pinned API version to `2025-11-17.clover`.

* [#1958](https://github.com/stripe/stripe-php/pull/1958) Update v2 array parameter serialization to use indexed format <!-- .hark/changes/2025-11-17_mbroshi_update-v2-array.change.md -->
  - `Retrieve` and `List` calls for `/v2` endpoints now use indexed format (e.g., `?include[0]=foo&include[1]=bar`) instead of repeated parameter format (e.g., `?include=foo&include=bar`) when communicating with the Stripe API. This may break any unit tests that expect the latter behavior when setting up a mock server. Instead, they should now expect the former.
* [#1956](https://github.com/stripe/stripe-php/pull/1956) Update generated code <!-- .hark/changes/2025-11-15_stripe-openapi_update-generated-code.change.md -->
  * Add support for new resources `Tax.Association` and `Terminal.OnboardingLink`
  * Add support for `find` method on resource `Tax.Association`
  * Add support for `create` method on resource `Terminal.OnboardingLink`
  * Add support for `payment_method_configuration` on `BillingPortal.Configuration.features.payment_method_update`
  * Add support for `transaction_id` on `Charge.payment_method_details.ideal`, `PaymentAttemptRecord.payment_method_details.ideal`, and `PaymentRecord.payment_method_details.ideal`
  * Add support for new value `finom` on enums `Charge.payment_method_details.ideal.bank`, `ConfirmationToken.payment_method_preview.ideal.bank`, `PaymentAttemptRecord.payment_method_details.ideal.bank`, `PaymentMethod.ideal.bank`, `PaymentRecord.payment_method_details.ideal.bank`, and `SetupAttempt.payment_method_details.ideal.bank`
  * Add support for new value `FNOMNL22` on enums `Charge.payment_method_details.ideal.bic`, `ConfirmationToken.payment_method_preview.ideal.bic`, `PaymentAttemptRecord.payment_method_details.ideal.bic`, `PaymentMethod.ideal.bic`, `PaymentRecord.payment_method_details.ideal.bic`, and `SetupAttempt.payment_method_details.ideal.bic`
  * Add support for new value `tokenized_account_number_deactivated` on enums `ConfirmationToken.payment_method_preview.us_bank_account.status_details.blocked.reason` and `PaymentMethod.us_bank_account.status_details.blocked.reason`
  * Add support for `created` on `CustomerBalanceTransaction.all().$params` and `InvoicePayment.all().$params`
  * Add support for new values `financial_connections.account.account_numbers_updated` and `financial_connections.account.upcoming_account_number_expiry` on enum `Event.type`
  * Add support for `account_numbers` on `FinancialConnections.Account`
  * Change type of `FinancialConnections.Session.client_secret` from `string` to `nullable(string)`
  * Add support for `fraud_risk` on `Issuing\Authorization.create().$params.risk_assessment`
  * Add support for `latest_fraud_warning` on `Issuing.Card`
  * Add support for `hooks` on `PaymentIntent.capture().$params`, `PaymentIntent.confirm().$params`, `PaymentIntent.create().$params`, `PaymentIntent.increment_authorization().$params`, `PaymentIntent.update().$params`, and `PaymentIntent`
  * Add support for `mb_way` and `twint` on `Refund.destination_details`
  * Add support for snapshot events `FINANCIAL_CONNECTIONS_ACCOUNT_ACCOUNT_NUMBERS_UPDATED` and `FINANCIAL_CONNECTIONS_ACCOUNT_UPCOMING_ACCOUNT_NUMBER_EXPIRY` with resource `FinancialConnections.Account`
* ⚠️ [#1961](https://github.com/stripe/stripe-php/pull/1961) Update generated code <!-- .hark/changes/2025-11-17_stripe-openapi_update-generated-code.change.md -->
  * ⚠️ Remove `gt`, `gte`, `lt`, and `lte` on `V2\Core\Event.all().$params` in favor of `created`.

## <a id="18-2-0"></a>18.2.0 - 2025-11-05
* [#1953](https://github.com/stripe/stripe-php/pull/1953) Update generated code <!-- .hark/changes/2025-11-05_stripe-openapi_update-generated-code.change.md -->
  * Add support for `capture_method` on `PaymentIntent.confirm().$params.payment_method_option.card_present`, `PaymentIntent.create().$params.payment_method_option.card_present`, `PaymentIntent.payment_method_options.card_present`, and `PaymentIntent.update().$params.payment_method_option.card_present`

## <a id="18-1-0"></a>18.1.0 - 2025-10-29
This release changes the pinned API version to `2025-10-29.clover`.

* [#1942](https://github.com/stripe/stripe-php/pull/1942) Update generated code <!-- .hark/changes/2025-10-27_stripe-openapi_update-generated-code.change.md -->
  * Add support for new resources `PaymentAttemptRecord`, `PaymentIntentAmountDetailsLineItem`, and `PaymentRecord`
  * Add support for `all` and `retrieve` methods on resource `PaymentAttemptRecord`
  * Add support for `report_payment_attempt_canceled`, `report_payment_attempt_failed`, `report_payment_attempt_guaranteed`, `report_payment_attempt_informational`, `report_payment_attempt`, `report_payment`, `report_refund`, and `retrieve` methods on resource `PaymentRecord`
  * Add support for `all` method on resource `PaymentIntentAmountDetailsLineItem`
  * Add support for `representative_declaration` on `Account.company`, `Account.create().$params.company`, `Account.update().$params.company`, and `Token.create().$params.account.company`
  * Change `Billing\CreditGrant.create().$params.category` to be optional
  * Add support for `payment_method_configuration` on `BillingPortal\Configuration.create().$params.feature.payment_method_update` and `BillingPortal\Configuration.update().$params.feature.payment_method_update`
  * Add support for new value `solana` on enum `Charge.payment_method_details.crypto.network`
  * Add support for `twint` on `Checkout.Session.payment_method_options` and `Checkout\Session.create().$params.payment_method_option`
  * Add support for new value `custom` on enums `ConfirmationToken.payment_method_preview.type` and `PaymentMethod.type`
  * Add support for `payment_record_refund` and `type` on `CreditNote.create().$params.refund`, `CreditNote.preview().$params.refund`, `CreditNote.preview_lines().$params.refund`, and `CreditNote.refunds[]`
  * Add support for `customer_sheet` and `mobile_payment_element` on `CustomerSession.components` and `CustomerSession.create().$params.component`
  * Add support for `provider` on `Customer.tax`
  * Add support for new values `balance_settings.updated` and `invoice.payment_attempt_required` on enum `Event.type`
  * Add support for new value `platform_terms_of_service` on enum `File.purpose`
  * Add support for `payment_record` on `Invoice.attach_payment().$params`, `InvoicePayment.all().$params.payment`, and `InvoicePayment.payment`
  * Change type of `InvoicePayment.all().$params.payment.type` from `literal('payment_intent')` to `enum('payment_intent'|'payment_record')`
  * Add support for new value `custom` on enums `Invoice.payment_settings.payment_method_types` and `Subscription.payment_settings.payment_method_types`
  * Add support for `amount_details` on `PaymentIntent.capture().$params`, `PaymentIntent.confirm().$params`, `PaymentIntent.create().$params`, `PaymentIntent.increment_authorization().$params`, and `PaymentIntent.update().$params`
  * Add support for `payment_details` on `PaymentIntent.capture().$params`, `PaymentIntent.confirm().$params`, `PaymentIntent.create().$params`, `PaymentIntent.increment_authorization().$params`, `PaymentIntent.update().$params`, and `PaymentIntent`
  * Add support for `discount_amount`, `line_items`, `shipping`, and `tax` on `PaymentIntent.amount_details`
  * Add support for `name_collection` on `PaymentLink.create().$params`, `PaymentLink.update().$params`, and `PaymentLink`
  * Add support for new value `mb_way` on enum `PaymentLink.payment_method_types`
  * Add support for `crypto` on `PaymentMethodConfiguration.create().$params`, `PaymentMethodConfiguration.update().$params`, `PaymentMethodConfiguration`, and `Refund.destination_details`
  * Add support for `mb_way` on `PaymentMethodConfiguration.create().$params`, `PaymentMethodConfiguration.update().$params`, and `PaymentMethodConfiguration`
  * Add support for `custom` on `PaymentMethod.create().$params` and `PaymentMethod`
  * Add support for `excluded_payment_method_types` on `SetupIntent.create().$params`, `SetupIntent.update().$params`, and `SetupIntent`
  * Add support for `tw` on `Tax.Registration.country_options` and `Tax\Registration.create().$params.country_option`
  * Add support for `gip` on `Terminal.Configuration.tipping`, `Terminal\Configuration.create().$params.tipping`, and `Terminal\Configuration.update().$params.tipping`
  * Add support for `last_seen_at` on `Terminal.Reader`
  * Add support for `gt`, `gte`, `lt`, `lte`, and `types` on `V2\Core\Event.all().$params`
  * Change `V2\Core\Event.all().$params.object_id` to be optional
  * Add support for snapshot event `BALANCE_SETTINGS_UPDATED` with resource `BalanceSettings`
  * Add support for snapshot event `INVOICE_PAYMENT_ATTEMPT_REQUIRED` with resource `Invoice`
  * Add support for error code `payment_intent_rate_limit_exceeded` on `Invoice.last_finalization_error`, `PaymentIntent.last_payment_error`, `SetupAttempt.setup_error`, `SetupIntent.last_setup_error`, and `StripeError`
* [#1946](https://github.com/stripe/stripe-php/pull/1946) Update generated code <!-- .hark/changes/2025-10-28_stripe-openapi_update-generated-code.change.md -->
  * Improve docs for PaymentIntent related endpoints

## <a id="18-0-0"></a>18.0.0 - 2025-09-30
This release changes the pinned API version to `2025-09-30.clover`.

This release contains breaking changes (prefixed with ⚠️ below)

* ⚠️ [#1898](https://github.com/stripe/stripe-php/pull/1898) Build SDK w/ V2 OpenAPI spec <!-- .hark/changes/2025-09-08_xavdid_build-sdk-w.change.md -->
  - ⚠️ The delete methods for v2 APIs (the ones in the `StripeClient.v2` namespace) now return a `V2DeletedObject` which has the id of the object that has been deleted and a string representing the type of the object that has been deleted.
  - the generated types of some properties in `EventDestination` changed from `something: null|string` to `something?: string`
* ⚠️ [#1905](https://github.com/stripe/stripe-php/pull/1905) Added StripeContext, StripeAccount and StripeVersion to BaseStripeClientInterface <!-- .hark/changes/2025-09-23_prathmesh_added-stripecontex-stripeaccoun.change.md -->
  - ⚠️ Add getter methods `getStripeContext`, `getStripeVersion` and `getStripeAccount` to `BaseStripeClientInterface`. Users with custom StripeClient that implement `StripeClientInterface`, `StripeStreamingClientInterface` or `BaseStripeClientInterface` will have to add implementations for these methods.
* ⚠️ [#1903](https://github.com/stripe/stripe-php/pull/1903) Add strongly typed EventNotifications <!-- .hark/changes/2025-09-25_xavdid_add-strongly-typed.change.md -->

  We've overhauled how V2 Events are handled in the SDK! This approach should provide a lot more information at authoring and compile time, leading to more robust integrations. As part of this process, there are a number of changes to be aware of.
  - Added matching `EventNotification` classes for every v2 `Event`. For example, there's now a `V1BillingMeterErrorReportTriggeredEventNotification` to match the existing `V1BillingMeterErrorReportTriggeredEvent`. Each of these interfaces defines a `fetchEvent()` method to retrieve its corresponding event. For events with related objects, there's a `fetchRelatedObject()` method that performs the API call and casts the response to the correct type.
  - ⚠️ Rename function `StripeClient->parseThinEvent` to `StripeClient->parseEventNotification` and remove the `ThinEvent` class.
      - This function now returns a `Stripe\V2\Core\EventNotification` (which is the shared base class that all of the more specific `Stripe\*EventNotifications` classes  share) instead of `ThinEvent`. When applicable, these event notifications will have the `relatedObject` property and a `fetchRelatedObject()` function. They also have a `fetchEvent()` method to retrieve their corresponding `Stripe\Event\*Event` instance.
      - If you parse an event the SDK doesn't have types for (e.g. it's newer than the SDK you're using), you'll get an instance of `Stripe\Events\UnknownEventNotification` instead of a more specific type. It has both the `relatedObject` property and the `FetchRelatedObject()` function (but they may be/return `null`)
  - ⚠️ removed the `Util::json_decode_thin_event_object`. Its functionality was folded into the new `\Stripe\V2\EventNotification::fromJson` method.
* ⚠️ [#1916](https://github.com/stripe/stripe-php/pull/1916) Add `StripeContext` object <!-- .hark/changes/2025-09-26_xavdid_add-stripecontex-object.change.md -->
  - Add the `StripeContext` class. Previously you could only send a string for `stripe-context` header.
  - ⚠️ Change `EventNotification` (formerly known as `ThinEvent`)'s `context` property from `string` to `StripeContext`
* ⚠️ [#1920](https://github.com/stripe/stripe-php/pull/1920) Move `V2.Event` API resources to `V2.Core.Events` <!-- .hark/changes/2025-09-29_xavdid_move-v2-event.change.md -->
  - ⚠️ Move all V2 Event-related resources (`Event`, `RelatedObject`, etc) from `Stripe\V2` to `Stripe\V2\Core`. They now correctly match their API path and are in line with all other resources. To update your code:
  ```diff
  -Stripe\V2\Event
  +Stripe\V2\Core\Event
  ```
* [#1925](https://github.com/stripe/stripe-php/pull/1925) add version deprecation note to README <!-- .hark/changes/2025-09-30_xavdid_add-version-deprecation.change.md -->
  - NOTE: we'll be dropping support for PHP 5.6, 7.0, and 7.1 in the next major version (March 2026). The README has been updated with a link to our new [language version support policy](https://docs.stripe.com/sdks/versioning?lang=php#stripe-sdk-language-version-support-policy)
* ⚠️ [#1900](https://github.com/stripe/stripe-php/pull/1900) Update generated code based on incoming API changes in the `2025-09-30.clover` API version. <!-- .hark/changes/2025-09-23_stripe-openapi_1912-update-generated.change.md -->
  * ⚠️ Remove support for `link` and `pay_by_bank` on `PaymentMethod.update().$params`
  * ⚠️ Remove support for `coupon` on `Discount`, `PromotionCode.create().$params`, and `PromotionCode`. Use `Discount.source.coupon`, `PromotionCode.create().$params.promotion.code`, and `PromotionCode.promotion.code` instead.
  * ⚠️ Remove support for values `saturday` and `sunday` from enum `Account.settings.payouts.schedule.weekly_payout_days`
  * ⚠️ Remove support for `iterations` on `Invoice.create_preview().$params.schedule_detail.phase`, `SubscriptionSchedule.create().$params.phase`, and `SubscriptionSchedule.update().$params.phase`
  * Add support for new value `prevented` on enum `Dispute.status`
  * Add support for new resource `BalanceSettings`
  * Add support for `retrieve` and `update` methods on resource `BalanceSettings`
  * Add support for new values `external_request` and `unsupported_business_type` on enums `Account.future_requirements.errors[].code`, `Account.requirements.errors[].code`, `BankAccount.future_requirements.errors[].code`, `BankAccount.requirements.errors[].code`, `Capability.future_requirements.errors[].code`, `Capability.requirements.errors[].code`, `Person.future_requirements.errors[].code`, and `Person.requirements.errors[].code`
  * Add support for `source` on `Discount`
  * Add support for `mb_way_payments` on `Account.capabilities`, `Account.create().$params.capability`, and `Account.update().$params.capability`
  * Add support for `trial_update_behavior` on `BillingPortal.Configuration.features.subscription_update`, `BillingPortal\Configuration.create().$params.feature.subscription_update`, and `BillingPortal\Configuration.update().$params.feature.subscription_update`
  * Add support for `mb_way` on `Charge.payment_method_details`, `ConfirmationToken.create().$params.payment_method_datum`, `ConfirmationToken.payment_method_preview`, `PaymentIntent.confirm().$params.payment_method_datum`, `PaymentIntent.confirm().$params.payment_method_option`, `PaymentIntent.create().$params.payment_method_datum`, `PaymentIntent.create().$params.payment_method_option`, `PaymentIntent.payment_method_options`, `PaymentIntent.update().$params.payment_method_datum`, `PaymentIntent.update().$params.payment_method_option`, `PaymentMethod.create().$params`, `PaymentMethod`, `SetupIntent.confirm().$params.payment_method_datum`, `SetupIntent.create().$params.payment_method_datum`, and `SetupIntent.update().$params.payment_method_datum`
  * Add support for `branding_settings` and `name_collection` on `Checkout.Session` and `Checkout\Session.create().$params`
  * Add support for `excluded_payment_method_types` on `Checkout.Session`, `Checkout\Session.create().$params`, `PaymentIntent.confirm().$params`, and `PaymentIntent.update().$params`
  * Add support for `unit_label` on `Checkout\Session.create().$params.line_item.price_datum.product_datum`, `Invoice.add_lines().$params.line.price_datum.product_datum`, `Invoice.update_lines().$params.line.price_datum.product_datum`, `InvoiceLineItem.update().$params.price_datum.product_datum`, and `PaymentLink.create().$params.line_item.price_datum.product_datum`
  * Add support for `alma`, `billie`, and `satispay` on `Checkout.Session.payment_method_options` and `Checkout\Session.create().$params.payment_method_option`
  * Add support for `demo_pay` on `Checkout\Session.create().$params.payment_method_option`
  * Add support for `capture_method` on `Checkout.Session.payment_method_options.affirm`, `Checkout.Session.payment_method_options.afterpay_clearpay`, `Checkout.Session.payment_method_options.amazon_pay`, `Checkout.Session.payment_method_options.card`, `Checkout.Session.payment_method_options.cashapp`, `Checkout.Session.payment_method_options.klarna`, `Checkout.Session.payment_method_options.link`, `Checkout.Session.payment_method_options.mobilepay`, `Checkout.Session.payment_method_options.revolut_pay`, `Checkout\Session.create().$params.payment_method_option.affirm`, `Checkout\Session.create().$params.payment_method_option.afterpay_clearpay`, `Checkout\Session.create().$params.payment_method_option.amazon_pay`, `Checkout\Session.create().$params.payment_method_option.card`, `Checkout\Session.create().$params.payment_method_option.cashapp`, `Checkout\Session.create().$params.payment_method_option.klarna`, `Checkout\Session.create().$params.payment_method_option.link`, `Checkout\Session.create().$params.payment_method_option.mobilepay`, and `Checkout\Session.create().$params.payment_method_option.revolut_pay`
  * Add support for `flexible` on `Checkout\Session.create().$params.subscription_datum.billing_mode`, `Invoice.create_preview().$params.schedule_detail.billing_mode`, `Invoice.create_preview().$params.subscription_detail.billing_mode`, `Quote.create().$params.subscription_datum.billing_mode`, `Quote.subscription_data.billing_mode`, `Subscription.billing_mode`, `Subscription.create().$params.billing_mode`, `Subscription.migrate().$params.billing_mode`, `SubscriptionSchedule.billing_mode`, and `SubscriptionSchedule.create().$params.billing_mode`
  * Add support for `business_name` and `individual_name` on `Checkout.Session.collected_information`, `Checkout.Session.customer_details`, `Customer.create().$params`, `Customer.update().$params`, and `Customer`
  * Add support for new values `mb_way` on enums `ConfirmationToken.payment_method_preview.type` and `PaymentMethod.type`
  * Add support for `chargeback_loss_reason_code` on `Dispute.payment_method_details.klarna`
  * Add support for `net_amount` and `proration_details` on `InvoiceItem`
  * Add support for `fraud_disputability_likelihood` and `risk_assessment` on `Issuing\Authorization.create().$params`
  * Add support for `second_line` on `Issuing.Card`
  * Add support for new values `mb_way` on enum `PaymentIntent.excluded_payment_method_types`
  * Add support for `fr_meal_voucher_conecs` on `PaymentMethodConfiguration.create().$params` and `PaymentMethodConfiguration.update().$params`
  * Add support for `promotion` on `PromotionCode.create().$params` and `PromotionCode`
  * Add support for new values `acknowledged` and `payment_never_settled` on enum `Review.closed_reason`
  * Add support for `provider` on `Tax.Settings.defaults`
  * Add support for `bbpos_wisepad3` on `Terminal.Configuration`, `Terminal\Configuration.create().$params`, and `Terminal\Configuration.update().$params`
  * Add support for `address_kana`, `address_kanji`, `display_name_kana`, `display_name_kanji`, and `phone` on `Terminal.Location`, `Terminal\Location.create().$params`, and `Terminal\Location.update().$params`
  * Change `Terminal\Location.create().$params.address` to be optional
  * Change `Terminal\Location.create().$params.display_name` to be optional
  * Add support for error codes `financial_connections_account_pending_account_numbers` and `financial_connections_account_unavailable_account_numbers` on `Invoice.last_finalization_error`, `PaymentIntent.last_payment_error`, `SetupAttempt.setup_error`, `SetupIntent.last_setup_error`, and `StripeError`
* [#1921](https://github.com/stripe/stripe-php/pull/1921) Update generated code <!-- .hark/changes/2025-09-29_stripe-openapi_update-generated-code.change.md -->
  * Change `Invoice.id` to be required.
* [#1923](https://github.com/stripe/stripe-php/pull/1923) Update generated code <!-- .hark/changes/2025-09-29_stripe-openapi_update-generated-code2.change.md -->
  * Remove support for `balance_report` and `payout_reconciliation_report` on `AccountSession.components` and `AccountSession.create().$params.component`

## <a id="17-6-0"></a>17.6.0 - 2025-08-27
This release changes the pinned API version to `2025-08-27.basil`.

* [#1894](https://github.com/stripe/stripe-php/pull/1894) Add getter for Stripe Account on BaseStripeClient <!-- .hark/changes/2025-08-19_prathmesh_add-getter-stripe.change.md -->
  - Add `getStripeAccount` method on `BaseStripeClient` to retrieve [Stripe Account ID](https://docs.stripe.com/connect/authentication?lang=php) from a `StripeClient` instance.
* [#1895](https://github.com/stripe/stripe-php/pull/1895) Add section on private preview SDKs in readme <!-- .hark/changes/2025-08-27_ramya_add-section-private.change.md -->
* [#1890](https://github.com/stripe/stripe-php/pull/1890) Update generated code. <!-- .hark/changes/2025-08-27_stripe-openapi_update-generated-code.change.md -->
  * Add support for `balance_report`, `payout_details`, and `payout_reconciliation_report` on `AccountSession.components` and `AccountSession.create().$params.component`
  * Add support for `name` on `BillingPortal.Configuration`, `BillingPortal\Configuration.create().$params`, and `BillingPortal\Configuration.update().$params`
  * Add support for `installments` on `Charge.payment_method_details.alma`
  * Add support for `transaction_id` on `Charge.payment_method_details.alma`, `Charge.payment_method_details.amazon_pay`, `Charge.payment_method_details.billie`, `Charge.payment_method_details.kakao_pay`, `Charge.payment_method_details.kr_card`, `Charge.payment_method_details.naver_pay`, `Charge.payment_method_details.payco`, `Charge.payment_method_details.revolut_pay`, `Charge.payment_method_details.samsung_pay`, and `Charge.payment_method_details.satispay`
  * Add support for `location` and `reader` on `Charge.payment_method_details.paynow`
  * Add support for `amount_includes_iof` on `Checkout.Session.payment_method_options.pix`, `Checkout\Session.create().$params.payment_method_option.pix`, `PaymentIntent.confirm().$params.payment_method_option.pix`, `PaymentIntent.create().$params.payment_method_option.pix`, `PaymentIntent.payment_method_options.pix`, and `PaymentIntent.update().$params.payment_method_option.pix`
  * Add support for new values `block` and `resolution` on enum `Dispute.payment_method_details.card.case_type`
  * Add support for new value `terminal_android_apk` on enum `File.purpose`
  * Add support for `metadata` and `period` on `Invoice.create_preview().$params.schedule_detail.phase.add_invoice_item`, `Subscription.create().$params.add_invoice_item`, `Subscription.update().$params.add_invoice_item`, `SubscriptionSchedule.create().$params.phase.add_invoice_item`, `SubscriptionSchedule.phases[].add_invoice_items[]`, and `SubscriptionSchedule.update().$params.phase.add_invoice_item`
  * Add support for `exp_month` and `exp_year` on `Issuing\Card.create().$params`
  * Add support for `excluded_payment_method_types` on `PaymentIntent.create().$params` and `PaymentIntent`
  * Add support for `payout_method` on `Payout.create().$params` and `Payout`
  * Add support for `mxn` on `Terminal.Configuration.tipping`, `Terminal\Configuration.create().$params.tipping`, and `Terminal\Configuration.update().$params.tipping`
  * Add support for `card` on `Terminal\Reader.present_payment_method().$params`
  * Add support for error codes `customer_session_expired` and `india_recurring_payment_mandate_canceled` on `Invoice.last_finalization_error`, `PaymentIntent.last_payment_error`, `SetupAttempt.setup_error`, `SetupIntent.last_setup_error`, and `StripeError`

## <a id="17-5-0"></a>17.5.0 - 2025-07-30
This release changes the pinned API version to `2025-07-30.basil`.

* [#1881](https://github.com/stripe/stripe-php/pull/1881) Ensure compatibility with POST on older versions of libcurl <!-- .hark/changes/2025-07-08_jar_ensure-compatibilit-post.change.md -->
  * Fixes an issue with older versions of php/libcurl where certain SDK calls that have empty POST bodies will result in a 400 Bad Request returned from the server.
* [#1887](https://github.com/stripe/stripe-php/pull/1887) Update generated code <!-- .hark/changes/2025-07-30_stripe-openapi_update-generated-code.change.md -->
  * Add support for `origin_context` on `Checkout.Session`

## <a id="17-4-0"></a>17.4.0 - 2025-07-01
This release changes the pinned API version to `2025-06-30.basil`.

* [#1878](https://github.com/stripe/stripe-php/pull/1878) Update generated code <!-- .hark/changes/2025-06-12_stripe-openapi_update-generated-code.change.md -->
  * Add constant `CURRENT_MAJOR` in `ApiVersion`
* [#1880](https://github.com/stripe/stripe-php/pull/1880) Update generated code <!-- .hark/changes/2025-07-01_stripe-openapi_update-generated-code.change.md -->
  * Add support for `migrate` method on resource `Subscription`
  * Add support for `collect_payment_method` and `confirm_payment_intent` methods on resource `Terminal.Reader`
  * Add support for new value `crypto` on enums `ConfirmationToken.payment_method_preview.type` and `PaymentMethod.type`
  * Change type of `Dispute.enhanced_eligibility_types` from `literal('visa_compelling_evidence_3')` to `enum('visa_compelling_evidence_3'|'visa_compliance')`
  * Add support for new value `terminal.reader.action_updated` on enum `Event.type`
  * Add support for `related_person` on `Identity.VerificationSession`
  * Add support for new value `crypto` on enums `Invoice.payment_settings.payment_method_types` and `Subscription.payment_settings.payment_method_types`
  * Add support for `crypto` on `PaymentMethod`
  * Add support for new value `buut` on enum `PaymentMethod.ideal.bank`
  * Add support for new value `BUUTNL2A` on enum `PaymentMethod.ideal.bic`
  * Add support for `billing_mode` on `SubscriptionSchedule` and `Subscription`
  * Add support for new values `collect_payment_method` and `confirm_payment_intent` on enum `Terminal.Reader.action.type`
  * Add support for snapshot event `TERMINAL_READER_ACTION_UPDATED` with resource `Terminal.Reader`

## <a id="17-3-0"></a>17.3.0 - 2025-05-29
This release changes the pinned API version to `2025-05-28.basil`.

* [#1871](https://github.com/stripe/stripe-php/pull/1871) Update generated code <!-- .hark/changes/2025-05-27_stripe-openapi_update-generated-code.change.md -->
  * Add support for `attach_payment` method on resource `Invoice`
  * Add support for `collect_inputs` method on resource `Terminal.Reader`
  * Add support for `succeed_input_collection` and `timeout_input_collection` test helper methods on resource `Terminal.Reader`
  * Add support for `refund_and_dispute_prefunding` on `Balance`
  * Add support for `balance_type` on `BalanceTransaction`
  * Add support for `post_payment_amount` and `pre_payment_amount` on `CreditNote`
  * Add support for new value `mixed` on enum `CreditNote.type`
  * Add support for new value `invoice_payment.paid` on enum `Event.type`
  * Add support for `kakao_pay`, `kr_card`, `naver_pay`, `payco`, and `samsung_pay` on `PaymentMethodConfiguration`
  * Add support for `billing_thresholds` on `SubscriptionItem` and `Subscription`
  * Add support for `metadata` on `Tax.CalculationLineItem`
  * Add support for new value `collect_inputs` on enum `Terminal.Reader.action.type`
  * Add support for new value `simulated_stripe_s700` on enum `Terminal.Reader.device_type`
  * Add support for snapshot event `INVOICE_PAYMENT_PAID` with resource `InvoicePayment`
  * Add support for error code `forwarding_api_upstream_error` on `Invoice.last_finalization_error`, `PaymentIntent.last_payment_error`, `SetupAttempt.setup_error`, `SetupIntent.last_setup_error`, and `StripeError`

## <a id="17-2-1"></a>17.2.1 - 2025-05-19
* [#1866](https://github.com/stripe/stripe-php/pull/1866) Adds CONTRIBUTING.md <!-- .hark/changes/2025-05-02_jar_adds-contributing-md.change.md -->
* [#1869](https://github.com/stripe/stripe-php/pull/1869) Fixed type of map parameters(eg. metadata, currency_options) from `StripeObject` to `array<KType, VType>` in all methods. <!-- .hark/changes/2025-05-16_prathmesh_fixed-type-map.change.md -->

## <a id="17-2-0"></a>17.2.0 - 2025-04-30
This release changes the pinned API version to `2025-04-30.basil`.

* [#1856](https://github.com/stripe/stripe-php/pull/1856) Faster parallel runner for PHP formatter <!-- .hark/changes/2025-04-11_prathmesh_faster-parallel-runner.change.md -->
* [#1857](https://github.com/stripe/stripe-php/pull/1857) Include new PHP 8.3 and 8.4 in CI <!-- .hark/changes/2025-04-15_prathmesh_include-new-php.change.md -->
* [#1839](https://github.com/stripe/stripe-php/pull/1839) Update generated code <!-- .hark/changes/2025-04-24_stripe-openapi_update-generated-code.change.md -->
  * Add support for new value `tax_id_prohibited` on enums `Invoice.last_finalization_error.code`, `PaymentIntent.last_payment_error.code`, `SetupAttempt.setup_error.code`, `SetupIntent.last_setup_error.code`, and `StripeError.code`
  * Add support for `wallet_options` on `Checkout.Session`
  * Add support for `context` on `Event`
  * Add support for new values `aw_tin`, `az_tin`, `bd_bin`, `bf_ifu`, `bj_ifu`, `cm_niu`, `cv_nif`, `et_tin`, `kg_tin`, and `la_tin` on enums `Invoice.customer_tax_ids[].type` and `TaxId.type`
  * Add support for new value `affirm` on enums `Invoice.payment_settings.payment_method_types` and `Subscription.payment_settings.payment_method_types`
  * Add support for `pix` on `PaymentMethodConfiguration`
  * Add support for `klarna` on `PaymentMethodDomain`
  * Add support for `us_cfpb_data` on `Person`
  * Add support for `pending_reason` on `Refund`
  * Change type of `Tax.CalculationLineItem.reference` from `nullable(string)` to `string`

## <a id="17-1-1"></a>17.1.1 - 2025-04-04
* [#1847](https://github.com/stripe/stripe-php/pull/1847) Remove stdClass from object shapes <!-- .hark/changes/2025-04-04_prathmesh_remove-stdclass-object.change.md -->
  * Remove intersection with `stdClass` in resource properties and fixed `instanceof` checks.

## <a id="17-1-0"></a>17.1.0 - 2025-04-02
* [#1843](https://github.com/stripe/stripe-php/pull/1843) Add null type in resource fields to non required objects <!-- .hark/changes/2025-04-02_prathmesh_add-null-type.change.md -->
  * Fixes nullable resource properties that were incorrectly set as required in PHPDocs

## <a id="17-0-0"></a>17.0.0 - 2025-04-01
This release changes the pinned API version to `2025-03-31.basil`.

* [#1837](https://github.com/stripe/stripe-php/pull/1837) Better type hints in your editor!! <!-- .hark/changes/2025-03-31_prathmesh_better-type-hints.change.md -->
  * Added type hints for method parameters
  * Improved type hints for resource properties that are not primitive types. Take for example, the invoice settings in Customer resource. Previously, you could not reference inner fields like `custom_fields` on `customer->invoice_settings` without PHPStan complaining. This is now fixed.
* ⚠️ [#1818](https://github.com/stripe/stripe-php/pull/1818) Support for APIs in the new API version 2025-03-31.basil <!-- .hark/changes/2025-03-31_stripe-openapi_support-apis-new.change.md -->

  This release changes the pinned API version to `2025-03-31.basil`.

  ### ⚠️ Breaking changes due to changes in the Stripe API

  Please review details for the breaking changes and alternatives in the [Stripe API changelog](https://docs.stripe.com/changelog/basil#2025-03-31.basil) before upgrading.

  * Remove support for resources `UsageRecordSummary` and `UsageRecord`
  * Remove support for `create` method on resource `UsageRecord`
  * Remove support for `all` method on resource `UsageRecordSummary`
  * Remove support for `upcomingLines` and `upcoming` methods on resource `Invoice`
  * Remove support for `invoice` on `Charge` and `PaymentIntent`
  * Remove support for `shipping_details` on `Checkout.Session`
  * Remove support for `refund` on `CreditNote`
  * Remove support for `tax_amounts` on `CreditNoteLineItem`, `CreditNote`, and `InvoiceLineItem`
  * Remove support for `amount_excluding_tax` and `unit_amount_excluding_tax` on `CreditNoteLineItem` and `InvoiceLineItem`
  * Remove support for `application_fee_amount`, `charge`, `paid_out_of_band`, `paid`, `payment_intent`, `quote`, `subscription`, `subscription_details`, `subscription_proration_date`, `tax`, `total_tax_amounts`, and `transfer_data` on `Invoice`
  * Remove support for `discount` on `Invoice` and `Subscription`
  * Remove support for `invoice_item`, `proration_details`, `proration`, `tax_rates`, and `type` on `InvoiceLineItem`
  * Remove support for `plan`, `price`, and `subscription_item` on `InvoiceItem` and `InvoiceLineItem`
  * Remove support for `subscription`, `unit_amount_decimal`, and `unit_amount` on `InvoiceItem`
  * Remove support for `aggregate_usage` on `Plan`
  * Remove support for `billing_thresholds` on `SubscriptionItem` and `Subscription`
  * Remove support for `current_period_end` and `current_period_start` on `Subscription`

  ### ⚠️ Other Breaking changes in the SDK
  * [#1826](https://github.com/stripe/stripe-php/pull/1826) configure max_nextwork_retries at the client level
    * Allow setting `maxNetworkRetries` at the `StripeClient` level via a new argument to the `RequestOptions` constructor
        * ⚠️ (potentially breaking) a client's configuration for `maxNetworkRetries` is set during client initialization. Subsequent calls to `Stripe::setMaxNetworkRetries()` after client creation **won't** affect that client.
    * Allow setting `maxNetworkRetries` per-request via the `max_network_retries` config argument. This works for both the service and resource based patterns. In both cases, an explicitly passed value takes precedence over the global (or client) value.
  * [#1835](https://github.com/stripe/stripe-php/pull/1835) Removed the protected method _searchResource as it is no longer used
    * ⚠️ Removed `_searchResource` method and `Search` trait. Use the public `search` method on `Charge`, `Customer`, `Invoice`, `PaymentIntent`, `Price`, `Product`, and `Subscription` resource.
  * [#1832](https://github.com/stripe/stripe-php/pull/1832) Added requestCollection and requestSearchResult to StripeClientInterface
    * ⚠️ Added `requestSearchResult`, `requestCollection` to `StripeClientInterface`. Developers building custom StripeClient will now have to implement these new methods.
        * Refer to our implementation in [BaseStripeClient](https://github.com/stripe/stripe-php/blob/f65c497d0bc175aaa04538602fd49645f44f9384/lib/BaseStripeClient.php#L259-L315) for guidance.


  ### Additions

  * Add support for new resource `InvoicePayment`
  * Add support for `all` and `retrieve` methods on resource `InvoicePayment`
  * Add support for new values `forwarding_api_retryable_upstream_error` and `setup_intent_mobile_wallet_unsupported` on enums `Invoice.last_finalization_error.code`, `PaymentIntent.last_payment_error.code`, `SetupAttempt.setup_error.code`, `SetupIntent.last_setup_error.code`, and `StripeError.code`
  * Add support for new values `stripe_balance_payment_debit_reversal` and `stripe_balance_payment_debit` on enum `BalanceTransaction.type`
  * Add support for new value `last` on enum `Billing.Meter.default_aggregation.formula`
  * Add support for `presentment_details` on `Charge`, `Checkout.Session`, `PaymentIntent`, and `Refund`
  * Add support for `optional_items` on `Checkout.Session` and `PaymentLink`
  * Add support for `permissions` on `Checkout.Session`
  * Add support for new value `custom` on enum `Checkout.Session.ui_mode`
  * Add support for new values `billie`, `nz_bank_account`, and `satispay` on enums `ConfirmationToken.payment_method_preview.type` and `PaymentMethod.type`
  * Add support for `refunds` on `CreditNote`
  * Add support for `total_taxes` on `CreditNote` and `Invoice`
  * Add support for `taxes` on `CreditNoteLineItem` and `InvoiceLineItem`
  * Add support for `checkout_session` on `CustomerBalanceTransaction`
  * Add support for new values `checkout_session_subscription_payment_canceled` and `checkout_session_subscription_payment` on enum `CustomerBalanceTransaction.type`
  * Add support for new value `invoice.overpaid` on enum `Event.type`
  * Add support for `amount_overpaid`, `confirmation_secret`, and `payments` on `Invoice`
  * Add support for `parent` on `InvoiceItem`, `InvoiceLineItem`, and `Invoice`
  * Add support for new values `klarna` and `nz_bank_account` on enums `Invoice.payment_settings.payment_method_types` and `Subscription.payment_settings.payment_method_types`
  * Add support for `pricing` on `InvoiceItem` and `InvoiceLineItem`
  * Add support for new value `network_fallback` on enum `Issuing.Authorization.request_history[].reason`
  * Add support for new value `expired` on enum `Issuing.Authorization.status`
  * Add support for new value `expired` on enum `PaymentIntent.cancellation_reason`
  * Add support for new values `billie` and `satispay` on enum `PaymentLink.payment_method_types`
  * Add support for `billie`, `nz_bank_account`, and `satispay` on `PaymentMethodConfiguration` and `PaymentMethod`
  * Add support for new value `canceled` on enum `Review.closed_reason`
  * Add support for `current_period_end` and `current_period_start` on `SubscriptionItem`
  * Add support for `wifi` on `Terminal.Configuration`

## <a id="16-6-0"></a>16.6.0 - 2025-02-24
This release changes the pinned API version to `2025-02-24.acacia`.

* [#1816](https://github.com/stripe/stripe-php/pull/1816) add codeowners file <!-- .hark/changes/2025-02-13_xavdid_add-codeowners-file.change.md -->
* [#1809](https://github.com/stripe/stripe-php/pull/1809) Update generated code <!-- .hark/changes/2025-02-24_stripe-openapi_update-generated-code.change.md -->
  * Add support for `priority` on `Billing.CreditGrant`
  * Add support for `collected_information` on `Checkout.Session`

## <a id="16-5-1"></a>16.5.1 - 2025-02-07
* [#1810](https://github.com/stripe/stripe-php/pull/1810) Make `httpClient()` a public, static method <!-- .hark/changes/2025-01-29_helenye_make-httpclient-public.change.md -->
* [#1811](https://github.com/stripe/stripe-php/pull/1811) Include a useful error message when a null byte is found in the URL path <!-- .hark/changes/2025-02-05_xavdid_include-useful-error.change.md -->

## <a id="16-5-0"></a>16.5.0 - 2025-01-27
This release changes the pinned API version to `2025-01-27.acacia`.

* [#1797](https://github.com/stripe/stripe-php/pull/1797) Added pull request template <!-- .hark/changes/2024-12-19_jar_added-pull-request.change.md -->
* [#1801](https://github.com/stripe/stripe-php/pull/1801) Add justfile, remove coveralls, and fix AUTOLOAD in CI <!-- .hark/changes/2025-01-09_xavdid_add-justfile-remove.change.md -->
* [#1802](https://github.com/stripe/stripe-php/pull/1802) ensure dependencies are installed for format and test recipes <!-- .hark/changes/2025-01-09_xavdid_ensure-dependencies-installed.change.md -->
* [#1806](https://github.com/stripe/stripe-php/pull/1806) Added CONTRIBUTING.md file <!-- .hark/changes/2025-01-16_jar_added-contributing-md.change.md -->
* [#1807](https://github.com/stripe/stripe-php/pull/1807) minor justfile fixes <!-- .hark/changes/2025-01-16_xavdid_minor-justfile-fixes.change.md -->
* [#1805](https://github.com/stripe/stripe-php/pull/1805) Restore testCoreEventsGet generated test <!-- .hark/changes/2025-01-17_jar_restore-testcoreeven-generated.change.md -->
* [#1804](https://github.com/stripe/stripe-php/pull/1804) Update generated code <!-- .hark/changes/2025-01-27_stripe-openapi_update-generated-code.change.md -->
  * Add support for `close` method on resource `Treasury.FinancialAccount`
  * Add support for `discounts` on `Checkout.Session`
  * Add support for new value `pay_by_bank` on enum `PaymentLink.payment_method_types[]`
  * Add support for `pay_by_bank` on `PaymentMethodConfiguration` and `PaymentMethod`
  * Add support for new value `pay_by_bank` on enum `PaymentMethod.type`
  * Add support for `is_default` and `nickname` on `Treasury.FinancialAccount`

## <a id="16-4-0"></a>16.4.0 - 2024-12-18
This release changes the pinned API version to `2024-12-18.acacia`.

* [#1793](https://github.com/stripe/stripe-php/pull/1793) Update generated code <!-- .hark/changes/2024-12-18_stripe-openapi_update-generated-code.change.md -->
  * Add support for new values `payout_minimum_balance_hold` and `payout_minimum_balance_release` on enum `BalanceTransaction.type`
  * Add support for `allow_redisplay` on `Card` and `Source`
  * Add support for `regulated_status` on `Card`
  * Add support for new value `request_signature` on enum `Forwarding.Request.replacements[]`
  * Change type of `LineItem.description` from `string` to `nullable(string)`
  * Add support for new values `al_tin`, `am_tin`, `ao_tin`, `ba_tin`, `bb_tin`, `bs_tin`, `cd_nif`, `gn_nif`, `kh_tin`, `me_pib`, `mk_vat`, `mr_nif`, `np_pan`, `sn_ninea`, `sr_fin`, `tj_tin`, `ug_tin`, `zm_tin`, and `zw_tin` on enum `TaxId.type`

## <a id="16-3-0"></a>16.3.0 - 2024-11-20
This release changes the pinned API version to `2024-11-20.acacia`.

* [#1786](https://github.com/stripe/stripe-php/pull/1786) Update generated code <!-- .hark/changes/2024-11-20_stripe-openapi_update-generated-code.change.md -->
  * Add support for `respond` test helper method on resource `Issuing.Authorization`
  * Add support for `adaptive_pricing` on `Checkout.Session`
  * Add support for new value `subscribe` on enums `Checkout.Session.submit_type` and `PaymentLink.submit_type`
  * Add support for new value `financial_account_statement` on enum `File.purpose`
  * Add support for `fraud_challenges` and `verified_by_fraud_challenge` on `Issuing.Authorization`
  * Add support for `trace_id` on `Payout`
  * Add support for new value `li_vat` on enum `TaxId.type`
  * Add support for new value `service_tax` on enum `TaxRate.tax_type`
  * Change type of `Treasury.InboundTransfer.origin_payment_method` from `string` to `nullable(string)`

## <a id="16-2-0"></a>16.2.0 - 2024-10-29
This release changes the pinned API version to `2024-10-28.acacia`.

* [#1772](https://github.com/stripe/stripe-php/pull/1772) Update generated code <!-- .hark/changes/2024-10-29_stripe-openapi_update-generated-code.change.md -->
  * Add support for new resource `V2.EventDestinations`
  * Add support for `create`, `retrieve`, `update`, `list`, `delete`, `disable`, `enable` and `ping` methods on resource `V2.EventDestinations`
  * Add support for `submit_card` test helper method on resource `Issuing.Card`
  * Add support for `groups` on `Account`
  * Add support for `enhanced_eligibility_types` on `Dispute`
  * Add support for new values `issuing_transaction.purchase_details_receipt_updated` and `refund.failed` on enum `Event.type`
  * Add support for `metadata` on `Forwarding.Request`
  * Add support for new value `alma` on enum `PaymentLink.payment_method_types[]`
  * Add support for `alma` on `PaymentMethodConfiguration` and `PaymentMethod`
  * Add support for `kakao_pay`, `kr_card`, `naver_pay`, `payco`, and `samsung_pay` on `PaymentMethod`
  * Add support for new values `alma`, `kakao_pay`, `kr_card`, `naver_pay`, `payco`, and `samsung_pay` on enum `PaymentMethod.type`
  * Add support for `amazon_pay` on `PaymentMethodDomain`
  * Add support for new values `by_tin`, `ma_vat`, `md_vat`, `tz_vat`, `uz_tin`, and `uz_vat` on enum `TaxId.type`
  * Add support for `flat_amount` and `rate_type` on `TaxRate`
  * Add support for new value `retail_delivery_fee` on enum `TaxRate.tax_type`

## <a id="16-1-1"></a>16.1.1 - 2024-10-18
* [#1771](https://github.com/stripe/stripe-php/pull/1771) Renamed example file names <!-- .hark/changes/2024-10-04_prathmesh_renamed-example-file.change.md -->
* [#1773](https://github.com/stripe/stripe-php/pull/1773) Clean up examples <!-- .hark/changes/2024-10-08_jar_clean-up-examples.change.md -->
* [#1775](https://github.com/stripe/stripe-php/pull/1775) Deserialize into correct v2 EventData types <!-- .hark/changes/2024-10-18_helenye_deserialize-correct-v2.change.md -->
  * Fixes a bug where v2 EventData was not being deserialized into the appropriate type for `V1BillingMeterErrorReportTriggeredEvent` and `V1BillingMeterNoMeterFoundEvent`
* [#1776](https://github.com/stripe/stripe-php/pull/1776) update object tags for meter-related classes <!-- .hark/changes/2024-10-18_xavdid_update-object-tags.change.md -->
  - fixes a bug where the `object` property of the `MeterEvent`, `MeterEventAdjustment`, and `MeterEventSession` didn't match the server.

## <a id="16-1-0"></a>16.1.0 - 2024-10-03
* [#1765](https://github.com/stripe/stripe-php/pull/1765) Update generated code <!-- .hark/changes/2024-10-03_stripe-openapi_update-generated-code.change.md -->
  * Remove the support for resource `Margin` that was accidentally made public in the last release

## <a id="16-0-0"></a>16.0.0 - 2024-10-01
This release changes the pinned API version to `2024-09-30.acacia`.

* [#1756](https://github.com/stripe/stripe-php/pull/1756) Support for APIs in the new API version 2024-09-30.acacia <!-- .hark/changes/2024-10-01_ramya_support-apis-new.change.md -->

  This release changes the pinned API version to `2024-09-30.acacia`. Please read the [API Changelog](https://docs.stripe.com/changelog/acacia#2024-09-30.acacia) and carefully review the API changes before upgrading.

  ### ⚠️ Breaking changes

  * Rename `usage_threshold_config` to `usage_threshold` on `Billing.Alert`
  * Remove support for `filter` on `Billing.Alert`. Use the filters on the `usage_threshold` instead


  ### Additions

  * Add support for new value `international_transaction` on enum `Treasury.ReceivedCredit.failure_code`
  * Add support for new Usage Billing APIs `Billing.MeterEvent`, `Billing.MeterEventAdjustments`, `Billing.MeterEventSession`, `Billing.MeterEventStream` and the new Events API `Core.Events` under the [v2 namespace ](https://docs.stripe.com/api-v2-overview)
  * Add new method `parseThinEvent()` on the `StripeClient` class to parse [thin events](https://docs.stripe.com/events/how-events-work#thin-events).
  * Add a new method [rawRequest()](https://github.com/stripe/stripe-node/tree/master?tab=readme-ov-file#custom-requests) on the `StripeClient` class that takes a HTTP method type, url and relevant parameters to make requests to the Stripe API that are not yet supported in the SDK.

## <a id="15-10-0"></a>15.10.0 - 2024-09-18
* [#1747](https://github.com/stripe/stripe-php/pull/1747) Update generated code <!-- .hark/changes/2024-09-18_stripe-openapi_update-generated-code.change.md -->
  * Add support for new value `international_transaction` on enum `Treasury.ReceivedDebit.failure_code`
* [#1745](https://github.com/stripe/stripe-php/pull/1745) Update generated code <!-- .hark/changes/2024-09-18_stripe-openapi_update-generated-code2.change.md -->
  * Add support for new value `terminal_reader_invalid_location_for_activation` on enum `StripeError.code`
  * Add support for `automatically_finalizes_at` on `Invoice`

## <a id="15-9-0"></a>15.9.0 - 2024-09-12
* [#1737](https://github.com/stripe/stripe-php/pull/1737) Update generated code <!-- .hark/changes/2024-09-12_stripe-openapi_update-generated-code.change.md -->
  * Add support for new resource `InvoiceRenderingTemplate`
  * Add support for `all`, `archive`, `retrieve`, and `unarchive` methods on resource `InvoiceRenderingTemplate`

## <a id="15-8-0"></a>15.8.0 - 2024-08-29
* [#1742](https://github.com/stripe/stripe-php/pull/1742) Generate SDK for OpenAPI spec version 1230 <!-- .hark/changes/2024-08-29_ramya_generate-sdk-openapi.change.md -->
  * Add support for new value `issuing_regulatory_reporting` on enum `File.purpose`
  * Add support for new value `hr_oib` on enum `TaxId.type`
  * Add support for `status_details` on `TestHelpers.TestClock`

## <a id="15-7-0"></a>15.7.0 - 2024-08-15
* [#1736](https://github.com/stripe/stripe-php/pull/1736) Update generated code <!-- .hark/changes/2024-08-15_stripe-openapi_update-generated-code.change.md -->

## <a id="15-6-0"></a>15.6.0 - 2024-08-08
* [#1729](https://github.com/stripe/stripe-php/pull/1729) Update generated code <!-- .hark/changes/2024-08-08_stripe-openapi_update-generated-code.change.md -->
  * Add support for `activate`, `all`, `archive`, `create`, `deactivate`, and `retrieve` methods on resource `Billing.Alert`
  * Add support for `retrieve` method on resource `Tax.Calculation`
  * Add support for new value `invalid_mandate_reference_prefix_format` on enum `StripeError.code`
  * Add support for `related_customer` on `Identity.VerificationSession`
  * Add support for new value `financial_addresses.aba.forwarding` on enums `Treasury.FinancialAccount.active_features[]`, `Treasury.FinancialAccount.pending_features[]`, and `Treasury.FinancialAccount.restricted_features[]`

## <a id="15-5-0"></a>15.5.0 - 2024-08-01
* [#1727](https://github.com/stripe/stripe-php/pull/1727) Update generated code <!-- .hark/changes/2024-08-01_stripe-openapi_update-generated-code.change.md -->
  * Add support for new resources `Billing.AlertTriggered` and `Billing.Alert`
  * Add support for new value `charge_exceeds_transaction_limit` on enum `StripeError.code`
  * Add support for new value `billing.alert.triggered` on enum `Event.type`

## <a id="15-4-0"></a>15.4.0 - 2024-07-25
* [#1726](https://github.com/stripe/stripe-php/pull/1726) Update generated code <!-- .hark/changes/2024-07-25_stripe-openapi_update-generated-code.change.md -->
  * Add support for `update` method on resource `Checkout.Session`
  * Add support for new values `invoice.overdue` and `invoice.will_be_due` on enum `Event.type`
  * Add support for `twint` on `PaymentMethodConfiguration`

## <a id="15-3-0"></a>15.3.0 - 2024-07-18
* [#1722](https://github.com/stripe/stripe-php/pull/1722) Update changelog <!-- .hark/changes/2024-07-11_prathmesh_update-changelog.change.md -->
* [#1724](https://github.com/stripe/stripe-php/pull/1724) Update generated code <!-- .hark/changes/2024-07-18_stripe-openapi_update-generated-code.change.md -->
  * Add support for new value `issuing_dispute.funds_rescinded` on enum `Event.type`
  * Add support for new value `stripe_s700` on enum `Terminal.Reader.device_type`

## <a id="15-2-0"></a>15.2.0 - 2024-07-11
* ⚠️ [#1721](https://github.com/stripe/stripe-php/pull/1721) Update generated code <!-- .hark/changes/2024-07-11_stripe-openapi_update-generated-code.change.md -->
  * ⚠️ Remove support for values `billing_policy_remote_function_response_invalid`, `billing_policy_remote_function_timeout`, `billing_policy_remote_function_unexpected_status_code`, and `billing_policy_remote_function_unreachable` from enum `StripeError.code`.
  * ⚠️ Remove support for value `payment_intent_fx_quote_invalid` from enum `StripeError.code`. The was mistakenly released last week.
  * Add support for `payment_method_options` on `ConfirmationToken`

## <a id="15-1-0"></a>15.1.0 - 2024-07-05
* [#1718](https://github.com/stripe/stripe-php/pull/1718) Update generated code <!-- .hark/changes/2024-07-05_stripe-openapi_update-generated-code.change.md -->
  * Add support for `add_lines`, `remove_lines`, and `update_lines` methods on resource `Invoice`
  * Add support for new value `payment_intent_fx_quote_invalid` on enum `StripeError.code`
  * Add support for new values `multibanco`, `twint`, and `zip` on enum `PaymentLink.payment_method_types[]`
  * Add support for `posted_at` on `Tax.Transaction`
  * Add support for `reboot_window` on `Terminal.Configuration`

## <a id="15-0-0"></a>15.0.0 - 2024-06-24
This release changes the pinned API version to `2024-06-20`.

* [#1714](https://github.com/stripe/stripe-php/pull/1714) Please read the API Changelog and carefully review the API changes before upgrading. <!-- .hark/changes/2024-06-24_stripe-openapi_please-read-api.change.md -->

  ### ⚠️ Breaking changes

    * Remove the unused resource `PlatformTaxFee`
    * Remove the protected method `_searchResource` on resources Charge, Customer, Invoice, PaymentIntent, Price, Product, and Subscription as it is no longer used.

  ### Additions

  * Add support for `finalize_amount` test helper method on resource `Issuing.Authorization`
  * Add support for `fleet` and `fuel` on `Issuing.Authorization`
  * Add support for new value `ch_uid` on enum `TaxId.type`

  See [API Changelog](https://docs.stripe.com/changelog/2024-06-20).

## <a id="14-10-0"></a>14.10.0 - 2024-06-13
* [#1706](https://github.com/stripe/stripe-php/pull/1706) Update generated code <!-- .hark/changes/2024-06-13_stripe-openapi_update-generated-code.change.md -->
  * Add support for `multibanco` on `PaymentMethodConfiguration` and `PaymentMethod`
  * Add support for `twint` on `PaymentMethod`
  * Add support for new values `multibanco` and `twint` on enum `PaymentMethod.type`
  * Add support for `invoice_settings` on `Subscription`
  * Add support for new value `de_stn` on enum `TaxId.type`

## <a id="14-9-0"></a>14.9.0 - 2024-05-30
* [#1700](https://github.com/stripe/stripe-php/pull/1700) Add optional appInfo to StripeClient config <!-- .hark/changes/2024-05-29_helenye_add-optional-appinfo.change.md -->
  * `StripeClient` can now accept `$appInfo` as a `$config` option, so AppInfo can be set per-client. If not passed in, will fall back on the global AppInfo set by `Stripe::setAppInfo()`.
    * The config expects `$appInfo` to be of type `array{name: string, version?: string, url?: string, partner_id?: string}`
* [#1701](https://github.com/stripe/stripe-php/pull/1701) Added PHPDocs for `create`, `update`, `delete`, `all`, `retrieve` methods after moving them out of traits. <!-- .hark/changes/2024-05-30_prathmesh_added-phpdocs-create.change.md -->
* [#1702](https://github.com/stripe/stripe-php/pull/1702) Update generated code <!-- .hark/changes/2024-05-30_stripe-openapi_update-generated-code.change.md -->
  * Add support for new values `issuing_personalization_design.activated`, `issuing_personalization_design.deactivated`, `issuing_personalization_design.rejected`, and `issuing_personalization_design.updated` on enum `Event.type`

## <a id="14-8-0"></a>14.8.0 - 2024-05-23
* [#1697](https://github.com/stripe/stripe-php/pull/1697) Rename section for object type generation <!-- .hark/changes/2024-05-21_helenye_rename-section-object.change.md -->
* [#1698](https://github.com/stripe/stripe-php/pull/1698) Update generated code <!-- .hark/changes/2024-05-23_stripe-openapi_update-generated-code.change.md -->
  * Add support for new value `terminal_reader_invalid_location_for_payment` on enum `StripeError.code`

## <a id="14-7-0"></a>14.7.0 - 2024-05-16
* [#1694](https://github.com/stripe/stripe-php/pull/1694) Update generated code <!-- .hark/changes/2024-05-16_stripe-openapi_update-generated-code.change.md -->
  * Add support for `fee_source` on `ApplicationFee`
  * Add support for `loss_reason` on `Issuing.Dispute`
  * Add support for `application_fee_amount` and `application_fee` on `Payout`
  * Add support for `stripe_s700` on `Terminal.Configuration`

## <a id="14-6-0"></a>14.6.0 - 2024-05-09
* [#1692](https://github.com/stripe/stripe-php/pull/1692) Update generated code <!-- .hark/changes/2024-05-09_stripe-openapi_update-generated-code.change.md -->
  * Add support for `update` test helper method on resources `Treasury.OutboundPayment` and `Treasury.OutboundTransfer`
  * Add support for new values `treasury.outbound_payment.tracking_details_updated` and `treasury.outbound_transfer.tracking_details_updated` on enum `Event.type`
  * Add support for `allow_redisplay` on `PaymentMethod`
  * Add support for `tracking_details` on `Treasury.OutboundPayment` and `Treasury.OutboundTransfer`

## <a id="14-5-0"></a>14.5.0 - 2024-05-02
* [#1688](https://github.com/stripe/stripe-php/pull/1688) Update generated code <!-- .hark/changes/2024-05-02_stripe-openapi_update-generated-code.change.md -->
  * Add support for new value `shipping_address_invalid` on enum `StripeError.code`
  * Add support for `ship_from_details` on `Tax.Calculation` and `Tax.Transaction`

## <a id="14-4-0"></a>14.4.0 - 2024-04-25
* [#1684](https://github.com/stripe/stripe-php/pull/1684) Update generated code <!-- .hark/changes/2024-04-25_stripe-openapi_update-generated-code.change.md -->
  * Change type of `Entitlements.ActiveEntitlement.feature` from `string` to `expandable($Entitlements.Feature)`
  * Add support for `mobilepay` on `PaymentMethodConfiguration`

## <a id="14-3-0"></a>14.3.0 - 2024-04-18
* [#1682](https://github.com/stripe/stripe-php/pull/1682) Added @throws to autoPagingIterator. <!-- .hark/changes/2024-04-18_prathmesh_added-throws-autopagingit.change.md -->
* [#1681](https://github.com/stripe/stripe-php/pull/1681) Update generated code <!-- .hark/changes/2024-04-18_stripe-openapi_update-generated-code.change.md -->
  * Add support for `create_preview` method on resource `Invoice`
  * Add support for `saved_payment_method_options` on `Checkout.Session`

## <a id="14-2-0"></a>14.2.0 - 2024-04-16
* [#1680](https://github.com/stripe/stripe-php/pull/1680) Update generated code <!-- .hark/changes/2024-04-16_stripe-openapi_update-generated-code.change.md -->
  * Add support for new resource `Entitlements.ActiveEntitlementSummary`
  * Add support for new value `entitlements.active_entitlement_summary.updated` on enum `Event.type`
  * Remove support for `config` on `Forwarding.Request`. This field is no longer used by the Forwarding Request API.
  * Add support for `swish` on `PaymentMethodConfiguration`

## <a id="14-1-0"></a>14.1.0 - 2024-04-11
* [#1677](https://github.com/stripe/stripe-php/pull/1677) Update generated code <!-- .hark/changes/2024-04-11_stripe-openapi_update-generated-code.change.md -->
  * Add support for new values `billing_policy_remote_function_response_invalid`, `billing_policy_remote_function_timeout`, `billing_policy_remote_function_unexpected_status_code`, and `billing_policy_remote_function_unreachable` on enum `StripeError.code`
  * Change type of `Billing.MeterEventAdjustment.cancel` from `BillingMeterResourceBillingMeterEventAdjustmentCancel` to `nullable(BillingMeterResourceBillingMeterEventAdjustmentCancel)`
  * Add support for `amazon_pay` on `PaymentMethodConfiguration` and `PaymentMethod`
  * Add support for new value `amazon_pay` on enum `PaymentMethod.type`
  * Add support for new values `bh_vat`, `kz_bin`, `ng_tin`, and `om_vat` on enum `TaxId.type`

## <a id="14-0-0"></a>14.0.0 - 2024-04-10
This release changes the pinned API version to `2024-04-10`.

* [#1673](https://github.com/stripe/stripe-php/pull/1673) Update generated code <!-- .hark/changes/2024-04-10_ramya_update-generated-code.change.md -->
  * This release changes the pinned API version to `2024-04-10`. Please read the [API Changelog](https://docs.stripe.com/changelog/2024-04-10) and carefully review the API changes before upgrading.

  ### ⚠️ Breaking changes

   * Rename `features` to `marketing_features` on `Product`
   * Do not force resolution to IPv4 - Forcing IPv4 was causing hard-to-understand failures for users in IPv6-only environments. If you want to force IPv4 yourself, you can do so by telling the API client to use a CurlClient other than the default
  ```php
  $curl = new \Stripe\HttpClient\CurlClient([
    CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4
  ]);
  \Stripe\ApiRequestor::setHttpClient($curl);
  ```

  #### ⚠️ Removal of enum values, properties and events that are no longer part of the publicly documented Stripe API

  * Remove the below deprecated values on the enum `BalanceTransaction.Type`
      * `obligation_inbound`
      * `obligation_payout`
      * `obligation_payout_failure`
      * `obligation_reversal_outbound`
   * Remove the deprecated value `various` on the enum `Climate.Supplier.RemovalPathway`
   * Remove deprecated events
     * `invoiceitem.updated`
     * `order.created`
     * `recipient.created`
     * `recipient.deleted`
     * `recipient.updated`
     * `sku.created`
     * `sku.deleted`
     * `sku.updated`
   * Remove the deprecated value `service_tax` on the enum `TaxRate.TaxType`
   * Remove support for `id_bank_transfer`, `multibanco`, `netbanking`, `pay_by_bank`, and `upi` on `PaymentMethodConfiguration`
  * Remove the legacy field `rendering_options` in `Invoice`. Use `rendering` instead.

## <a id="13-18-0"></a>13.18.0 - 2024-04-09
* [#1675](https://github.com/stripe/stripe-php/pull/1675) Update generated code <!-- .hark/changes/2024-04-09_stripe-openapi_update-generated-code.change.md -->
  * Add support for new resources `Entitlements.ActiveEntitlement` and `Entitlements.Feature`
  * Add support for `all` and `retrieve` methods on resource `ActiveEntitlement`
  * Add support for `all`, `create`, `retrieve`, and `update` methods on resource `Feature`
  * Add support for new value `none` on enum `Account.type`
  * Add support for `cancel`, `event_name`, and `type` on `Billing.MeterEventAdjustment`

## <a id="13-17-0"></a>13.17.0 - 2024-04-04
* [#1670](https://github.com/stripe/stripe-php/pull/1670) Update generated code <!-- .hark/changes/2024-04-04_stripe-openapi_update-generated-code.change.md -->
  * Add support for `subscription_item` on `Discount`
  * Add support for `email` and `phone` on `Identity.VerificationReport`
  * Add support for `verification_flow` on `Identity.VerificationReport` and `Identity.VerificationSession`
  * Add support for new value `verification_flow` on enums `Identity.VerificationReport.type` and `Identity.VerificationSession.type`
  * Add support for `provided_details` on `Identity.VerificationSession`
  * Change type of `Invoice.discounts` from `nullable(array(expandable(deletable($Discount))))` to `array(expandable(deletable($Discount)))`
  * Add support for `zip` on `PaymentMethodConfiguration`
  * Add support for `discounts` on `SubscriptionItem` and `Subscription`
  * Add support for new value `mobile_phone_reader` on enum `Terminal.Reader.device_type`

## <a id="13-16-0"></a>13.16.0 - 2024-03-28
* [#1666](https://github.com/stripe/stripe-php/pull/1666) Update generated code <!-- .hark/changes/2024-03-28_stripe-openapi_update-generated-code.change.md -->
  * Add support for new resources `Billing.MeterEventAdjustment`, `Billing.MeterEvent`, and `Billing.Meter`
  * Add support for `all`, `create`, `deactivate`, `reactivate`, `retrieve`, and `update` methods on resource `Meter`
  * Add support for `create` method on resources `MeterEventAdjustment` and `MeterEvent`
  * Add support for `meter` on `Plan`

## <a id="13-15-0"></a>13.15.0 - 2024-03-21
* [#1664](https://github.com/stripe/stripe-php/pull/1664) Update generated code <!-- .hark/changes/2024-03-21_stripe-openapi_update-generated-code.change.md -->
  * Add support for new resources `ConfirmationToken` and `Forwarding.Request`
  * Add support for `retrieve` method on resource `ConfirmationToken`
  * Add support for `all`, `create`, and `retrieve` methods on resource `Request`
  * Add support for new values `forwarding_api_inactive`, `forwarding_api_invalid_parameter`, `forwarding_api_upstream_connection_error`, and `forwarding_api_upstream_connection_timeout` on enum `StripeError.code`
  * Add support for `mobilepay` on `PaymentMethod`
  * Add support for new value `mobilepay` on enum `PaymentMethod.type`
  * Add support for `name` on `Terminal.Configuration`

## <a id="13-14-0"></a>13.14.0 - 2024-03-14
* [#1660](https://github.com/stripe/stripe-php/pull/1660) Update generated code <!-- .hark/changes/2024-03-14_ramya_update-generated-code.change.md -->
  * Add support for new resources `Issuing.PersonalizationDesign` and `Issuing.PhysicalBundle`
  * Add support for `all`, `create`, `retrieve`, and `update` methods on resource `PersonalizationDesign`
  * Add support for `all` and `retrieve` methods on resource `PhysicalBundle`
  * Add support for `personalization_design` on `Issuing.Card`

## <a id="13-13-0"></a>13.13.0 - 2024-02-29
* [#1657](https://github.com/stripe/stripe-php/pull/1657) Update readme to use addBetaVersion <!-- .hark/changes/2024-02-27_helenye_update-readme-use.change.md -->
* [#1654](https://github.com/stripe/stripe-php/pull/1654) Update generated code <!-- .hark/changes/2024-02-29_stripe-openapi_update-generated-code.change.md -->
  * Change type of `Identity.VerificationSession.type` from `nullable(enum('document'|'id_number'))` to `enum('document'|'id_number')`
  * Add resources `Application`, `ConnectCollectionTransfer`, `PlatformTaxFee`, `ReserveTransaction`, `SourceMandateNotification`, and `TaxDeductedAtSource`. These classes have no methods on them, and are used to provide more complete types for PHPDocs.

## <a id="13-12-0"></a>13.12.0 - 2024-02-22
* [#1650](https://github.com/stripe/stripe-php/pull/1650) Add TaxIds API <!-- .hark/changes/2024-02-22_anniel_add-taxids-api.change.md -->
  * Add support for `all`, `create`, `delete`, and `retrieve` methods on resource `TaxId`
  * The `instanceUrl` function on `TaxId` now returns the top-level `/v1/tax_ids/{id}` path instead of the `/v1/customers/{customer}/tax_ids/{id}` path.
* [#1651](https://github.com/stripe/stripe-php/pull/1651) Update generated code <!-- .hark/changes/2024-02-22_stripe-openapi_update-generated-code.change.md -->
  * Add support for `client_reference_id` on `Identity.VerificationReport` and `Identity.VerificationSession`
  * Remove support for value `service_tax` from enum `TaxRate.tax_type`

## <a id="13-11-0"></a>13.11.0 - 2024-02-15
* [#1646](https://github.com/stripe/stripe-php/pull/1646) Add more specific PHPDoc and Psalm type for RequestOptions arrays on services <!-- .hark/changes/2024-02-13_richardm_add-more-specific.change.md -->
* [#1647](https://github.com/stripe/stripe-php/pull/1647) Fix \Stripe\Tax\Settings::update <!-- .hark/changes/2024-02-13_richardm_fix-stripe-tax.change.md -->
* [#1648](https://github.com/stripe/stripe-php/pull/1648) Remove broken methods on CustomerCashBalanceTransaction <!-- .hark/changes/2024-02-15_anniel_remove-broken-methods.change.md -->
  * Bugfix: remove support for `CustomerCashBalanceTransaction::all` and `CustomerCashBalanceTransaction::retrieve`. These methods were included in the library unintentionally and never functioned.
* [#1639](https://github.com/stripe/stripe-php/pull/1639) Update generated code <!-- .hark/changes/2024-02-15_stripe-openapi_update-generated-code.change.md -->
  * Add support for `networks` on `Card`
  * Add support for new value `financial_connections.account.refreshed_ownership` on enum `Event.type`

## <a id="13-10-0"></a>13.10.0 - 2024-02-01
* [#1630](https://github.com/stripe/stripe-php/pull/1630) Add paginated requests helper function and use in Search and All <!-- .hark/changes/2024-01-16_helenye_add-paginated-requests.change.md -->
* [#1633](https://github.com/stripe/stripe-php/pull/1633) Update generated code <!-- .hark/changes/2024-01-25_stripe-openapi_update-generated-code.change.md -->
  * Add support for `issuer` on `Invoice`
  * Add support for `customer_balance` on `PaymentMethodConfiguration`
* [#1636](https://github.com/stripe/stripe-php/pull/1636) Update generated code <!-- .hark/changes/2024-02-01_stripe-openapi_update-generated-code.change.md -->
  * Add support for new value `swish` on enum `PaymentLink.payment_method_types[]`
  * Add support for `swish` on `PaymentMethod`
  * Add support for new value `swish` on enum `PaymentMethod.type`
  * Add support for `jurisdiction_level` on `TaxRate`
  * Change type of `Terminal.Reader.status` from `string` to `enum('offline'|'online')`

## <a id="13-9-0"></a>13.9.0 - 2024-01-12
* [#1629](https://github.com/stripe/stripe-php/pull/1629) Update generated code <!-- .hark/changes/2024-01-12_stripe-openapi_update-generated-code.change.md -->
  * Add support for new resource `CustomerSession`
  * Add support for `create` method on resource `CustomerSession`
  * Remove support for values `obligation_inbound`, `obligation_payout_failure`, `obligation_payout`, and `obligation_reversal_outbound` from enum `BalanceTransaction.type`
  * Add support for `billing_cycle_anchor_config` on `Subscription`

## <a id="13-8-0"></a>13.8.0 - 2024-01-04
* [#1627](https://github.com/stripe/stripe-php/pull/1627) Update generated code <!-- .hark/changes/2024-01-04_stripe-openapi_update-generated-code.change.md -->
  * Add support for `retrieve` method on resource `Tax.Registration`

## <a id="13-7-0"></a>13.7.0 - 2023-12-22
* [#1621](https://github.com/stripe/stripe-php/pull/1621) Update generated code <!-- .hark/changes/2023-12-21_stripe-openapi_update-generated-code.change.md -->
  * Add support for new resource `FinancialConnections.Transaction`
  * Add support for `all` and `retrieve` methods on resource `Transaction`
  * Add support for `subscribe` and `unsubscribe` methods on resource `FinancialConnections.Account`
  * Add support for new value `financial_connections.account.refreshed_transactions` on enum `Event.type`
  * Add support for `subscriptions` and `transaction_refresh` on `FinancialConnections.Account`
  * Add support for new value `transactions` on enum `FinancialConnections.Session.prefetch[]`
  * Add support for `revolut_pay` on `PaymentMethodConfiguration`
  * Remove support for `id_bank_transfer`, `multibanco`, `netbanking`, `pay_by_bank`, and `upi` on `PaymentMethodConfiguration`
  * Change type of `Quote.invoice_settings` from `nullable(InvoiceSettingQuoteSetting)` to `InvoiceSettingQuoteSetting`
  * Add support for `destination_details` on `Refund`

## <a id="13-6-0"></a>13.6.0 - 2023-12-07
* [#1612](https://github.com/stripe/stripe-php/pull/1612) Report usage of .save and StripeClient <!-- .hark/changes/2023-12-01_richardm_report-usage-save.change.md -->
  * Reports uses of the deprecated `.save` and of `StripeClient` in `X-Stripe-Client-Telemetry`. (You can disable telemetry via `\Stripe\Stripe::setEnableTelemetry(false);`, see the [README](https://github.com/stripe/stripe-php/blob/master/README.md#telemetry).)
* [#1613](https://github.com/stripe/stripe-php/pull/1613) Update generated code <!-- .hark/changes/2023-12-07_stripe-openapi_update-generated-code.change.md -->
  * Add support for new values `customer_tax_location_invalid` and `financial_connections_no_successful_transaction_refresh` on enum `StripeError.code`
  * Add support for new values `payment_network_reserve_hold` and `payment_network_reserve_release` on enum `BalanceTransaction.type`
  * Remove support for value `various` from enum `Climate.Supplier.removal_pathway`
  * Add support for `inactive_message` and `restrictions` on `PaymentLink`

## <a id="13-5-0"></a>13.5.0 - 2023-11-30
* [#1611](https://github.com/stripe/stripe-php/pull/1611) Update generated code <!-- .hark/changes/2023-11-30_stripe-openapi_update-generated-code.change.md -->
  * Add support for new resources `Climate.Order`, `Climate.Product`, and `Climate.Supplier`
  * Add support for `all`, `cancel`, `create`, `retrieve`, and `update` methods on resource `Order`
  * Add support for `all` and `retrieve` methods on resources `Product` and `Supplier`
  * Add support for new value `financial_connections_account_inactive` on enum `StripeError.code`
  * Add support for new values `climate_order_purchase` and `climate_order_refund` on enum `BalanceTransaction.type`
  * Add support for new values `climate.order.canceled`, `climate.order.created`, `climate.order.delayed`, `climate.order.delivered`, `climate.order.product_substituted`, `climate.product.created`, and `climate.product.pricing_updated` on enum `Event.type`

## <a id="13-4-0"></a>13.4.0 - 2023-11-21
* [#1605](https://github.com/stripe/stripe-php/pull/1605) Update generated code <!-- .hark/changes/2023-11-16_stripe-openapi_update-generated-code.change.md -->
  * Add support for `network_data` on `Issuing.Transaction`
* [#1608](https://github.com/stripe/stripe-php/pull/1608) Update generated code <!-- .hark/changes/2023-11-21_stripe-openapi_update-generated-code.change.md -->

  Add support for `transferred_to_balance` to `CustomerCashBalanceTransaction`

## <a id="13-3-0"></a>13.3.0 - 2023-11-09
* [#1603](https://github.com/stripe/stripe-php/pull/1603) Update generated code <!-- .hark/changes/2023-11-09_stripe-openapi_update-generated-code.change.md -->
  * Add support for new value `terminal_reader_hardware_fault` on enum `StripeError.code`

## <a id="13-2-1"></a>13.2.1 - 2023-11-06
* [#1602](https://github.com/stripe/stripe-php/pull/1602) Fix error when "id" is not a string. <!-- .hark/changes/2023-11-06_richardm_fix-error-id.change.md -->

## <a id="13-2-0"></a>13.2.0 - 2023-11-02
* [#1599](https://github.com/stripe/stripe-php/pull/1599) Update generated code <!-- .hark/changes/2023-11-02_stripe-openapi_update-generated-code.change.md -->
  * Add support for new resource `Tax.Registration`
  * Add support for `all`, `create`, and `update` methods on resource `Registration`
  * Add support for new value `token_card_network_invalid` on enum `StripeError.code`
  * Add support for new value `payment_unreconciled` on enum `BalanceTransaction.type`
  * Add support for `revolut_pay` on `PaymentMethod`
  * Add support for new value `revolut_pay` on enum `PaymentMethod.type`

## <a id="13-1-0"></a>13.1.0 - 2023-10-26
* [#1595](https://github.com/stripe/stripe-php/pull/1595) Update generated code <!-- .hark/changes/2023-10-26_stripe-openapi_update-generated-code.change.md -->
  * Add support for new value `balance_invalid_parameter` on enum `StripeError.code`

## <a id="13-0-0"></a>13.0.0 - 2023-10-16
This release changes the pinned API version to `2023-10-16`.

* Please read the API Changelog and carefully review the API changes before upgrading `stripe-php` package. <!-- .hark/changes/2023-10-16_unknown_please-read-api.change.md -->

  See [API Changelog](https://docs.stripe.com/changelog/2023-10-16).
* [#1593](https://github.com/stripe/stripe-php/pull/1593) Update generated code <!-- .hark/changes/2023-10-16_stripe-openapi_update-generated-code.change.md -->
  - Added `additional_tos_acceptances` field on `Person`

## <a id="12-8-0"></a>12.8.0 - 2023-10-16
* [#1590](https://github.com/stripe/stripe-php/pull/1590) Update generated code <!-- .hark/changes/2023-10-16_stripe-openapi_update-generated-code2.change.md -->
  * Add support for new values `issuing_token.created` and `issuing_token.updated` on enum `Event.type`

## <a id="12-7-0"></a>12.7.0 - 2023-10-11
* [#1589](https://github.com/stripe/stripe-php/pull/1589) Update generated code <!-- .hark/changes/2023-10-11_pakrym_update-generated-code.change.md -->
  * Add support for `client_secret`, `redirect_on_completion`, `return_url`, and `ui_mode` on `Checkout.Session`
  * Add support for `offline` on `Terminal.Configuration`

## <a id="12-6-0"></a>12.6.0 - 2023-10-05
* [#1569](https://github.com/stripe/stripe-php/pull/1569) Fix: Do not bother removing `friendsofphp/php-cs-fixer` <!-- .hark/changes/2023-09-29_anniel_fix-do-bother.change.md -->
* [#1586](https://github.com/stripe/stripe-php/pull/1586) Update generated code <!-- .hark/changes/2023-10-05_stripe-openapi_update-generated-code.change.md -->
  * Add support for new resource `Issuing.Token`
  * Add support for `all`, `retrieve`, and `update` methods on resource `Token`
  * Add support for `token` on `Issuing.Authorization` and `Issuing.Transaction`

## <a id="12-5-0"></a>12.5.0 - 2023-09-28
* [#1582](https://github.com/stripe/stripe-php/pull/1582) Generate Discount, SourceTransaction and use sections in more places <!-- .hark/changes/2023-09-25_pakrym_generate-discount-sourcetransa.change.md -->
* [#1584](https://github.com/stripe/stripe-php/pull/1584) Update generated code <!-- .hark/changes/2023-09-28_stripe-openapi_update-generated-code.change.md -->
  * Add support for `rendering` on `Invoice`

## <a id="12-4-0"></a>12.4.0 - 2023-09-21
* [#1568](https://github.com/stripe/stripe-php/pull/1568) Enhancement: Reference `phpunit.xsd` as installed with `composer` <!-- .hark/changes/2023-09-15_richardm_enhancement-reference-phpunit.change.md -->
* [#1565](https://github.com/stripe/stripe-php/pull/1565) Enhancement: Use PHP 8.2 as leading PHP version <!-- .hark/changes/2023-09-15_richardm_enhancement-use-php.change.md -->
* [#1566](https://github.com/stripe/stripe-php/pull/1566) Fix: Remove `squizlabs/php_codesniffer` <!-- .hark/changes/2023-09-18_anniel_fix-remove-squizlabs.change.md -->
* [#1579](https://github.com/stripe/stripe-php/pull/1579) Update generated code <!-- .hark/changes/2023-09-21_stripe-openapi_update-generated-code.change.md -->
  * Add back constant for `invoiceitem.updated` webhook event.  This was mistakenly removed in v12.2.0.

## <a id="12-3-0"></a>12.3.0 - 2023-09-14
* [#1573](https://github.com/stripe/stripe-php/pull/1573) Update generated code <!-- .hark/changes/2023-09-14_stripe-openapi_update-generated-code.change.md -->
  * Add support for `capture`, `create`, `expire`, `increment`, and `reverse` test helper methods on resource `Issuing.Authorization`
  * Add support for `create_force_capture`, `create_unlinked_refund`, and `refund` test helper methods on resource `Issuing.Transaction`
  * Add support for new value `stripe_tax_inactive` on enum `StripeError.code`
* [#1577](https://github.com/stripe/stripe-php/pull/1577) Update generated code <!-- .hark/changes/2023-09-15_stripe-openapi_update-generated-code.change.md -->
  * Add support for new resource `PaymentMethodConfiguration`
  * Add support for `all`, `create`, `retrieve`, and `update` methods on resource `PaymentMethodConfiguration`
  * Add support for `payment_method_configuration_details` on `Checkout.Session`, `PaymentIntent`, and `SetupIntent`

## <a id="12-2-0"></a>12.2.0 - 2023-09-07
* [#1571](https://github.com/stripe/stripe-php/pull/1571) Update generated code <!-- .hark/changes/2023-09-07_stripe-openapi_update-generated-code.change.md -->
  * Add support for new resource `PaymentMethodDomain`
  * Add support for `all`, `create`, `retrieve`, `update`, and `validate` methods on resource `PaymentMethodDomain`
  * Add support for new values `treasury.credit_reversal.created`, `treasury.credit_reversal.posted`, `treasury.debit_reversal.completed`, `treasury.debit_reversal.created`, `treasury.debit_reversal.initial_credit_granted`, `treasury.financial_account.closed`, `treasury.financial_account.created`, `treasury.financial_account.features_status_updated`, `treasury.inbound_transfer.canceled`, `treasury.inbound_transfer.created`, `treasury.inbound_transfer.failed`, `treasury.inbound_transfer.succeeded`, `treasury.outbound_payment.canceled`, `treasury.outbound_payment.created`, `treasury.outbound_payment.expected_arrival_date_updated`, `treasury.outbound_payment.failed`, `treasury.outbound_payment.posted`, `treasury.outbound_payment.returned`, `treasury.outbound_transfer.canceled`, `treasury.outbound_transfer.created`, `treasury.outbound_transfer.expected_arrival_date_updated`, `treasury.outbound_transfer.failed`, `treasury.outbound_transfer.posted`, `treasury.outbound_transfer.returned`, `treasury.received_credit.created`, `treasury.received_credit.failed`, `treasury.received_credit.succeeded`, and `treasury.received_debit.created` on enum `Event.type`
  * Remove support for value `invoiceitem.updated` from enum `Event.type`
  * Add support for `features` on `Product`

## <a id="12-1-0"></a>12.1.0 - 2023-08-31
* [#1562](https://github.com/stripe/stripe-php/pull/1562) Nicer ApiErrorException::__toString() <!-- .hark/changes/2023-08-29_richardm_nicer-apierrorexce-tostring.change.md -->
* [#1558](https://github.com/stripe/stripe-php/pull/1558) Update generated code <!-- .hark/changes/2023-08-24_stripe-openapi_update-generated-code.change.md -->
  * Add support for `payment_method_details` on `Dispute`
  * Add support for `prefetch` on `FinancialConnections.Session`
* [#1560](https://github.com/stripe/stripe-php/pull/1560) Update generated code <!-- .hark/changes/2023-08-31_stripe-openapi_update-generated-code.change.md -->
  * Add support for new resource `AccountSession`
  * Add support for `create` method on resource `AccountSession`
  * Add support for new values `obligation_inbound`, `obligation_outbound`, `obligation_payout_failure`, `obligation_payout`, `obligation_reversal_inbound`, and `obligation_reversal_outbound` on enum `BalanceTransaction.type`
  * Change type of `Event.type` from `string` to `enum`
  * Add support for `application` on `PaymentLink`

## <a id="12-0-0"></a>12.0.0 - 2023-08-18
**⚠️ ACTION REQUIRED: the breaking change in this release likely affects you ⚠️**

### Version pinning


In this release, Stripe API Version `2023-08-16` (the latest at time of release) will be sent by default on all requests. This is a significant change with wide ramifications. The API version affects the properties you see on responses, the parameters you are allowed to send on requests, and so on. The previous default was to use your [Stripe account's default API version](https://stripe.com/docs/development/dashboard/request-logs#view-your-default-api-version).

To successfully upgrade to stripe-php v12, you must either

1. **(Recommended) Upgrade your integration to be compatible with API Version `2023-08-16`.**

   Please read the API Changelog carefully for each API Version from `2023-08-16` back to your [Stripe account's default API version](https://stripe.com/docs/development/dashboard/request-logs#view-your-default-api-version). Determine if you are using any of the APIs that have changed in a breaking way, and adjust your integration accordingly. Carefully test your changes with Stripe [Test Mode](https://stripe.com/docs/keys#test-live-modes) before deploying them to production.

   You can read the [v12 migration guide](https://github.com/stripe/stripe-php/wiki/Migration-guide-for-v12) for more detailed instructions.
2. **(Alternative option) Specify a version other than `2023-08-16` when initializing `stripe-php`.**

     If you were previously initializing stripe-php without an explicit API Version, you can postpone modifying your integration by specifying a version equal to your [Stripe account's default API version](https://stripe.com/docs/development/dashboard/request-logs#view-your-default-api-version). For example:

     ```diff
       // if using StripeClient
     - $stripe = new \Stripe\StripeClient('sk_test_xyz');
     + $stripe = new \Stripe\StripeClient([
     +   'api_key' => 'sk_test_xyz',
         'stripe_version' => '2020-08-27',
     + ]);

       // if using the global client
       Stripe.apiKey = "sk_test_xyz";
     + Stripe::setApiVersion('2020-08-27');
     ```

     If you were already initializing stripe-php with an explicit API Version, upgrading to v12 will not affect your integration.

     Read the [v12 migration guide](https://github.com/stripe/stripe-php/wiki/Migration-guide-for-v12) for more details.

    Going forward, each major release of this library will be *pinned* by default to the latest Stripe API Version at the time of release.

    That is, instead of upgrading stripe-php and separately upgrading your Stripe API Version through the Stripe Dashboard, whenever you upgrade major versions of stripe-php, you should also upgrade your integration to be compatible with the latest Stripe API version.

### Other changes

" ⚠️" symbol highlights breaking changes.

### Other changes
* ⚠️ [#1553](https://github.com/stripe/stripe-php/pull/1553) Remove deprecated enum value `Invoice.STATUS_DELETE` <!-- .hark/changes/2023-08-15_richardm_remove-deprecated-enum.change.md -->
* [#1550](https://github.com/stripe/stripe-php/pull/1550) PHPDoc changes <!-- .hark/changes/2023-08-16_stripe-openapi_phpdoc-changes.change.md -->
  * Remove support for `alternate_statement_descriptors`, `destination`, and `dispute` on `Charge`
  * Remove support for value `charge_refunded` from enum `Dispute.status`
  * Remove support for `rendering` on `Invoice`
  * Remove support for `attributes`, `caption`, and `deactivate_on` on `Product`

## <a id="11-0-0"></a>11.0.0 - 2023-08-16
This release changes the pinned API version to `2023-08-16`.

Please do not use stripe-php v11. It did not correctly apply the [pinning behavior](https://github.com/stripe/stripe-php/blob/master/CHANGELOG.md#version-pinning) and was removed from packagist

## <a id="10-21-0"></a>10.21.0 - 2023-08-10
* [#1546](https://github.com/stripe/stripe-php/pull/1546) Update generated code <!-- .hark/changes/2023-08-10_stripe-openapi_update-generated-code.change.md -->
  * Add support for new value `payment_reversal` on enum `BalanceTransaction.type`
  * Add support for new value `adjusted_for_overdraft` on enum `CustomerBalanceTransaction.type`

## <a id="10-20-0"></a>10.20.0 - 2023-08-03
* [#1539](https://github.com/stripe/stripe-php/pull/1539) Update generated code <!-- .hark/changes/2023-08-03_stripe-openapi_update-generated-code.change.md -->
  * Add support for `subscription_details` on `Invoice`
  * Add support for new values `sepa_debit_fingerprint` and `us_bank_account_fingerprint` on enum `Radar.ValueList.item_type`

## <a id="10-19-0"></a>10.19.0 - 2023-07-27
* [#1487](https://github.com/stripe/stripe-php/pull/1487) PHPDoc: use union of literals for $method parameter throughout <!-- .hark/changes/2023-07-18_richardm_phpdoc-use-union.change.md -->
* [#1526](https://github.com/stripe/stripe-php/pull/1526) Add constants for payment intent cancellation reasons <!-- .hark/changes/2023-07-19_richardm_add-constants-payment.change.md -->
* [#1533](https://github.com/stripe/stripe-php/pull/1533) Update generated code <!-- .hark/changes/2023-07-20_stripe-openapi_update-generated-code.change.md -->
  * Add support for new value `service_tax` on enum `TaxRate.tax_type`
* [#1534](https://github.com/stripe/stripe-php/pull/1534) Update generated code <!-- .hark/changes/2023-07-27_stripe-openapi_update-generated-code.change.md -->
  * Improve PHPDoc type for `ApplicationFee.refunds`
  * Add support for `deleted` on `Apps.Secret`

## <a id="10-18-0"></a>10.18.0 - 2023-07-20
* [#1487](https://github.com/stripe/stripe-php/pull/1487) PHPDoc: use union of literals for $method parameter throughout <!-- .hark/changes/2023-07-18_richardm_phpdoc-use-union2.change.md -->
* [#1526](https://github.com/stripe/stripe-php/pull/1526) Add constants for payment intent cancellation reasons <!-- .hark/changes/2023-07-19_richardm_add-constants-payment2.change.md -->
* [#1533](https://github.com/stripe/stripe-php/pull/1533) Update generated code <!-- .hark/changes/2023-07-20_stripe-openapi_update-generated-code2.change.md -->
  * Add support for new value `service_tax` on enum `TaxRate.tax_type`

## <a id="10-17-0"></a>10.17.0 - 2023-07-13
* [#1520](https://github.com/stripe/stripe-php/pull/1520) Update generated code <!-- .hark/changes/2023-07-06_stripe-openapi_update-generated-code.change.md -->
  * Release specs are identical.
* [#1525](https://github.com/stripe/stripe-php/pull/1525) Update generated code <!-- .hark/changes/2023-07-13_stripe-openapi_update-generated-code.change.md -->
  * Add support for new resource `Tax.Settings`
  * Add support for `retrieve` and `update` methods on resource `Settings`
  * Add support for new value `invalid_tax_location` on enum `StripeError.code`
  * Add support for `product` on `Tax.TransactionLineItem`
  * Add constant for `tax.settings.updated` webhook event

## <a id="10-16-0"></a>10.16.0 - 2023-06-29
* [#1512](https://github.com/stripe/stripe-php/pull/1512) Update generated code <!-- .hark/changes/2023-06-13_stripe-openapi_update-generated-code.change.md -->
  * Change type of `Checkout.Session.success_url` from `string` to `nullable(string)`
* [#1514](https://github.com/stripe/stripe-php/pull/1514) Update generated code <!-- .hark/changes/2023-06-15_stripe-openapi_update-generated-code.change.md -->
  * Release specs are identical.
* [#1517](https://github.com/stripe/stripe-php/pull/1517) Update generated code <!-- .hark/changes/2023-06-29_stripe-openapi_update-generated-code.change.md -->
  * Add support for new value `application_fees_not_allowed` on enum `StripeError.code`
  * Add support for `effective_at` on `CreditNote` and `Invoice`
  * Add support for `on_behalf_of` on `Mandate`

## <a id="10-15-0"></a>10.15.0 - 2023-06-08
* [#1506](https://github.com/stripe/stripe-php/pull/1506) Update generated code <!-- .hark/changes/2023-06-08_stripe-openapi_update-generated-code.change.md -->
  * Add support for `preferred_locales` on `Issuing.Cardholder`

## <a id="10-14-0"></a>10.14.0 - 2023-05-25
* [#1502](https://github.com/stripe/stripe-php/pull/1502) Generate error codes <!-- .hark/changes/2023-05-23_pakrym_generate-error-codes.change.md -->
* [#1499](https://github.com/stripe/stripe-php/pull/1499) Update generated code <!-- .hark/changes/2023-05-16_stripe-openapi_update-generated-code.change.md -->
  * Add support for new values `amusement_tax` and `communications_tax` on enum `TaxRate.tax_type`
* [#1501](https://github.com/stripe/stripe-php/pull/1501) Update generated code <!-- .hark/changes/2023-05-23_stripe-openapi_update-generated-code.change.md -->
* [#1503](https://github.com/stripe/stripe-php/pull/1503) Update generated code <!-- .hark/changes/2023-05-25_stripe-openapi_update-generated-code.change.md -->
  * Add support for `zip` on `PaymentMethod`
  * Add support for new value `zip` on enum `PaymentMethod.type`

## <a id="10-13-0"></a>10.13.0 - 2023-05-11
* [#1488](https://github.com/stripe/stripe-php/pull/1488) Increment PHPStan to strictness level 2 <!-- .hark/changes/2023-04-27_richardm_increment-phpstan-strictness.change.md -->
* [#1475](https://github.com/stripe/stripe-php/pull/1475) Update generated code <!-- .hark/changes/2023-04-06_richardm_update-generated-code.change.md -->
* [#1478](https://github.com/stripe/stripe-php/pull/1478) Update generated code <!-- .hark/changes/2023-04-13_stripe-openapi_update-generated-code.change.md -->
  * Release specs are identical.
* [#1480](https://github.com/stripe/stripe-php/pull/1480) Update generated code <!-- .hark/changes/2023-04-20_stripe-openapi_update-generated-code.change.md -->
  * Change type of `Identity.VerificationSession.options` from `VerificationSessionOptions` to `nullable(VerificationSessionOptions)`
  * Change type of `Identity.VerificationSession.type` from `enum('document'|'id_number')` to `nullable(enum('document'|'id_number'))`
* [#1483](https://github.com/stripe/stripe-php/pull/1483) Update generated code <!-- .hark/changes/2023-04-27_stripe-openapi_update-generated-code.change.md -->
* [#1490](https://github.com/stripe/stripe-php/pull/1490) Update generated code <!-- .hark/changes/2023-05-11_anniel_update-generated-code.change.md -->
  * Add support for `paypal` on `PaymentMethod`
  * Add support for `effective_percentage` on `TaxRate`

## <a id="10-12-1"></a>10.12.1 - 2023-04-04
* [#1473](https://github.com/stripe/stripe-php/pull/1473) Update generated code <!-- .hark/changes/2023-04-04_richardm_update-generated-code.change.md -->
  * Add back `deleted` from `Invoice.status`.

## <a id="10-12-0"></a>10.12.0 - 2023-03-30
* [#1468](https://github.com/stripe/stripe-php/pull/1468) Trigger workflow for tags <!-- .hark/changes/2023-03-24_pakrym_trigger-workflow-tags.change.md -->
* [#1467](https://github.com/stripe/stripe-php/pull/1467) Update generated code (new) <!-- .hark/changes/2023-03-23_pakrym_update-generated-code.change.md -->
  * Release specs are identical.
* [#1470](https://github.com/stripe/stripe-php/pull/1470) Update generated code <!-- .hark/changes/2023-03-30_anniel_update-generated-code.change.md -->
  * Remove support for `create` method on resource `Tax.Transaction`
    * This is not a breaking change, as this method was deprecated before the Tax Transactions API was released in favor of the `createFromCalculation` method.
  * Remove support for value `deleted` from enum `Invoice.status`
    * This is not a breaking change, as the value was never returned or accepted as input.

## <a id="10-11-0"></a>10.11.0 - 2023-03-23
* [#1458](https://github.com/stripe/stripe-php/pull/1458) Update generated code <!-- .hark/changes/2023-03-23_pakrym_update-generated-code2.change.md -->
  * Add support for new resources `Tax.CalculationLineItem`, `Tax.Calculation`, `Tax.TransactionLineItem`, and `Tax.Transaction`
  * Add support for `create` and `list_line_items` methods on resource `Calculation`
  * Add support for `create_from_calculation`, `create_reversal`, `create`, `list_line_items`, and `retrieve` methods on resource `Transaction`
  * Add support for `currency_conversion` on `Checkout.Session`
  * Add support for new value `automatic_async` on enum `PaymentIntent.capture_method`
  * Add support for new value `link` on enum `PaymentLink.payment_method_types[]`
  * Add support for `automatic_payment_methods` on `SetupIntent`

## <a id="10-10-0"></a>10.10.0 - 2023-03-16
* [#1454](https://github.com/stripe/stripe-php/pull/1454) Update generated code (new) <!-- .hark/changes/2023-03-15_stripe-openapi_update-generated-code.change.md -->
  * Add support for new value `cashapp` on enum `PaymentLink.payment_method_types[]`
  * Add support for `cashapp` on `PaymentMethod`
  * Add support for new value `cashapp` on enum `PaymentMethod.type`
* [#1457](https://github.com/stripe/stripe-php/pull/1457) API Updates <!-- .hark/changes/2023-03-17_richardm_api-updates.change.md -->
  * Add support for `future_requirements` and `requirements` on `BankAccount`
  * Add support for new value `automatic_async` on enum `PaymentIntent.capture_method`
  * Add support for new value `cashapp` on enum `PaymentLink.payment_method_types[]`
  * Add support for `cashapp` on `PaymentMethod`
  * Add support for new value `cashapp` on enum `PaymentMethod.type`

## <a id="10-9-1"></a>10.9.1 - 2023-03-14
* [#1453](https://github.com/stripe/stripe-php/pull/1453) Restore StripeClient.getService <!-- .hark/changes/2023-03-14_richardm_restore-stripeclient-getservice.change.md -->

## <a id="10-9-0"></a>10.9.0 - 2023-03-09
* [#1446](https://github.com/stripe/stripe-php/pull/1446) stripe->customers->retrievePaymentMethod returns the wrong class (type hint) <!-- .hark/changes/2023-03-04_pakrym_stripe-customers-retrievepaym.change.md -->
* [#1450](https://github.com/stripe/stripe-php/pull/1450) API Updates <!-- .hark/changes/2023-03-09_anniel_api-updates.change.md -->
  * Add support for `cancellation_details` on `Subscription`
  * Fix return types on custom methods (extends https://github.com/stripe/stripe-php/pull/1446)

## <a id="10-8-0"></a>10.8.0 - 2023-03-02
* [#1447](https://github.com/stripe/stripe-php/pull/1447) API Updates <!-- .hark/changes/2023-03-02_pakrym_api-updates.change.md -->
  * Add support for `reconciliation_status` on `Payout`
  * Add support for new value `lease_tax` on enum `TaxRate.tax_type`

## <a id="10-7-0"></a>10.7.0 - 2023-02-23
* [#1444](https://github.com/stripe/stripe-php/pull/1444) API Updates <!-- .hark/changes/2023-02-23_richardm_api-updates.change.md -->
  * Add support for new value `igst` on enum `TaxRate.tax_type`

## <a id="10-6-1"></a>10.6.1 - 2023-02-21
* [#1443](https://github.com/stripe/stripe-php/pull/1443) Remove init.php from the list of ignored files <!-- .hark/changes/2023-02-21_pakrym_remove-init-php.change.md -->

## <a id="10-6-0"></a>10.6.0 - 2023-02-16
* [#1438](https://github.com/stripe/stripe-php/pull/1438) Update .gitattributes <!-- .hark/changes/2023-02-04_richardm_update-gitattribute.change.md -->
* [#1436](https://github.com/stripe/stripe-php/pull/1436) Enhancement: Enable and configure `visibility_required` fixer <!-- .hark/changes/2023-02-08_pakrym_enhancement-enable-configure.change.md -->
* [#1433](https://github.com/stripe/stripe-php/pull/1433) Enhancement: Run tests on PHP 8.2 <!-- .hark/changes/2023-02-08_pakrym_enhancement-run-tests.change.md -->
* [#1432](https://github.com/stripe/stripe-php/pull/1432) Enhancement: Update `actions/cache` <!-- .hark/changes/2023-02-08_pakrym_enhancement-update-actions.change.md -->
* [#1431](https://github.com/stripe/stripe-php/pull/1431) Fix: Do not use unbounded version constraint for `actions/checkout` <!-- .hark/changes/2023-02-08_pakrym_fix-do-use.change.md -->
* [#1434](https://github.com/stripe/stripe-php/pull/1434) Fix: Remove parentheses <!-- .hark/changes/2023-02-08_pakrym_fix-remove-parentheses.change.md -->
* [#1236](https://github.com/stripe/stripe-php/pull/1236) subscription_proration_date not always presented in Invoice <!-- .hark/changes/2023-02-10_pakrym_subscription-always-presented.change.md -->
* [#1441](https://github.com/stripe/stripe-php/pull/1441) API Updates <!-- .hark/changes/2023-02-16_anniel_api-updates.change.md -->
  * Add support for `refund_payment` method on resource `Terminal.Reader`
  * Add support for `custom_fields` on `Checkout.Session` and `PaymentLink`

## <a id="10-5-0"></a>10.5.0 - 2023-02-02
* [#1439](https://github.com/stripe/stripe-php/pull/1439) API Updates <!-- .hark/changes/2023-02-02_richardm_api-updates.change.md -->
  * Add support for `resume` method on resource `Subscription`
  * Add support for `amount_shipping` and `shipping_cost` on `CreditNote` and `Invoice`
  * Add support for `shipping_details` on `Invoice`
  * Add support for `invoice_creation` on `PaymentLink`
  * Add support for `trial_settings` on `Subscription`
  * Add support for new value `paused` on enum `Subscription.status`

## <a id="10-4-0"></a>10.4.0 - 2023-01-19
* [#1418](https://github.com/stripe/stripe-php/pull/1418) Switch to mb_convert_encoding to fix utf8_encode deprecation warning <!-- .hark/changes/2023-01-04_anniel_switch-mbconvertenc-fix.change.md -->
* [#1381](https://github.com/stripe/stripe-php/pull/1381) Add getService methods to StripeClient and AbstractServiceFactory to allow mocking <!-- .hark/changes/2023-01-19_pakrym_add-getservice-methods.change.md -->
* [#1425](https://github.com/stripe/stripe-php/pull/1425) Fix Stripe::setAccountId parameter type <!-- .hark/changes/2023-01-19_pakrym_fix-stripe-setaccountid.change.md -->
* [#1426](https://github.com/stripe/stripe-php/pull/1426) Ignore PHP version for formatting <!-- .hark/changes/2023-01-19_pakrym_ignore-php-version.change.md -->
* [#1424](https://github.com/stripe/stripe-php/pull/1424) API Updates <!-- .hark/changes/2023-01-19_pakrym_api-updates.change.md -->
  * Added `REFUND_CREATED`, `REFUND_UPDATED` event definitions.

## <a id="10-3-0"></a>10.3.0 - 2022-12-22
* [#1413](https://github.com/stripe/stripe-php/pull/1413) API Updates <!-- .hark/changes/2022-12-22_richardm_api-updates.change.md -->

  Change `CheckoutSession.cancel_url` to be nullable.

## <a id="10-2-0"></a>10.2.0 - 2022-12-15
* [#1407](https://github.com/stripe/stripe-php/pull/1407) API Updates <!-- .hark/changes/2022-12-08_pakrym_api-updates.change.md -->
* [#1411](https://github.com/stripe/stripe-php/pull/1411) API Updates <!-- .hark/changes/2022-12-15_anniel_api-updates.change.md -->
  * Add support for new value `invoice_overpaid` on enum `CustomerBalanceTransaction.type`

## <a id="10-1-0"></a>10.1.0 - 2022-12-06
* [#1405](https://github.com/stripe/stripe-php/pull/1405) API Updates <!-- .hark/changes/2022-12-06_richardm_api-updates.change.md -->
  * Add support for `flow` on `BillingPortal.Session`
* [#1404](https://github.com/stripe/stripe-php/pull/1404) API Updates <!-- .hark/changes/2022-12-06_richardm_api-updates2.change.md -->
  * Remove support for resources `Order` and `Sku`
  * Remove support for `all`, `cancel`, `create`, `list_line_items`, `reopen`, `retrieve`, `submit`, and `update` methods on resource `Order`
  * Remove support for `all`, `create`, `delete`, `retrieve`, and `update` methods on resource `Sku`
  * Add support for `custom_text` on `Checkout.Session` and `PaymentLink`
  * Add support for `invoice_creation` and `invoice` on `Checkout.Session`
  * Remove support for `product` on `LineItem`
  * Add support for `latest_charge` on `PaymentIntent`
  * Remove support for `charges` on `PaymentIntent`

## <a id="10-0-0"></a>10.0.0 - 2022-11-16
This release changes the pinned API version to `2022-11-15`.

Breaking changes that arose during code generation of the library that we postponed for the next major version. For changes to the Stripe products, read more at https://docs.stripe.com/changelog/2022-11-15.

"⚠️" symbol highlights breaking changes.

* [#1392](https://github.com/stripe/stripe-php/pull/1392) Next major release changes <!-- .hark/changes/2022-11-16_richardm_next-major-release.change.md -->

### Deprecated
* [#1382](https://github.com/stripe/stripe-php/pull/1382) Mark `resource.save` as deprecated. Prefer the static update method that doesn't require retrieval of the resource to update it. <!-- .hark/changes/2022-10-24_anniel_mark-resource-save.change.md -->

  ```PHP
  // before
  $resource = Price::retrieve(self::TEST_RESOURCE_ID);
  $resource->metadata['key'] = 'value';
  $resource->save();

  // after
  $resource = Price::update('price_123', [
      'metadata' => ['key' => 'value'],
  ]);
  ```

### ⚠️ Removed
* ⚠️ [#1375](https://github.com/stripe/stripe-php/pull/1375) Removed deprecated `Orders` resource and service <!-- .hark/changes/2022-10-12_anniel_removed-deprecated-orders.change.md -->
* ⚠️ [#1375](https://github.com/stripe/stripe-php/pull/1375) Removed deprecated `Product` field from the `LineItem` <!-- .hark/changes/2022-10-12_anniel_removed-deprecated-product.change.md -->
* ⚠️ [#1377](https://github.com/stripe/stripe-php/pull/1377) Removed deprecated `Sku` resource and service <!-- .hark/changes/2022-10-17_anniel_removed-deprecated-sku.change.md -->
* ⚠️ [#1388](https://github.com/stripe/stripe-php/pull/1388) Removed deprecated `AlipayAccount` resource <!-- .hark/changes/2022-11-01_anniel_removed-deprecated-alipayaccoun.change.md -->
* ⚠️ [#1396](https://github.com/stripe/stripe-php/pull/1396) Removed `charges` field on `PaymentIntent` and replace it with `latest_charge`. <!-- .hark/changes/2022-11-09_richardm_removed-charges-field.change.md -->

## <a id="9-9-0"></a>9.9.0 - 2022-11-08
* [#1379](https://github.com/stripe/stripe-php/pull/1379) Do not run Coveralls in PR-s <!-- .hark/changes/2022-10-24_anniel_do-run-coveralls.change.md -->
* [#1389](https://github.com/stripe/stripe-php/pull/1389) API Updates <!-- .hark/changes/2022-11-02_kamil_api-updates.change.md -->
  * Add support for `on_behalf_of` on `Subscription`
* [#1394](https://github.com/stripe/stripe-php/pull/1394) API Updates <!-- .hark/changes/2022-11-07_pakrym_api-updates.change.md -->
  * Add support for new values `eg_tin`, `ph_tin`, and `tr_tin` on enum `TaxId.type`

## <a id="9-8-0"></a>9.8.0 - 2022-10-20
* [#1291](https://github.com/stripe/stripe-php/pull/1291) Fix: Configure finder for `friendsofphp/php-cs-fixer` <!-- .hark/changes/2022-10-17_richardm_fix-configure-finder.change.md -->
* [#1293](https://github.com/stripe/stripe-php/pull/1293) Install deps in the install step of CI <!-- .hark/changes/2022-10-17_richardm_install-deps-install.change.md -->
* [#1383](https://github.com/stripe/stripe-php/pull/1383) API Updates <!-- .hark/changes/2022-10-20_richardm_api-updates.change.md -->
  * Add support for new values `jp_trn` and `ke_pin` on enum `TaxId.type`

## <a id="9-7-0"></a>9.7.0 - 2022-10-13
* [#1374](https://github.com/stripe/stripe-php/pull/1374) Add request_log_url on ErrorObject <!-- .hark/changes/2022-10-10_richardm_add-requestlogur-errorobject.change.md -->
* [#1370](https://github.com/stripe/stripe-php/pull/1370) API Updates <!-- .hark/changes/2022-09-29_yejia_api-updates.change.md -->
  * Add support for `created` on `Checkout.Session`
* [#1376](https://github.com/stripe/stripe-php/pull/1376) API Updates <!-- .hark/changes/2022-10-13_richardm_api-updates.change.md -->
  * Add support for `network_data` on `Issuing.Authorization`

## <a id="9-6-0"></a>9.6.0 - 2022-09-15
* [#1365](https://github.com/stripe/stripe-php/pull/1365) API Updates <!-- .hark/changes/2022-09-15_kamil_api-updates.change.md -->
  * Add support for `from_invoice` and `latest_revision` on `Invoice`
  * Add support for new value `pix` on enum `PaymentLink.payment_method_types[]`
  * Add support for `pix` on `PaymentMethod`
  * Add support for new value `pix` on enum `PaymentMethod.type`
  * Add support for `created` on `Treasury.CreditReversal` and `Treasury.DebitReversal`

## <a id="9-5-0"></a>9.5.0 - 2022-09-06
* [#1363](https://github.com/stripe/stripe-php/pull/1363) chore: Update PHP tests to handle search methods. <!-- .hark/changes/2022-08-31_dcr_chore-update-php.change.md -->
* [#1364](https://github.com/stripe/stripe-php/pull/1364) API Updates <!-- .hark/changes/2022-09-06_yejia_api-updates.change.md -->
  * Add support for new value `terminal_reader_splashscreen` on enum `File.purpose`

## <a id="9-4-0"></a>9.4.0 - 2022-08-26
* [#1356](https://github.com/stripe/stripe-php/pull/1356) Add beta readme.md section <!-- .hark/changes/2022-08-24_pakrym_add-beta-readme.change.md -->
* [#1360](https://github.com/stripe/stripe-php/pull/1360) Add test coverage using Coveralls <!-- .hark/changes/2022-08-25_anniel_add-test-coverage.change.md -->
* [#1361](https://github.com/stripe/stripe-php/pull/1361) fix: Fix type hints for error objects. <!-- .hark/changes/2022-08-25_dcr_fix-fix-type.change.md -->
  * Update `Invoice.last_finalization_error`, `PaymentIntent.last_payment_error`, `SetupAttempt.setup_error` and `SetupIntent.setup_error` type to be `StripeObject`.
    * Addresses https://github.com/stripe/stripe-php/issues/1353. The library today does not actually return a `ErrorObject` for these fields, so the type annotation was incorrect.
* [#1362](https://github.com/stripe/stripe-php/pull/1362) API Updates <!-- .hark/changes/2022-08-26_dcr_api-updates.change.md -->
  * Add support for `login_page` on `BillingPortal.Configuration`

## <a id="9-3-0"></a>9.3.0 - 2022-08-23
* [#1355](https://github.com/stripe/stripe-php/pull/1355) API Updates <!-- .hark/changes/2022-08-23_dcr_api-updates.change.md -->
  * Change type of `Treasury.OutboundTransfer.destination_payment_method` from `string` to `string | null`
  * Change the return type of `CustomerService.fundCashBalance` test helper from `CustomerBalanceTransaction` to `CustomerCashBalanceTransaction`.
    * This would generally be considered a breaking change, but we've worked with all existing users to migrate and are comfortable releasing this as a minor as it is solely a test helper method. This was essentially broken prior to this change.

## <a id="9-2-0"></a>9.2.0 - 2022-08-19
* [#1304](https://github.com/stripe/stripe-php/pull/1304) Allow passing PSR-3 loggers to setLogger as they are compatible <!-- .hark/changes/2022-08-15_dcr_allow-passing-psr.change.md -->
* [#1351](https://github.com/stripe/stripe-php/pull/1351) Add a support section to the readme <!-- .hark/changes/2022-08-17_ramya_add-support-section.change.md -->
* [#1352](https://github.com/stripe/stripe-php/pull/1352) API Updates <!-- .hark/changes/2022-08-19_kamil_api-updates.change.md -->
  * Add support for new resource `CustomerCashBalanceTransaction`
  * Add support for `currency` on `PaymentLink`
  * Add constant for `customer_cash_balance_transaction.created` webhook event.

## <a id="9-1-0"></a>9.1.0 - 2022-08-11
* [#1346](https://github.com/stripe/stripe-php/pull/1346) API Updates <!-- .hark/changes/2022-08-05_pakrym_api-updates.change.md -->
  * Add support for `expires_at` on `Apps.Secret`
* [#1348](https://github.com/stripe/stripe-php/pull/1348) API Updates <!-- .hark/changes/2022-08-11_anniel_api-updates.change.md -->
  * Add support for `payment_method_collection` on `Checkout.Session` and `PaymentLink`

## <a id="9-0-0"></a>9.0.0 - 2022-08-02
This release changes the pinned API version to `2022-08-01`.

Breaking changes that arose during code generation of the library that we postponed for the next major version. For changes to the SDK, read more detailed description at https://github.com/stripe/stripe-php/wiki/Migration-guide-for-v9. For changes to the Stripe products, read more at https://docs.stripe.com/changelog/2022-08-01.

"⚠️" symbol highlights breaking changes.

* [#1273](https://github.com/stripe/stripe-php/pull/1273) Add some PHPDoc return types and fixes <!-- .hark/changes/2022-07-25_pakrym_add-some-phpdoc.change.md -->
* [#1337](https://github.com/stripe/stripe-php/pull/1337) API Updates <!-- .hark/changes/2022-07-26_dcr_api-updates.change.md -->
* [#1341](https://github.com/stripe/stripe-php/pull/1341) Next major release changes <!-- .hark/changes/2022-08-01_dcr_next-major-release.change.md -->
* [#1344](https://github.com/stripe/stripe-php/pull/1344) API Updates <!-- .hark/changes/2022-08-02_pakrym_api-updates.change.md -->

### Added
* Add `alternate_statement_descriptors`, `authorization_code`, and `level3` properties to `Charge` resource. <!-- .hark/changes/2022-08-02_unknown_add-alternatesta-authorizatio.change.md -->
* Add new error code constants to `ErrorObject`. <!-- .hark/changes/2022-08-02_unknown_add-new-error.change.md -->
* Add `previewLines` method to `CreditNote` resource. <!-- .hark/changes/2022-08-02_unknown_add-previewlines-method.change.md -->
* Add `SOURCE_TYPE_FPX` constant to `Transfer` resource. <!-- .hark/changes/2022-08-02_unknown_add-sourcetypefp-constant.change.md -->
* Add support for `shipping_cost` and `shipping_details` on `Checkout.Session` <!-- .hark/changes/2022-08-02_unknown_add-support-shippingcost.change.md -->
* Add `transfer_data` property to `Subscription` resource. <!-- .hark/changes/2022-08-02_unknown_add-transferdata-property.change.md -->

### ⚠️ Changed
* [#1314](https://github.com/stripe/stripe-php/pull/1314) Updated certificate bundle <!-- .hark/changes/2022-06-28_dcr_updated-certificate-bundle.change.md -->
* Add `params` parameter to `close` method in `Dispute` resource. <!-- .hark/changes/2022-08-02_unknown_add-params-parameter.change.md -->

### ⚠️ Removed
* ⚠️ Remove ability to list `Card` resources for a particular `Recipient`. <!-- .hark/changes/2022-08-02_unknown_remove-ability-list.change.md -->
* ⚠️ Remove `all` method from `LineItem`. <!-- .hark/changes/2022-08-02_unknown_remove-all-method.change.md -->
* ⚠️ Remove `allTransactions` method from `SourceService` service. Please use `allSourceTransactions` method instead. <!-- .hark/changes/2022-08-02_unknown_remove-alltransacti-method.change.md -->
* ⚠️ Remove `AssociatedObjects` array property from `EphemeralKey` resource. The field was undocumented and unsupported. <!-- .hark/changes/2022-08-02_unknown_remove-associatedob-array.change.md -->
* ⚠️ Remove `cancel` method from `Transfer` and `TransferService`. This method is deprecated. <!-- .hark/changes/2022-08-02_unknown_remove-cancel-method.change.md -->
* ⚠️ Remove `CAPABILITY_CARD_PAYMENTS`, `CAPABILITY_LEGACY_PAYMENTS`, `CAPABILITY_PLATFORM_PAYMENTS`, `CAPABILITY_TRANSFERS`, `CAPABILITY_STATUS_ACTIVE`, `CAPABILITY_STATUS_INACTIVE`, and `CAPABILITY_STATUS_PENDING` constants from `Account` resource. <!-- .hark/changes/2022-08-02_unknown_remove-capabilityca-capabilityle.change.md -->

  Please use up-to-date values from https://stripe.com/docs/connect/account-capabilities.
* ⚠️ Remove deprecated `AlipayAccount`, `BitcoinReceiver`, `BitcoinTransaction`, `Recipient`, `RecipientTransfer`, and `ThreeDSecure` resources. <!-- .hark/changes/2022-08-02_unknown_remove-deprecated-alipayaccoun.change.md -->
* ⚠️ Remove deprecated error code constants from `ErrorObject`: `CODE_ACCOUNT_ALREADY_EXISTS`, `CODE_ORDER_CREATION_FAILED`, `CODE_ORDER_REQUIRED_SETTINGS`, `CODE_ORDER_STATUS_INVALID`, `CODE_ORDER_UPSTREAM_TIMEOUT`, and `CODE_UPSTREAM_ORDER_CREATION_FAILED`. <!-- .hark/changes/2022-08-02_unknown_remove-deprecated-error.change.md -->
* ⚠️ Remove deprecated event constants from `Webhook`: `ISSUER_FRAUD_RECORD_CREATED`, ` ORDER_PAYMENT_FAILED`, `ORDER_PAYMENT_SUCCEEDED`, `ORDER_UPDATED`, `ORDER_RETURN_CREATED`, `PAYMENT_METHOD_CARD_AUTOMATICALLY_UPDATED`, `PING`, `PROMOTION_CODE_DELETED`, and `TREASURY_RECEIVED_CREDIT_REVERSED`. The events are deprecated and no longer sent by Stripe. <!-- .hark/changes/2022-08-02_unknown_remove-deprecated-event.change.md -->
* ⚠️ Remove `details` method from `Card` resource. The endpoint was deprecated and no longer exists. <!-- .hark/changes/2022-08-02_unknown_remove-details-method.change.md -->
* ⚠️ Remove `FAILURE_REASON` constant from `Refund` resource. The value was deprecated. <!-- .hark/changes/2022-08-02_unknown_remove-failurereaso-constant.change.md -->
* ⚠️ Remove `OrderItem` resource. The resource was deprecated. <!-- .hark/changes/2022-08-02_unknown_remove-orderitem-resource.change.md -->
* ⚠️ Remove `persons` method from `Account` resource. Please use `allPersons` method instead. <!-- .hark/changes/2022-08-02_unknown_remove-persons-method.change.md -->
* ⚠️ Remove `recipient` property from `Card` resource. The property was deprecated. <!-- .hark/changes/2022-08-02_unknown_remove-recipient-property.change.md -->
* ⚠️ Remove `Recipient` resource. The resource was deprecated. <!-- .hark/changes/2022-08-02_unknown_remove-recipient-resource.change.md -->
* ⚠️ Remove `sources` property from `Card` resource. The property was deprecated. <!-- .hark/changes/2022-08-02_unknown_remove-sources-property.change.md -->
* ⚠️ Remove `sourceTransactions` method from `Source` resource. Please use `allSourceTransactions` method instead. <!-- .hark/changes/2022-08-02_unknown_remove-sourcetransa-method.change.md -->
* ⚠️ Remove `SOURCE_TYPE_ALIPAY_ACCOUNT` and `SOURCE_TYPE_FINANCING` constants from `Transfer` resource. The values were deprecated and are no longer in use. <!-- .hark/changes/2022-08-02_unknown_remove-sourcetypeal-sourcetypefi.change.md -->
* ⚠️ Remove `usageRecordSummaries` method from `SubscriptionItem` resource. Please use `allUsageRecordSummaries` method instead. <!-- .hark/changes/2022-08-02_unknown_remove-usagerecords-method.change.md -->

## <a id="8-12-0"></a>8.12.0 - 2022-07-25
* [#1332](https://github.com/stripe/stripe-php/pull/1332) API Updates <!-- .hark/changes/2022-07-25_dcr_api-updates.change.md -->
  * Add support for `default_currency` and `invoice_credit_balance` on `Customer`

## <a id="8-11-0"></a>8.11.0 - 2022-07-18
* [#1322](https://github.com/stripe/stripe-php/pull/1322) API Updates <!-- .hark/changes/2022-07-12_yejia_api-updates.change.md -->
  * Change type of `source_type` on `Transfer` from nullable string to string (comment-only change)
* [#1324](https://github.com/stripe/stripe-php/pull/1324) API Updates <!-- .hark/changes/2022-07-18_pakrym_api-updates.change.md -->
  * Add support for new value `blik` on enum `PaymentLink.payment_method_types[]`
  * Add support for `blik` on `PaymentMethod`
  * Add support for new value `blik` on enum `PaymentMethod.type`
  * Add `Invoice.upcomingLines` method.
  * Add `SourceService.allSourceTransactions` method.

## <a id="8-10-0"></a>8.10.0 - 2022-07-07
* [#1318](https://github.com/stripe/stripe-php/pull/1318) API Updates <!-- .hark/changes/2022-07-06_pakrym_api-updates.change.md -->
  * Add support for new values financial_connections.account.created, financial_connections.account.deactivated, financial_connections.account.disconnected, financial_connections.account.reactivated, and financial_connections.account.refreshed_balance on `Event`.
* [#1319](https://github.com/stripe/stripe-php/pull/1319) API Updates <!-- .hark/changes/2022-07-07_pakrym_api-updates.change.md -->
  * Add support for `currency_options` on `Coupon` and `Price`
  * Add support for `currency` on `Subscription`

## <a id="8-9-0"></a>8.9.0 - 2022-06-29
* [#1316](https://github.com/stripe/stripe-php/pull/1316) API Updates <!-- .hark/changes/2022-06-29_dcr_api-updates.change.md -->
  * Add support for `deliver_card`, `fail_card`, `return_card`, and `ship_card` test helper methods on resource `Issuing.Card`
  * Add support for `subtotal_excluding_tax` on `CreditNote` and `Invoice`
  * Add support for `amount_excluding_tax` and `unit_amount_excluding_tax` on `CreditNoteLineItem` and `InvoiceLineItem`
  * Add support for `total_excluding_tax` on `Invoice`
  * Change type of `PaymentLink.payment_method_types[]` from `literal('card')` to `enum`
  * Add support for `promptpay` on `PaymentMethod`
  * Add support for new value `promptpay` on enum `PaymentMethod.type`
  * Add support for `hosted_regulatory_receipt_url` and `reversal_details` on `Treasury.ReceivedCredit` and `Treasury.ReceivedDebit`

## <a id="8-8-0"></a>8.8.0 - 2022-06-23
* [#1302](https://github.com/stripe/stripe-php/pull/1302) API Updates <!-- .hark/changes/2022-06-09_pakrym_api-updates.change.md -->
  * Add support for `custom_unit_amount` on `Price`
* [#1301](https://github.com/stripe/stripe-php/pull/1301) API Updates <!-- .hark/changes/2022-06-09_pakrym_api-updates2.change.md -->

  Documentation updates.

## <a id="8-7-0"></a>8.7.0 - 2022-06-17
* [#1307](https://github.com/stripe/stripe-php/pull/1307) Support updating pre-release versions <!-- .hark/changes/2022-06-15_pakrym_support-updating-pre.change.md -->
* [#1305](https://github.com/stripe/stripe-php/pull/1305) Trigger workflows on beta branches <!-- .hark/changes/2022-06-15_pakrym_trigger-workflows-beta.change.md -->
* [#1302](https://github.com/stripe/stripe-php/pull/1302) API Updates <!-- .hark/changes/2022-06-09_pakrym_api-updates3.change.md -->
  * Add support for `custom_unit_amount` on `Price`
* [#1301](https://github.com/stripe/stripe-php/pull/1301) API Updates <!-- .hark/changes/2022-06-09_pakrym_api-updates4.change.md -->

  Documentation updates.
* [#1306](https://github.com/stripe/stripe-php/pull/1306) API Updates <!-- .hark/changes/2022-06-17_kamil_api-updates.change.md -->
  * Add support for `fund_cash_balance` test helper method on resource `Customer`
  * Add support for `total_excluding_tax` on `CreditNote`
  * Add support for `rendering_options` on `Invoice`

## <a id="8-6-0"></a>8.6.0 - 2022-06-08
* [#1300](https://github.com/stripe/stripe-php/pull/1300) API Updates <!-- .hark/changes/2022-06-08_pakrym_api-updates.change.md -->
  * Add support for `attach_to_self` and `flow_directions` on `SetupAttempt`

## <a id="8-5-0"></a>8.5.0 - 2022-06-01
* [#1298](https://github.com/stripe/stripe-php/pull/1298) API Updates <!-- .hark/changes/2022-06-01_dcr_api-updates.change.md -->
  * Add support for `radar_options` on `Charge` and `PaymentMethod`
  * Add support for new value `simulated_wisepos_e` on enum `Terminal.Reader.device_type`

## <a id="8-4-0"></a>8.4.0 - 2022-05-26
* [#1295](https://github.com/stripe/stripe-php/pull/1295) API Updates <!-- .hark/changes/2022-05-23_pakrym_api-updates.change.md -->
* [#1296](https://github.com/stripe/stripe-php/pull/1296) API Updates <!-- .hark/changes/2022-05-26_pakrym_api-updates.change.md -->
  * Add support for `persons` method on resource `Account`
  * Add support for `balance_transactions` method on resource `Customer`
  * Add support for `id_number_secondary_provided` on `Person`

## <a id="8-3-0"></a>8.3.0 - 2022-05-23
* [#1289](https://github.com/stripe/stripe-php/pull/1289) fix: Update RequestOptions#redactedApiKey to stop exploding null. <!-- .hark/changes/2022-05-23_dcr_fix-update-requestoptio.change.md -->
* [#1294](https://github.com/stripe/stripe-php/pull/1294) API Updates <!-- .hark/changes/2022-05-23_pakrym_api-updates2.change.md -->
  * Add support for new resource `Apps.Secret`
  * Add support for `affirm` and `link` on `PaymentMethod`
  * Add support for new values `affirm` and `link` on enum `PaymentMethod.type`

## <a id="8-2-0"></a>8.2.0 - 2022-05-19
* [#1286](https://github.com/stripe/stripe-php/pull/1286) API Updates <!-- .hark/changes/2022-05-19_richardm_api-updates.change.md -->
  * Add support for new resources `Treasury.CreditReversal`, `Treasury.DebitReversal`, `Treasury.FinancialAccountFeatures`, `Treasury.FinancialAccount`, `Treasury.FlowDetails`, `Treasury.InboundTransfer`, `Treasury.OutboundPayment`, `Treasury.OutboundTransfer`, `Treasury.ReceivedCredit`, `Treasury.ReceivedDebit`, `Treasury.TransactionEntry`, and `Treasury.Transaction`
  * Add support for `retrieve_payment_method` method on resource `Customer`
  * Add support for `all` and `list_owners` methods on resource `FinancialConnections.Account`
  * Add support for `treasury` on `Issuing.Authorization`, `Issuing.Dispute`, and `Issuing.Transaction`
  * Add support for `financial_account` on `Issuing.Card`
  * Add support for `client_secret` on `Order`
  * Add support for `attach_to_self` and `flow_directions` on `SetupIntent`

## <a id="8-1-0"></a>8.1.0 - 2022-05-11
* [#1284](https://github.com/stripe/stripe-php/pull/1284) API Updates <!-- .hark/changes/2022-05-11_richardm_api-updates.change.md -->
  * Add support for `consent_collection`, `customer_creation`, `payment_intent_data`, `shipping_options`, `submit_type`, and `tax_id_collection` on `PaymentLink`
  * Add support for `description` on `Subscription`

## <a id="8-0-0"></a>8.0.0 - 2022-05-09
* ⚠️ [#1283](https://github.com/stripe/stripe-php/pull/1283) Major version release of v8.0.0. <!-- .hark/changes/2022-05-09_richardm_major-version-release.change.md -->

  The [migration guide](https://github.com/stripe/stripe-php/wiki/Migration-Guide-for-v8) contains more information.

  (⚠️ = breaking changes):
  * ⚠️ Replace the legacy `Order` API with the new `Order` API.
    * Resource modified: `Order`.
    * New methods: `cancel`, `list_line_items`, `reopen`, and `submit`
    * Removed methods: `pay` and `return_order`
    * Removed resources: `OrderItem` and `OrderReturn`
    * Removed references from other resources: `Charge.order`
  * ⚠️ Rename `\FinancialConnections\Account.refresh` method to `\FinancialConnections\Account.refresh_account`
  * Add support for `amount_discount`, `amount_tax`, and `product` on `LineItem`

## <a id="7-128-0"></a>7.128.0 - 2022-05-05
* [#1282](https://github.com/stripe/stripe-php/pull/1282) API Updates <!-- .hark/changes/2022-05-05_dcr_api-updates.change.md -->
  * Add support for `default_price` on `Product`
  * Add support for `instructions_email` on `Refund`

## <a id="7-127-0"></a>7.127.0 - 2022-05-05
* [#1278](https://github.com/stripe/stripe-php/pull/1278) Pin setup-php action version. <!-- .hark/changes/2022-05-04_dcr_pin-setup-php.change.md -->
* [#1277](https://github.com/stripe/stripe-php/pull/1277) API Updates <!-- .hark/changes/2022-05-04_dcr_api-updates.change.md -->
  * Add support for `registered_address` on `Person`
* [#1281](https://github.com/stripe/stripe-php/pull/1281) API Updates <!-- .hark/changes/2022-05-05_dcr_api-updates2.change.md -->
  * Add support for new resources `FinancialConnections.AccountOwner`, `FinancialConnections.AccountOwnership`, `FinancialConnections.Account`, and `FinancialConnections.Session`

## <a id="7-126-0"></a>7.126.0 - 2022-05-03
* [#1272](https://github.com/stripe/stripe-php/pull/1272) Allow users to pass a custom IPRESOLVE cURL option. <!-- .hark/changes/2022-04-25_dcr_allow-users-pass.change.md -->
* [#1274](https://github.com/stripe/stripe-php/pull/1274) Fix PHPDoc on Discount for nullable properties <!-- .hark/changes/2022-04-28_dcr_fix-phpdoc-discount.change.md -->
* [#1276](https://github.com/stripe/stripe-php/pull/1276) API Updates <!-- .hark/changes/2022-05-03_dcr_api-updates.change.md -->
  * Add support for new resource `CashBalance`
  * Change type of `BillingPortal.Configuration.application` from `$Application` to `deletable($Application)`
  * Add support for `cash_balance` on `Customer`
  * Add support for `application` on `Invoice`, `Quote`, `SubscriptionSchedule`, and `Subscription`
  * Add support for new value `eu_oss_vat` on enum `TaxId.type`

## <a id="7-125-0"></a>7.125.0 - 2022-04-21
* [#1270](https://github.com/stripe/stripe-php/pull/1270) API Updates <!-- .hark/changes/2022-04-21_richardm_api-updates.change.md -->
  * Add support for `expire` test helper method on resource `Refund`

## <a id="7-124-0"></a>7.124.0 - 2022-04-18
* [#1265](https://github.com/stripe/stripe-php/pull/1265) API Updates <!-- .hark/changes/2022-04-15_richardm_api-updates.change.md -->
  * Add support for new resources `FundingInstructions` and `Terminal.Configuration`
  * Add support for `create_funding_instructions` method on resource `Customer`
  * Add support for `amount_details` on `PaymentIntent`
  * Add support for `customer_balance` on `PaymentMethod`
  * Add support for new value `customer_balance` on enum `PaymentMethod.type`
  * Add support for `configuration_overrides` on `Terminal.Location`

## <a id="7-123-0"></a>7.123.0 - 2022-04-13
* [#1230](https://github.com/stripe/stripe-php/pull/1230) Add PHPDoc return types <!-- .hark/changes/2022-04-08_richardm_add-phpdoc-return.change.md -->
* [#1242](https://github.com/stripe/stripe-php/pull/1242) Fix some PHPDoc in tests <!-- .hark/changes/2022-04-08_richardm_fix-some-phpdoc.change.md -->
* [#1262](https://github.com/stripe/stripe-php/pull/1262) Add support for updating the version of the repo <!-- .hark/changes/2022-04-13_pakrym_add-support-updating.change.md -->
* [#1263](https://github.com/stripe/stripe-php/pull/1263) API Updates <!-- .hark/changes/2022-04-13_richardm_api-updates.change.md -->
  * Add support for `increment_authorization` method on resource `PaymentIntent`

## <a id="7-122-0"></a>7.122.0 - 2022-04-08
* [#1259](https://github.com/stripe/stripe-php/pull/1259) API Updates <!-- .hark/changes/2022-04-01_kamil_api-updates.change.md -->
  * Add `payment_intent.partially_funded`, `terminal.reader.action_failed`, and `terminal.reader.action_succeeded` events.
* [#1261](https://github.com/stripe/stripe-php/pull/1261) API Updates <!-- .hark/changes/2022-04-08_kamil_api-updates.change.md -->
  * Add support for `apply_customer_balance` method on resource `PaymentIntent`

## <a id="7-121-0"></a>7.121.0 - 2022-03-30
* [#1258](https://github.com/stripe/stripe-php/pull/1258) API Updates <!-- .hark/changes/2022-03-29_pakrym_api-updates.change.md -->
  * Add support for `cancel_action`, `process_payment_intent`, `process_setup_intent`, and `set_reader_display` methods on resource `Terminal.Reader`
  * Add support for `action` on `Terminal.Reader`

## <a id="7-120-0"></a>7.120.0 - 2022-03-29
* [#1257](https://github.com/stripe/stripe-php/pull/1257) API Updates <!-- .hark/changes/2022-03-28_pakrym_api-updates.change.md -->
  * Add support for Search API
    * Add support for `search` method on resources `Charge`, `Customer`, `Invoice`, `PaymentIntent`, `Price`, `Product`, and `Subscription`

## <a id="7-119-0"></a>7.119.0 - 2022-03-25
* [#1256](https://github.com/stripe/stripe-php/pull/1256) API Updates <!-- .hark/changes/2022-03-25_yejia_api-updates.change.md -->
  * Add support for PayNow and US Bank Accounts Debits payments
      * Add support for `paynow` and `us_bank_account` on `PaymentMethod`
      * Add support for new values `paynow` and `us_bank_account` on enum `PaymentMethod.type`
  * Add support for `failure_balance_transaction` on `Charge`

## <a id="7-118-0"></a>7.118.0 - 2022-03-23
* [#1255](https://github.com/stripe/stripe-php/pull/1255) API Updates <!-- .hark/changes/2022-03-23_dcr_api-updates.change.md -->
  * Add support for `cancel` method on resource `Refund`
  * Add support for new values `bg_uic`, `hu_tin`, and `si_tin` on enum `TaxId.type`
  * Add  `test_helpers.test_clock.advancing`, `test_helpers.test_clock.created`, `test_helpers.test_clock.deleted`, `test_helpers.test_clock.internal_failure`, and `test_helpers.test_clock.ready` events.

## <a id="7-117-0"></a>7.117.0 - 2022-03-18
* [#1249](https://github.com/stripe/stripe-php/pull/1249) Add missing constant for payment_behavior <!-- .hark/changes/2022-03-10_richardm_add-missing-constant.change.md -->
* [#1251](https://github.com/stripe/stripe-php/pull/1251) Add support for SearchResult objects. <!-- .hark/changes/2022-03-11_dcr_add-support-searchresult.change.md -->
* [#1254](https://github.com/stripe/stripe-php/pull/1254) API Updates <!-- .hark/changes/2022-03-18_dcr_api-updates.change.md -->
  * Add support for `status` on `Card`

## <a id="7-116-0"></a>7.116.0 - 2022-03-02
* [#1248](https://github.com/stripe/stripe-php/pull/1248) API Updates <!-- .hark/changes/2022-03-02_dcr_api-updates.change.md -->
  * Add support for `proration_details` on `InvoiceLineItem`

## <a id="7-115-0"></a>7.115.0 - 2022-03-01
* [#1244](https://github.com/stripe/stripe-php/pull/1244) API Updates <!-- .hark/changes/2022-02-23_yejia_api-updates.change.md -->
  * Add support for new values `bbpos_wisepad3` and `stripe_m2` on enum `Terminal.Reader.device_type`
* [#1245](https://github.com/stripe/stripe-php/pull/1245) API Updates <!-- .hark/changes/2022-03-01_richardm_1247-api-updates.change.md -->
  * Add support for new resource `TestHelpers.TestClock`
  * Add support for `test_clock` on `Customer`, `Invoice`, `InvoiceItem`, `Quote`, `Subscription`, and `SubscriptionSchedule`
  * Add support for `next_action` on `Refund`
  * Add support for `konbini` on `PaymentMethod`

## <a id="7-114-0"></a>7.114.0 - 2022-02-15
* [#1241](https://github.com/stripe/stripe-php/pull/1241) Add generic parameter to \Stripe\Collection usages <!-- .hark/changes/2022-02-11_richardm_add-generic-parameter.change.md -->
* [#1243](https://github.com/stripe/stripe-php/pull/1243) Add test <!-- .hark/changes/2022-02-14_richardm_add-test.change.md -->
* [#1240](https://github.com/stripe/stripe-php/pull/1240) API Updates <!-- .hark/changes/2022-02-11_yejia_api-updates.change.md -->
  * Add support for `verify_microdeposits` method on resources `PaymentIntent` and `SetupIntent`

## <a id="7-113-0"></a>7.113.0 - 2022-02-03
* [#1239](https://github.com/stripe/stripe-php/pull/1239) API Updates <!-- .hark/changes/2022-02-03_yejia_api-updates.change.md -->
  * Add `REASON_EXPIRED_UNCAPTURED_CHARGE` enum value on `Refund`.

## <a id="7-112-0"></a>7.112.0 - 2022-01-25
* [#1235](https://github.com/stripe/stripe-php/pull/1235) API Updates <!-- .hark/changes/2022-01-25_yejia_api-updates.change.md -->
  * Add support for `phone_number_collection` on `PaymentLink`
  * Add support for new value `is_vat` on enum `TaxId.type`

## <a id="7-111-0"></a>7.111.0 - 2022-01-20
* [#1233](https://github.com/stripe/stripe-php/pull/1233) API Updates <!-- .hark/changes/2022-01-20_richardm_api-updates.change.md -->
  * Add support for new resource `PaymentLink`
  * Add support for `payment_link` on `Checkout.Session`

## <a id="7-110-0"></a>7.110.0 - 2022-01-13
* [#1232](https://github.com/stripe/stripe-php/pull/1232) API Updates <!-- .hark/changes/2022-01-13_dcr_api-updates.change.md -->
  * Add support for `paid_out_of_band` on `Invoice`

## <a id="7-109-0"></a>7.109.0 - 2022-01-12
* [#1227](https://github.com/stripe/stripe-php/pull/1227) Update docs URLs <!-- .hark/changes/2021-12-23_dcr_update-docs-urls.change.md -->
* [#1231](https://github.com/stripe/stripe-php/pull/1231) API Updates <!-- .hark/changes/2022-01-12_dcr_api-updates.change.md -->
  * Add support for `customer_creation` on `Checkout.Session`

## <a id="7-108-0"></a>7.108.0 - 2021-12-22
* [#1226](https://github.com/stripe/stripe-php/pull/1226) Upgrade php-cs-fixer to 3.4.0. <!-- .hark/changes/2021-12-22_dcr_upgrade-php-cs.change.md -->
* [#1220](https://github.com/stripe/stripe-php/pull/1220) API Updates <!-- .hark/changes/2021-12-15_yejia_api-updates.change.md -->
* [#1222](https://github.com/stripe/stripe-php/pull/1222) API Updates <!-- .hark/changes/2021-12-17_dcr_api-updates.change.md -->
  * Add support for `processing` on `PaymentIntent`

## <a id="7-107-0"></a>7.107.0 - 2021-12-09
* [#1219](https://github.com/stripe/stripe-php/pull/1219) API Updates <!-- .hark/changes/2021-12-09_yejia_api-updates.change.md -->
  * Add support for `metadata` on `BillingPortal.Configuration`
  * Add support for `wallets` on `Issuing.Card`

## <a id="7-106-0"></a>7.106.0 - 2021-12-09
* [#1216](https://github.com/stripe/stripe-php/pull/1216) Fix namespaced classes in @return PHPDoc. <!-- .hark/changes/2021-12-07_dcr_fix-namespaced-classes.change.md -->
* [#1214](https://github.com/stripe/stripe-php/pull/1214) Announce PHP8 support in CHANGELOG.md <!-- .hark/changes/2021-12-07_richardm_announce-php8-support.change.md -->
* [#1218](https://github.com/stripe/stripe-php/pull/1218) API Updates <!-- .hark/changes/2021-12-09_dcr_api-updates.change.md -->
  * Add support for new values `ge_vat` and `ua_vat` on enum `TaxId.type`

## <a id="7-105-0"></a>7.105.0 - 2021-12-06
* [#1213](https://github.com/stripe/stripe-php/pull/1213) PHP 8.1 missing ReturnTypeWillChange annotations. <!-- .hark/changes/2021-12-06_richardm_php-8-1.change.md -->
* As of this version, PHP 8.1 is officially supported. <!-- .hark/changes/2021-12-06_unknown_version-php-8.change.md -->

## <a id="7-104-0"></a>7.104.0 - 2021-12-01
* [#1211](https://github.com/stripe/stripe-php/pull/1211) PHPStan compatibility with PHP8.x <!-- .hark/changes/2021-12-01_richardm_phpstan-compatibilit-php8.change.md -->
* [#1209](https://github.com/stripe/stripe-php/pull/1209) PHPUnit compatibility with PHP 8.x <!-- .hark/changes/2021-12-01_richardm_phpunit-compatibilit-php.change.md -->

## <a id="7-103-0"></a>7.103.0 - 2021-11-19
* [#1206](https://github.com/stripe/stripe-php/pull/1206) API Updates <!-- .hark/changes/2021-11-19_richardm_api-updates.change.md -->
  * Add support for new value `jct` on enum `TaxRate.tax_type`

## <a id="7-102-0"></a>7.102.0 - 2021-11-17
* [#1205](https://github.com/stripe/stripe-php/pull/1205) API Updates <!-- .hark/changes/2021-11-17_dcr_api-updates.change.md -->
  * Add support for `automatic_payment_methods` on `PaymentIntent`

## <a id="7-101-0"></a>7.101.0 - 2021-11-16
* [#1203](https://github.com/stripe/stripe-php/pull/1203) API Updates <!-- .hark/changes/2021-11-16_dcr_api-updates.change.md -->
  * Add support for new resource `ShippingRate`
  * Add support for `shipping_options` and `shipping_rate` on `Checkout.Session`
  * Add support for `expire` method on resource `Checkout.Session`
  * Add support for `status` on `Checkout.Session`

## <a id="7-100-0"></a>7.100.0 - 2021-10-11
* [#1190](https://github.com/stripe/stripe-php/pull/1190) API Updates <!-- .hark/changes/2021-10-11_richardm_api-updates.change.md -->
  * Add support for `klarna` on `PaymentMethod`.

## <a id="7-99-0"></a>7.99.0 - 2021-10-11
* [#1188](https://github.com/stripe/stripe-php/pull/1188) API Updates <!-- .hark/changes/2021-10-11_dcr_api-updates.change.md -->
  * Add support for `list_payment_methods` method on resource `Customer`

## <a id="7-98-0"></a>7.98.0 - 2021-10-07
* [#1187](https://github.com/stripe/stripe-php/pull/1187) API Updates <!-- .hark/changes/2021-10-07_richardm_api-updates.change.md -->
  * Add support for `phone_number_collection` on `Checkout.Session`
  * Add support for new value `customer_id` on enum `Radar.ValueList.item_type`
  * Add support for new value `bbpos_wisepos_e` on enum `Terminal.Reader.device_type`

## <a id="7-97-0"></a>7.97.0 - 2021-09-16
* [#1181](https://github.com/stripe/stripe-php/pull/1181) API Updates <!-- .hark/changes/2021-09-16_dcr_api-updates.change.md -->
  * Add support for `full_name_aliases` on `Person`

## <a id="7-96-0"></a>7.96.0 - 2021-09-15
* [#1178](https://github.com/stripe/stripe-php/pull/1178) API Updates <!-- .hark/changes/2021-09-15_richardm_api-updates.change.md -->
  * Add support for livemode on Reporting.ReportType
  * Add support for new value `rst` on enum `TaxRate.tax_type`

## <a id="7-95-0"></a>7.95.0 - 2021-09-01
* [#1177](https://github.com/stripe/stripe-php/pull/1177) API Updates <!-- .hark/changes/2021-09-01_richardm_api-updates.change.md -->
  * Add support for `future_requirements` on `Account`, `Capability`, and `Person`
  * Add support for `after_expiration`, `consent`, `consent_collection`, `expires_at`, and `recovered_from` on `Checkout.Session`

## <a id="7-94-0"></a>7.94.0 - 2021-08-19
* [#1173](https://github.com/stripe/stripe-php/pull/1173) API Updates <!-- .hark/changes/2021-08-19_dcr_api-updates.change.md -->
  * Add support for new value `fil` on enum `Checkout.Session.locale`
  * Add support for new value `au_arn` on enum `TaxId.type`

## <a id="7-93-0"></a>7.93.0 - 2021-08-11
* [#1171](https://github.com/stripe/stripe-php/pull/1171) Fix typo in docblock `CurlClient::executeStreamingRequestWithRetries` <!-- .hark/changes/2021-08-11_richardm_fix-typo-docblock.change.md -->
* [#1172](https://github.com/stripe/stripe-php/pull/1172) API Updates <!-- .hark/changes/2021-08-11_dcr_api-updates.change.md -->
  * Add support for `locale` on `BillingPortal.Session`

## <a id="7-92-0"></a>7.92.0 - 2021-07-28
* [#1167](https://github.com/stripe/stripe-php/pull/1167) API Updates <!-- .hark/changes/2021-07-28_dcr_api-updates.change.md -->
  * Add support for `account_type` on `BankAccount`
  * Add support for new value `redacted` on enum `Review.closed_reason`

## <a id="7-91-0"></a>7.91.0 - 2021-07-22
* [#1164](https://github.com/stripe/stripe-php/pull/1164) API Updates <!-- .hark/changes/2021-07-22_dcr_api-updates.change.md -->
  * Add support for new values `hr`, `ko`, and `vi` on enum `Checkout.Session.locale`
  * Add support for `payment_settings` on `Subscription`

## <a id="7-90-0"></a>7.90.0 - 2021-07-20
* [#1160](https://github.com/stripe/stripe-php/pull/1160) Remove unused API error types from docs. <!-- .hark/changes/2021-07-15_dcr_remove-unused-api.change.md -->
* [#1163](https://github.com/stripe/stripe-php/pull/1163) API Updates <!-- .hark/changes/2021-07-21_richardm_api-updates.change.md -->
  * Add support for `wallet` on `Issuing.Transaction`

## <a id="7-89-0"></a>7.89.0 - 2021-07-14
* [#1157](https://github.com/stripe/stripe-php/pull/1157) Improve readme for old PHP versions <!-- .hark/changes/2021-07-12_remi_improve-readme-old.change.md -->
* [#1158](https://github.com/stripe/stripe-php/pull/1158) API Updates <!-- .hark/changes/2021-07-14_dcr_api-updates.change.md -->
  * Add support for `list_computed_upfront_line_items` method on resource `Quote`

## <a id="7-88-0"></a>7.88.0 - 2021-07-09
* [#1151](https://github.com/stripe/stripe-php/pull/1151) Add `mode` constants into Checkout\Session <!-- .hark/changes/2021-07-07_richardm_add-mode-constants.change.md -->
* [#1155](https://github.com/stripe/stripe-php/pull/1155) Add streaming methods to Service infra <!-- .hark/changes/2021-07-09_richardm_add-streaming-methods.change.md -->
  * Add support for `setStreamingHttpClient` and `streamingHttpClient` to `ApiRequestor`
  * Add support for `getStreamingClient` and `requestStream` to `AbstractService`
  * Add support for `requestStream` to `BaseStripeClient`
  * `\Stripe\RequestOptions::parse` now clones its input if it is already a `RequestOptions` object, to prevent accidental mutation.
* [#1152](https://github.com/stripe/stripe-php/pull/1152) API Updates <!-- .hark/changes/2021-07-09_richardm_api-updates.change.md -->
  * Add support for new resource `Quote`
  * Add support for `quote` on `Invoice`
  * Add support for new value `quote_accept` on enum `Invoice.billing_reason`

## <a id="7-87-0"></a>7.87.0 - 2021-06-30
* [#1138](https://github.com/stripe/stripe-php/pull/1138) Deprecate travis <!-- .hark/changes/2021-06-26_richardm_deprecate-travis.change.md -->
* [#1143](https://github.com/stripe/stripe-php/pull/1143) Streaming requests <!-- .hark/changes/2021-06-28_richardm_streaming-requests.change.md -->
* [#1149](https://github.com/stripe/stripe-php/pull/1149) API Updates <!-- .hark/changes/2021-06-30_richardm_api-updates.change.md -->
  * Add support for `wechat_pay` on `PaymentMethod`

## <a id="7-86-0"></a>7.86.0 - 2021-06-25
* [#1145](https://github.com/stripe/stripe-php/pull/1145) API Updates <!-- .hark/changes/2021-06-25_richardm_api-updates.change.md -->
  * Add support for `boleto` on `PaymentMethod`.
  * Add support for `il_vat` as a member of the `TaxID.Type` enum.

## <a id="7-85-0"></a>7.85.0 - 2021-06-18
* [#1142](https://github.com/stripe/stripe-php/pull/1142) API Updates <!-- .hark/changes/2021-06-18_richardm_api-updates.change.md -->
  * Add support for new TaxId types: `ca_pst_mb`, `ca_pst_bc`, `ca_gst_hst`, and `ca_pst_sk`.

## <a id="7-84-0"></a>7.84.0 - 2021-06-16
* [#1141](https://github.com/stripe/stripe-php/pull/1141) Update PHPDocs <!-- .hark/changes/2021-06-16_richardm_update-phpdocs.change.md -->
  * Add support for `url` on `Checkout\Session`

## <a id="7-83-0"></a>7.83.0 - 2021-06-07
* [#1140](https://github.com/stripe/stripe-php/pull/1140) API Updates <!-- .hark/changes/2021-06-07_dcr_api-updates.change.md -->
  * Added support for `tax_id_collection` on `Checkout\Session` and `Checkout\Session#create`
  * Update `Location` to be expandable on `Terminal\Reader`

## <a id="7-82-0"></a>7.82.0 - 2021-06-04
* [#1136](https://github.com/stripe/stripe-php/pull/1136) Update PHPDocs <!-- .hark/changes/2021-06-04_richardm_update-phpdocs.change.md -->
  * Add support for `controller` on `Account`.

## <a id="7-81-0"></a>7.81.0 - 2021-06-04
* [#1135](https://github.com/stripe/stripe-php/pull/1135) API Updates <!-- .hark/changes/2021-06-04_richardm_api-updates.change.md -->
  * Add support for new resource `TaxCode`
  * Add support for `automatic_tax` `Invoice` and`Checkout.Session`.
  * Add support for `tax_behavior` on `Price`
  * Add support for `tax_code` on `Product`
  * Add support for `tax` on `Customer`
  * Add support for `tax_type` enum on `TaxRate`

## <a id="7-80-0"></a>7.80.0 - 2021-05-26
* [#1130](https://github.com/stripe/stripe-php/pull/1130) Update PHPDocs <!-- .hark/changes/2021-05-26_dcr_update-phpdocs.change.md -->

## <a id="7-79-0"></a>7.79.0 - 2021-05-19
* [#1126](https://github.com/stripe/stripe-php/pull/1126) API Updates <!-- .hark/changes/2021-05-19_seang_api-updates.change.md -->
  * Added support for new resource `Identity.VerificationReport`
  * Added support for new resource `Identity.VerificationSession`
  * `File#list.purpose` and `File.purpose` added new enum members: `identity_document_downloadable` and `selfie`.

## <a id="7-78-0"></a>7.78.0 - 2021-05-05
* [#1120](https://github.com/stripe/stripe-php/pull/1120) Update PHPDocs <!-- .hark/changes/2021-05-05_richardm_update-phpdocs.change.md -->
  * Add support for `Radar.EarlyFraudWarning.payment_intent`

## <a id="7-77-0"></a>7.77.0 - 2021-04-12
* [#1107](https://github.com/stripe/stripe-php/pull/1107) Remove duplicate object phpdoc <!-- .hark/changes/2021-04-02_remi_remove-duplicate-object.change.md -->
* [#1110](https://github.com/stripe/stripe-php/pull/1110) Update PHPDocs <!-- .hark/changes/2021-04-12_richardm_update-phpdocs.change.md -->
  * Add support for `acss_debit` on `PaymentMethod`
  * Add support for `payment_method_options` on `Checkout\Session`

## <a id="7-76-0"></a>7.76.0 - 2021-03-22
* [#1088](https://github.com/stripe/stripe-php/pull/1088) Make possibility to extend CurlClient <!-- .hark/changes/2021-03-22_richardm_make-possibility-extend.change.md -->
* [#1100](https://github.com/stripe/stripe-php/pull/1100) Update PHPDocs <!-- .hark/changes/2021-03-22_richardm_update-phpdocs.change.md -->
  * Added support for `amount_shipping` on `Checkout.Session.total_details`

## <a id="7-75-0"></a>7.75.0 - 2021-02-22
* [#1094](https://github.com/stripe/stripe-php/pull/1094) Add support for Billing Portal Configuration API <!-- .hark/changes/2021-02-20_richardm_add-support-billing.change.md -->

## <a id="7-74-0"></a>7.74.0 - 2021-02-17
* [#1093](https://github.com/stripe/stripe-php/pull/1093) Update PHPDocs <!-- .hark/changes/2021-02-17_richardm_update-phpdocs.change.md -->
  * Add support for on_behalf_of to Invoice

## <a id="7-73-0"></a>7.73.0 - 2021-02-16
* [#1091](https://github.com/stripe/stripe-php/pull/1091) Update PHPDocs <!-- .hark/changes/2021-02-17_richardm_update-phpdocs2.change.md -->
  * Add support for `afterpay_clearpay` on `PaymentMethod`.

## <a id="7-72-0"></a>7.72.0 - 2021-02-08
* [#1089](https://github.com/stripe/stripe-php/pull/1089) Update PHPDocs <!-- .hark/changes/2021-02-09_richardm_update-phpdocs.change.md -->
  * Add support for `afterpay_clearpay_payments` on `Account.capabilities`
  * Add support for `payment_settings` on `Invoice`

## <a id="7-71-0"></a>7.71.0 - 2021-02-05
* [#1086](https://github.com/stripe/stripe-php/pull/1086) Update CA cert bundle URL <!-- .hark/changes/2021-02-04_richardm_update-ca-cert.change.md -->
* [#1087](https://github.com/stripe/stripe-php/pull/1087) Update PHPDocs <!-- .hark/changes/2021-02-05_richardm_update-phpdocs.change.md -->

## <a id="7-70-0"></a>7.70.0 - 2021-02-03
* [#1085](https://github.com/stripe/stripe-php/pull/1085) Update PHPDocs <!-- .hark/changes/2021-02-03_richardm_update-phpdocs.change.md -->
  * Add support for `nationality` on `Person`
  * Add member `gb_vat` of `TaxID` enum

## <a id="7-69-0"></a>7.69.0 - 2021-01-21
* [#1079](https://github.com/stripe/stripe-php/pull/1079) Update PHPDocs <!-- .hark/changes/2021-01-22_richardm_update-phpdocs.change.md -->

## <a id="7-68-0"></a>7.68.0 - 2021-01-14
* [#1061](https://github.com/stripe/stripe-php/pull/1061) Bump phpDocumentor to 3.0.0 <!-- .hark/changes/2021-01-04_ob_bump-phpdocumento-3.change.md -->
* [#1063](https://github.com/stripe/stripe-php/pull/1063) Multiple API changes <!-- .hark/changes/2021-01-15_richardm_multiple-api-changes.change.md -->

## <a id="7-67-0"></a>7.67.0 - 2020-12-09
* [#1057](https://github.com/stripe/stripe-php/pull/1057) Bump PHP-CS-Fixer and update code <!-- .hark/changes/2020-12-09_ob_bump-php-cs.change.md -->
* [#1059](https://github.com/stripe/stripe-php/pull/1059) Upgrade PHPStan to 0.12.59 <!-- .hark/changes/2020-12-09_ob_upgrade-phpstan-0.change.md -->
* [#1060](https://github.com/stripe/stripe-php/pull/1060) Improve PHPDocs for `Discount` <!-- .hark/changes/2020-12-09_remi_improve-phpdocs-discount.change.md -->

## <a id="7-66-1"></a>7.66.1 - 2020-12-01
* [#1054](https://github.com/stripe/stripe-php/pull/1054) Improve error message for invalid keys in StripeClient <!-- .hark/changes/2020-12-01_remi_improve-error-message.change.md -->

## <a id="7-66-0"></a>7.66.0 - 2020-11-24
* [#1053](https://github.com/stripe/stripe-php/pull/1053) Update PHPDocs <!-- .hark/changes/2020-11-24_remi_update-phpdocs.change.md -->

## <a id="7-65-0"></a>7.65.0 - 2020-11-19
* [#1050](https://github.com/stripe/stripe-php/pull/1050) Added constants for `proration_behavior` on `Subscription` <!-- .hark/changes/2020-11-19_richardm_added-constants-prorationbeh.change.md -->

## <a id="7-64-0"></a>7.64.0 - 2020-11-18
* [#1049](https://github.com/stripe/stripe-php/pull/1049) Update PHPDocs <!-- .hark/changes/2020-11-18_richardm_update-phpdocs.change.md -->

## <a id="7-63-0"></a>7.63.0 - 2020-11-17
* [#1046](https://github.com/stripe/stripe-php/pull/1046) Force IPv4 resolving <!-- .hark/changes/2020-11-16_ob_force-ipv4-resolving.change.md -->
* [#1048](https://github.com/stripe/stripe-php/pull/1048) Update PHPDocs <!-- .hark/changes/2020-11-17_ctrudeau_update-phpdocs.change.md -->

## <a id="7-62-0"></a>7.62.0 - 2020-11-09
* [#1041](https://github.com/stripe/stripe-php/pull/1041) Add missing constants on `Event` <!-- .hark/changes/2020-11-09_remi_add-missing-constants.change.md -->
* [#1038](https://github.com/stripe/stripe-php/pull/1038) Update PHPDocs <!-- .hark/changes/2020-11-09_remi_update-phpdocs.change.md -->

## <a id="7-61-0"></a>7.61.0 - 2020-10-20
* [#1030](https://github.com/stripe/stripe-php/pull/1030) Add support for `jp_rn` and `ru_kpp` as a `type` on `TaxId` <!-- .hark/changes/2020-10-20_remi_add-support-jprn.change.md -->

## <a id="7-60-0"></a>7.60.0 - 2020-10-15
* [#1027](https://github.com/stripe/stripe-php/pull/1027) Warn if opts are in params <!-- .hark/changes/2020-10-15_vcheung_warn-opts-params.change.md -->

## <a id="7-59-0"></a>7.59.0 - 2020-10-15

## <a id="7-58-0"></a>7.58.0 - 2020-10-14
* [#1026](https://github.com/stripe/stripe-php/pull/1026) Add support for the Payout Reverse API <!-- .hark/changes/2020-10-14_remi_add-support-payout.change.md -->

## <a id="7-57-0"></a>7.57.0 - 2020-09-29
* [#1020](https://github.com/stripe/stripe-php/pull/1020) Add support for the `SetupAttempt` resource and List API <!-- .hark/changes/2020-09-30_remi_add-support-setupattempt.change.md -->

## <a id="7-56-0"></a>7.56.0 - 2020-09-25
* [#1019](https://github.com/stripe/stripe-php/pull/1019) Update PHPDocs <!-- .hark/changes/2020-09-25_richardm_update-phpdocs.change.md -->

## <a id="7-55-0"></a>7.55.0 - 2020-09-24
* [#1018](https://github.com/stripe/stripe-php/pull/1018) Multiple API changes <!-- .hark/changes/2020-09-24_ctrudeau_multiple-api-changes.change.md -->
  * Updated PHPDocs
  * Added `TYPE_CONTRIBUTION` as a constant on `BalanceTransaction`

## <a id="7-54-0"></a>7.54.0 - 2020-09-23
* [#1017](https://github.com/stripe/stripe-php/pull/1017) Updated PHPDoc <!-- .hark/changes/2020-09-23_remi_updated-phpdoc.change.md -->

## <a id="7-53-1"></a>7.53.1 - 2020-09-22
* [#1015](https://github.com/stripe/stripe-php/pull/1015) Bugfix: don't error on systems with php_uname in disablefunctions with whitespace <!-- .hark/changes/2020-09-22_richardm_bugfix-don-t.change.md -->

## <a id="7-53-0"></a>7.53.0 - 2020-09-21

## <a id="7-52-0"></a>7.52.0 - 2020-09-08
* [#1010](https://github.com/stripe/stripe-php/pull/1010) Update PHPDocs <!-- .hark/changes/2020-09-08_remi_update-phpdocs.change.md -->

## <a id="7-51-0"></a>7.51.0 - 2020-09-02
* [#1003](https://github.com/stripe/stripe-php/pull/1003) Add trim to getSignatures to allow for leading whitespace. <!-- .hark/changes/2020-08-31_ianjabour_add-trim-getsignature.change.md -->
* [#1007](https://github.com/stripe/stripe-php/pull/1007) Multiple API changes <!-- .hark/changes/2020-09-02_remi_multiple-api-changes.change.md -->
  * Add support for the Issuing Dispute Submit API
  * Add constants for `payment_status` on Checkout `Session`

## <a id="7-50-0"></a>7.50.0 - 2020-08-28
This release changes the pinned API version to `2020-08-27`.

## <a id="7-49-0"></a>7.49.0 - 2020-08-19

## <a id="7-48-0"></a>7.48.0 - 2020-08-17
* [#996](https://github.com/stripe/stripe-php/pull/996) Fixing telemetry <!-- .hark/changes/2020-08-17_ctrudeau_fixing-telemetry.change.md -->

## <a id="7-47-0"></a>7.47.0 - 2020-08-13
* [#991](https://github.com/stripe/stripe-php/pull/991) Fix invalid return types in OAuthService <!-- .hark/changes/2020-08-11_richardm_fix-invalid-return.change.md -->
* [#994](https://github.com/stripe/stripe-php/pull/994) Nullable balance_transactions on issuing disputes <!-- .hark/changes/2020-08-13_richardm_nullable-balancetrans-issuing.change.md -->

## <a id="7-46-1"></a>7.46.1 - 2020-08-07
* [#990](https://github.com/stripe/stripe-php/pull/990) PHPdoc changes <!-- .hark/changes/2020-08-07_remi_phpdoc-changes.change.md -->

## <a id="7-46-0"></a>7.46.0 - 2020-08-05
* [#989](https://github.com/stripe/stripe-php/pull/989) Add support for the `PromotionCode` resource and APIs <!-- .hark/changes/2020-08-05_remi_add-support-promotioncod.change.md -->

## <a id="7-45-0"></a>7.45.0 - 2020-07-28
* [#981](https://github.com/stripe/stripe-php/pull/981) PHPdoc updates <!-- .hark/changes/2020-07-29_remi_phpdoc-updates.change.md -->

## <a id="7-44-0"></a>7.44.0 - 2020-07-20
* [#948](https://github.com/stripe/stripe-php/pull/948) Add `first()` and `last()` functions to `Collection` <!-- .hark/changes/2020-07-20_richardm_add-first-last.change.md -->

## <a id="7-43-0"></a>7.43.0 - 2020-07-17
* [#975](https://github.com/stripe/stripe-php/pull/975) Add support for `political_exposure` on `Person` <!-- .hark/changes/2020-07-17_remi_add-support-politicalexp.change.md -->

## <a id="7-42-0"></a>7.42.0 - 2020-07-15
* [#974](https://github.com/stripe/stripe-php/pull/974) Add new constants for `purpose` on `File` <!-- .hark/changes/2020-07-16_remi_add-new-constants.change.md -->

## <a id="7-41-1"></a>7.41.1 - 2020-07-15
* [#973](https://github.com/stripe/stripe-php/pull/973) Multiple PHPDoc fixes <!-- .hark/changes/2020-07-15_remi_multiple-phpdoc-fixes.change.md -->

## <a id="7-41-0"></a>7.41.0 - 2020-07-14
* [#971](https://github.com/stripe/stripe-php/pull/971) Adds enum values for `billing_address_collection` on Checkout `Session` <!-- .hark/changes/2020-07-14_cjavilla_adds-enum-values.change.md -->

## <a id="7-40-0"></a>7.40.0 - 2020-07-06
* [#964](https://github.com/stripe/stripe-php/pull/964) Add OAuthService <!-- .hark/changes/2020-07-06_richardm_add-oauthservice.change.md -->

## <a id="7-39-0"></a>7.39.0 - 2020-06-25
* [#960](https://github.com/stripe/stripe-php/pull/960) Add constants for `payment_behavior` on `Subscription` <!-- .hark/changes/2020-06-25_remi_add-constants-paymentbehav.change.md -->

## <a id="7-38-0"></a>7.38.0 - 2020-06-24
* [#959](https://github.com/stripe/stripe-php/pull/959) Add multiple constants missing for `Event` <!-- .hark/changes/2020-06-25_remi_add-multiple-constants.change.md -->

## <a id="7-37-2"></a>7.37.2 - 2020-06-23
* [#957](https://github.com/stripe/stripe-php/pull/957) Updated PHPDocs <!-- .hark/changes/2020-06-23_remi_updated-phpdocs.change.md -->

## <a id="7-37-1"></a>7.37.1 - 2020-06-11
* [#952](https://github.com/stripe/stripe-php/pull/952) Improve PHPDoc <!-- .hark/changes/2020-06-11_remi_improve-phpdoc.change.md -->

## <a id="7-37-0"></a>7.37.0 - 2020-06-09
* [#950](https://github.com/stripe/stripe-php/pull/950) Add support for `id_npwp` and `my_frp` as `type` on `TaxId` <!-- .hark/changes/2020-06-09_remi_add-support-idnpwp.change.md -->

## <a id="7-36-2"></a>7.36.2 - 2020-06-03
* [#946](https://github.com/stripe/stripe-php/pull/946) Update PHPDoc <!-- .hark/changes/2020-06-03_remi_update-phpdoc.change.md -->

## <a id="7-36-1"></a>7.36.1 - 2020-05-28
* [#942](https://github.com/stripe/stripe-php/pull/942) fix autopagination for service methods <!-- .hark/changes/2020-05-28_richardm_fix-autopaginati-service.change.md -->
* [#938](https://github.com/stripe/stripe-php/pull/938) Remove extra array_keys() call. <!-- .hark/changes/2020-05-28_richardm_remove-extra-arraykeys.change.md -->

## <a id="7-36-0"></a>7.36.0 - 2020-05-21
* [#937](https://github.com/stripe/stripe-php/pull/937) Add support for `ae_trn`, `cl_tin` and `sa_vat` as `type` on `TaxId` <!-- .hark/changes/2020-05-22_remi_add-support-aetrn.change.md -->

## <a id="7-35-0"></a>7.35.0 - 2020-05-20
* [#936](https://github.com/stripe/stripe-php/pull/936) Add `anticipation_repayment` as a `type` on `BalanceTransaction` <!-- .hark/changes/2020-05-20_remi_add-anticipation-type.change.md -->

## <a id="7-34-0"></a>7.34.0 - 2020-05-18
* [#934](https://github.com/stripe/stripe-php/pull/934) Add support for `issuing_dispute` as a `type` on `BalanceTransaction` <!-- .hark/changes/2020-05-19_remi_add-support-issuingdispu.change.md -->

## <a id="7-33-1"></a>7.33.1 - 2020-05-15
* [#933](https://github.com/stripe/stripe-php/pull/933) Services bugfix: convert nested null params to empty strings <!-- .hark/changes/2020-05-15_richardm_services-bugfix-convert.change.md -->

## <a id="7-33-0"></a>7.33.0 - 2020-05-14
* [#771](https://github.com/stripe/stripe-php/pull/771) Introduce client/services API. <!-- .hark/changes/2020-05-14_richardm_introduce-client-services.change.md -->

  The [migration guide](https://github.com/stripe/stripe-php/wiki/Migration-to-StripeClient-and-services-in-7.33.0) contains before & after examples of the backwards-compatible changes.

## <a id="7-32-1"></a>7.32.1 - 2020-05-13
* [#932](https://github.com/stripe/stripe-php/pull/932) Fix multiple PHPDoc <!-- .hark/changes/2020-05-13_remi_fix-multiple-phpdoc.change.md -->

## <a id="7-32-0"></a>7.32.0 - 2020-05-11
* [#931](https://github.com/stripe/stripe-php/pull/931) Add support for the `LineItem` resource and APIs <!-- .hark/changes/2020-05-12_remi_add-support-lineitem.change.md -->

## <a id="7-31-0"></a>7.31.0 - 2020-05-01
* [#927](https://github.com/stripe/stripe-php/pull/927) Add support for new tax IDs <!-- .hark/changes/2020-05-01_ob_add-support-new.change.md -->

## <a id="7-30-0"></a>7.30.0 - 2020-04-29
* [#924](https://github.com/stripe/stripe-php/pull/924) Add support for the `Price` resource and APIs <!-- .hark/changes/2020-04-29_remi_add-support-price.change.md -->

## <a id="7-29-0"></a>7.29.0 - 2020-04-22
* [#920](https://github.com/stripe/stripe-php/pull/920) Add support for the `Session` resource and APIs on the `BillingPortal` namespace <!-- .hark/changes/2020-04-22_remi_add-support-session.change.md -->

## <a id="7-28-1"></a>7.28.1 - 2020-04-10
* [#915](https://github.com/stripe/stripe-php/pull/915) Improve PHPdocs for many classes <!-- .hark/changes/2020-04-10_remi_improve-phpdocs-many.change.md -->

## <a id="7-28-0"></a>7.28.0 - 2020-04-03
* [#911](https://github.com/stripe/stripe-php/pull/911) Codegenerated PHPDoc for nested resources <!-- .hark/changes/2020-04-03_richardm_codegenerate-phpdoc-nested.change.md -->
* [#912](https://github.com/stripe/stripe-php/pull/912) Preserve backwards compatibility for typoed `TYPE_ADJUSTEMENT` enum. <!-- .hark/changes/2020-04-03_richardm_preserve-backwards-compatibilit.change.md -->
* [#902](https://github.com/stripe/stripe-php/pull/902) Update docstrings for nested resources <!-- .hark/changes/2020-04-03_richardm_update-docstrings-nested.change.md -->

## <a id="7-27-3"></a>7.27.3 - 2020-03-18
* [#899](https://github.com/stripe/stripe-php/pull/899) Convert keys to strings in `StripeObject::toArray()` <!-- .hark/changes/2020-03-18_ob_convert-keys-strings.change.md -->

## <a id="7-27-2"></a>7.27.2 - 2020-03-13
* [#894](https://github.com/stripe/stripe-php/pull/894) Multiple PHPDocs changes <!-- .hark/changes/2020-03-13_remi_multiple-phpdocs-changes.change.md -->

## <a id="7-27-1"></a>7.27.1 - 2020-03-03
* [#890](https://github.com/stripe/stripe-php/pull/890) Update PHPdoc <!-- .hark/changes/2020-03-04_remi_update-phpdoc.change.md -->

## <a id="7-27-0"></a>7.27.0 - 2020-02-28
* [#889](https://github.com/stripe/stripe-php/pull/889) Add new constants for `type` on `TaxId` <!-- .hark/changes/2020-02-28_remi_add-new-constants.change.md -->

## <a id="7-26-0"></a>7.26.0 - 2020-02-26
* [#883](https://github.com/stripe/stripe-php/pull/883) Add PHPDoc class descriptions <!-- .hark/changes/2020-02-24_ob_add-phpdoc-class.change.md -->
* [#886](https://github.com/stripe/stripe-php/pull/886) Add support for listing Checkout `Session` <!-- .hark/changes/2020-02-26_remi_add-support-listing.change.md -->

## <a id="7-25-0"></a>7.25.0 - 2020-02-14
* [#872](https://github.com/stripe/stripe-php/pull/872) Another batch of PHP-CS-Fixer rule updates <!-- .hark/changes/2020-02-12_ob_another-batch-php.change.md -->
* [#871](https://github.com/stripe/stripe-php/pull/871) Fix a few PHPDoc comments <!-- .hark/changes/2020-02-12_ob_fix-few-phpdoc.change.md -->
* [#870](https://github.com/stripe/stripe-php/pull/870) More PHP-CS-Fixer tweaks <!-- .hark/changes/2020-02-12_ob_more-php-cs.change.md -->
* [#873](https://github.com/stripe/stripe-php/pull/873) Add support for phpDocumentor in Makefile <!-- .hark/changes/2020-02-13_ob_add-support-phpdocumento.change.md -->
* [#874](https://github.com/stripe/stripe-php/pull/874) Enable php_unit_internal_class rule <!-- .hark/changes/2020-02-13_ob_enable-phpunitinter-rule.change.md -->
* [#875](https://github.com/stripe/stripe-php/pull/875) Last set of PHP-CS-Fixer updates <!-- .hark/changes/2020-02-13_ob_last-set-php.change.md -->
* [#879](https://github.com/stripe/stripe-php/pull/879) Make `\Stripe\Collection` implement `\Countable` <!-- .hark/changes/2020-02-14_ob_make-stripe-collection.change.md -->

## <a id="7-24-0"></a>7.24.0 - 2020-02-10
* [#862](https://github.com/stripe/stripe-php/pull/862) Better PHPDoc <!-- .hark/changes/2020-02-10_ob_better-phpdoc.change.md -->
* [#865](https://github.com/stripe/stripe-php/pull/865) Get closer to `@PhpCsFixer` standard ruleset <!-- .hark/changes/2020-02-10_ob_get-closer-phpcsfixer.change.md -->

## <a id="7-23-0"></a>7.23.0 - 2020-02-05
* [#850](https://github.com/stripe/stripe-php/pull/850) Yet more PHPDoc updates <!-- .hark/changes/2020-01-31_ob_yet-more-phpdoc.change.md -->
* [#854](https://github.com/stripe/stripe-php/pull/854) Upgrade PHPStan and fix settings <!-- .hark/changes/2020-02-01_ob_upgrade-phpstan-fix.change.md -->
* [#837](https://github.com/stripe/stripe-php/pull/837) Autogen diff <!-- .hark/changes/2020-02-03_richardm_autogen-diff.change.md -->
* [#855](https://github.com/stripe/stripe-php/pull/855) PHPDoc: `StripeObject` -> `ErrorObject` where appropriate <!-- .hark/changes/2020-02-03_richardm_phpdoc-stripeobject-errorobject.change.md -->
* [#857](https://github.com/stripe/stripe-php/pull/857) Update PHPDoc on nested resources <!-- .hark/changes/2020-02-04_ob_update-phpdoc-nested.change.md -->
* [#858](https://github.com/stripe/stripe-php/pull/858) Use `native_function_invocation` PHPStan rule <!-- .hark/changes/2020-02-04_ob_use-nativefuncti-phpstan.change.md -->
* [#860](https://github.com/stripe/stripe-php/pull/860) Add PHPDoc types for expandable fields <!-- .hark/changes/2020-02-06_ob_add-phpdoc-types.change.md -->

## <a id="7-22-0"></a>7.22.0 - 2020-01-31
* [#841](https://github.com/stripe/stripe-php/pull/841) More PHPDoc fixes <!-- .hark/changes/2020-01-29_ob_more-phpdoc-fixes.change.md -->
* [#843](https://github.com/stripe/stripe-php/pull/843) Even more PHPDoc fixes <!-- .hark/changes/2020-01-30_ob_even-more-phpdoc.change.md -->
* [#849](https://github.com/stripe/stripe-php/pull/849) Add new constants for `type` on `TaxId` <!-- .hark/changes/2020-01-31_remi_add-new-constants.change.md -->

## <a id="7-21-1"></a>7.21.1 - 2020-01-29
* [#840](https://github.com/stripe/stripe-php/pull/840) Update phpdocs across multiple resources. <!-- .hark/changes/2020-01-29_remi_update-phpdocs-across.change.md -->

## <a id="7-21-0"></a>7.21.0 - 2020-01-28
* [#839](https://github.com/stripe/stripe-php/pull/839) Add support for `TYPE_ES_CIF` on `TaxId` <!-- .hark/changes/2020-01-28_remi_add-support-typeescif.change.md -->

## <a id="7-20-0"></a>7.20.0 - 2020-01-23
* [#836](https://github.com/stripe/stripe-php/pull/836) Add new type values for `TaxId` <!-- .hark/changes/2020-01-23_remi_add-new-type.change.md -->

## <a id="7-19-1"></a>7.19.1 - 2020-01-14
* [#831](https://github.com/stripe/stripe-php/pull/831) Fix incorrect `UnexpectedValueException` instantiation <!-- .hark/changes/2020-01-14_ob_fix-incorrect-unexpectedva.change.md -->

## <a id="7-19-0"></a>7.19.0 - 2020-01-14
* [#830](https://github.com/stripe/stripe-php/pull/830) Add support for `CreditNoteLineItem` <!-- .hark/changes/2020-01-14_remi_add-support-creditnoteli.change.md -->

## <a id="7-18-0"></a>7.18.0 - 2020-01-13
* [#829](https://github.com/stripe/stripe-php/pull/829) Don't call php_uname function if disabled by php.ini <!-- .hark/changes/2020-01-13_richardm_don-t-call.change.md -->

## <a id="7-17-0"></a>7.17.0 - 2020-01-08
* [#821](https://github.com/stripe/stripe-php/pull/821) Improve PHPDoc types for `ApiErrorException.get/setJsonBody()` methods <!-- .hark/changes/2020-01-08_ob_improve-phpdoc-types.change.md -->

## <a id="7-16-0"></a>7.16.0 - 2020-01-06
* [#826](https://github.com/stripe/stripe-php/pull/826) Rename remaining `$options` to `$opts` <!-- .hark/changes/2020-01-07_ob_rename-remaining-options.change.md -->
* [#825](https://github.com/stripe/stripe-php/pull/825) Update PHPDoc <!-- .hark/changes/2020-01-07_ob_update-phpdoc.change.md -->

## <a id="7-15-0"></a>7.15.0 - 2020-01-06
* [#824](https://github.com/stripe/stripe-php/pull/824) Add constant `TYPE_SG_UEN` to `TaxId` <!-- .hark/changes/2020-01-06_remi_add-constant-typesguen.change.md -->

## <a id="7-14-2"></a>7.14.2 - 2019-12-04
* [#816](https://github.com/stripe/stripe-php/pull/816) Disable autoloader when checking for `Throwable` <!-- .hark/changes/2019-12-04_ob_disable-autoloader-checking.change.md -->

## <a id="7-14-1"></a>7.14.1 - 2019-11-26
* [#812](https://github.com/stripe/stripe-php/pull/812) Fix invalid PHPdoc on `Subscription` <!-- .hark/changes/2019-11-27_remi_fix-invalid-phpdoc.change.md -->

## <a id="7-14-0"></a>7.14.0 - 2019-11-26
* [#811](https://github.com/stripe/stripe-php/pull/811) Add support for `CreditNote` preview. <!-- .hark/changes/2019-11-26_remi_add-support-creditnote.change.md -->

## <a id="7-13-0"></a>7.13.0 - 2019-11-19
* [#808](https://github.com/stripe/stripe-php/pull/808) Add support for listing lines on an Invoice directly via `Invoice::allLines()` <!-- .hark/changes/2019-11-19_remi_add-support-listing.change.md -->

## <a id="7-12-0"></a>7.12.0 - 2019-11-08
* [#798](https://github.com/stripe/stripe-php/pull/798) The argument of `array_key_exists` cannot be `null` <!-- .hark/changes/2019-11-07_ob_argument-arraykeyexis-cannot.change.md -->
* [#803](https://github.com/stripe/stripe-php/pull/803) Removed unwanted got <!-- .hark/changes/2019-11-08_ob_removed-unwanted-got.change.md -->
* [#805](https://github.com/stripe/stripe-php/pull/805) Add Source::allSourceTransactions and SubscriptionItem::allUsageRecordSummaries <!-- .hark/changes/2019-11-09_rattrayalex_add-source-allsourcetra.change.md -->

## <a id="7-11-0"></a>7.11.0 - 2019-11-06
* [#797](https://github.com/stripe/stripe-php/pull/797) Add support for reverse pagination <!-- .hark/changes/2019-11-06_ob_add-support-reverse.change.md -->

## <a id="7-10-0"></a>7.10.0 - 2019-11-05
* [#795](https://github.com/stripe/stripe-php/pull/795) Add support for `Mandate` <!-- .hark/changes/2019-11-06_remi_add-support-mandate.change.md -->

## <a id="7-9-0"></a>7.9.0 - 2019-11-05
* [#794](https://github.com/stripe/stripe-php/pull/794) Add PHPDoc to `ApiResponse` <!-- .hark/changes/2019-11-05_ob_add-phpdoc-apiresponse.change.md -->
* [#792](https://github.com/stripe/stripe-php/pull/792) Use single quotes for `OBJECT_NAME` constants <!-- .hark/changes/2019-11-05_ob_use-single-quotes.change.md -->

## <a id="7-8-0"></a>7.8.0 - 2019-11-05
* [#787](https://github.com/stripe/stripe-php/pull/787) Use PHPStan in Travis CI <!-- .hark/changes/2019-10-30_ob_use-phpstan-travis.change.md -->
* [#788](https://github.com/stripe/stripe-php/pull/788) Early codegen fixes <!-- .hark/changes/2019-10-31_ob_early-codegen-fixes.change.md -->
* [#790](https://github.com/stripe/stripe-php/pull/790) Mark nullable fields in PHPDoc <!-- .hark/changes/2019-11-05_ob_mark-nullable-fields.change.md -->

## <a id="7-7-1"></a>7.7.1 - 2019-10-25
* [#780](https://github.com/stripe/stripe-php/pull/780) Contributor Convenant <!-- .hark/changes/2019-10-24_ob_contributor-convenant.change.md -->
* [#781](https://github.com/stripe/stripe-php/pull/781) Fix telemetry header <!-- .hark/changes/2019-10-25_ob_fix-telemetry-header.change.md -->

## <a id="7-7-0"></a>7.7.0 - 2019-10-23
* [#776](https://github.com/stripe/stripe-php/pull/776) Add `CAPABILITY_TRANSFERS` to `Account` <!-- .hark/changes/2019-10-23_remi_add-capabilitytr-account.change.md -->
* [#778](https://github.com/stripe/stripe-php/pull/778) Add support for `TYPE_MX_RFC` type on `TaxId` <!-- .hark/changes/2019-10-23_remi_add-support-typemxrfc.change.md -->

## <a id="7-6-0"></a>7.6.0 - 2019-10-22
* [#770](https://github.com/stripe/stripe-php/pull/770) Add missing constants for Customer's `TaxId` <!-- .hark/changes/2019-10-22_ob_add-missing-constants.change.md -->

## <a id="7-5-0"></a>7.5.0 - 2019-10-18
* [#768](https://github.com/stripe/stripe-php/pull/768) Redact API key in `RequestOptions` debug info <!-- .hark/changes/2019-10-18_ob_redact-api-key.change.md -->

## <a id="7-4-0"></a>7.4.0 - 2019-10-15
* [#764](https://github.com/stripe/stripe-php/pull/764) Add support for HTTP request monitoring callback <!-- .hark/changes/2019-10-16_ob_add-support-http.change.md -->

## <a id="7-3-1"></a>7.3.1 - 2019-10-07
* [#755](https://github.com/stripe/stripe-php/pull/755) Respect Stripe-Should-Retry and Retry-After headers <!-- .hark/changes/2019-10-07_rattrayalex_respect-stripe-should.change.md -->

## <a id="7-3-0"></a>7.3.0 - 2019-10-02
* [#749](https://github.com/stripe/stripe-php/pull/749) Call `toArray()` on objects only <!-- .hark/changes/2019-09-26_ob_call-toarray-objects.change.md -->
* [#752](https://github.com/stripe/stripe-php/pull/752) Add `payment_intent.canceled` and `setup_intent.canceled` events <!-- .hark/changes/2019-10-02_remi_add-paymentinten-canceled.change.md -->

## <a id="7-2-2"></a>7.2.2 - 2019-09-24
* [#746](https://github.com/stripe/stripe-php/pull/746) Add missing decline codes <!-- .hark/changes/2019-09-24_remi_add-missing-decline.change.md -->

## <a id="7-2-1"></a>7.2.1 - 2019-09-23
* [#744](https://github.com/stripe/stripe-php/pull/744) Added new PHPDoc <!-- .hark/changes/2019-09-23_remi_added-new-phpdoc.change.md -->

## <a id="7-2-0"></a>7.2.0 - 2019-09-17
* [#738](https://github.com/stripe/stripe-php/pull/738) Added missing constants for `SetupIntent` events <!-- .hark/changes/2019-09-17_remi_added-missing-constants.change.md -->

## <a id="7-1-1"></a>7.1.1 - 2019-09-16
* [#737](https://github.com/stripe/stripe-php/pull/737) Added new PHPDoc <!-- .hark/changes/2019-09-16_remi_added-new-phpdoc.change.md -->

## <a id="7-1-0"></a>7.1.0 - 2019-09-13
* [#736](https://github.com/stripe/stripe-php/pull/736) Make `CaseInsensitiveArray` countable and traversable <!-- .hark/changes/2019-09-13_ob_make-caseinsensit-countable.change.md -->

## <a id="7-0-2"></a>7.0.2 - 2019-09-06
* [#729](https://github.com/stripe/stripe-php/pull/729) Fix usage of `SignatureVerificationException` in PHPDoc blocks <!-- .hark/changes/2019-09-06_ob_fix-usage-signaturever.change.md -->

## <a id="7-0-1"></a>7.0.1 - 2019-09-05
* [#728](https://github.com/stripe/stripe-php/pull/728) Clean up Collection <!-- .hark/changes/2019-09-05_ob_clean-up-collection.change.md -->

## <a id="7-0-0"></a>7.0.0 - 2019-09-03
Major version release. The [migration guide](https://github.com/stripe/stripe-php/wiki/Migration-guide-for-v7) contains a detailed list of backwards-incompatible changes with upgrade instructions.

Pull requests included in this release (cf. [#552](https://github.com/stripe/stripe-php/pull/552)) (⚠️ = breaking changes):

* [#553](https://github.com/stripe/stripe-php/pull/553) Bump dependencies <!-- .hark/changes/2018-11-15_ob_bump-dependencies.change.md -->
* ⚠️ [#551](https://github.com/stripe/stripe-php/pull/551) Drop support for PHP 5.4 <!-- .hark/changes/2018-11-15_ob_drop-support-php.change.md -->
* ⚠️ [#554](https://github.com/stripe/stripe-php/pull/554) Drop support for PHP 5.5 <!-- .hark/changes/2018-11-15_ob_drop-support-php2.change.md -->
* [#555](https://github.com/stripe/stripe-php/pull/555) Remove `CURLFile` check <!-- .hark/changes/2018-11-15_ob_remove-curlfile-check.change.md -->
* ⚠️ [#557](https://github.com/stripe/stripe-php/pull/557) Remove `FileUpload` alias <!-- .hark/changes/2018-11-15_ob_remove-fileupload-alias.change.md -->
* [#556](https://github.com/stripe/stripe-php/pull/556) Update constant definitions for PHP >= 5.6 <!-- .hark/changes/2018-11-15_ob_update-constant-definitions.change.md -->
* [#570](https://github.com/stripe/stripe-php/pull/570) Remove `curl_reset` check <!-- .hark/changes/2018-12-11_ob_remove-curlreset-check.change.md -->
* [#643](https://github.com/stripe/stripe-php/pull/643) Use `\Stripe\<class>::class` constant instead of strings <!-- .hark/changes/2019-05-21_ob_use-stripe-class.change.md -->
* [#686](https://github.com/stripe/stripe-php/pull/686) Use `array_column` to flatten params <!-- .hark/changes/2019-08-02_ob_use-arraycolumn-flatten.change.md -->
* ⚠️ [#692](https://github.com/stripe/stripe-php/pull/692) Remove deprecated methods <!-- .hark/changes/2019-08-09_ob_remove-deprecated-methods.change.md -->
* ⚠️ [#696](https://github.com/stripe/stripe-php/pull/696) Remove `IssuerFraudRecord` <!-- .hark/changes/2019-08-16_ob_remove-issuerfraudr.change.md -->
* [#705](https://github.com/stripe/stripe-php/pull/705) Add `ErrorObject` to Stripe exceptions <!-- .hark/changes/2019-08-22_ob_add-errorobject-stripe.change.md -->
* [#700](https://github.com/stripe/stripe-php/pull/700) Fix remaining TODOs <!-- .hark/changes/2019-08-22_ob_fix-remaining-todos.change.md -->
* ⚠️ [#704](https://github.com/stripe/stripe-php/pull/704) Rename fake magic methods and rewrite array conversion <!-- .hark/changes/2019-08-22_ob_rename-fake-magic.change.md -->
* [#706](https://github.com/stripe/stripe-php/pull/706) Start using PHP CS Fixer <!-- .hark/changes/2019-08-22_ob_start-using-php.change.md -->
* [#559](https://github.com/stripe/stripe-php/pull/559) Update constructors of Stripe exception classes <!-- .hark/changes/2019-08-22_ob_update-constructors-stripe.change.md -->
* [#703](https://github.com/stripe/stripe-php/pull/703) Use yield for autopagination <!-- .hark/changes/2019-08-22_ob_use-yield-autopaginati.change.md -->
* [#708](https://github.com/stripe/stripe-php/pull/708) Update error messages for nested resource operations <!-- .hark/changes/2019-08-23_ob_update-error-messages.change.md -->
* [#707](https://github.com/stripe/stripe-php/pull/707) Upgrade retry logic <!-- .hark/changes/2019-08-23_ob_upgrade-retry-logic.change.md -->
* ⚠️ [#715](https://github.com/stripe/stripe-php/pull/715) `Collection` improvements / fixes <!-- .hark/changes/2019-08-27_ob_collection-improvements-fixes.change.md -->
* ⚠️ [#709](https://github.com/stripe/stripe-php/pull/709) Modernize exceptions <!-- .hark/changes/2019-08-27_ob_modernize-exceptions.change.md -->
* [#716](https://github.com/stripe/stripe-php/pull/716) Add constants for error codes <!-- .hark/changes/2019-08-28_ob_add-constants-error.change.md -->
* [#718](https://github.com/stripe/stripe-php/pull/718) Retry requests on a 429 that's a lock timeout <!-- .hark/changes/2019-08-28_ob_retry-requests-429.change.md -->
* [#717](https://github.com/stripe/stripe-php/pull/717) Update certificate bundle <!-- .hark/changes/2019-08-28_ob_update-certificate-bundle.change.md -->
* [#719](https://github.com/stripe/stripe-php/pull/719) Fix `toArray()` calls <!-- .hark/changes/2019-08-29_ob_fix-toarray-calls.change.md -->
* [#725](https://github.com/stripe/stripe-php/pull/725) Couple of fixes for PHP 7.4 <!-- .hark/changes/2019-08-30_ob_couple-fixes-php.change.md -->

## <a id="6-43-1"></a>6.43.1 - 2019-08-29
* [#701](https://github.com/stripe/stripe-php/pull/701) Start testing PHP 7.3 <!-- .hark/changes/2019-08-22_ob_start-testing-php.change.md -->
* [#712](https://github.com/stripe/stripe-php/pull/712) Fix comment <!-- .hark/changes/2019-08-26_ob_fix-comment.change.md -->
* [#713](https://github.com/stripe/stripe-php/pull/713) Add typehint to `ApiResponse` <!-- .hark/changes/2019-08-27_ob_add-typehint-apiresponse.change.md -->
* [#714](https://github.com/stripe/stripe-php/pull/714) Add `pending_setup_intent` property in `Subscription` <!-- .hark/changes/2019-08-28_ob_add-pendingsetup-property.change.md -->
* [#722](https://github.com/stripe/stripe-php/pull/722) Make `LoggerInterface::error` compatible with its PSR-3 counterpart <!-- .hark/changes/2019-08-29_ob_make-loggerinterf-error.change.md -->

## <a id="6-43-0"></a>6.43.0 - 2019-08-09
* [#694](https://github.com/stripe/stripe-php/pull/694) Add `SubscriptionItem::createUsageRecord` method <!-- .hark/changes/2019-08-09_ob_add-subscription-createusager.change.md -->

## <a id="6-42-0"></a>6.42.0 - 2019-08-09
* [#688](https://github.com/stripe/stripe-php/pull/688) Remove `SubscriptionScheduleRevision` <!-- .hark/changes/2019-08-09_ob_remove-subscription.change.md -->
  -   Note that this is technically a breaking change, however we've chosen to release it as a minor version in light of the fact that this resource and its API methods were virtually unused.

## <a id="6-41-0"></a>6.41.0 - 2019-07-31
* [#683](https://github.com/stripe/stripe-php/pull/683) Move the List Balance History API to `/v1/balance_transactions` <!-- .hark/changes/2019-08-01_remi_move-list-balance.change.md -->

## <a id="6-40-0"></a>6.40.0 - 2019-06-27
* [#675](https://github.com/stripe/stripe-php/pull/675) Add support for `SetupIntent` resource and APIs <!-- .hark/changes/2019-06-27_remi_add-support-setupintent.change.md -->

## <a id="6-39-2"></a>6.39.2 - 2019-06-26
* [#676](https://github.com/stripe/stripe-php/pull/676) Fix exception message in `CustomerBalanceTransaction::update()` <!-- .hark/changes/2019-06-26_ob_fix-exception-message.change.md -->

## <a id="6-39-1"></a>6.39.1 - 2019-06-25
* [#674](https://github.com/stripe/stripe-php/pull/674) Add new constants for `collection_method` on `Invoice` <!-- .hark/changes/2019-06-25_remi_add-new-constants.change.md -->

## <a id="6-39-0"></a>6.39.0 - 2019-06-24
* [#673](https://github.com/stripe/stripe-php/pull/673) Enable request latency telemetry by default <!-- .hark/changes/2019-06-25_ob_enable-request-latency.change.md -->

## <a id="6-38-0"></a>6.38.0 - 2019-06-17
* [#649](https://github.com/stripe/stripe-php/pull/649) Add support for `CustomerBalanceTransaction` resource and APIs <!-- .hark/changes/2019-06-18_ob_add-support-customerbala.change.md -->

## <a id="6-37-2"></a>6.37.2 - 2019-06-17
* [#672](https://github.com/stripe/stripe-php/pull/672) Add constants for `submit_type` on Checkout `Session` <!-- .hark/changes/2019-06-17_remi_add-constants-submittype.change.md -->
* [#671](https://github.com/stripe/stripe-php/pull/671) Add new PHPDoc <!-- .hark/changes/2019-06-17_remi_add-new-phpdoc.change.md -->

## <a id="6-37-1"></a>6.37.1 - 2019-06-14
* [#670](https://github.com/stripe/stripe-php/pull/670) Add new PHPDoc <!-- .hark/changes/2019-06-14_remi_add-new-phpdoc.change.md -->

## <a id="6-37-0"></a>6.37.0 - 2019-05-23
* [#663](https://github.com/stripe/stripe-php/pull/663) Add support for `radar.early_fraud_warning` resource <!-- .hark/changes/2019-05-23_ob_add-support-radar.change.md -->

## <a id="6-36-0"></a>6.36.0 - 2019-05-22
* [#662](https://github.com/stripe/stripe-php/pull/662) Add constants for BalanceTransaction types <!-- .hark/changes/2019-05-22_ob_add-constants-balancetrans.change.md -->
* [#661](https://github.com/stripe/stripe-php/pull/661) Add constants for new TaxId types <!-- .hark/changes/2019-05-22_ob_add-constants-new.change.md -->

## <a id="6-35-2"></a>6.35.2 - 2019-05-20
* [#655](https://github.com/stripe/stripe-php/pull/655) Add constants for payment intent statuses <!-- .hark/changes/2019-05-21_ob_add-constants-payment.change.md -->
* [#659](https://github.com/stripe/stripe-php/pull/659) Fix PHPDoc for various nested Account actions <!-- .hark/changes/2019-05-21_ob_fix-phpdoc-various.change.md -->
* [#660](https://github.com/stripe/stripe-php/pull/660) Fix various PHPDoc <!-- .hark/changes/2019-05-21_ob_fix-various-phpdoc.change.md -->

## <a id="6-35-1"></a>6.35.1 - 2019-05-20
* [#658](https://github.com/stripe/stripe-php/pull/658) Use absolute value when checking timestamp tolerance <!-- .hark/changes/2019-05-20_ob_use-absolute-value.change.md -->

## <a id="6-35-0"></a>6.35.0 - 2019-05-14
* [#651](https://github.com/stripe/stripe-php/pull/651) Add support for the Capability resource and APIs <!-- .hark/changes/2019-05-14_ob_add-support-capability.change.md -->

## <a id="6-34-6"></a>6.34.6 - 2019-05-13
* [#654](https://github.com/stripe/stripe-php/pull/654) Fix typo in definition of `Event::PAYMENT_METHOD_ATTACHED` constant <!-- .hark/changes/2019-05-13_brandur_fix-typo-definition.change.md -->

## <a id="6-34-5"></a>6.34.5 - 2019-05-06
* [#647](https://github.com/stripe/stripe-php/pull/647) Set the return type to static for more operations <!-- .hark/changes/2019-05-07_ob_set-return-type.change.md -->

## <a id="6-34-4"></a>6.34.4 - 2019-05-06
* [#650](https://github.com/stripe/stripe-php/pull/650) Add missing constants for Event types <!-- .hark/changes/2019-05-06_remi_add-missing-constants.change.md -->

## <a id="6-34-3"></a>6.34.3 - 2019-05-01
* [#645](https://github.com/stripe/stripe-php/pull/645) Fix constant for `payment_intent.payment_failed` <!-- .hark/changes/2019-05-01_ob_fix-constant-paymentinten.change.md -->
* [#644](https://github.com/stripe/stripe-php/pull/644) Update return type to `static` to improve static analysis <!-- .hark/changes/2019-05-01_ob_update-return-type.change.md -->

## <a id="6-34-2"></a>6.34.2 - 2019-04-26
* [#642](https://github.com/stripe/stripe-php/pull/642) Fix an issue where existing idempotency keys would be overwritten when using automatic retries <!-- .hark/changes/2019-04-26_ob_fix-issue-where.change.md -->

## <a id="6-34-1"></a>6.34.1 - 2019-04-25
* [#640](https://github.com/stripe/stripe-php/pull/640) Add missing phpdocs <!-- .hark/changes/2019-04-26_remi_add-missing-phpdocs.change.md -->

## <a id="6-34-0"></a>6.34.0 - 2019-04-24
* [#626](https://github.com/stripe/stripe-php/pull/626) Add support for the `TaxRate` resource and APIs <!-- .hark/changes/2019-04-24_remi_add-support-taxrate.change.md -->
* [#639](https://github.com/stripe/stripe-php/pull/639) Fix multiple phpdoc issues <!-- .hark/changes/2019-04-24_remi_fix-multiple-phpdoc.change.md -->

## <a id="6-33-0"></a>6.33.0 - 2019-04-22
* [#630](https://github.com/stripe/stripe-php/pull/630) Add support for the `TaxId` resource and APIs <!-- .hark/changes/2019-04-22_remi_add-support-taxid.change.md -->

## <a id="6-32-1"></a>6.32.1 - 2019-04-19
* [#636](https://github.com/stripe/stripe-php/pull/636) Correct type of `$personId` in PHPDoc <!-- .hark/changes/2019-04-19_brandur_correct-type-personid.change.md -->

## <a id="6-32-0"></a>6.32.0 - 2019-04-18
* [#621](https://github.com/stripe/stripe-php/pull/621) Add support for `CreditNote` <!-- .hark/changes/2019-04-18_remi_add-support-creditnote.change.md -->

## <a id="6-31-5"></a>6.31.5 - 2019-04-12
* [#628](https://github.com/stripe/stripe-php/pull/628) Add constants for `person.*` event types <!-- .hark/changes/2019-04-12_ob_add-constants-person.change.md -->
* [#628](https://github.com/stripe/stripe-php/pull/628) Add missing constants for `Account` and `Person` <!-- .hark/changes/2019-04-12_ob_add-missing-constants.change.md -->

## <a id="6-31-4"></a>6.31.4 - 2019-04-05
* [#624](https://github.com/stripe/stripe-php/pull/624) Fix encoding of nested parameters in multipart requests <!-- .hark/changes/2019-04-05_ob_fix-encoding-nested.change.md -->

## <a id="6-31-3"></a>6.31.3 - 2019-04-02
* [#623](https://github.com/stripe/stripe-php/pull/623) Only use HTTP/2 with curl >= 7.60.0 <!-- .hark/changes/2019-04-02_ob_only-use-http.change.md -->

## <a id="6-31-2"></a>6.31.2 - 2019-03-25
* [#619](https://github.com/stripe/stripe-php/pull/619) Fix PHPDoc return types for list methods for nested resources <!-- .hark/changes/2019-03-25_ob_fix-phpdoc-return.change.md -->

## <a id="6-31-1"></a>6.31.1 - 2019-03-22
* [#612](https://github.com/stripe/stripe-php/pull/612) Add a lot of constants <!-- .hark/changes/2019-03-22_ob_add-lot-constants.change.md -->
* [#614](https://github.com/stripe/stripe-php/pull/614) Add missing subscription status constants <!-- .hark/changes/2019-03-22_ob_add-missing-subscription.change.md -->

## <a id="6-31-0"></a>6.31.0 - 2019-03-18
* [#611](https://github.com/stripe/stripe-php/pull/611) Add support for deleting a Terminal `Location` and `Reader` <!-- .hark/changes/2019-03-18_remi_add-support-deleting.change.md -->
* [#600](https://github.com/stripe/stripe-php/pull/600) Add support for the `PaymentMethod` resource and APIs <!-- .hark/changes/2019-03-18_remi_add-support-paymentmetho.change.md -->
* [#606](https://github.com/stripe/stripe-php/pull/606) Add support for retrieving a Checkout `Session` <!-- .hark/changes/2019-03-18_remi_add-support-retrieving.change.md -->

## <a id="6-30-5"></a>6.30.5 - 2019-03-11
* [#607](https://github.com/stripe/stripe-php/pull/607) Correctly handle case where a metadata key is called `metadata` <!-- .hark/changes/2019-03-11_ob_correctly-handle-case.change.md -->

## <a id="6-30-4"></a>6.30.4 - 2019-02-27
* [#602](https://github.com/stripe/stripe-php/pull/602) Add `subscription_schedule` to `Subscription` for PHPDoc. <!-- .hark/changes/2019-02-27_remi_add-subscription-subscription.change.md -->

## <a id="6-30-3"></a>6.30.3 - 2019-02-26
* [#603](https://github.com/stripe/stripe-php/pull/603) Improve PHPDoc on the `Source` object to cover all types of Sources currently supported. <!-- .hark/changes/2019-02-26_remi_improve-phpdoc-source.change.md -->

## <a id="6-30-2"></a>6.30.2 - 2019-02-25
* [#601](https://github.com/stripe/stripe-php/pull/601) Fix PHPDoc across multiple resources and add support for new events. <!-- .hark/changes/2019-02-25_remi_fix-phpdoc-across.change.md -->

## <a id="6-30-1"></a>6.30.1 - 2019-02-16
* [#599](https://github.com/stripe/stripe-php/pull/599) Fix PHPDoc for `SubscriptionSchedule` and `SubscriptionScheduleRevision` <!-- .hark/changes/2019-02-16_remi_fix-phpdoc-subscription.change.md -->

## <a id="6-30-0"></a>6.30.0 - 2019-02-12
* [#590](https://github.com/stripe/stripe-php/pull/590) Add support for `SubscriptionSchedule` and `SubscriptionScheduleRevision` <!-- .hark/changes/2019-02-12_remi_add-support-subscription.change.md -->

## <a id="6-29-3"></a>6.29.3 - 2019-01-31
* [#592](https://github.com/stripe/stripe-php/pull/592) Some more PHPDoc fixes <!-- .hark/changes/2019-01-31_brandur_some-more-phpdoc.change.md -->

## <a id="6-29-2"></a>6.29.2 - 2019-01-31
* [#591](https://github.com/stripe/stripe-php/pull/591) Fix PHPDoc for nested resources <!-- .hark/changes/2019-01-31_brandur_fix-phpdoc-nested.change.md -->

## <a id="6-29-1"></a>6.29.1 - 2019-01-25
* [#586](https://github.com/stripe/stripe-php/pull/586) Don't overwrite `CURLOPT_HTTP_VERSION` option <!-- .hark/changes/2019-01-25_ob_don-t-overwrite.change.md -->
* [#566](https://github.com/stripe/stripe-php/pull/566) Fix dangling message contents <!-- .hark/changes/2019-01-25_ob_fix-dangling-message.change.md -->

## <a id="6-29-0"></a>6.29.0 - 2019-01-23
* [#579](https://github.com/stripe/stripe-php/pull/579) Rename `CheckoutSession` to `Session` and move it under the `Checkout` namespace. This is a breaking change, but we've reached out to affected merchants and all new merchants would use the new approach. <!-- .hark/changes/2019-01-23_remi_rename-checkoutsess-session.change.md -->

## <a id="6-28-1"></a>6.28.1 - 2019-01-21
* [#580](https://github.com/stripe/stripe-php/pull/580) Properly serialize `individual` on `Account` objects <!-- .hark/changes/2019-01-21_ob_properly-serialize-individual.change.md -->

## <a id="6-28-0"></a>6.28.0 - 2019-01-03
* [#576](https://github.com/stripe/stripe-php/pull/576) Add support for iterating directly over `Collection` instances <!-- .hark/changes/2019-01-03_ob_add-support-iterating.change.md -->

## <a id="6-27-0"></a>6.27.0 - 2018-12-21
* [#571](https://github.com/stripe/stripe-php/pull/571) Add support for the `CheckoutSession` resource <!-- .hark/changes/2018-12-21_remi_add-support-checkoutsess.change.md -->

## <a id="6-26-0"></a>6.26.0 - 2018-12-11
* [#568](https://github.com/stripe/stripe-php/pull/568) Enable persistent connections <!-- .hark/changes/2018-12-11_ob_enable-persistent-connections.change.md -->

## <a id="6-25-0"></a>6.25.0 - 2018-12-10
* [#567](https://github.com/stripe/stripe-php/pull/567) Add support for account links <!-- .hark/changes/2018-12-11_ob_add-support-account.change.md -->

## <a id="6-24-0"></a>6.24.0 - 2018-11-28
* [#564](https://github.com/stripe/stripe-php/pull/564) Add event name constants for subscription schedule aborted/expiring <!-- .hark/changes/2018-11-28_brandur_add-event-name.change.md -->
* [#562](https://github.com/stripe/stripe-php/pull/562) Add support for the Review resource <!-- .hark/changes/2018-11-28_remi_add-support-review.change.md -->

## <a id="6-23-0"></a>6.23.0 - 2018-11-27
* [#542](https://github.com/stripe/stripe-php/pull/542) Add support for `ValueList` and `ValueListItem` for Radar <!-- .hark/changes/2018-11-27_remi_add-support-valuelist.change.md -->

## <a id="6-22-1"></a>6.22.1 - 2018-11-20
* [#561](https://github.com/stripe/stripe-php/pull/561) Add cast and some docs to telemetry introduced in 6.22.0/549 <!-- .hark/changes/2018-11-20_brandur_add-cast-some.change.md -->

## <a id="6-22-0"></a>6.22.0 - 2018-11-15
* [#549](https://github.com/stripe/stripe-php/pull/549) Add support for client telemetry <!-- .hark/changes/2018-11-15_brandur_add-support-client.change.md -->

## <a id="6-21-1"></a>6.21.1 - 2018-11-12
* [#548](https://github.com/stripe/stripe-php/pull/548) Don't mutate `Exception` class properties from `OAuthBase` error <!-- .hark/changes/2018-11-12_brandur_don-t-mutate.change.md -->

## <a id="6-21-0"></a>6.21.0 - 2018-11-08
* [#537](https://github.com/stripe/stripe-php/pull/537) Add new API endpoints for the `Invoice` resource. <!-- .hark/changes/2018-11-09_remi_add-new-api.change.md -->

## <a id="6-20-1"></a>6.20.1 - 2018-11-07
* [#546](https://github.com/stripe/stripe-php/pull/546) Drop files from the Composer package that aren't needed in the release <!-- .hark/changes/2018-11-07_brandur_drop-files-composer.change.md -->

## <a id="6-20-0"></a>6.20.0 - 2018-10-30
* [#536](https://github.com/stripe/stripe-php/pull/536) Add support for the `Person` resource <!-- .hark/changes/2018-10-30_remi_add-support-person.change.md -->
* [#541](https://github.com/stripe/stripe-php/pull/541) Add support for the `WebhookEndpoint` resource <!-- .hark/changes/2018-10-30_remi_add-support-webhookendpo.change.md -->

## <a id="6-19-5"></a>6.19.5 - 2018-10-17
* [#539](https://github.com/stripe/stripe-php/pull/539) Fix methods on `\Stripe\PaymentIntent` to properly pass arguments to the API. <!-- .hark/changes/2018-10-17_remi_fix-methods-stripe.change.md -->

## <a id="6-19-4"></a>6.19.4 - 2018-10-11
* [#534](https://github.com/stripe/stripe-php/pull/534) Fix PSR-4 autoloading for `\Stripe\FileUpload` class alias <!-- .hark/changes/2018-10-11_ob_fix-psr-4.change.md -->

## <a id="6-19-3"></a>6.19.3 - 2018-10-09
* [#530](https://github.com/stripe/stripe-php/pull/530) Add constants for `flow` (`FLOW_*`), `status` (`STATUS_*`) and `usage` (`USAGE_*`) on `\Stripe\Source` <!-- .hark/changes/2018-10-09_ob_add-constants-flow.change.md -->

## <a id="6-19-2"></a>6.19.2 - 2018-10-08
* [#531](https://github.com/stripe/stripe-php/pull/531) Store HTTP response headers in case-insensitive array <!-- .hark/changes/2018-10-08_ob_store-http-response.change.md -->

## <a id="6-19-1"></a>6.19.1 - 2018-09-25
* [#526](https://github.com/stripe/stripe-php/pull/526) Ignore null values in request parameters <!-- .hark/changes/2018-09-25_ob_ignore-null-values.change.md -->

## <a id="6-19-0"></a>6.19.0 - 2018-09-24
* [#523](https://github.com/stripe/stripe-php/pull/523) Add support for Stripe Terminal <!-- .hark/changes/2018-09-24_brandur_add-support-stripe.change.md -->

## <a id="6-18-0"></a>6.18.0 - 2018-09-24
* [#520](https://github.com/stripe/stripe-php/pull/520) Rename `\Stripe\FileUpload` to `\Stripe\File` <!-- .hark/changes/2018-09-24_ob_rename-stripe-fileupload.change.md -->

## <a id="6-17-2"></a>6.17.2 - 2018-09-18
* [#522](https://github.com/stripe/stripe-php/pull/522) Fix warning when adding a new additional owner to an existing array <!-- .hark/changes/2018-09-18_ob_fix-warning-adding.change.md -->

## <a id="6-17-1"></a>6.17.1 - 2018-09-14
* [#517](https://github.com/stripe/stripe-php/pull/517) Integer-index encode all sequential arrays <!-- .hark/changes/2018-09-14_ob_integer-index-encode.change.md -->

## <a id="6-17-0"></a>6.17.0 - 2018-09-05
* [#514](https://github.com/stripe/stripe-php/pull/514) Add support for reporting resources <!-- .hark/changes/2018-09-05_brandur_add-support-reporting.change.md -->

## <a id="6-16-0"></a>6.16.0 - 2018-08-23
* [#509](https://github.com/stripe/stripe-php/pull/509) Add support for usage record summaries <!-- .hark/changes/2018-08-23_ob_add-support-usage.change.md -->

## <a id="6-15-0"></a>6.15.0 - 2018-08-03
* [#504](https://github.com/stripe/stripe-php/pull/504) Add cancel support for topups <!-- .hark/changes/2018-08-03_ob_add-cancel-support.change.md -->

## <a id="6-14-0"></a>6.14.0 - 2018-08-02
* [#505](https://github.com/stripe/stripe-php/pull/505) Add support for file links <!-- .hark/changes/2018-08-02_brandur_add-support-file.change.md -->

## <a id="6-13-0"></a>6.13.0 - 2018-07-31
* [#502](https://github.com/stripe/stripe-php/pull/502) Add `isDeleted()` method to `\Stripe\StripeObject` <!-- .hark/changes/2018-07-31_ob_add-isdeleted-method.change.md -->

## <a id="6-12-0"></a>6.12.0 - 2018-07-28
* [#501](https://github.com/stripe/stripe-php/pull/501) Add support for scheduled query runs (`\Stripe\Sigma\ScheduledQueryRun`) for Sigma <!-- .hark/changes/2018-07-28_ob_add-support-scheduled.change.md -->

## <a id="6-11-0"></a>6.11.0 - 2018-07-26
* [#500](https://github.com/stripe/stripe-php/pull/500) Add support for Stripe Issuing <!-- .hark/changes/2018-07-26_ob_add-support-stripe.change.md -->

## <a id="6-10-4"></a>6.10.4 - 2018-07-19
* [#498](https://github.com/stripe/stripe-php/pull/498) Internal improvements to the `\Stripe\ApiResource.classUrl()` method <!-- .hark/changes/2018-07-19_ob_internal-improvements-stripe.change.md -->

## <a id="6-10-3"></a>6.10.3 - 2018-07-16
* [#497](https://github.com/stripe/stripe-php/pull/497) Use HTTP/2 only for HTTPS requests <!-- .hark/changes/2018-07-16_ob_use-http-2.change.md -->

## <a id="6-10-2"></a>6.10.2 - 2018-07-11
* [#494](https://github.com/stripe/stripe-php/pull/494) Enable HTTP/2 support <!-- .hark/changes/2018-07-11_ob_enable-http-2.change.md -->

## <a id="6-10-1"></a>6.10.1 - 2018-07-10
* [#493](https://github.com/stripe/stripe-php/pull/493) Add PHPDoc for `auto_advance` on `\Stripe\Invoice` <!-- .hark/changes/2018-07-10_ob_add-phpdoc-autoadvance.change.md -->

## <a id="6-10-0"></a>6.10.0 - 2018-06-28
* [#488](https://github.com/stripe/stripe-php/pull/488) Add support for `$appPartnerId` to `Stripe::setAppInfo()` <!-- .hark/changes/2018-06-28_ob_add-support-apppartnerid.change.md -->

## <a id="6-9-0"></a>6.9.0 - 2018-06-28
* [#487](https://github.com/stripe/stripe-php/pull/487) Add support for payment intents <!-- .hark/changes/2018-06-28_ob_add-support-payment.change.md -->

## <a id="6-8-2"></a>6.8.2 - 2018-06-24
* [#486](https://github.com/stripe/stripe-php/pull/486) Make `Account.deauthorize()` return the `StripeObject` from the API <!-- .hark/changes/2018-06-24_ob_make-account-deauthorize.change.md -->

## <a id="6-8-1"></a>6.8.1 - 2018-06-13
* [#472](https://github.com/stripe/stripe-php/pull/472) Added phpDoc for `ApiRequestor` and others, especially regarding thrown errors <!-- .hark/changes/2018-06-13_brandur_added-phpdoc-apirequestor.change.md -->

## <a id="6-8-0"></a>6.8.0 - 2018-06-13
* [#481](https://github.com/stripe/stripe-php/pull/481) Add new `\Stripe\Discount` and `\Stripe\OrderItem` classes, add more PHPDoc describing object attributes <!-- .hark/changes/2018-06-13_ob_add-new-stripe.change.md -->

## <a id="6-7-4"></a>6.7.4 - 2018-05-29
* [#480](https://github.com/stripe/stripe-php/pull/480) PHPDoc changes for API version 2018-05-21 and the addition of the new `CHARGE_EXPIRED` event type <!-- .hark/changes/2018-05-30_brandur_phpdoc-changes-api.change.md -->

## <a id="6-7-3"></a>6.7.3 - 2018-05-28
* [#479](https://github.com/stripe/stripe-php/pull/479) Fix unnecessary traits on `\Stripe\InvoiceLineItem` <!-- .hark/changes/2018-05-28_ob_fix-unnecessary-traits.change.md -->

## <a id="6-7-2"></a>6.7.2 - 2018-05-28
* [#471](https://github.com/stripe/stripe-php/pull/471) Add `OBJECT_NAME` constant to all API resource classes, add `\Stripe\InvoiceLineItem` class <!-- .hark/changes/2018-05-28_ob_add-objectname-constant.change.md -->

## <a id="6-7-1"></a>6.7.1 - 2018-05-13
* [#468](https://github.com/stripe/stripe-php/pull/468) Update fields in PHP docs for accuracy <!-- .hark/changes/2018-05-14_brandur_update-fields-php.change.md -->

## <a id="6-7-0"></a>6.7.0 - 2018-05-09
* [#466](https://github.com/stripe/stripe-php/pull/466) Add support for issuer fraud records <!-- .hark/changes/2018-05-09_brandur_add-support-issuer.change.md -->

## <a id="6-6-0"></a>6.6.0 - 2018-04-11
* [#460](https://github.com/stripe/stripe-php/pull/460) Add support for flexible billing primitives <!-- .hark/changes/2018-04-11_brandur_add-support-flexible.change.md -->

## <a id="6-5-0"></a>6.5.0 - 2018-04-05
* [#461](https://github.com/stripe/stripe-php/pull/461) Don't zero keys on non-`metadata` subobjects <!-- .hark/changes/2018-04-05_ob_don-t-zero.change.md -->

## <a id="6-4-2"></a>6.4.2 - 2018-03-17
* [#458](https://github.com/stripe/stripe-php/pull/458) Add PHPDoc for `account` on `\Stripe\Event` <!-- .hark/changes/2018-03-17_ob_add-phpdoc-account.change.md -->

## <a id="6-4-1"></a>6.4.1 - 2018-03-02
* [#455](https://github.com/stripe/stripe-php/pull/455) Fix namespaces in PHPDoc <!-- .hark/changes/2018-03-02_ob_fix-namespaces-phpdoc.change.md -->
* [#456](https://github.com/stripe/stripe-php/pull/456) Fix namespaces for some exceptions <!-- .hark/changes/2018-03-02_ob_fix-namespaces-some.change.md -->

## <a id="6-4-0"></a>6.4.0 - 2018-02-28
* [#453](https://github.com/stripe/stripe-php/pull/453) Add constants for `reason` (`REASON_*`) and `status` (`STATUS_*`) on `\Stripe\Dispute` <!-- .hark/changes/2018-02-28_brandur_add-constants-reason.change.md -->

## <a id="6-3-2"></a>6.3.2 - 2018-02-27
* [#452](https://github.com/stripe/stripe-php/pull/452) Add PHPDoc for `amount_paid` and `amount_remaining` on `\Stripe\Invoice` <!-- .hark/changes/2018-02-28_brandur_add-phpdoc-amountpaid.change.md -->

## <a id="6-3-1"></a>6.3.1 - 2018-02-26
* [#443](https://github.com/stripe/stripe-php/pull/443) Add event types as constants to `\Stripe\Event` class <!-- .hark/changes/2018-02-26_ob_add-event-types.change.md -->

## <a id="6-3-0"></a>6.3.0 - 2018-02-23
* [#450](https://github.com/stripe/stripe-php/pull/450) Add support for `code` attribute on all Stripe exceptions <!-- .hark/changes/2018-02-23_ob_add-support-code.change.md -->

## <a id="6-2-0"></a>6.2.0 - 2018-02-21
* [#442](https://github.com/stripe/stripe-php/pull/442) Fix PHPDoc for `\Stripe\Error\SignatureVerification` <!-- .hark/changes/2018-02-16_brandur_fix-phpdoc-stripe.change.md -->
* [#440](https://github.com/stripe/stripe-php/pull/440) Add support for topups <!-- .hark/changes/2018-02-21_brandur_add-support-topups.change.md -->

## <a id="6-1-0"></a>6.1.0 - 2018-02-12
* [#435](https://github.com/stripe/stripe-php/pull/435) Fix header persistence on `Collection` objects <!-- .hark/changes/2018-02-12_ob_fix-header-persistence.change.md -->
* [#436](https://github.com/stripe/stripe-php/pull/436) Introduce new `Idempotency` error class <!-- .hark/changes/2018-02-12_ob_introduce-new-idempotency.change.md -->

## <a id="6-0-0"></a>6.0.0 - 2018-02-07
Major version release. List of backwards incompatible changes to watch out for:

Pull requests included in this release:

* [#410](https://github.com/stripe/stripe-php/pull/410) Drop support for PHP 5.3 <!-- .hark/changes/2018-01-04_ob_drop-support-php.change.md -->
* [#414](https://github.com/stripe/stripe-php/pull/414) Use short array syntax <!-- .hark/changes/2018-01-04_ob_use-short-array.change.md -->
* [#411](https://github.com/stripe/stripe-php/pull/411) Use traits for common API operations <!-- .hark/changes/2018-01-04_ob_use-traits-common.change.md -->
* [#404](https://github.com/stripe/stripe-php/pull/404) Fix serialization logic <!-- .hark/changes/2018-01-08_ob_fix-serializatio-logic.change.md -->
* [#417](https://github.com/stripe/stripe-php/pull/417) Remove `ExternalAccount` class <!-- .hark/changes/2018-01-10_ob_remove-externalacco-class.change.md -->
* [#418](https://github.com/stripe/stripe-php/pull/418) Increase test coverage <!-- .hark/changes/2018-01-11_ob_increase-test-coverage.change.md -->
* [#421](https://github.com/stripe/stripe-php/pull/421) Update CA bundle and add script for future updates <!-- .hark/changes/2018-01-17_brandur_update-ca-bundle.change.md -->
* [#422](https://github.com/stripe/stripe-php/pull/422) Use vendored CA bundle for all requests <!-- .hark/changes/2018-01-18_ob_use-vendored-ca.change.md -->
* [#428](https://github.com/stripe/stripe-php/pull/428) Support for automatic request retries <!-- .hark/changes/2018-02-07_ob_support-automatic-request.change.md -->
* Attributes that used to be PHP arrays (such as `legal_entity->additional_owners` on `\Stripe\Account` instances) are now instances of `\Stripe\StripeObject`, except when they are empty. `\Stripe\StripeObject` has array semantics so this should not be an issue unless you are actively checking types. <!-- .hark/changes/2018-02-07_unknown_attributes-used-php.change.md -->
* The minimum PHP version is now 5.4.0. If you're using PHP 5.3 or older, consider upgrading to a more recent version. <!-- .hark/changes/2018-02-07_unknown_minimum-php-version.change.md -->
* `\Stripe\AttachedObject` no longer exists. Attributes that used to be instances of `\Stripe\AttachedObject` (such as `metadata`) are now instances of `\Stripe\StripeObject`. <!-- .hark/changes/2018-02-07_unknown_stripe-attachedobje-longer.change.md -->
* `\Stripe\Collection` now derives from `\Stripe\StripeObject` rather than from `\Stripe\ApiResource`. <!-- .hark/changes/2018-02-07_unknown_stripe-collection-now.change.md -->

## <a id="5-9-2"></a>5.9.2 - 2018-02-07
* [#431](https://github.com/stripe/stripe-php/pull/431) Update PHPDoc @property tags for latest API version <!-- .hark/changes/2018-02-07_ob_update-phpdoc-property.change.md -->

## <a id="5-9-1"></a>5.9.1 - 2018-02-06
* [#427](https://github.com/stripe/stripe-php/pull/427) Add and update PHPDoc @property tags on all API resources <!-- .hark/changes/2018-01-29_brandur_add-update-phpdoc.change.md -->

## <a id="5-9-0"></a>5.9.0 - 2018-01-17
* [#423](https://github.com/stripe/stripe-php/pull/423) Escape unsanitized input in OAuth example <!-- .hark/changes/2018-01-17_brandur_escape-unsanitized-input.change.md -->
* [#421](https://github.com/stripe/stripe-php/pull/421) Updated bundled CA certificates <!-- .hark/changes/2018-01-17_brandur_updated-bundled-ca.change.md -->

## <a id="5-8-0"></a>5.8.0 - 2017-12-20
* [#403](https://github.com/stripe/stripe-php/pull/403) Add `__debugInfo()` magic method to `StripeObject` <!-- .hark/changes/2017-12-20_brandur_add-debuginfo-magic.change.md -->

## <a id="5-7-0"></a>5.7.0 - 2017-11-28
* [#391](https://github.com/stripe/stripe-php/pull/391) Alphabetize the list of API resources in `Util::convertToStripeObject()` and add missing resources <!-- .hark/changes/2017-11-28_ob_alphabetize-list-api.change.md -->
* [#393](https://github.com/stripe/stripe-php/pull/393) Fix expiry date update for card sources <!-- .hark/changes/2017-11-28_ob_fix-expiry-date.change.md -->
* [#390](https://github.com/stripe/stripe-php/pull/390) Remove some unsupported API methods <!-- .hark/changes/2017-11-28_ob_remove-some-unsupported.change.md -->

## <a id="5-6-0"></a>5.6.0 - 2017-10-31
* [#386](https://github.com/stripe/stripe-php/pull/386) Support for exchange rates APIs <!-- .hark/changes/2017-10-31_brandur_support-exchange-rates.change.md -->

## <a id="5-5-1"></a>5.5.1 - 2017-10-30
* [#387](https://github.com/stripe/stripe-php/pull/387) Allow `personal_address_kana` and `personal_address_kanji` to be updated on an account <!-- .hark/changes/2017-10-30_brandur_allow-personaladdr-personaladdr.change.md -->

## <a id="5-5-0"></a>5.5.0 - 2017-10-27
* [#385](https://github.com/stripe/stripe-php/pull/385) Support for listing source transactions <!-- .hark/changes/2017-10-27_brandur_support-listing-source.change.md -->

## <a id="5-4-0"></a>5.4.0 - 2017-10-24
* [#383](https://github.com/stripe/stripe-php/pull/383) Add static methods to manipulate resources from parent <!-- .hark/changes/2017-10-25_brandur_add-static-methods.change.md -->
  -   `Account` gains methods for external accounts and login links (e.g. `createExternalAccount`, `createLoginLink`)
  -   `ApplicationFee` gains methods for refunds
  -   `Customer` gains methods for sources
  -   `Transfer` gains methods for reversals

## <a id="5-3-0"></a>5.3.0 - 2017-10-11
* [#378](https://github.com/stripe/stripe-php/pull/378) Rename source `delete` to `detach` (and deprecate the former) <!-- .hark/changes/2017-10-11_brandur_rename-source-delete.change.md -->

## <a id="5-2-3"></a>5.2.3 - 2017-09-27
* Add PHPDoc for `Card` <!-- .hark/changes/2017-09-27_unknown_add-phpdoc-card.change.md -->

## <a id="5-2-2"></a>5.2.2 - 2017-09-20
* Fix deserialization mapping of `FileUpload` objects <!-- .hark/changes/2017-09-20_unknown_fix-deserializat-mapping.change.md -->

## <a id="5-2-1"></a>5.2.1 - 2017-09-14
* Serialized `shipping` nested attribute <!-- .hark/changes/2017-09-14_unknown_serialized-shipping-nested.change.md -->

## <a id="5-2-0"></a>5.2.0 - 2017-08-29
* Add support for `InvalidClient` OAuth error <!-- .hark/changes/2017-08-29_unknown_add-support-invalidclien.change.md -->

## <a id="5-1-3"></a>5.1.3 - 2017-08-14
* Allow `address_kana` and `address_kanji` to be updated for custom accounts <!-- .hark/changes/2017-08-14_unknown_allow-addresskana-addresskanji.change.md -->

## <a id="5-1-2"></a>5.1.2 - 2017-08-01
* Fix documented return type of `autoPagingIterator()` (was missing namespace) <!-- .hark/changes/2017-08-01_unknown_fix-documented-return.change.md -->

## <a id="5-1-1"></a>5.1.1 - 2017-07-03
* Fix order returns to use the right URL `/v1/order_returns` <!-- .hark/changes/2017-07-03_unknown_fix-order-returns.change.md -->

## <a id="5-1-0"></a>5.1.0 - 2017-06-30
* Add support for OAuth <!-- .hark/changes/2017-06-30_unknown_add-support-oauth.change.md -->

## <a id="5-0-0"></a>5.0.0 - 2017-06-27
* `pay` on invoice now takes params as well as opts <!-- .hark/changes/2017-06-27_unknown_pay-invoice-now.change.md -->

## <a id="4-13-0"></a>4.13.0 - 2017-06-19
* Add support for ephemeral keys <!-- .hark/changes/2017-06-19_unknown_add-support-ephemeral.change.md -->

## <a id="4-12-0"></a>4.12.0 - 2017-06-05
* Clients can implement `getUserAgentInfo()` to add additional user agent information <!-- .hark/changes/2017-06-05_unknown_clients-can-implement.change.md -->

## <a id="4-11-0"></a>4.11.0 - 2017-06-05
* Implement `Countable` for `AttachedObject` (`metadata` and `additional_owners`) <!-- .hark/changes/2017-06-05_unknown_implement-countable-attachedobje.change.md -->

## <a id="4-10-0"></a>4.10.0 - 2017-05-25
* Add support for login links <!-- .hark/changes/2017-05-25_unknown_add-support-login.change.md -->

## <a id="4-9-1"></a>4.9.1 - 2017-05-10
* Fix docs to include arrays on `$id` parameter for retrieve methods <!-- .hark/changes/2017-05-10_unknown_fix-docs-include.change.md -->

## <a id="4-9-0"></a>4.9.0 - 2017-04-28
* Support for checking webhook signatures <!-- .hark/changes/2017-04-28_unknown_support-checking-webhook.change.md -->

## <a id="4-8-1"></a>4.8.1 - 2017-04-24
* Allow nested field `payout_schedule` to be updated <!-- .hark/changes/2017-04-24_unknown_allow-nested-field.change.md -->

## <a id="4-8-0"></a>4.8.0 - 2017-04-20
* Add `\Stripe\Stripe::setLogger()` to support an external PSR-3 compatible logger <!-- .hark/changes/2017-04-20_unknown_add-stripe-stripe.change.md -->

## <a id="4-7-0"></a>4.7.0 - 2017-04-10
* Add support for payouts and recipient transfers <!-- .hark/changes/2017-04-10_unknown_add-support-payouts.change.md -->

## <a id="4-6-0"></a>4.6.0 - 2017-04-06
* Please see 4.7.0 instead (no-op release) <!-- .hark/changes/2017-04-06_unknown_please-see-4.change.md -->

## <a id="4-5-1"></a>4.5.1 - 2017-03-22
* Remove hard dependency on cURL <!-- .hark/changes/2017-03-22_unknown_remove-hard-dependency.change.md -->

## <a id="4-5-0"></a>4.5.0 - 2017-03-20
* Support for detaching sources from customers <!-- .hark/changes/2017-03-20_unknown_support-detaching-sources.change.md -->

## <a id="4-4-2"></a>4.4.2 - 2017-02-27
* Correct handling of `owner` parameter when updating sources <!-- .hark/changes/2017-02-27_unknown_correct-handling-owner.change.md -->

## <a id="4-4-1"></a>4.4.1 - 2017-02-24
* Correct the error check on a bad JSON decoding <!-- .hark/changes/2017-02-24_unknown_correct-error-check.change.md -->

## <a id="4-4-0"></a>4.4.0 - 2017-01-18
* Add support for updating sources <!-- .hark/changes/2017-01-18_unknown_add-support-updating.change.md -->

## <a id="4-3-0"></a>4.3.0 - 2016-11-30
* Add support for verifying sources <!-- .hark/changes/2016-11-30_unknown_add-support-verifying.change.md -->

## <a id="4-2-0"></a>4.2.0 - 2016-11-21
* Add retrieve method for 3-D Secure resources <!-- .hark/changes/2016-11-21_unknown_add-retrieve-method.change.md -->

## <a id="4-1-1"></a>4.1.1 - 2016-10-21
* Add docblock with model properties for `Plan` <!-- .hark/changes/2016-10-21_unknown_add-docblock-model.change.md -->

## <a id="4-1-0"></a>4.1.0 - 2016-10-18
* Support for 403 status codes (permission denied) <!-- .hark/changes/2016-10-18_unknown_support-403-status.change.md -->

## <a id="4-0-1"></a>4.0.1 - 2016-10-17
* Fix transfer reversal materialization <!-- .hark/changes/2016-10-17_unknown_fix-transfer-reversal.change.md -->
* Fixes for some property definitions in docblocks <!-- .hark/changes/2016-10-17_unknown_fixes-some-property.change.md -->

## <a id="4-0-0"></a>4.0.0 - 2016-09-28
* Drop attempt to force TLS 1.2: please note that this could be breaking if you're using old OS distributions or packages and upgraded recently (so please make sure to test your integration!) <!-- .hark/changes/2016-09-28_unknown_drop-attempt-force.change.md -->
* Support for subscription items <!-- .hark/changes/2016-09-28_unknown_support-subscription-items.change.md -->

## <a id="3-23-0"></a>3.23.0 - 2016-09-15
* Add support for Apple Pay domains <!-- .hark/changes/2016-09-15_unknown_add-support-apple.change.md -->

## <a id="3-22-0"></a>3.22.0 - 2016-09-13
* Add `Stripe::setAppInfo` to allow plugins to register user agent information <!-- .hark/changes/2016-09-13_unknown_add-stripe-setappinfo.change.md -->

## <a id="3-21-0"></a>3.21.0 - 2016-08-25
* Add `Source` model for generic payment sources <!-- .hark/changes/2016-08-25_unknown_add-source-model.change.md -->

## <a id="3-20-0"></a>3.20.0 - 2016-08-08
* Add `getDeclineCode` to card errors <!-- .hark/changes/2016-08-08_unknown_add-getdeclineco-card.change.md -->

## <a id="3-19-0"></a>3.19.0 - 2016-07-29
* Opt requests directly into TLS 1.2 where OpenSSL >= 1.0.1 (see #277 for context) <!-- .hark/changes/2016-07-29_unknown_opt-requests-directly.change.md -->

## <a id="3-18-0"></a>3.18.0 - 2016-07-28
* Add new `STATUS_` constants for subscriptions <!-- .hark/changes/2016-07-28_unknown_add-new-status.change.md -->

## <a id="3-17-1"></a>3.17.1 - 2016-07-28
* Fix auto-paging iterator so that it plays nicely with `iterator_to_array` <!-- .hark/changes/2016-07-28_unknown_fix-auto-paging.change.md -->

## <a id="3-17-0"></a>3.17.0 - 2016-07-14
* Add field annotations to model classes for better editor hinting <!-- .hark/changes/2016-07-14_unknown_add-field-annotations.change.md -->

## <a id="3-16-0"></a>3.16.0 - 2016-07-12
* Add `ThreeDSecure` model for 3-D secure payments <!-- .hark/changes/2016-07-12_unknown_add-threedsecure-model.change.md -->

## <a id="3-15-0"></a>3.15.0 - 2016-06-29
* Add static `update` method to all resources that can be changed. <!-- .hark/changes/2016-06-29_unknown_add-static-update.change.md -->

## <a id="3-14-3"></a>3.14.3 - 2016-06-20
* Make sure that cURL never sends `Expects: 100-continue`, even on large request bodies <!-- .hark/changes/2016-06-20_unknown_make-sure-curl.change.md -->

## <a id="3-14-2"></a>3.14.2 - 2016-06-03
* Add `inventory` under `SKU` to list of keys that have nested data and can be updated <!-- .hark/changes/2016-06-03_unknown_add-inventory-under.change.md -->

## <a id="3-14-1"></a>3.14.1 - 2016-05-27
* Fix some inconsistencies in PHPDoc <!-- .hark/changes/2016-05-27_unknown_fix-some-inconsistenc.change.md -->

## <a id="3-14-0"></a>3.14.0 - 2016-05-25
* Add support for returning Relay orders <!-- .hark/changes/2016-05-25_unknown_add-support-returning.change.md -->

## <a id="3-13-0"></a>3.13.0 - 2016-05-04
* Add `list`, `create`, `update`, `retrieve`, and `delete` methods to the Subscription class <!-- .hark/changes/2016-05-04_unknown_add-list-create.change.md -->

## <a id="3-12-1"></a>3.12.1 - 2016-04-07
* Additional check on value arrays for some extra safety <!-- .hark/changes/2016-04-07_unknown_additional-check-value.change.md -->

## <a id="3-12-0"></a>3.12.0 - 2016-03-31
* Fix bug `refreshFrom` on `StripeObject` would not take an `$opts` array <!-- .hark/changes/2016-03-31_unknown_fix-bug-refreshfrom.change.md -->
* Fix bug where `$opts` not passed to parent `save` method in `Account` <!-- .hark/changes/2016-03-31_unknown_fix-bug-where.change.md -->
* Fix bug where non-existent variable was referenced in `reverse` in `Transfer` <!-- .hark/changes/2016-03-31_unknown_fix-bug-where2.change.md -->
* Update CA cert bundle for compatibility with OpenSSL versions below 1.0.1 <!-- .hark/changes/2016-03-31_unknown_update-ca-cert.change.md -->

## <a id="3-11-0"></a>3.11.0 - 2016-03-22
* Allow `CurlClient` to be initialized with default `CURLOPT_*` options <!-- .hark/changes/2016-03-22_unknown_allow-curlclient-initialized.change.md -->

## <a id="3-10-1"></a>3.10.1 - 2016-03-22
* Fix bug where request params and options were ignored in `ApplicationFee`'s `refund.` <!-- .hark/changes/2016-03-22_unknown_fix-bug-where.change.md -->

## <a id="3-10-0"></a>3.10.0 - 2016-03-15
* Add `reject` on `Account` to support the new API feature <!-- .hark/changes/2016-03-15_unknown_add-reject-account.change.md -->

## <a id="3-9-2"></a>3.9.2 - 2016-03-04
* Fix error when an object's metadata is set more than once <!-- .hark/changes/2016-03-04_unknown_fix-error-object.change.md -->

## <a id="3-9-1"></a>3.9.1 - 2016-02-24
* Fix encoding behavior of nested arrays for requests (see #227) <!-- .hark/changes/2016-02-24_unknown_fix-encoding-behavior.change.md -->

## <a id="3-9-0"></a>3.9.0 - 2016-02-09
* Add automatic pagination mechanism with `autoPagingIterator()` <!-- .hark/changes/2016-02-09_unknown_add-automatic-pagination.change.md -->
* Allow global account ID to be set with `Stripe::setAccountId()` <!-- .hark/changes/2016-02-09_unknown_allow-global-account.change.md -->

## <a id="3-8-0"></a>3.8.0 - 2016-02-08
* Add `CountrySpec` model for looking up country payment information <!-- .hark/changes/2016-02-08_unknown_add-countryspec-model.change.md -->

## <a id="3-7-1"></a>3.7.1 - 2016-02-01
* Update bundled CA certs <!-- .hark/changes/2016-02-01_unknown_update-bundled-ca.change.md -->

## <a id="3-7-0"></a>3.7.0 - 2016-01-27
* Support deleting Relay products and SKUs <!-- .hark/changes/2016-01-27_unknown_support-deleting-relay.change.md -->

## <a id="3-6-0"></a>3.6.0 - 2016-01-05
* Allow configuration of HTTP client timeouts <!-- .hark/changes/2016-01-05_unknown_allow-configuratio-http.change.md -->

## <a id="3-5-0"></a>3.5.0 - 2015-12-01
* Add a verification routine for external accounts <!-- .hark/changes/2015-12-01_unknown_add-verification-routine.change.md -->

## <a id="3-4-0"></a>3.4.0 - 2015-09-14
* Products, SKUs, and Orders <!-- .hark/changes/2015-09-14_unknown_products-skus-orders.change.md -->

  See https://stripe.com/relay.

## <a id="3-3-0"></a>3.3.0 - 2015-09-11
* Add support for 429 Rate Limit response <!-- .hark/changes/2015-09-11_unknown_add-support-429.change.md -->

## <a id="3-2-0"></a>3.2.0 - 2015-08-17
* Add refund listing and retrieval without an associated charge <!-- .hark/changes/2015-08-17_unknown_add-refund-listing.change.md -->

## <a id="3-1-0"></a>3.1.0 - 2015-08-03
* Add dispute listing and retrieval <!-- .hark/changes/2015-08-03_unknown_add-dispute-listing.change.md -->
* Add support for manage account deletion <!-- .hark/changes/2015-08-03_unknown_add-support-manage.change.md -->

## <a id="3-0-0"></a>3.0.0 - 2015-07-28
* Add support for calling `json_encode` on Stripe objects in PHP 5.4+ <!-- .hark/changes/2015-07-28_unknown_add-support-calling.change.md -->
* Rename `getCode` and `getParam` in exceptions to `getStripeCode` and `getStripeParam` <!-- .hark/changes/2015-07-28_unknown_rename-getcode-getparam.change.md -->
* Rename `\Stripe\Object` to `\Stripe\StripeObject` (PHP 7 compatibility) <!-- .hark/changes/2015-07-28_unknown_rename-stripe-object.change.md -->
* Start supporting/testing PHP 7 <!-- .hark/changes/2015-07-28_unknown_start-supporting-testing.change.md -->

## <a id="2-3-0"></a>2.3.0 - 2015-07-06
* Add request ID to all Stripe exceptions <!-- .hark/changes/2015-07-06_unknown_add-request-id.change.md -->

## <a id="2-2-0"></a>2.2.0 - 2015-06-01
* Add support for Alipay accounts as sources <!-- .hark/changes/2015-06-01_unknown_add-support-alipay.change.md -->
* Add support for bank accounts as sources (private beta) <!-- .hark/changes/2015-06-01_unknown_add-support-bank.change.md -->
* Add support for bank accounts and cards as external_accounts on Account objects <!-- .hark/changes/2015-06-01_unknown_add-support-bank2.change.md -->

## <a id="2-1-4"></a>2.1.4 - 2015-05-13
* Fix CA certificate file path (thanks @lphilps & @matthewarkin) <!-- .hark/changes/2015-05-13_unknown_fix-ca-certificate.change.md -->

## <a id="2-1-3"></a>2.1.3 - 2015-05-12
* Fix to account updating to permit `tos_acceptance` and `personal_address` to be set properly <!-- .hark/changes/2015-05-12_unknown_fix-account-updating.change.md -->
* Fix to Transfer reversal creation (thanks @neatness!) <!-- .hark/changes/2015-05-12_unknown_fix-transfer-reversal.change.md -->
* Network requests are now done through a swappable class for easier mocking <!-- .hark/changes/2015-05-12_unknown_network-requests-now.change.md -->

## <a id="2-1-2"></a>2.1.2 - 2015-04-10
* Bug fixes to account updating <!-- .hark/changes/2015-04-10_unknown_bug-fixes-account.change.md -->
* Remove SSL cert revokation checking (all pre-Heartbleed certs have expired) <!-- .hark/changes/2015-04-10_unknown_remove-ssl-cert.change.md -->

## <a id="2-1-1"></a>2.1.1 - 2015-03-01
* Support transfer reversals <!-- .hark/changes/2015-03-01_unknown_support-transfer-reversals.change.md -->

## <a id="2-1-0"></a>2.1.0 - 2015-02-19
* Added Bitcoin Receiever update and delete actions <!-- .hark/changes/2015-02-19_unknown_added-bitcoin-receiever.change.md -->
* Edited tests to prefer "source" over "card" as per new API version <!-- .hark/changes/2015-02-19_unknown_edited-tests-prefer.change.md -->
* Support new API version (2015-02-18) <!-- .hark/changes/2015-02-19_unknown_support-new-api.change.md -->

## <a id="2-0-1"></a>2.0.1 - 2015-02-16
* Fix to fetching endpoints that use a non-default baseUrl (`FileUpload`) <!-- .hark/changes/2015-02-16_unknown_fix-fetching-endpoints.change.md -->

## <a id="2-0-0"></a>2.0.0 - 2015-02-15
* Added \$opts hash to the end of most methods: this permits passing 'idempotency_key', 'stripe_account', or 'stripe_version'. The last 2 will persist across multiple object loads. <!-- .hark/changes/2015-02-15_unknown_added-opts-hash.change.md -->
* Added support for retrieving Account by ID <!-- .hark/changes/2015-02-15_unknown_added-support-retrieving.change.md -->
* Bumped minimum version to 5.3.3 <!-- .hark/changes/2015-02-15_unknown_bumped-minimum-version.change.md -->
* Switched to Stripe namespace instead of Stripe\_ class name prefiexes (thanks @chadicus!) <!-- .hark/changes/2015-02-15_unknown_switched-stripe-namespace.change.md -->
* Switched style guide to PSR2 (thanks @chadicus!) <!-- .hark/changes/2015-02-15_unknown_switched-style-guide.change.md -->
* Switched tests to PHPUnit (thanks @chadicus!) <!-- .hark/changes/2015-02-15_unknown_switched-tests-phpunit.change.md -->

## <a id="1-18-0"></a>1.18.0 - 2015-01-21
* Support making bitcoin charges through BitcoinReceiver source object <!-- .hark/changes/2015-01-21_unknown_support-making-bitcoin.change.md -->

## <a id="1-17-5"></a>1.17.5 - 2014-12-23
* Adding support for creating file uploads. <!-- .hark/changes/2014-12-23_unknown_adding-support-creating.change.md -->

## <a id="1-17-4"></a>1.17.4 - 2014-12-15
* Added methods for reporting charges as safe or fraudulent and for specifying the reason for refunds <!-- .hark/changes/2014-12-15_unknown_added-methods-reporting.change.md -->
* Saving objects fetched with a custom key now works (thanks @JustinHook & @jpasilan) <!-- .hark/changes/2014-12-15_unknown_saving-objects-fetched.change.md -->

## <a id="1-17-3"></a>1.17.3 - 2014-11-06
* Better handling of HHVM support for SSL certificate blacklist checking. <!-- .hark/changes/2014-11-06_unknown_better-handling-hhvm.change.md -->

## <a id="1-17-2"></a>1.17.2 - 2014-09-23
* Coupons now are backed by a `Stripe_Coupon` instead of `Stripe_Object`, and support updating metadata <!-- .hark/changes/2014-09-23_unknown_coupons-now-backed.change.md -->
* Running operations (`create`, `retrieve`, `all`) on upcoming invoice items now works <!-- .hark/changes/2014-09-23_unknown_running-operations-create.change.md -->

## <a id="1-17-1"></a>1.17.1 - 2014-08-01
* Requests now send Content-Type header <!-- .hark/changes/2014-08-01_unknown_requests-now-send.change.md -->

## <a id="1-17-0"></a>1.17.0 - 2014-07-29
* Application Fee refunds now a list instead of array <!-- .hark/changes/2014-07-29_unknown_application-fee-refunds.change.md -->
* HHVM now works <!-- .hark/changes/2014-07-29_unknown_hhvm-now-works.change.md -->
* Small bug fixes (thanks @bencromwell & @fastest963) <!-- .hark/changes/2014-07-29_unknown_small-bug-fixes.change.md -->
* `__toString` now returns the name of the object in addition to its JSON representation <!-- .hark/changes/2014-07-29_unknown_tostring-now-returns.change.md -->

## <a id="1-16-0"></a>1.16.0 - 2014-06-17
* Add metadata for refunds and disputes <!-- .hark/changes/2014-06-17_unknown_add-metadata-refunds.change.md -->

## <a id="1-15-0"></a>1.15.0 - 2014-05-28
* Support canceling transfers <!-- .hark/changes/2014-05-28_unknown_support-canceling-transfers.change.md -->

## <a id="1-14-1"></a>1.14.1 - 2014-05-21
* Support cards for recipients. <!-- .hark/changes/2014-05-21_unknown_support-cards-recipients.change.md -->

## <a id="1-13-1"></a>1.13.1 - 2014-05-16
* Fix bug in account resource where `id` wasn't in the result <!-- .hark/changes/2014-05-16_unknown_fix-bug-account.change.md -->

## <a id="1-13-0"></a>1.13.0 - 2014-04-10
* Add support for certificate blacklisting <!-- .hark/changes/2014-04-10_unknown_add-support-certificate.change.md -->
* Drop support for HHVM (Temporarily) <!-- .hark/changes/2014-04-10_unknown_drop-support-hhvm.change.md -->
* Update ca bundle <!-- .hark/changes/2014-04-10_unknown_update-ca-bundle.change.md -->

## <a id="1-12-0"></a>1.12.0 - 2014-04-01
* Add Stripe_RateLimitError for catching rate limit errors. <!-- .hark/changes/2014-04-01_unknown_add-striperateli-catching.change.md -->
* Update to Zend coding style (thanks, @jpiasetz) <!-- .hark/changes/2014-04-01_unknown_update-zend-coding.change.md -->

## <a id="1-11-0"></a>1.11.0 - 2014-01-29
* Add support for multiple subscriptions per customer <!-- .hark/changes/2014-01-29_unknown_add-support-multiple.change.md -->

## <a id="1-10-1"></a>1.10.1 - 2013-12-04
* Add new ApplicationFee <!-- .hark/changes/2013-12-04_unknown_add-new-applicationf.change.md -->

## <a id="1-9-1"></a>1.9.1 - 2013-11-08
* Fix a bug where a null nestable object causes warnings to fire. <!-- .hark/changes/2013-11-08_unknown_fix-bug-where.change.md -->

## <a id="1-9-0"></a>1.9.0 - 2013-10-16
* Add support for metadata API. <!-- .hark/changes/2013-10-16_unknown_add-support-metadata.change.md -->

## <a id="1-8-4"></a>1.8.4 - 2013-09-18
* Add support for closing disputes. <!-- .hark/changes/2013-09-18_unknown_add-support-closing.change.md -->

## <a id="1-8-3"></a>1.8.3 - 2013-08-20
* Add new Balance and BalanceTransaction <!-- .hark/changes/2013-08-20_unknown_add-new-balance.change.md -->

## <a id="1-8-2"></a>1.8.2 - 2013-08-12
* Add support for unsetting attributes by updating to NULL. Setting properties to a blank string is now an error. <!-- .hark/changes/2013-08-12_unknown_add-support-unsetting.change.md -->

## <a id="1-8-1"></a>1.8.1 - 2013-07-12
* Add support for multiple cards API (Stripe API version 2013-07-12) <!-- .hark/changes/2013-07-12_unknown_add-support-multiple.change.md -->

  See https://docs.stripe.com/changelog/2013-07-05.

## <a id="1-8-0"></a>1.8.0 - 2013-06-22
* Add new Recipient resource <!-- .hark/changes/2013-06-22_unknown_add-new-recipient.change.md -->
* Allow Transfers to be creatable <!-- .hark/changes/2013-06-22_unknown_allow-transfers-creatable.change.md -->

## <a id="1-7-15"></a>1.7.15 - 2013-02-21
* Add 'id' to the list of permanent object attributes <!-- .hark/changes/2013-02-21_unknown_add-id-list.change.md -->

## <a id="1-7-14"></a>1.7.14 - 2013-02-20
* Don't re-encode strings that are already encoded in UTF-8. If you were previously using plan or coupon objects with UTF-8 IDs, they may have been treated as ISO-8859-1 (Latin-1) and encoded to UTF-8 a 2nd time. You may now need to pass the IDs to utf8_encode before passing them to Stripe_Plan::retrieve or Stripe_Coupon::retrieve. <!-- .hark/changes/2013-02-20_unknown_don-t-re.change.md -->
* Ensure that all input is encoded in UTF-8 before submitting it to Stripe's servers. (github issue #27) <!-- .hark/changes/2013-02-20_unknown_ensure-all-input.change.md -->

## <a id="1-7-13"></a>1.7.13 - 2013-02-04
* Add support for passing options when retrieving Stripe objects e.g., Stripe_Charge::retrieve(array("id"=>"foo", "expand" => array("customer"))); Stripe_Charge::retrieve("foo") will continue to work <!-- .hark/changes/2013-02-04_unknown_add-support-passing.change.md -->

## <a id="1-7-12"></a>1.7.12 - 2013-01-15
* Add support for setting a Stripe API version override <!-- .hark/changes/2013-01-15_unknown_add-support-setting.change.md -->

## <a id="1-7-11"></a>1.7.11 - 2012-12-30
* Version bump to cleanup constants and such (fix issue #26) <!-- .hark/changes/2012-12-30_unknown_version-bump-cleanup.change.md -->

## <a id="1-7-10"></a>1.7.10 - 2012-11-08
* Add support for updating charge disputes. <!-- .hark/changes/2012-11-08_unknown_add-support-updating.change.md -->
* Fix bug preventing retrieval of null attributes <!-- .hark/changes/2012-11-08_unknown_fix-bug-preventing.change.md -->

## <a id="1-7-9"></a>1.7.9 - 2012-11-08
* Fix usage under autoloaders such as the one generated by composer (fix issue #22) <!-- .hark/changes/2012-11-08_unknown_fix-usage-under.change.md -->

## <a id="1-7-8"></a>1.7.8 - 2012-10-30
* Add support for creating invoices. <!-- .hark/changes/2012-10-30_unknown_add-support-creating.change.md -->
* Add support for new invoice lines return format <!-- .hark/changes/2012-10-30_unknown_add-support-new.change.md -->
* Add support for new list objects <!-- .hark/changes/2012-10-30_unknown_add-support-new2.change.md -->

## <a id="1-7-7"></a>1.7.7 - 2012-09-14
* Get all of the various version numbers in the repo in sync (no other changes) <!-- .hark/changes/2012-09-14_unknown_get-all-various.change.md -->

## <a id="1-7-6"></a>1.7.6 - 2012-08-31
* Add update and pay methods to Invoice resource <!-- .hark/changes/2012-08-31_unknown_add-update-pay.change.md -->

## <a id="1-7-5"></a>1.7.5 - 2012-08-23
* Change internal function names so that Stripe_SingletonApiRequest is E_STRICT-clean (github issue #16) <!-- .hark/changes/2012-08-23_unknown_change-internal-function.change.md -->

## <a id="1-7-4"></a>1.7.4 - 2012-08-21
* Bugfix so that Stripe objects (e.g. Customer, Charge objects) used in API calls are transparently converted to their object IDs <!-- .hark/changes/2012-08-21_unknown_bugfix-stripe-objects.change.md -->

## <a id="1-7-3"></a>1.7.3 - 2012-08-17
* Add new Account resource <!-- .hark/changes/2012-08-17_unknown_add-new-account.change.md -->

## <a id="1-7-2"></a>1.7.2 - 2012-06-26
* Make clearer that you should be including lib/Stripe.php, not test/Stripe.php (github issue #14) <!-- .hark/changes/2012-06-26_unknown_make-clearer-you.change.md -->

## <a id="1-7-1"></a>1.7.1 - 2012-05-24
* Add missing argument to Stripe_InvalidRequestError constructor in Stripe_ApiResource::instanceUrl. Fixes a warning when Stripe_ApiResource::instanceUrl is called on a resource with no ID (fix issue #12) <!-- .hark/changes/2012-05-24_unknown_add-missing-argument.change.md -->

## <a id="1-7-0"></a>1.7.0 - 2012-05-17
* Add new deleteDiscount method to Stripe_Customer <!-- .hark/changes/2012-05-17_unknown_add-new-deletediscou.change.md -->
* Add new Transfer resource <!-- .hark/changes/2012-05-17_unknown_add-new-transfer.change.md -->
* Numerous test suite improvements <!-- .hark/changes/2012-05-17_unknown_numerous-test-suite.change.md -->
* Support Composer and Packagist (github issue #9) <!-- .hark/changes/2012-05-17_unknown_support-composer-packagist.change.md -->
* Switch from using HTTP Basic auth to Bearer auth. (Note: Stripe will support Basic auth for the indefinite future, but recommends Bearer auth when possible going forward) <!-- .hark/changes/2012-05-17_unknown_switch-using-http.change.md -->

## <a id="1-6-5"></a>1.6.5 - 2012-04-08

## <a id="1-6-4"></a>1.6.4 - 2012-04-04

## <a id="1-6-3"></a>1.6.3 - 2012-04-03

## <a id="1-6-2"></a>1.6.2 - 2012-03-07

## <a id="1-6-1"></a>1.6.1 - 2012-02-05

## <a id="1-5-24"></a>1.5.24 - 2012-01-28

## <a id="1-6-0"></a>1.6.0 - 2012-01-27

## <a id="1-5-23"></a>1.5.23 - 2012-01-26

## <a id="1-5-22"></a>1.5.22 - 2012-01-08

## <a id="1-5-21"></a>1.5.21 - 2011-12-12

## <a id="1-5-20"></a>1.5.20 - 2011-11-25

## <a id="1-5-19"></a>1.5.19 - 2011-10-30

## <a id="1-5-18"></a>1.5.18 - 2011-10-28

## <a id="1-5-17"></a>1.5.17 - 2011-10-15

## <a id="1-5-16"></a>1.5.16 - 2011-10-15

## <a id="1-5-15"></a>1.5.15 - 2011-10-13

## <a id="1-5-14"></a>1.5.14 - 2011-10-04

## <a id="1-5-13"></a>1.5.13 - 2011-10-03

## <a id="1-5-12"></a>1.5.12 - 2011-09-25

## <a id="1-5-11"></a>1.5.11 - 2011-09-15

## <a id="1-5-10"></a>1.5.10 - 2011-09-07

## <a id="1-5-9"></a>1.5.9 - 2011-07-30

## <a id="1-5-8"></a>1.5.8 - 2011-07-27

## <a id="1-5-7"></a>1.5.7 - 2011-07-12

## <a id="1-5-6"></a>1.5.6 - 2011-07-12

## <a id="1-5-5"></a>1.5.5 - 2011-07-11

## <a id="1-5-4"></a>1.5.4 - 2011-07-08

## <a id="1-5-3"></a>1.5.3 - 2011-06-26

## <a id="1-5-2"></a>1.5.2 - 2011-06-10

## <a id="1-5-1"></a>1.5.1 - 2011-06-02

## <a id="1-5-0"></a>1.5.0 - 2011-05-31
