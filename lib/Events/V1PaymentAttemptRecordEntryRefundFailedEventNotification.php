<?php

// File generated from our OpenAPI spec

namespace Stripe\Events;

class V1PaymentAttemptRecordEntryRefundFailedEventNotification extends \Stripe\V2\Core\EventNotification
{
    const LOOKUP_TYPE = 'v1.payment_attempt_record_entry.refund_failed';

    /**
     * Retrieves the full event object from the API. Make an API request on every call.
     *
     * @return V1PaymentAttemptRecordEntryRefundFailedEvent
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function fetchEvent()
    {
        return parent::fetchEvent();
    }
}
