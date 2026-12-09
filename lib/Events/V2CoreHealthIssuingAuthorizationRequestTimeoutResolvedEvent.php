<?php

// File generated from our OpenAPI spec

namespace Stripe\Events;

/**
 * @property \Stripe\EventData\V2CoreHealthIssuingAuthorizationRequestTimeoutResolvedEventData $data data associated with the event
 */
class V2CoreHealthIssuingAuthorizationRequestTimeoutResolvedEvent extends \Stripe\V2\Core\Event
{
    const LOOKUP_TYPE = 'v2.core.health.issuing_authorization_request_timeout.resolved';

    public static function constructFrom(
        $values,
        #[\SensitiveParameter]
        $opts = null,
        $apiMode = 'v2'
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);
        $evt = parent::constructFrom($values, $opts, $apiMode);
        if (null !== $evt->data) {
            $evt->data = \Stripe\EventData\V2CoreHealthIssuingAuthorizationRequestTimeoutResolvedEventData::constructFrom($evt->data, $opts, $apiMode);
        }

        return $evt;
    }
}
