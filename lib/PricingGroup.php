<?php

// File generated from our OpenAPI spec

namespace Stripe;

/**
 * A platform-owned group of accounts that inherit a pricing configuration.
 *
 * @property string $id Unique identifier for the object.
 * @property string $object String representing the object's type. Objects of the same type share the same value.
 * @property string $display_name Name of the group. Default groups are named Default.
 * @property bool $livemode If the object exists in live mode, the value is <code>true</code>. Otherwise, the value is <code>false</code>, including for objects in a sandbox.
 * @property string $pricing_type Product pricing governed by this group.
 * @property null|string $profile_config ID of the pricing configuration assigned to this group. Null if no configuration is assigned or its ID is unavailable.
 * @property string $type Kind of pricing group.
 */
class PricingGroup extends ApiResource
{
    const OBJECT_NAME = 'pricing_group';

    const PRICING_TYPE_INSTANT_PAYOUTS = 'instant_payouts';
    const PRICING_TYPE_PAYMENTS = 'payments';

    const TYPE_DEFAULT = 'default';
    const TYPE_NAMED = 'named';
}
