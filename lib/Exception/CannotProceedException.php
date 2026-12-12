<?php

// File generated from our OpenAPI spec

namespace Stripe\Exception;

class CannotProceedException extends ApiErrorException
{
    protected $reason;

    protected $testClock;

    public static function factory(
        $message,
        $httpStatus = null,
        $httpBody = null,
        $jsonBody = null,
        $httpHeaders = null,
        $stripeCode = null,
        $reason = null,
        $testClock = null
    ) {
        $instance = parent::factory($message, $httpStatus, $httpBody, $jsonBody, $httpHeaders, $stripeCode);
        $instance->setReason($reason);
        $instance->setTestClock($testClock);

        return $instance;
    }

    public function getReason()
    {
        return $this->reason;
    }

    public function setReason($reason)
    {
        $this->reason = $reason;
    }

    public function getTestClock()
    {
        return $this->testClock;
    }

    public function setTestClock($testClock)
    {
        $this->testClock = $testClock;
    }
}
