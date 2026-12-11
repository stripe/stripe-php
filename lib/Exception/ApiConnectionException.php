<?php

namespace Stripe\Exception;

/**
 * ApiConnection is thrown in the event that the SDK can't connect to Stripe's
 * servers. That can be for a variety of different reasons from a downed
 * network to a bad TLS certificate.
 */
class ApiConnectionException extends ApiErrorException
{
    /** @var bool */
    protected $timeout = false;

    /** @var null|int */
    protected $retryCount;

    /**
     * Whether the request failed because it timed out.
     *
     * @return bool
     */
    public function isTimeout()
    {
        return $this->timeout;
    }

    /**
     * @param bool $timeout
     */
    public function setTimeout($timeout)
    {
        $this->timeout = $timeout;
    }

    /**
     * The number of retries made before this error was thrown, if known.
     *
     * @return null|int
     */
    public function getRetryCount()
    {
        return $this->retryCount;
    }

    /**
     * @param null|int $retryCount
     */
    public function setRetryCount($retryCount)
    {
        $this->retryCount = $retryCount;
    }
}
