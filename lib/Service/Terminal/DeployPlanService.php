<?php

// File generated from our OpenAPI spec

namespace Stripe\Service\Terminal;

/**
 * @phpstan-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 *
 * @psalm-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 */
class DeployPlanService extends \Stripe\Service\AbstractService
{
    /**
     * Moving <code>DeployPlan</code> to activated state.
     *
     * @param string $id
     * @param null|array{expand?: string[]} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\Terminal\DeployPlan
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function activate(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', $this->buildPath('/v1/terminal/deploy_plans/%s/activate', $id), $params, $opts);
    }

    /**
     * Advancing progress <code>DeployPlan</code> object to next rollout stage.
     *
     * @param string $id
     * @param null|array{expand?: string[], target_rollout_percentage: int} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\Terminal\DeployPlan
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function advance(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', $this->buildPath('/v1/terminal/deploy_plans/%s/advance', $id), $params, $opts);
    }

    /**
     * Returns a list of <code>DeployPlan</code> objects.
     *
     * @param null|array{device_deploy_group?: string, ending_before?: string, expand?: string[], limit?: int, starting_after?: string, status?: string[]} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\Collection<\Stripe\Terminal\DeployPlan>
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function all(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->requestCollection('get', '/v1/terminal/deploy_plans', $params, $opts);
    }

    /**
     * Creates a new <code>DeployPlan</code> object.
     *
     * @param null|array{description?: string, device_asset_versions_to_install?: string[], device_assets_to_uninstall?: string[], device_deploy_group: string, expand?: string[], mandatory_update_configuration: array{deferred?: array{mandatory_at: int}, immediate?: array{}, never?: array{}, type: string}, name?: string, preferred_device_assets?: array{android_apk: array{default_launch_app?: string}}, rollout_percentages?: int[]} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\Terminal\DeployPlan
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function create(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', '/v1/terminal/deploy_plans', $params, $opts);
    }

    /**
     * Moving <code>DeployPlan</code> to paused state.
     *
     * @param string $id
     * @param null|array{expand?: string[]} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\Terminal\DeployPlan
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function pause(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', $this->buildPath('/v1/terminal/deploy_plans/%s/pause', $id), $params, $opts);
    }

    /**
     * Retrieve a <code>DeployPlan</code> object.
     *
     * @param string $id
     * @param null|array{expand?: string[]} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\Terminal\DeployPlan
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

        return $this->request('get', $this->buildPath('/v1/terminal/deploy_plans/%s', $id), $params, $opts);
    }
}
