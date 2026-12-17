<?php

// File generated from our OpenAPI spec

namespace Stripe\Service\V2\MoneyManagement;

/**
 * @phpstan-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 *
 * @psalm-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 */
class OutboundSetupIntentService extends \Stripe\Service\AbstractService
{
    /**
     * List the OutboundSetupIntent objects.
     *
     * @param null|array{limit?: int} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Collection<\Stripe\V2\MoneyManagement\OutboundSetupIntent>
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function all(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->requestCollection('get', '/v2/money_management/outbound_setup_intents', $params, $opts);
    }

    /**
     * Cancel an OutboundSetupIntent object.
     *
     * @param string $id
     * @param null|array $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\MoneyManagement\OutboundSetupIntent
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function cancel(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', $this->buildPath('/v2/money_management/outbound_setup_intents/%s/cancel', $id), $params, $opts);
    }

    /**
     * Create an OutboundSetupIntent object.
     *
     * @param null|array{from_resource?: array{id: string, type: string}, payout_method?: string, payout_method_data?: array{apple_pay?: array{pk_token?: string, pk_token_display_name: string}, bank_account?: array{account_number: string, bank_account_type?: string, branch_number?: string, country: string, currency: string, routing_number?: string, swift_code?: string}, card?: array{currency: string, exp_month: string, exp_year: string, number: string}, check_send?: array{mailing_address: array{city: string, country: string, line1: string, line2?: string, postal_code: string, state: string}, payee_name: string}, crypto_wallet?: array{address: string, memo?: string, network: string}, pix?: array{br_code?: string, pix_key?: string}, type: string}, usage_intent?: string} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\MoneyManagement\OutboundSetupIntent
     *
     * @throws \Stripe\Exception\BlockedByStripeException
     * @throws \Stripe\Exception\CannotProceedException
     * @throws \Stripe\Exception\InvalidPayoutMethodException
     * @throws \Stripe\Exception\QuotaExceededException
     * @throws \Stripe\Exception\ControlledByAlternateResourceException
     */
    public function create(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', '/v2/money_management/outbound_setup_intents', $params, $opts);
    }

    /**
     * Create an OutboundSetupIntent object.
     *
     * @param null|array{financial_connections_account?: string, usage_intent?: string} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\MoneyManagement\OutboundSetupIntent
     *
     * @throws \Stripe\Exception\BlockedByStripeException
     * @throws \Stripe\Exception\QuotaExceededException
     */
    public function createFromFinancialConnections(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', '/v2/money_management/outbound_setup_intents/create_from_financial_connections', $params, $opts);
    }

    /**
     * Create an OutboundSetupIntent object from a bank account token.
     *
     * @param null|array{token: string, usage_intent?: string} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\MoneyManagement\OutboundSetupIntent
     *
     * @throws \Stripe\Exception\BlockedByStripeException
     * @throws \Stripe\Exception\InvalidPayoutMethodException
     * @throws \Stripe\Exception\QuotaExceededException
     */
    public function createFromToken(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', '/v2/money_management/outbound_setup_intents/create_from_token', $params, $opts);
    }

    /**
     * Retrieve an OutboundSetupIntent object.
     *
     * @param string $id
     * @param null|array $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\MoneyManagement\OutboundSetupIntent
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

        return $this->request('get', $this->buildPath('/v2/money_management/outbound_setup_intents/%s', $id), $params, $opts);
    }

    /**
     * Update an OutboundSetupIntent object.
     *
     * @param string $id
     * @param null|array{payout_method?: string, payout_method_data?: array{bank_account?: array{account_number: string, bank_account_type?: string, branch_number?: string, country: string, currency: string, routing_number?: string, swift_code?: string}, card?: array{currency?: string, exp_month?: string, exp_year?: string, number?: string}, type: string}} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\MoneyManagement\OutboundSetupIntent
     *
     * @throws \Stripe\Exception\BlockedByStripeException
     * @throws \Stripe\Exception\InvalidPayoutMethodException
     * @throws \Stripe\Exception\ControlledByAlternateResourceException
     */
    public function update(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', $this->buildPath('/v2/money_management/outbound_setup_intents/%s', $id), $params, $opts);
    }
}
