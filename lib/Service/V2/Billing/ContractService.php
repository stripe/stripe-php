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
     * Activates a `draft` contract so that it starts billing the customer. After
     * activation, the contract status changes to `active` and Stripe creates invoices
     * on the schedule that the contract's terms define. You can only activate a
     * contract in `draft` status, and the contract must have at least one
     * `recurring_price` or `scheduled_fee` term.
     *
     * @param string $id
     * @param null|array{include?: string[]} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Billing\Contract
     *
     * @throws \Stripe\Exception\RateLimitException
     * @throws \Stripe\Exception\CannotProceedException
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
     * Returns a list of your contracts, with the most recently created contracts
     * first. To get the contracts of one customer, pass the customer's ID in
     * `customer`. By default, the response doesn't contain the terms or billing
     * settings of the contracts. To get them, pass `terms` or `billing_settings` in
     * the `include` parameter.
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
     * Cancels an `active` contract. The contract status changes to `canceled`, and the
     * contract stops billing. By default, Stripe prorates partial service periods when
     * the cancellation takes effect. For example, it credits the unused part of a
     * period that the customer already paid for. Use `proration_behavior` to turn off
     * proration for the whole contract or for specific terms.
     *
     * @param string $id
     * @param null|array{comment?: string, effective_at?: array{timestamp?: string, type: string}, feedback?: string, include?: string[], proration_behavior?: string, terms?: array{proration_behavior?: string, term: array{id?: string, lookup_key?: string, type: string}}[]} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Billing\Contract
     *
     * @throws \Stripe\Exception\RateLimitException
     * @throws \Stripe\Exception\CannotProceedException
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
     * Creates a contract in `draft` status. A contract records what you agreed to sell
     * a customer: which prices they pay, how much, and for how long. You describe the
     * agreement with `terms`, and each term is one part of the deal. For example, a
     * contract can have three terms: a `recurring_price` term that bills 50 seats of a
     * monthly price for one year, a `scheduled_fee` term that bills a one-time setup
     * fee, and a `pricing_override` term of type `multiply` that gives the customer
     * 20% off for the first three months. A draft contract doesn't bill the customer.
     * You can review it, change it, or delete it. When it's ready, activate it to
     * start billing.
     *
     * @param null|array{billing_cycle_anchor?: array{config?: array{day_of_month: int, hour?: int, minute?: int, month_of_year?: int, second?: int}, timestamp?: string, type: string}, billing_settings?: array{collection_method?: string, default_payment_method?: string, invoice_time_until_due?: array{interval: string, interval_count: int}, payment_method_configuration?: string, tax?: array{type: string}}, contract_number: string, currency: string, customer: string, include?: string[], metadata?: array<string, string>, terms?: array{lookup_key?: string, metadata?: array<string, string>, pricing_override?: array{criteria?: array{terms?: array{id?: string, lookup_key?: string, type: string}[], type: string}[], ends_at?: array{timestamp?: string, type: string}, multiply?: array{factor: string}, overwrite?: array{billing_scheme?: string, tiers?: array{flat_amount_decimal?: string, unit_amount_decimal?: string, up_to?: int}[], tiers_mode?: string, unit_amount_decimal?: string}, priority?: int, starts_at: array{timestamp?: string, type: string}, type: string}, recurring_price?: array{ends_at?: array{timestamp?: string, type: string}, price: string, quantity?: string, starts_at: array{timestamp?: string, type: string}}, scheduled_fee?: array{bill_schedule: array{custom?: array{bill_at: array{timestamp?: string, type: string}, quantity?: string, unit_amount_decimal: string}[], type: string}, product: string, service_period?: array{ends_at: array{timestamp?: string, type: string}, starts_at: array{timestamp?: string, type: string}}}, time_commitment?: array{ends_at?: array{timestamp?: string, type: string}, notice_period?: array{interval: string, interval_count?: int}, recurring_interval?: array{interval: string, interval_count?: int}, starts_at: array{timestamp?: string, type: string}, type: string}, type: string}[]} $params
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
     * Permanently deletes a contract. You can delete a contract only when its status
     * is `draft`. You can't undo this. To stop billing an `active` contract, cancel it
     * instead.
     *
     * @param string $id
     * @param null|array $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\DeletedObject
     *
     * @throws \Stripe\Exception\RateLimitException
     * @throws \Stripe\Exception\CannotProceedException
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
     * Retrieves a contract by its ID. By default, the response doesn't contain the
     * contract's terms. To get them, pass `terms` in the `include` parameter.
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
     * Updates a `draft` or `active` contract. You can change the contract's details
     * (such as `metadata` or `billing_settings`) and change its terms with `actions`.
     * For example, you can add a recurring price term, change a seat quantity, or end
     * a pricing override term early. Stripe applies all actions in one request
     * together: if one action fails, Stripe applies none of them. Updating a term is
     * more limited than adding one. You can change some attributes of a term but not
     * others. For example, you can change the `quantity` of a `recurring_price` term,
     * but not its `price`. For details, see `update_term`. Stripe prorates changes to
     * an `active` contract. You can't update a contract that is `ended` or `canceled`.
     *
     * @param string $id
     * @param null|array{actions?: (array{add_term?: array{lookup_key?: string, metadata?: array<string, string>, pricing_override?: array{criteria?: array{terms?: array{id?: string, lookup_key?: string, type: string}[], type: string}[], ends_at?: array{timestamp?: string, type: string}, multiply?: array{factor: string}, overwrite?: array{billing_scheme?: string, tiers?: array{flat_amount_decimal?: string, unit_amount_decimal?: string, up_to?: int}[], tiers_mode?: string, unit_amount_decimal?: string}, priority?: int, starts_at: array{timestamp?: string, type: string}, type: string}, recurring_price?: array{ends_at?: array{timestamp?: string, type: string}, price: string, quantity?: string, starts_at: array{timestamp?: string, type: string}}, scheduled_fee?: array{bill_schedule: array{custom?: array{bill_at: array{timestamp?: string, type: string}, quantity?: string, unit_amount_decimal: string}[], type: string}, product: string, service_period?: array{ends_at: array{timestamp?: string, type: string}, starts_at: array{timestamp?: string, type: string}}}, time_commitment?: array{ends_at?: array{timestamp?: string, type: string}, notice_period?: array{interval: string, interval_count?: int}, recurring_interval?: array{interval: string, interval_count?: int}, starts_at: array{timestamp?: string, type: string}, type: string}, type: string}, remove_term?: array{term: array{id?: string, lookup_key?: string, type: string}}, type: string, update_term?: array{metadata?: array<string, null|string>, pricing_override?: array{ends_at?: array{timestamp?: string, type: string}, starts_at?: array{timestamp?: string, type: string}}, recurring_price?: array{ends_at?: array{timestamp?: string, type: string}, quantity?: string, starts_at?: array{timestamp?: string, type: string}}, scheduled_fee?: array{bill_schedule?: array{custom?: array{bill_at: array{timestamp?: string, type: string}, quantity?: string, unit_amount_decimal: string}[], type: string}, service_period?: array{ends_at: array{timestamp?: string, type: string}, starts_at: array{timestamp?: string, type: string}}}, term: array{id?: string, lookup_key?: string, type: string}, time_commitment?: array{ends_at?: array{timestamp?: string, type: string}, notice_period?: array{interval: string, interval_count?: int}, recurring_interval?: array{interval: string, interval_count?: int}, starts_at?: array{timestamp?: string, type: string}}}})[], billing_settings?: array{collection_method?: string, default_payment_method?: string, invoice_time_until_due?: array{interval: string, interval_count: int}, payment_method_configuration?: string, tax?: array{type: string}}, cancellation?: array{effective_at?: array{type: string}}, contract_number?: string, include?: string[], metadata?: array<string, null|string>} $params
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
