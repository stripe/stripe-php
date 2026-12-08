<?php

// File generated from our OpenAPI spec

namespace Stripe\Tax;

/**
 * Tax forms are legal documents which are delivered to one or more tax authorities for information reporting purposes.
 *
 * Related guide: <a href="https://stripe.com/docs/connect/tax-reporting">US tax reporting for Connect platforms</a>
 *
 * @property string $id Unique identifier for the object.
 * @property string $object String representing the object's type. Objects of the same type share the same value.
 * @property null|(object{reporting_period_end_date: string, reporting_period_start_date: string}&\Stripe\StripeObject) $au_serr
 * @property null|(object{reporting_period_end_date: string, reporting_period_start_date: string}&\Stripe\StripeObject) $ca_mrdp
 * @property null|Form|string $corrected_by The form that corrects this form, if any.
 * @property int $created Time at which the object was created. Measured in seconds since the Unix epoch.
 * @property null|(object{reporting_period_end_date: string, reporting_period_start_date: string}&\Stripe\StripeObject) $eu_dac7
 * @property ((object{effective_at: int, jurisdiction: (object{country: string, level: string, state: null|string}&\Stripe\StripeObject), value: string}&\Stripe\StripeObject))[] $filing_statuses A list of tax filing statuses. Note that a filing status will only be included if the form has been filed directly with the jurisdiction’s tax authority.
 * @property null|(object{reporting_period_end_date: string, reporting_period_start_date: string}&\Stripe\StripeObject) $gb_mrdp
 * @property bool $livemode If the object exists in live mode, the value is <code>true</code>. Otherwise, the value is <code>false</code>, including for objects in a sandbox.
 * @property null|(object{reporting_period_end_date: string, reporting_period_start_date: string}&\Stripe\StripeObject) $nz_mrdp
 * @property (object{account: null|string|\Stripe\Account, external_reference: null|string, type: string}&\Stripe\StripeObject) $payee
 * @property null|string $status Whether the tax form is a mutable draft or a finalized form.
 * @property string $type The type of the tax form. An additional hash is included on the tax form with a name matching this value. It contains additional information specific to the tax form type.
 * @property null|(object{card_not_present_transactions?: (object{delta_decimal?: string, volume_decimal?: string}&\Stripe\StripeObject), cash_tips?: (object{delta_decimal?: string, volume_decimal?: string}&\Stripe\StripeObject), currency?: string, federal_income_tax_withheld?: (object{delta_decimal?: string, volume_decimal?: string}&\Stripe\StripeObject), gross_amount_of_transactions_decimal?: string, monthly_volumes?: (object{delta_decimal?: string, volume_decimal?: string}&\Stripe\StripeObject)[], payment_transactions_count?: (object{count?: int, delta?: int}&\Stripe\StripeObject), reporting_year: int, state_income_tax_withheld?: (object{delta_decimal?: string, volume_decimal?: string}&\Stripe\StripeObject), treasury_tipped_occupation_code?: string}&\Stripe\StripeObject) $us_1099_k
 * @property null|(object{cash_tips?: (object{delta_decimal?: string, volume_decimal?: string}&\Stripe\StripeObject), crop_insurance_proceeds?: (object{delta_decimal?: string, volume_decimal?: string}&\Stripe\StripeObject), currency?: string, direct_sales_for_resale?: bool, excess_golden_parachute_payments?: (object{delta_decimal?: string, volume_decimal?: string}&\Stripe\StripeObject), fatca_filing_required?: bool, federal_income_tax_withheld?: (object{delta_decimal?: string, volume_decimal?: string}&\Stripe\StripeObject), fish_purchased_for_resale?: (object{delta_decimal?: string, volume_decimal?: string}&\Stripe\StripeObject), fishing_boat_proceeds?: (object{delta_decimal?: string, volume_decimal?: string}&\Stripe\StripeObject), gross_proceeds_paid_to_an_attorney?: (object{delta_decimal?: string, volume_decimal?: string}&\Stripe\StripeObject), medical_and_health_care_payments?: (object{delta_decimal?: string, volume_decimal?: string}&\Stripe\StripeObject), nonqualified_deferred_compensation?: (object{delta_decimal?: string, volume_decimal?: string}&\Stripe\StripeObject), other_income?: (object{delta_decimal?: string, volume_decimal?: string}&\Stripe\StripeObject), overtime_compensation?: (object{delta_decimal?: string, volume_decimal?: string}&\Stripe\StripeObject), rents?: (object{delta_decimal?: string, volume_decimal?: string}&\Stripe\StripeObject), reporting_year: int, royalties?: (object{delta_decimal?: string, volume_decimal?: string}&\Stripe\StripeObject), section_409a_deferrals?: (object{delta_decimal?: string, volume_decimal?: string}&\Stripe\StripeObject), state_income?: (object{delta_decimal?: string, volume_decimal?: string}&\Stripe\StripeObject), state_tax_withheld?: (object{delta_decimal?: string, volume_decimal?: string}&\Stripe\StripeObject), substitute_payments?: (object{delta_decimal?: string, volume_decimal?: string}&\Stripe\StripeObject), treasury_tipped_occupation_code?: string}&\Stripe\StripeObject) $us_1099_misc
 * @property null|(object{cash_tips?: (object{delta_decimal?: string, volume_decimal?: string}&\Stripe\StripeObject), currency?: string, direct_sales_indicator?: bool, fatca_filing_requirement?: bool, federal_income_tax_withheld?: (object{delta_decimal?: string, volume_decimal?: string}&\Stripe\StripeObject), nonemployee_compensation?: (object{delta_decimal?: string, volume_decimal?: string}&\Stripe\StripeObject), overtime_compensation?: (object{delta_decimal?: string, volume_decimal?: string}&\Stripe\StripeObject), reporting_year: int, state_income?: (object{delta_decimal?: string, volume_decimal?: string}&\Stripe\StripeObject), state_tax_withheld?: (object{delta_decimal?: string, volume_decimal?: string}&\Stripe\StripeObject), treasury_tipped_occupation_code?: string}&\Stripe\StripeObject) $us_1099_nec
 */
class Form extends \Stripe\ApiResource
{
    const OBJECT_NAME = 'tax.form';

    const STATUS_DRAFT = 'draft';
    const STATUS_FINALIZED = 'finalized';

    const TYPE_AU_SERR = 'au_serr';
    const TYPE_CA_MRDP = 'ca_mrdp';
    const TYPE_EU_DAC7 = 'eu_dac7';
    const TYPE_GB_MRDP = 'gb_mrdp';
    const TYPE_NZ_MRDP = 'nz_mrdp';
    const TYPE_US_1099_K = 'us_1099_k';
    const TYPE_US_1099_MISC = 'us_1099_misc';
    const TYPE_US_1099_NEC = 'us_1099_nec';

    /**
     * Creates a correction for a filed tax form. Supply either payee details or
     * numerical values for the tax form type.
     *
     * <strong>Private preview.</strong> API access is invite-only. Contact Stripe to
     * request access. Creating a correction doesn’t file it; review, attestation, and
     * filing remain in the Dashboard.
     *
     * @param null|array{expand?: string[], payee_details?: array{address?: array{city?: string, country?: string, line1?: string, line2?: string, postal_code?: string, state?: string}, merchant_category_code?: string, name_line_1?: string, name_line_2?: string, tax_id_number?: string, treasury_tipped_occupation_code?: string}, second_tin_notice?: bool, us_1099_k?: array{card_not_present_transactions?: array{volume_decimal: string}, cash_tips?: array{volume_decimal: string}, federal_income_tax_withheld?: array{volume_decimal: string}, monthly_volumes?: array{volume_decimal: string}[], payment_transactions_count?: array{count: int}, state_income_tax_withheld?: array{volume_decimal: string}}, us_1099_misc?: array{cash_tips?: array{volume_decimal: string}, crop_insurance_proceeds?: array{volume_decimal: string}, direct_sales_for_resale?: bool, excess_golden_parachute_payments?: array{volume_decimal: string}, fatca_filing_required?: bool, federal_income_tax_withheld?: array{volume_decimal: string}, fish_purchased_for_resale?: array{volume_decimal: string}, fishing_boat_proceeds?: array{volume_decimal: string}, gross_proceeds_paid_to_an_attorney?: array{volume_decimal: string}, medical_and_health_care_payments?: array{volume_decimal: string}, nonqualified_deferred_compensation?: array{volume_decimal: string}, other_income?: array{volume_decimal: string}, overtime_compensation?: array{volume_decimal: string}, rents?: array{volume_decimal: string}, royalties?: array{volume_decimal: string}, section_409a_deferrals?: array{volume_decimal: string}, state_income?: array{volume_decimal: string}, state_tax_withheld?: array{volume_decimal: string}, substitute_payments?: array{volume_decimal: string}}, us_1099_nec?: array{cash_tips?: array{volume_decimal: string}, direct_sales_indicator?: bool, federal_income_tax_withheld?: array{volume_decimal: string}, nonemployee_compensation?: array{volume_decimal: string}, overtime_compensation?: array{volume_decimal: string}, state_income?: array{volume_decimal: string}, state_tax_withheld?: array{volume_decimal: string}}} $params
     * @param null|array|string $options
     *
     * @return Form the created resource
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
     * Returns a list of tax forms which were previously created. The tax forms are
     * returned in sorted order, with the oldest tax forms appearing first.
     *
     * @param null|array{ending_before?: string, expand?: string[], limit?: int, payee: array{account?: string, external_reference?: string, type?: string}, starting_after?: string, status?: string, type?: string} $params
     * @param null|array|string $opts
     *
     * @return \Stripe\Collection<Form> of ApiResources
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
     * Retrieves the details of a tax form that has previously been created. Supply the
     * unique tax form ID that was returned from your previous request, and Stripe will
     * return the corresponding tax form information.
     *
     * @param array|string $id the ID of the API resource to retrieve, or an options array containing an `id` key
     * @param null|array|string $opts
     *
     * @return Form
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
     * @param callable $readBodyChunkCallable
     * @param null|array $params
     * @param null|array|string $opts
     *
     * @return void
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function pdf(
        $readBodyChunkCallable,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);
        $opts = \Stripe\Util\RequestOptions::parse($opts);
        if (!isset($opts->apiBase)) {
            $opts->apiBase = \Stripe\Stripe::$apiUploadBase;
        }
        $url = $this->instanceUrl() . '/pdf';
        $this->_requestStream('get', $url, $readBodyChunkCallable, $params, $opts);
    }
}
