<?php

// File generated from our OpenAPI spec

namespace Stripe\Events;

class V1SourceMandateNotificationSubmittedEventNotification extends \Stripe\V2\Core\EventNotification
{
    const LOOKUP_TYPE = 'v1.source.mandate_notification.submitted';

    /**
     * Retrieves the full event object from the API. Make an API request on every call.
     *
     * @return V1SourceMandateNotificationSubmittedEvent
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function fetchEvent()
    {
        return parent::fetchEvent();
    }
}
