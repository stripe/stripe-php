<?php

// File generated from our OpenAPI spec

namespace Stripe\V2\Billing;

/**
 * A term is one part of a contract's agreement. Each term has a <code>type</code>, and the attribute with the same name holds its
 * details. For example, a term with <code>type: &quot;recurring_price&quot;</code> has its details in <code>recurring_price</code>. A <code>recurring_price</code>
 * term bills a recurring price on a regular interval, such as 50 seats at $20 per seat each month. A <code>scheduled_fee</code>
 * term bills a product for amounts at times that you choose, such as a $5,000 setup fee. A <code>pricing_override</code> term
 * changes the price of other terms for a period of time, such as 20% off for the first three months. Terms keep a
 * display order, and new terms show first. Give a term a <code>lookup_key</code> so that you can refer to it by your own name
 * instead of its ID.
 *
 * @property string $id Unique identifier for the term, for example <code>ctrm_123</code>. The ID stays the same when you update the term.
 * @property string $object String representing the object's type. Objects of the same type share the same value of the object field.
 * @property bool $livemode Has the value <code>true</code> if the object exists in live mode or the value <code>false</code> if the object exists in test mode.
 * @property null|string $lookup_key Your own unique name for the term, for example <code>platform_fee</code>. You can use it instead of the term ID to refer to the term in requests. It's unique among all terms on the contract.
 * @property null|\Stripe\StripeObject $metadata Set of <a href="/docs/api/metadata">key-value pairs</a> that you can attach to an object.
 * @property null|(object{criteria: (object{terms?: string[], type: string}&\Stripe\StripeObject)[], ends_at?: (object{timestamp: string}&\Stripe\StripeObject), multiply?: (object{factor: string}&\Stripe\StripeObject), overwrite?: (object{billing_scheme?: string, tiers?: (object{flat_amount_decimal?: string, unit_amount_decimal?: string, up_to?: int}&\Stripe\StripeObject)[], tiers_mode?: string, unit_amount_decimal?: string}&\Stripe\StripeObject), priority?: int, starts_at: (object{timestamp: string}&\Stripe\StripeObject), type: string}&\Stripe\StripeObject) $pricing_override Details of the pricing override. Present when <code>type</code> is <code>pricing_override</code>.
 * @property null|(object{ends_at?: (object{timestamp: string}&\Stripe\StripeObject), price: string, quantity?: string, starts_at: (object{timestamp: string}&\Stripe\StripeObject)}&\Stripe\StripeObject) $recurring_price Details of the recurring price. Present when <code>type</code> is <code>recurring_price</code>.
 * @property null|(object{bill_schedule: (object{custom: (object{bill_at: (object{timestamp: string}&\Stripe\StripeObject), quantity: string, unit_amount_decimal: string}&\Stripe\StripeObject)[], type: string}&\Stripe\StripeObject), product: string, service_period?: (object{ends_at: (object{timestamp: string}&\Stripe\StripeObject), starts_at: (object{timestamp: string}&\Stripe\StripeObject)}&\Stripe\StripeObject)}&\Stripe\StripeObject) $scheduled_fee Details of the scheduled fee. Present when <code>type</code> is <code>scheduled_fee</code>.
 * @property null|(object{ends_at?: (object{timestamp: string}&\Stripe\StripeObject), notice_period?: (object{interval: string, interval_count: int}&\Stripe\StripeObject), recurring_interval?: (object{interval: string, interval_count: int}&\Stripe\StripeObject), starts_at: (object{timestamp?: string, type: string}&\Stripe\StripeObject), type: string}&\Stripe\StripeObject) $time_commitment Present when <code>type</code> is <code>time_commitment</code>.
 * @property string $type The kind of term. The attribute with the same name as the type holds the term's details. For example, if <code>type</code> is <code>recurring_price</code>, then <code>recurring_price</code> holds the details of the term.
 */
class ContractTerm extends \Stripe\ApiResource
{
    const OBJECT_NAME = 'v2.billing.contract_term';

    public static function fieldEncodings()
    {
        return [
            'pricing_override' => [
                'kind' => 'object',
                'fields' => [
                    'multiply' => [
                        'kind' => 'object',
                        'fields' => ['factor' => ['kind' => 'decimal_string']],
                    ],
                    'overwrite' => [
                        'kind' => 'object',
                        'fields' => [
                            'tiers' => [
                                'kind' => 'array',
                                'element' => [
                                    'kind' => 'object',
                                    'fields' => [
                                        'flat_amount_decimal' => [
                                            'kind' => 'decimal_string',
                                        ],
                                        'unit_amount_decimal' => [
                                            'kind' => 'decimal_string',
                                        ],
                                        'up_to' => ['kind' => 'int64_string'],
                                    ],
                                ],
                            ],
                            'unit_amount_decimal' => [
                                'kind' => 'decimal_string',
                            ],
                        ],
                    ],
                ],
            ],
            'recurring_price' => [
                'kind' => 'object',
                'fields' => ['quantity' => ['kind' => 'decimal_string']],
            ],
            'scheduled_fee' => [
                'kind' => 'object',
                'fields' => [
                    'bill_schedule' => [
                        'kind' => 'object',
                        'fields' => [
                            'custom' => [
                                'kind' => 'array',
                                'element' => [
                                    'kind' => 'object',
                                    'fields' => [
                                        'quantity' => [
                                            'kind' => 'decimal_string',
                                        ],
                                        'unit_amount_decimal' => [
                                            'kind' => 'decimal_string',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }

    const TYPE_PRICING_OVERRIDE = 'pricing_override';
    const TYPE_RECURRING_PRICE = 'recurring_price';
    const TYPE_SCHEDULED_FEE = 'scheduled_fee';
    const TYPE_TIME_COMMITMENT = 'time_commitment';
}
