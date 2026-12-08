<?php

// File generated from our OpenAPI spec

namespace Stripe;

/**
 * A pricing experiment assignment records the Price that a visitor receives from a pricing experiment. Pass its ID to Checkout Session creation so the purchase counts toward the experiment's results.
 *
 * @property string $id Unique identifier for the object. Pass to Checkout Session creation as <code>pricing_experiment_assignment</code>.
 * @property string $object
 * @property bool $is_qualified Whether the visitor is enrolled in the experiment. When <code>false</code>, <code>resolved_price</code> is the experiment's control Price and purchases don't count toward results.
 * @property bool $livemode Has the value <code>true</code> if the object exists in live mode or the value <code>false</code> if the object exists in test mode.
 * @property string $pricing_experiment ID of the pricing experiment this assignment belongs to.
 * @property Price $resolved_price <p>Prices define the unit cost, currency, and (optional) billing cycle for both recurring and one-time purchases of products. <a href="https://docs.stripe.com/api#products">Products</a> help you track inventory or provisioning, and prices help you track payment terms. Different physical goods or levels of service should be represented by products, and pricing options should be represented by prices. This approach lets you change prices without having to change your provisioning scheme.</p><p>For example, you might have a single &quot;gold&quot; product that has prices for $10/month, $100/year, and €9 once.</p><p>Related guides: <a href="https://docs.stripe.com/billing/subscriptions/set-up-subscription">Set up a subscription</a>, <a href="https://docs.stripe.com/billing/invoices/create">create an invoice</a>, and more about <a href="https://docs.stripe.com/products-prices/overview">products and prices</a>.</p>
 */
class PricingExperimentAssignment extends ApiResource
{
    const OBJECT_NAME = 'pricing_experiment_assignment';
}
