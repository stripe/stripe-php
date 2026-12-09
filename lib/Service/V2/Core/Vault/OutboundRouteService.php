<?php

// File generated from our OpenAPI spec

namespace Stripe\Service\V2\Core\Vault;

/**
 * @phpstan-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 *
 * @psalm-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 */
class OutboundRouteService extends \Stripe\Service\AbstractService
{
    /**
     * Lists a page of the account's outbound routes.
     *
     * @param null|array{limit?: int} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Collection<\Stripe\V2\Core\Vault\OutboundRoute>
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function all(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->requestCollection('get', '/v2/core/vault/outbound_routes', $params, $opts);
    }

    /**
     * Creates an outbound route.
     *
     * @param null|array{content_type: string, host: string, name: string, operation: array{type: string}, request_handling?: array{injections?: array{card?: array{cvc?: array{location: string}, expiry_month?: array{location: string}, expiry_year?: array{location: string}, number?: array{location: string}, stripe_managed_network_token?: array{cryptogram?: array{dynamic_cvc?: array{location: string}, token_cryptogram?: array{location: string}}, electronic_commerce_indicator?: array{location: string}, expiry_month?: array{location: string}, expiry_year?: array{location: string}, number?: array{location: string}, require_cryptogram?: string}}, cvc?: array{value?: array{location: string}}, network_token?: array{cryptogram?: array{dynamic_cvc?: array{location: string}, token_cryptogram?: array{location: string}}, electronic_commerce_indicator?: array{location: string}, expiry_month?: array{location: string}, expiry_year?: array{location: string}, number?: array{location: string}, require_cryptogram?: string}, three_d_secure?: array{authentication_response?: array{location: string}, cryptogram?: array{location: string}, cryptogram_algorithm?: array{location: string}, directory_response?: array{location: string}, ds_transaction_id?: array{location: string}, electronic_commerce_indicator?: array{location: string}, protocol_version?: array{location: string}}, us_bank_account?: array{account_number?: array{location: string}, routing_number?: array{location: string}}}}, response_handling?: array{redactions?: array{location: string}[]}} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Core\Vault\OutboundRoute
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function create(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', '/v2/core/vault/outbound_routes', $params, $opts);
    }

    /**
     * Deletes an outbound route.
     *
     * @param string $id
     * @param null|array $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\DeletedObject
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function delete(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('delete', $this->buildPath('/v2/core/vault/outbound_routes/%s', $id), $params, $opts);
    }

    /**
     * Retrieves an outbound route by its resource ID.
     *
     * @param string $id
     * @param null|array $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Core\Vault\OutboundRoute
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

        return $this->request('get', $this->buildPath('/v2/core/vault/outbound_routes/%s', $id), $params, $opts);
    }

    /**
     * Updates an outbound route. Omitted fields remain unchanged.
     *
     * @param string $id
     * @param null|array{content_type?: string, host?: string, name?: string, operation?: array{type: string}, request_handling?: array{injections?: array{card?: array{cvc?: array{location: string}, expiry_month?: array{location: string}, expiry_year?: array{location: string}, number?: array{location: string}, stripe_managed_network_token?: array{cryptogram?: array{dynamic_cvc?: array{location: string}, token_cryptogram?: array{location: string}}, electronic_commerce_indicator?: array{location: string}, expiry_month?: array{location: string}, expiry_year?: array{location: string}, number?: array{location: string}, require_cryptogram?: string}}, cvc?: array{value?: array{location: string}}, network_token?: array{cryptogram?: array{dynamic_cvc?: array{location: string}, token_cryptogram?: array{location: string}}, electronic_commerce_indicator?: array{location: string}, expiry_month?: array{location: string}, expiry_year?: array{location: string}, number?: array{location: string}, require_cryptogram?: string}, three_d_secure?: array{authentication_response?: array{location: string}, cryptogram?: array{location: string}, cryptogram_algorithm?: array{location: string}, directory_response?: array{location: string}, ds_transaction_id?: array{location: string}, electronic_commerce_indicator?: array{location: string}, protocol_version?: array{location: string}}, us_bank_account?: array{account_number?: array{location: string}, routing_number?: array{location: string}}}}, response_handling?: array{redactions?: array{location: string}[]}} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Core\Vault\OutboundRoute
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function update(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', $this->buildPath('/v2/core/vault/outbound_routes/%s', $id), $params, $opts);
    }
}
