<?php

// File generated from our OpenAPI spec

namespace Stripe\Events;

/**
 * @property \Stripe\EventData\V2CoreHealthCustomPaymentMethodAdapterDegradedFiringEventData $data data associated with the event
 */
class V2CoreHealthCustomPaymentMethodAdapterDegradedFiringEvent extends \Stripe\V2\Core\Event
{
    const LOOKUP_TYPE = 'v2.core.health.custom_payment_method_adapter_degraded.firing';

    public static function constructFrom(
        $values,
        #[\SensitiveParameter]
        $opts = null,
        $apiMode = 'v2'
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);
        $evt = parent::constructFrom($values, $opts, $apiMode);
        if (null !== $evt->data) {
            $evt->data = \Stripe\EventData\V2CoreHealthCustomPaymentMethodAdapterDegradedFiringEventData::constructFrom($evt->data, $opts, $apiMode);
        }

        return $evt;
    }
}
