<?php

namespace Stripe\Service;

/**
 * Trait for service factories or auxiliary services
 * that have to navigate to other services.
 */
trait ServiceNavigatorTrait
{
    /** @var array<string, AbstractService|AbstractServiceFactory> */
    protected $services = [];

    /** @var \Stripe\StripeClientInterface */
    protected $client;

    protected function getServiceClass($name)
    {
        \trigger_error('Undefined property: ' . static::class . '::$' . $name);
    }

    private function createService($name, $serviceClass)
    {
        $service = new $serviceClass($this->client);
        $service->setSdkNamespace($this->sdkNamespaceFor($name));

        return $service;
    }

    private function sdkNamespaceFor($name)
    {
        if (!$this instanceof CoreServiceFactory) {
            return $this->sdkNamespace;
        }
        if ('v1' === $name) {
            return 'explicit_v1';
        }
        if ('v2' === $name) {
            return 'v2';
        }

        return 'oauth' === $name ? 'not_applicable' : 'root';
    }

    public function __get($name)
    {
        $serviceClass = $this->getServiceClass($name);
        if (null !== $serviceClass) {
            if (!\array_key_exists($name, $this->services)) {
                $this->services[$name] = $this->createService($name, $serviceClass);
            }

            return $this->services[$name];
        }

        \trigger_error('Undefined property: ' . static::class . '::$' . $name);

        return null;
    }

    /**
     * @param string $name
     *
     * @return null|AbstractService|AbstractServiceFactory
     */
    public function getService($name)
    {
        $serviceClass = $this->getServiceClass($name);
        if (null !== $serviceClass) {
            if (!\array_key_exists($name, $this->services)) {
                $this->services[$name] = $this->createService($name, $serviceClass);
            }

            return $this->services[$name];
        }

        \trigger_error('Undefined property: ' . static::class . '::$' . $name);

        return null;
    }
}
