<?php

// File generated from our OpenAPI spec

namespace Stripe\Service;

/**
 * @phpstan-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 *
 * @psalm-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 */
class PricingExperimentService extends AbstractService
{
    /**
     * Resolves a visitor’s assignment for a pricing experiment and returns the Price
     * to show. The first qualified resolution records the visitor’s exposure, and
     * repeat calls with the same visitor return the same assignment until the
     * experiment ends.
     *
     * @param string $id
     * @param null|array{expand?: string[], visitor: string} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\PricingExperimentAssignment
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function resolve(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', $this->buildPath('/v1/pricing_experiments/%s/resolve', $id), $params, $opts);
    }

    /**
     * Retrieves a pricing experiment, including its status, end time, and variants.
     *
     * @param string $id
     * @param null|array{expand?: string[]} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\PricingExperiment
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

        return $this->request('get', $this->buildPath('/v1/pricing_experiments/%s', $id), $params, $opts);
    }
}
