<?php

// File generated from our OpenAPI spec

namespace Stripe\Terminal;

/**
 * A DeployPlan includes deployment instructions and to-be-deployed assets for a given deploy group.
 *
 * @property string $id Unique identifier for the object.
 * @property string $object String representing the object's type. Objects of the same type share the same value.
 * @property (object{completed_at?: int, connected_device_count: int, cumulative_served_device_count: int, rollout_percent: int, served_device_count: int, started_at: int}&\Stripe\StripeObject)[] $activated_rollout_stages List of activated rollout stages and device counts. For non-progressive plans, <code>rollout_percent</code> defaults to <code>100</code> and device counts default to <code>0</code>. <code>0</code> means the count is unavailable, not that no devices checked for or received updates. To see device counts by stage for your next deployment, create a new plan with progressive rollout.
 * @property int $created Time at which the object was created. Measured in seconds since the Unix epoch.
 * @property (object{completed_at?: int, connected_device_count: int, cumulative_served_device_count: int, rollout_percent: int, served_device_count: int, started_at: int}&\Stripe\StripeObject) $current_rollout_stage Rollout state info
 * @property null|string $description Detailed explanation about changes brought by this deploy plan
 * @property string[] $device_asset_versions_to_install A list of IDs of DeviceAssetVersion objects to install.
 * @property string[] $device_assets_to_uninstall A list of IDs of DeviceAsset objects to uninstall. Any version of this asset will be uninstalled.
 * @property string $device_deploy_group The ID of DeviceDeployGroup this deploy plan points to
 * @property (object{device_asset_version: string, progress: (object{applied: int, error: int, pending: int, served: int}&\Stripe\StripeObject)}&\Stripe\StripeObject)[] $install_deploy_statuses Aggregate installation status for each DeviceAssetVersion in this deploy plan. Defaults to an empty array when stats are unavailable.
 * @property bool $livemode If the object exists in live mode, the value is <code>true</code>. Otherwise, the value is <code>false</code>, including for objects in a sandbox.
 * @property (object{deferred?: (object{mandatory_at: int}&\Stripe\StripeObject), immediate?: \Stripe\StripeObject, never?: \Stripe\StripeObject, type: string}&\Stripe\StripeObject) $mandatory_update_configuration Mandatory update configuration for a deploy plan.
 * @property string $name Brief explanation about changes brought by this deploy plan
 * @property (object{android_apk: (object{default_launch_app: null|string}&\Stripe\StripeObject)}&\Stripe\StripeObject) $preferred_device_assets Preferred device assets to use for the deployment
 * @property int[] $rollout_percentages List of stages in percentages which deploy plan should follow
 * @property string $status The current status of the deploy plan.
 * @property int $total_device_count Total device count affected by this deploy plan. Defaults to 0 when stats are unavailable.
 * @property (object{device_asset: string, progress: (object{applied: int, error: int, pending: int, served: int}&\Stripe\StripeObject)}&\Stripe\StripeObject)[] $uninstall_deploy_statuses Aggregate uninstallation status for each DeviceAsset in this deploy plan. Defaults to an empty array when stats are unavailable.
 */
class DeployPlan extends \Stripe\ApiResource
{
    const OBJECT_NAME = 'terminal.deploy_plan';

    const STATUS_ACTIVE = 'active';
    const STATUS_CANCELED = 'canceled';
    const STATUS_COMPLETED = 'completed';
    const STATUS_PAUSED = 'paused';
    const STATUS_SUBMITTED = 'submitted';

    /**
     * Creates a new <code>DeployPlan</code> object.
     *
     * @param null|array{description?: string, device_asset_versions_to_install?: string[], device_assets_to_uninstall?: string[], device_deploy_group: string, expand?: string[], mandatory_update_configuration: array{deferred?: array{mandatory_at: int}, immediate?: array{}, never?: array{}, type: string}, name?: string, preferred_device_assets?: array{android_apk: array{default_launch_app?: string}}, rollout_percentages?: int[]} $params
     * @param null|array|string $options
     *
     * @return DeployPlan the created resource
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public static function create(
        $params = null,
        #[\SensitiveParameter]
        $options = null
    ) {
        $options = \Stripe\Util\RequestOptions::protect($options);
        self::_validateParams($params);
        $url = static::classUrl();

        list($response, $opts) = static::_staticRequest('post', $url, $params, $options);
        $obj = \Stripe\Util\Util::convertToStripeObject($response->json, $opts);
        $obj->setLastResponse($response);

        return $obj;
    }

    /**
     * Returns a list of <code>DeployPlan</code> objects.
     *
     * @param null|array{device_deploy_group?: string, ending_before?: string, expand?: string[], limit?: int, starting_after?: string, status?: string[]} $params
     * @param null|array|string $opts
     *
     * @return \Stripe\Collection<DeployPlan> of ApiResources
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public static function all(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);
        $url = static::classUrl();

        return static::_requestPage($url, \Stripe\Collection::class, $params, $opts);
    }

    /**
     * Retrieve a <code>DeployPlan</code> object.
     *
     * @param array|string $id the ID of the API resource to retrieve, or an options array containing an `id` key
     * @param null|array|string $opts
     *
     * @return DeployPlan
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public static function retrieve(
        $id,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);
        $opts = \Stripe\Util\RequestOptions::parse($opts);
        $instance = new static($id, $opts);
        $instance->refresh();

        return $instance;
    }

    /**
     * @param null|array $params
     * @param null|array|string $opts
     *
     * @return DeployPlan the activated deploy plan
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function activate(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);
        $url = $this->instanceUrl() . '/activate';
        list($response, $opts) = $this->_request('post', $url, $params, $opts);
        $this->refreshFrom($response, $opts);

        return $this;
    }

    /**
     * @param null|array $params
     * @param null|array|string $opts
     *
     * @return DeployPlan the advanced deploy plan
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function advance(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);
        $url = $this->instanceUrl() . '/advance';
        list($response, $opts) = $this->_request('post', $url, $params, $opts);
        $this->refreshFrom($response, $opts);

        return $this;
    }

    /**
     * @param null|array $params
     * @param null|array|string $opts
     *
     * @return DeployPlan the paused deploy plan
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function pause(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);
        $url = $this->instanceUrl() . '/pause';
        list($response, $opts) = $this->_request('post', $url, $params, $opts);
        $this->refreshFrom($response, $opts);

        return $this;
    }
}
