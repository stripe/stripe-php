<?php

// File generated from our OpenAPI spec

namespace Stripe\Service\V2\Data;

/**
 * @phpstan-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 *
 * @psalm-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 */
class QueryRunService extends \Stripe\Service\AbstractService
{
    /**
     * Returns a list of `QueryRun` objects created through the API, most recent first.
     * Listed `QueryRun` objects don't include `result`. Retrieve a `QueryRun` to
     * access its result.
     *
     * @param null|array{created?: array{gt?: string, gte?: string, lt?: string, lte?: string}, include?: string[], limit?: int, statuses?: string[]} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Collection<\Stripe\V2\Data\QueryRun>
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function all(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->requestCollection('get', '/v2/data/query_runs', $params, $opts, [
            'response_schema' => [
                'kind' => 'object',
                'fields' => [
                    'data' => [
                        'kind' => 'array',
                        'element' => [
                            'kind' => 'object',
                            'fields' => [
                                'result' => [
                                    'kind' => 'object',
                                    'fields' => [
                                        'col_count' => [
                                            'kind' => 'int64_string',
                                        ],
                                        'file' => [
                                            'kind' => 'object',
                                            'fields' => [
                                                'size' => [
                                                    'kind' => 'int64_string',
                                                ],
                                            ],
                                        ],
                                        'row_count' => [
                                            'kind' => 'int64_string',
                                        ],
                                    ],
                                ],
                                'usage' => [
                                    'kind' => 'object',
                                    'fields' => [
                                        'units' => ['kind' => 'int64_string'],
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
     * Submits a SQL query for execution and returns a `QueryRun` object to track
     * progress and retrieve results.
     *
     * @param null|array{format: string, parameters?: array, query: array{sql?: string}, result_options?: array{compression?: string}} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Data\QueryRun
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function create(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', '/v2/data/query_runs', $params, $opts, [
            'response_schema' => [
                'kind' => 'object',
                'fields' => [
                    'result' => [
                        'kind' => 'object',
                        'fields' => [
                            'col_count' => ['kind' => 'int64_string'],
                            'file' => [
                                'kind' => 'object',
                                'fields' => [
                                    'size' => ['kind' => 'int64_string'],
                                ],
                            ],
                            'row_count' => ['kind' => 'int64_string'],
                        ],
                    ],
                    'usage' => [
                        'kind' => 'object',
                        'fields' => ['units' => ['kind' => 'int64_string']],
                    ],
                ],
            ],
        ]);
    }

    /**
     * Retrieves the status and results of a previously created `QueryRun`. Returns a
     * `404` error if the `QueryRun` doesn't exist or its retention period has ended.
     *
     * @param string $id
     * @param null|array{include?: string[], limit?: int, page?: string} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Data\QueryRun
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

        return $this->request('get', $this->buildPath('/v2/data/query_runs/%s', $id), $params, $opts, [
            'response_schema' => [
                'kind' => 'object',
                'fields' => [
                    'result' => [
                        'kind' => 'object',
                        'fields' => [
                            'col_count' => ['kind' => 'int64_string'],
                            'file' => [
                                'kind' => 'object',
                                'fields' => [
                                    'size' => ['kind' => 'int64_string'],
                                ],
                            ],
                            'row_count' => ['kind' => 'int64_string'],
                        ],
                    ],
                    'usage' => [
                        'kind' => 'object',
                        'fields' => ['units' => ['kind' => 'int64_string']],
                    ],
                ],
            ],
        ]);
    }
}
