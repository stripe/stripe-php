<?php

// File generated from our OpenAPI spec

namespace Stripe\Events;

class V1PaymentAttemptRecordEntryCaptureSettledEventNotification extends \Stripe\V2\Core\EventNotification
{
    const LOOKUP_TYPE = 'v1.payment_attempt_record_entry.capture_settled';

    /**
     * Retrieves the full event object from the API. Make an API request on every call.
     *
     * @return V1PaymentAttemptRecordEntryCaptureSettledEvent
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function fetchEvent()
    {
        return parent::fetchEvent();
    }
}
