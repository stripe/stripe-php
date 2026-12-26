<?php

// File generated from our OpenAPI spec

namespace Stripe\Service;

/**
 * @phpstan-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 *
 * @psalm-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 */
class PaymentRecordService extends AbstractService
{
    /**
     * List all the Payment Records for a given merchant.
     *
     * @param null|array{created_after?: int, created_before?: int, ending_before?: string, expand?: string[], limit?: int, starting_after?: string} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\Collection<\Stripe\PaymentRecord>
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function all(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->requestCollection('get', '/v1/payment_records', $params, $opts);
    }

    /**
     * Report that the most recent payment attempt on the specified Payment Record  was
     * disputed.
     *
     * @param string $id
     * @param null|array{amount: array{currency: string, value: int}, closed?: array{closed_at: int}, expand?: string[], funded?: array{amount: array{currency: string, value: int}, funded_at: int, type: string}, initiated_at?: int, metadata?: null|array<string, string>, processor_details: array{custom?: array{dispute_reference: string}, type: string}, reason?: string} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\PaymentRecord
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function reportDispute(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', $this->buildPath('/v1/payment_records/%s/report_dispute', $id), $params, $opts);
    }

    /**
     * Report a new Payment Record. You may report a Payment Record as it is
     * initialized and later report updates through the other report_* methods, or
     * report Payment  Records in a terminal state directly, through this method.
     *
     * @param null|array{amount_requested: array{currency: string, value: int}, canceled?: array{canceled_at?: int, payment_evaluations?: string[], reason?: string}, customer_details?: array{customer?: string, email?: string, name?: string, phone?: string}, customer_presence?: string, description?: string, expand?: string[], failed?: array{failed_at?: int, failure_code?: string, payment_evaluations?: string[], processor_details?: array{custom?: array{payment_reference: string}, type: string}}, guaranteed?: array{guaranteed_at?: int, payment_evaluations?: string[], processor_details?: array{custom?: array{payment_reference: string}, type: string}}, initiated_at: int, metadata?: null|array<string, string>, outcome?: string, payment_method_details: array{billing_details?: array{address?: array{city?: string, country?: string, line1?: string, line2?: string, postal_code?: string, state?: string}, email?: string, name?: string, phone?: string}, card?: array{checks?: array{address_line1_check?: string, address_postal_code_check?: string, cvc_check?: string}, mcc?: string, network?: string, network_advice_code?: string, network_decline_code?: string, three_d_secure?: array{authentication_flow?: string, electronic_commerce_indicator?: string, exemption_indicator?: string, result: string, result_reason?: string, version: string}}, custom?: array{display_name?: string, type?: string}, payment_method?: string, type?: string, us_bank_account?: array{return_code?: string}}, processor_details?: array{custom?: array{payment_reference: string}, type: string}, shipping_details?: array{address?: array{city?: string, country?: string, line1?: string, line2?: string, postal_code?: string, state?: string}, name?: string, phone?: string}} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\PaymentRecord
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function reportPayment(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', '/v1/payment_records/report_payment', $params, $opts);
    }

    /**
     * Report a new payment attempt on the specified Payment Record. A new payment
     * attempt can only be specified if all other payment attempts are canceled or
     * failed.
     *
     * @param string $id
     * @param null|array{canceled?: array{canceled_at?: int, payment_evaluations?: string[], reason?: string}, customer_presence?: string, description?: string, expand?: string[], failed?: array{failed_at?: int, failure_code?: string, payment_evaluations?: string[], processor_details?: array{custom?: array{payment_reference: string}, type: string}}, guaranteed?: array{guaranteed_at?: int, payment_evaluations?: string[], processor_details?: array{custom?: array{payment_reference: string}, type: string}}, initiated_at: int, metadata?: null|array<string, string>, outcome?: string, payment_method_details?: array{billing_details?: array{address?: array{city?: string, country?: string, line1?: string, line2?: string, postal_code?: string, state?: string}, email?: string, name?: string, phone?: string}, card?: array{checks?: array{address_line1_check?: string, address_postal_code_check?: string, cvc_check?: string}, mcc?: string, network?: string, network_advice_code?: string, network_decline_code?: string, three_d_secure?: array{authentication_flow?: string, electronic_commerce_indicator?: string, exemption_indicator?: string, result: string, result_reason?: string, version: string}}, custom?: array{display_name?: string, type?: string}, payment_method?: string, type?: string, us_bank_account?: array{return_code?: string}}, shipping_details?: array{address?: array{city?: string, country?: string, line1?: string, line2?: string, postal_code?: string, state?: string}, name?: string, phone?: string}} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\PaymentRecord
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function reportPaymentAttempt(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', $this->buildPath('/v1/payment_records/%s/report_payment_attempt', $id), $params, $opts);
    }

    /**
     * Report that the most recent payment attempt on the specified Payment Record  was
     * canceled.
     *
     * @param string $id
     * @param null|array{canceled_at?: int, expand?: string[], metadata?: null|array<string, string>, payment_evaluations?: string[], reason?: string} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\PaymentRecord
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function reportPaymentAttemptCanceled(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', $this->buildPath('/v1/payment_records/%s/report_payment_attempt_canceled', $id), $params, $opts);
    }

    /**
     * Report that the most recent payment attempt on the specified Payment Record
     * failed or errored.
     *
     * @param string $id
     * @param null|array{expand?: string[], failed_at?: int, failure_code?: string, metadata?: null|array<string, string>, payment_evaluations?: string[], payment_method_details?: array{card?: array{checks?: array{address_line1_check?: string, address_postal_code_check?: string, cvc_check?: string}, network_decline_code?: string, three_d_secure?: array{authentication_flow?: string, electronic_commerce_indicator?: string, exemption_indicator?: string, result: string, result_reason?: string, version: string}}, type: string, us_bank_account?: array{return_code?: string}}, processor_details?: array{custom?: array{payment_reference: string}, type: string}} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\PaymentRecord
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function reportPaymentAttemptFailed(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', $this->buildPath('/v1/payment_records/%s/report_payment_attempt_failed', $id), $params, $opts);
    }

    /**
     * Report that the most recent payment attempt on the specified Payment Record  was
     * guaranteed.
     *
     * @param string $id
     * @param null|array{expand?: string[], guaranteed_at?: int, metadata?: null|array<string, string>, payment_evaluations?: string[], payment_method_details?: array{card?: array{checks?: array{address_line1_check?: string, address_postal_code_check?: string, cvc_check?: string}, three_d_secure?: array{authentication_flow?: string, electronic_commerce_indicator?: string, exemption_indicator?: string, result: string, result_reason?: string, version: string}}, type: string}, processor_details?: array{custom?: array{payment_reference: string}, type: string}} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\PaymentRecord
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function reportPaymentAttemptGuaranteed(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', $this->buildPath('/v1/payment_records/%s/report_payment_attempt_guaranteed', $id), $params, $opts);
    }

    /**
     * Report informational updates on the specified Payment Record.
     *
     * @param string $id
     * @param null|array{customer_details?: array{customer?: string, email?: string, name?: string, phone?: string}, description?: null|string, expand?: string[], metadata?: null|array<string, string>, shipping_details?: null|array{address?: array{city?: string, country?: string, line1?: string, line2?: string, postal_code?: string, state?: string}, name?: string, phone?: string}} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\PaymentRecord
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function reportPaymentAttemptInformational(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', $this->buildPath('/v1/payment_records/%s/report_payment_attempt_informational', $id), $params, $opts);
    }

    /**
     * Report that the most recent payment attempt on the specified Payment Record  was
     * refunded.
     *
     * @param string $id
     * @param null|array{amount?: array{currency: string, value: int}, expand?: string[], failed?: array{failed_at?: int, failure_reason?: string}, initiated_at?: int, metadata?: null|array<string, string>, outcome?: string, processor_details: array{custom?: array{refund_reference: string}, type: string}, reason?: string, refund_group?: string, refunded?: array{refunded_at?: int}} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\PaymentRecord
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function reportRefund(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', $this->buildPath('/v1/payment_records/%s/report_refund', $id), $params, $opts);
    }

    /**
     * Retrieves a Payment Record with the given ID.
     *
     * @param string $id
     * @param null|array{expand?: string[]} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\PaymentRecord
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function retrieve(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('get', $this->buildPath('/v1/payment_records/%s', $id), $params, $opts);
    }

    /**
     * Search for PaymentRecords you’ve previously created using Stripe’s <a
     * href="/docs/search#search-query-language">Search Query Language</a>. Don’t use
     * search in read-after-write flows where strict consistency is necessary. Under
     * normal operating conditions, data is searchable in less than a minute.
     * Occasionally, propagation of new or updated data can be up to an hour behind
     * during outages. Search functionality is not available to merchants in India.
     *
     * @param null|array{expand?: string[], limit?: int, page?: string, query: string} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\SearchResult<\Stripe\PaymentRecord>
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function search(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->requestSearchResult('get', '/v1/payment_records/search', $params, $opts);
    }
}
