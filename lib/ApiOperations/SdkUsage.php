<?php

namespace Stripe\ApiOperations;

/**
 * @internal
 */
trait SdkUsage
{
    /** @var string[] */
    protected $sdkUsage = [];

    /**
     * @internal usage labels to send with requests for further pages
     *
     * @param string[] $sdkUsage
     */
    public function setSdkUsage($sdkUsage)
    {
        $this->sdkUsage = $sdkUsage;
    }
}
