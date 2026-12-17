<?php

// File generated from our OpenAPI spec

namespace Stripe\Events;

class V1PaymentAttemptRecordEntryRefundedEventNotification extends \Stripe\V2\Core\EventNotification
{
    const LOOKUP_TYPE = 'v1.payment_attempt_record_entry.refunded';

    /**
     * Retrieves the full event object from the API. Make an API request on every call.
     *
     * @return V1PaymentAttemptRecordEntryRefundedEvent
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function fetchEvent()
    {
        return parent::fetchEvent();
    }
}
