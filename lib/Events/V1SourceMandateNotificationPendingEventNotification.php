<?php

// File generated from our OpenAPI spec

namespace Stripe\Events;

class V1SourceMandateNotificationPendingEventNotification extends \Stripe\V2\Core\EventNotification
{
    const LOOKUP_TYPE = 'v1.source.mandate_notification.pending';

    /**
     * Retrieves the full event object from the API. Make an API request on every call.
     *
     * @return V1SourceMandateNotificationPendingEvent
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function fetchEvent()
    {
        return parent::fetchEvent();
    }
}
