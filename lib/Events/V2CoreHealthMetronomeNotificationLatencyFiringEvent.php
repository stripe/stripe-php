<?php

// File generated from our OpenAPI spec

namespace Stripe\Events;

/**
 * @property \Stripe\EventData\V2CoreHealthMetronomeNotificationLatencyFiringEventData $data data associated with the event
 */
class V2CoreHealthMetronomeNotificationLatencyFiringEvent extends \Stripe\V2\Core\Event
{
    const LOOKUP_TYPE = 'v2.core.health.metronome_notification_latency.firing';

    public static function constructFrom(
        $values,
        #[\SensitiveParameter]
        $opts = null,
        $apiMode = 'v2'
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);
        $evt = parent::constructFrom($values, $opts, $apiMode);
        if (null !== $evt->data) {
            $evt->data = \Stripe\EventData\V2CoreHealthMetronomeNotificationLatencyFiringEventData::constructFrom($evt->data, $opts, $apiMode);
        }

        return $evt;
    }
}
