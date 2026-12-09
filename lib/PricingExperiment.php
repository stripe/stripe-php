<?php

// File generated from our OpenAPI spec

namespace Stripe;

/**
 * A pricing experiment tests a control Price against a treatment Price for one Product. Stripe assigns each visitor a variant and reports which Price performs better.
 *
 * @property string $id Unique identifier for the object.
 * @property string $object
 * @property int $created Time at which the object was created. Measured in seconds since the Unix epoch.
 * @property null|int $ended_at When the experiment ended. Null while in progress, or when the end time is unknown.
 * @property bool $livemode Has the value <code>true</code> if the object exists in live mode or the value <code>false</code> if the object exists in test mode.
 * @property null|string $name The experiment's name, or null if it has none.
 * @property string $product ID of the Product this experiment tests.
 * @property string $status <code>in_progress</code> while running, then <code>completed</code> once it reaches its scheduled end or is ended early.
 * @property (object{allocation_percent: float, name: string, price: Price}&StripeObject)[] $variants The control and treatment variants. Each visitor is assigned one.
 */
class PricingExperiment extends ApiResource
{
    const OBJECT_NAME = 'pricing_experiment';

    const STATUS_COMPLETED = 'completed';
    const STATUS_IN_PROGRESS = 'in_progress';

    /**
     * Retrieves a pricing experiment, including its status, end time, and variants.
     *
     * @param array|string $id the ID of the API resource to retrieve, or an options array containing an `id` key
     * @param null|array|string $opts
     *
     * @return PricingExperiment
     *
     * @throws Exception\ApiErrorException if the request fails
     */
    public static function retrieve(
        $id,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = Util\RequestOptions::protect($opts);
        $opts = Util\RequestOptions::parse($opts);
        $instance = new static($id, $opts);
        $instance->refresh();

        return $instance;
    }

    /**
     * @param null|array $params
     * @param null|array|string $opts
     *
     * @return PricingExperimentAssignment the resolved pricing experiment assignment
     *
     * @throws Exception\ApiErrorException if the request fails
     */
    public function resolve(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = Util\RequestOptions::protect($opts);
        $url = $this->instanceUrl() . '/resolve';
        list($response, $opts) = $this->_request('post', $url, $params, $opts);
        $this->refreshFrom($response, $opts);

        return $this;
    }
}
