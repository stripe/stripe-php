<?php

// File generated from our OpenAPI spec

namespace Stripe\V2\Extend;

/**
 * An Extension exposes installed functionality and its available versions to an account.
 *
 * @property string $id Unique identifier of the Extension.
 * @property string $object String representing the object's type. Objects of the same type share the same value of the object field.
 * @property null|(object{app_install?: string, app_public_id?: string, id?: string}&\Stripe\StripeObject) $app_details Details of the App and its installation, or null when the Extension is not provided by an App.
 * @property string $created Time at which the object was created.
 * @property null|string $description Current description of the Extension.
 * @property bool $in_use Whether an existing usage in this account references the Extension.
 * @property string $interface_id Interface implemented by the Extension.
 * @property null|string $latest_available_version Composite identifier of the newest available version, or null when none is available.
 * @property bool $livemode Whether the object belongs to live mode or test mode.
 * @property string $name Current display name of the Extension.
 */
class Extension extends \Stripe\ApiResource
{
    const OBJECT_NAME = 'v2.extend.extension';
}
