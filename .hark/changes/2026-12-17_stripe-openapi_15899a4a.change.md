---
title: Update generated code
pr_url: https://github.com/stripe/stripe-php/pull/2206
semver_level: major
is_stripe_api_change: true
released_in_version: 24.1.0-beta.2
---

* Add support for new resources `V2.Billing.ContractTermQuantityChange`, `V2.Billing.ContractTerm`, `V2.Billing.Contract`, `V2.MoneyManagement.CurrencyConversion`, `V2.MoneyManagement.FinancialAddressDebitSimulation`, `V2.MoneyManagement.SpendingMandate`, and `V2.Payments.OffSessionPayment`
* ⚠️ Remove support for resources `V2.Billing.BillSettingVersion`, `V2.Billing.BillSetting`, `V2.Billing.CollectionSettingVersion`, `V2.Billing.CollectionSetting`, and `V2.Billing.Profile`
* Add support for `all`, `cancel`, `create`, `pause`, `resume`, `retrieve`, and `update` methods on resource `V2.Payments.OffSessionPayment`
* Add support for `all`, `cancel`, `create`, `retrieve`, and `update` methods on resource `V2.MoneyManagement.SpendingMandate`
* Add support for `all`, `create`, and `retrieve` methods on resource `V2.MoneyManagement.CurrencyConversion`
* Add support for `activate`, `all`, `cancel`, `create`, `delete`, `retrieve`, and `update` methods on resource `V2.Billing.Contract`
* Add support for `list_contract_terms` and `retrieve_contract_term` methods on resource `V2.Billing.ContractTerm`
* ⚠️ Remove support for `all`, `create`, `retrieve`, and `update` methods on resources `V2.Billing.BillSetting`, `V2.Billing.CollectionSetting`, and `V2.Billing.Profile`
* ⚠️ Remove support for `all` and `retrieve` methods on resources `V2.Billing.BillSettingVersion` and `V2.Billing.CollectionSettingVersion`
* Add support for `debit` method on resource `V2.MoneyManagement.FinancialAddressDebitSimulation`
* Add support for `create_from_financial_connections` method on resource `V2.MoneyManagement.OutboundSetupIntent`
* Add support for `for_currency_conversion` on `Balance.available[]`
* Change `BalanceSettings.payments.default_settlement_currency` to be required
* Change `BalanceSettings.payments.settlement_currencies` to be required
* Add support for `vipps` on `Charge.payment_method_details`, `ConfirmationToken.create().$params.payment_method_datum`, `ConfirmationToken.payment_method_preview`, `PaymentAttemptRecord.payment_method_details`, `PaymentIntent.confirm().$params.payment_method_datum`, `PaymentIntent.confirm().$params.payment_method_option`, `PaymentIntent.create().$params.payment_method_datum`, `PaymentIntent.create().$params.payment_method_option`, `PaymentIntent.payment_method_options`, `PaymentIntent.update().$params.payment_method_datum`, `PaymentIntent.update().$params.payment_method_option`, `PaymentMethod.create().$params`, `PaymentMethodConfiguration.create().$params`, `PaymentMethodConfiguration.update().$params`, `PaymentMethodConfiguration`, `PaymentMethod`, `PaymentRecord.payment_method_details`, `SetupIntent.confirm().$params.payment_method_datum`, `SetupIntent.create().$params.payment_method_datum`, and `SetupIntent.update().$params.payment_method_datum`
* Add support for `account_funding` on `Charge.payment_method_details.card`
* Add support for `exp_month`, `exp_year`, and `fingerprint` on `Charge.payment_method_details.card.network_token`, `Charge.payment_method_details.card.wallet.link.funding_sources[].card.network_token`, and `Charge.payment_method_details.link.funding_sources[].card.network_token`
* Add support for `last4` on `Charge.payment_method_details.card.network_token`, `Charge.payment_method_details.card.wallet.link.funding_sources[].card.network_token`, `Charge.payment_method_details.link.funding_sources[].card.network_token`, and `PaymentMethod.create().$params.card`
* Add support for `network_token` on `ConfirmationToken.payment_method_preview.card`, `PaymentIntent.confirm().$params.payment_method_option.card`, `PaymentIntent.create().$params.payment_method_option.card`, `PaymentIntent.update().$params.payment_method_option.card`, `PaymentMethod.card`, `PaymentMethod.create().$params.card`, `PaymentMethod.update().$params.card`, `SetupAttempt.payment_method_details.card`, `SetupIntent.confirm().$params.payment_method_option.card`, `SetupIntent.create().$params.payment_method_option.card`, and `SetupIntent.update().$params.payment_method_option.card`
* Add support for new value `currency_conversion` on enum `FxQuote.usage.type`
* Add support for `contract_details` on `Invoice.parent`, `InvoiceItem.parent`, `InvoiceLineItem.parent`, and `QuotePreviewInvoice.parent`
* ⚠️ Change type of `InvoiceItem.parent.type` from `literal('subscription_details')` to `enum('contract_details'|'subscription_details')`
* Add support for `contract` on `Invoice.all().$params` and `Invoice.create_preview().$params`
* Add support for new value `contract_details` on enums `Invoice.parent.type` and `QuotePreviewInvoice.parent.type`
* Add support for new value `vipps` on enums `Invoice.payment_settings.payment_method_types` and `QuotePreviewInvoice.payment_settings.payment_method_types`
* Add support for new value `contract_details` on enum `InvoiceLineItem.parent.type`
* Add support for `failure_details` on `PaymentAttemptRecord` and `PaymentRecord`
* Add support for `stripe` on `PaymentAttemptRecord.processor_details` and `PaymentRecord.processor_details`
* ⚠️ Change type of `PaymentAttemptRecord.processor_details.type` and `PaymentRecord.processor_details.type` from `literal('custom')` to `enum('custom'|'stripe')`
* Add support for `money_services` on `PaymentIntent.confirm().$params.payment_detail`, `PaymentIntent.create().$params.payment_detail`, `PaymentIntent.payment_details`, and `PaymentIntent.update().$params.payment_detail`
* Add support for `payment_details` on `PaymentIntent.confirm().$params.payment_method_option.card_present`, `PaymentIntent.confirm().$params.payment_method_option.card`, `PaymentIntent.create().$params.payment_method_option.card_present`, `PaymentIntent.create().$params.payment_method_option.card`, `PaymentIntent.payment_method_options.card_present`, `PaymentIntent.payment_method_options.card`, `PaymentIntent.update().$params.payment_method_option.card_present`, and `PaymentIntent.update().$params.payment_method_option.card`
* Add support for `payment_record` on `Refund.all().$params`, `Refund.create().$params`, and `Refund`
* Add support for `collection_threshold` on `Reserve.Plan`
* Add support for `timestamp` on `Subscription.resume().$params.billing_cycle_anchor` and `Subscription.update().$params.billing_cycle_anchor`
* Add support for `device_health_details` and `device_health` on `Terminal.Reader` and `Terminal\Reader.all().$params`
* Add support for `surcharge_notice` on `Terminal.Reader.action.collect_payment_method.collect_config` and `Terminal\Reader.collect_payment_method().$params.collect_config`
* Add support for `amount_surcharge` on `Terminal.Reader.action.confirm_payment_intent.confirm_config` and `Terminal\Reader.confirm_payment_intent().$params.confirm_config`
* Add support for `surcharge` on `Terminal.Reader.action.collect_payment_method`, `Terminal.Reader.action.confirm_payment_intent.confirm_config`, and `Terminal\Reader.confirm_payment_intent().$params.confirm_config`
* Add support for `currency` on `Terminal.Reader.action.collect_payment_method` and `Terminal.Reader.action.confirm_payment_intent`
* ⚠️ Remove support for `receipt_url` on `V2.MoneyManagement.Adjustment`, `V2.MoneyManagement.InboundTransfer`, `V2.MoneyManagement.OutboundPayment`, `V2.MoneyManagement.OutboundTransfer`, `V2.MoneyManagement.ReceivedCredit`, and `V2.MoneyManagement.ReceivedDebit`
* Add support for `flow_settings` on `V2.MoneyManagement.FinancialAccount` and `V2\MoneyManagement\FinancialAccount.update().$params`
* Add support for new value `sepa_instant` on enum `V2.MoneyManagement.OutboundPaymentQuote.estimated_fees[].network_fee_details.network`
* Add support for new value `sepa_instant` on enum `V2.MoneyManagement.OutboundPaymentQuote.to.payout_method_options.bank_account.preferred_networks`
* Add support for new value `sepa_instant` on enum `V2.MoneyManagement.OutboundTransfer.to.payout_method_options.bank_account.preferred_networks`
* Add support for `spending_mandate` on `V2.MoneyManagement.ReceivedDebit.bank_transfer` and `V2\MoneyManagement\ReceivedDebit.all().$params`
* Add support for new values `debits_disabled`, `no_mandate`, and `transaction_limit_exceeded` on enum `V2.MoneyManagement.ReceivedDebit.status_details.failed.reason`
* ⚠️ Remove support for `identity` on `V2.Signals.AccountActivity.account_details.data` and `V2\Signals\AccountActivity.create().$params.account_detail.datum`
* Add support for `additional_details` on `V2.Signals.AccountEvaluation.evaluated_signals.fraudulent_website` and `V2.Signals.AccountSignal.fraudulent_website`
* ⚠️ Remove support for `details` on `V2.Signals.AccountEvaluation.evaluated_signals.fraudulent_website` and `V2.Signals.AccountSignal.fraudulent_website`
* Add support for `created` and `latest_per_type` on `V2\Signals\AccountSignal.all().$params`
* ⚠️ Change `V2\Signals\AccountSignal.all().$params.account_details` to be required
* Add support for `test_clock` on `CannotProceedException`
* Add support for event notifications `V2BillingContractActivatedEvent`, `V2BillingContractCanceledEvent`, `V2BillingContractCollectionBlockedEvent`, `V2BillingContractCollectionCurrentEvent`, `V2BillingContractCollectionPastDueEvent`, `V2BillingContractCollectionUnpaidEvent`, `V2BillingContractCreatedEvent`, `V2BillingContractEndedEvent`, and `V2BillingContractUpdatedEvent` with related object `V2.Billing.Contract`
* Add support for event notifications `V2BillingContractTermCreatedEvent`, `V2BillingContractTermDeletedEvent`, `V2BillingContractTermPricingOverrideEndedEvent`, `V2BillingContractTermPricingOverrideStartedEvent`, `V2BillingContractTermRecurringPriceEndedEvent`, `V2BillingContractTermRecurringPriceStartedEvent`, `V2BillingContractTermScheduledFeeServicePeriodEndedEvent`, `V2BillingContractTermScheduledFeeServicePeriodStartedEvent`, and `V2BillingContractTermUpdatedEvent` with related object `V2.Billing.ContractTerm`
* Add support for event notifications `V2MoneyManagementSpendingMandateCanceledEvent`, `V2MoneyManagementSpendingMandateCreatedEvent`, and `V2MoneyManagementSpendingMandateUpdatedEvent` with related object `V2.MoneyManagement.SpendingMandate`
* Add support for event notifications `V2PaymentsOffSessionPaymentAttemptFailedEvent`, `V2PaymentsOffSessionPaymentAttemptStartedEvent`, `V2PaymentsOffSessionPaymentCanceledEvent`, `V2PaymentsOffSessionPaymentCreatedEvent`, `V2PaymentsOffSessionPaymentFailedEvent`, `V2PaymentsOffSessionPaymentPausedEvent`, `V2PaymentsOffSessionPaymentResumedEvent`, and `V2PaymentsOffSessionPaymentSucceededEvent` with related object `V2.Payments.OffSessionPayment`
* Add support for error type `FxQuoteExpiredException`
* Add support for error code `billing_cycle_anchor_invalid_timestamp` on `QuotePreviewInvoice.last_finalization_error`
