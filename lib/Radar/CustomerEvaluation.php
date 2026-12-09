<?php

// File generated from our OpenAPI spec

namespace Stripe\Radar;

/**
 * Customer Evaluation resource returned by the Radar Customer Evaluations API.
 *
 * @property string $id Unique identifier for the object.
 * @property string $object String representing the object's type. Objects of the same type share the same value.
 * @property int $created_at Time at which the object was created. Measured in seconds since the Unix epoch.
 * @property null|string $customer The ID of the Customer to associate with this CustomerEvaluation.
 * @property string $event_type The type of evaluation event.
 * @property null|(object{login_failed?: (object{reason: string}&\Stripe\StripeObject), occurred_at: int, registration_failed?: (object{reason: string}&\Stripe\StripeObject), type: string}&\Stripe\StripeObject)[] $events A list of events that have been reported on this customer evaluation.
 * @property bool $livemode If the object exists in live mode, the value is <code>true</code>. Otherwise, the value is <code>false</code>, including for objects in a sandbox.
 * @property null|(object{account_sharing?: (object{additional_details?: (object{is_disposable_email: null|bool}&\Stripe\StripeObject), evaluated_at: int, risk_level?: string, score: float}&\Stripe\StripeObject), multi_accounting?: (object{additional_details?: (object{is_device_fingerprint_reuse: null|bool, is_disposable_email: null|bool, is_email_reuse: null|bool, is_ip_reuse: null|bool}&\Stripe\StripeObject), evaluated_at: int, risk_level?: string, score: float}&\Stripe\StripeObject)}&\Stripe\StripeObject) $signals A hash of signal objects providing Radar's evaluation of the customer.
 * @property null|string $status The outcome status reported for this evaluation: allowed, restricted, or blocked.
 */
class CustomerEvaluation extends \Stripe\ApiResource
{
    const OBJECT_NAME = 'radar.customer_evaluation';

    use \Stripe\ApiOperations\Update;

    const EVENT_TYPE_LOGIN = 'login';
    const EVENT_TYPE_REGISTRATION = 'registration';

    /**
     * Creates a new <code>CustomerEvaluation</code> object.
     *
     * @param null|array{evaluation_context: array{client_details?: array{data?: array{ip: string, referrer?: string, user_agent?: string}, radar_session?: string}, customer_details?: array{customer?: string, customer_data?: array{email?: string, name?: string, phone?: string}}, type: string}[], event_type: string, expand?: string[]} $params
     * @param null|array|string $options
     *
     * @return CustomerEvaluation the created resource
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public static function create(
        $params = null,
        #[\SensitiveParameter]
        $options = null
    ) {
        $options = \Stripe\Util\RequestOptions::protect($options);
        self::_validateParams($params);
        $url = static::classUrl();

        list($response, $opts) = static::_staticRequest('post', $url, $params, $options);
        $obj = \Stripe\Util\Util::convertToStripeObject($response->json, $opts);
        $obj->setLastResponse($response);

        return $obj;
    }

    /**
     * Retrieves an <code>CustomerEvaluation</code> object.
     *
     * @param array|string $id the ID of the API resource to retrieve, or an options array containing an `id` key
     * @param null|array|string $opts
     *
     * @return CustomerEvaluation
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public static function retrieve(
        $id,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);
        $opts = \Stripe\Util\RequestOptions::parse($opts);
        $instance = new static($id, $opts);
        $instance->refresh();

        return $instance;
    }

    /**
     * Reports an event on a <code>CustomerEvaluation</code> object.
     *
     * @param string $id the ID of the resource to update
     * @param null|array{customer?: string, expand?: string[], status?: string} $params
     * @param null|array|string $opts
     *
     * @return CustomerEvaluation the updated resource
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public static function update(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);
        self::_validateParams($params);
        $url = static::resourceUrl($id);

        list($response, $opts) = static::_staticRequest('post', $url, $params, $opts);
        $obj = \Stripe\Util\Util::convertToStripeObject($response->json, $opts);
        $obj->setLastResponse($response);

        return $obj;
    }
}
