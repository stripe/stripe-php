<?php

// File generated from our OpenAPI spec

namespace Stripe\Service\V2\Iam;

/**
 * @phpstan-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 *
 * @psalm-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 */
class ApiKeyService extends \Stripe\Service\AbstractService
{
    /**
     * List all API Keys of an account.
     *
     * @param null|array{include_expired?: bool, limit?: int} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Collection<\Stripe\V2\Iam\ApiKey>
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function all(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->requestCollection('get', '/v2/iam/api_keys', $params, $opts);
    }

    /**
     * Create an API Key. To create a secret key in livemode, a public key for
     * encryption must be provided.
     *
     * @param null|array{connect_permissions?: string[], expires_at?: string, name?: string, note?: string, permissions?: string[], public_key?: array{id?: string, pem_key?: array{algorithm: string, data: string}}, type: string} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Iam\ApiKey
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function create(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', '/v2/iam/api_keys', $params, $opts);
    }

    /**
     * Expire an API Key. The specified key becomes invalid immediately.
     *
     * @param string $id
     * @param null|array $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Iam\ApiKey
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function expire(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', $this->buildPath('/v2/iam/api_keys/%s/expire', $id), $params, $opts);
    }

    /**
     * Retrieve an API Key. For livemode secret keys, secret tokens are only returned
     * on creation, and never returned here.
     *
     * @param string $id
     * @param null|array $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Iam\ApiKey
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

        return $this->request('get', $this->buildPath('/v2/iam/api_keys/%s', $id), $params, $opts);
    }

    /**
     * Rotate an API Key. A new key with the same properties is created and returned.
     * The existing key is expired immediately, unless an expiry time is specified.
     *
     * @param string $id
     * @param null|array{expire_current_key_in_minutes?: int, public_key?: array{id?: string, pem_key?: array{algorithm: string, data: string}}} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Iam\ApiKey
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function rotate(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', $this->buildPath('/v2/iam/api_keys/%s/rotate', $id), $params, $opts);
    }

    /**
     * Update an API Key. Only parameters that are specified in the request will be
     * updated.
     *
     * @param string $id
     * @param null|array{connect_permissions?: string[], name?: string, note?: string, permissions?: string[]} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Iam\ApiKey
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

        return $this->request('post', $this->buildPath('/v2/iam/api_keys/%s', $id), $params, $opts);
    }
}
