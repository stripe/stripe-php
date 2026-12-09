<?php

// File generated from our OpenAPI spec

namespace Stripe\Service\V2\Signals;

/**
 * @phpstan-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 *
 * @psalm-import-type RequestOptionsArray from \Stripe\Util\RequestOptions
 */
class AccountActivityService extends \Stripe\Service\AbstractService
{
    /**
     * Creates a new account activity to report account registration, login, or
     * evaluation follow-up activity.
     *
     * @param null|array{account_details?: array{account?: string, customer?: string, data?: array{contact_email?: string, defaults?: array{profile: array{business_url: string, doing_business_as?: string, product_description?: string}}, identity?: array{business_details: array{registered_name?: string}}}}, account_evaluation?: string, account_restricted?: array{reason: string}, account_reviewed?: array{outcome: string}, account_suspended?: array{reason: string}, account_takeover_confirmation?: array{credential_type: string}, account_takeover_report?: array{credential_type: string}, credential_change?: array{credential_type: string}, custom_marketing_action?: array{description: string, outcome: string, properties: array<string, string>}, login_attempt?: array{client_details: array{data?: array{ip: string, referrer?: string, user_agent?: string}, radar_session?: string}}, login_decision?: array{mfa_challenges?: array{mfa_type: string, status: string}[], status: string}, metadata?: array<string, string>, mfa_addition?: array{mfa_type: string}, mfa_removal?: array{mfa_type: string}, occurred_at?: string, registration_attempt?: array{client_details: array{data?: array{ip: string, referrer?: string, user_agent?: string}, radar_session?: string}}, registration_decision?: array{status: string}, triggering_signal?: string, type: string} $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Signals\AccountActivity
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function create(
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('post', '/v2/signals/account_activities', $params, $opts);
    }

    /**
     * Deletes an AccountActivity by its ID.
     *
     * @param string $id
     * @param null|array $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\DeletedObject
     *
     * @throws \Stripe\Exception\ApiErrorException if the request fails
     */
    public function delete(
        $id,
        $params = null,
        #[\SensitiveParameter]
        $opts = null
    ) {
        $opts = \Stripe\Util\RequestOptions::protect($opts);

        return $this->request('delete', $this->buildPath('/v2/signals/account_activities/%s', $id), $params, $opts);
    }

    /**
     * Retrieves an AccountActivity by its ID.
     *
     * @param string $id
     * @param null|array $params
     * @param null|RequestOptionsArray|\Stripe\Util\RequestOptions $opts
     *
     * @return \Stripe\V2\Signals\AccountActivity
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

        return $this->request('get', $this->buildPath('/v2/signals/account_activities/%s', $id), $params, $opts);
    }
}
