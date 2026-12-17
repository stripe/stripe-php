<?php

// File generated from our OpenAPI spec

namespace Stripe\V2\Billing;

/**
 * A Billing Intent Action represents a specific operation within a Billing Intent, such as subscribing to a Pricing Plan,
 * modifying a subscription's quantity, or deactivating service. Each action has a specific type and associated details that
 * define what change will be made when the Intent is committed.
 *
 * @property string $id Unique identifier for the object.
 * @property string $object String representing the object's type. Objects of the same type share the same value of the object field.
 * @property null|(object{discount?: (object{coupon?: string, discount?: string, promotion_code?: string, type: string}&\Stripe\StripeObject), effective_at?: (object{timestamp?: string, type: string}&\Stripe\StripeObject), invoice_discount_rule?: (object{applies_to: string, invoice_discount_rule?: string, percent_off?: (object{maximum_applications: (object{type: string}&\Stripe\StripeObject), percent_off: string}&\Stripe\StripeObject), type: string}&\Stripe\StripeObject), spend_modifier_rule?: (object{applies_to: string, id: string, max_billing_period_spend?: (object{amount: (object{custom_pricing_unit?: (object{id?: string, value: string}&\Stripe\StripeObject), type: string}&\Stripe\StripeObject), custom_pricing_unit_overage_rate: (object{id: string}&\Stripe\StripeObject)}&\Stripe\StripeObject), type: string}&\Stripe\StripeObject), type: string}&\Stripe\StripeObject) $apply Details for an apply action.
 * @property string $created Time at which the object was created.
 * @property null|(object{cancellation_details?: (object{comment?: string, feedback?: string}&\Stripe\StripeObject), collect_at: string, effective_at: (object{timestamp?: string, type: string}&\Stripe\StripeObject), pricing_plan_subscription_details?: (object{overrides?: (object{partial_period_behaviors: (object{license_fee?: (object{credit_proration_behavior: string}&\Stripe\StripeObject), type: string}&\Stripe\StripeObject)[]}&\Stripe\StripeObject), pricing_plan_subscription: string}&\Stripe\StripeObject), type: string}&\Stripe\StripeObject) $deactivate Details for a deactivate action.
 * @property bool $livemode Has the value <code>true</code> if the object exists in live mode or the value <code>false</code> if the object exists in test mode.
 * @property null|(object{collect_at: string, effective_at: (object{timestamp?: string, type: string}&\Stripe\StripeObject), pricing_plan_subscription_details?: (object{component_configurations: (object{lookup_key?: string, pricing_plan_component?: string, quantity?: int}&\Stripe\StripeObject)[], new_pricing_plan: string, new_pricing_plan_version: string, overrides?: (object{partial_period_behaviors: (object{license_fee?: (object{credit_proration_behavior: string, debit_proration_behavior: string}&\Stripe\StripeObject), recurring_credit_grant?: (object{create_behavior: string}&\Stripe\StripeObject), type: string}&\Stripe\StripeObject)[]}&\Stripe\StripeObject), pricing_plan_subscription: string}&\Stripe\StripeObject), type: string}&\Stripe\StripeObject) $modify Details for a modify action.
 * @property null|(object{effective_at?: (object{type: string}&\Stripe\StripeObject), invoice_discount_rule?: string, spend_modifier_rule?: string, type: string}&\Stripe\StripeObject) $remove Details for a remove action.
 * @property null|(object{collect_at: string, effective_at: (object{timestamp?: string, type: string}&\Stripe\StripeObject), pricing_plan_subscription_details?: (object{component_configurations: (object{lookup_key?: string, pricing_plan_component?: string, quantity?: int}&\Stripe\StripeObject)[], metadata?: \Stripe\StripeObject, overrides?: (object{partial_period_behaviors: (object{license_fee?: (object{debit_proration_behavior: string}&\Stripe\StripeObject), recurring_credit_grant?: (object{create_behavior: string}&\Stripe\StripeObject), type: string}&\Stripe\StripeObject)[]}&\Stripe\StripeObject), pricing_plan: string, pricing_plan_subscription?: string, pricing_plan_version: string}&\Stripe\StripeObject), subscription_details?: (object{description?: string, items: (object{metadata?: \Stripe\StripeObject, price: string, quantity?: int}&\Stripe\StripeObject)[], metadata?: \Stripe\StripeObject, subscription?: string}&\Stripe\StripeObject), type: string}&\Stripe\StripeObject) $subscribe Details for a subscribe action.
 * @property string $type Type of the Billing Intent Action.
 */
class IntentAction extends \Stripe\ApiResource
{
    const OBJECT_NAME = 'v2.billing.intent_action';

    public static function fieldEncodings()
    {
        return [
            'apply' => [
                'kind' => 'object',
                'fields' => [
                    'invoice_discount_rule' => [
                        'kind' => 'object',
                        'fields' => [
                            'percent_off' => [
                                'kind' => 'object',
                                'fields' => [
                                    'percent_off' => [
                                        'kind' => 'decimal_string',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }

    const TYPE_APPLY = 'apply';
    const TYPE_DEACTIVATE = 'deactivate';
    const TYPE_MODIFY = 'modify';
    const TYPE_REMOVE = 'remove';
    const TYPE_SUBSCRIBE = 'subscribe';
}
