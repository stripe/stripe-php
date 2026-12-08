<?php

// File generated from our OpenAPI spec

namespace Stripe\Service\V2\Provisioning;

/**
 * @phpstan-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 *
 * @psalm-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 */
class PaymentProfileService extends \Stripe\Service\AbstractService
{
    /**
     * Retrieves the payment profile for the current project.
     *
     * @param null|array{livemode?: bool} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Provisioning\PaymentProfile
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function retrieve(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('get', '/v2/provisioning/payment_profile', $params, $opts, [
            'response_schema' => [
                'kind' => 'object',
                'fields' => [
                    'providers' => [
                        'kind' => 'array',
                        'element' => [
                            'kind' => 'object',
                            'fields' => [
                                'usage_limits' => [
                                    'kind' => 'object',
                                    'fields' => [
                                        'max_amount' => [
                                            'kind' => 'int64_string',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'usage_limits' => [
                        'kind' => 'object',
                        'fields' => [
                            'max_amount' => ['kind' => 'int64_string'],
                        ],
                    ],
                ],
            ],
        ]);
    }

    /**
     * Updates the usage limit on the payment profile for a provider.
     *
     * @param null|array{livemode?: bool, provider?: string, usage_limits: array{currency: string, max_amount: int, recurring_interval: string}} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Provisioning\PaymentProfile
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function updateLimit(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', '/v2/provisioning/payment_profile/update_limit', $params, $opts, [
            'request_schema' => [
                'kind' => 'object',
                'fields' => [
                    'usage_limits' => [
                        'kind' => 'object',
                        'fields' => [
                            'max_amount' => ['kind' => 'int64_string'],
                        ],
                    ],
                ],
            ],
            'response_schema' => [
                'kind' => 'object',
                'fields' => [
                    'providers' => [
                        'kind' => 'array',
                        'element' => [
                            'kind' => 'object',
                            'fields' => [
                                'usage_limits' => [
                                    'kind' => 'object',
                                    'fields' => [
                                        'max_amount' => [
                                            'kind' => 'int64_string',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'usage_limits' => [
                        'kind' => 'object',
                        'fields' => [
                            'max_amount' => ['kind' => 'int64_string'],
                        ],
                    ],
                ],
            ],
        ]);
    }
}
