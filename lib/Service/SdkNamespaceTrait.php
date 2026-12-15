<?php

namespace Stripe\Service;

/**
 * The namespace (root, v1 or v2) a service or factory was accessed through.
 *
 * @internal
 */
trait SdkNamespaceTrait
{
    /** @var null|string */
    protected $sdkNamespace;

    /**
     * @internal
     *
     * @param null|string $sdkNamespace
     */
    public function setSdkNamespace($sdkNamespace)
    {
        $this->sdkNamespace = $sdkNamespace;
    }

    /**
     * @internal
     *
     * @return null|string
     */
    public function getSdkNamespace()
    {
        return $this->sdkNamespace;
    }
}
