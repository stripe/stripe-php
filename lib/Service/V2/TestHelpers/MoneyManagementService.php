<?php

// File generated from our OpenAPI spec

namespace Stripe\Service\V2\TestHelpers;

/**
 * @property MoneyManagement\InboundTransferService $inboundTransfers
 *
 * @phpstan-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 *
 * @psalm-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 */
class MoneyManagementService extends \Stripe\Service\AbstractService
{
    use \Stripe\Service\ServiceNavigatorTrait;

    protected static $classMap = [
        'inboundTransfers' => MoneyManagement\InboundTransferService::class,
    ];

    /**
     * Creates a RecipientVerification with a specified match result for testing
     * purposes in a Sandbox environment.
     *
     * @param null|array{match_result: string, payout_method: string, recipient?: string} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\MoneyManagement\RecipientVerification
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function recipientVerifications(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', '/v2/test_helpers/money_management/recipient_verifications', $params, $opts);
    }

    protected function getServiceClass($name)
    {
        return \array_key_exists($name, self::$classMap) ? self::$classMap[$name] : null;
    }
}
