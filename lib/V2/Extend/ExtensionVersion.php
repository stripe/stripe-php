<?php

// File generated from our OpenAPI spec

namespace Stripe\V2\Extend;

/**
 * A published version of an Extension and the schemas needed to invoke it.
 *
 * @property string $id Composite identifier formed from the Extension ID, @, and the complete semantic version.
 * @property string $object String representing the object's type. Objects of the same type share the same value of the object field.
 * @property string $created Time at which the object was created.
 * @property null|string $eligibility_reason Reason this version cannot accept a new invocation, or null when it is available.
 * @property string $extension Unique identifier of the parent Extension.
 * @property bool $in_use Whether an existing usage in this account references this version.
 * @property bool $livemode Whether the object belongs to live mode or test mode.
 * @property (object{app_details?: (object{app_install?: string, app_public_id?: string, id?: string}&\Stripe\StripeObject), description?: string, id: string, interface_id: string, name: string}&\Stripe\StripeObject) $parent_details Current details of the parent Extension.
 * @property (object{configuration: (object{json_schema: \Stripe\StripeObject, type: string}&\Stripe\StripeObject), input: (object{json_schema: \Stripe\StripeObject, type: string}&\Stripe\StripeObject), output: (object{json_schema: \Stripe\StripeObject, type: string}&\Stripe\StripeObject)}&\Stripe\StripeObject) $schemas Schemas for configuration and method input and output.
 * @property string $status Lifecycle status of this version.
 * @property string $version Complete semantic version, including any prerelease and build metadata.
 */
class ExtensionVersion extends \Stripe\ApiResource
{
    const OBJECT_NAME = 'v2.extend.extension_version';

    const ELIGIBILITY_REASON_VERSION_ARCHIVED = 'version_archived';
    const ELIGIBILITY_REASON_VERSION_DEPRECATED = 'version_deprecated';

    const STATUS_ARCHIVED = 'archived';
    const STATUS_AVAILABLE = 'available';
    const STATUS_DEPRECATED = 'deprecated';
}
