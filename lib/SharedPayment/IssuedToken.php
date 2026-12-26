<?php

// File generated from our OpenAPI spec

namespace Stripe\SharedPayment;

/**
 * A SharedPaymentIssuedToken is a limited-use reference to a PaymentMethod that you create on your server. Sharing it with another Stripe account (the seller) lets that account process a payment on Stripe with your account's PaymentMethod, or forward a usable credential to process the payment off-Stripe.
 *
 * {% if $features.spt_issuer_scoped_creation_lifecycle %}
 * With Vault for agents you can also create a token that you resolve yourself. To do this, omit <code>seller_details</code> or supply your account's own network business profile.
 * {% /if %}
 *
 * @property string $id Unique identifier for the object.
 * @property string $object String representing the object's type. Objects of the same type share the same value.
 * @property int $created Time at which the object was created. Measured in seconds since the Unix epoch.
 * @property null|int $deactivated_at Time at which this SharedPaymentIssuedToken was deactivated.
 * @property null|string $deactivated_reason The reason why the SharedPaymentIssuedToken has been deactivated.
 * @property bool $livemode If the object exists in live mode, the value is <code>true</code>. Otherwise, the value is <code>false</code>, including for objects in a sandbox.
 * @property null|(object{confirm_otp?: null|(object{auth_method_id: string}&\Stripe\StripeObject), initiate_otp?: null|(object{auth_methods: ((object{id: string, masked_destination: null|string, type: string}&\Stripe\StripeObject))[]}&\Stripe\StripeObject), redirect_to_url: null|(object{return_url: string, url: string}&\Stripe\StripeObject), type: string, use_stripe_sdk: null|(object{value: string}&\Stripe\StripeObject)}&\Stripe\StripeObject) $next_action If present, describes the action required to make this <code>SharedPaymentIssuedToken</code> usable for payments. Present when the token is in <code>requires_action</code> state.
 * @property string $payment_method ID of an existing PaymentMethod.
 * @property null|(object{customer: string, customer_account: null|string, referral_fee_percent: float}&\Stripe\StripeObject) $referral_fee_details Referral fee details of the SharedPaymentIssuedToken.
 * @property null|string $return_url If the customer does not exit their browser while authenticating, they will be redirected to this specified URL after completion.
 * @property null|(object{insights: (object{bot?: null|(object{recommended_action: string, score: float}&\Stripe\StripeObject), card_issuer_decline?: null|(object{recommended_action: string, score: float}&\Stripe\StripeObject), card_testing?: null|(object{recommended_action: string, score: float}&\Stripe\StripeObject), fraudulent_dispute: null|(object{recommended_action: string, score: int}&\Stripe\StripeObject), stolen_card?: null|(object{recommended_action: string, score: int}&\Stripe\StripeObject)}&\Stripe\StripeObject)}&\Stripe\StripeObject) $risk_details Risk details of the SharedPaymentIssuedToken.
 * @property null|(object{external_id: string, network_business_profile: string}&\Stripe\StripeObject) $seller_details Seller details of the SharedPaymentIssuedToken, including network_id and external_id.
 * @property null|string $setup_future_usage Indicates that you intend to save the PaymentMethod of this SharedPaymentToken to a customer later.
 * @property null|\Stripe\StripeObject $shared_metadata Metadata about the SharedPaymentIssuedToken.
 * @property null|string $status Status of this SharedPaymentIssuedToken, one of <code>active</code>, <code>requires_action</code>, or <code>deactivated</code>.
 * @property null|(object{amount_captured: null|(object{currency: string, value: int}&\Stripe\StripeObject)}&\Stripe\StripeObject) $usage_details Usage details of the SharedPaymentIssuedToken
 * @property null|(object{currency: string, expires_at: null|int, max_amount: int, recurring?: null|(object{interval: string, interval_count: int}&\Stripe\StripeObject), recurring_interval?: null|string}&\Stripe\StripeObject) $usage_limits Usage limits of the SharedPaymentIssuedToken.
 * @property null|bool $use_stripe_sdk Set to true when using Stripe.js, iOS, or Android client-side SDKs to handle next actions.
 */
class IssuedToken extends \Stripe\ApiResource
{
    const OBJECT_NAME = 'shared_payment.issued_token';

    const DEACTIVATED_REASON_CONSUMED = 'consumed';
    const DEACTIVATED_REASON_EXPIRED = 'expired';
    const DEACTIVATED_REASON_RESOLVED = 'resolved';
    const DEACTIVATED_REASON_REVOKED = 'revoked';

    const STATUS_ACTIVE = 'active';
    const STATUS_DEACTIVATED = 'deactivated';
    const STATUS_REQUIRES_ACTION = 'requires_action';

    /**
     * Creates a SharedPaymentIssuedToken.
     *
     * @param null|array{expand?: string[], issuing_card?: string, payment_method?: string, referral_fee_details?: array{customer?: string, customer_account?: string, referral_fee_percent: float}, return_url?: string, seller_details?: array{external_id?: string, network_business_profile?: string}, setup_future_usage?: string, shared_metadata?: array<string, string>, usage_limits?: array{currency: string, expires_at?: int, max_amount: int, recurring?: array{interval: string, interval_count?: int}, recurring_interval?: string}, use_stripe_sdk?: bool} $params
     * @param null|array|string $options
     *
     * @return IssuedToken the created resource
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

    /**
     * Retrieves an existing SharedPaymentIssuedToken object.
     *
     * @param array|string $id the ID of the API resource to retrieve, or an options array containing an `id` key
     * @param null|array|string $opts
     *
     * @return IssuedToken
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public static function retrieve(
        $id,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);
        $opts = \Stripe\Util\RequestOptions::parse($opts);
        $instance = new static($id, $opts);
        $instance->refresh();

        return $instance;
    }

    /**
     * @param null|array $params
     * @param null|array|string $opts
     *
     * @return IssuedToken the revoked issued token
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function revoke(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);
        $url = $this->instanceUrl() . '/revoke';
        list($response, $opts) = $this->_request('post', $url, $params, $opts);
        $this->refreshFrom($response, $opts);

        return $this;
    }
}
