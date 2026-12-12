<?php

// File generated from our OpenAPI spec

namespace Stripe\Service\Terminal;

/**
 * Service factory class for API resources in the Terminal namespace.
 *
 * @property ConfigurationService $configurations
 * @property ConnectionTokenService $connectionTokens
 * @property DeployPlanService $deployPlans
 * @property DeviceAssetService $deviceAssets
 * @property DeviceAssetVersionService $deviceAssetVersions
 * @property DeviceDeployGroupService $deviceDeployGroups
 * @property LocationService $locations
 * @property OnboardingLinkService $onboardingLinks
 * @property ReaderCollectedDataService $readerCollectedData
 * @property ReaderService $readers
 */
class TerminalServiceFactory extends \Stripe\Service\AbstractServiceFactory
{
    /**
     * @var array<string, string>
     */
    private static $classMap = [
        'configurations' => ConfigurationService::class,
        'connectionTokens' => ConnectionTokenService::class,
        'deployPlans' => DeployPlanService::class,
        'deviceAssets' => DeviceAssetService::class,
        'deviceAssetVersions' => DeviceAssetVersionService::class,
        'deviceDeployGroups' => DeviceDeployGroupService::class,
        'locations' => LocationService::class,
        'onboardingLinks' => OnboardingLinkService::class,
        'readerCollectedData' => ReaderCollectedDataService::class,
        'readers' => ReaderService::class,
    ];

    protected function getServiceClass($name)
    {
        return \array_key_exists($name, self::$classMap) ? self::$classMap[$name] : null;
    }
}
