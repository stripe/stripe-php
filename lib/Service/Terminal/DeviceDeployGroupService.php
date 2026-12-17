<?php

// File generated from our OpenAPI spec

namespace Stripe\Service\Terminal;

/**
 * @phpstan-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 *
 * @psalm-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 */
class DeviceDeployGroupService extends \Stripe\Service\AbstractService
{
    /**
     * Returns a list of <code>DeviceDeployGroup</code> objects.
     *
     * @param null|array{device_type?: string, ending_before?: string, expand?: string[], is_default?: bool, limit?: int, starting_after?: string} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\Collection<\Stripe\Terminal\DeviceDeployGroup>
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function all(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->requestCollection('get', '/v1/terminal/device_deploy_groups', $params, $opts);
    }

    /**
     * Creates a new <code>DeviceDeployGroup</code> object.
     *
     * @param null|array{compatible_device_types: string[], expand?: string[], is_default?: bool, name: string} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\Terminal\DeviceDeployGroup
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function create(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', '/v1/terminal/device_deploy_groups', $params, $opts);
    }

    /**
     * Deletes a <code>DeviceDeployGroup</code> object. Remove all location assignments
     * from the deploy group before deleting it.
     *
     * @param string $id
     * @param null|array $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\Terminal\DeviceDeployGroup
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

        return $this->request('delete', $this->buildPath('/v1/terminal/device_deploy_groups/%s', $id), $params, $opts);
    }

    /**
     * Retrieves a <code>DeviceDeployGroup</code> object.
     *
     * @param string $id
     * @param null|array{expand?: string[]} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\Terminal\DeviceDeployGroup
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

        return $this->request('get', $this->buildPath('/v1/terminal/device_deploy_groups/%s', $id), $params, $opts);
    }

    /**
     * Updates a new <code>DeviceDeployGroup</code> object.
     *
     * @param string $id
     * @param null|array{compatible_device_types?: string[], expand?: string[], name?: string} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\Terminal\DeviceDeployGroup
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

        return $this->request('post', $this->buildPath('/v1/terminal/device_deploy_groups/%s', $id), $params, $opts);
    }
}
