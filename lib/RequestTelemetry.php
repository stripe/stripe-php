<?php

namespace Stripe;

/**
 * Class RequestTelemetry.
 *
 * Tracks client request telemetry
 */
class RequestTelemetry
{
    /** @var null|string */
    public $requestId;
    /** @var int */
    public $requestDuration;
    /** @var string[] */
    public $usage;
    /** @var null|int */
    public $httpStatus;
    /** @var null|'api_error'|'connection_error'|'invalid_response'|'timeout' */
    public $error;
    /** @var null|int */
    public $requestStartMs;
    /** @var null|int */
    public $retryCount;
    /** @var null|string */
    public $requestMetricId;

    /**
     * Initialize a new telemetry object.
     *
     * @param null|string $requestId the request's request ID, if the response had one
     * @param int $requestDuration the request's duration in milliseconds
     * @param string[] $usage names of tracked behaviors associated with this request
     * @param null|int $httpStatus the HTTP status code, if a response was received
     * @param null|string $error the terminal client request error, if any
     * @param null|int $requestStartMs the request's start time as epoch milliseconds
     * @param null|int $retryCount the number of retries made before the final attempt
     * @param null|string $requestMetricId a unique identifier for this metric
     */
    public function __construct(
        $requestId,
        $requestDuration,
        $usage = [],
        $httpStatus = null,
        $error = null,
        $requestStartMs = null,
        $retryCount = null,
        $requestMetricId = null
    ) {
        $this->requestId = $requestId;
        $this->requestDuration = $requestDuration;
        $this->usage = $usage;
        $this->httpStatus = $httpStatus;
        $this->error = $error;
        $this->requestStartMs = $requestStartMs;
        $this->retryCount = $retryCount;
        $this->requestMetricId = $requestMetricId;
    }
}
