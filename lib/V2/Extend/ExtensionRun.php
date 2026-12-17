<?php

// File generated from our OpenAPI spec

namespace Stripe\V2\Extend;

/**
 * The result of an Extension Version invocation.
 *
 * @property string $id Unique identifier of the Run.
 * @property string $object String representing the object's type. Objects of the same type share the same value of the object field.
 * @property string $account Account in which the invocation executed.
 * @property string $completed_at Time at which execution completed.
 * @property string $created Time at which the object was created.
 * @property string $extension_version Composite identifier of the Extension Version invoked by this Run.
 * @property \Stripe\StripeObject $input Input provided to the invocation.
 * @property bool $livemode Whether the object belongs to live mode or test mode.
 * @property null|\Stripe\StripeObject $output Output returned by a successful invocation, or null when the Run has no successful output.
 * @property string $started_at Time at which execution started.
 * @property string $status Execution status of the Run.
 * @property (object{failed?: (object{error_message: string}&\Stripe\StripeObject)}&\Stripe\StripeObject) $status_details Additional status details. The failed detail is null when the Run has succeeded.
 */
class ExtensionRun extends \Stripe\ApiResource
{
    const OBJECT_NAME = 'v2.extend.extension_run';

    const STATUS_FAILED = 'failed';
    const STATUS_SUCCEEDED = 'succeeded';
}
