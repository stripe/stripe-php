<?php

// File generated from our OpenAPI spec

namespace Stripe;

/**
 * A connected account's effective pricing groups.
 *
 * @property string $object String representing the object's type. Objects of the same type share the same value.
 * @property null|PricingGroup|string $instant_payouts_pricing_group Effective instant payouts pricing group. Null for custom pricing or when no default group exists.
 * @property bool $livemode If the object exists in live mode, the value is <code>true</code>. Otherwise, the value is <code>false</code>, including for objects in a sandbox.
 * @property null|PricingGroup|string $payments_pricing_group Effective payments pricing group. Null for custom pricing or when no default group exists.
 */
class PricingGroupMembership extends ApiResource
{
    const OBJECT_NAME = 'pricing_group_membership';
}
