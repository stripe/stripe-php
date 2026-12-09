<?php

// File generated from our OpenAPI spec

namespace Stripe\Service\V2\Core\Accounts;

/**
 * @phpstan-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 *
 * @psalm-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 */
class MergeService extends \Stripe\Service\AbstractService
{
    /**
     * Submits a request to merge a source resource onto a target Account. The merge
     * runs asynchronously. To resubmit a failed merge, call this endpoint again with
     * the same source and target. Returns the Account Merge object, not the merged
     * Account. The response includes any merge errors Stripe found during submission.
     * If the merge is `pending`, later validation can add errors to the object.
     *
     * @param string $id
     * @param null|array{populate_null_target_fields_from_source?: bool, source: array{customer?: string, type: string}} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Core\AccountMerge
     *
     * @throws \Stripe\Exception\RateLimitException
     */
    public function create(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', $this->buildPath('/v2/core/accounts/%s/merges', $id), $params, $opts);
    }

    /**
     * Retrieves an Account Merge associated with an Account. Returns the Account Merge
     * object with its current status and any recorded errors. Retrieving the merge
     * doesn’t recompute its errors.
     *
     * @param string $parentId
     * @param string $id
     * @param null|array $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Core\AccountMerge
     *
     * @throws \Stripe\Exception\RateLimitException
     */
    public function retrieve(
        $parentId,
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('get', $this->buildPath('/v2/core/accounts/%s/merges/%s', $parentId, $id), $params, $opts);
    }
}
