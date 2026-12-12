<?php

// File generated from our OpenAPI spec

namespace Stripe\Events;

class V1ReserveHoldReleaseScheduleChangedEventNotification extends \Stripe\V2\Core\EventNotification
{
    const LOOKUP_TYPE = 'v1.reserve.hold.release_schedule_changed';

    /**
     * Retrieves the full event object from the API. Make an API request on every call.
     *
     * @return V1ReserveHoldReleaseScheduleChangedEvent
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function fetchEvent()
    {
        return parent::fetchEvent();
    }
}
