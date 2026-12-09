<?php

// File generated from our OpenAPI spec

namespace Stripe\Terminal;

/**
 * Returns data collected by Terminal readers. This data is only stored for 24 hours.
 *
 * @property string $id Unique identifier for the object.
 * @property string $object String representing the object's type. Objects of the same type share the same value.
 * @property int $created Time at which the object was created. Measured in seconds since the Unix epoch.
 * @property bool $livemode If the object exists in live mode, the value is <code>true</code>. Otherwise, the value is <code>false</code>, including for objects in a sandbox.
 * @property null|(object{data: null|string}&\Stripe\StripeObject) $magstripe The magstripe data collected by the reader.
 * @property string $type The type of data collected by the reader.
 */
class ReaderCollectedData extends \Stripe\ApiResource
{
    const OBJECT_NAME = 'terminal.reader_collected_data';

    /**
     * Retrieve data collected using Reader hardware.
     *
     * @param array|string $id the ID of the API resource to retrieve, or an options array containing an `id` key
     * @param null|array|string $opts
     *
     * @return ReaderCollectedData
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
