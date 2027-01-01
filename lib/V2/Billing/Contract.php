<?php

// File generated from our OpenAPI spec

namespace Stripe\V2\Billing;

/**
 * A contract is a sales agreement between you and a customer. It records what the customer buys, the price they agreed
 * to pay, and how long the agreement lasts.
 * You describe the agreement with terms. Each term is one part of the deal. For example, a recurring price term can
 * bill 50 seats at $20 per seat each month, a scheduled fee term can bill a $5,000 setup fee in two payments, and a
 * pricing override term can give 20% off the seats for the first three months.
 * A contract starts in <code>draft</code> status, where you can review and change it without billing the customer. When you
 * activate it, the status changes to <code>active</code> and billing starts. The contract becomes <code>ended</code> when nothing is left to
 * bill, or <code>canceled</code> if you cancel it first.
 *
 * @property string $id Unique identifier for the contract, for example <code>cntrct_123</code>.
 * @property string $object String representing the object's type. Objects of the same type share the same value of the object field.
 * @property null|(object{timestamp: string}&\Stripe\StripeObject) $billing_cycle_anchor The reference time that sets the billing times of the contract's recurring prices. For example, a monthly price with an anchor on the 15th bills on the 15th of each month. If this is empty, each recurring price term anchors to its own start time.
 * @property null|(object{collection_method: string, default_payment_method?: string, invoice_time_until_due?: (object{interval: string, interval_count: int}&\Stripe\StripeObject), payment_method_configuration?: string, tax?: (object{type: string}&\Stripe\StripeObject)}&\Stripe\StripeObject) $billing_settings How Stripe creates and collects the contract's invoices, such as the payment method and the tax settings.
 * @property (object{comment?: string, effective_at?: (object{timestamp: string}&\Stripe\StripeObject), feedback?: string, reason?: string, requested_at?: (object{timestamp: string}&\Stripe\StripeObject)}&\Stripe\StripeObject) $cancellation Details around the contract's cancellation, if applicable.
 * @property string $collection_status Whether the customer is up to date with payments for the contract's invoices.
 * @property (object{blocked_at?: string, current_at?: string, past_due_at?: string, unpaid_at?: string}&\Stripe\StripeObject) $collection_status_transitions The times at which <code>collection_status</code> last changed to each value.
 * @property string $contract_number Your own reference number for the contract, for example <code>C-2026-0001</code>. It's unique among your <code>draft</code> and <code>active</code> contracts.
 * @property string $created Time at which the contract was created.
 * @property string $currency Three-letter <a href="https://www.iso.org/iso-4217-currency-codes.html">ISO currency code</a>, in lowercase, for example <code>usd</code>. All prices and amounts on the contract use this currency.
 * @property string $customer The ID of the contract's customer, for example <code>cus_123</code>.
 * @property bool $livemode Has the value <code>true</code> if the object exists in live mode or the value <code>false</code> if the object exists in test mode.
 * @property null|\Stripe\StripeObject $metadata Set of <a href="/docs/api/metadata">key-value pairs</a> that you can attach to an object.
 * @property string $status The lifecycle status of the contract: <code>draft</code>, <code>active</code>, <code>ended</code>, or <code>canceled</code>. Stripe bills the customer only while the contract is <code>active</code>.
 * @property null|(object{activated_at?: string, canceled_at?: string, ended_at?: string}&\Stripe\StripeObject) $status_transitions The times at which the contract changed status, for example when it was activated.
 * @property null|\Stripe\V2\Collection<ContractTerm> $terms The terms of the contract. Each term is one part of the agreement, such as a recurring price or a pricing override. Present only when you include <code>terms</code> in the <code>include</code> parameter. If the contract has more terms than the response contains, use the List contract terms endpoint to get all terms.
 * @property null|string $test_clock The test clock this contract's customer is attached to, if any.
 */
class Contract extends \Stripe\ApiResource
{
    const OBJECT_NAME = 'v2.billing.contract';

    public static function fieldEncodings()
    {
        return [
            'terms' => [
                'kind' => 'object',
                'fields' => [
                    'data' => [
                        'kind' => 'array',
                        'element' => [
                            'kind' => 'object',
                            'fields' => [
                                'pricing_override' => [
                                    'kind' => 'object',
                                    'fields' => [
                                        'multiply' => [
                                            'kind' => 'object',
                                            'fields' => [
                                                'factor' => [
                                                    'kind' => 'decimal_string',
                                                ],
                                            ],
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
                                                            'up_to' => [
                                                                'kind' => 'int64_string',
                                                            ],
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
                                    'fields' => [
                                        'quantity' => [
                                            'kind' => 'decimal_string',
                                        ],
                                    ],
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
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }

    const COLLECTION_STATUS_BLOCKED = 'blocked';
    const COLLECTION_STATUS_CURRENT = 'current';
    const COLLECTION_STATUS_PAST_DUE = 'past_due';
    const COLLECTION_STATUS_UNPAID = 'unpaid';

    const STATUS_ACTIVE = 'active';
    const STATUS_CANCELED = 'canceled';
    const STATUS_DRAFT = 'draft';
    const STATUS_ENDED = 'ended';
}
