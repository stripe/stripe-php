<?php

// File generated from our OpenAPI spec

namespace Stripe\V2\Core;

/**
 * An Account Merge tracks an asynchronous merge of a source resource onto a target Account. It contains the source and target identifiers, the current merge status, and any recorded errors and guidance for resolving them.
 * &lt;!-- --&gt;
 * The merge unifies separate representations of the same person or business into a single Account v2 with multiple configurations. After the merge, the source’s associated resources are available through the target Account. The merge preserves balances and transaction history and prepares eligible credentials for use on the target. The target keeps its ID, and its identity remains the primary identity of the merged Account.
 * &lt;!-- --&gt;
 * Stripe checks corresponding fields on the source and target for conflicts before merging. If a corresponding field is <code>null</code> on the source and set on the target, Stripe fills the source field with the target value. Stripe combines metadata from both resources.
 * &lt;!-- --&gt;
 * In private preview, the source can be a <a href="https://docs.stripe.com/api/customers/object">Customer</a> that doesn’t already exist as an Account v2. The target can be an Account v2 with a merchant, money manager, or recipient configuration.
 *
 * @property string $id Unique identifier for the object.
 * @property string $object String representing the object's type. Objects of the same type share the same value of the object field.
 * @property string $account The ID of the target <a href="https://docs.stripe.com/api/v2/core/accounts">Account</a> for the merge.
 * @property string $created Time at which the object was created. Represented as an RFC 3339 date and time in UTC with millisecond precision, for example, <code>2022-09-18T13:22:18.123Z</code>.
 * @property null|(object{code: string, impacted_configurations?: string[], impacted_fields?: (object{source_field: string, target_field: string}&\Stripe\StripeObject), resolvable: bool}&\Stripe\StripeObject)[] $errors Errors recorded for the latest merge submission. Stripe can compute errors during submission or asynchronously afterward. To recompute the errors for a failed merge, resubmit it with the same source and target. Retrieving the merge or updating the source or target doesn't recompute the errors. When listing, <code>errors</code> is <code>null</code> unless requested with <code>include=errors</code>; when included and no errors are recorded, it's an empty array.
 * @property bool $livemode Has the value <code>true</code> if the object exists in live mode or the value <code>false</code> if the object exists in test mode.
 * @property bool $populate_null_target_fields_from_source Whether the merge uses values from the source to fill otherwise conflicting <code>null</code> fields on the target Account.
 * @property null|string $reverted_at Time at which the merge was reverted. Represented as an RFC 3339 date and time in UTC with millisecond precision. <code>null</code> if the merge hasn't been reverted.
 * @property (object{customer: string, type: string}&\Stripe\StripeObject) $source The source resource for the merge.
 * @property string $status The current status of the merge.
 * @property null|(object{code: string, resolution: string}&\Stripe\StripeObject) $status_details Details about the current status and any action the user can take. <code>null</code> if the merge succeeded or was reverted.
 */
class AccountMerge extends \Stripe\ApiResource
{
    const OBJECT_NAME = 'v2.core.account_merge';

    const STATUS_FAILED = 'failed';
    const STATUS_PENDING = 'pending';
    const STATUS_REVERTED = 'reverted';
    const STATUS_SUCCEEDED = 'succeeded';
}
