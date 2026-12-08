<?php

// File generated from our OpenAPI spec

namespace Stripe\Service\V2\MoneyManagement;

/**
 * @phpstan-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 *
 * @psalm-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 */
class CurrencyConversionService extends \Stripe\Service\AbstractService
{
    /**
     * Lists all Currency Conversions that match the provided filters.
     *
     * @param null|array{financial_account?: string, limit?: int} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Collection<\Stripe\V2\MoneyManagement\CurrencyConversion>
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function all(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->requestCollection('get', '/v2/money_management/currency_conversions', $params, $opts);
    }

    /**
     * Create a new Currency Conversion in a Financial Account or the payments balance.
     *
     * @param null|array{financial_account?: string, from: array{amount?: \Stripe\StripeObject, currency?: string}, fx_quote?: string, to: array{amount?: \Stripe\StripeObject, currency?: string}} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\MoneyManagement\CurrencyConversion
     *
     * @throws \Stripe\Exception\FxQuoteExpiredException
     * @throws \Stripe\Exception\FeatureNotEnabledException
     */
    public function create(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', '/v2/money_management/currency_conversions', $params, $opts);
    }

    /**
     * Retrieves the details of a Currency Conversion by its ID.
     *
     * @param string $id
     * @param null|array $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\MoneyManagement\CurrencyConversion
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

        return $this->request('get', $this->buildPath('/v2/money_management/currency_conversions/%s', $id), $params, $opts);
    }
}
