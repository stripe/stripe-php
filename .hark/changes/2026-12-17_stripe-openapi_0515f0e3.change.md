---
title: Update generated code
pr_url: https://github.com/stripe/stripe-php/pull/2215
semver_level: minor
is_stripe_api_change: true
released_in_version: 24.0.0
---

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
