<?php

// File generated from our OpenAPI spec

namespace Stripe\V2\Billing;

/**
 * A quantity change records the number of units of a licensed <code>recurring_price</code> term from a point in time. For example,
 * if a customer starts with 50 seats and later adds 10 seats, the term has two quantity changes: 50 from the term's
 * start, and 60 from the time that the customer added the seats.
 *
 * @property string $id Unique identifier for the quantity change.
 * @property string $object String representing the object's type. Objects of the same type share the same value of the object field.
 * @property string $contract The ID of the contract that the term belongs to.
 * @property string $created Time at which the quantity change was created.
 * @property string $effective_at The time from which <code>quantity</code> applies.
 * @property bool $livemode Has the value <code>true</code> if the object exists in live mode or the value <code>false</code> if the object exists in test mode.
 * @property string $quantity The number of units from <code>effective_at</code>, as a decimal string. For example, <code>&quot;60&quot;</code> for 60 seats.
 * @property string $term The ID of the <code>recurring_price</code> term that the quantity change belongs to.
 */
class ContractTermQuantityChange extends \Stripe\ApiResource
{
    const OBJECT_NAME = 'v2.billing.contract_term_quantity_change';

    public static function fieldEncodings()
    {
        return ['quantity' => ['kind' => 'decimal_string']];
    }
}
