<?php

// File generated from our OpenAPI spec

namespace Stripe\Terminal;

/**
 * A DeviceAssetVersion defines a unique version of a DeviceAsset.
 *
 * @property string $id Unique identifier for the object.
 * @property string $object String representing the object's type. Objects of the same type share the same value.
 * @property null|(object{app_review: (object{instructions?: string, p2pe_compliance_status: string}&\Stripe\StripeObject), version_code: null|int, version_name: null|string}&\Stripe\StripeObject) $android_apk
 * @property string[] $compatible_device_types List of compatible device types for this object
 * @property int $created Time at which the object was created. Measured in seconds since the Unix epoch.
 * @property string $device_asset ID of this object's DeviceAsset
 * @property null|string $file ID of the File containing the APK used to create this DeviceAssetVersion.
 * @property bool $livemode If the object exists in live mode, the value is <code>true</code>. Otherwise, the value is <code>false</code>, including for objects in a sandbox.
 * @property string $status The status of this device asset version.
 * @property string $type The asset type of the File object used when creating this object
 */
class DeviceAssetVersion extends \Stripe\ApiResource
{
    const OBJECT_NAME = 'terminal.device_asset_version';

    const STATUS_APPROVED = 'approved';
    const STATUS_ARCHIVED = 'archived';
    const STATUS_AWAITING_REVIEW = 'awaiting_review';
    const STATUS_REJECTED = 'rejected';

    const TYPE_ANDROID_APK = 'android_apk';
}
