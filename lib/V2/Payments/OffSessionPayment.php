<?php

// File generated from our OpenAPI spec

namespace Stripe\V2\Payments;

/**
 * An OffSessionPayment allows you to create your own payment flow for recurring and unscheduled payments. In a single API request, you can
 * initiate a payment and leverage Stripe's AI-powered <a href="https://docs.stripe.com/payments/off-session-payments/smart-retries">Smart Retries</a>
 * to choose the best times to retry failures to increase the chance of a successful payment.
 * To properly interface with OffSessionPayments, we recommend setting up an event destination to listen to webhook notifications, as the
 * OffSessionPayment will transition through its lifecycle asynchronously.
 * Related guide: <a href="https://docs.stripe.com/payments/off-session-payments">Off-Session Payments API</a>.
 *
 * @property string $id Unique identifier for the object.
 * @property string $object String representing the object's type. Objects of the same type share the same value of the object field.
 * @property null|(object{discount_amount?: int, error?: (object{code?: string, message?: string}&\Stripe\StripeObject), line_items: (object{discount_amount?: int, product_code?: string, product_name: string, quantity: int, tax?: (object{total_tax_amount?: int}&\Stripe\StripeObject), unit_cost: int, unit_of_measure?: string}&\Stripe\StripeObject)[], shipping?: (object{amount?: int, from_postal_code?: string, to_postal_code?: string}&\Stripe\StripeObject), tax?: (object{total_tax_amount?: int}&\Stripe\StripeObject)}&\Stripe\StripeObject) $amount_details Provides industry-specific information about the amount.
 * @property \Stripe\StripeObject $amount_total The total amount to collect, including tax when applicable.
 * @property null|string $application The application associated with this OffSessionPayment.
 * @property null|\Stripe\StripeObject $application_fee_amount_requested The amount of the application fee requested to be applied to the payment.
 * @property null|(object{enabled: bool, liability?: (object{type: string}&\Stripe\StripeObject)}&\Stripe\StripeObject) $automatic_tax Details about automatic tax calculation.
 * @property string $created Creation time of the OffSessionPayment. Represented as a RFC 3339 date &amp; time UTC value in millisecond precision, for example: 2022-09-18T13:22:18.123Z.
 * @property string $currency Three-letter ISO currency code, in lowercase.
 * @property null|string $customer ID of the Customer to which this OffSessionPayment belongs, if one exists.
 * @property null|string $customer_account ID of the Account representing the customer to which this OffSessionPayment belongs, if one exists.
 * @property null|string $description An arbitrary string attached to the object. Often useful for displaying to users.
 * @property null|string $failure_reason The reason why the OffSessionPayment failed.
 * @property null|string $future_payment_context ID of the FuturePaymentContext associated with this OffSessionPayment, if one exists.
 * @property null|(object{one_time_price: (object{description?: string, items: (object{key: string, price: string, quantity: int}&\Stripe\StripeObject)[], metadata?: \Stripe\StripeObject}&\Stripe\StripeObject), type: string}&\Stripe\StripeObject)[] $items The persisted item groups for this OffSessionPayment, in their original order. Null for raw-amount payments.
 * @property null|string $latest_payment_attempt_record Payment attempt record for the latest attempt, if one exists.
 * @property null|(object{failure_details?: (object{code?: string, message?: string}&\Stripe\StripeObject), payment_method_details?: (object{card?: (object{authorization_code?: string, decline_code?: string, network_advice_code?: string, network_decline_code?: string}&\Stripe\StripeObject)}&\Stripe\StripeObject), processor_details?: (object{stripe?: (object{charge?: string}&\Stripe\StripeObject)}&\Stripe\StripeObject)}&\Stripe\StripeObject) $latest_payment_attempt_record_details Details from the latest Payment Attempt Record, if one exists.
 * @property bool $livemode Has the value true if the object exists in live mode or the value false if the object exists in test mode.
 * @property \Stripe\StripeObject $metadata Set of <a href="https://docs.stripe.com/api/metadata">key-value pairs</a> that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Learn more about <a href="https://docs.stripe.com/payments/payment-intents#storing-information-in-metadata">storing information in metadata</a>.
 * @property null|string $on_behalf_of The account (if any) for which the funds of the OffSessionPayment are intended.
 * @property null|(object{customer_reference?: string, order_reference?: string}&\Stripe\StripeObject) $payment_details Provides industry-specific information about the payment.
 * @property string $payment_method ID of the payment method used in this OffSessionPayment.
 * @property null|string $payment_record Payment record associated with the OffSessionPayment.
 * @property (object{enabled: bool}&\Stripe\StripeObject) $payments_orchestration Details about the payments orchestration configuration.
 * @property null|(object{presentment_currency: string}&\Stripe\StripeObject) $presentment_details Presentment currency configured on the associated FuturePaymentContext, available regardless of payment progress. Null when the context has no Adaptive Pricing configuration.
 * @property (object{attempts: int, enabled: bool, retry_policy?: string}&\Stripe\StripeObject) $retries Retry configuration and attempts for this OffSessionPayment.
 * @property null|string $statement_descriptor Text that appears on the customer's statement as the statement descriptor for a non-card charge. This value overrides the account's default statement descriptor. For information about requirements, including the 22-character limit, see the <a href="https://docs.stripe.com/get-started/account/statement-descriptors">Statement Descriptor docs</a>.
 * @property null|string $statement_descriptor_suffix Provides information about a card charge. Concatenated to the account's <a href="https://docs.stripe.com/get-started/account/statement-descriptors#static">statement descriptor prefix</a> to form the complete statement descriptor that appears on the customer's statement.
 * @property string $status Status of this OffSessionPayment, one of <code>pending_initial_attempt</code>, <code>pending_retry</code>, <code>processing</code>, <code>failed</code>, <code>canceled</code>, <code>succeeded</code>, or <code>paused</code>.
 * @property null|string $target_date Provides a way to schedule deferred payments for cards and debits, in YYYY-MM-DD format.
 * @property null|string $test_clock Test clock that can be used to advance the retry attempts in a sandbox.
 * @property null|(object{amount_subtotal: \Stripe\StripeObject, amount_tax?: \Stripe\StripeObject}&\Stripe\StripeObject) $total_details Subtotal and tax for an itemized OffSessionPayment. Null for raw-amount payments.
 * @property null|(object{amount?: int, destination: string}&\Stripe\StripeObject) $transfer_data The data that automatically creates a Transfer after the payment finalizes. Learn more about the use case for <a href="https://docs.stripe.com/payments/connected-accounts">connected accounts</a>.
 */
class OffSessionPayment extends \Stripe\ApiResource
{
    const OBJECT_NAME = 'v2.payments.off_session_payment';

    const FAILURE_REASON_CUSTOMER_INVALID = 'customer_invalid';
    const FAILURE_REASON_EXCEEDED_RETRY_WINDOW = 'exceeded_retry_window';
    const FAILURE_REASON_NO_VALID_PAYMENT_METHOD = 'no_valid_payment_method';
    const FAILURE_REASON_PAYMENT_METHOD_CURRENCY_INVALID = 'payment_method_currency_invalid';
    const FAILURE_REASON_REJECTED_BY_PARTNER = 'rejected_by_partner';
    const FAILURE_REASON_RETRIES_EXHAUSTED = 'retries_exhausted';

    const STATUS_CANCELED = 'canceled';
    const STATUS_FAILED = 'failed';
    const STATUS_PAUSED = 'paused';
    const STATUS_PENDING_INITIAL_ATTEMPT = 'pending_initial_attempt';
    const STATUS_PENDING_RETRY = 'pending_retry';
    const STATUS_PROCESSING = 'processing';
    const STATUS_SUCCEEDED = 'succeeded';
}
