<?php

// File generated from our OpenAPI spec

namespace Stripe\Service\Terminal;

/**
 * @phpstan-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 *
 * @psalm-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 */
class DeviceAssetVersionService extends \Stripe\Service\AbstractService
{
    /**
     * Returns a list of <code>DeviceAssetVersion</code> objects.
     *
     * @param null|array{device_asset: string, ending_before?: string, expand?: string[], limit?: int, starting_after?: string} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\Collection<\Stripe\Terminal\DeviceAssetVersion>
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function all(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->requestCollection('get', '/v1/terminal/device_asset_versions', $params, $opts);
    }

    /**
     * Archives a <code>DeviceAssetVersion</code> object.
     *
     * @param string $id
     * @param null|array{expand?: string[]} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\Terminal\DeviceAssetVersion
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function archive(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', $this->buildPath('/v1/terminal/device_asset_versions/%s/archive', $id), $params, $opts);
    }

    /**
     * Creates a new <code>DeviceAssetVersion</code> object.
     *
     * @param null|array{app_review?: array{instructions?: null|string}, compatible_device_types: string[], device_asset: string, expand?: string[], file: string} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\Terminal\DeviceAssetVersion
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function create(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', '/v1/terminal/device_asset_versions', $params, $opts);
    }

    /**
     * Retrieve a <code>DeviceAssetVersion</code> object.
     *
     * @param string $id
     * @param null|array{expand?: string[]} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\Terminal\DeviceAssetVersion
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

        return $this->request('get', $this->buildPath('/v1/terminal/device_asset_versions/%s', $id), $params, $opts);
    }

    /**
     * Unarchives a <code>DeviceAssetVersion</code> object.
     *
     * @param string $id
     * @param null|array{expand?: string[]} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\Terminal\DeviceAssetVersion
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function unarchive(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', $this->buildPath('/v1/terminal/device_asset_versions/%s/unarchive', $id), $params, $opts);
    }

    /**
     * Update a <code>DeviceAssetVersion</code> object.
     *
     * @param string $id
     * @param null|array{app_review?: array{instructions?: null|string}, expand?: string[]} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\Terminal\DeviceAssetVersion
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

        return $this->request('post', $this->buildPath('/v1/terminal/device_asset_versions/%s', $id), $params, $opts);
    }
}
