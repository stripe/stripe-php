<?php

// File generated from our OpenAPI spec

namespace Stripe;

/**
 * A line item of a given PaymentIntent.
 *
 * @property string $id Unique identifier for the object.
 * @property string $object String representing the object's type. Objects of the same type share the same value.
 * @property null|int $discount_amount <p>The discount applied on this line item represented in the <a href="https://docs.stripe.com/currencies#zero-decimal">smallest currency unit</a>. An integer greater than 0.</p><p>This field is mutually exclusive with the <code>amount_details[discount_amount]</code> field.</p>
 * @property null|(object{card?: (object{commodity_code: null|string, ev_charging?: (object{carbon_footprint_avoided_grams_co2?: int, charging_ended_at?: int, charging_power_output_capacity_kw?: int, charging_started_at?: int, connector_type?: string, estimated_range_added?: int, estimated_range_left?: int, maximum_power_dispensed_kw?: int}&StripeObject), fleet_data?: (object{product_type?: string, service_type?: string}&StripeObject)}&StripeObject), card_present?: (object{commodity_code: null|string, ev_charging?: (object{carbon_footprint_avoided_grams_co2?: int, charging_ended_at?: int, charging_power_output_capacity_kw?: int, charging_started_at?: int, connector_type?: string, estimated_range_added?: int, estimated_range_left?: int, maximum_power_dispensed_kw?: int}&StripeObject), fleet_data?: (object{product_type?: string, service_type?: string}&StripeObject)}&StripeObject), klarna?: (object{image_url: null|string, product_url: null|string, reference: null|string, subscription_reference: null|string}&StripeObject), paypal?: (object{category?: string, description?: string, sold_by?: string}&StripeObject)}&StripeObject) $payment_method_options Payment method-specific information for line items.
 * @property null|string $product_code The product code of the line item, such as an SKU. Required for L3 rates. At most 12 characters long.
 * @property string $product_name <p>The product name of the line item. Required for L3 rates. At most 1024 characters long.</p><p>For Cards, this field is truncated to 26 alphanumeric characters before being sent to the card networks. For PayPal, this field is truncated to 127 characters.</p>
 * @property int $quantity The quantity of items. Required for L3 rates. An integer greater than 0.
 * @property null|int $quantity_precision The number of decimal places implied in the quantity. For example, if quantity is 10000 and quantity_precision is 2, the actual quantity is 100.00. Defaults to 0 if not provided.
 * @property null|(object{total_tax_amount: int}&StripeObject) $tax Contains information about the tax on the item.
 * @property int $unit_cost The unit cost of the line item represented in the <a href="https://docs.stripe.com/currencies#zero-decimal">smallest currency unit</a>. Required for L3 rates. An integer greater than or equal to 0.
 * @property null|int $unit_cost_precision The number of decimal places implied in the unit_cost. For example, if unit_cost is 10000 and unit_cost_precision is 1, the actual unit cost is 1000.0. Defaults to 0 if not provided.
 * @property null|string $unit_of_measure A unit of measure for the line item, such as gallons, feet, meters, etc. Required for L3 rates. At most 12 alphanumeric characters long.
 */
class PaymentIntentAmountDetailsLineItem extends ApiResource
{
    const OBJECT_NAME = 'payment_intent_amount_details_line_item';
}
