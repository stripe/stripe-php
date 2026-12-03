<?php

// File generated from our OpenAPI spec

namespace Stripe\Service\V2\MoneyManagement;

/**
 * @phpstan-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 *
 * @psalm-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 */
class OutboundPaymentService extends \Stripe\Service\AbstractService
{
    /**
     * Returns a list of OutboundPayments that match the provided filters.
     *
     * @param null|array{created?: array{gt?: string, gte?: string, lt?: string, lte?: string}, limit?: int, recipient?: string, status?: string[]} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Collection<\Stripe\V2\MoneyManagement\OutboundPayment>
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function all(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->requestCollection('get', '/v2/money_management/outbound_payments', $params, self::class === static::class ? $opts : \Stripe\Util\RequestOptions::forExternalClient($opts));
    }

    /**
     * Cancels an OutboundPayment. Only processing OutboundPayments can be canceled.
     *
     * @param string $id
     * @param null|array $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\MoneyManagement\OutboundPayment
     *
     * @throws \Stripe\Exception\AlreadyCanceledException
     * @throws \Stripe\Exception\NotCancelableException
     */
    public function cancel(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', $this->buildPath('/v2/money_management/outbound_payments/%s/cancel', $id), $params, self::class === static::class ? $opts : \Stripe\Util\RequestOptions::forExternalClient($opts));
    }

    /**
     * Creates an OutboundPayment.
     *
     * @param null|array{amount: \Stripe\StripeObject, description?: string, from: array{currency: string, financial_account: string}, metadata?: array<string, string>, recipient_notification?: array{setting: string}, recipient_verification?: string, statement_descriptor?: string, to: array{currency?: string, payout_method?: string, payout_method_options?: array{bank_account?: array{preferred_network_options?: array{ach?: array{submission?: string, transaction_purpose?: string}}, preferred_networks?: string[]}}, recipient: string}} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\MoneyManagement\OutboundPayment
     *
     * @throws \Stripe\Exception\BlockedByStripeException
     * @throws \Stripe\Exception\InsufficientFundsException
     * @throws \Stripe\Exception\CapabilityNotEnabledException
     * @throws \Stripe\Exception\QuotaExceededException
     * @throws \Stripe\Exception\RecipientNotNotifiableException
     * @throws \Stripe\Exception\FeatureNotEnabledException
     */
    public function create(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', '/v2/money_management/outbound_payments', $params, self::class === static::class ? $opts : \Stripe\Util\RequestOptions::forExternalClient($opts));
    }

    /**
     * Retrieves the details of an existing OutboundPayment by passing the unique
     * OutboundPayment ID from either the OutboundPayment create or list response.
     *
     * @param string $id
     * @param null|array $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\MoneyManagement\OutboundPayment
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

        return $this->request('get', $this->buildPath('/v2/money_management/outbound_payments/%s', $id), $params, self::class === static::class ? $opts : \Stripe\Util\RequestOptions::forExternalClient($opts));
    }
}
