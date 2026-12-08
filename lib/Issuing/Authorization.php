<?php

// File generated from our OpenAPI spec

namespace Stripe\Issuing;

/**
 * When an <a href="https://docs.stripe.com/issuing">issued card</a> is used to make a purchase, an Issuing <code>Authorization</code>
 * object is created. <a href="https://docs.stripe.com/issuing/purchases/authorizations">Authorizations</a> must be approved for the
 * purchase to be completed successfully.
 *
 * Related guide: <a href="https://docs.stripe.com/issuing/purchases/authorizations">Issued card authorizations</a>
 *
 * @property string $id Unique identifier for the object.
 * @property string $object String representing the object's type. Objects of the same type share the same value.
 * @property int $amount The total amount that was authorized or rejected. This amount is in <code>currency</code> and in the <a href="https://stripe.com/docs/currencies#zero-decimal">smallest currency unit</a>. <code>amount</code> should be the same as <code>merchant_amount</code>, unless <code>currency</code> and <code>merchant_currency</code> are different.
 * @property null|(object{atm_fee: null|int, cashback_amount: null|int}&\Stripe\StripeObject) $amount_details Detailed breakdown of amount components. These amounts are denominated in <code>currency</code> and in the <a href="https://docs.stripe.com/currencies#zero-decimal">smallest currency unit</a>.
 * @property bool $approved Whether the authorization has been approved.
 * @property null|(object{location_descriptor?: null|string, name_descriptor?: null|string}&\Stripe\StripeObject) $atm_data Details about ATM activity, such as the ATM name and location. Present only for ATM transactions (MCC 6011) on supported networks; null otherwise.
 * @property string $authorization_method How the card details were provided.
 * @property null|(object{account_type: string, available_balance: int, currency: string, current_balance: int}&\Stripe\StripeObject) $balance_response
 * @property \Stripe\BalanceTransaction[] $balance_transactions List of balance transactions associated with this authorization.
 * @property Card $card You can <a href="https://docs.stripe.com/issuing">create physical or virtual cards</a> that are issued to cardholders.
 * @property null|string $card_presence Whether the card was present at the point of sale for the authorization.
 * @property null|Cardholder|string $cardholder The cardholder to whom this authorization belongs.
 * @property int $created Time at which the object was created. Measured in seconds since the Unix epoch.
 * @property null|((object{crypto_transaction_confirmed: null|(object{amount: string, amount_mcc_upcharged: null|string, chain: string, confirmed_at: int, currency: string, fees: (object{amount: string, currency: string, type: string}&\Stripe\StripeObject)[], from_address: string, memo: null|string, to_address: string, transaction_hash: string}&\Stripe\StripeObject), crypto_transaction_failed: null|(object{amount: string, amount_mcc_upcharged: null|string, chain: string, currency: string, failed_at: int, failure_reason: string, fees: (object{amount: string, currency: string, type: string}&\Stripe\StripeObject)[], from_address: string, memo: null|string, to_address: null|string, transaction_hash: null|string}&\Stripe\StripeObject), type: string}&\Stripe\StripeObject))[] $crypto_transactions Array of onchain crypto transactions linked to this resource.
 * @property string $currency The currency of the cardholder. This currency can be different from the currency presented at authorization and the <code>merchant_currency</code> field on this authorization. Three-letter <a href="https://www.iso.org/iso-4217-currency-codes.html">ISO currency code</a>, in lowercase. Must be a <a href="https://stripe.com/docs/currencies">supported currency</a>.
 * @property null|(object{merchant: null|(object{data_sources: string[], industry: (object{id: string, names: string[]}&\Stripe\StripeObject), location: null|(object{address: null|(object{city: null|string, country: string, line1: null|string, line2: null|string, postal_code: null|string, state: null|string}&\Stripe\StripeObject), coordinates: null|(object{latitude: null|float, longitude: null|float}&\Stripe\StripeObject)}&\Stripe\StripeObject), logo: null|string, name: null|string, phone: null|string, spade: null|(object{counterparty_id: null|string, location_id: null|string}&\Stripe\StripeObject), url: null|string}&\Stripe\StripeObject), third_parties: null|((object{data_sources: string[], logo: null|string, name: null|string, spade: null|(object{third_party_id: null|string}&\Stripe\StripeObject), type: string}&\Stripe\StripeObject))[]}&\Stripe\StripeObject) $enriched_merchant_data Enriched merchant data for this authorization.
 * @property null|(object{cardholder_prompt_data: null|(object{alphanumeric_id: null|string, driver_id: null|string, odometer: null|int, unspecified_id: null|string, user_id: null|string, vehicle_number: null|string}&\Stripe\StripeObject), purchase_type: null|string, reported_breakdown: null|(object{fuel: null|(object{gross_amount_decimal: null|string}&\Stripe\StripeObject), non_fuel: null|(object{gross_amount_decimal: null|string}&\Stripe\StripeObject), tax: null|(object{local_amount_decimal: null|string, national_amount_decimal: null|string}&\Stripe\StripeObject)}&\Stripe\StripeObject), service_type: null|string}&\Stripe\StripeObject) $fleet Fleet-specific information for authorizations using Fleet cards.
 * @property null|(object{product_eligibility_inquiry?: null|string, secondary_credentials?: (object{funding?: string, key?: string}&\Stripe\StripeObject)[], selected_secondary?: null|string}&\Stripe\StripeObject) $flexible_credential Details about the flexible credential options for this authorization. This is only populated when enrolled to flex credentials
 * @property null|((object{channel: string, status: string, undeliverable_reason: null|string}&\Stripe\StripeObject))[] $fraud_challenges Fraud challenges sent to the cardholder, if this authorization was declined for fraud risk reasons.
 * @property null|(object{industry_product_code: null|string, quantity_decimal: null|string, type: null|string, unit: null|string, unit_cost_decimal: null|string}&\Stripe\StripeObject) $fuel Information about fuel that was purchased with this transaction. Typically this information is received from the merchant after the authorization has been approved and the fuel dispensed.
 * @property null|((object{industry_product_code: null|string, quantity_decimal: null|string, type: null|string, unit: null|string, unit_cost_decimal: null|string}&\Stripe\StripeObject))[] $fuels Information about the list of fuel items that were purchased with this transaction. Typically this information is received from the merchant after the authorization has been approved and the fuel dispensed.
 * @property null|(object{clinic_amount?: null|int, currency?: string, dental_amount?: null|int, prescription_amount?: null|int, purchase_type?: null|string, total_qualified_amount?: int, verification_status?: string, vision_amount?: null|int}&\Stripe\StripeObject) $healthcare Details about the IIAS FSA/HSA healthcare amounts on this authorization.
 * @property bool $livemode If the object exists in live mode, the value is <code>true</code>. Otherwise, the value is <code>false</code>, including for objects in a sandbox.
 * @property int $merchant_amount The total amount that was authorized or rejected. This amount is in the <code>merchant_currency</code> and in the <a href="https://stripe.com/docs/currencies#zero-decimal">smallest currency unit</a>. <code>merchant_amount</code> should be the same as <code>amount</code>, unless <code>merchant_currency</code> and <code>currency</code> are different.
 * @property null|float $merchant_amount_exchange_rate The exchange rate used by the network to convert the <code>merchant_amount</code> to <code>amount</code>. The <code>merchant_amount</code> multiplied with this rate will equal to the <code>amount</code>.
 * @property string $merchant_currency The local currency that was presented to the cardholder for the authorization. This currency can be different from the cardholder currency and the <code>currency</code> field on this authorization. Three-letter <a href="https://www.iso.org/iso-4217-currency-codes.html">ISO currency code</a>, in lowercase. Must be a <a href="https://stripe.com/docs/currencies">supported currency</a>.
 * @property (object{category: string, category_code: string, city: null|string, country: null|string, name: null|string, network_id: string, payment_facilitator_id?: null|string, postal_code: null|string, state: null|string, sub_merchant_id?: null|string, tax_id: null|string, terminal_id: null|string, url: null|string}&\Stripe\StripeObject) $merchant_data
 * @property \Stripe\StripeObject $metadata Set of <a href="https://docs.stripe.com/api/metadata">key-value pairs</a> that you can attach to an object. This can be useful for storing additional information about the object in a structured format.
 * @property null|(object{acquiring_institution_country?: null|string, acquiring_institution_id: null|string, retrieval_reference_number?: null|string, system_trace_audit_number: null|string, transaction_id: null|string}&\Stripe\StripeObject) $network_data Details about the authorization, such as identifiers, set by the card network.
 * @property null|(object{amount: int, amount_details: null|(object{atm_fee: null|int, cashback_amount: null|int}&\Stripe\StripeObject), currency: string, hold_amount?: null|(object{currency: string, value: int}&\Stripe\StripeObject), hold_amount_details?: null|(object{estimated_fee: null|(object{currency: string, value: int}&\Stripe\StripeObject), estimated_fee_details: null|((object{amount: (object{currency: string, value: int}&\Stripe\StripeObject), charged_by: (object{application: null|(object{feature_name: string}&\Stripe\StripeObject), type: string}&\Stripe\StripeObject), type: string}&\Stripe\StripeObject))[], network: (object{currency: string, value: int}&\Stripe\StripeObject), reserve: null|(object{currency: string, value: int}&\Stripe\StripeObject)}&\Stripe\StripeObject), is_amount_controllable: bool, merchant_amount: int, merchant_currency: string, network_risk_score: null|int}&\Stripe\StripeObject) $pending_request The pending authorization request. This field will only be non-null during an <code>issuing_authorization.request</code> webhook.
 * @property null|string $pos_condition The point-of-sale initiation condition. This is null when the card network did not provide one.
 * @property null|(object{anticipated_amount: null|int, anticipated_currency: null|string}&\Stripe\StripeObject) $product_eligibility_inquiry Details about the authorization specific to product eligibility inquiries. This field is only populated for <code>product_eligibility_inquiry</code> type authorizations.
 * @property null|(object{status: string}&\Stripe\StripeObject) $redaction Redaction status of this authorization. If the authorization is not redacted, this field will be null.
 * @property ((object{amount: int, amount_details: null|(object{atm_fee: null|int, cashback_amount: null|int}&\Stripe\StripeObject), approved: bool, authorization_code: null|string, created: int, currency: string, hold_amount?: null|(object{currency: string, value: int}&\Stripe\StripeObject), hold_amount_details?: null|(object{estimated_fee: null|(object{currency: string, value: int}&\Stripe\StripeObject), estimated_fee_details: null|((object{amount: (object{currency: string, value: int}&\Stripe\StripeObject), charged_by: (object{application: null|(object{feature_name: string}&\Stripe\StripeObject), type: string}&\Stripe\StripeObject), type: string}&\Stripe\StripeObject))[], network: (object{currency: string, value: int}&\Stripe\StripeObject), reserve: null|(object{currency: string, value: int}&\Stripe\StripeObject)}&\Stripe\StripeObject), merchant_amount: int, merchant_currency: string, network_data?: null|(object{trace_id: null|(object{banknet_reference_number: null|string, financial_network_code: null|string, network_date: null|string}&\Stripe\StripeObject)}&\Stripe\StripeObject), network_response_code?: null|string, network_risk_score: null|int, reason: string, reason_message: null|string, requested_at: null|int}&\Stripe\StripeObject))[] $request_history History of every time a <code>pending_request</code> authorization was approved/declined, either by you directly or by Stripe (e.g. based on your spending_controls). If the merchant changes the authorization by performing an incremental authorization, you can look at this field to see the previous requests for the authorization. This field can be helpful in determining why a given authorization was approved/declined.
 * @property string $status The current status of the authorization in its lifecycle.
 * @property null|(object{cardholder_verification_result: null|string}&\Stripe\StripeObject) $terminal_data Details about the cardholder verification outcome at the terminal.
 * @property null|string|Token $token <a href="https://docs.stripe.com/api/issuing/tokens/object">Token</a> object used for this authorization. If a network token was not used for this authorization, this field will be null.
 * @property null|(object{card: string, created: int, device_fingerprint?: string, network_data?: (object{device?: (object{device_id?: null|string, ip_address?: string, language?: string, phone_number?: string}&\Stripe\StripeObject), mastercard?: (object{card_reference_id?: string, token_reference_id: string, token_requestor_id: string}&\Stripe\StripeObject), type: string, visa?: (object{card_reference_id?: string, token_decision_recommendation?: null|string, token_reference_id: string, token_requestor_id: string, token_risk_score?: string, token_service_provider_id?: null|string}&\Stripe\StripeObject), wallet_provider?: (object{account_trust_score?: int, card_number_source?: string, device_trust_score?: int, reason_codes?: string[], suggested_decision?: string}&\Stripe\StripeObject)}&\Stripe\StripeObject), provisioning_decision?: null|string, token_type?: null|string}&\Stripe\StripeObject) $token_details
 * @property Transaction[] $transactions List of <a href="https://docs.stripe.com/api/issuing/transactions">transactions</a> associated with this authorization.
 * @property null|(object{received_credits: string[], received_debits: string[], transaction: null|string}&\Stripe\StripeObject) $treasury <a href="https://docs.stripe.com/api/treasury">Treasury</a> details related to this authorization if it was created on a <a href="https://docs.stripe.com/api/treasury/financial_accounts">FinancialAccount</a>.
 * @property null|string $type The type of the authorization, whether it is for a payment or another type.
 * @property (object{address_line1_check: string, address_postal_code_check: string, authentication_exemption: null|(object{claimed_by: string, type: string}&\Stripe\StripeObject), cvc_check: string, expiry_check: string, postal_code: null|string, three_d_secure: null|(object{result: string}&\Stripe\StripeObject)}&\Stripe\StripeObject) $verification_data
 * @property null|bool $verified_by_fraud_challenge Whether the authorization bypassed fraud risk checks because the cardholder has previously completed a fraud challenge on a similar high-risk authorization from the same merchant.
 * @property null|string $wallet The digital wallet used for this transaction. One of <code>apple_pay</code>, <code>google_pay</code>, or <code>samsung_pay</code>. Will populate as <code>null</code> when no digital wallet was utilized.
 */
class Authorization extends \Stripe\ApiResource
{
    const OBJECT_NAME = 'issuing.authorization';

    use \Stripe\ApiOperations\Update;

    const AUTHORIZATION_METHOD_CHIP = 'chip';
    const AUTHORIZATION_METHOD_CONTACTLESS = 'contactless';
    const AUTHORIZATION_METHOD_KEYED_IN = 'keyed_in';
    const AUTHORIZATION_METHOD_ONLINE = 'online';
    const AUTHORIZATION_METHOD_SWIPE = 'swipe';

    const CARD_PRESENCE_NOT_PRESENT = 'not_present';
    const CARD_PRESENCE_PRESENT = 'present';

    const POS_CONDITION_ACCOUNT_VERIFICATION = 'account_verification';
    const POS_CONDITION_CARD_NOT_PRESENT = 'card_not_present';
    const POS_CONDITION_CARD_PRESENT = 'card_present';
    const POS_CONDITION_E_COMMERCE = 'e_commerce';
    const POS_CONDITION_KEY_ENTERED_POS = 'key_entered_pos';
    const POS_CONDITION_OTHER = 'other';
    const POS_CONDITION_PIN_ENTERED = 'pin_entered';
    const POS_CONDITION_RECURRING_OR_MOTO = 'recurring_or_moto';

    const STATUS_CLOSED = 'closed';
    const STATUS_EXPIRED = 'expired';
    const STATUS_PENDING = 'pending';
    const STATUS_REVERSED = 'reversed';

    const TYPE_BALANCE_INQUIRY = 'balance_inquiry';
    const TYPE_PAYMENT = 'payment';
    const TYPE_PRODUCT_ELIGIBILITY_INQUIRY = 'product_eligibility_inquiry';

    /**
     * Returns a list of Issuing <code>Authorization</code> objects. The objects are
     * sorted in descending order by creation date, with the most recently created
     * object appearing first.
     *
     * @param null|array{card?: string, cardholder?: string, created?: array{gt?: int, gte?: int, lt?: int, lte?: int}|int, ending_before?: string, expand?: string[], limit?: int, starting_after?: string, status?: string} $params
     * @param null|array|string $opts
     *
     * @return \Stripe\Collection<Authorization> of ApiResources
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public static function all(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);
        $url = static::classUrl();

        return static::_requestPage($url, \Stripe\Collection::class, $params, $opts);
    }

    /**
     * Retrieves an Issuing <code>Authorization</code> object.
     *
     * @param array|string $id the ID of the API resource to retrieve, or an options array containing an `id` key
     * @param null|array|string $opts
     *
     * @return Authorization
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
     * Updates the specified Issuing <code>Authorization</code> object by setting the
     * values of the parameters passed. Any parameters not provided will be left
     * unchanged.
     *
     * @param string $id the ID of the resource to update
     * @param null|array{expand?: string[], metadata?: null|array<string, string>} $params
     * @param null|array|string $opts
     *
     * @return Authorization the updated resource
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public static function update(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);
        self::_validateParams($params);
        $url = static::resourceUrl($id);

        list($response, $opts) = static::_staticRequest('post', $url, $params, $opts);
        $obj = \Stripe\Util\Util::convertToStripeObject($response->json, $opts);
        $obj->setLastResponse($response);

        return $obj;
    }

    /**
     * @param null|array $params
     * @param null|array|string $opts
     *
     * @return Authorization the approved authorization
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function approve(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);
        $url = $this->instanceUrl() . '/approve';
        list($response, $opts) = $this->_request('post', $url, $params, $opts);
        $this->refreshFrom($response, $opts);

        return $this;
    }

    /**
     * @param null|array $params
     * @param null|array|string $opts
     *
     * @return Authorization the declined authorization
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function decline(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);
        $url = $this->instanceUrl() . '/decline';
        list($response, $opts) = $this->_request('post', $url, $params, $opts);
        $this->refreshFrom($response, $opts);

        return $this;
    }
}
