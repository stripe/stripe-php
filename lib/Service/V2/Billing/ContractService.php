<?php

// File generated from our OpenAPI spec

namespace Stripe\Service\V2\Billing;

/**
 * @property Contracts\TermService $terms
 *
 * @phpstan-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 *
 * @psalm-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 */
class ContractService extends \Stripe\Service\AbstractService
{
    use \Stripe\Service\ServiceNavigatorTrait;

    protected static $classMap = ['terms' => Contracts\TermService::class];

    /**
     * Activate a draft contract.
     *
     * @param string $id
     * @param null|array{include?: string[]} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Billing\Contract
     *
     * @throws \Stripe\Exception\RateLimitException
     */
    public function activate(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', $this->buildPath('/v2/billing/contracts/%s/activate', $id), $params, $opts, [
            'response_schema' => [
                'kind' => 'object',
                'fields' => [
                    'pricing_lines' => [
                        'kind' => 'object',
                        'fields' => [
                            'data' => [
                                'kind' => 'array',
                                'element' => [
                                    'kind' => 'object',
                                    'fields' => [
                                        'pricing' => [
                                            'kind' => 'object',
                                            'fields' => [
                                                'price_details' => [
                                                    'kind' => 'object',
                                                    'fields' => [
                                                        'current_quantity' => [
                                                            'kind' => 'decimal_string',
                                                        ],
                                                        'pricing_overrides' => [
                                                            'kind' => 'object',
                                                            'fields' => [
                                                                'data' => [
                                                                    'kind' => 'array',
                                                                    'element' => [
                                                                        'kind' => 'object',
                                                                        'fields' => [
                                                                            'overwrite_price' => [
                                                                                'kind' => 'object',
                                                                                'fields' => [
                                                                                    'tiers' => [
                                                                                        'kind' => 'array',
                                                                                        'element' => [
                                                                                            'kind' => 'object',
                                                                                            'fields' => [
                                                                                                'flat_amount_decimal' => [
                                                                                                    'kind' => 'decimal_string',
                                                                                                ],
                                                                                                'unit_amount_decimal' => [
                                                                                                    'kind' => 'decimal_string',
                                                                                                ],
                                                                                                'up_to' => [
                                                                                                    'kind' => 'int64_string',
                                                                                                ],
                                                                                                'up_to_decimal' => [
                                                                                                    'kind' => 'decimal_string',
                                                                                                ],
                                                                                            ],
                                                                                        ],
                                                                                    ],
                                                                                ],
                                                                            ],
                                                                        ],
                                                                    ],
                                                                ],
                                                            ],
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'terms' => [
                        'kind' => 'object',
                        'fields' => [
                            'data' => [
                                'kind' => 'array',
                                'element' => [
                                    'kind' => 'object',
                                    'fields' => [
                                        'pricing_override' => [
                                            'kind' => 'object',
                                            'fields' => [
                                                'multiply' => [
                                                    'kind' => 'object',
                                                    'fields' => [
                                                        'factor' => [
                                                            'kind' => 'decimal_string',
                                                        ],
                                                    ],
                                                ],
                                                'overwrite' => [
                                                    'kind' => 'object',
                                                    'fields' => [
                                                        'tiers' => [
                                                            'kind' => 'array',
                                                            'element' => [
                                                                'kind' => 'object',
                                                                'fields' => [
                                                                    'flat_amount_decimal' => [
                                                                        'kind' => 'decimal_string',
                                                                    ],
                                                                    'unit_amount_decimal' => [
                                                                        'kind' => 'decimal_string',
                                                                    ],
                                                                    'up_to' => [
                                                                        'kind' => 'int64_string',
                                                                    ],
                                                                ],
                                                            ],
                                                        ],
                                                        'unit_amount_decimal' => [
                                                            'kind' => 'decimal_string',
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                        'recurring_price' => [
                                            'kind' => 'object',
                                            'fields' => [
                                                'quantity' => [
                                                    'kind' => 'decimal_string',
                                                ],
                                            ],
                                        ],
                                        'scheduled_fee' => [
                                            'kind' => 'object',
                                            'fields' => [
                                                'bill_schedule' => [
                                                    'kind' => 'object',
                                                    'fields' => [
                                                        'custom' => [
                                                            'kind' => 'array',
                                                            'element' => [
                                                                'kind' => 'object',
                                                                'fields' => [
                                                                    'quantity' => [
                                                                        'kind' => 'decimal_string',
                                                                    ],
                                                                    'unit_amount_decimal' => [
                                                                        'kind' => 'decimal_string',
                                                                    ],
                                                                ],
                                                            ],
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ]);
    }

    /**
     * List contracts.
     *
     * @param null|array{customer?: string, include?: string[], limit?: int} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Collection<\Stripe\V2\Billing\Contract>
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function all(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->requestCollection('get', '/v2/billing/contracts', $params, $opts, [
            'response_schema' => [
                'kind' => 'object',
                'fields' => [
                    'data' => [
                        'kind' => 'array',
                        'element' => [
                            'kind' => 'object',
                            'fields' => [
                                'pricing_lines' => [
                                    'kind' => 'object',
                                    'fields' => [
                                        'data' => [
                                            'kind' => 'array',
                                            'element' => [
                                                'kind' => 'object',
                                                'fields' => [
                                                    'pricing' => [
                                                        'kind' => 'object',
                                                        'fields' => [
                                                            'price_details' => [
                                                                'kind' => 'object',
                                                                'fields' => [
                                                                    'current_quantity' => [
                                                                        'kind' => 'decimal_string',
                                                                    ],
                                                                    'pricing_overrides' => [
                                                                        'kind' => 'object',
                                                                        'fields' => [
                                                                            'data' => [
                                                                                'kind' => 'array',
                                                                                'element' => [
                                                                                    'kind' => 'object',
                                                                                    'fields' => [
                                                                                        'overwrite_price' => [
                                                                                            'kind' => 'object',
                                                                                            'fields' => [
                                                                                                'tiers' => [
                                                                                                    'kind' => 'array',
                                                                                                    'element' => [
                                                                                                        'kind' => 'object',
                                                                                                        'fields' => [
                                                                                                            'flat_amount_decimal' => [
                                                                                                                'kind' => 'decimal_string',
                                                                                                            ],
                                                                                                            'unit_amount_decimal' => [
                                                                                                                'kind' => 'decimal_string',
                                                                                                            ],
                                                                                                            'up_to' => [
                                                                                                                'kind' => 'int64_string',
                                                                                                            ],
                                                                                                            'up_to_decimal' => [
                                                                                                                'kind' => 'decimal_string',
                                                                                                            ],
                                                                                                        ],
                                                                                                    ],
                                                                                                ],
                                                                                            ],
                                                                                        ],
                                                                                    ],
                                                                                ],
                                                                            ],
                                                                        ],
                                                                    ],
                                                                ],
                                                            ],
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                                'terms' => [
                                    'kind' => 'object',
                                    'fields' => [
                                        'data' => [
                                            'kind' => 'array',
                                            'element' => [
                                                'kind' => 'object',
                                                'fields' => [
                                                    'pricing_override' => [
                                                        'kind' => 'object',
                                                        'fields' => [
                                                            'multiply' => [
                                                                'kind' => 'object',
                                                                'fields' => [
                                                                    'factor' => [
                                                                        'kind' => 'decimal_string',
                                                                    ],
                                                                ],
                                                            ],
                                                            'overwrite' => [
                                                                'kind' => 'object',
                                                                'fields' => [
                                                                    'tiers' => [
                                                                        'kind' => 'array',
                                                                        'element' => [
                                                                            'kind' => 'object',
                                                                            'fields' => [
                                                                                'flat_amount_decimal' => [
                                                                                    'kind' => 'decimal_string',
                                                                                ],
                                                                                'unit_amount_decimal' => [
                                                                                    'kind' => 'decimal_string',
                                                                                ],
                                                                                'up_to' => [
                                                                                    'kind' => 'int64_string',
                                                                                ],
                                                                            ],
                                                                        ],
                                                                    ],
                                                                    'unit_amount_decimal' => [
                                                                        'kind' => 'decimal_string',
                                                                    ],
                                                                ],
                                                            ],
                                                        ],
                                                    ],
                                                    'recurring_price' => [
                                                        'kind' => 'object',
                                                        'fields' => [
                                                            'quantity' => [
                                                                'kind' => 'decimal_string',
                                                            ],
                                                        ],
                                                    ],
                                                    'scheduled_fee' => [
                                                        'kind' => 'object',
                                                        'fields' => [
                                                            'bill_schedule' => [
                                                                'kind' => 'object',
                                                                'fields' => [
                                                                    'custom' => [
                                                                        'kind' => 'array',
                                                                        'element' => [
                                                                            'kind' => 'object',
                                                                            'fields' => [
                                                                                'quantity' => [
                                                                                    'kind' => 'decimal_string',
                                                                                ],
                                                                                'unit_amount_decimal' => [
                                                                                    'kind' => 'decimal_string',
                                                                                ],
                                                                            ],
                                                                        ],
                                                                    ],
                                                                ],
                                                            ],
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ]);
    }

    /**
     * Cancel an active contract.
     *
     * @param string $id
     * @param null|array{include?: string[], proration_behavior?: string, terms?: array{proration_behavior?: string, term: array{id?: string, lookup_key?: string, type: string}}[]} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Billing\Contract
     *
     * @throws \Stripe\Exception\RateLimitException
     */
    public function cancel(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', $this->buildPath('/v2/billing/contracts/%s/cancel', $id), $params, $opts, [
            'response_schema' => [
                'kind' => 'object',
                'fields' => [
                    'pricing_lines' => [
                        'kind' => 'object',
                        'fields' => [
                            'data' => [
                                'kind' => 'array',
                                'element' => [
                                    'kind' => 'object',
                                    'fields' => [
                                        'pricing' => [
                                            'kind' => 'object',
                                            'fields' => [
                                                'price_details' => [
                                                    'kind' => 'object',
                                                    'fields' => [
                                                        'current_quantity' => [
                                                            'kind' => 'decimal_string',
                                                        ],
                                                        'pricing_overrides' => [
                                                            'kind' => 'object',
                                                            'fields' => [
                                                                'data' => [
                                                                    'kind' => 'array',
                                                                    'element' => [
                                                                        'kind' => 'object',
                                                                        'fields' => [
                                                                            'overwrite_price' => [
                                                                                'kind' => 'object',
                                                                                'fields' => [
                                                                                    'tiers' => [
                                                                                        'kind' => 'array',
                                                                                        'element' => [
                                                                                            'kind' => 'object',
                                                                                            'fields' => [
                                                                                                'flat_amount_decimal' => [
                                                                                                    'kind' => 'decimal_string',
                                                                                                ],
                                                                                                'unit_amount_decimal' => [
                                                                                                    'kind' => 'decimal_string',
                                                                                                ],
                                                                                                'up_to' => [
                                                                                                    'kind' => 'int64_string',
                                                                                                ],
                                                                                                'up_to_decimal' => [
                                                                                                    'kind' => 'decimal_string',
                                                                                                ],
                                                                                            ],
                                                                                        ],
                                                                                    ],
                                                                                ],
                                                                            ],
                                                                        ],
                                                                    ],
                                                                ],
                                                            ],
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'terms' => [
                        'kind' => 'object',
                        'fields' => [
                            'data' => [
                                'kind' => 'array',
                                'element' => [
                                    'kind' => 'object',
                                    'fields' => [
                                        'pricing_override' => [
                                            'kind' => 'object',
                                            'fields' => [
                                                'multiply' => [
                                                    'kind' => 'object',
                                                    'fields' => [
                                                        'factor' => [
                                                            'kind' => 'decimal_string',
                                                        ],
                                                    ],
                                                ],
                                                'overwrite' => [
                                                    'kind' => 'object',
                                                    'fields' => [
                                                        'tiers' => [
                                                            'kind' => 'array',
                                                            'element' => [
                                                                'kind' => 'object',
                                                                'fields' => [
                                                                    'flat_amount_decimal' => [
                                                                        'kind' => 'decimal_string',
                                                                    ],
                                                                    'unit_amount_decimal' => [
                                                                        'kind' => 'decimal_string',
                                                                    ],
                                                                    'up_to' => [
                                                                        'kind' => 'int64_string',
                                                                    ],
                                                                ],
                                                            ],
                                                        ],
                                                        'unit_amount_decimal' => [
                                                            'kind' => 'decimal_string',
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                        'recurring_price' => [
                                            'kind' => 'object',
                                            'fields' => [
                                                'quantity' => [
                                                    'kind' => 'decimal_string',
                                                ],
                                            ],
                                        ],
                                        'scheduled_fee' => [
                                            'kind' => 'object',
                                            'fields' => [
                                                'bill_schedule' => [
                                                    'kind' => 'object',
                                                    'fields' => [
                                                        'custom' => [
                                                            'kind' => 'array',
                                                            'element' => [
                                                                'kind' => 'object',
                                                                'fields' => [
                                                                    'quantity' => [
                                                                        'kind' => 'decimal_string',
                                                                    ],
                                                                    'unit_amount_decimal' => [
                                                                        'kind' => 'decimal_string',
                                                                    ],
                                                                ],
                                                            ],
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ]);
    }

    /**
     * Create a draft contract.
     *
     * @param null|array{billing_cycle_anchor?: array{config?: array{day_of_month: int, hour?: int, minute?: int, month_of_year?: int, second?: int}, timestamp?: string, type: string}, billing_settings?: array{bill_settings_details?: array{calculation?: array{tax?: array{type: string}}, invoice?: array{time_until_due?: array{interval: string, interval_count: int}}}, billing_profile_details: array{customer: string, default_payment_method?: string}, collection_settings_details: array{collection_method: string, payment_method_configuration?: string}}, contract_number: string, currency: string, include?: string[], metadata?: array<string, string>, terms?: array{lookup_key?: string, metadata?: array<string, string>, pricing_override?: array{criteria?: array{terms?: array{id?: string, lookup_key?: string, type: string}[], type: string}[], ends_at?: array{timestamp?: string, type: string}, multiply?: array{factor: string}, overwrite?: array{billing_scheme?: string, tiers?: array{flat_amount_decimal?: string, unit_amount_decimal?: string, up_to?: int}[], tiers_mode?: string, unit_amount_decimal?: string}, priority?: int, starts_at: array{timestamp?: string, type: string}, type: string}, recurring_price?: array{ends_at?: array{timestamp?: string, type: string}, price: string, quantity?: string, starts_at: array{timestamp?: string, type: string}}, scheduled_fee?: array{bill_schedule: array{custom?: array{bill_at: array{timestamp?: string, type: string}, quantity?: string, unit_amount_decimal: string}[], type: string}, product: string, service_period?: array{ends_at: array{timestamp?: string, type: string}, starts_at: array{timestamp?: string, type: string}}}, type: string}[]} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Billing\Contract
     *
     * @throws \Stripe\Exception\AlreadyExistsException
     */
    public function create(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', '/v2/billing/contracts', $params, $opts, [
            'request_schema' => [
                'kind' => 'object',
                'fields' => [
                    'terms' => [
                        'kind' => 'array',
                        'element' => [
                            'kind' => 'object',
                            'fields' => [
                                'pricing_override' => [
                                    'kind' => 'object',
                                    'fields' => [
                                        'multiply' => [
                                            'kind' => 'object',
                                            'fields' => [
                                                'factor' => [
                                                    'kind' => 'decimal_string',
                                                ],
                                            ],
                                        ],
                                        'overwrite' => [
                                            'kind' => 'object',
                                            'fields' => [
                                                'tiers' => [
                                                    'kind' => 'array',
                                                    'element' => [
                                                        'kind' => 'object',
                                                        'fields' => [
                                                            'flat_amount_decimal' => [
                                                                'kind' => 'decimal_string',
                                                            ],
                                                            'unit_amount_decimal' => [
                                                                'kind' => 'decimal_string',
                                                            ],
                                                            'up_to' => [
                                                                'kind' => 'int64_string',
                                                            ],
                                                        ],
                                                    ],
                                                ],
                                                'unit_amount_decimal' => [
                                                    'kind' => 'decimal_string',
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                                'recurring_price' => [
                                    'kind' => 'object',
                                    'fields' => [
                                        'quantity' => [
                                            'kind' => 'decimal_string',
                                        ],
                                    ],
                                ],
                                'scheduled_fee' => [
                                    'kind' => 'object',
                                    'fields' => [
                                        'bill_schedule' => [
                                            'kind' => 'object',
                                            'fields' => [
                                                'custom' => [
                                                    'kind' => 'array',
                                                    'element' => [
                                                        'kind' => 'object',
                                                        'fields' => [
                                                            'quantity' => [
                                                                'kind' => 'decimal_string',
                                                            ],
                                                            'unit_amount_decimal' => [
                                                                'kind' => 'decimal_string',
                                                            ],
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'response_schema' => [
                'kind' => 'object',
                'fields' => [
                    'pricing_lines' => [
                        'kind' => 'object',
                        'fields' => [
                            'data' => [
                                'kind' => 'array',
                                'element' => [
                                    'kind' => 'object',
                                    'fields' => [
                                        'pricing' => [
                                            'kind' => 'object',
                                            'fields' => [
                                                'price_details' => [
                                                    'kind' => 'object',
                                                    'fields' => [
                                                        'current_quantity' => [
                                                            'kind' => 'decimal_string',
                                                        ],
                                                        'pricing_overrides' => [
                                                            'kind' => 'object',
                                                            'fields' => [
                                                                'data' => [
                                                                    'kind' => 'array',
                                                                    'element' => [
                                                                        'kind' => 'object',
                                                                        'fields' => [
                                                                            'overwrite_price' => [
                                                                                'kind' => 'object',
                                                                                'fields' => [
                                                                                    'tiers' => [
                                                                                        'kind' => 'array',
                                                                                        'element' => [
                                                                                            'kind' => 'object',
                                                                                            'fields' => [
                                                                                                'flat_amount_decimal' => [
                                                                                                    'kind' => 'decimal_string',
                                                                                                ],
                                                                                                'unit_amount_decimal' => [
                                                                                                    'kind' => 'decimal_string',
                                                                                                ],
                                                                                                'up_to' => [
                                                                                                    'kind' => 'int64_string',
                                                                                                ],
                                                                                                'up_to_decimal' => [
                                                                                                    'kind' => 'decimal_string',
                                                                                                ],
                                                                                            ],
                                                                                        ],
                                                                                    ],
                                                                                ],
                                                                            ],
                                                                        ],
                                                                    ],
                                                                ],
                                                            ],
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'terms' => [
                        'kind' => 'object',
                        'fields' => [
                            'data' => [
                                'kind' => 'array',
                                'element' => [
                                    'kind' => 'object',
                                    'fields' => [
                                        'pricing_override' => [
                                            'kind' => 'object',
                                            'fields' => [
                                                'multiply' => [
                                                    'kind' => 'object',
                                                    'fields' => [
                                                        'factor' => [
                                                            'kind' => 'decimal_string',
                                                        ],
                                                    ],
                                                ],
                                                'overwrite' => [
                                                    'kind' => 'object',
                                                    'fields' => [
                                                        'tiers' => [
                                                            'kind' => 'array',
                                                            'element' => [
                                                                'kind' => 'object',
                                                                'fields' => [
                                                                    'flat_amount_decimal' => [
                                                                        'kind' => 'decimal_string',
                                                                    ],
                                                                    'unit_amount_decimal' => [
                                                                        'kind' => 'decimal_string',
                                                                    ],
                                                                    'up_to' => [
                                                                        'kind' => 'int64_string',
                                                                    ],
                                                                ],
                                                            ],
                                                        ],
                                                        'unit_amount_decimal' => [
                                                            'kind' => 'decimal_string',
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                        'recurring_price' => [
                                            'kind' => 'object',
                                            'fields' => [
                                                'quantity' => [
                                                    'kind' => 'decimal_string',
                                                ],
                                            ],
                                        ],
                                        'scheduled_fee' => [
                                            'kind' => 'object',
                                            'fields' => [
                                                'bill_schedule' => [
                                                    'kind' => 'object',
                                                    'fields' => [
                                                        'custom' => [
                                                            'kind' => 'array',
                                                            'element' => [
                                                                'kind' => 'object',
                                                                'fields' => [
                                                                    'quantity' => [
                                                                        'kind' => 'decimal_string',
                                                                    ],
                                                                    'unit_amount_decimal' => [
                                                                        'kind' => 'decimal_string',
                                                                    ],
                                                                ],
                                                            ],
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ]);
    }

    /**
     * Delete a draft contract.
     *
     * @param string $id
     * @param null|array $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\DeletedObject
     *
     * @throws \Stripe\Exception\RateLimitException
     */
    public function delete(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('delete', $this->buildPath('/v2/billing/contracts/%s', $id), $params, $opts);
    }

    /**
     * Retrieve a contract.
     *
     * @param string $id
     * @param null|array{include?: string[]} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Billing\Contract
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function retrieve(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('get', $this->buildPath('/v2/billing/contracts/%s', $id), $params, $opts, [
            'response_schema' => [
                'kind' => 'object',
                'fields' => [
                    'pricing_lines' => [
                        'kind' => 'object',
                        'fields' => [
                            'data' => [
                                'kind' => 'array',
                                'element' => [
                                    'kind' => 'object',
                                    'fields' => [
                                        'pricing' => [
                                            'kind' => 'object',
                                            'fields' => [
                                                'price_details' => [
                                                    'kind' => 'object',
                                                    'fields' => [
                                                        'current_quantity' => [
                                                            'kind' => 'decimal_string',
                                                        ],
                                                        'pricing_overrides' => [
                                                            'kind' => 'object',
                                                            'fields' => [
                                                                'data' => [
                                                                    'kind' => 'array',
                                                                    'element' => [
                                                                        'kind' => 'object',
                                                                        'fields' => [
                                                                            'overwrite_price' => [
                                                                                'kind' => 'object',
                                                                                'fields' => [
                                                                                    'tiers' => [
                                                                                        'kind' => 'array',
                                                                                        'element' => [
                                                                                            'kind' => 'object',
                                                                                            'fields' => [
                                                                                                'flat_amount_decimal' => [
                                                                                                    'kind' => 'decimal_string',
                                                                                                ],
                                                                                                'unit_amount_decimal' => [
                                                                                                    'kind' => 'decimal_string',
                                                                                                ],
                                                                                                'up_to' => [
                                                                                                    'kind' => 'int64_string',
                                                                                                ],
                                                                                                'up_to_decimal' => [
                                                                                                    'kind' => 'decimal_string',
                                                                                                ],
                                                                                            ],
                                                                                        ],
                                                                                    ],
                                                                                ],
                                                                            ],
                                                                        ],
                                                                    ],
                                                                ],
                                                            ],
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'terms' => [
                        'kind' => 'object',
                        'fields' => [
                            'data' => [
                                'kind' => 'array',
                                'element' => [
                                    'kind' => 'object',
                                    'fields' => [
                                        'pricing_override' => [
                                            'kind' => 'object',
                                            'fields' => [
                                                'multiply' => [
                                                    'kind' => 'object',
                                                    'fields' => [
                                                        'factor' => [
                                                            'kind' => 'decimal_string',
                                                        ],
                                                    ],
                                                ],
                                                'overwrite' => [
                                                    'kind' => 'object',
                                                    'fields' => [
                                                        'tiers' => [
                                                            'kind' => 'array',
                                                            'element' => [
                                                                'kind' => 'object',
                                                                'fields' => [
                                                                    'flat_amount_decimal' => [
                                                                        'kind' => 'decimal_string',
                                                                    ],
                                                                    'unit_amount_decimal' => [
                                                                        'kind' => 'decimal_string',
                                                                    ],
                                                                    'up_to' => [
                                                                        'kind' => 'int64_string',
                                                                    ],
                                                                ],
                                                            ],
                                                        ],
                                                        'unit_amount_decimal' => [
                                                            'kind' => 'decimal_string',
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                        'recurring_price' => [
                                            'kind' => 'object',
                                            'fields' => [
                                                'quantity' => [
                                                    'kind' => 'decimal_string',
                                                ],
                                            ],
                                        ],
                                        'scheduled_fee' => [
                                            'kind' => 'object',
                                            'fields' => [
                                                'bill_schedule' => [
                                                    'kind' => 'object',
                                                    'fields' => [
                                                        'custom' => [
                                                            'kind' => 'array',
                                                            'element' => [
                                                                'kind' => 'object',
                                                                'fields' => [
                                                                    'quantity' => [
                                                                        'kind' => 'decimal_string',
                                                                    ],
                                                                    'unit_amount_decimal' => [
                                                                        'kind' => 'decimal_string',
                                                                    ],
                                                                ],
                                                            ],
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ]);
    }

    /**
     * Update a draft or active contract.
     *
     * @param string $id
     * @param null|array{actions?: (array{add_term?: array{lookup_key?: string, metadata?: array<string, string>, pricing_override?: array{criteria?: array{terms?: array{id?: string, lookup_key?: string, type: string}[], type: string}[], ends_at?: array{timestamp?: string, type: string}, multiply?: array{factor: string}, overwrite?: array{billing_scheme?: string, tiers?: array{flat_amount_decimal?: string, unit_amount_decimal?: string, up_to?: int}[], tiers_mode?: string, unit_amount_decimal?: string}, priority?: int, starts_at: array{timestamp?: string, type: string}, type: string}, recurring_price?: array{ends_at?: array{timestamp?: string, type: string}, price: string, quantity?: string, starts_at: array{timestamp?: string, type: string}}, scheduled_fee?: array{bill_schedule: array{custom?: array{bill_at: array{timestamp?: string, type: string}, quantity?: string, unit_amount_decimal: string}[], type: string}, product: string, service_period?: array{ends_at: array{timestamp?: string, type: string}, starts_at: array{timestamp?: string, type: string}}}, type: string}, remove_term?: array{term: array{id?: string, lookup_key?: string, type: string}}, type: string, update_term?: array{metadata?: array<string, null|string>, pricing_override?: array{ends_at?: array{timestamp?: string, type: string}, starts_at?: array{timestamp?: string, type: string}}, recurring_price?: array{ends_at?: array{timestamp?: string, type: string}, quantity?: string, starts_at?: array{timestamp?: string, type: string}}, scheduled_fee?: array{bill_schedule?: array{custom?: array{bill_at: array{timestamp?: string, type: string}, quantity?: string, unit_amount_decimal: string}[], type: string}, service_period?: array{ends_at: array{timestamp?: string, type: string}, starts_at: array{timestamp?: string, type: string}}}, term: array{id?: string, lookup_key?: string, type: string}}})[], billing_settings?: array{bill_settings_details?: array{calculation?: array{tax?: array{type: string}}, invoice?: array{time_until_due?: array{interval: string, interval_count: int}}}, billing_profile_details?: array{default_payment_method?: string}, collection_settings_details?: array{collection_method?: string, payment_method_configuration?: string}}, contract_number?: string, include?: string[], metadata?: array<string, null|string>} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Billing\Contract
     *
     * @throws \Stripe\Exception\RateLimitException
     * @throws \Stripe\Exception\AlreadyExistsException
     * @throws \Stripe\Exception\CannotProceedException
     */
    public function update(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', $this->buildPath('/v2/billing/contracts/%s', $id), $params, $opts, [
            'request_schema' => [
                'kind' => 'object',
                'fields' => [
                    'actions' => [
                        'kind' => 'array',
                        'element' => [
                            'kind' => 'object',
                            'fields' => [
                                'add_term' => [
                                    'kind' => 'object',
                                    'fields' => [
                                        'pricing_override' => [
                                            'kind' => 'object',
                                            'fields' => [
                                                'multiply' => [
                                                    'kind' => 'object',
                                                    'fields' => [
                                                        'factor' => [
                                                            'kind' => 'decimal_string',
                                                        ],
                                                    ],
                                                ],
                                                'overwrite' => [
                                                    'kind' => 'object',
                                                    'fields' => [
                                                        'tiers' => [
                                                            'kind' => 'array',
                                                            'element' => [
                                                                'kind' => 'object',
                                                                'fields' => [
                                                                    'flat_amount_decimal' => [
                                                                        'kind' => 'decimal_string',
                                                                    ],
                                                                    'unit_amount_decimal' => [
                                                                        'kind' => 'decimal_string',
                                                                    ],
                                                                    'up_to' => [
                                                                        'kind' => 'int64_string',
                                                                    ],
                                                                ],
                                                            ],
                                                        ],
                                                        'unit_amount_decimal' => [
                                                            'kind' => 'decimal_string',
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                        'recurring_price' => [
                                            'kind' => 'object',
                                            'fields' => [
                                                'quantity' => [
                                                    'kind' => 'decimal_string',
                                                ],
                                            ],
                                        ],
                                        'scheduled_fee' => [
                                            'kind' => 'object',
                                            'fields' => [
                                                'bill_schedule' => [
                                                    'kind' => 'object',
                                                    'fields' => [
                                                        'custom' => [
                                                            'kind' => 'array',
                                                            'element' => [
                                                                'kind' => 'object',
                                                                'fields' => [
                                                                    'quantity' => [
                                                                        'kind' => 'decimal_string',
                                                                    ],
                                                                    'unit_amount_decimal' => [
                                                                        'kind' => 'decimal_string',
                                                                    ],
                                                                ],
                                                            ],
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                                'update_term' => [
                                    'kind' => 'object',
                                    'fields' => [
                                        'recurring_price' => [
                                            'kind' => 'object',
                                            'fields' => [
                                                'quantity' => [
                                                    'kind' => 'decimal_string',
                                                ],
                                            ],
                                        ],
                                        'scheduled_fee' => [
                                            'kind' => 'object',
                                            'fields' => [
                                                'bill_schedule' => [
                                                    'kind' => 'object',
                                                    'fields' => [
                                                        'custom' => [
                                                            'kind' => 'array',
                                                            'element' => [
                                                                'kind' => 'object',
                                                                'fields' => [
                                                                    'quantity' => [
                                                                        'kind' => 'decimal_string',
                                                                    ],
                                                                    'unit_amount_decimal' => [
                                                                        'kind' => 'decimal_string',
                                                                    ],
                                                                ],
                                                            ],
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'response_schema' => [
                'kind' => 'object',
                'fields' => [
                    'pricing_lines' => [
                        'kind' => 'object',
                        'fields' => [
                            'data' => [
                                'kind' => 'array',
                                'element' => [
                                    'kind' => 'object',
                                    'fields' => [
                                        'pricing' => [
                                            'kind' => 'object',
                                            'fields' => [
                                                'price_details' => [
                                                    'kind' => 'object',
                                                    'fields' => [
                                                        'current_quantity' => [
                                                            'kind' => 'decimal_string',
                                                        ],
                                                        'pricing_overrides' => [
                                                            'kind' => 'object',
                                                            'fields' => [
                                                                'data' => [
                                                                    'kind' => 'array',
                                                                    'element' => [
                                                                        'kind' => 'object',
                                                                        'fields' => [
                                                                            'overwrite_price' => [
                                                                                'kind' => 'object',
                                                                                'fields' => [
                                                                                    'tiers' => [
                                                                                        'kind' => 'array',
                                                                                        'element' => [
                                                                                            'kind' => 'object',
                                                                                            'fields' => [
                                                                                                'flat_amount_decimal' => [
                                                                                                    'kind' => 'decimal_string',
                                                                                                ],
                                                                                                'unit_amount_decimal' => [
                                                                                                    'kind' => 'decimal_string',
                                                                                                ],
                                                                                                'up_to' => [
                                                                                                    'kind' => 'int64_string',
                                                                                                ],
                                                                                                'up_to_decimal' => [
                                                                                                    'kind' => 'decimal_string',
                                                                                                ],
                                                                                            ],
                                                                                        ],
                                                                                    ],
                                                                                ],
                                                                            ],
                                                                        ],
                                                                    ],
                                                                ],
                                                            ],
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'terms' => [
                        'kind' => 'object',
                        'fields' => [
                            'data' => [
                                'kind' => 'array',
                                'element' => [
                                    'kind' => 'object',
                                    'fields' => [
                                        'pricing_override' => [
                                            'kind' => 'object',
                                            'fields' => [
                                                'multiply' => [
                                                    'kind' => 'object',
                                                    'fields' => [
                                                        'factor' => [
                                                            'kind' => 'decimal_string',
                                                        ],
                                                    ],
                                                ],
                                                'overwrite' => [
                                                    'kind' => 'object',
                                                    'fields' => [
                                                        'tiers' => [
                                                            'kind' => 'array',
                                                            'element' => [
                                                                'kind' => 'object',
                                                                'fields' => [
                                                                    'flat_amount_decimal' => [
                                                                        'kind' => 'decimal_string',
                                                                    ],
                                                                    'unit_amount_decimal' => [
                                                                        'kind' => 'decimal_string',
                                                                    ],
                                                                    'up_to' => [
                                                                        'kind' => 'int64_string',
                                                                    ],
                                                                ],
                                                            ],
                                                        ],
                                                        'unit_amount_decimal' => [
                                                            'kind' => 'decimal_string',
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                        'recurring_price' => [
                                            'kind' => 'object',
                                            'fields' => [
                                                'quantity' => [
                                                    'kind' => 'decimal_string',
                                                ],
                                            ],
                                        ],
                                        'scheduled_fee' => [
                                            'kind' => 'object',
                                            'fields' => [
                                                'bill_schedule' => [
                                                    'kind' => 'object',
                                                    'fields' => [
                                                        'custom' => [
                                                            'kind' => 'array',
                                                            'element' => [
                                                                'kind' => 'object',
                                                                'fields' => [
                                                                    'quantity' => [
                                                                        'kind' => 'decimal_string',
                                                                    ],
                                                                    'unit_amount_decimal' => [
                                                                        'kind' => 'decimal_string',
                                                                    ],
                                                                ],
                                                            ],
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ]);
    }

    protected function getServiceClass($name)
    {
        return \array_key_exists($name, self::$classMap) ? self::$classMap[$name] : null;
    }
}
