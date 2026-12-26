<?php

// File generated from our OpenAPI spec

namespace Stripe\Radar;

/**
 * Payment Evaluations represent the risk lifecycle of an externally processed payment. It includes the Radar risk score from Stripe, payment outcome taken by the merchant or processor, and any post transaction events, such as refunds or disputes. See the <a href="/radar/multiprocessor">Radar API guide</a> for integration steps.
 *
 * @property string $id Unique identifier for the object.
 * @property string $object String representing the object's type. Objects of the same type share the same value.
 * @property null|(object{name_verification?: (object{outcome: string}&\Stripe\StripeObject)}&\Stripe\StripeObject) $additional_details
 * @property null|(object{data?: null|(object{ip: string, pasted_fields: null|string[], referrer: null|string, time_on_page_ms: null|int, user_agent: string}&\Stripe\StripeObject), radar_session: null|string}&\Stripe\StripeObject) $client_device_metadata_details Client device metadata attached to this payment evaluation.
 * @property int $created_at Time at which the object was created. Measured in seconds since the Unix epoch.
 * @property null|(object{customer: null|string, customer_account: null|string, email: null|string, name: null|string, phone: null|string}&\Stripe\StripeObject) $customer_details Customer details attached to this payment evaluation.
 * @property null|((object{dispute_opened?: (object{amount: int, currency: string, reason: string}&\Stripe\StripeObject), early_fraud_warning_received?: (object{fraud_type: string}&\Stripe\StripeObject), occurred_at: int, refunded?: (object{amount: int, currency: string, reason: string}&\Stripe\StripeObject), type: string, user_intervention_raised?: (object{custom?: (object{type: string}&\Stripe\StripeObject), key: string, type: string}&\Stripe\StripeObject), user_intervention_resolved?: (object{key: string, outcome: null|string}&\Stripe\StripeObject)}&\Stripe\StripeObject))[] $events Event information associated with the payment evaluation, such as refunds, dispute, early fraud warnings, or user interventions.
 * @property bool $livemode If the object exists in live mode, the value is <code>true</code>. Otherwise, the value is <code>false</code>, including for objects in a sandbox.
 * @property null|\Stripe\StripeObject $metadata Set of <a href="https://docs.stripe.com/api/metadata">key-value pairs</a> that you can attach to an object. This can be useful for storing additional information about the object in a structured format.
 * @property null|(object{merchant_blocked?: (object{reason: string}&\Stripe\StripeObject), payment_intent_id?: string, rejected?: (object{card?: (object{address_line1_check: string, address_postal_code_check: string, cvc_check: string, reason: string}&\Stripe\StripeObject)}&\Stripe\StripeObject), succeeded?: (object{card?: (object{address_line1_check: string, address_postal_code_check: string, cvc_check: string}&\Stripe\StripeObject)}&\Stripe\StripeObject), type: string}&\Stripe\StripeObject) $outcome Indicates the final outcome for the payment evaluation.
 * @property null|(object{amount: int, currency: string, description: null|string, money_movement_details: null|(object{card: null|(object{customer_presence: null|string, payment_type: null|string}&\Stripe\StripeObject), money_movement_type: string, sepa_debit?: null|(object{creditor_id: null|string, customer_presence: null|string, payment_type: null|string}&\Stripe\StripeObject), us_bank_account?: null|(object{customer_presence: null|string, payment_type: null|string}&\Stripe\StripeObject)}&\Stripe\StripeObject), payment_method_details: null|(object{billing_details: null|(object{address: (object{city: null|string, country: null|string, line1: null|string, line2: null|string, postal_code: null|string, state: null|string}&\Stripe\StripeObject), email: null|string, name: null|string, phone: null|string}&\Stripe\StripeObject), card?: null|(object{exp_month: int, exp_year: int, first6: string, last4: string}&\Stripe\StripeObject), cashapp?: null|(object{buyer_id: string, cashtag: null|string}&\Stripe\StripeObject), payment_method: string|\Stripe\PaymentMethod, paypal?: null|(object{country: null|string, payer_email: string, payer_id: string, payer_name: null|string}&\Stripe\StripeObject), type?: null|string}&\Stripe\StripeObject), shipping_details: null|(object{address: (object{city: null|string, country: null|string, line1: null|string, line2: null|string, postal_code: null|string, state: null|string}&\Stripe\StripeObject), name: null|string, phone: null|string}&\Stripe\StripeObject), statement_descriptor: null|string}&\Stripe\StripeObject) $payment_details Payment details attached to this payment evaluation.
 * @property string $recommended_action Recommended action for this payment based on its evaluated signals and rules.
 * @property null|string[] $requested_signals The signals requested for this payment evaluation. Only returned when creating a payment evaluation. Includes the default signal list when <code>requested_signals</code> is omitted from the request.
 * @property null|(object{dependencies?: null|(object{card: null|string[]}&\Stripe\StripeObject), matched: null|(Rule|string)[], pending?: null|(Rule|string)[], selected: null|Rule|string, status?: string}&\Stripe\StripeObject) $rules Details about Radar Rules associated with the payment evaluation.
 * @property (object{bank_initiated_return?: (object{evaluated_at: int, risk_level: string, score: null|float}&\Stripe\StripeObject), bot: null|(object{evaluated_at: int, risk_level: string, score: null|float}&\Stripe\StripeObject), card_testing: null|(object{evaluated_at: int, risk_level: string, score: null|float}&\Stripe\StripeObject), early_fraud_warning: null|(object{evaluated_at: int, risk_level: string, score: null|float}&\Stripe\StripeObject), fraudulent_dispute: null|(object{evaluated_at: int, risk_level: string, score: null|float}&\Stripe\StripeObject), fraudulent_payment: (object{evaluated_at: int, risk_level: string, score: null|float}&\Stripe\StripeObject)}&\Stripe\StripeObject) $signals Collection of signals for this payment evaluation.
 */
class PaymentEvaluation extends \Stripe\ApiResource
{
    const OBJECT_NAME = 'radar.payment_evaluation';

    const RECOMMENDED_ACTION_BLOCK = 'block';
    const RECOMMENDED_ACTION_CONTINUE = 'continue';
    const RECOMMENDED_ACTION_CONTINUE_WITH_MANUAL_REVIEW = 'continue_with_manual_review';
    const RECOMMENDED_ACTION_REQUEST_THREE_D_SECURE = 'request_three_d_secure';
    const RECOMMENDED_ACTION_REROUTE = 'reroute';

    /**
     * Request a Radar API fraud risk score from Stripe for a payment before sending it
     * for external processor authorization.
     *
     * @param null|array{client_device_metadata_details?: array{data?: array{ip: string, pasted_fields?: string[], referrer?: string, time_on_page_ms?: int, user_agent: string}, radar_session?: string}, customer_details: array{customer?: string, customer_account?: string, email?: string, name?: string, phone?: string}, expand?: string[], metadata?: array<string, string>, payment_details: array{amount: int, currency: string, description?: string, money_movement_details?: array{card?: array{customer_presence?: string, payment_type?: string}, money_movement_type: string, sepa_debit?: array{creditor_id?: string, customer_presence?: string, payment_type?: string}, us_bank_account?: array{customer_presence?: string, payment_type?: string}}, payment_method_details: array{billing_details?: array{address?: array{city?: string, country?: string, line1?: string, line2?: string, postal_code?: string, state?: string}, email?: string, name?: string, phone?: string}, card?: array{cvc?: string, exp_month: int, exp_year: int, first6?: string, last4?: string, number?: string}, cashapp?: array{buyer_id: string, cashtag?: string}, payment_method?: string, paypal?: array{country?: string, payer_email: string, payer_id: string, payer_name?: string}, type?: string}, shipping_details?: array{address?: array{city?: string, country?: string, line1?: string, line2?: string, postal_code?: string, state?: string}, name?: string, phone?: string}, statement_descriptor?: string}, requested_signals?: string[]} $params
     * @param null|array|string $options
     *
     * @return PaymentEvaluation the created resource
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public static function create(
        $params = null,
        #[\SensitiveParameter]
        $options = null
    ) {
        $options = \Stripe\Util\RequestOptions::protect($options);
        self::_validateParams($params);
        $url = static::classUrl();

        list($response, $opts) = static::_staticRequest('post', $url, $params, $options);
        $obj = \Stripe\Util\Util::convertToStripeObject($response->json, $opts);
        $obj->setLastResponse($response);

        return $obj;
    }
}
