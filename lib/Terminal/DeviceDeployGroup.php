<?php

// File generated from our OpenAPI spec

namespace Stripe\Terminal;

/**
 * A device deploy group represents the deployable device assets for a set of readers with the same device type at a particular location.
 *
 * @property string $id Unique identifier for the object.
 * @property string $object String representing the object's type. Objects of the same type share the same value.
 * @property string[] $compatible_device_types List of compatible device types for this deploy group
 * @property int $connected_devices_last_24_hours_count Number of devices served assets from this device deploy group within the last 24 hours.
 * @property int $created Time at which the object was created. Measured in seconds since the Unix epoch.
 * @property (DeviceAssetVersion|string)[] $current_device_asset_versions A list of device asset versions currently in this device deploy group
 * @property bool $is_default Whether or not this is the default device deploy group
 * @property bool $livemode If the object exists in live mode, the value is <code>true</code>. Otherwise, the value is <code>false</code>, including for objects in a sandbox.
 * @property string $name Name of this device deploy group
 * @property (object{android_apk: (object{default_launch_app: null|string}&\Stripe\StripeObject)}&\Stripe\StripeObject) $preferred_device_assets Preferred device assets to use for the deployment
 * @property int $total_device_count Number of devices assigned to this device deploy group.
 */
class DeviceDeployGroup extends \Stripe\ApiResource
{
    const OBJECT_NAME = 'terminal.device_deploy_group';

    use \Stripe\ApiOperations\Update;

    /**
     * Creates a new <code>DeviceDeployGroup</code> object.
     *
     * @param null|array{compatible_device_types: string[], expand?: string[], is_default?: bool, name: string} $params
     * @param null|array|string $options
     *
     * @return DeviceDeployGroup the created resource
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
     * Deletes a <code>DeviceDeployGroup</code> object. Remove all location assignments
     * from the deploy group before deleting it.
     *
     * @param null|array $params
     * @param null|array|string $opts
     *
     * @return DeviceDeployGroup the deleted resource
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function delete(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);
        self::_validateParams($params);

        $url = $this->instanceUrl();
        list($response, $opts) = $this->_request('delete', $url, $params, $opts);
        $this->refreshFrom($response, $opts);

        return $this;
    }

    /**
     * Returns a list of <code>DeviceDeployGroup</code> objects.
     *
     * @param null|array{device_type?: string, ending_before?: string, expand?: string[], is_default?: bool, limit?: int, starting_after?: string} $params
     * @param null|array|string $opts
     *
     * @return \Stripe\Collection<DeviceDeployGroup> of ApiResources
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
     * Retrieves a <code>DeviceDeployGroup</code> object.
     *
     * @param array|string $id the ID of the API resource to retrieve, or an options array containing an `id` key
     * @param null|array|string $opts
     *
     * @return DeviceDeployGroup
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
     * Updates a new <code>DeviceDeployGroup</code> object.
     *
     * @param string $id the ID of the resource to update
     * @param null|array{compatible_device_types?: string[], expand?: string[], name?: string} $params
     * @param null|array|string $opts
     *
     * @return DeviceDeployGroup the updated resource
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public static function update(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);
        self::_validateParams($params);
        $url = static::resourceUrl($id);

        list($response, $opts) = static::_staticRequest('post', $url, $params, $opts);
        $obj = \Stripe\Util\Util::convertToStripeObject($response->json, $opts);
        $obj->setLastResponse($response);

        return $obj;
    }
}
