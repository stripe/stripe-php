<?php

// File generated from our OpenAPI spec

namespace Stripe\Reserve;

/**
 * ReservePlans are used to automatically place holds on a merchant's funds until the plan expires. It takes a portion of each incoming Charge (including those resulting from a Transfer from a platform account).
 *
 * @property string $id Unique identifier for the object.
 * @property string $object String representing the object's type. Objects of the same type share the same value.
 * @property null|int $collection_threshold The amount, in the smallest unit of the plan's currency, at or above which the plan pauses collection. Stripe compares the threshold with the amount in the plan's destination balance in that currency. The plan stays <code>active</code> and resumes collection when the balance falls below the threshold. Omitted if no threshold is set. The plan may briefly collect above the threshold while the collection status update propagates.
 * @property int $created Time at which the object was created. Measured in seconds since the Unix epoch.
 * @property string $created_by Indicates which party created this ReservePlan.
 * @property null|string $currency Three-letter <a href="https://www.iso.org/iso-4217-currency-codes.html">ISO currency code</a>, in lowercase. Must be a <a href="https://stripe.com/docs/currencies">supported currency</a>. An unset currency indicates that the plan applies to all currencies.
 * @property string $destination The balance destination to which the reserved funds are sent.
 * @property null|int $disabled_at Time at which the ReservePlan was disabled.
 * @property null|(object{release_after: int, scheduled_release: int}&\Stripe\StripeObject) $fixed_release
 * @property bool $livemode If the object exists in live mode, the value is <code>true</code>. Otherwise, the value is <code>false</code>, including for objects in a sandbox.
 * @property null|(object{}&\Stripe\StripeObject) $manual_release
 * @property null|\Stripe\StripeObject $metadata Set of <a href="https://docs.stripe.com/api/metadata">key-value pairs</a> that you can attach to an object. This can be useful for storing additional information about the object in a structured format.
 * @property int $percent The percent of each Charge to reserve.
 * @property null|(object{days_after_charge: int, days_after_fulfillment?: null|int, expires_on: null|int}&\Stripe\StripeObject) $rolling_release
 * @property string $status The current status of the ReservePlan. The ReservePlan only affects charges if it is <code>active</code>.
 * @property string $type The type of the ReservePlan.
 */
class Plan extends \Stripe\ApiResource
{
    const OBJECT_NAME = 'reserve.plan';

    const CREATED_BY_APPLICATION = 'application';
    const CREATED_BY_STRIPE = 'stripe';

    const DESTINATION_OTHER = 'other';
    const DESTINATION_RISK_RESERVED = 'risk_reserved';
    const DESTINATION_SETTLEMENT_RESERVED = 'settlement_reserved';

    const STATUS_ACTIVE = 'active';
    const STATUS_DISABLED = 'disabled';
    const STATUS_EXPIRED = 'expired';
    const STATUS_OTHER = 'other';

    const TYPE_FIXED_RELEASE = 'fixed_release';
    const TYPE_MANUAL_RELEASE = 'manual_release';
    const TYPE_OTHER = 'other';
    const TYPE_ROLLING_RELEASE = 'rolling_release';

    /**
     * Returns a list of ReservePlans on your account or on one of your connected
     * accounts. The ReservePlans are returned in sorted order, with the most recent
     * ReservePlans appearing first.
     *
     * @param null|array{destination?: string, ending_before?: string, expand?: string[], limit?: int, starting_after?: string, status?: string} $params
     * @param null|array|string $opts
     *
     * @return \Stripe\Collection<Plan> of ApiResources
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public static function all(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);
        $url = static::classUrl();

        return static::_requestPage($url, \Stripe\Collection::class, $params, $opts);
    }

    /**
     * Retrieve a ReservePlan on your account or on one of your connected accounts.
     *
     * @param array|string $id the ID of the API resource to retrieve, or an options array containing an `id` key
     * @param null|array|string $opts
     *
     * @return Plan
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
}
