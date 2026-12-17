---
title: Update generated code
pr_url: https://github.com/stripe/stripe-php/pull/2230
semver_level: major
is_stripe_api_change: true
released_in_version: 24.1.0-alpha.1
---

* Add support for new resources `V2.Extend.ExtensionRun`, `V2.Extend.ExtensionVersion`, and `V2.Extend.Extension`
* Add support for `all` and `retrieve` methods on resource `V2.Extend.Extension`
* Add support for `all`, `invoke`, and `retrieve` methods on resource `V2.Extend.ExtensionVersion`
* Add support for `create_from_token` method on resource `V2.MoneyManagement.OutboundSetupIntent`
* ⚠️ Change `V2.Billing.ContractTerm.pricing_override.priority` to be optional
* Add support for `collection_options` on `AccountLink`
* Add support for `mandate` on `Charge.payment_method_details.swish`
* Add support for `payment_method` on `Checkout.Session.collected_information`
* Add support for `line_items` on `InvoiceRenderingTemplate.create().$params.rendering_setting`, `InvoiceRenderingTemplate.rendering_settings`, and `InvoiceRenderingTemplate.update().$params.rendering_setting`
* Add support for `atm_data` on `Issuing\Authorization.capture().$params`, `Issuing\Transaction.create_force_capture().$params`, `Issuing\Transaction.create_unlinked_refund().$params`, and `Issuing\Transaction.refund().$params`
* Add support for `address` and `chain` on `Issuing\Card.update().$params.crypto_wallet`
* Change `Issuing\Card.update().$params.crypto_wallet.currency` to be optional
* Add support for `tracking_events` on `Issuing.Card.shipping`
* Add support for new values `rerouted` and `returning_to_sender` on enum `Issuing.Card.shipping.latest_tracking_event.event_type`
* Add support for `swish` on `Mandate.payment_method_details` and `SetupAttempt.payment_method_details`
* Add support for `vipps` on `Mandate.payment_method_details`, `SetupAttempt.payment_method_details`, `SetupIntent.confirm().$params.payment_method_option`, `SetupIntent.create().$params.payment_method_option`, `SetupIntent.payment_method_options`, and `SetupIntent.update().$params.payment_method_option`
* Add support for `mcc` on `PaymentAttemptRecord.payment_method_details.card`, `PaymentRecord.payment_method_details.card`, `PaymentRecord.report_payment().$params.payment_method_detail.card`, and `PaymentRecord.report_payment_attempt().$params.payment_method_detail.card`
* Add support for `mandate_options` on `PaymentIntent.confirm().$params.payment_method_option.vipp`, `PaymentIntent.create().$params.payment_method_option.vipp`, `PaymentIntent.payment_method_options.vipps`, and `PaymentIntent.update().$params.payment_method_option.vipp`
* Change type of `PaymentIntent.confirm().$params.payment_method_option.vipp.setup_future_usage`, `PaymentIntent.create().$params.payment_method_option.vipp.setup_future_usage`, and `PaymentIntent.update().$params.payment_method_option.vipp.setup_future_usage` from `literal('none')` to `enum('none'|'off_session')`
* ⚠️ Remove support for `radar_options` on `PaymentIntent` and `SetupIntent`
* Add support for `swish_await_authorization` on `PaymentIntent.next_action` and `SetupIntent.next_action`
* ⚠️ Change type of `PaymentIntent.payment_method_options.vipps.setup_future_usage` from `literal('none')` to `enum('none'|'off_session')`
* Add support for `customer_presence` on `PaymentRecord.report_payment_attempt().$params`
* Add support for `network_advice_code`, `network_decline_code`, and `network` on `PaymentRecord.report_payment().$params.payment_method_detail.card` and `PaymentRecord.report_payment_attempt().$params.payment_method_detail.card`
* Add support for `cashapp`, `paypal`, and `type` on `Radar.PaymentEvaluation.payment_details.payment_method_details` and `Radar\PaymentEvaluation.create().$params.payment_detail.payment_method_detail`
* Add support for `dependencies`, `pending`, and `status` on `Radar.PaymentEvaluation.rules`
* ⚠️ Change type of `Refund.payment_record` from `string` to `nullable(expandable($PaymentRecord))`
* Add support for `is_free_trial` on `SetupIntent.confirm().$params.radar_option` and `SetupIntent.create().$params.radar_option`
* ⚠️ Remove support for `session` on `SetupIntent.confirm().$params.radar_option` and `SetupIntent.create().$params.radar_option`
* Add support for `swish_handle_redirect_or_display_qr_code` on `SetupIntent.next_action`
* Add support for new value `off` on enums `V2.Billing.BillSetting.calculation.tax.type` and `V2.Billing.BillSettingVersion.calculation.tax.type`
* Add support for `test_clock` on `V2.Billing.Contract`
* ⚠️ Remove support for `one_time_fees`, `pricing_lines`, and `pricing_overrides` on `V2.Billing.Contract`
* Add support for `collection_method`, `default_payment_method`, `invoice_time_until_due`, `payment_method_configuration`, and `tax` on `V2.Billing.Contract.billing_settings`, `V2\Billing\Contract.create().$params.billing_setting`, and `V2\Billing\Contract.update().$params.billing_setting`
* ⚠️ Remove support for `bill_settings_details`, `billing_profile_details`, and `collection_settings_details` on `V2.Billing.Contract.billing_settings`, `V2\Billing\Contract.create().$params.billing_setting`, and `V2\Billing\Contract.update().$params.billing_setting`
* Add support for `has_more` on `V2.Billing.Contract.terms`
* ⚠️ Change `V2.Billing.Group.next_billing_date` to be optional
* ⚠️ Add support for new value `subscription_details` on enums `V2.Billing.IntentAction.deactivate.type`, `V2.Billing.IntentAction.modify.type`, and `V2.Billing.IntentAction.subscribe.type`
* ⚠️ Remove support for value `v1_subscription_details` from enums `V2.Billing.IntentAction.deactivate.type`, `V2.Billing.IntentAction.modify.type`, and `V2.Billing.IntentAction.subscribe.type`
* Add support for `subscription_details` on `V2.Billing.IntentAction.subscribe` and `V2\Billing\Intent.create().$params.action.subscribe`
* ⚠️ Remove support for `v1_subscription_details` on `V2.Billing.IntentAction.subscribe` and `V2\Billing\Intent.create().$params.action.subscribe`
* Add support for `momo_payments` on `V2.Core.Account.configuration.merchant.capabilities`, `V2\Core\Account.create().$params.configuration.merchant.capability`, and `V2\Core\Account.update().$params.configuration.merchant.capability`
* Add support for `event_filters_api_version` and `event_filters` on `V2.Core.EventDestination`, `V2\Core\EventDestination.create().$params`, and `V2\Core\EventDestination.update().$params`
* Add support for `underlying_card` on `V2.Core.Vault.NetworkToken`
* Add support for `balance_type` on `V2.MoneyManagement.CurrencyConversion` and `V2\MoneyManagement\CurrencyConversion.create().$params`
* Add support for `base_rate` on `V2.MoneyManagement.CurrencyConversion`
* ⚠️ Remove support for `exchange_rate` on `V2.MoneyManagement.CurrencyConversion`
* Add support for new values `account_closed`, `account_frozen_or_blocked`, `altered_or_fictitious_item`, `branch_or_account_sold`, `cannot_be_represented`, `cannot_determine_amount`, `could_not_process`, `duplicate_presentment`, `endorsement_irregular`, `endorsement_missing`, `forged_and_counterfeit_warranty_breach`, `forgery`, `image_security_check_failed`, `item_exceeds_dollar_limit`, `non_cash_item`, `post_dated`, `rcc_warranty_breach`, `refer_to_image`, `refer_to_maker`, `retired_or_ineligible_routing_number`, `signature_irregular`, `signature_missing`, `stale_dated`, `stop_payment`, `unable_to_locate_account`, `uncollected_funds`, `unusable_image`, and `warranty_breach` on enum `V2.MoneyManagement.FundingIntent.next_action.handle_failure.reason`
* Add support for `return_code` on `V2.MoneyManagement.InboundTransfer.transfer_history[].bank_debit_failed`, `V2.MoneyManagement.InboundTransfer.transfer_history[].bank_debit_returned`, and `V2\MoneyManagement\InboundTransfer.fail().$params`
* Add support for `amount_total`, `presentment_details`, `retries`, and `total_details` on `V2.Payments.OffSessionPayment`
* Add support for `automatic_tax`, `currency`, `customer_account`, `future_payment_context`, and `items` on `V2.Payments.OffSessionPayment` and `V2\Payments\OffSessionPayment.create().$params`
* ⚠️ Remove support for `amount_requested` and `last_authorization_attempt_error` on `V2.Payments.OffSessionPayment`
* ⚠️ Remove support for `cadence` and `retry_details` on `V2.Payments.OffSessionPayment` and `V2\Payments\OffSessionPayment.create().$params`
* ⚠️ Add support for new values `customer_invalid` and `payment_method_currency_invalid` on enum `V2.Payments.OffSessionPayment.failure_reason`
* ⚠️ Remove support for value `authorization_expired` from enum `V2.Payments.OffSessionPayment.failure_reason`
* ⚠️ Add support for new value `pending_initial_attempt` on enum `V2.Payments.OffSessionPayment.status`
* ⚠️ Remove support for value `pending` from enum `V2.Payments.OffSessionPayment.status`
* ⚠️ Change `V2.Payments.OffSessionPayment.customer` to be optional
* Add support for `raw_amount` on `V2\Payments\OffSessionPayment.create().$params`
* ⚠️ Add support for `retries` on `V2\Payments\OffSessionPayment.create().$params`
* ⚠️ Remove support for `amount` on `V2\Payments\OffSessionPayment.create().$params`
* Add support for `last4` and `network_token` on `V2\Payments\OffSessionPayment.create().$params.payment_method_datum.card`
* ⚠️ Add support for `stored_credential_usage` on `V2\Payments\OffSessionPayment.create().$params.payment_method_option.card`
* Change `V2\Payments\OffSessionPayment.create().$params.customer` to be optional
* ⚠️ Add support for `customer` on `V2\Billing\Contract.create().$params`
* ⚠️ Remove support for `last_attempt_error` on `EventsV2PaymentsOffSessionPaymentAttemptFailedEvent` and `EventsV2PaymentsOffSessionPaymentFailedEvent`
* Add support for event notifications `V2CoreHealthPaymentMethodMaintenanceWindowRescheduledEvent` and `V2CoreHealthPaymentMethodMaintenanceWindowScheduledEvent`
* Add support for event notification `V2CoreVaultNetworkTokenUnderlyingCardUpdatedEvent` with related object `V2.Core.Vault.NetworkToken`
* ⚠️ Remove error type `FeatureNotEnabledException` on `V2.MoneyManagement.CurrencyConversion#create`
* ⚠️ Add error type `ServiceUnavailableException` on `V2.Core.Vault.NetworkToken#create_from_credential`, `V2.Core.Vault.NetworkToken#create`, and `V2.Core.Vault.NetworkToken#generate_cryptogram`
* ⚠️ Add error type `CannotProceedException` on `V2.Billing.Contract#activate`, `V2.Billing.Contract#cancel`, and `V2.Billing.Contract#delete`
