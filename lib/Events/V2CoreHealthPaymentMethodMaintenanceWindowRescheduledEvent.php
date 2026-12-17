<?php

// File generated from our OpenAPI spec

namespace Stripe\Events;

/**
 * @property \Stripe\EventData\V2CoreHealthPaymentMethodMaintenanceWindowRescheduledEventData $data data associated with the event
 */
class V2CoreHealthPaymentMethodMaintenanceWindowRescheduledEvent extends \Stripe\V2\Core\Event
{
    const LOOKUP_TYPE = 'v2.core.health.payment_method_maintenance_window.rescheduled';

    public static function constructFrom(
        $values,
        #[\SensitiveParameter]
        $opts = null,
        $apiMode = 'v2'
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);
        $evt = parent::constructFrom($values, $opts, $apiMode);
        if (null !== $evt->data) {
            $evt->data = \Stripe\EventData\V2CoreHealthPaymentMethodMaintenanceWindowRescheduledEventData::constructFrom($evt->data, $opts, $apiMode);
        }

        return $evt;
    }
}
