<?php

// File generated from our OpenAPI spec

namespace Stripe\Service\V2\Payments\SettlementAllocationIntents;

/**
 * @phpstan-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 *
 * @psalm-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 */
class SplitService extends \Stripe\Service\AbstractService
{
    /**
     * List SettlementAllocationIntentSplits API.
     *
     * @param string $id
     * @param null|array{limit?: int, status?: string} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Collection<\Stripe\V2\Payments\SettlementAllocationIntentSplit>
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function all(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->requestCollection('get', $this->buildPath('/v2/payments/settlement_allocation_intents/%s/splits', $id), $params, $opts);
    }

    /**
     * Cancel SettlementAllocationIntentSplit API.
     *
     * @param string $parentId
     * @param string $id
     * @param null|array $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Payments\SettlementAllocationIntentSplit
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function cancel(
        $parentId,
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', $this->buildPath('/v2/payments/settlement_allocation_intents/%s/splits/%s/cancel', $parentId, $id), $params, $opts);
    }

    /**
     * Create SettlementAllocationIntentSplit API.
     *
     * @param string $id
     * @param null|array{account: string, amount: \Stripe\StripeObject, metadata?: array<string, string>, type: string} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Payments\SettlementAllocationIntentSplit
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function create(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', $this->buildPath('/v2/payments/settlement_allocation_intents/%s/splits', $id), $params, $opts);
    }

    /**
     * Retrieve SettlementAllocationIntentSplit API.
     *
     * @param string $parentId
     * @param string $id
     * @param null|array $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Payments\SettlementAllocationIntentSplit
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function retrieve(
        $parentId,
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('get', $this->buildPath('/v2/payments/settlement_allocation_intents/%s/splits/%s', $parentId, $id), $params, $opts);
    }
}
