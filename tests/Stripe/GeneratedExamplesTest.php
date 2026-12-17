<?php

// File generated from our OpenAPI spec

namespace Stripe;

/**
 * @internal
 *
 * @coversNothing
 */
final class GeneratedExamplesTest extends TestCase
{
    use TestHelper;

    /** @var null|StripeClient */
    private $client;
    private $v2Client;

    /** @before */
    protected function setUpService()
    {
        $this->client = new StripeClient(['api_key' => 'sk_test_123', 'api_base' => MOCK_URL, 'files_base' => MOCK_URL]);
        $this->v2Client = new StripeClient(['api_key' => 'sk_test_123']);
    }

    public function testAccountLinksPost()
    {
        $this->expectsRequest('post', '/v1/account_links');
        $result = $this->client->v1->accountLinks->create([
            'account' => 'acct_xxxxxxxxxxxxx',
            'refresh_url' => 'https://example.com/reauth',
            'return_url' => 'https://example.com/return',
            'type' => 'account_onboarding',
        ]);
        self::assertInstanceOf(AccountLink::class, $result);
    }

    public function testAccountsCapabilitiesGet()
    {
        $this->expectsRequest(
            'get',
            '/v1/accounts/acct_xxxxxxxxxxxxx/capabilities'
        );
        $result = $this->client->v1->accounts->allCapabilities(
            'acct_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Capability::class, $result->data[0]);
    }

    public function testAccountsCapabilitiesGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/accounts/acct_xxxxxxxxxxxxx/capabilities/card_payments'
        );
        $result = $this->client->v1->accounts->retrieveCapability(
            'acct_xxxxxxxxxxxxx',
            'card_payments',
            []
        );
        self::assertInstanceOf(Capability::class, $result);
    }

    public function testAccountsCapabilitiesPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/accounts/acct_xxxxxxxxxxxxx/capabilities/card_payments'
        );
        $result = $this->client->v1->accounts->updateCapability(
            'acct_xxxxxxxxxxxxx',
            'card_payments',
            ['requested' => true]
        );
        self::assertInstanceOf(Capability::class, $result);
    }

    public function testAccountsDelete()
    {
        $this->expectsRequest('delete', '/v1/accounts/acct_xxxxxxxxxxxxx');
        $result = $this->client->v1->accounts->delete('acct_xxxxxxxxxxxxx', []);
        self::assertInstanceOf(Account::class, $result);
    }

    public function testAccountsGet()
    {
        $this->expectsRequest('get', '/v1/accounts');
        $result = $this->client->v1->accounts->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Account::class, $result->data[0]);
    }

    public function testAccountsGet2()
    {
        $this->expectsRequest('get', '/v1/accounts/acct_xxxxxxxxxxxxx');
        $result = $this->client->v1->accounts->retrieve(
            'acct_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Account::class, $result);
    }

    public function testAccountsLoginLinksPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/accounts/acct_xxxxxxxxxxxxx/login_links'
        );
        $result = $this->client->v1->accounts->createLoginLink(
            'acct_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(LoginLink::class, $result);
    }

    public function testAccountsPersonsDelete()
    {
        $this->expectsRequest(
            'delete',
            '/v1/accounts/acct_xxxxxxxxxxxxx/persons/person_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->accounts->deletePerson(
            'acct_xxxxxxxxxxxxx',
            'person_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Person::class, $result);
    }

    public function testAccountsPersonsGet()
    {
        $this->expectsRequest('get', '/v1/accounts/acct_xxxxxxxxxxxxx/persons');
        $result = $this->client->v1->accounts->allPersons(
            'acct_xxxxxxxxxxxxx',
            ['limit' => 3]
        );
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Person::class, $result->data[0]);
    }

    public function testAccountsPersonsGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/accounts/acct_xxxxxxxxxxxxx/persons/person_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->accounts->retrievePerson(
            'acct_xxxxxxxxxxxxx',
            'person_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Person::class, $result);
    }

    public function testAccountsPersonsPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/accounts/acct_xxxxxxxxxxxxx/persons'
        );
        $result = $this->client->v1->accounts->createPerson(
            'acct_xxxxxxxxxxxxx',
            [
                'first_name' => 'Jane',
                'last_name' => 'Diaz',
            ]
        );
        self::assertInstanceOf(Person::class, $result);
    }

    public function testAccountsPersonsPost2()
    {
        $this->expectsRequest(
            'post',
            '/v1/accounts/acct_xxxxxxxxxxxxx/persons/person_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->accounts->updatePerson(
            'acct_xxxxxxxxxxxxx',
            'person_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(Person::class, $result);
    }

    public function testAccountsPost()
    {
        $this->expectsRequest('post', '/v1/accounts');
        $result = $this->client->v1->accounts->create([
            'type' => 'custom',
            'country' => 'US',
            'email' => 'jenny.rosen@example.com',
            'capabilities' => [
                'card_payments' => ['requested' => true],
                'transfers' => ['requested' => true],
            ],
        ]);
        self::assertInstanceOf(Account::class, $result);
    }

    public function testAccountsPost2()
    {
        $this->expectsRequest('post', '/v1/accounts/acct_xxxxxxxxxxxxx');
        $result = $this->client->v1->accounts->update(
            'acct_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(Account::class, $result);
    }

    public function testAccountsRejectPost()
    {
        $this->expectsRequest('post', '/v1/accounts/acct_xxxxxxxxxxxxx/reject');
        $result = $this->client->v1->accounts->reject(
            'acct_xxxxxxxxxxxxx',
            ['reason' => 'fraud_other']
        );
        self::assertInstanceOf(Account::class, $result);
    }

    public function testApplicationFeesGet()
    {
        $this->expectsRequest('get', '/v1/application_fees');
        $result = $this->client->v1->applicationFees->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(ApplicationFee::class, $result->data[0]);
    }

    public function testApplicationFeesGet2()
    {
        $this->expectsRequest('get', '/v1/application_fees/fee_xxxxxxxxxxxxx');
        $result = $this->client->v1->applicationFees->retrieve(
            'fee_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(ApplicationFee::class, $result);
    }

    public function testApplicationFeesRefundsGet()
    {
        $this->expectsRequest(
            'get',
            '/v1/application_fees/fee_xxxxxxxxxxxxx/refunds'
        );
        $result = $this->client->v1->applicationFees->allRefunds(
            'fee_xxxxxxxxxxxxx',
            ['limit' => 3]
        );
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(ApplicationFeeRefund::class, $result->data[0]);
    }

    public function testApplicationFeesRefundsGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/application_fees/fee_xxxxxxxxxxxxx/refunds/fr_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->applicationFees->retrieveRefund(
            'fee_xxxxxxxxxxxxx',
            'fr_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(ApplicationFeeRefund::class, $result);
    }

    public function testApplicationFeesRefundsPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/application_fees/fee_xxxxxxxxxxxxx/refunds'
        );
        $result = $this->client->v1->applicationFees->createRefund(
            'fee_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(ApplicationFeeRefund::class, $result);
    }

    public function testApplicationFeesRefundsPost2()
    {
        $this->expectsRequest(
            'post',
            '/v1/application_fees/fee_xxxxxxxxxxxxx/refunds/fr_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->applicationFees->updateRefund(
            'fee_xxxxxxxxxxxxx',
            'fr_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(ApplicationFeeRefund::class, $result);
    }

    public function testAppsSecretsDeletePost()
    {
        $this->expectsRequest('post', '/v1/apps/secrets/delete');
        $result = $this->client->v1->apps->secrets->deleteWhere([
            'name' => 'my-api-key',
            'scope' => ['type' => 'account'],
        ]);
        self::assertInstanceOf(Apps\Secret::class, $result);
    }

    public function testAppsSecretsFindGet()
    {
        $this->expectsRequest('get', '/v1/apps/secrets/find');
        $result = $this->client->v1->apps->secrets->find([
            'name' => 'sec_123',
            'scope' => ['type' => 'account'],
        ]);
        self::assertInstanceOf(Apps\Secret::class, $result);
    }

    public function testAppsSecretsGet()
    {
        $this->expectsRequest('get', '/v1/apps/secrets');
        $result = $this->client->v1->apps->secrets->all([
            'scope' => ['type' => 'account'],
            'limit' => 2,
        ]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Apps\Secret::class, $result->data[0]);
    }

    public function testAppsSecretsGet2()
    {
        $this->expectsRequest('get', '/v1/apps/secrets');
        $result = $this->client->v1->apps->secrets->all([
            'scope' => ['type' => 'account'],
            'limit' => 2,
        ]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Apps\Secret::class, $result->data[0]);
    }

    public function testAppsSecretsPost()
    {
        $this->expectsRequest('post', '/v1/apps/secrets');
        $result = $this->client->v1->apps->secrets->create([
            'name' => 'sec_123',
            'payload' => 'very secret string',
            'scope' => ['type' => 'account'],
        ]);
        self::assertInstanceOf(Apps\Secret::class, $result);
    }

    public function testAppsSecretsPost2()
    {
        $this->expectsRequest('post', '/v1/apps/secrets');
        $result = $this->client->v1->apps->secrets->create([
            'name' => 'my-api-key',
            'payload' => 'secret_key_xxxxxx',
            'scope' => ['type' => 'account'],
        ]);
        self::assertInstanceOf(Apps\Secret::class, $result);
    }

    public function testBalanceTransactionsGet()
    {
        $this->expectsRequest('get', '/v1/balance_transactions');
        $result = $this->client->v1->balanceTransactions->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(BalanceTransaction::class, $result->data[0]);
    }

    public function testBalanceTransactionsGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/balance_transactions/txn_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->balanceTransactions->retrieve(
            'txn_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(BalanceTransaction::class, $result);
    }

    public function testBillingPortalConfigurationsGet()
    {
        $this->expectsRequest('get', '/v1/billing_portal/configurations');
        $result = $this->client->v1->billingPortal->configurations->all([
            'limit' => 3,
        ]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(BillingPortal\Configuration::class, $result->data[0]);
    }

    public function testBillingPortalConfigurationsGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/billing_portal/configurations/bpc_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->billingPortal->configurations->retrieve(
            'bpc_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(BillingPortal\Configuration::class, $result);
    }

    public function testBillingPortalConfigurationsPost2()
    {
        $this->expectsRequest(
            'post',
            '/v1/billing_portal/configurations/bpc_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->billingPortal->configurations->update(
            'bpc_xxxxxxxxxxxxx',
            [
                'business_profile' => [
                    'privacy_policy_url' => 'https://example.com/privacy',
                    'terms_of_service_url' => 'https://example.com/terms',
                ],
            ]
        );
        self::assertInstanceOf(BillingPortal\Configuration::class, $result);
    }

    public function testBillingPortalSessionsPost()
    {
        $this->expectsRequest('post', '/v1/billing_portal/sessions');
        $result = $this->client->v1->billingPortal->sessions->create([
            'customer' => 'cus_xxxxxxxxxxxxx',
            'return_url' => 'https://example.com/account',
        ]);
        self::assertInstanceOf(BillingPortal\Session::class, $result);
    }

    public function testChargesCapturePost()
    {
        $this->expectsRequest('post', '/v1/charges/ch_xxxxxxxxxxxxx/capture');
        $result = $this->client->v1->charges->capture('ch_xxxxxxxxxxxxx', []);
        self::assertInstanceOf(Charge::class, $result);
    }

    public function testChargesGet()
    {
        $this->expectsRequest('get', '/v1/charges');
        $result = $this->client->v1->charges->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Charge::class, $result->data[0]);
    }

    public function testChargesGet2()
    {
        $this->expectsRequest('get', '/v1/charges/ch_xxxxxxxxxxxxx');
        $result = $this->client->v1->charges->retrieve('ch_xxxxxxxxxxxxx', []);
        self::assertInstanceOf(Charge::class, $result);
    }

    public function testChargesPost()
    {
        $this->expectsRequest('post', '/v1/charges');
        $result = $this->client->v1->charges->create([
            'amount' => 2000,
            'currency' => 'usd',
            'source' => 'tok_xxxx',
            'description' => 'My First Test Charge (created for API docs at https://www.stripe.com/docs/api)',
        ]);
        self::assertInstanceOf(Charge::class, $result);
    }

    public function testChargesPost2()
    {
        $this->expectsRequest('post', '/v1/charges/ch_xxxxxxxxxxxxx');
        $result = $this->client->v1->charges->update(
            'ch_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(Charge::class, $result);
    }

    public function testChargesSearchGet()
    {
        $this->expectsRequest('get', '/v1/charges/search');
        $result = $this->client->v1->charges->search([
            'query' => 'amount>999 AND metadata[\'order_id\']:\'6735\'',
        ]);
        self::assertInstanceOf(SearchResult::class, $result);
        self::assertInstanceOf(Charge::class, $result->data[0]);
    }

    public function testCheckoutSessionsExpirePost()
    {
        $this->expectsRequest('post', '/v1/checkout/sessions/sess_xyz/expire');
        $result = $this->client->v1->checkout->sessions->expire('sess_xyz', []);
        self::assertInstanceOf(Checkout\Session::class, $result);
    }

    public function testCheckoutSessionsExpirePost2()
    {
        $this->expectsRequest(
            'post',
            '/v1/checkout/sessions/cs_test_xxxxxxxxxxxxx/expire'
        );
        $result = $this->client->v1->checkout->sessions->expire(
            'cs_test_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Checkout\Session::class, $result);
    }

    public function testCheckoutSessionsGet()
    {
        $this->expectsRequest('get', '/v1/checkout/sessions');
        $result = $this->client->v1->checkout->sessions->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Checkout\Session::class, $result->data[0]);
    }

    public function testCheckoutSessionsGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/checkout/sessions/cs_test_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->checkout->sessions->retrieve(
            'cs_test_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Checkout\Session::class, $result);
    }

    public function testCheckoutSessionsLineItemsGet()
    {
        $this->expectsRequest(
            'get',
            '/v1/checkout/sessions/sess_xyz/line_items'
        );
        $result = $this->client->v1->checkout->sessions->allLineItems(
            'sess_xyz',
            []
        );
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(LineItem::class, $result->data[0]);
    }

    public function testCheckoutSessionsPost()
    {
        $this->expectsRequest('post', '/v1/checkout/sessions');
        $result = $this->client->v1->checkout->sessions->create([
            'success_url' => 'https://example.com/success',
            'cancel_url' => 'https://example.com/cancel',
            'mode' => 'payment',
            'shipping_options' => [
                ['shipping_rate' => 'shr_standard'],
                [
                    'shipping_rate_data' => [
                        'display_name' => 'Standard',
                        'delivery_estimate' => [
                            'minimum' => [
                                'unit' => 'day',
                                'value' => 5,
                            ],
                            'maximum' => [
                                'unit' => 'day',
                                'value' => 7,
                            ],
                        ],
                    ],
                ],
            ],
        ]);
        self::assertInstanceOf(Checkout\Session::class, $result);
    }

    public function testCheckoutSessionsPost2()
    {
        $this->expectsRequest('post', '/v1/checkout/sessions');
        $result = $this->client->v1->checkout->sessions->create([
            'success_url' => 'https://example.com/success',
            'line_items' => [
                [
                    'price' => 'price_xxxxxxxxxxxxx',
                    'quantity' => 2,
                ],
            ],
            'mode' => 'payment',
        ]);
        self::assertInstanceOf(Checkout\Session::class, $result);
    }

    public function testCoreEventsGet()
    {
        $this->stubRequest(
            'get',
            '/v2/core/events/ll_123',
            [],
            [],
            false,
            [
                'object' => 'v2.core.event',
                'changes' => [
                    'int_key' => [],
                    'string_key' => 'value',
                    'boolean_key' => [],
                    'object_key' => [
                        'object_int_key' => [],
                        'object_string_key' => 'value',
                        'object_boolean_key' => [],
                    ],
                    'array_key' => [
                        '0' => [],
                        '1' => [],
                        '2' => [],
                    ],
                ],
                'context' => 'context',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'reason' => [
                    'request' => [
                        'client' => [
                            'api_key' => ['id' => 'obj_123'],
                            'dashboard_user' => [
                                'email' => 'email',
                                'ip_address' => 'ip_address',
                                'machine_identifier' => 'machine_identifier',
                            ],
                            'stripe_action' => [],
                            'type' => 'api_key',
                        ],
                        'id' => 'obj_123',
                        'idempotency_key' => 'idempotency_key',
                    ],
                    'type' => 'request',
                ],
                'snapshot_event' => 'snapshot_event',
                'type' => 'type',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->events->retrieve('ll_123', []);
        self::assertInstanceOf(V2\Core\Event::class, $result);
    }

    public function testCountrySpecsGet()
    {
        $this->expectsRequest('get', '/v1/country_specs');
        $result = $this->client->v1->countrySpecs->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(CountrySpec::class, $result->data[0]);
    }

    public function testCountrySpecsGet2()
    {
        $this->expectsRequest('get', '/v1/country_specs/US');
        $result = $this->client->v1->countrySpecs->retrieve('US', []);
        self::assertInstanceOf(CountrySpec::class, $result);
    }

    public function testCouponsDelete()
    {
        $this->expectsRequest('delete', '/v1/coupons/Z4OV52SU');
        $result = $this->client->v1->coupons->delete('Z4OV52SU', []);
        self::assertInstanceOf(Coupon::class, $result);
    }

    public function testCouponsGet()
    {
        $this->expectsRequest('get', '/v1/coupons');
        $result = $this->client->v1->coupons->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Coupon::class, $result->data[0]);
    }

    public function testCouponsGet2()
    {
        $this->expectsRequest('get', '/v1/coupons/Z4OV52SU');
        $result = $this->client->v1->coupons->retrieve('Z4OV52SU', []);
        self::assertInstanceOf(Coupon::class, $result);
    }

    public function testCouponsPost()
    {
        $this->expectsRequest('post', '/v1/coupons');
        $result = $this->client->v1->coupons->create([
            'percent_off' => 25.5,
            'duration' => 'once',
        ]);
        self::assertInstanceOf(Coupon::class, $result);
    }

    public function testCouponsPost2()
    {
        $this->expectsRequest('post', '/v1/coupons/Z4OV52SU');
        $result = $this->client->v1->coupons->update(
            'Z4OV52SU',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(Coupon::class, $result);
    }

    public function testCreditNotesGet()
    {
        $this->expectsRequest('get', '/v1/credit_notes');
        $result = $this->client->v1->creditNotes->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(CreditNote::class, $result->data[0]);
    }

    public function testCreditNotesLinesGet()
    {
        $this->expectsRequest('get', '/v1/credit_notes/cn_xxxxxxxxxxxxx/lines');
        $result = $this->client->v1->creditNotes->allLines(
            'cn_xxxxxxxxxxxxx',
            ['limit' => 3]
        );
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(CreditNoteLineItem::class, $result->data[0]);
    }

    public function testCreditNotesPost()
    {
        $this->expectsRequest('post', '/v1/credit_notes');
        $result = $this->client->v1->creditNotes->create([
            'invoice' => 'in_xxxxxxxxxxxxx',
            'lines' => [
                [
                    'type' => 'invoice_line_item',
                    'invoice_line_item' => 'il_xxxxxxxxxxxxx',
                    'quantity' => 1,
                ],
            ],
        ]);
        self::assertInstanceOf(CreditNote::class, $result);
    }

    public function testCreditNotesPreviewGet()
    {
        $this->expectsRequest('get', '/v1/credit_notes/preview');
        $result = $this->client->v1->creditNotes->preview([
            'invoice' => 'in_xxxxxxxxxxxxx',
            'lines' => [
                [
                    'type' => 'invoice_line_item',
                    'invoice_line_item' => 'il_xxxxxxxxxxxxx',
                    'quantity' => 1,
                ],
            ],
        ]);
        self::assertInstanceOf(CreditNote::class, $result);
    }

    public function testCreditNotesPreviewLinesGet()
    {
        $this->expectsRequest('get', '/v1/credit_notes/preview/lines');
        $result = $this->client->v1->creditNotes->previewLines([
            'limit' => 3,
            'invoice' => 'in_xxxxxxxxxxxxx',
        ]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(CreditNoteLineItem::class, $result->data[0]);
    }

    public function testCreditNotesVoidPost()
    {
        $this->expectsRequest('post', '/v1/credit_notes/cn_xxxxxxxxxxxxx/void');
        $result = $this->client->v1->creditNotes->voidCreditNote(
            'cn_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(CreditNote::class, $result);
    }

    public function testCustomerSessionsPost()
    {
        $this->expectsRequest('post', '/v1/customer_sessions');
        $result = $this->client->v1->customerSessions->create([
            'customer' => 'cus_123',
            'components' => ['buy_button' => ['enabled' => true]],
        ]);
        self::assertInstanceOf(CustomerSession::class, $result);
    }

    public function testCustomersBalanceTransactionsGet()
    {
        $this->expectsRequest(
            'get',
            '/v1/customers/cus_xxxxxxxxxxxxx/balance_transactions'
        );
        $result = $this->client->v1->customers->allBalanceTransactions(
            'cus_xxxxxxxxxxxxx',
            ['limit' => 3]
        );
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(CustomerBalanceTransaction::class, $result->data[0]);
    }

    public function testCustomersBalanceTransactionsGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/customers/cus_xxxxxxxxxxxxx/balance_transactions/cbtxn_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->customers->retrieveBalanceTransaction(
            'cus_xxxxxxxxxxxxx',
            'cbtxn_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(CustomerBalanceTransaction::class, $result);
    }

    public function testCustomersBalanceTransactionsPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/customers/cus_xxxxxxxxxxxxx/balance_transactions'
        );
        $result = $this->client->v1->customers->createBalanceTransaction(
            'cus_xxxxxxxxxxxxx',
            [
                'amount' => -500,
                'currency' => 'usd',
            ]
        );
        self::assertInstanceOf(CustomerBalanceTransaction::class, $result);
    }

    public function testCustomersBalanceTransactionsPost2()
    {
        $this->expectsRequest(
            'post',
            '/v1/customers/cus_xxxxxxxxxxxxx/balance_transactions/cbtxn_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->customers->updateBalanceTransaction(
            'cus_xxxxxxxxxxxxx',
            'cbtxn_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(CustomerBalanceTransaction::class, $result);
    }

    public function testCustomersCashBalanceGet()
    {
        $this->expectsRequest('get', '/v1/customers/cus_123/cash_balance');
        $result = $this->client->v1->customers->retrieveCashBalance(
            'cus_123',
            []
        );
        self::assertInstanceOf(CashBalance::class, $result);
    }

    public function testCustomersCashBalancePost()
    {
        $this->expectsRequest('post', '/v1/customers/cus_123/cash_balance');
        $result = $this->client->v1->customers->updateCashBalance(
            'cus_123',
            ['settings' => ['reconciliation_mode' => 'manual']]
        );
        self::assertInstanceOf(CashBalance::class, $result);
    }

    public function testCustomersCashBalanceTransactionsGet()
    {
        $this->expectsRequest(
            'get',
            '/v1/customers/cus_123/cash_balance_transactions'
        );
        $result = $this->client->v1->customers->allCashBalanceTransactions(
            'cus_123',
            ['limit' => 3]
        );
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(CustomerCashBalanceTransaction::class, $result->data[0]);
    }

    public function testCustomersDelete()
    {
        $this->expectsRequest('delete', '/v1/customers/cus_xxxxxxxxxxxxx');
        $result = $this->client->v1->customers->delete('cus_xxxxxxxxxxxxx', []);
        self::assertInstanceOf(Customer::class, $result);
    }

    public function testCustomersFundingInstructionsPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/customers/cus_123/funding_instructions'
        );
        $result = $this->client->v1->customers->createFundingInstructions(
            'cus_123',
            [
                'bank_transfer' => [
                    'requested_address_types' => ['zengin'],
                    'type' => 'jp_bank_transfer',
                ],
                'currency' => 'usd',
                'funding_type' => 'bank_transfer',
            ]
        );
        self::assertInstanceOf(FundingInstructions::class, $result);
    }

    public function testCustomersGet()
    {
        $this->expectsRequest('get', '/v1/customers');
        $result = $this->client->v1->customers->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Customer::class, $result->data[0]);
    }

    public function testCustomersGet2()
    {
        $this->expectsRequest('get', '/v1/customers');
        $result = $this->client->v1->customers->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Customer::class, $result->data[0]);
    }

    public function testCustomersGet3()
    {
        $this->expectsRequest('get', '/v1/customers/cus_xxxxxxxxxxxxx');
        $result = $this->client->v1->customers->retrieve(
            'cus_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Customer::class, $result);
    }

    public function testCustomersPost()
    {
        $this->expectsRequest('post', '/v1/customers');
        $result = $this->client->v1->customers->create([
            'description' => 'My First Test Customer (created for API docs at https://www.stripe.com/docs/api)',
        ]);
        self::assertInstanceOf(Customer::class, $result);
    }

    public function testCustomersPost2()
    {
        $this->expectsRequest('post', '/v1/customers/cus_xxxxxxxxxxxxx');
        $result = $this->client->v1->customers->update(
            'cus_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(Customer::class, $result);
    }

    public function testCustomersSearchGet()
    {
        $this->expectsRequest('get', '/v1/customers/search');
        $result = $this->client->v1->customers->search([
            'query' => 'name:\'fakename\' AND metadata[\'foo\']:\'bar\'',
        ]);
        self::assertInstanceOf(SearchResult::class, $result);
        self::assertInstanceOf(Customer::class, $result->data[0]);
    }

    public function testCustomersSearchGet2()
    {
        $this->expectsRequest('get', '/v1/customers/search');
        $result = $this->client->v1->customers->search([
            'query' => 'name:\'fakename\' AND metadata[\'foo\']:\'bar\'',
        ]);
        self::assertInstanceOf(SearchResult::class, $result);
        self::assertInstanceOf(Customer::class, $result->data[0]);
    }

    public function testCustomersTaxIdsDelete()
    {
        $this->expectsRequest(
            'delete',
            '/v1/customers/cus_xxxxxxxxxxxxx/tax_ids/txi_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->customers->deleteTaxId(
            'cus_xxxxxxxxxxxxx',
            'txi_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(TaxId::class, $result);
    }

    public function testCustomersTaxIdsGet()
    {
        $this->expectsRequest('get', '/v1/customers/cus_xxxxxxxxxxxxx/tax_ids');
        $result = $this->client->v1->customers->allTaxIds(
            'cus_xxxxxxxxxxxxx',
            ['limit' => 3]
        );
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(TaxId::class, $result->data[0]);
    }

    public function testCustomersTaxIdsGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/customers/cus_xxxxxxxxxxxxx/tax_ids/txi_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->customers->retrieveTaxId(
            'cus_xxxxxxxxxxxxx',
            'txi_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(TaxId::class, $result);
    }

    public function testCustomersTaxIdsPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/customers/cus_xxxxxxxxxxxxx/tax_ids'
        );
        $result = $this->client->v1->customers->createTaxId(
            'cus_xxxxxxxxxxxxx',
            [
                'type' => 'eu_vat',
                'value' => 'DE123456789',
            ]
        );
        self::assertInstanceOf(TaxId::class, $result);
    }

    public function testDisputesClosePost()
    {
        $this->expectsRequest('post', '/v1/disputes/dp_xxxxxxxxxxxxx/close');
        $result = $this->client->v1->disputes->close('dp_xxxxxxxxxxxxx', []);
        self::assertInstanceOf(Dispute::class, $result);
    }

    public function testDisputesGet()
    {
        $this->expectsRequest('get', '/v1/disputes');
        $result = $this->client->v1->disputes->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Dispute::class, $result->data[0]);
    }

    public function testDisputesGet2()
    {
        $this->expectsRequest('get', '/v1/disputes/dp_xxxxxxxxxxxxx');
        $result = $this->client->v1->disputes->retrieve('dp_xxxxxxxxxxxxx', []);
        self::assertInstanceOf(Dispute::class, $result);
    }

    public function testDisputesPost()
    {
        $this->expectsRequest('post', '/v1/disputes/dp_xxxxxxxxxxxxx');
        $result = $this->client->v1->disputes->update(
            'dp_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(Dispute::class, $result);
    }

    public function testEventsGet()
    {
        $this->expectsRequest('get', '/v1/events');
        $result = $this->client->v1->events->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Event::class, $result->data[0]);
    }

    public function testEventsGet2()
    {
        $this->expectsRequest('get', '/v1/events/evt_xxxxxxxxxxxxx');
        $result = $this->client->v1->events->retrieve('evt_xxxxxxxxxxxxx', []);
        self::assertInstanceOf(Event::class, $result);
    }

    public function testFileLinksGet()
    {
        $this->expectsRequest('get', '/v1/file_links');
        $result = $this->client->v1->fileLinks->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(FileLink::class, $result->data[0]);
    }

    public function testFileLinksGet2()
    {
        $this->expectsRequest('get', '/v1/file_links/link_xxxxxxxxxxxxx');
        $result = $this->client->v1->fileLinks->retrieve(
            'link_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(FileLink::class, $result);
    }

    public function testFileLinksPost()
    {
        $this->expectsRequest('post', '/v1/file_links');
        $result = $this->client->v1->fileLinks->create([
            'file' => 'file_xxxxxxxxxxxxx',
        ]);
        self::assertInstanceOf(FileLink::class, $result);
    }

    public function testFileLinksPost2()
    {
        $this->expectsRequest('post', '/v1/file_links/link_xxxxxxxxxxxxx');
        $result = $this->client->v1->fileLinks->update(
            'link_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(FileLink::class, $result);
    }

    public function testFilesGet()
    {
        $this->expectsRequest('get', '/v1/files');
        $result = $this->client->v1->files->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(File::class, $result->data[0]);
    }

    public function testFilesGet2()
    {
        $this->expectsRequest('get', '/v1/files/file_xxxxxxxxxxxxx');
        $result = $this->client->v1->files->retrieve('file_xxxxxxxxxxxxx', []);
        self::assertInstanceOf(File::class, $result);
    }

    public function testFinancialConnectionsAccountsDisconnectPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/financial_connections/accounts/fca_xyz/disconnect'
        );
        $result = $this->client->v1->financialConnections->accounts->disconnect(
            'fca_xyz',
            []
        );
        self::assertInstanceOf(FinancialConnections\Account::class, $result);
    }

    public function testFinancialConnectionsAccountsDisconnectPost2()
    {
        $this->expectsRequest(
            'post',
            '/v1/financial_connections/accounts/fca_xxxxxxxxxxxxx/disconnect'
        );
        $result = $this->client->v1->financialConnections->accounts->disconnect(
            'fca_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(FinancialConnections\Account::class, $result);
    }

    public function testFinancialConnectionsAccountsGet()
    {
        $this->expectsRequest('get', '/v1/financial_connections/accounts');
        $result = $this->client->v1->financialConnections->accounts->all([]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(FinancialConnections\Account::class, $result->data[0]);
    }

    public function testFinancialConnectionsAccountsGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/financial_connections/accounts/fca_xyz'
        );
        $result = $this->client->v1->financialConnections->accounts->retrieve(
            'fca_xyz',
            []
        );
        self::assertInstanceOf(FinancialConnections\Account::class, $result);
    }

    public function testFinancialConnectionsAccountsGet3()
    {
        $this->expectsRequest('get', '/v1/financial_connections/accounts');
        $result = $this->client->v1->financialConnections->accounts->all([
            'account_holder' => ['customer' => 'cus_xxxxxxxxxxxxx'],
        ]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(FinancialConnections\Account::class, $result->data[0]);
    }

    public function testFinancialConnectionsAccountsGet4()
    {
        $this->expectsRequest(
            'get',
            '/v1/financial_connections/accounts/fca_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->financialConnections->accounts->retrieve(
            'fca_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(FinancialConnections\Account::class, $result);
    }

    public function testFinancialConnectionsAccountsOwnersGet()
    {
        $this->expectsRequest(
            'get',
            '/v1/financial_connections/accounts/fca_xyz/owners'
        );
        $result = $this->client->v1->financialConnections->accounts->allOwners(
            'fca_xyz',
            ['ownership' => 'fcaowns_xyz']
        );
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(FinancialConnections\AccountOwner::class, $result->data[0]);
    }

    public function testFinancialConnectionsAccountsOwnersGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/financial_connections/accounts/fca_xxxxxxxxxxxxx/owners'
        );
        $result = $this->client->v1->financialConnections->accounts->allOwners(
            'fca_xxxxxxxxxxxxx',
            [
                'limit' => 3,
                'ownership' => 'fcaowns_xxxxxxxxxxxxx',
            ]
        );
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(FinancialConnections\AccountOwner::class, $result->data[0]);
    }

    public function testFinancialConnectionsAccountsRefreshPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/financial_connections/accounts/fca_xyz/refresh'
        );
        $result = $this->client->v1->financialConnections->accounts->refresh(
            'fca_xyz',
            ['features' => ['balance']]
        );
        self::assertInstanceOf(FinancialConnections\Account::class, $result);
    }

    public function testFinancialConnectionsAccountsSubscribePost()
    {
        $this->expectsRequest(
            'post',
            '/v1/financial_connections/accounts/fa_123/subscribe'
        );
        $result = $this->client->v1->financialConnections->accounts->subscribe(
            'fa_123',
            ['features' => ['transactions']]
        );
        self::assertInstanceOf(FinancialConnections\Account::class, $result);
    }

    public function testFinancialConnectionsAccountsUnsubscribePost()
    {
        $this->expectsRequest(
            'post',
            '/v1/financial_connections/accounts/fa_123/unsubscribe'
        );
        $result = $this->client->v1->financialConnections->accounts->unsubscribe(
            'fa_123',
            ['features' => ['transactions']]
        );
        self::assertInstanceOf(FinancialConnections\Account::class, $result);
    }

    public function testFinancialConnectionsSessionsGet()
    {
        $this->expectsRequest(
            'get',
            '/v1/financial_connections/sessions/fcsess_xyz'
        );
        $result = $this->client->v1->financialConnections->sessions->retrieve(
            'fcsess_xyz',
            []
        );
        self::assertInstanceOf(FinancialConnections\Session::class, $result);
    }

    public function testFinancialConnectionsSessionsGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/financial_connections/sessions/fcsess_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->financialConnections->sessions->retrieve(
            'fcsess_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(FinancialConnections\Session::class, $result);
    }

    public function testFinancialConnectionsSessionsPost()
    {
        $this->expectsRequest('post', '/v1/financial_connections/sessions');
        $result = $this->client->v1->financialConnections->sessions->create([
            'account_holder' => [
                'type' => 'customer',
                'customer' => 'cus_123',
            ],
            'permissions' => ['balances'],
        ]);
        self::assertInstanceOf(FinancialConnections\Session::class, $result);
    }

    public function testFinancialConnectionsSessionsPost2()
    {
        $this->expectsRequest('post', '/v1/financial_connections/sessions');
        $result = $this->client->v1->financialConnections->sessions->create([
            'account_holder' => [
                'type' => 'customer',
                'customer' => 'cus_xxxxxxxxxxxxx',
            ],
            'permissions' => ['payment_method', 'balances'],
            'filters' => ['country' => 'US'],
        ]);
        self::assertInstanceOf(FinancialConnections\Session::class, $result);
    }

    public function testFinancialConnectionsTransactionsGet()
    {
        $this->expectsRequest(
            'get',
            '/v1/financial_connections/transactions/tr_123'
        );
        $result = $this->client->v1->financialConnections->transactions->retrieve(
            'tr_123',
            []
        );
        self::assertInstanceOf(FinancialConnections\Transaction::class, $result);
    }

    public function testFinancialConnectionsTransactionsGet2()
    {
        $this->expectsRequest('get', '/v1/financial_connections/transactions');
        $result = $this->client->v1->financialConnections->transactions->all([
            'account' => 'fca_xyz',
        ]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(FinancialConnections\Transaction::class, $result->data[0]);
    }

    public function testIdentityVerificationReportsGet()
    {
        $this->expectsRequest('get', '/v1/identity/verification_reports');
        $result = $this->client->v1->identity->verificationReports->all([
            'limit' => 3,
        ]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Identity\VerificationReport::class, $result->data[0]);
    }

    public function testIdentityVerificationReportsGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/identity/verification_reports/vr_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->identity->verificationReports->retrieve(
            'vr_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Identity\VerificationReport::class, $result);
    }

    public function testIdentityVerificationSessionsCancelPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/identity/verification_sessions/vs_xxxxxxxxxxxxx/cancel'
        );
        $result = $this->client->v1->identity->verificationSessions->cancel(
            'vs_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Identity\VerificationSession::class, $result);
    }

    public function testIdentityVerificationSessionsGet()
    {
        $this->expectsRequest('get', '/v1/identity/verification_sessions');
        $result = $this->client->v1->identity->verificationSessions->all([
            'limit' => 3,
        ]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Identity\VerificationSession::class, $result->data[0]);
    }

    public function testIdentityVerificationSessionsGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/identity/verification_sessions/vs_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->identity->verificationSessions->retrieve(
            'vs_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Identity\VerificationSession::class, $result);
    }

    public function testIdentityVerificationSessionsPost()
    {
        $this->expectsRequest('post', '/v1/identity/verification_sessions');
        $result = $this->client->v1->identity->verificationSessions->create([
            'type' => 'document',
        ]);
        self::assertInstanceOf(Identity\VerificationSession::class, $result);
    }

    public function testIdentityVerificationSessionsPost2()
    {
        $this->expectsRequest(
            'post',
            '/v1/identity/verification_sessions/vs_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->identity->verificationSessions->update(
            'vs_xxxxxxxxxxxxx',
            ['type' => 'id_number']
        );
        self::assertInstanceOf(Identity\VerificationSession::class, $result);
    }

    public function testIdentityVerificationSessionsRedactPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/identity/verification_sessions/vs_xxxxxxxxxxxxx/redact'
        );
        $result = $this->client->v1->identity->verificationSessions->redact(
            'vs_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Identity\VerificationSession::class, $result);
    }

    public function testInvoiceitemsDelete()
    {
        $this->expectsRequest('delete', '/v1/invoiceitems/ii_xxxxxxxxxxxxx');
        $result = $this->client->v1->invoiceItems->delete(
            'ii_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(InvoiceItem::class, $result);
    }

    public function testInvoiceitemsGet()
    {
        $this->expectsRequest('get', '/v1/invoiceitems');
        $result = $this->client->v1->invoiceItems->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(InvoiceItem::class, $result->data[0]);
    }

    public function testInvoiceitemsGet2()
    {
        $this->expectsRequest('get', '/v1/invoiceitems/ii_xxxxxxxxxxxxx');
        $result = $this->client->v1->invoiceItems->retrieve(
            'ii_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(InvoiceItem::class, $result);
    }

    public function testInvoiceitemsPost()
    {
        $this->expectsRequest('post', '/v1/invoiceitems');
        $result = $this->client->v1->invoiceItems->create([
            'customer' => 'cus_xxxxxxxxxxxxx',
        ]);
        self::assertInstanceOf(InvoiceItem::class, $result);
    }

    public function testInvoiceitemsPost2()
    {
        $this->expectsRequest('post', '/v1/invoiceitems/ii_xxxxxxxxxxxxx');
        $result = $this->client->v1->invoiceItems->update(
            'ii_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(InvoiceItem::class, $result);
    }

    public function testInvoicesDelete()
    {
        $this->expectsRequest('delete', '/v1/invoices/in_xxxxxxxxxxxxx');
        $result = $this->client->v1->invoices->delete('in_xxxxxxxxxxxxx', []);
        self::assertInstanceOf(Invoice::class, $result);
    }

    public function testInvoicesFinalizePost()
    {
        $this->expectsRequest('post', '/v1/invoices/in_xxxxxxxxxxxxx/finalize');
        $result = $this->client->v1->invoices->finalizeInvoice(
            'in_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Invoice::class, $result);
    }

    public function testInvoicesGet()
    {
        $this->expectsRequest('get', '/v1/invoices');
        $result = $this->client->v1->invoices->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Invoice::class, $result->data[0]);
    }

    public function testInvoicesGet2()
    {
        $this->expectsRequest('get', '/v1/invoices/in_xxxxxxxxxxxxx');
        $result = $this->client->v1->invoices->retrieve('in_xxxxxxxxxxxxx', []);
        self::assertInstanceOf(Invoice::class, $result);
    }

    public function testInvoicesGet3()
    {
        $this->expectsRequest('get', '/v1/invoices/in_xxxxxxxxxxxxx');
        $result = $this->client->v1->invoices->retrieve(
            'in_xxxxxxxxxxxxx',
            ['expand' => ['customer']]
        );
        self::assertInstanceOf(Invoice::class, $result);
    }

    public function testInvoicesMarkUncollectiblePost()
    {
        $this->expectsRequest(
            'post',
            '/v1/invoices/in_xxxxxxxxxxxxx/mark_uncollectible'
        );
        $result = $this->client->v1->invoices->markUncollectible(
            'in_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Invoice::class, $result);
    }

    public function testInvoicesPayPost()
    {
        $this->expectsRequest('post', '/v1/invoices/in_xxxxxxxxxxxxx/pay');
        $result = $this->client->v1->invoices->pay('in_xxxxxxxxxxxxx', []);
        self::assertInstanceOf(Invoice::class, $result);
    }

    public function testInvoicesPost()
    {
        $this->expectsRequest('post', '/v1/invoices');
        $result = $this->client->v1->invoices->create([
            'customer' => 'cus_xxxxxxxxxxxxx',
        ]);
        self::assertInstanceOf(Invoice::class, $result);
    }

    public function testInvoicesPost2()
    {
        $this->expectsRequest('post', '/v1/invoices/in_xxxxxxxxxxxxx');
        $result = $this->client->v1->invoices->update(
            'in_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(Invoice::class, $result);
    }

    public function testInvoicesSearchGet()
    {
        $this->expectsRequest('get', '/v1/invoices/search');
        $result = $this->client->v1->invoices->search([
            'query' => 'total>999 AND metadata[\'order_id\']:\'6735\'',
        ]);
        self::assertInstanceOf(SearchResult::class, $result);
        self::assertInstanceOf(Invoice::class, $result->data[0]);
    }

    public function testInvoicesSendPost()
    {
        $this->expectsRequest('post', '/v1/invoices/in_xxxxxxxxxxxxx/send');
        $result = $this->client->v1->invoices->sendInvoice(
            'in_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Invoice::class, $result);
    }

    public function testInvoicesVoidPost()
    {
        $this->expectsRequest('post', '/v1/invoices/in_xxxxxxxxxxxxx/void');
        $result = $this->client->v1->invoices->voidInvoice(
            'in_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Invoice::class, $result);
    }

    public function testIssuingAuthorizationsApprovePost()
    {
        $this->expectsRequest(
            'post',
            '/v1/issuing/authorizations/iauth_xxxxxxxxxxxxx/approve'
        );
        $result = $this->client->v1->issuing->authorizations->approve(
            'iauth_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Issuing\Authorization::class, $result);
    }

    public function testIssuingAuthorizationsDeclinePost()
    {
        $this->expectsRequest(
            'post',
            '/v1/issuing/authorizations/iauth_xxxxxxxxxxxxx/decline'
        );
        $result = $this->client->v1->issuing->authorizations->decline(
            'iauth_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Issuing\Authorization::class, $result);
    }

    public function testIssuingAuthorizationsGet()
    {
        $this->expectsRequest('get', '/v1/issuing/authorizations');
        $result = $this->client->v1->issuing->authorizations->all([
            'limit' => 3,
        ]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Issuing\Authorization::class, $result->data[0]);
    }

    public function testIssuingAuthorizationsGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/issuing/authorizations/iauth_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->issuing->authorizations->retrieve(
            'iauth_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Issuing\Authorization::class, $result);
    }

    public function testIssuingAuthorizationsPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/issuing/authorizations/iauth_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->issuing->authorizations->update(
            'iauth_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(Issuing\Authorization::class, $result);
    }

    public function testIssuingCardholdersGet()
    {
        $this->expectsRequest('get', '/v1/issuing/cardholders');
        $result = $this->client->v1->issuing->cardholders->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Issuing\Cardholder::class, $result->data[0]);
    }

    public function testIssuingCardholdersGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/issuing/cardholders/ich_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->issuing->cardholders->retrieve(
            'ich_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Issuing\Cardholder::class, $result);
    }

    public function testIssuingCardholdersPost()
    {
        $this->expectsRequest('post', '/v1/issuing/cardholders');
        $result = $this->client->v1->issuing->cardholders->create([
            'type' => 'individual',
            'name' => 'Jenny Rosen',
            'email' => 'jenny.rosen@example.com',
            'phone_number' => '+18888675309',
            'billing' => [
                'address' => [
                    'line1' => '1234 Main Street',
                    'city' => 'San Francisco',
                    'state' => 'CA',
                    'country' => 'US',
                    'postal_code' => '94111',
                ],
            ],
        ]);
        self::assertInstanceOf(Issuing\Cardholder::class, $result);
    }

    public function testIssuingCardholdersPost2()
    {
        $this->expectsRequest(
            'post',
            '/v1/issuing/cardholders/ich_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->issuing->cardholders->update(
            'ich_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(Issuing\Cardholder::class, $result);
    }

    public function testIssuingCardsGet()
    {
        $this->expectsRequest('get', '/v1/issuing/cards');
        $result = $this->client->v1->issuing->cards->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Issuing\Card::class, $result->data[0]);
    }

    public function testIssuingCardsGet2()
    {
        $this->expectsRequest('get', '/v1/issuing/cards/ic_xxxxxxxxxxxxx');
        $result = $this->client->v1->issuing->cards->retrieve(
            'ic_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Issuing\Card::class, $result);
    }

    public function testIssuingCardsPost()
    {
        $this->expectsRequest('post', '/v1/issuing/cards');
        $result = $this->client->v1->issuing->cards->create([
            'cardholder' => 'ich_xxxxxxxxxxxxx',
            'currency' => 'usd',
            'type' => 'virtual',
        ]);
        self::assertInstanceOf(Issuing\Card::class, $result);
    }

    public function testIssuingCardsPost2()
    {
        $this->expectsRequest('post', '/v1/issuing/cards/ic_xxxxxxxxxxxxx');
        $result = $this->client->v1->issuing->cards->update(
            'ic_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(Issuing\Card::class, $result);
    }

    public function testIssuingDisputesGet()
    {
        $this->expectsRequest('get', '/v1/issuing/disputes');
        $result = $this->client->v1->issuing->disputes->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Issuing\Dispute::class, $result->data[0]);
    }

    public function testIssuingDisputesGet2()
    {
        $this->expectsRequest('get', '/v1/issuing/disputes/idp_xxxxxxxxxxxxx');
        $result = $this->client->v1->issuing->disputes->retrieve(
            'idp_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Issuing\Dispute::class, $result);
    }

    public function testIssuingDisputesPost()
    {
        $this->expectsRequest('post', '/v1/issuing/disputes');
        $result = $this->client->v1->issuing->disputes->create([
            'transaction' => 'ipi_xxxxxxxxxxxxx',
            'evidence' => [
                'reason' => 'fraudulent',
                'fraudulent' => ['explanation' => 'Purchase was unrecognized.'],
            ],
        ]);
        self::assertInstanceOf(Issuing\Dispute::class, $result);
    }

    public function testIssuingDisputesSubmitPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/issuing/disputes/idp_xxxxxxxxxxxxx/submit'
        );
        $result = $this->client->v1->issuing->disputes->submit(
            'idp_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Issuing\Dispute::class, $result);
    }

    public function testIssuingPersonalizationDesignsGet()
    {
        $this->expectsRequest('get', '/v1/issuing/personalization_designs');
        $result = $this->client->v1->issuing->personalizationDesigns->all([]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Issuing\PersonalizationDesign::class, $result->data[0]);
    }

    public function testIssuingPersonalizationDesignsGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/issuing/personalization_designs/pd_xyz'
        );
        $result = $this->client->v1->issuing->personalizationDesigns->retrieve(
            'pd_xyz',
            []
        );
        self::assertInstanceOf(Issuing\PersonalizationDesign::class, $result);
    }

    public function testIssuingPersonalizationDesignsPost()
    {
        $this->expectsRequest('post', '/v1/issuing/personalization_designs');
        $result = $this->client->v1->issuing->personalizationDesigns->create([
            'physical_bundle' => 'pb_xyz',
        ]);
        self::assertInstanceOf(Issuing\PersonalizationDesign::class, $result);
    }

    public function testIssuingPersonalizationDesignsPost2()
    {
        $this->expectsRequest(
            'post',
            '/v1/issuing/personalization_designs/pd_xyz'
        );
        $result = $this->client->v1->issuing->personalizationDesigns->update(
            'pd_xyz',
            []
        );
        self::assertInstanceOf(Issuing\PersonalizationDesign::class, $result);
    }

    public function testIssuingPhysicalBundlesGet()
    {
        $this->expectsRequest('get', '/v1/issuing/physical_bundles');
        $result = $this->client->v1->issuing->physicalBundles->all([]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Issuing\PhysicalBundle::class, $result->data[0]);
    }

    public function testIssuingPhysicalBundlesGet2()
    {
        $this->expectsRequest('get', '/v1/issuing/physical_bundles/pb_xyz');
        $result = $this->client->v1->issuing->physicalBundles->retrieve(
            'pb_xyz',
            []
        );
        self::assertInstanceOf(Issuing\PhysicalBundle::class, $result);
    }

    public function testIssuingTransactionsGet()
    {
        $this->expectsRequest('get', '/v1/issuing/transactions');
        $result = $this->client->v1->issuing->transactions->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Issuing\Transaction::class, $result->data[0]);
    }

    public function testIssuingTransactionsGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/issuing/transactions/ipi_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->issuing->transactions->retrieve(
            'ipi_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Issuing\Transaction::class, $result);
    }

    public function testIssuingTransactionsPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/issuing/transactions/ipi_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->issuing->transactions->update(
            'ipi_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(Issuing\Transaction::class, $result);
    }

    public function testMandatesGet()
    {
        $this->expectsRequest('get', '/v1/mandates/mandate_xxxxxxxxxxxxx');
        $result = $this->client->v1->mandates->retrieve(
            'mandate_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Mandate::class, $result);
    }

    public function testPaymentIntentsApplyCustomerBalancePost()
    {
        $this->expectsRequest(
            'post',
            '/v1/payment_intents/pi_xxxxxxxxxxxxx/apply_customer_balance'
        );
        $result = $this->client->v1->paymentIntents->applyCustomerBalance(
            'pi_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(PaymentIntent::class, $result);
    }

    public function testPaymentIntentsCancelPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/payment_intents/pi_xxxxxxxxxxxxx/cancel'
        );
        $result = $this->client->v1->paymentIntents->cancel(
            'pi_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(PaymentIntent::class, $result);
    }

    public function testPaymentIntentsCapturePost()
    {
        $this->expectsRequest(
            'post',
            '/v1/payment_intents/pi_xxxxxxxxxxxxx/capture'
        );
        $result = $this->client->v1->paymentIntents->capture(
            'pi_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(PaymentIntent::class, $result);
    }

    public function testPaymentIntentsConfirmPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/payment_intents/pi_xxxxxxxxxxxxx/confirm'
        );
        $result = $this->client->v1->paymentIntents->confirm(
            'pi_xxxxxxxxxxxxx',
            ['payment_method' => 'pm_card_visa']
        );
        self::assertInstanceOf(PaymentIntent::class, $result);
    }

    public function testPaymentIntentsGet()
    {
        $this->expectsRequest('get', '/v1/payment_intents');
        $result = $this->client->v1->paymentIntents->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(PaymentIntent::class, $result->data[0]);
    }

    public function testPaymentIntentsGet2()
    {
        $this->expectsRequest('get', '/v1/payment_intents/pi_xxxxxxxxxxxxx');
        $result = $this->client->v1->paymentIntents->retrieve(
            'pi_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(PaymentIntent::class, $result);
    }

    public function testPaymentIntentsIncrementAuthorizationPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/payment_intents/pi_xxxxxxxxxxxxx/increment_authorization'
        );
        $result = $this->client->v1->paymentIntents->incrementAuthorization(
            'pi_xxxxxxxxxxxxx',
            ['amount' => 2099]
        );
        self::assertInstanceOf(PaymentIntent::class, $result);
    }

    public function testPaymentIntentsPost()
    {
        $this->expectsRequest('post', '/v1/payment_intents');
        $result = $this->client->v1->paymentIntents->create([
            'amount' => 1099,
            'currency' => 'eur',
            'automatic_payment_methods' => ['enabled' => true],
        ]);
        self::assertInstanceOf(PaymentIntent::class, $result);
    }

    public function testPaymentIntentsPost2()
    {
        $this->expectsRequest('post', '/v1/payment_intents');
        $result = $this->client->v1->paymentIntents->create([
            'amount' => 2000,
            'currency' => 'usd',
            'automatic_payment_methods' => ['enabled' => true],
        ]);
        self::assertInstanceOf(PaymentIntent::class, $result);
    }

    public function testPaymentIntentsPost3()
    {
        $this->expectsRequest('post', '/v1/payment_intents/pi_xxxxxxxxxxxxx');
        $result = $this->client->v1->paymentIntents->update(
            'pi_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(PaymentIntent::class, $result);
    }

    public function testPaymentIntentsPost4()
    {
        $this->expectsRequest('post', '/v1/payment_intents');
        $result = $this->client->v1->paymentIntents->create([
            'amount' => 200,
            'currency' => 'usd',
            'payment_method_data' => [
                'type' => 'p24',
                'p24' => ['bank' => 'blik'],
            ],
        ]);
        self::assertInstanceOf(PaymentIntent::class, $result);
    }

    public function testPaymentIntentsSearchGet()
    {
        $this->expectsRequest('get', '/v1/payment_intents/search');
        $result = $this->client->v1->paymentIntents->search([
            'query' => 'status:\'succeeded\' AND metadata[\'order_id\']:\'6735\'',
        ]);
        self::assertInstanceOf(SearchResult::class, $result);
        self::assertInstanceOf(PaymentIntent::class, $result->data[0]);
    }

    public function testPaymentIntentsVerifyMicrodepositsPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/payment_intents/pi_xxxxxxxxxxxxx/verify_microdeposits'
        );
        $result = $this->client->v1->paymentIntents->verifyMicrodeposits(
            'pi_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(PaymentIntent::class, $result);
    }

    public function testPaymentIntentsVerifyMicrodepositsPost2()
    {
        $this->expectsRequest(
            'post',
            '/v1/payment_intents/pi_xxxxxxxxxxxxx/verify_microdeposits'
        );
        $result = $this->client->v1->paymentIntents->verifyMicrodeposits(
            'pi_xxxxxxxxxxxxx',
            ['amounts' => [32, 45]]
        );
        self::assertInstanceOf(PaymentIntent::class, $result);
    }

    public function testPaymentLinksGet()
    {
        $this->expectsRequest('get', '/v1/payment_links/pl_xyz');
        $result = $this->client->v1->paymentLinks->retrieve('pl_xyz', []);
        self::assertInstanceOf(PaymentLink::class, $result);
    }

    public function testPaymentLinksGet2()
    {
        $this->expectsRequest('get', '/v1/payment_links');
        $result = $this->client->v1->paymentLinks->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(PaymentLink::class, $result->data[0]);
    }

    public function testPaymentLinksGet3()
    {
        $this->expectsRequest('get', '/v1/payment_links/plink_xxxxxxxxxxxxx');
        $result = $this->client->v1->paymentLinks->retrieve(
            'plink_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(PaymentLink::class, $result);
    }

    public function testPaymentLinksLineItemsGet()
    {
        $this->expectsRequest('get', '/v1/payment_links/pl_xyz/line_items');
        $result = $this->client->v1->paymentLinks->allLineItems('pl_xyz', []);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(LineItem::class, $result->data[0]);
    }

    public function testPaymentLinksPost()
    {
        $this->expectsRequest('post', '/v1/payment_links');
        $result = $this->client->v1->paymentLinks->create([
            'line_items' => [
                [
                    'price' => 'price_xxxxxxxxxxxxx',
                    'quantity' => 1,
                ],
            ],
        ]);
        self::assertInstanceOf(PaymentLink::class, $result);
    }

    public function testPaymentLinksPost2()
    {
        $this->expectsRequest('post', '/v1/payment_links');
        $result = $this->client->v1->paymentLinks->create([
            'line_items' => [
                [
                    'price' => 'price_xxxxxxxxxxxxx',
                    'quantity' => 1,
                ],
            ],
        ]);
        self::assertInstanceOf(PaymentLink::class, $result);
    }

    public function testPaymentLinksPost3()
    {
        $this->expectsRequest('post', '/v1/payment_links/plink_xxxxxxxxxxxxx');
        $result = $this->client->v1->paymentLinks->update(
            'plink_xxxxxxxxxxxxx',
            ['active' => false]
        );
        self::assertInstanceOf(PaymentLink::class, $result);
    }

    public function testPaymentMethodConfigurationsGet()
    {
        $this->expectsRequest('get', '/v1/payment_method_configurations');
        $result = $this->client->v1->paymentMethodConfigurations->all([
            'application' => 'foo',
        ]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(PaymentMethodConfiguration::class, $result->data[0]);
    }

    public function testPaymentMethodConfigurationsGet2()
    {
        $this->expectsRequest('get', '/v1/payment_method_configurations/foo');
        $result = $this->client->v1->paymentMethodConfigurations->retrieve(
            'foo',
            []
        );
        self::assertInstanceOf(PaymentMethodConfiguration::class, $result);
    }

    public function testPaymentMethodConfigurationsPost()
    {
        $this->expectsRequest('post', '/v1/payment_method_configurations');
        $result = $this->client->v1->paymentMethodConfigurations->create([
            'acss_debit' => ['display_preference' => ['preference' => 'none']],
            'affirm' => ['display_preference' => ['preference' => 'none']],
        ]);
        self::assertInstanceOf(PaymentMethodConfiguration::class, $result);
    }

    public function testPaymentMethodConfigurationsPost2()
    {
        $this->expectsRequest('post', '/v1/payment_method_configurations/foo');
        $result = $this->client->v1->paymentMethodConfigurations->update(
            'foo',
            ['acss_debit' => ['display_preference' => ['preference' => 'on']]]
        );
        self::assertInstanceOf(PaymentMethodConfiguration::class, $result);
    }

    public function testPaymentMethodsAttachPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/payment_methods/pm_xxxxxxxxxxxxx/attach'
        );
        $result = $this->client->v1->paymentMethods->attach(
            'pm_xxxxxxxxxxxxx',
            ['customer' => 'cus_xxxxxxxxxxxxx']
        );
        self::assertInstanceOf(PaymentMethod::class, $result);
    }

    public function testPaymentMethodsDetachPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/payment_methods/pm_xxxxxxxxxxxxx/detach'
        );
        $result = $this->client->v1->paymentMethods->detach(
            'pm_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(PaymentMethod::class, $result);
    }

    public function testPaymentMethodsGet()
    {
        $this->expectsRequest('get', '/v1/payment_methods');
        $result = $this->client->v1->paymentMethods->all([
            'customer' => 'cus_xxxxxxxxxxxxx',
            'type' => 'card',
        ]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(PaymentMethod::class, $result->data[0]);
    }

    public function testPaymentMethodsGet2()
    {
        $this->expectsRequest('get', '/v1/payment_methods/pm_xxxxxxxxxxxxx');
        $result = $this->client->v1->paymentMethods->retrieve(
            'pm_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(PaymentMethod::class, $result);
    }

    public function testPaymentMethodsPost()
    {
        $this->expectsRequest('post', '/v1/payment_methods');
        $result = $this->client->v1->paymentMethods->create([
            'type' => 'card',
            'card' => [
                'number' => '4242424242424242',
                'exp_month' => 8,
                'exp_year' => 2024,
                'cvc' => '314',
            ],
        ]);
        self::assertInstanceOf(PaymentMethod::class, $result);
    }

    public function testPaymentMethodsPost2()
    {
        $this->expectsRequest('post', '/v1/payment_methods/pm_xxxxxxxxxxxxx');
        $result = $this->client->v1->paymentMethods->update(
            'pm_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(PaymentMethod::class, $result);
    }

    public function testPayoutsCancelPost()
    {
        $this->expectsRequest('post', '/v1/payouts/po_xxxxxxxxxxxxx/cancel');
        $result = $this->client->v1->payouts->cancel('po_xxxxxxxxxxxxx', []);
        self::assertInstanceOf(Payout::class, $result);
    }

    public function testPayoutsGet()
    {
        $this->expectsRequest('get', '/v1/payouts');
        $result = $this->client->v1->payouts->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Payout::class, $result->data[0]);
    }

    public function testPayoutsGet2()
    {
        $this->expectsRequest('get', '/v1/payouts/po_xxxxxxxxxxxxx');
        $result = $this->client->v1->payouts->retrieve('po_xxxxxxxxxxxxx', []);
        self::assertInstanceOf(Payout::class, $result);
    }

    public function testPayoutsPost()
    {
        $this->expectsRequest('post', '/v1/payouts');
        $result = $this->client->v1->payouts->create([
            'amount' => 1100,
            'currency' => 'usd',
        ]);
        self::assertInstanceOf(Payout::class, $result);
    }

    public function testPayoutsPost2()
    {
        $this->expectsRequest('post', '/v1/payouts/po_xxxxxxxxxxxxx');
        $result = $this->client->v1->payouts->update(
            'po_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(Payout::class, $result);
    }

    public function testPayoutsReversePost()
    {
        $this->expectsRequest('post', '/v1/payouts/po_xxxxxxxxxxxxx/reverse');
        $result = $this->client->v1->payouts->reverse('po_xxxxxxxxxxxxx', []);
        self::assertInstanceOf(Payout::class, $result);
    }

    public function testPlansDelete()
    {
        $this->expectsRequest('delete', '/v1/plans/price_xxxxxxxxxxxxx');
        $result = $this->client->v1->plans->delete('price_xxxxxxxxxxxxx', []);
        self::assertInstanceOf(Plan::class, $result);
    }

    public function testPlansGet()
    {
        $this->expectsRequest('get', '/v1/plans');
        $result = $this->client->v1->plans->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Plan::class, $result->data[0]);
    }

    public function testPlansGet2()
    {
        $this->expectsRequest('get', '/v1/plans/price_xxxxxxxxxxxxx');
        $result = $this->client->v1->plans->retrieve('price_xxxxxxxxxxxxx', []);
        self::assertInstanceOf(Plan::class, $result);
    }

    public function testPlansPost()
    {
        $this->expectsRequest('post', '/v1/plans');
        $result = $this->client->v1->plans->create([
            'amount' => 2000,
            'currency' => 'usd',
            'interval' => 'month',
            'product' => 'prod_xxxxxxxxxxxxx',
        ]);
        self::assertInstanceOf(Plan::class, $result);
    }

    public function testPlansPost2()
    {
        $this->expectsRequest('post', '/v1/plans');
        $result = $this->client->v1->plans->create([
            'amount' => 2000,
            'currency' => 'usd',
            'interval' => 'month',
            'product' => ['name' => 'My product'],
        ]);
        self::assertInstanceOf(Plan::class, $result);
    }

    public function testPlansPost3()
    {
        $this->expectsRequest('post', '/v1/plans/price_xxxxxxxxxxxxx');
        $result = $this->client->v1->plans->update(
            'price_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(Plan::class, $result);
    }

    public function testPricesGet()
    {
        $this->expectsRequest('get', '/v1/prices');
        $result = $this->client->v1->prices->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Price::class, $result->data[0]);
    }

    public function testPricesGet2()
    {
        $this->expectsRequest('get', '/v1/prices/price_xxxxxxxxxxxxx');
        $result = $this->client->v1->prices->retrieve(
            'price_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Price::class, $result);
    }

    public function testPricesPost()
    {
        $this->expectsRequest('post', '/v1/prices');
        $result = $this->client->v1->prices->create([
            'unit_amount' => 2000,
            'currency' => 'usd',
            'currency_options' => [
                'uah' => ['unit_amount' => 5000],
                'eur' => ['unit_amount' => 1800],
            ],
            'recurring' => ['interval' => 'month'],
            'product' => 'prod_xxxxxxxxxxxxx',
        ]);
        self::assertInstanceOf(Price::class, $result);
    }

    public function testPricesPost2()
    {
        $this->expectsRequest('post', '/v1/prices');
        $result = $this->client->v1->prices->create([
            'unit_amount' => 2000,
            'currency' => 'usd',
            'recurring' => ['interval' => 'month'],
            'product' => 'prod_xxxxxxxxxxxxx',
        ]);
        self::assertInstanceOf(Price::class, $result);
    }

    public function testPricesPost3()
    {
        $this->expectsRequest('post', '/v1/prices/price_xxxxxxxxxxxxx');
        $result = $this->client->v1->prices->update(
            'price_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(Price::class, $result);
    }

    public function testPricesSearchGet()
    {
        $this->expectsRequest('get', '/v1/prices/search');
        $result = $this->client->v1->prices->search([
            'query' => 'active:\'true\' AND metadata[\'order_id\']:\'6735\'',
        ]);
        self::assertInstanceOf(SearchResult::class, $result);
        self::assertInstanceOf(Price::class, $result->data[0]);
    }

    public function testProductsDelete()
    {
        $this->expectsRequest('delete', '/v1/products/prod_xxxxxxxxxxxxx');
        $result = $this->client->v1->products->delete('prod_xxxxxxxxxxxxx', []);
        self::assertInstanceOf(Product::class, $result);
    }

    public function testProductsGet()
    {
        $this->expectsRequest('get', '/v1/products');
        $result = $this->client->v1->products->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Product::class, $result->data[0]);
    }

    public function testProductsGet2()
    {
        $this->expectsRequest('get', '/v1/products/prod_xxxxxxxxxxxxx');
        $result = $this->client->v1->products->retrieve(
            'prod_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Product::class, $result);
    }

    public function testProductsPost()
    {
        $this->expectsRequest('post', '/v1/products');
        $result = $this->client->v1->products->create([
            'name' => 'Gold Special',
        ]);
        self::assertInstanceOf(Product::class, $result);
    }

    public function testProductsPost2()
    {
        $this->expectsRequest('post', '/v1/products/prod_xxxxxxxxxxxxx');
        $result = $this->client->v1->products->update(
            'prod_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(Product::class, $result);
    }

    public function testProductsSearchGet()
    {
        $this->expectsRequest('get', '/v1/products/search');
        $result = $this->client->v1->products->search([
            'query' => 'active:\'true\' AND metadata[\'order_id\']:\'6735\'',
        ]);
        self::assertInstanceOf(SearchResult::class, $result);
        self::assertInstanceOf(Product::class, $result->data[0]);
    }

    public function testPromotionCodesGet()
    {
        $this->expectsRequest('get', '/v1/promotion_codes');
        $result = $this->client->v1->promotionCodes->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(PromotionCode::class, $result->data[0]);
    }

    public function testPromotionCodesGet2()
    {
        $this->expectsRequest('get', '/v1/promotion_codes/promo_xxxxxxxxxxxxx');
        $result = $this->client->v1->promotionCodes->retrieve(
            'promo_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(PromotionCode::class, $result);
    }

    public function testPromotionCodesPost()
    {
        $this->expectsRequest('post', '/v1/promotion_codes');
        $result = $this->client->v1->promotionCodes->create([
            'promotion' => [
                'type' => 'coupon',
                'coupon' => 'Z4OV52SU',
            ],
        ]);
        self::assertInstanceOf(PromotionCode::class, $result);
    }

    public function testPromotionCodesPost2()
    {
        $this->expectsRequest(
            'post',
            '/v1/promotion_codes/promo_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->promotionCodes->update(
            'promo_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(PromotionCode::class, $result);
    }

    public function testQuotesAcceptPost()
    {
        $this->expectsRequest('post', '/v1/quotes/qt_xxxxxxxxxxxxx/accept');
        $result = $this->client->v1->quotes->accept('qt_xxxxxxxxxxxxx', []);
        self::assertInstanceOf(Quote::class, $result);
    }

    public function testQuotesCancelPost()
    {
        $this->expectsRequest('post', '/v1/quotes/qt_xxxxxxxxxxxxx/cancel');
        $result = $this->client->v1->quotes->cancel('qt_xxxxxxxxxxxxx', []);
        self::assertInstanceOf(Quote::class, $result);
    }

    public function testQuotesFinalizePost()
    {
        $this->expectsRequest('post', '/v1/quotes/qt_xxxxxxxxxxxxx/finalize');
        $result = $this->client->v1->quotes->finalizeQuote(
            'qt_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Quote::class, $result);
    }

    public function testQuotesGet()
    {
        $this->expectsRequest('get', '/v1/quotes');
        $result = $this->client->v1->quotes->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Quote::class, $result->data[0]);
    }

    public function testQuotesGet2()
    {
        $this->expectsRequest('get', '/v1/quotes/qt_xxxxxxxxxxxxx');
        $result = $this->client->v1->quotes->retrieve('qt_xxxxxxxxxxxxx', []);
        self::assertInstanceOf(Quote::class, $result);
    }

    public function testQuotesLineItemsGet()
    {
        $this->expectsRequest('get', '/v1/quotes/qt_xxxxxxxxxxxxx/line_items');
        $result = $this->client->v1->quotes->allLineItems(
            'qt_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(LineItem::class, $result->data[0]);
    }

    public function testQuotesPdfGet()
    {
        $this->expectsRequestStream('get', '/v1/quotes/qt_xxxxxxxxxxxxx/pdf');
        $result = $this->client->v1->quotes->pdf(
            'qt_xxxxxxxxxxxxx',
            static function () {},
            []
        );
        // TODO: assert proper instance, {"shape":"file"}
    }

    public function testQuotesPost()
    {
        $this->expectsRequest('post', '/v1/quotes');
        $result = $this->client->v1->quotes->create([
            'customer' => 'cus_xxxxxxxxxxxxx',
            'line_items' => [
                [
                    'price' => 'price_xxxxxxxxxxxxx',
                    'quantity' => 2,
                ],
            ],
        ]);
        self::assertInstanceOf(Quote::class, $result);
    }

    public function testQuotesPost2()
    {
        $this->expectsRequest('post', '/v1/quotes/qt_xxxxxxxxxxxxx');
        $result = $this->client->v1->quotes->update(
            'qt_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(Quote::class, $result);
    }

    public function testRadarEarlyFraudWarningsGet()
    {
        $this->expectsRequest('get', '/v1/radar/early_fraud_warnings');
        $result = $this->client->v1->radar->earlyFraudWarnings->all([
            'limit' => 3,
        ]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Radar\EarlyFraudWarning::class, $result->data[0]);
    }

    public function testRadarEarlyFraudWarningsGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/radar/early_fraud_warnings/issfr_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->radar->earlyFraudWarnings->retrieve(
            'issfr_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Radar\EarlyFraudWarning::class, $result);
    }

    public function testRadarValueListItemsDelete()
    {
        $this->expectsRequest(
            'delete',
            '/v1/radar/value_list_items/rsli_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->radar->valueListItems->delete(
            'rsli_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Radar\ValueListItem::class, $result);
    }

    public function testRadarValueListItemsGet()
    {
        $this->expectsRequest('get', '/v1/radar/value_list_items');
        $result = $this->client->v1->radar->valueListItems->all([
            'limit' => 3,
            'value_list' => 'rsl_xxxxxxxxxxxxx',
        ]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Radar\ValueListItem::class, $result->data[0]);
    }

    public function testRadarValueListItemsGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/radar/value_list_items/rsli_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->radar->valueListItems->retrieve(
            'rsli_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Radar\ValueListItem::class, $result);
    }

    public function testRadarValueListItemsPost()
    {
        $this->expectsRequest('post', '/v1/radar/value_list_items');
        $result = $this->client->v1->radar->valueListItems->create([
            'value_list' => 'rsl_xxxxxxxxxxxxx',
            'value' => '1.2.3.4',
        ]);
        self::assertInstanceOf(Radar\ValueListItem::class, $result);
    }

    public function testRadarValueListsDelete()
    {
        $this->expectsRequest(
            'delete',
            '/v1/radar/value_lists/rsl_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->radar->valueLists->delete(
            'rsl_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Radar\ValueList::class, $result);
    }

    public function testRadarValueListsGet()
    {
        $this->expectsRequest('get', '/v1/radar/value_lists');
        $result = $this->client->v1->radar->valueLists->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Radar\ValueList::class, $result->data[0]);
    }

    public function testRadarValueListsGet2()
    {
        $this->expectsRequest('get', '/v1/radar/value_lists/rsl_xxxxxxxxxxxxx');
        $result = $this->client->v1->radar->valueLists->retrieve(
            'rsl_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Radar\ValueList::class, $result);
    }

    public function testRadarValueListsPost()
    {
        $this->expectsRequest('post', '/v1/radar/value_lists');
        $result = $this->client->v1->radar->valueLists->create([
            'alias' => 'custom_ip_xxxxxxxxxxxxx',
            'name' => 'Custom IP Blocklist',
            'item_type' => 'ip_address',
        ]);
        self::assertInstanceOf(Radar\ValueList::class, $result);
    }

    public function testRadarValueListsPost2()
    {
        $this->expectsRequest(
            'post',
            '/v1/radar/value_lists/rsl_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->radar->valueLists->update(
            'rsl_xxxxxxxxxxxxx',
            ['name' => 'Updated IP Block List']
        );
        self::assertInstanceOf(Radar\ValueList::class, $result);
    }

    public function testRefundsCancelPost()
    {
        $this->expectsRequest('post', '/v1/refunds/re_xxxxxxxxxxxxx/cancel');
        $result = $this->client->v1->refunds->cancel('re_xxxxxxxxxxxxx', []);
        self::assertInstanceOf(Refund::class, $result);
    }

    public function testRefundsGet()
    {
        $this->expectsRequest('get', '/v1/refunds');
        $result = $this->client->v1->refunds->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Refund::class, $result->data[0]);
    }

    public function testRefundsGet2()
    {
        $this->expectsRequest('get', '/v1/refunds/re_xxxxxxxxxxxxx');
        $result = $this->client->v1->refunds->retrieve('re_xxxxxxxxxxxxx', []);
        self::assertInstanceOf(Refund::class, $result);
    }

    public function testRefundsPost()
    {
        $this->expectsRequest('post', '/v1/refunds');
        $result = $this->client->v1->refunds->create([
            'charge' => 'ch_xxxxxxxxxxxxx',
        ]);
        self::assertInstanceOf(Refund::class, $result);
    }

    public function testRefundsPost2()
    {
        $this->expectsRequest('post', '/v1/refunds/re_xxxxxxxxxxxxx');
        $result = $this->client->v1->refunds->update(
            're_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(Refund::class, $result);
    }

    public function testReportingReportRunsGet()
    {
        $this->expectsRequest('get', '/v1/reporting/report_runs');
        $result = $this->client->v1->reporting->reportRuns->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Reporting\ReportRun::class, $result->data[0]);
    }

    public function testReportingReportRunsGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/reporting/report_runs/frr_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->reporting->reportRuns->retrieve(
            'frr_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Reporting\ReportRun::class, $result);
    }

    public function testReportingReportRunsPost()
    {
        $this->expectsRequest('post', '/v1/reporting/report_runs');
        $result = $this->client->v1->reporting->reportRuns->create([
            'report_type' => 'balance.summary.1',
            'parameters' => [
                'interval_start' => 1522540800,
                'interval_end' => 1525132800,
            ],
        ]);
        self::assertInstanceOf(Reporting\ReportRun::class, $result);
    }

    public function testReportingReportTypesGet()
    {
        $this->expectsRequest('get', '/v1/reporting/report_types');
        $result = $this->client->v1->reporting->reportTypes->all([]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Reporting\ReportType::class, $result->data[0]);
    }

    public function testReportingReportTypesGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/reporting/report_types/balance.summary.1'
        );
        $result = $this->client->v1->reporting->reportTypes->retrieve(
            'balance.summary.1',
            []
        );
        self::assertInstanceOf(Reporting\ReportType::class, $result);
    }

    public function testReviewsApprovePost()
    {
        $this->expectsRequest('post', '/v1/reviews/prv_xxxxxxxxxxxxx/approve');
        $result = $this->client->v1->reviews->approve('prv_xxxxxxxxxxxxx', []);
        self::assertInstanceOf(Review::class, $result);
    }

    public function testReviewsGet()
    {
        $this->expectsRequest('get', '/v1/reviews');
        $result = $this->client->v1->reviews->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Review::class, $result->data[0]);
    }

    public function testReviewsGet2()
    {
        $this->expectsRequest('get', '/v1/reviews/prv_xxxxxxxxxxxxx');
        $result = $this->client->v1->reviews->retrieve('prv_xxxxxxxxxxxxx', []);
        self::assertInstanceOf(Review::class, $result);
    }

    public function testSetupAttemptsGet()
    {
        $this->expectsRequest('get', '/v1/setup_attempts');
        $result = $this->client->v1->setupAttempts->all([
            'limit' => 3,
            'setup_intent' => 'si_xyz',
        ]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(SetupAttempt::class, $result->data[0]);
    }

    public function testSetupIntentsCancelPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/setup_intents/seti_xxxxxxxxxxxxx/cancel'
        );
        $result = $this->client->v1->setupIntents->cancel(
            'seti_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(SetupIntent::class, $result);
    }

    public function testSetupIntentsConfirmPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/setup_intents/seti_xxxxxxxxxxxxx/confirm'
        );
        $result = $this->client->v1->setupIntents->confirm(
            'seti_xxxxxxxxxxxxx',
            ['payment_method' => 'pm_card_visa']
        );
        self::assertInstanceOf(SetupIntent::class, $result);
    }

    public function testSetupIntentsGet()
    {
        $this->expectsRequest('get', '/v1/setup_intents');
        $result = $this->client->v1->setupIntents->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(SetupIntent::class, $result->data[0]);
    }

    public function testSetupIntentsGet2()
    {
        $this->expectsRequest('get', '/v1/setup_intents/seti_xxxxxxxxxxxxx');
        $result = $this->client->v1->setupIntents->retrieve(
            'seti_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(SetupIntent::class, $result);
    }

    public function testSetupIntentsPost()
    {
        $this->expectsRequest('post', '/v1/setup_intents');
        $result = $this->client->v1->setupIntents->create([
            'allowed_payment_method_types' => ['card'],
        ]);
        self::assertInstanceOf(SetupIntent::class, $result);
    }

    public function testSetupIntentsPost2()
    {
        $this->expectsRequest('post', '/v1/setup_intents/seti_xxxxxxxxxxxxx');
        $result = $this->client->v1->setupIntents->update(
            'seti_xxxxxxxxxxxxx',
            ['metadata' => ['user_id' => '3435453']]
        );
        self::assertInstanceOf(SetupIntent::class, $result);
    }

    public function testSetupIntentsVerifyMicrodepositsPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/setup_intents/seti_xxxxxxxxxxxxx/verify_microdeposits'
        );
        $result = $this->client->v1->setupIntents->verifyMicrodeposits(
            'seti_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(SetupIntent::class, $result);
    }

    public function testSetupIntentsVerifyMicrodepositsPost2()
    {
        $this->expectsRequest(
            'post',
            '/v1/setup_intents/seti_xxxxxxxxxxxxx/verify_microdeposits'
        );
        $result = $this->client->v1->setupIntents->verifyMicrodeposits(
            'seti_xxxxxxxxxxxxx',
            ['amounts' => [32, 45]]
        );
        self::assertInstanceOf(SetupIntent::class, $result);
    }

    public function testShippingRatesGet()
    {
        $this->expectsRequest('get', '/v1/shipping_rates');
        $result = $this->client->v1->shippingRates->all([]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(ShippingRate::class, $result->data[0]);
    }

    public function testShippingRatesGet2()
    {
        $this->expectsRequest('get', '/v1/shipping_rates');
        $result = $this->client->v1->shippingRates->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(ShippingRate::class, $result->data[0]);
    }

    public function testShippingRatesGet3()
    {
        $this->expectsRequest('get', '/v1/shipping_rates/shr_xxxxxxxxxxxxx');
        $result = $this->client->v1->shippingRates->retrieve(
            'shr_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(ShippingRate::class, $result);
    }

    public function testShippingRatesPost()
    {
        $this->expectsRequest('post', '/v1/shipping_rates');
        $result = $this->client->v1->shippingRates->create([
            'display_name' => 'Sample Shipper',
            'fixed_amount' => [
                'currency' => 'usd',
                'amount' => 400,
            ],
            'type' => 'fixed_amount',
        ]);
        self::assertInstanceOf(ShippingRate::class, $result);
    }

    public function testShippingRatesPost2()
    {
        $this->expectsRequest('post', '/v1/shipping_rates');
        $result = $this->client->v1->shippingRates->create([
            'display_name' => 'Ground shipping',
            'type' => 'fixed_amount',
            'fixed_amount' => [
                'amount' => 500,
                'currency' => 'usd',
            ],
        ]);
        self::assertInstanceOf(ShippingRate::class, $result);
    }

    public function testShippingRatesPost3()
    {
        $this->expectsRequest('post', '/v1/shipping_rates/shr_xxxxxxxxxxxxx');
        $result = $this->client->v1->shippingRates->update(
            'shr_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(ShippingRate::class, $result);
    }

    public function testSigmaScheduledQueryRunsGet()
    {
        $this->expectsRequest('get', '/v1/sigma/scheduled_query_runs');
        $result = $this->client->v1->sigma->scheduledQueryRuns->all([
            'limit' => 3,
        ]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Sigma\ScheduledQueryRun::class, $result->data[0]);
    }

    public function testSigmaScheduledQueryRunsGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/sigma/scheduled_query_runs/sqr_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->sigma->scheduledQueryRuns->retrieve(
            'sqr_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Sigma\ScheduledQueryRun::class, $result);
    }

    public function testSourcesGet()
    {
        $this->expectsRequest('get', '/v1/sources/src_xxxxxxxxxxxxx');
        $result = $this->client->v1->sources->retrieve('src_xxxxxxxxxxxxx', []);
        self::assertInstanceOf(Source::class, $result);
    }

    public function testSourcesGet2()
    {
        $this->expectsRequest('get', '/v1/sources/src_xxxxxxxxxxxxx');
        $result = $this->client->v1->sources->retrieve('src_xxxxxxxxxxxxx', []);
        self::assertInstanceOf(Source::class, $result);
    }

    public function testSourcesPost()
    {
        $this->expectsRequest('post', '/v1/sources/src_xxxxxxxxxxxxx');
        $result = $this->client->v1->sources->update(
            'src_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(Source::class, $result);
    }

    public function testSubscriptionItemsDelete()
    {
        $this->expectsRequest(
            'delete',
            '/v1/subscription_items/si_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->subscriptionItems->delete(
            'si_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(SubscriptionItem::class, $result);
    }

    public function testSubscriptionItemsGet()
    {
        $this->expectsRequest('get', '/v1/subscription_items');
        $result = $this->client->v1->subscriptionItems->all([
            'subscription' => 'sub_xxxxxxxxxxxxx',
        ]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(SubscriptionItem::class, $result->data[0]);
    }

    public function testSubscriptionItemsGet2()
    {
        $this->expectsRequest('get', '/v1/subscription_items/si_xxxxxxxxxxxxx');
        $result = $this->client->v1->subscriptionItems->retrieve(
            'si_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(SubscriptionItem::class, $result);
    }

    public function testSubscriptionItemsPost()
    {
        $this->expectsRequest('post', '/v1/subscription_items');
        $result = $this->client->v1->subscriptionItems->create([
            'subscription' => 'sub_xxxxxxxxxxxxx',
            'price' => 'price_xxxxxxxxxxxxx',
            'quantity' => 2,
        ]);
        self::assertInstanceOf(SubscriptionItem::class, $result);
    }

    public function testSubscriptionItemsPost2()
    {
        $this->expectsRequest(
            'post',
            '/v1/subscription_items/si_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->subscriptionItems->update(
            'si_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(SubscriptionItem::class, $result);
    }

    public function testSubscriptionSchedulesCancelPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/subscription_schedules/sub_sched_xxxxxxxxxxxxx/cancel'
        );
        $result = $this->client->v1->subscriptionSchedules->cancel(
            'sub_sched_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(SubscriptionSchedule::class, $result);
    }

    public function testSubscriptionSchedulesGet()
    {
        $this->expectsRequest('get', '/v1/subscription_schedules');
        $result = $this->client->v1->subscriptionSchedules->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(SubscriptionSchedule::class, $result->data[0]);
    }

    public function testSubscriptionSchedulesGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/subscription_schedules/sub_sched_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->subscriptionSchedules->retrieve(
            'sub_sched_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(SubscriptionSchedule::class, $result);
    }

    public function testSubscriptionSchedulesPost()
    {
        $this->expectsRequest('post', '/v1/subscription_schedules');
        $result = $this->client->v1->subscriptionSchedules->create([
            'customer' => 'cus_xxxxxxxxxxxxx',
            'start_date' => 1676070661,
            'end_behavior' => 'release',
            'phases' => [
                [
                    'items' => [
                        [
                            'price' => 'price_xxxxxxxxxxxxx',
                            'quantity' => 1,
                        ],
                    ],
                ],
            ],
        ]);
        self::assertInstanceOf(SubscriptionSchedule::class, $result);
    }

    public function testSubscriptionSchedulesPost2()
    {
        $this->expectsRequest(
            'post',
            '/v1/subscription_schedules/sub_sched_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->subscriptionSchedules->update(
            'sub_sched_xxxxxxxxxxxxx',
            ['end_behavior' => 'release']
        );
        self::assertInstanceOf(SubscriptionSchedule::class, $result);
    }

    public function testSubscriptionSchedulesReleasePost()
    {
        $this->expectsRequest(
            'post',
            '/v1/subscription_schedules/sub_sched_xxxxxxxxxxxxx/release'
        );
        $result = $this->client->v1->subscriptionSchedules->release(
            'sub_sched_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(SubscriptionSchedule::class, $result);
    }

    public function testSubscriptionsDelete()
    {
        $this->expectsRequest('delete', '/v1/subscriptions/sub_xxxxxxxxxxxxx');
        $result = $this->client->v1->subscriptions->cancel(
            'sub_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Subscription::class, $result);
    }

    public function testSubscriptionsDiscountDelete()
    {
        $this->expectsRequest('delete', '/v1/subscriptions/sub_xyz/discount');
        $result = $this->client->v1->subscriptions->deleteDiscount(
            'sub_xyz',
            []
        );
        self::assertInstanceOf(Discount::class, $result);
    }

    public function testSubscriptionsGet()
    {
        $this->expectsRequest('get', '/v1/subscriptions');
        $result = $this->client->v1->subscriptions->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Subscription::class, $result->data[0]);
    }

    public function testSubscriptionsGet2()
    {
        $this->expectsRequest('get', '/v1/subscriptions/sub_xxxxxxxxxxxxx');
        $result = $this->client->v1->subscriptions->retrieve(
            'sub_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Subscription::class, $result);
    }

    public function testSubscriptionsPost()
    {
        $this->expectsRequest('post', '/v1/subscriptions');
        $result = $this->client->v1->subscriptions->create([
            'customer' => 'cus_xxxxxxxxxxxxx',
            'items' => [['price' => 'price_xxxxxxxxxxxxx']],
        ]);
        self::assertInstanceOf(Subscription::class, $result);
    }

    public function testSubscriptionsPost2()
    {
        $this->expectsRequest('post', '/v1/subscriptions/sub_xxxxxxxxxxxxx');
        $result = $this->client->v1->subscriptions->update(
            'sub_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(Subscription::class, $result);
    }

    public function testSubscriptionsSearchGet()
    {
        $this->expectsRequest('get', '/v1/subscriptions/search');
        $result = $this->client->v1->subscriptions->search([
            'query' => 'status:\'active\' AND metadata[\'order_id\']:\'6735\'',
        ]);
        self::assertInstanceOf(SearchResult::class, $result);
        self::assertInstanceOf(Subscription::class, $result->data[0]);
    }

    public function testTaxCalculationsLineItemsGet()
    {
        $this->expectsRequest('get', '/v1/tax/calculations/xxx/line_items');
        $result = $this->client->v1->tax->calculations->allLineItems('xxx', []);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Tax\CalculationLineItem::class, $result->data[0]);
    }

    public function testTaxCalculationsPost()
    {
        $this->expectsRequest('post', '/v1/tax/calculations');
        $result = $this->client->v1->tax->calculations->create([
            'currency' => 'usd',
            'line_items' => [
                [
                    'amount' => 1000,
                    'reference' => 'L1',
                ],
            ],
            'customer_details' => [
                'address' => [
                    'line1' => '354 Oyster Point Blvd',
                    'city' => 'South San Francisco',
                    'state' => 'CA',
                    'postal_code' => '94080',
                    'country' => 'US',
                ],
                'address_source' => 'shipping',
            ],
        ]);
        self::assertInstanceOf(Tax\Calculation::class, $result);
    }

    public function testTaxCodesGet()
    {
        $this->expectsRequest('get', '/v1/tax_codes');
        $result = $this->client->v1->taxCodes->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(TaxCode::class, $result->data[0]);
    }

    public function testTaxCodesGet2()
    {
        $this->expectsRequest('get', '/v1/tax_codes/txcd_xxxxxxxxxxxxx');
        $result = $this->client->v1->taxCodes->retrieve(
            'txcd_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(TaxCode::class, $result);
    }

    public function testTaxIdsDelete()
    {
        $this->expectsRequest('delete', '/v1/tax_ids/taxid_123');
        $result = $this->client->v1->taxIds->delete('taxid_123', []);
        self::assertInstanceOf(TaxId::class, $result);
    }

    public function testTaxIdsGet()
    {
        $this->expectsRequest('get', '/v1/tax_ids');
        $result = $this->client->v1->taxIds->all([]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(TaxId::class, $result->data[0]);
    }

    public function testTaxIdsGet2()
    {
        $this->expectsRequest('get', '/v1/tax_ids/taxid_123');
        $result = $this->client->v1->taxIds->retrieve('taxid_123', []);
        self::assertInstanceOf(TaxId::class, $result);
    }

    public function testTaxIdsPost()
    {
        $this->expectsRequest('post', '/v1/tax_ids');
        $result = $this->client->v1->taxIds->create([
            'type' => 'eu_vat',
            'value' => '123',
        ]);
        self::assertInstanceOf(TaxId::class, $result);
    }

    public function testTaxRatesGet()
    {
        $this->expectsRequest('get', '/v1/tax_rates');
        $result = $this->client->v1->taxRates->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(TaxRate::class, $result->data[0]);
    }

    public function testTaxRatesGet2()
    {
        $this->expectsRequest('get', '/v1/tax_rates/txr_xxxxxxxxxxxxx');
        $result = $this->client->v1->taxRates->retrieve(
            'txr_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(TaxRate::class, $result);
    }

    public function testTaxRatesPost()
    {
        $this->expectsRequest('post', '/v1/tax_rates');
        $result = $this->client->v1->taxRates->create([
            'display_name' => 'VAT',
            'description' => 'VAT Germany',
            'jurisdiction' => 'DE',
            'percentage' => 16,
            'inclusive' => false,
        ]);
        self::assertInstanceOf(TaxRate::class, $result);
    }

    public function testTaxRatesPost2()
    {
        $this->expectsRequest('post', '/v1/tax_rates/txr_xxxxxxxxxxxxx');
        $result = $this->client->v1->taxRates->update(
            'txr_xxxxxxxxxxxxx',
            ['active' => false]
        );
        self::assertInstanceOf(TaxRate::class, $result);
    }

    public function testTaxRegistrationsGet()
    {
        $this->expectsRequest('get', '/v1/tax/registrations');
        $result = $this->client->v1->tax->registrations->all([
            'status' => 'all',
        ]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Tax\Registration::class, $result->data[0]);
    }

    public function testTaxRegistrationsPost()
    {
        $this->expectsRequest('post', '/v1/tax/registrations');
        $result = $this->client->v1->tax->registrations->create([
            'country' => 'IE',
            'country_options' => ['ie' => ['type' => 'oss_union']],
            'active_from' => 'now',
        ]);
        self::assertInstanceOf(Tax\Registration::class, $result);
    }

    public function testTaxRegistrationsPost2()
    {
        $this->expectsRequest(
            'post',
            '/v1/tax/registrations/taxreg_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->tax->registrations->update(
            'taxreg_xxxxxxxxxxxxx',
            ['expires_at' => 'now']
        );
        self::assertInstanceOf(Tax\Registration::class, $result);
    }

    public function testTaxSettingsGet()
    {
        $this->expectsRequest('get', '/v1/tax/settings');
        $result = $this->client->v1->tax->settings->retrieve([]);
        self::assertInstanceOf(Tax\Settings::class, $result);
    }

    public function testTaxSettingsPost()
    {
        $this->expectsRequest('post', '/v1/tax/settings');
        $result = $this->client->v1->tax->settings->update([
            'defaults' => ['tax_code' => 'txcd_10000000'],
        ]);
        self::assertInstanceOf(Tax\Settings::class, $result);
    }

    public function testTaxTransactionsCreateFromCalculationPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/tax/transactions/create_from_calculation'
        );
        $result = $this->client->v1->tax->transactions->createFromCalculation([
            'calculation' => 'xxx',
            'reference' => 'yyy',
        ]);
        self::assertInstanceOf(Tax\Transaction::class, $result);
    }

    public function testTerminalConfigurationsDelete()
    {
        $this->expectsRequest('delete', '/v1/terminal/configurations/uc_123');
        $result = $this->client->v1->terminal->configurations->delete(
            'uc_123',
            []
        );
        self::assertInstanceOf(Terminal\Configuration::class, $result);
    }

    public function testTerminalConfigurationsDelete2()
    {
        $this->expectsRequest(
            'delete',
            '/v1/terminal/configurations/tmc_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->terminal->configurations->delete(
            'tmc_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Terminal\Configuration::class, $result);
    }

    public function testTerminalConfigurationsGet()
    {
        $this->expectsRequest('get', '/v1/terminal/configurations');
        $result = $this->client->v1->terminal->configurations->all([]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Terminal\Configuration::class, $result->data[0]);
    }

    public function testTerminalConfigurationsGet2()
    {
        $this->expectsRequest('get', '/v1/terminal/configurations/uc_123');
        $result = $this->client->v1->terminal->configurations->retrieve(
            'uc_123',
            []
        );
        self::assertInstanceOf(Terminal\Configuration::class, $result);
    }

    public function testTerminalConfigurationsGet3()
    {
        $this->expectsRequest('get', '/v1/terminal/configurations');
        $result = $this->client->v1->terminal->configurations->all([
            'limit' => 3,
        ]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Terminal\Configuration::class, $result->data[0]);
    }

    public function testTerminalConfigurationsGet4()
    {
        $this->expectsRequest(
            'get',
            '/v1/terminal/configurations/tmc_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->terminal->configurations->retrieve(
            'tmc_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Terminal\Configuration::class, $result);
    }

    public function testTerminalConfigurationsPost2()
    {
        $this->expectsRequest('post', '/v1/terminal/configurations/uc_123');
        $result = $this->client->v1->terminal->configurations->update(
            'uc_123',
            ['tipping' => ['usd' => ['fixed_amounts' => [10]]]]
        );
        self::assertInstanceOf(Terminal\Configuration::class, $result);
    }

    public function testTerminalConfigurationsPost4()
    {
        $this->expectsRequest(
            'post',
            '/v1/terminal/configurations/tmc_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->terminal->configurations->update(
            'tmc_xxxxxxxxxxxxx',
            ['bbpos_wisepos_e' => ['splashscreen' => 'file_xxxxxxxxxxxxx']]
        );
        self::assertInstanceOf(Terminal\Configuration::class, $result);
    }

    public function testTerminalConnectionTokensPost()
    {
        $this->expectsRequest('post', '/v1/terminal/connection_tokens');
        $result = $this->client->v1->terminal->connectionTokens->create([]);
        self::assertInstanceOf(Terminal\ConnectionToken::class, $result);
    }

    public function testTerminalLocationsDelete()
    {
        $this->expectsRequest(
            'delete',
            '/v1/terminal/locations/tml_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->terminal->locations->delete(
            'tml_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Terminal\Location::class, $result);
    }

    public function testTerminalLocationsGet()
    {
        $this->expectsRequest('get', '/v1/terminal/locations');
        $result = $this->client->v1->terminal->locations->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Terminal\Location::class, $result->data[0]);
    }

    public function testTerminalLocationsGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/terminal/locations/tml_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->terminal->locations->retrieve(
            'tml_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Terminal\Location::class, $result);
    }

    public function testTerminalLocationsPost()
    {
        $this->expectsRequest('post', '/v1/terminal/locations');
        $result = $this->client->v1->terminal->locations->create([
            'display_name' => 'My First Store',
            'address' => [
                'line1' => '1234 Main Street',
                'city' => 'San Francisco',
                'postal_code' => '94111',
                'state' => 'CA',
                'country' => 'US',
            ],
        ]);
        self::assertInstanceOf(Terminal\Location::class, $result);
    }

    public function testTerminalLocationsPost2()
    {
        $this->expectsRequest(
            'post',
            '/v1/terminal/locations/tml_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->terminal->locations->update(
            'tml_xxxxxxxxxxxxx',
            ['display_name' => 'My First Store']
        );
        self::assertInstanceOf(Terminal\Location::class, $result);
    }

    public function testTerminalReadersCancelActionPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/terminal/readers/tmr_xxxxxxxxxxxxx/cancel_action'
        );
        $result = $this->client->v1->terminal->readers->cancelAction(
            'tmr_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Terminal\Reader::class, $result);
    }

    public function testTerminalReadersDelete()
    {
        $this->expectsRequest(
            'delete',
            '/v1/terminal/readers/tmr_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->terminal->readers->delete(
            'tmr_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Terminal\Reader::class, $result);
    }

    public function testTerminalReadersGet()
    {
        $this->expectsRequest('get', '/v1/terminal/readers');
        $result = $this->client->v1->terminal->readers->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Terminal\Reader::class, $result->data[0]);
    }

    public function testTerminalReadersGet2()
    {
        $this->expectsRequest('get', '/v1/terminal/readers/tmr_xxxxxxxxxxxxx');
        $result = $this->client->v1->terminal->readers->retrieve(
            'tmr_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Terminal\Reader::class, $result);
    }

    public function testTerminalReadersPost()
    {
        $this->expectsRequest('post', '/v1/terminal/readers');
        $result = $this->client->v1->terminal->readers->create([
            'registration_code' => 'puppies-plug-could',
            'label' => 'Blue Rabbit',
            'location' => 'tml_1234',
        ]);
        self::assertInstanceOf(Terminal\Reader::class, $result);
    }

    public function testTerminalReadersPost2()
    {
        $this->expectsRequest('post', '/v1/terminal/readers/tmr_xxxxxxxxxxxxx');
        $result = $this->client->v1->terminal->readers->update(
            'tmr_xxxxxxxxxxxxx',
            ['label' => 'Blue Rabbit']
        );
        self::assertInstanceOf(Terminal\Reader::class, $result);
    }

    public function testTerminalReadersProcessPaymentIntentPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/terminal/readers/tmr_xxxxxxxxxxxxx/process_payment_intent'
        );
        $result = $this->client->v1->terminal->readers->processPaymentIntent(
            'tmr_xxxxxxxxxxxxx',
            ['payment_intent' => 'pi_xxxxxxxxxxxxx']
        );
        self::assertInstanceOf(Terminal\Reader::class, $result);
    }

    public function testTerminalReadersProcessSetupIntentPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/terminal/readers/tmr_xxxxxxxxxxxxx/process_setup_intent'
        );
        $result = $this->client->v1->terminal->readers->processSetupIntent(
            'tmr_xxxxxxxxxxxxx',
            [
                'setup_intent' => 'seti_xxxxxxxxxxxxx',
                'allow_redisplay' => 'always',
            ]
        );
        self::assertInstanceOf(Terminal\Reader::class, $result);
    }

    public function testTestHelpersCustomersFundCashBalancePost()
    {
        $this->expectsRequest(
            'post',
            '/v1/test_helpers/customers/cus_123/fund_cash_balance'
        );
        $result = $this->client->v1->testHelpers->customers->fundCashBalance(
            'cus_123',
            [
                'amount' => 30,
                'currency' => 'eur',
            ]
        );
        self::assertInstanceOf(CustomerCashBalanceTransaction::class, $result);
    }

    public function testTestHelpersIssuingAuthorizationsCapturePost()
    {
        $this->expectsRequest(
            'post',
            '/v1/test_helpers/issuing/authorizations/example_authorization/capture'
        );
        $result = $this->client->v1->testHelpers->issuing->authorizations->capture(
            'example_authorization',
            [
                'capture_amount' => 100,
                'close_authorization' => true,
                'purchase_details' => [
                    'flight' => [
                        'departure_at' => 1633651200,
                        'passenger_name' => 'John Doe',
                        'refundable' => true,
                        'segments' => [
                            [
                                'arrival_airport_code' => 'SFO',
                                'carrier' => 'Delta',
                                'departure_airport_code' => 'LAX',
                                'flight_number' => 'DL100',
                                'service_class' => 'Economy',
                                'stopover_allowed' => true,
                            ],
                        ],
                        'travel_agency' => 'Orbitz',
                    ],
                    'fuel' => [
                        'type' => 'diesel',
                        'unit' => 'liter',
                        'unit_cost_decimal' => '3.5',
                        'quantity_decimal' => '10',
                    ],
                    'lodging' => [
                        'check_in_at' => 1633651200,
                        'nights' => 2,
                    ],
                    'receipt' => [
                        [
                            'description' => 'Room charge',
                            'quantity' => '1',
                            'total' => 200,
                            'unit_cost' => 200,
                        ],
                    ],
                    'reference' => 'foo',
                ],
            ]
        );
        self::assertInstanceOf(Issuing\Authorization::class, $result);
    }

    public function testTestHelpersIssuingAuthorizationsExpirePost()
    {
        $this->expectsRequest(
            'post',
            '/v1/test_helpers/issuing/authorizations/example_authorization/expire'
        );
        $result = $this->client->v1->testHelpers->issuing->authorizations->expire(
            'example_authorization',
            []
        );
        self::assertInstanceOf(Issuing\Authorization::class, $result);
    }

    public function testTestHelpersIssuingAuthorizationsIncrementPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/test_helpers/issuing/authorizations/example_authorization/increment'
        );
        $result = $this->client->v1->testHelpers->issuing->authorizations->increment(
            'example_authorization',
            [
                'increment_amount' => 50,
                'is_amount_controllable' => true,
            ]
        );
        self::assertInstanceOf(Issuing\Authorization::class, $result);
    }

    public function testTestHelpersIssuingAuthorizationsPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/test_helpers/issuing/authorizations'
        );
        $result = $this->client->v1->testHelpers->issuing->authorizations->create([
            'amount' => 100,
            'amount_details' => [
                'atm_fee' => 10,
                'cashback_amount' => 5,
            ],
            'authorization_method' => 'chip',
            'card' => 'foo',
            'currency' => 'usd',
            'is_amount_controllable' => true,
            'merchant_data' => [
                'category' => 'ac_refrigeration_repair',
                'city' => 'foo',
                'country' => 'bar',
                'name' => 'foo',
                'network_id' => 'bar',
                'postal_code' => 'foo',
                'state' => 'bar',
                'terminal_id' => 'foo',
            ],
            'network_data' => ['acquiring_institution_id' => 'foo'],
            'verification_data' => [
                'address_line1_check' => 'mismatch',
                'address_postal_code_check' => 'match',
                'cvc_check' => 'match',
                'expiry_check' => 'mismatch',
            ],
            'wallet' => 'apple_pay',
        ]);
        self::assertInstanceOf(Issuing\Authorization::class, $result);
    }

    public function testTestHelpersIssuingAuthorizationsReversePost()
    {
        $this->expectsRequest(
            'post',
            '/v1/test_helpers/issuing/authorizations/example_authorization/reverse'
        );
        $result = $this->client->v1->testHelpers->issuing->authorizations->reverse(
            'example_authorization',
            ['reverse_amount' => 20]
        );
        self::assertInstanceOf(Issuing\Authorization::class, $result);
    }

    public function testTestHelpersIssuingCardsShippingDeliverPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/test_helpers/issuing/cards/card_123/shipping/deliver'
        );
        $result = $this->client->v1->testHelpers->issuing->cards->deliverCard(
            'card_123',
            []
        );
        self::assertInstanceOf(Issuing\Card::class, $result);
    }

    public function testTestHelpersIssuingCardsShippingFailPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/test_helpers/issuing/cards/card_123/shipping/fail'
        );
        $result = $this->client->v1->testHelpers->issuing->cards->failCard(
            'card_123',
            []
        );
        self::assertInstanceOf(Issuing\Card::class, $result);
    }

    public function testTestHelpersIssuingCardsShippingReturnPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/test_helpers/issuing/cards/card_123/shipping/return'
        );
        $result = $this->client->v1->testHelpers->issuing->cards->returnCard(
            'card_123',
            []
        );
        self::assertInstanceOf(Issuing\Card::class, $result);
    }

    public function testTestHelpersIssuingCardsShippingShipPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/test_helpers/issuing/cards/card_123/shipping/ship'
        );
        $result = $this->client->v1->testHelpers->issuing->cards->shipCard(
            'card_123',
            []
        );
        self::assertInstanceOf(Issuing\Card::class, $result);
    }

    public function testTestHelpersIssuingPersonalizationDesignsActivatePost()
    {
        $this->expectsRequest(
            'post',
            '/v1/test_helpers/issuing/personalization_designs/pd_xyz/activate'
        );
        $result = $this->client->v1->testHelpers->issuing->personalizationDesigns->activate(
            'pd_xyz',
            []
        );
        self::assertInstanceOf(Issuing\PersonalizationDesign::class, $result);
    }

    public function testTestHelpersIssuingPersonalizationDesignsDeactivatePost()
    {
        $this->expectsRequest(
            'post',
            '/v1/test_helpers/issuing/personalization_designs/pd_xyz/deactivate'
        );
        $result = $this->client->v1->testHelpers->issuing->personalizationDesigns->deactivate(
            'pd_xyz',
            []
        );
        self::assertInstanceOf(Issuing\PersonalizationDesign::class, $result);
    }

    public function testTestHelpersIssuingPersonalizationDesignsRejectPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/test_helpers/issuing/personalization_designs/pd_xyz/reject'
        );
        $result = $this->client->v1->testHelpers->issuing->personalizationDesigns->reject(
            'pd_xyz',
            ['rejection_reasons' => ['card_logo' => ['geographic_location']]]
        );
        self::assertInstanceOf(Issuing\PersonalizationDesign::class, $result);
    }

    public function testTestHelpersIssuingTransactionsCreateForceCapturePost()
    {
        $this->expectsRequest(
            'post',
            '/v1/test_helpers/issuing/transactions/create_force_capture'
        );
        $result = $this->client->v1->testHelpers->issuing->transactions->createForceCapture([
            'amount' => 100,
            'card' => 'foo',
            'currency' => 'usd',
            'merchant_data' => [
                'category' => 'ac_refrigeration_repair',
                'city' => 'foo',
                'country' => 'US',
                'name' => 'foo',
                'network_id' => 'bar',
                'postal_code' => '10001',
                'state' => 'NY',
                'terminal_id' => 'foo',
            ],
            'purchase_details' => [
                'flight' => [
                    'departure_at' => 1633651200,
                    'passenger_name' => 'John Doe',
                    'refundable' => true,
                    'segments' => [
                        [
                            'arrival_airport_code' => 'SFO',
                            'carrier' => 'Delta',
                            'departure_airport_code' => 'LAX',
                            'flight_number' => 'DL100',
                            'service_class' => 'Economy',
                            'stopover_allowed' => true,
                        ],
                    ],
                    'travel_agency' => 'Orbitz',
                ],
                'fuel' => [
                    'type' => 'diesel',
                    'unit' => 'liter',
                    'unit_cost_decimal' => '3.5',
                    'quantity_decimal' => '10',
                ],
                'lodging' => [
                    'check_in_at' => 1533651200,
                    'nights' => 2,
                ],
                'receipt' => [
                    [
                        'description' => 'Room charge',
                        'quantity' => '1',
                        'total' => 200,
                        'unit_cost' => 200,
                    ],
                ],
                'reference' => 'foo',
            ],
        ]);
        self::assertInstanceOf(Issuing\Transaction::class, $result);
    }

    public function testTestHelpersIssuingTransactionsCreateUnlinkedRefundPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/test_helpers/issuing/transactions/create_unlinked_refund'
        );
        $result = $this->client->v1->testHelpers->issuing->transactions->createUnlinkedRefund([
            'amount' => 100,
            'card' => 'foo',
            'currency' => 'usd',
            'merchant_data' => [
                'category' => 'ac_refrigeration_repair',
                'city' => 'foo',
                'country' => 'bar',
                'name' => 'foo',
                'network_id' => 'bar',
                'postal_code' => 'foo',
                'state' => 'bar',
                'terminal_id' => 'foo',
            ],
            'purchase_details' => [
                'flight' => [
                    'departure_at' => 1533651200,
                    'passenger_name' => 'John Doe',
                    'refundable' => true,
                    'segments' => [
                        [
                            'arrival_airport_code' => 'SFO',
                            'carrier' => 'Delta',
                            'departure_airport_code' => 'LAX',
                            'flight_number' => 'DL100',
                            'service_class' => 'Economy',
                            'stopover_allowed' => true,
                        ],
                    ],
                    'travel_agency' => 'Orbitz',
                ],
                'fuel' => [
                    'type' => 'diesel',
                    'unit' => 'liter',
                    'unit_cost_decimal' => '3.5',
                    'quantity_decimal' => '10',
                ],
                'lodging' => [
                    'check_in_at' => 1533651200,
                    'nights' => 2,
                ],
                'receipt' => [
                    [
                        'description' => 'Room charge',
                        'quantity' => '1',
                        'total' => 200,
                        'unit_cost' => 200,
                    ],
                ],
                'reference' => 'foo',
            ],
        ]);
        self::assertInstanceOf(Issuing\Transaction::class, $result);
    }

    public function testTestHelpersIssuingTransactionsRefundPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/test_helpers/issuing/transactions/example_transaction/refund'
        );
        $result = $this->client->v1->testHelpers->issuing->transactions->refund(
            'example_transaction',
            ['refund_amount' => 50]
        );
        self::assertInstanceOf(Issuing\Transaction::class, $result);
    }

    public function testTestHelpersRefundsExpirePost()
    {
        $this->expectsRequest('post', '/v1/test_helpers/refunds/re_123/expire');
        $result = $this->client->v1->testHelpers->refunds->expire('re_123', []);
        self::assertInstanceOf(Refund::class, $result);
    }

    public function testTestHelpersTestClocksAdvancePost()
    {
        $this->expectsRequest(
            'post',
            '/v1/test_helpers/test_clocks/clock_xyz/advance'
        );
        $result = $this->client->v1->testHelpers->testClocks->advance(
            'clock_xyz',
            ['frozen_time' => 142]
        );
        self::assertInstanceOf(TestHelpers\TestClock::class, $result);
    }

    public function testTestHelpersTestClocksAdvancePost2()
    {
        $this->expectsRequest(
            'post',
            '/v1/test_helpers/test_clocks/clock_xxxxxxxxxxxxx/advance'
        );
        $result = $this->client->v1->testHelpers->testClocks->advance(
            'clock_xxxxxxxxxxxxx',
            ['frozen_time' => 1675552261]
        );
        self::assertInstanceOf(TestHelpers\TestClock::class, $result);
    }

    public function testTestHelpersTestClocksDelete()
    {
        $this->expectsRequest(
            'delete',
            '/v1/test_helpers/test_clocks/clock_xyz'
        );
        $result = $this->client->v1->testHelpers->testClocks->delete(
            'clock_xyz',
            []
        );
        self::assertInstanceOf(TestHelpers\TestClock::class, $result);
    }

    public function testTestHelpersTestClocksDelete2()
    {
        $this->expectsRequest(
            'delete',
            '/v1/test_helpers/test_clocks/clock_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->testHelpers->testClocks->delete(
            'clock_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(TestHelpers\TestClock::class, $result);
    }

    public function testTestHelpersTestClocksGet()
    {
        $this->expectsRequest('get', '/v1/test_helpers/test_clocks');
        $result = $this->client->v1->testHelpers->testClocks->all([]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(TestHelpers\TestClock::class, $result->data[0]);
    }

    public function testTestHelpersTestClocksGet2()
    {
        $this->expectsRequest('get', '/v1/test_helpers/test_clocks/clock_xyz');
        $result = $this->client->v1->testHelpers->testClocks->retrieve(
            'clock_xyz',
            []
        );
        self::assertInstanceOf(TestHelpers\TestClock::class, $result);
    }

    public function testTestHelpersTestClocksGet3()
    {
        $this->expectsRequest('get', '/v1/test_helpers/test_clocks');
        $result = $this->client->v1->testHelpers->testClocks->all([
            'limit' => 3,
        ]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(TestHelpers\TestClock::class, $result->data[0]);
    }

    public function testTestHelpersTestClocksGet4()
    {
        $this->expectsRequest(
            'get',
            '/v1/test_helpers/test_clocks/clock_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->testHelpers->testClocks->retrieve(
            'clock_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(TestHelpers\TestClock::class, $result);
    }

    public function testTestHelpersTestClocksPost()
    {
        $this->expectsRequest('post', '/v1/test_helpers/test_clocks');
        $result = $this->client->v1->testHelpers->testClocks->create([
            'frozen_time' => 123,
            'name' => 'cogsworth',
        ]);
        self::assertInstanceOf(TestHelpers\TestClock::class, $result);
    }

    public function testTestHelpersTestClocksPost2()
    {
        $this->expectsRequest('post', '/v1/test_helpers/test_clocks');
        $result = $this->client->v1->testHelpers->testClocks->create([
            'frozen_time' => 1577836800,
        ]);
        self::assertInstanceOf(TestHelpers\TestClock::class, $result);
    }

    public function testTestHelpersTreasuryInboundTransfersFailPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/test_helpers/treasury/inbound_transfers/ibt_123/fail'
        );
        $result = $this->client->v1->testHelpers->treasury->inboundTransfers->fail(
            'ibt_123',
            ['failure_details' => ['code' => 'account_closed']]
        );
        self::assertInstanceOf(Treasury\InboundTransfer::class, $result);
    }

    public function testTestHelpersTreasuryInboundTransfersReturnPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/test_helpers/treasury/inbound_transfers/ibt_123/return'
        );
        $result = $this->client->v1->testHelpers->treasury->inboundTransfers->returnInboundTransfer(
            'ibt_123',
            []
        );
        self::assertInstanceOf(Treasury\InboundTransfer::class, $result);
    }

    public function testTestHelpersTreasuryInboundTransfersSucceedPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/test_helpers/treasury/inbound_transfers/ibt_123/succeed'
        );
        $result = $this->client->v1->testHelpers->treasury->inboundTransfers->succeed(
            'ibt_123',
            []
        );
        self::assertInstanceOf(Treasury\InboundTransfer::class, $result);
    }

    public function testTestHelpersTreasuryOutboundTransfersFailPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/test_helpers/treasury/outbound_transfers/obt_123/fail'
        );
        $result = $this->client->v1->testHelpers->treasury->outboundTransfers->fail(
            'obt_123',
            []
        );
        self::assertInstanceOf(Treasury\OutboundTransfer::class, $result);
    }

    public function testTestHelpersTreasuryOutboundTransfersPostPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/test_helpers/treasury/outbound_transfers/obt_123/post'
        );
        $result = $this->client->v1->testHelpers->treasury->outboundTransfers->post(
            'obt_123',
            []
        );
        self::assertInstanceOf(Treasury\OutboundTransfer::class, $result);
    }

    public function testTestHelpersTreasuryOutboundTransfersReturnPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/test_helpers/treasury/outbound_transfers/obt_123/return'
        );
        $result = $this->client->v1->testHelpers->treasury->outboundTransfers->returnOutboundTransfer(
            'obt_123',
            ['returned_details' => ['code' => 'account_closed']]
        );
        self::assertInstanceOf(Treasury\OutboundTransfer::class, $result);
    }

    public function testTestHelpersTreasuryReceivedCreditsPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/test_helpers/treasury/received_credits'
        );
        $result = $this->client->v1->testHelpers->treasury->receivedCredits->create([
            'financial_account' => 'fa_123',
            'network' => 'ach',
            'amount' => 1234,
            'currency' => 'usd',
        ]);
        self::assertInstanceOf(Treasury\ReceivedCredit::class, $result);
    }

    public function testTestHelpersTreasuryReceivedDebitsPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/test_helpers/treasury/received_debits'
        );
        $result = $this->client->v1->testHelpers->treasury->receivedDebits->create([
            'financial_account' => 'fa_123',
            'network' => 'ach',
            'amount' => 1234,
            'currency' => 'usd',
        ]);
        self::assertInstanceOf(Treasury\ReceivedDebit::class, $result);
    }

    public function testTokensGet()
    {
        $this->expectsRequest('get', '/v1/tokens/tok_xxxx');
        $result = $this->client->v1->tokens->retrieve('tok_xxxx', []);
        self::assertInstanceOf(Token::class, $result);
    }

    public function testTokensPost()
    {
        $this->expectsRequest('post', '/v1/tokens');
        $result = $this->client->v1->tokens->create([
            'card' => [
                'number' => '4242424242424242',
                'exp_month' => '5',
                'exp_year' => '2023',
                'cvc' => '314',
            ],
        ]);
        self::assertInstanceOf(Token::class, $result);
    }

    public function testTokensPost2()
    {
        $this->expectsRequest('post', '/v1/tokens');
        $result = $this->client->v1->tokens->create([
            'bank_account' => [
                'country' => 'US',
                'currency' => 'usd',
                'account_holder_name' => 'Jenny Rosen',
                'account_holder_type' => 'individual',
                'routing_number' => '110000000',
                'account_number' => '000123456789',
            ],
        ]);
        self::assertInstanceOf(Token::class, $result);
    }

    public function testTokensPost3()
    {
        $this->expectsRequest('post', '/v1/tokens');
        $result = $this->client->v1->tokens->create([
            'pii' => ['id_number' => '000000000'],
        ]);
        self::assertInstanceOf(Token::class, $result);
    }

    public function testTokensPost4()
    {
        $this->expectsRequest('post', '/v1/tokens');
        $result = $this->client->v1->tokens->create([
            'account' => [
                'individual' => [
                    'first_name' => 'Jane',
                    'last_name' => 'Doe',
                ],
                'tos_shown_and_accepted' => true,
            ],
        ]);
        self::assertInstanceOf(Token::class, $result);
    }

    public function testTokensPost5()
    {
        $this->expectsRequest('post', '/v1/tokens');
        $result = $this->client->v1->tokens->create([
            'person' => [
                'first_name' => 'Jane',
                'last_name' => 'Doe',
                'relationship' => ['owner' => true],
            ],
        ]);
        self::assertInstanceOf(Token::class, $result);
    }

    public function testTokensPost6()
    {
        $this->expectsRequest('post', '/v1/tokens');
        $result = $this->client->v1->tokens->create([
            'cvc_update' => ['cvc' => '123'],
        ]);
        self::assertInstanceOf(Token::class, $result);
    }

    public function testTopupsCancelPost()
    {
        $this->expectsRequest('post', '/v1/topups/tu_xxxxxxxxxxxxx/cancel');
        $result = $this->client->v1->topups->cancel('tu_xxxxxxxxxxxxx', []);
        self::assertInstanceOf(Topup::class, $result);
    }

    public function testTopupsGet()
    {
        $this->expectsRequest('get', '/v1/topups');
        $result = $this->client->v1->topups->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Topup::class, $result->data[0]);
    }

    public function testTopupsGet2()
    {
        $this->expectsRequest('get', '/v1/topups/tu_xxxxxxxxxxxxx');
        $result = $this->client->v1->topups->retrieve('tu_xxxxxxxxxxxxx', []);
        self::assertInstanceOf(Topup::class, $result);
    }

    public function testTopupsPost()
    {
        $this->expectsRequest('post', '/v1/topups');
        $result = $this->client->v1->topups->create([
            'amount' => 2000,
            'currency' => 'usd',
            'description' => 'Top-up for Jenny Rosen',
            'statement_descriptor' => 'Top-up',
        ]);
        self::assertInstanceOf(Topup::class, $result);
    }

    public function testTopupsPost2()
    {
        $this->expectsRequest('post', '/v1/topups/tu_xxxxxxxxxxxxx');
        $result = $this->client->v1->topups->update(
            'tu_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(Topup::class, $result);
    }

    public function testTransfersGet()
    {
        $this->expectsRequest('get', '/v1/transfers');
        $result = $this->client->v1->transfers->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Transfer::class, $result->data[0]);
    }

    public function testTransfersGet2()
    {
        $this->expectsRequest('get', '/v1/transfers/tr_xxxxxxxxxxxxx');
        $result = $this->client->v1->transfers->retrieve(
            'tr_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Transfer::class, $result);
    }

    public function testTransfersPost()
    {
        $this->expectsRequest('post', '/v1/transfers');
        $result = $this->client->v1->transfers->create([
            'amount' => 400,
            'currency' => 'usd',
            'destination' => 'acct_xxxxxxxxxxxxx',
            'transfer_group' => 'ORDER_95',
        ]);
        self::assertInstanceOf(Transfer::class, $result);
    }

    public function testTransfersPost2()
    {
        $this->expectsRequest('post', '/v1/transfers/tr_xxxxxxxxxxxxx');
        $result = $this->client->v1->transfers->update(
            'tr_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(Transfer::class, $result);
    }

    public function testTransfersReversalsGet()
    {
        $this->expectsRequest(
            'get',
            '/v1/transfers/tr_xxxxxxxxxxxxx/reversals'
        );
        $result = $this->client->v1->transfers->allReversals(
            'tr_xxxxxxxxxxxxx',
            ['limit' => 3]
        );
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(TransferReversal::class, $result->data[0]);
    }

    public function testTransfersReversalsGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/transfers/tr_xxxxxxxxxxxxx/reversals/trr_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->transfers->retrieveReversal(
            'tr_xxxxxxxxxxxxx',
            'trr_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(TransferReversal::class, $result);
    }

    public function testTransfersReversalsPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/transfers/tr_xxxxxxxxxxxxx/reversals'
        );
        $result = $this->client->v1->transfers->createReversal(
            'tr_xxxxxxxxxxxxx',
            ['amount' => 100]
        );
        self::assertInstanceOf(TransferReversal::class, $result);
    }

    public function testTransfersReversalsPost2()
    {
        $this->expectsRequest(
            'post',
            '/v1/transfers/tr_xxxxxxxxxxxxx/reversals/trr_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->transfers->updateReversal(
            'tr_xxxxxxxxxxxxx',
            'trr_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(TransferReversal::class, $result);
    }

    public function testTreasuryCreditReversalsGet()
    {
        $this->expectsRequest('get', '/v1/treasury/credit_reversals');
        $result = $this->client->v1->treasury->creditReversals->all([
            'financial_account' => 'fa_xxxxxxxxxxxxx',
            'limit' => 3,
        ]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Treasury\CreditReversal::class, $result->data[0]);
    }

    public function testTreasuryCreditReversalsGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/treasury/credit_reversals/credrev_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->treasury->creditReversals->retrieve(
            'credrev_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Treasury\CreditReversal::class, $result);
    }

    public function testTreasuryCreditReversalsPost()
    {
        $this->expectsRequest('post', '/v1/treasury/credit_reversals');
        $result = $this->client->v1->treasury->creditReversals->create([
            'received_credit' => 'rc_xxxxxxxxxxxxx',
        ]);
        self::assertInstanceOf(Treasury\CreditReversal::class, $result);
    }

    public function testTreasuryDebitReversalsGet()
    {
        $this->expectsRequest('get', '/v1/treasury/debit_reversals');
        $result = $this->client->v1->treasury->debitReversals->all([
            'financial_account' => 'fa_xxxxxxxxxxxxx',
            'limit' => 3,
        ]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Treasury\DebitReversal::class, $result->data[0]);
    }

    public function testTreasuryDebitReversalsGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/treasury/debit_reversals/debrev_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->treasury->debitReversals->retrieve(
            'debrev_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Treasury\DebitReversal::class, $result);
    }

    public function testTreasuryDebitReversalsPost()
    {
        $this->expectsRequest('post', '/v1/treasury/debit_reversals');
        $result = $this->client->v1->treasury->debitReversals->create([
            'received_debit' => 'rd_xxxxxxxxxxxxx',
        ]);
        self::assertInstanceOf(Treasury\DebitReversal::class, $result);
    }

    public function testTreasuryFinancialAccountsFeaturesGet()
    {
        $this->expectsRequest(
            'get',
            '/v1/treasury/financial_accounts/fa_xxxxxxxxxxxxx/features'
        );
        $result = $this->client->v1->treasury->financialAccounts->retrieveFeatures(
            'fa_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Treasury\FinancialAccountFeatures::class, $result);
    }

    public function testTreasuryFinancialAccountsGet()
    {
        $this->expectsRequest('get', '/v1/treasury/financial_accounts');
        $result = $this->client->v1->treasury->financialAccounts->all([
            'limit' => 3,
        ]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Treasury\FinancialAccount::class, $result->data[0]);
    }

    public function testTreasuryFinancialAccountsGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/treasury/financial_accounts/fa_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->treasury->financialAccounts->retrieve(
            'fa_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Treasury\FinancialAccount::class, $result);
    }

    public function testTreasuryFinancialAccountsPost()
    {
        $this->expectsRequest('post', '/v1/treasury/financial_accounts');
        $result = $this->client->v1->treasury->financialAccounts->create([
            'supported_currencies' => ['usd'],
            'features' => [],
        ]);
        self::assertInstanceOf(Treasury\FinancialAccount::class, $result);
    }

    public function testTreasuryFinancialAccountsPost2()
    {
        $this->expectsRequest(
            'post',
            '/v1/treasury/financial_accounts/fa_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->treasury->financialAccounts->update(
            'fa_xxxxxxxxxxxxx',
            ['metadata' => ['order_id' => '6735']]
        );
        self::assertInstanceOf(Treasury\FinancialAccount::class, $result);
    }

    public function testTreasuryInboundTransfersCancelPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/treasury/inbound_transfers/ibt_xxxxxxxxxxxxx/cancel'
        );
        $result = $this->client->v1->treasury->inboundTransfers->cancel(
            'ibt_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Treasury\InboundTransfer::class, $result);
    }

    public function testTreasuryInboundTransfersGet()
    {
        $this->expectsRequest('get', '/v1/treasury/inbound_transfers');
        $result = $this->client->v1->treasury->inboundTransfers->all([
            'financial_account' => 'fa_xxxxxxxxxxxxx',
            'limit' => 3,
        ]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Treasury\InboundTransfer::class, $result->data[0]);
    }

    public function testTreasuryInboundTransfersGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/treasury/inbound_transfers/ibt_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->treasury->inboundTransfers->retrieve(
            'ibt_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Treasury\InboundTransfer::class, $result);
    }

    public function testTreasuryInboundTransfersPost()
    {
        $this->expectsRequest('post', '/v1/treasury/inbound_transfers');
        $result = $this->client->v1->treasury->inboundTransfers->create([
            'financial_account' => 'fa_xxxxxxxxxxxxx',
            'amount' => 10000,
            'currency' => 'usd',
            'origin_payment_method' => 'pm_xxxxxxxxxxxxx',
            'description' => 'InboundTransfer from my bank account',
        ]);
        self::assertInstanceOf(Treasury\InboundTransfer::class, $result);
    }

    public function testTreasuryOutboundPaymentsCancelPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/treasury/outbound_payments/bot_xxxxxxxxxxxxx/cancel'
        );
        $result = $this->client->v1->treasury->outboundPayments->cancel(
            'bot_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Treasury\OutboundPayment::class, $result);
    }

    public function testTreasuryOutboundPaymentsGet()
    {
        $this->expectsRequest('get', '/v1/treasury/outbound_payments');
        $result = $this->client->v1->treasury->outboundPayments->all([
            'financial_account' => 'fa_xxxxxxxxxxxxx',
            'limit' => 3,
        ]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Treasury\OutboundPayment::class, $result->data[0]);
    }

    public function testTreasuryOutboundPaymentsGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/treasury/outbound_payments/bot_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->treasury->outboundPayments->retrieve(
            'bot_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Treasury\OutboundPayment::class, $result);
    }

    public function testTreasuryOutboundPaymentsPost()
    {
        $this->expectsRequest('post', '/v1/treasury/outbound_payments');
        $result = $this->client->v1->treasury->outboundPayments->create([
            'financial_account' => 'fa_xxxxxxxxxxxxx',
            'amount' => 10000,
            'currency' => 'usd',
            'customer' => 'cus_xxxxxxxxxxxxx',
            'destination_payment_method' => 'pm_xxxxxxxxxxxxx',
            'description' => 'OutboundPayment to a 3rd party',
        ]);
        self::assertInstanceOf(Treasury\OutboundPayment::class, $result);
    }

    public function testTreasuryOutboundTransfersCancelPost()
    {
        $this->expectsRequest(
            'post',
            '/v1/treasury/outbound_transfers/obt_xxxxxxxxxxxxx/cancel'
        );
        $result = $this->client->v1->treasury->outboundTransfers->cancel(
            'obt_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Treasury\OutboundTransfer::class, $result);
    }

    public function testTreasuryOutboundTransfersGet()
    {
        $this->expectsRequest('get', '/v1/treasury/outbound_transfers');
        $result = $this->client->v1->treasury->outboundTransfers->all([
            'financial_account' => 'fa_xxxxxxxxxxxxx',
            'limit' => 3,
        ]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Treasury\OutboundTransfer::class, $result->data[0]);
    }

    public function testTreasuryOutboundTransfersGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/treasury/outbound_transfers/obt_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->treasury->outboundTransfers->retrieve(
            'obt_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Treasury\OutboundTransfer::class, $result);
    }

    public function testTreasuryOutboundTransfersPost()
    {
        $this->expectsRequest('post', '/v1/treasury/outbound_transfers');
        $result = $this->client->v1->treasury->outboundTransfers->create([
            'financial_account' => 'fa_xxxxxxxxxxxxx',
            'destination_payment_method' => 'pm_xxxxxxxxxxxxx',
            'amount' => 500,
            'currency' => 'usd',
            'description' => 'OutboundTransfer to my external bank account',
        ]);
        self::assertInstanceOf(Treasury\OutboundTransfer::class, $result);
    }

    public function testTreasuryReceivedCreditsGet()
    {
        $this->expectsRequest('get', '/v1/treasury/received_credits');
        $result = $this->client->v1->treasury->receivedCredits->all([
            'financial_account' => 'fa_xxxxxxxxxxxxx',
            'limit' => 3,
        ]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Treasury\ReceivedCredit::class, $result->data[0]);
    }

    public function testTreasuryReceivedCreditsGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/treasury/received_credits/rc_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->treasury->receivedCredits->retrieve(
            'rc_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Treasury\ReceivedCredit::class, $result);
    }

    public function testTreasuryReceivedDebitsGet()
    {
        $this->expectsRequest('get', '/v1/treasury/received_debits');
        $result = $this->client->v1->treasury->receivedDebits->all([
            'financial_account' => 'fa_xxxxxxxxxxxxx',
            'limit' => 3,
        ]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Treasury\ReceivedDebit::class, $result->data[0]);
    }

    public function testTreasuryReceivedDebitsGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/treasury/received_debits/rd_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->treasury->receivedDebits->retrieve(
            'rd_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Treasury\ReceivedDebit::class, $result);
    }

    public function testTreasuryTransactionEntriesGet()
    {
        $this->expectsRequest('get', '/v1/treasury/transaction_entries');
        $result = $this->client->v1->treasury->transactionEntries->all([
            'financial_account' => 'fa_xxxxxxxxxxxxx',
            'limit' => 3,
        ]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Treasury\TransactionEntry::class, $result->data[0]);
    }

    public function testTreasuryTransactionEntriesGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/treasury/transaction_entries/trxne_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->treasury->transactionEntries->retrieve(
            'trxne_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Treasury\TransactionEntry::class, $result);
    }

    public function testTreasuryTransactionsGet()
    {
        $this->expectsRequest('get', '/v1/treasury/transactions');
        $result = $this->client->v1->treasury->transactions->all([
            'financial_account' => 'fa_xxxxxxxxxxxxx',
            'limit' => 3,
        ]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(Treasury\Transaction::class, $result->data[0]);
    }

    public function testTreasuryTransactionsGet2()
    {
        $this->expectsRequest(
            'get',
            '/v1/treasury/transactions/trxn_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->treasury->transactions->retrieve(
            'trxn_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(Treasury\Transaction::class, $result);
    }

    public function testWebhookEndpointsDelete()
    {
        $this->expectsRequest(
            'delete',
            '/v1/webhook_endpoints/we_xxxxxxxxxxxxx'
        );
        $result = $this->client->v1->webhookEndpoints->delete(
            'we_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(WebhookEndpoint::class, $result);
    }

    public function testWebhookEndpointsGet()
    {
        $this->expectsRequest('get', '/v1/webhook_endpoints');
        $result = $this->client->v1->webhookEndpoints->all(['limit' => 3]);
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(WebhookEndpoint::class, $result->data[0]);
    }

    public function testWebhookEndpointsGet2()
    {
        $this->expectsRequest('get', '/v1/webhook_endpoints/we_xxxxxxxxxxxxx');
        $result = $this->client->v1->webhookEndpoints->retrieve(
            'we_xxxxxxxxxxxxx',
            []
        );
        self::assertInstanceOf(WebhookEndpoint::class, $result);
    }

    public function testWebhookEndpointsPost2()
    {
        $this->expectsRequest('post', '/v1/webhook_endpoints/we_xxxxxxxxxxxxx');
        $result = $this->client->v1->webhookEndpoints->update(
            'we_xxxxxxxxxxxxx',
            ['url' => 'https://example.com/new_endpoint']
        );
        self::assertInstanceOf(WebhookEndpoint::class, $result);
    }

    public function testV2BillingBillSettingGet()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/bill_settings',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.billing.bill_setting',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'latest_version' => 'latest_version',
                        'live_version' => 'live_version',
                        'livemode' => [],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->billSettings->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Billing\BillSetting::class, $result->data[0]);
    }

    public function testV2BillingBillSettingPost()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/bill_settings',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.bill_setting',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'latest_version' => 'latest_version',
                'live_version' => 'live_version',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->billSettings->create([]);
        self::assertInstanceOf(V2\Billing\BillSetting::class, $result);
    }

    public function testV2BillingBillSettingGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/bill_settings/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.bill_setting',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'latest_version' => 'latest_version',
                'live_version' => 'live_version',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->billSettings->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\BillSetting::class, $result);
    }

    public function testV2BillingBillSettingPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/bill_settings/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.bill_setting',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'latest_version' => 'latest_version',
                'live_version' => 'live_version',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->billSettings->update(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\BillSetting::class, $result);
    }

    public function testV2BillingBillSettingsVersionGet()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/bill_settings/bill_setting_id_123/versions',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.billing.bill_setting_version',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->billSettings->versions->all(
            'bill_setting_id_123',
            []
        );
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Billing\BillSettingVersion::class, $result->data[0]);
    }

    public function testV2BillingBillSettingsVersionGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/bill_settings/bill_setting_id_123/versions/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.bill_setting_version',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->billSettings->versions->retrieve(
            'bill_setting_id_123',
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\BillSettingVersion::class, $result);
    }

    public function testV2BillingCollectionSettingGet()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/collection_settings',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.billing.collection_setting',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'latest_version' => 'latest_version',
                        'live_version' => 'live_version',
                        'livemode' => [],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->collectionSettings->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Billing\CollectionSetting::class, $result->data[0]);
    }

    public function testV2BillingCollectionSettingPost()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/collection_settings',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.collection_setting',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'latest_version' => 'latest_version',
                'live_version' => 'live_version',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->collectionSettings->create([]);
        self::assertInstanceOf(V2\Billing\CollectionSetting::class, $result);
    }

    public function testV2BillingCollectionSettingGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/collection_settings/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.collection_setting',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'latest_version' => 'latest_version',
                'live_version' => 'live_version',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->collectionSettings->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\CollectionSetting::class, $result);
    }

    public function testV2BillingCollectionSettingPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/collection_settings/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.collection_setting',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'latest_version' => 'latest_version',
                'live_version' => 'live_version',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->collectionSettings->update(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\CollectionSetting::class, $result);
    }

    public function testV2BillingCollectionSettingsVersionGet()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/collection_settings/collection_setting_id_123/versions',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.billing.collection_setting_version',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->collectionSettings->versions->all(
            'collection_setting_id_123',
            []
        );
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Billing\CollectionSettingVersion::class, $result->data[0]);
    }

    public function testV2BillingCollectionSettingsVersionGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/collection_settings/collection_setting_id_123/versions/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.collection_setting_version',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->collectionSettings->versions->retrieve(
            'collection_setting_id_123',
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\CollectionSettingVersion::class, $result);
    }

    public function testV2BillingContractGet()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/contracts',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.billing.contract',
                        'collection_status' => 'unpaid',
                        'collection_status_transitions' => [],
                        'contract_number' => 'contract_number',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'currency' => 'usd',
                        'customer' => 'customer',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'status' => 'draft',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->contracts->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Billing\Contract::class, $result->data[0]);
    }

    public function testV2BillingContractPost()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/contracts',
            [
                'contract_number' => 'contract_number',
                'currency' => 'usd',
                'customer' => 'customer',
            ],
            [],
            false,
            [
                'object' => 'v2.billing.contract',
                'collection_status' => 'unpaid',
                'collection_status_transitions' => [],
                'contract_number' => 'contract_number',
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'customer' => 'customer',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'draft',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->contracts->create([
            'contract_number' => 'contract_number',
            'currency' => 'usd',
            'customer' => 'customer',
        ]);
        self::assertInstanceOf(V2\Billing\Contract::class, $result);
    }

    public function testV2BillingContractDelete()
    {
        $this->stubRequest(
            'delete',
            '/v2/billing/contracts/id_123',
            [],
            [],
            false,
            [
                'id' => 'abc_123',
                'object' => 'some.object.tag',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->contracts->delete('id_123', []);
        self::assertInstanceOf(V2\DeletedObject::class, $result);
    }

    public function testV2BillingContractGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/contracts/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.contract',
                'collection_status' => 'unpaid',
                'collection_status_transitions' => [],
                'contract_number' => 'contract_number',
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'customer' => 'customer',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'draft',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->contracts->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\Contract::class, $result);
    }

    public function testV2BillingContractPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/contracts/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.contract',
                'collection_status' => 'unpaid',
                'collection_status_transitions' => [],
                'contract_number' => 'contract_number',
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'customer' => 'customer',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'draft',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->contracts->update('id_123', []);
        self::assertInstanceOf(V2\Billing\Contract::class, $result);
    }

    public function testV2BillingContractPost3()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/contracts/id_123/activate',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.contract',
                'collection_status' => 'unpaid',
                'collection_status_transitions' => [],
                'contract_number' => 'contract_number',
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'customer' => 'customer',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'draft',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->contracts->activate(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\Contract::class, $result);
    }

    public function testV2BillingContractPost4()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/contracts/id_123/cancel',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.contract',
                'collection_status' => 'unpaid',
                'collection_status_transitions' => [],
                'contract_number' => 'contract_number',
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'customer' => 'customer',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'draft',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->contracts->cancel('id_123', []);
        self::assertInstanceOf(V2\Billing\Contract::class, $result);
    }

    public function testV2BillingContractsTermGet()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/contracts/contract_id_123/terms',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.billing.contract_term',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'type' => 'pricing_override',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->contracts->terms->allContractTerms(
            'contract_id_123',
            []
        );
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Billing\ContractTerm::class, $result->data[0]);
    }

    public function testV2BillingContractsTermGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/contracts/contract_id_123/terms/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.contract_term',
                'id' => 'obj_123',
                'livemode' => [],
                'type' => 'pricing_override',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->contracts->terms->retrieveContractTerm(
            'contract_id_123',
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\ContractTerm::class, $result);
    }

    public function testV2BillingContractsTermsQuantityChangeGet()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/contracts/contract_id_123/terms/term_123/quantity_changes',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.billing.contract_term_quantity_change',
                        'contract' => 'contract',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'effective_at' => '1970-01-03T20:38:28.043Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'quantity' => '856669432.6666666',
                        'term' => 'term',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->contracts->terms->quantityChanges->allContractTermQuantityChanges(
            'contract_id_123',
            'term_123',
            []
        );
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Billing\ContractTermQuantityChange::class, $result->data[0]);
    }

    public function testV2BillingCustomPricingUnitGet()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/custom_pricing_units',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.billing.custom_pricing_unit',
                        'active' => [],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'display_name' => 'display_name',
                        'id' => 'obj_123',
                        'livemode' => [],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->customPricingUnits->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Billing\CustomPricingUnit::class, $result->data[0]);
    }

    public function testV2BillingCustomPricingUnitPost()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/custom_pricing_units',
            ['display_name' => 'display_name'],
            [],
            false,
            [
                'object' => 'v2.billing.custom_pricing_unit',
                'active' => [],
                'created' => '1970-01-12T21:42:34.472Z',
                'display_name' => 'display_name',
                'id' => 'obj_123',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->customPricingUnits->create([
            'display_name' => 'display_name',
        ]);
        self::assertInstanceOf(V2\Billing\CustomPricingUnit::class, $result);
    }

    public function testV2BillingCustomPricingUnitGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/custom_pricing_units/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.custom_pricing_unit',
                'active' => [],
                'created' => '1970-01-12T21:42:34.472Z',
                'display_name' => 'display_name',
                'id' => 'obj_123',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->customPricingUnits->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\CustomPricingUnit::class, $result);
    }

    public function testV2BillingCustomPricingUnitPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/custom_pricing_units/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.custom_pricing_unit',
                'active' => [],
                'created' => '1970-01-12T21:42:34.472Z',
                'display_name' => 'display_name',
                'id' => 'obj_123',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->customPricingUnits->update(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\CustomPricingUnit::class, $result);
    }

    public function testV2BillingGroupGet()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/groups',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.billing.group',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'customer' => 'customer',
                        'grouping_behavior' => ['type' => 'by_cadence'],
                        'id' => 'obj_123',
                        'livemode' => [],
                        'status' => 'active',
                        'status_transitions' => [],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->groups->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Billing\Group::class, $result->data[0]);
    }

    public function testV2BillingGroupPost()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/groups',
            ['customer' => 'customer'],
            [],
            false,
            [
                'object' => 'v2.billing.group',
                'created' => '1970-01-12T21:42:34.472Z',
                'customer' => 'customer',
                'grouping_behavior' => ['type' => 'by_cadence'],
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'active',
                'status_transitions' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->groups->create([
            'customer' => 'customer',
        ]);
        self::assertInstanceOf(V2\Billing\Group::class, $result);
    }

    public function testV2BillingGroupGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/groups/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.group',
                'created' => '1970-01-12T21:42:34.472Z',
                'customer' => 'customer',
                'grouping_behavior' => ['type' => 'by_cadence'],
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'active',
                'status_transitions' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->groups->retrieve('id_123', []);
        self::assertInstanceOf(V2\Billing\Group::class, $result);
    }

    public function testV2BillingGroupPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/groups/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.group',
                'created' => '1970-01-12T21:42:34.472Z',
                'customer' => 'customer',
                'grouping_behavior' => ['type' => 'by_cadence'],
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'active',
                'status_transitions' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->groups->update('id_123', []);
        self::assertInstanceOf(V2\Billing\Group::class, $result);
    }

    public function testV2BillingGroupPost3()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/groups/id_123/cancel',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.group',
                'created' => '1970-01-12T21:42:34.472Z',
                'customer' => 'customer',
                'grouping_behavior' => ['type' => 'by_cadence'],
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'active',
                'status_transitions' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->groups->cancel('id_123', []);
        self::assertInstanceOf(V2\Billing\Group::class, $result);
    }

    public function testV2BillingGroupsInvoicePost()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/groups/id_123/invoices',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.group_invoice',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'invoice_id' => 'invoice_id',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->groups->invoices->create(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\GroupInvoice::class, $result);
    }

    public function testV2BillingGroupsSpendModifierRuleGet()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/groups/group_id_123/spend_modifier_rules',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.billing.group_spend_modifier',
                        'billing_group' => 'billing_group',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'type' => 'max_billing_period_spend',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->groups->spendModifierRules->all(
            'group_id_123',
            []
        );
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Billing\GroupSpendModifier::class, $result->data[0]);
    }

    public function testV2BillingGroupsSpendModifierRuleGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/groups/group_id_123/spend_modifier_rules/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.group_spend_modifier',
                'billing_group' => 'billing_group',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'type' => 'max_billing_period_spend',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->groups->spendModifierRules->retrieve(
            'group_id_123',
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\GroupSpendModifier::class, $result);
    }

    public function testV2BillingIntentGet()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/intents',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.billing.intent',
                        'amount_details' => [
                            'amount_due' => 'amount_due',
                            'currency' => 'usd',
                            'customer_balance_applied' => 'customer_balance_applied',
                            'discount' => 'discount',
                            'shipping' => 'shipping',
                            'subtotal' => 'subtotal',
                            'tax' => 'tax',
                            'total' => 'total',
                        ],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'currency' => 'usd',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'status' => 'draft',
                        'status_transitions' => [
                            'expires_at' => '1970-01-10T15:36:51.170Z',
                        ],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->intents->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Billing\Intent::class, $result->data[0]);
    }

    public function testV2BillingIntentPost()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/intents',
            [
                'actions' => [
                    [
                        'apply' => [
                            'discount' => [
                                'coupon' => 'coupon',
                                'promotion_code' => 'promotion_code',
                                'type' => 'coupon',
                            ],
                            'effective_at' => [
                                'timestamp' => '1970-01-01T15:18:46.294Z',
                                'type' => 'current_billing_period_end',
                            ],
                            'invoice_discount_rule' => [
                                'applies_to' => 'cadence',
                                'percent_off' => [
                                    'maximum_applications' => [
                                        'type' => 'indefinite',
                                    ],
                                    'percent_off' => '991934883.3333334',
                                ],
                                'type' => 'percent_off',
                            ],
                            'spend_modifier_rule' => [
                                'applies_to' => 'cadence',
                                'max_billing_period_spend' => [
                                    'amount' => [
                                        'custom_pricing_unit' => [
                                            'id' => 'obj_123',
                                            'value' => 'value',
                                        ],
                                        'type' => 'custom_pricing_unit',
                                    ],
                                    'custom_pricing_unit_overage_rate' => [
                                        'id' => 'obj_123',
                                    ],
                                ],
                                'type' => 'max_billing_period_spend',
                            ],
                            'type' => 'discount',
                        ],
                        'deactivate' => [
                            'cancellation_details' => [
                                'comment' => 'comment',
                                'feedback' => 'other',
                            ],
                            'collect_at' => 'next_billing_date',
                            'effective_at' => [
                                'timestamp' => '1970-01-01T15:18:46.294Z',
                                'type' => 'on_reserve',
                            ],
                            'pricing_plan_subscription_details' => [
                                'overrides' => [
                                    'partial_period_behaviors' => [
                                        [
                                            'license_fee' => [
                                                'credit_proration_behavior' => 'prorated',
                                            ],
                                            'type' => 'license_fee',
                                        ],
                                    ],
                                ],
                                'pricing_plan_subscription' => 'pricing_plan_subscription',
                            ],
                            'type' => 'pricing_plan_subscription_details',
                        ],
                        'modify' => [
                            'collect_at' => 'next_billing_date',
                            'effective_at' => [
                                'timestamp' => '1970-01-01T15:18:46.294Z',
                                'type' => 'current_billing_period_start',
                            ],
                            'pricing_plan_subscription_details' => [
                                'component_configurations' => [
                                    [
                                        'lookup_key' => 'lookup_key',
                                        'pricing_plan_component' => 'pricing_plan_component',
                                        'quantity' => 1285004149,
                                    ],
                                ],
                                'new_pricing_plan' => 'new_pricing_plan',
                                'new_pricing_plan_version' => 'new_pricing_plan_version',
                                'overrides' => [
                                    'partial_period_behaviors' => [
                                        [
                                            'license_fee' => [
                                                'credit_proration_behavior' => 'prorated',
                                                'debit_proration_behavior' => 'none',
                                            ],
                                            'recurring_credit_grant' => [
                                                'create_behavior' => 'none',
                                            ],
                                            'type' => 'license_fee',
                                        ],
                                    ],
                                ],
                                'pricing_plan_subscription' => 'pricing_plan_subscription',
                            ],
                            'type' => 'pricing_plan_subscription_details',
                        ],
                        'remove' => [
                            'effective_at' => [
                                'type' => 'current_billing_period_end',
                            ],
                            'invoice_discount_rule' => 'invoice_discount_rule',
                            'spend_modifier_rule' => 'spend_modifier_rule',
                            'type' => 'invoice_discount_rule',
                        ],
                        'subscribe' => [
                            'collect_at' => 'next_billing_date',
                            'effective_at' => [
                                'timestamp' => '1970-01-01T15:18:46.294Z',
                                'type' => 'current_billing_period_start',
                            ],
                            'pricing_plan_subscription_details' => [
                                'component_configurations' => [
                                    [
                                        'lookup_key' => 'lookup_key',
                                        'pricing_plan_component' => 'pricing_plan_component',
                                        'quantity' => 1285004149,
                                    ],
                                ],
                                'metadata' => ['key' => 'metadata'],
                                'overrides' => [
                                    'partial_period_behaviors' => [
                                        [
                                            'license_fee' => [
                                                'debit_proration_behavior' => 'none',
                                            ],
                                            'recurring_credit_grant' => [
                                                'create_behavior' => 'none',
                                            ],
                                            'type' => 'license_fee',
                                        ],
                                    ],
                                ],
                                'pricing_plan' => 'pricing_plan',
                                'pricing_plan_version' => 'pricing_plan_version',
                            ],
                            'subscription_details' => [
                                'description' => 'description',
                                'items' => [
                                    [
                                        'metadata' => ['key' => 'metadata'],
                                        'price' => 'price',
                                        'quantity' => 1285004149,
                                    ],
                                ],
                                'metadata' => ['key' => 'metadata'],
                            ],
                            'type' => 'pricing_plan_subscription_details',
                        ],
                        'type' => 'apply',
                    ],
                ],
                'currency' => 'usd',
            ],
            [],
            false,
            [
                'object' => 'v2.billing.intent',
                'amount_details' => [
                    'amount_due' => 'amount_due',
                    'currency' => 'usd',
                    'customer_balance_applied' => 'customer_balance_applied',
                    'discount' => 'discount',
                    'shipping' => 'shipping',
                    'subtotal' => 'subtotal',
                    'tax' => 'tax',
                    'total' => 'total',
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'draft',
                'status_transitions' => [
                    'expires_at' => '1970-01-10T15:36:51.170Z',
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->intents->create([
            'actions' => [
                [
                    'apply' => [
                        'discount' => [
                            'coupon' => 'coupon',
                            'promotion_code' => 'promotion_code',
                            'type' => 'coupon',
                        ],
                        'effective_at' => [
                            'timestamp' => '1970-01-01T15:18:46.294Z',
                            'type' => 'current_billing_period_end',
                        ],
                        'invoice_discount_rule' => [
                            'applies_to' => 'cadence',
                            'percent_off' => [
                                'maximum_applications' => [
                                    'type' => 'indefinite',
                                ],
                                'percent_off' => '991934883.3333334',
                            ],
                            'type' => 'percent_off',
                        ],
                        'spend_modifier_rule' => [
                            'applies_to' => 'cadence',
                            'max_billing_period_spend' => [
                                'amount' => [
                                    'custom_pricing_unit' => [
                                        'id' => 'obj_123',
                                        'value' => 'value',
                                    ],
                                    'type' => 'custom_pricing_unit',
                                ],
                                'custom_pricing_unit_overage_rate' => [
                                    'id' => 'obj_123',
                                ],
                            ],
                            'type' => 'max_billing_period_spend',
                        ],
                        'type' => 'discount',
                    ],
                    'deactivate' => [
                        'cancellation_details' => [
                            'comment' => 'comment',
                            'feedback' => 'other',
                        ],
                        'collect_at' => 'next_billing_date',
                        'effective_at' => [
                            'timestamp' => '1970-01-01T15:18:46.294Z',
                            'type' => 'on_reserve',
                        ],
                        'pricing_plan_subscription_details' => [
                            'overrides' => [
                                'partial_period_behaviors' => [
                                    [
                                        'license_fee' => [
                                            'credit_proration_behavior' => 'prorated',
                                        ],
                                        'type' => 'license_fee',
                                    ],
                                ],
                            ],
                            'pricing_plan_subscription' => 'pricing_plan_subscription',
                        ],
                        'type' => 'pricing_plan_subscription_details',
                    ],
                    'modify' => [
                        'collect_at' => 'next_billing_date',
                        'effective_at' => [
                            'timestamp' => '1970-01-01T15:18:46.294Z',
                            'type' => 'current_billing_period_start',
                        ],
                        'pricing_plan_subscription_details' => [
                            'component_configurations' => [
                                [
                                    'lookup_key' => 'lookup_key',
                                    'pricing_plan_component' => 'pricing_plan_component',
                                    'quantity' => 1285004149,
                                ],
                            ],
                            'new_pricing_plan' => 'new_pricing_plan',
                            'new_pricing_plan_version' => 'new_pricing_plan_version',
                            'overrides' => [
                                'partial_period_behaviors' => [
                                    [
                                        'license_fee' => [
                                            'credit_proration_behavior' => 'prorated',
                                            'debit_proration_behavior' => 'none',
                                        ],
                                        'recurring_credit_grant' => [
                                            'create_behavior' => 'none',
                                        ],
                                        'type' => 'license_fee',
                                    ],
                                ],
                            ],
                            'pricing_plan_subscription' => 'pricing_plan_subscription',
                        ],
                        'type' => 'pricing_plan_subscription_details',
                    ],
                    'remove' => [
                        'effective_at' => [
                            'type' => 'current_billing_period_end',
                        ],
                        'invoice_discount_rule' => 'invoice_discount_rule',
                        'spend_modifier_rule' => 'spend_modifier_rule',
                        'type' => 'invoice_discount_rule',
                    ],
                    'subscribe' => [
                        'collect_at' => 'next_billing_date',
                        'effective_at' => [
                            'timestamp' => '1970-01-01T15:18:46.294Z',
                            'type' => 'current_billing_period_start',
                        ],
                        'pricing_plan_subscription_details' => [
                            'component_configurations' => [
                                [
                                    'lookup_key' => 'lookup_key',
                                    'pricing_plan_component' => 'pricing_plan_component',
                                    'quantity' => 1285004149,
                                ],
                            ],
                            'metadata' => ['key' => 'metadata'],
                            'overrides' => [
                                'partial_period_behaviors' => [
                                    [
                                        'license_fee' => [
                                            'debit_proration_behavior' => 'none',
                                        ],
                                        'recurring_credit_grant' => [
                                            'create_behavior' => 'none',
                                        ],
                                        'type' => 'license_fee',
                                    ],
                                ],
                            ],
                            'pricing_plan' => 'pricing_plan',
                            'pricing_plan_version' => 'pricing_plan_version',
                        ],
                        'subscription_details' => [
                            'description' => 'description',
                            'items' => [
                                [
                                    'metadata' => ['key' => 'metadata'],
                                    'price' => 'price',
                                    'quantity' => 1285004149,
                                ],
                            ],
                            'metadata' => ['key' => 'metadata'],
                        ],
                        'type' => 'pricing_plan_subscription_details',
                    ],
                    'type' => 'apply',
                ],
            ],
            'currency' => 'usd',
        ]);
        self::assertInstanceOf(V2\Billing\Intent::class, $result);
    }

    public function testV2BillingIntentGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/intents/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.intent',
                'amount_details' => [
                    'amount_due' => 'amount_due',
                    'currency' => 'usd',
                    'customer_balance_applied' => 'customer_balance_applied',
                    'discount' => 'discount',
                    'shipping' => 'shipping',
                    'subtotal' => 'subtotal',
                    'tax' => 'tax',
                    'total' => 'total',
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'draft',
                'status_transitions' => [
                    'expires_at' => '1970-01-10T15:36:51.170Z',
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->intents->retrieve('id_123', []);
        self::assertInstanceOf(V2\Billing\Intent::class, $result);
    }

    public function testV2BillingIntentPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/intents/id_123/cancel',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.intent',
                'amount_details' => [
                    'amount_due' => 'amount_due',
                    'currency' => 'usd',
                    'customer_balance_applied' => 'customer_balance_applied',
                    'discount' => 'discount',
                    'shipping' => 'shipping',
                    'subtotal' => 'subtotal',
                    'tax' => 'tax',
                    'total' => 'total',
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'draft',
                'status_transitions' => [
                    'expires_at' => '1970-01-10T15:36:51.170Z',
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->intents->cancel('id_123', []);
        self::assertInstanceOf(V2\Billing\Intent::class, $result);
    }

    public function testV2BillingIntentPost3()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/intents/id_123/commit',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.intent',
                'amount_details' => [
                    'amount_due' => 'amount_due',
                    'currency' => 'usd',
                    'customer_balance_applied' => 'customer_balance_applied',
                    'discount' => 'discount',
                    'shipping' => 'shipping',
                    'subtotal' => 'subtotal',
                    'tax' => 'tax',
                    'total' => 'total',
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'draft',
                'status_transitions' => [
                    'expires_at' => '1970-01-10T15:36:51.170Z',
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->intents->commit('id_123', []);
        self::assertInstanceOf(V2\Billing\Intent::class, $result);
    }

    public function testV2BillingIntentPost4()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/intents/id_123/release_reservation',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.intent',
                'amount_details' => [
                    'amount_due' => 'amount_due',
                    'currency' => 'usd',
                    'customer_balance_applied' => 'customer_balance_applied',
                    'discount' => 'discount',
                    'shipping' => 'shipping',
                    'subtotal' => 'subtotal',
                    'tax' => 'tax',
                    'total' => 'total',
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'draft',
                'status_transitions' => [
                    'expires_at' => '1970-01-10T15:36:51.170Z',
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->intents->releaseReservation(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\Intent::class, $result);
    }

    public function testV2BillingIntentPost5()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/intents/id_123/reserve',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.intent',
                'amount_details' => [
                    'amount_due' => 'amount_due',
                    'currency' => 'usd',
                    'customer_balance_applied' => 'customer_balance_applied',
                    'discount' => 'discount',
                    'shipping' => 'shipping',
                    'subtotal' => 'subtotal',
                    'tax' => 'tax',
                    'total' => 'total',
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'draft',
                'status_transitions' => [
                    'expires_at' => '1970-01-10T15:36:51.170Z',
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->intents->reserve('id_123', []);
        self::assertInstanceOf(V2\Billing\Intent::class, $result);
    }

    public function testV2BillingIntentsActionGet()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/intents/intent_id_123/actions',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.billing.intent_action',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'type' => 'apply',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->intents->actions->all(
            'intent_id_123',
            []
        );
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Billing\IntentAction::class, $result->data[0]);
    }

    public function testV2BillingIntentsActionGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/intents/intent_id_123/actions/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.intent_action',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'type' => 'apply',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->intents->actions->retrieve(
            'intent_id_123',
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\IntentAction::class, $result);
    }

    public function testV2BillingLicenseFeeGet()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/license_fees',
            ['lookup_keys' => ['lookup_keys']],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.billing.license_fee',
                        'active' => [],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'currency' => 'usd',
                        'display_name' => 'display_name',
                        'id' => 'obj_123',
                        'licensed_item' => [
                            'object' => 'v2.billing.licensed_item',
                            'created' => '1970-01-12T21:42:34.472Z',
                            'display_name' => 'display_name',
                            'id' => 'obj_123',
                            'livemode' => [],
                        ],
                        'live_version' => 'live_version',
                        'livemode' => [],
                        'service_cycle' => [
                            'interval' => 'month',
                            'interval_count' => [],
                        ],
                        'tax_behavior' => 'exclusive',
                        'tiers' => ['0' => []],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->licenseFees->all([
            'lookup_keys' => ['lookup_keys'],
        ]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Billing\LicenseFee::class, $result->data[0]);
    }

    public function testV2BillingLicenseFeePost()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/license_fees',
            [
                'currency' => 'usd',
                'display_name' => 'display_name',
                'licensed_item' => 'licensed_item',
                'service_interval' => 'month',
                'service_interval_count' => 1375336415,
                'tax_behavior' => 'exclusive',
            ],
            [],
            false,
            [
                'object' => 'v2.billing.license_fee',
                'active' => [],
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'display_name' => 'display_name',
                'id' => 'obj_123',
                'licensed_item' => [
                    'object' => 'v2.billing.licensed_item',
                    'created' => '1970-01-12T21:42:34.472Z',
                    'display_name' => 'display_name',
                    'id' => 'obj_123',
                    'livemode' => [],
                ],
                'live_version' => 'live_version',
                'livemode' => [],
                'service_cycle' => [
                    'interval' => 'month',
                    'interval_count' => [],
                ],
                'tax_behavior' => 'exclusive',
                'tiers' => ['0' => []],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->licenseFees->create([
            'currency' => 'usd',
            'display_name' => 'display_name',
            'licensed_item' => 'licensed_item',
            'service_interval' => 'month',
            'service_interval_count' => 1375336415,
            'tax_behavior' => 'exclusive',
        ]);
        self::assertInstanceOf(V2\Billing\LicenseFee::class, $result);
    }

    public function testV2BillingLicenseFeeGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/license_fees/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.license_fee',
                'active' => [],
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'display_name' => 'display_name',
                'id' => 'obj_123',
                'licensed_item' => [
                    'object' => 'v2.billing.licensed_item',
                    'created' => '1970-01-12T21:42:34.472Z',
                    'display_name' => 'display_name',
                    'id' => 'obj_123',
                    'livemode' => [],
                ],
                'live_version' => 'live_version',
                'livemode' => [],
                'service_cycle' => [
                    'interval' => 'month',
                    'interval_count' => [],
                ],
                'tax_behavior' => 'exclusive',
                'tiers' => ['0' => []],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->licenseFees->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\LicenseFee::class, $result);
    }

    public function testV2BillingLicenseFeePost2()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/license_fees/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.license_fee',
                'active' => [],
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'display_name' => 'display_name',
                'id' => 'obj_123',
                'licensed_item' => [
                    'object' => 'v2.billing.licensed_item',
                    'created' => '1970-01-12T21:42:34.472Z',
                    'display_name' => 'display_name',
                    'id' => 'obj_123',
                    'livemode' => [],
                ],
                'live_version' => 'live_version',
                'livemode' => [],
                'service_cycle' => [
                    'interval' => 'month',
                    'interval_count' => [],
                ],
                'tax_behavior' => 'exclusive',
                'tiers' => ['0' => []],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->licenseFees->update(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\LicenseFee::class, $result);
    }

    public function testV2BillingLicenseFeesVersionGet()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/license_fees/license_fee_id_123/versions',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.billing.license_fee_version',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'license_fee_id' => 'license_fee_id',
                        'livemode' => [],
                        'tiers' => ['0' => []],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->licenseFees->versions->all(
            'license_fee_id_123',
            []
        );
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Billing\LicenseFeeVersion::class, $result->data[0]);
    }

    public function testV2BillingLicenseFeesVersionGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/license_fees/license_fee_id_123/versions/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.license_fee_version',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'license_fee_id' => 'license_fee_id',
                'livemode' => [],
                'tiers' => ['0' => []],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->licenseFees->versions->retrieve(
            'license_fee_id_123',
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\LicenseFeeVersion::class, $result);
    }

    public function testV2BillingLicensedItemGet()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/licensed_items',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.billing.licensed_item',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'display_name' => 'display_name',
                        'id' => 'obj_123',
                        'livemode' => [],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->licensedItems->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Billing\LicensedItem::class, $result->data[0]);
    }

    public function testV2BillingLicensedItemPost()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/licensed_items',
            ['display_name' => 'display_name'],
            [],
            false,
            [
                'object' => 'v2.billing.licensed_item',
                'created' => '1970-01-12T21:42:34.472Z',
                'display_name' => 'display_name',
                'id' => 'obj_123',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->licensedItems->create([
            'display_name' => 'display_name',
        ]);
        self::assertInstanceOf(V2\Billing\LicensedItem::class, $result);
    }

    public function testV2BillingLicensedItemGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/licensed_items/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.licensed_item',
                'created' => '1970-01-12T21:42:34.472Z',
                'display_name' => 'display_name',
                'id' => 'obj_123',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->licensedItems->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\LicensedItem::class, $result);
    }

    public function testV2BillingLicensedItemPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/licensed_items/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.licensed_item',
                'created' => '1970-01-12T21:42:34.472Z',
                'display_name' => 'display_name',
                'id' => 'obj_123',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->licensedItems->update(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\LicensedItem::class, $result);
    }

    public function testV2BillingMeterEventPost()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/meter_events',
            ['event_name' => 'event_name', 'payload' => ['key' => 'payload']],
            [],
            false,
            [
                'object' => 'v2.billing.meter_event',
                'created' => '1970-01-12T21:42:34.472Z',
                'event_name' => 'event_name',
                'identifier' => 'identifier',
                'livemode' => [],
                'payload' => ['key' => 'payload'],
                'timestamp' => '1970-01-01T15:18:46.294Z',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->meterEvents->create([
            'event_name' => 'event_name',
            'payload' => ['key' => 'payload'],
        ]);
        self::assertInstanceOf(V2\Billing\MeterEvent::class, $result);
    }

    public function testV2BillingMeterEventAdjustmentPost()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/meter_event_adjustments',
            [
                'cancel' => ['identifier' => 'identifier'],
                'event_name' => 'event_name',
                'type' => 'cancel',
            ],
            [],
            false,
            [
                'object' => 'v2.billing.meter_event_adjustment',
                'cancel' => ['identifier' => 'identifier'],
                'created' => '1970-01-12T21:42:34.472Z',
                'event_name' => 'event_name',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'complete',
                'type' => 'cancel',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->meterEventAdjustments->create([
            'cancel' => ['identifier' => 'identifier'],
            'event_name' => 'event_name',
            'type' => 'cancel',
        ]);
        self::assertInstanceOf(V2\Billing\MeterEventAdjustment::class, $result);
    }

    public function testV2BillingMeterEventSessionPost()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/meter_event_session',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.meter_event_session',
                'authentication_token' => 'authentication_token',
                'created' => '1970-01-12T21:42:34.472Z',
                'expires_at' => '1970-01-10T15:36:51.170Z',
                'id' => 'obj_123',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->meterEventSession->create([]);
        self::assertInstanceOf(V2\Billing\MeterEventSession::class, $result);
    }

    public function testV2BillingMeterEventStreamPost()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/meter_event_stream',
            [
                'events' => [
                    [
                        'event_name' => 'event_name',
                        'identifier' => 'identifier',
                        'payload' => ['key' => 'payload'],
                        'timestamp' => '1970-01-01T15:18:46.294Z',
                    ],
                ],
            ],
            [],
            false,
            [],
            200,
            BaseStripeClient::DEFAULT_METER_EVENTS_BASE
        );
        $this->v2Client->v2->billing->meterEventStream->create([
            'events' => [
                [
                    'event_name' => 'event_name',
                    'identifier' => 'identifier',
                    'payload' => ['key' => 'payload'],
                    'timestamp' => '1970-01-01T15:18:46.294Z',
                ],
            ],
        ]);
    }

    public function testV2BillingMeteredItemGet()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/metered_items',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.billing.metered_item',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'display_name' => 'display_name',
                        'id' => 'obj_123',
                        'invoice_presentation_dimensions' => [
                            '0' => 'invoice_presentation_dimensions',
                        ],
                        'livemode' => [],
                        'meter' => 'meter',
                        'meter_segment_conditions' => [
                            '0' => [
                                'dimension' => 'dimension',
                                'value' => 'value',
                            ],
                        ],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->meteredItems->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Billing\MeteredItem::class, $result->data[0]);
    }

    public function testV2BillingMeteredItemPost()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/metered_items',
            ['display_name' => 'display_name', 'meter' => 'meter'],
            [],
            false,
            [
                'object' => 'v2.billing.metered_item',
                'created' => '1970-01-12T21:42:34.472Z',
                'display_name' => 'display_name',
                'id' => 'obj_123',
                'invoice_presentation_dimensions' => [
                    '0' => 'invoice_presentation_dimensions',
                ],
                'livemode' => [],
                'meter' => 'meter',
                'meter_segment_conditions' => [
                    '0' => [
                        'dimension' => 'dimension',
                        'value' => 'value',
                    ],
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->meteredItems->create([
            'display_name' => 'display_name',
            'meter' => 'meter',
        ]);
        self::assertInstanceOf(V2\Billing\MeteredItem::class, $result);
    }

    public function testV2BillingMeteredItemGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/metered_items/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.metered_item',
                'created' => '1970-01-12T21:42:34.472Z',
                'display_name' => 'display_name',
                'id' => 'obj_123',
                'invoice_presentation_dimensions' => [
                    '0' => 'invoice_presentation_dimensions',
                ],
                'livemode' => [],
                'meter' => 'meter',
                'meter_segment_conditions' => [
                    '0' => [
                        'dimension' => 'dimension',
                        'value' => 'value',
                    ],
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->meteredItems->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\MeteredItem::class, $result);
    }

    public function testV2BillingMeteredItemPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/metered_items/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.metered_item',
                'created' => '1970-01-12T21:42:34.472Z',
                'display_name' => 'display_name',
                'id' => 'obj_123',
                'invoice_presentation_dimensions' => [
                    '0' => 'invoice_presentation_dimensions',
                ],
                'livemode' => [],
                'meter' => 'meter',
                'meter_segment_conditions' => [
                    '0' => [
                        'dimension' => 'dimension',
                        'value' => 'value',
                    ],
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->meteredItems->update(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\MeteredItem::class, $result);
    }

    public function testV2BillingOneTimeItemGet()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/one_time_items',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.billing.one_time_item',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'display_name' => 'display_name',
                        'id' => 'obj_123',
                        'livemode' => [],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->oneTimeItems->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Billing\OneTimeItem::class, $result->data[0]);
    }

    public function testV2BillingOneTimeItemPost()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/one_time_items',
            ['display_name' => 'display_name'],
            [],
            false,
            [
                'object' => 'v2.billing.one_time_item',
                'created' => '1970-01-12T21:42:34.472Z',
                'display_name' => 'display_name',
                'id' => 'obj_123',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->oneTimeItems->create([
            'display_name' => 'display_name',
        ]);
        self::assertInstanceOf(V2\Billing\OneTimeItem::class, $result);
    }

    public function testV2BillingOneTimeItemGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/one_time_items/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.one_time_item',
                'created' => '1970-01-12T21:42:34.472Z',
                'display_name' => 'display_name',
                'id' => 'obj_123',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->oneTimeItems->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\OneTimeItem::class, $result);
    }

    public function testV2BillingOneTimeItemPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/one_time_items/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.one_time_item',
                'created' => '1970-01-12T21:42:34.472Z',
                'display_name' => 'display_name',
                'id' => 'obj_123',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->oneTimeItems->update(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\OneTimeItem::class, $result);
    }

    public function testV2BillingPricingPlanGet()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/pricing_plans',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.billing.pricing_plan',
                        'active' => [],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'currency' => 'usd',
                        'display_name' => 'display_name',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'tax_behavior' => 'exclusive',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->pricingPlans->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Billing\PricingPlan::class, $result->data[0]);
    }

    public function testV2BillingPricingPlanPost()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/pricing_plans',
            [
                'currency' => 'usd',
                'display_name' => 'display_name',
                'tax_behavior' => 'exclusive',
            ],
            [],
            false,
            [
                'object' => 'v2.billing.pricing_plan',
                'active' => [],
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'display_name' => 'display_name',
                'id' => 'obj_123',
                'livemode' => [],
                'tax_behavior' => 'exclusive',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->pricingPlans->create([
            'currency' => 'usd',
            'display_name' => 'display_name',
            'tax_behavior' => 'exclusive',
        ]);
        self::assertInstanceOf(V2\Billing\PricingPlan::class, $result);
    }

    public function testV2BillingPricingPlanGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/pricing_plans/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.pricing_plan',
                'active' => [],
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'display_name' => 'display_name',
                'id' => 'obj_123',
                'livemode' => [],
                'tax_behavior' => 'exclusive',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->pricingPlans->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\PricingPlan::class, $result);
    }

    public function testV2BillingPricingPlanPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/pricing_plans/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.pricing_plan',
                'active' => [],
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'display_name' => 'display_name',
                'id' => 'obj_123',
                'livemode' => [],
                'tax_behavior' => 'exclusive',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->pricingPlans->update(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\PricingPlan::class, $result);
    }

    public function testV2BillingPricingPlansComponentGet()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/pricing_plans/pricing_plan_id_123/components',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.billing.pricing_plan_component',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'pricing_plan' => 'pricing_plan',
                        'pricing_plan_version' => 'pricing_plan_version',
                        'type' => 'license_fee',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->pricingPlans->components->all(
            'pricing_plan_id_123',
            []
        );
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Billing\PricingPlanComponent::class, $result->data[0]);
    }

    public function testV2BillingPricingPlansComponentPost()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/pricing_plans/pricing_plan_id_123/components',
            ['type' => 'license_fee'],
            [],
            false,
            [
                'object' => 'v2.billing.pricing_plan_component',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'pricing_plan' => 'pricing_plan',
                'pricing_plan_version' => 'pricing_plan_version',
                'type' => 'license_fee',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->pricingPlans->components->create(
            'pricing_plan_id_123',
            ['type' => 'license_fee']
        );
        self::assertInstanceOf(V2\Billing\PricingPlanComponent::class, $result);
    }

    public function testV2BillingPricingPlansComponentDelete()
    {
        $this->stubRequest(
            'delete',
            '/v2/billing/pricing_plans/pricing_plan_id_123/components/id_123',
            [],
            [],
            false,
            [
                'id' => 'abc_123',
                'object' => 'some.object.tag',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->pricingPlans->components->delete(
            'pricing_plan_id_123',
            'id_123',
            []
        );
        self::assertInstanceOf(V2\DeletedObject::class, $result);
    }

    public function testV2BillingPricingPlansComponentGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/pricing_plans/pricing_plan_id_123/components/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.pricing_plan_component',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'pricing_plan' => 'pricing_plan',
                'pricing_plan_version' => 'pricing_plan_version',
                'type' => 'license_fee',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->pricingPlans->components->retrieve(
            'pricing_plan_id_123',
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\PricingPlanComponent::class, $result);
    }

    public function testV2BillingPricingPlansComponentPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/pricing_plans/pricing_plan_id_123/components/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.pricing_plan_component',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'pricing_plan' => 'pricing_plan',
                'pricing_plan_version' => 'pricing_plan_version',
                'type' => 'license_fee',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->pricingPlans->components->update(
            'pricing_plan_id_123',
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\PricingPlanComponent::class, $result);
    }

    public function testV2BillingPricingPlansVersionGet()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/pricing_plans/pricing_plan_id_123/versions',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.billing.pricing_plan_version',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'pricing_plan' => 'pricing_plan',
                        'start_date' => '1970-01-19T05:07:09.589Z',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->pricingPlans->versions->all(
            'pricing_plan_id_123',
            []
        );
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Billing\PricingPlanVersion::class, $result->data[0]);
    }

    public function testV2BillingPricingPlansVersionGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/pricing_plans/pricing_plan_id_123/versions/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.pricing_plan_version',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'pricing_plan' => 'pricing_plan',
                'start_date' => '1970-01-19T05:07:09.589Z',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->pricingPlans->versions->retrieve(
            'pricing_plan_id_123',
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\PricingPlanVersion::class, $result);
    }

    public function testV2BillingPricingPlanSubscriptionGet()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/pricing_plan_subscriptions',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.billing.pricing_plan_subscription',
                        'billing_group' => 'billing_group',
                        'collection_status' => 'past_due',
                        'collection_status_transitions' => [],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'pricing_plan' => 'pricing_plan',
                        'pricing_plan_version' => 'pricing_plan_version',
                        'servicing_status' => 'pending',
                        'servicing_status_transitions' => [],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->pricingPlanSubscriptions->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Billing\PricingPlanSubscription::class, $result->data[0]);
    }

    public function testV2BillingPricingPlanSubscriptionGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/pricing_plan_subscriptions/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.pricing_plan_subscription',
                'billing_group' => 'billing_group',
                'collection_status' => 'past_due',
                'collection_status_transitions' => [],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'pricing_plan' => 'pricing_plan',
                'pricing_plan_version' => 'pricing_plan_version',
                'servicing_status' => 'pending',
                'servicing_status_transitions' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->pricingPlanSubscriptions->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\PricingPlanSubscription::class, $result);
    }

    public function testV2BillingPricingPlanSubscriptionPost()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/pricing_plan_subscriptions/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.pricing_plan_subscription',
                'billing_group' => 'billing_group',
                'collection_status' => 'past_due',
                'collection_status_transitions' => [],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'pricing_plan' => 'pricing_plan',
                'pricing_plan_version' => 'pricing_plan_version',
                'servicing_status' => 'pending',
                'servicing_status_transitions' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->pricingPlanSubscriptions->update(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\PricingPlanSubscription::class, $result);
    }

    public function testV2BillingPricingPlanSubscriptionPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/pricing_plan_subscriptions/id_123/remove_discounts',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.pricing_plan_subscription',
                'billing_group' => 'billing_group',
                'collection_status' => 'past_due',
                'collection_status_transitions' => [],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'pricing_plan' => 'pricing_plan',
                'pricing_plan_version' => 'pricing_plan_version',
                'servicing_status' => 'pending',
                'servicing_status_transitions' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->pricingPlanSubscriptions->removeDiscounts(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\PricingPlanSubscription::class, $result);
    }

    public function testV2BillingProfileGet()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/profiles',
            ['lookup_keys' => ['lookup_keys']],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.billing.profile',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'status' => 'active',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->profiles->all([
            'lookup_keys' => ['lookup_keys'],
        ]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Billing\Profile::class, $result->data[0]);
    }

    public function testV2BillingProfilePost()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/profiles',
            ['customer' => 'customer'],
            [],
            false,
            [
                'object' => 'v2.billing.profile',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'active',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->profiles->create([
            'customer' => 'customer',
        ]);
        self::assertInstanceOf(V2\Billing\Profile::class, $result);
    }

    public function testV2BillingProfileGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/profiles/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.profile',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'active',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->profiles->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\Profile::class, $result);
    }

    public function testV2BillingProfilePost2()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/profiles/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.profile',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'active',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->profiles->update('id_123', []);
        self::assertInstanceOf(V2\Billing\Profile::class, $result);
    }

    public function testV2BillingRateCardGet()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/rate_cards',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.billing.rate_card',
                        'active' => [],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'currency' => 'usd',
                        'display_name' => 'display_name',
                        'id' => 'obj_123',
                        'live_version' => 'live_version',
                        'livemode' => [],
                        'service_cycle' => [
                            'interval' => 'month',
                            'interval_count' => [],
                        ],
                        'tax_behavior' => 'exclusive',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->rateCards->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Billing\RateCard::class, $result->data[0]);
    }

    public function testV2BillingRateCardPost()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/rate_cards',
            [
                'currency' => 'usd',
                'display_name' => 'display_name',
                'service_interval' => 'month',
                'service_interval_count' => 1375336415,
                'tax_behavior' => 'exclusive',
            ],
            [],
            false,
            [
                'object' => 'v2.billing.rate_card',
                'active' => [],
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'display_name' => 'display_name',
                'id' => 'obj_123',
                'live_version' => 'live_version',
                'livemode' => [],
                'service_cycle' => [
                    'interval' => 'month',
                    'interval_count' => [],
                ],
                'tax_behavior' => 'exclusive',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->rateCards->create([
            'currency' => 'usd',
            'display_name' => 'display_name',
            'service_interval' => 'month',
            'service_interval_count' => 1375336415,
            'tax_behavior' => 'exclusive',
        ]);
        self::assertInstanceOf(V2\Billing\RateCard::class, $result);
    }

    public function testV2BillingRateCardGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/rate_cards/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.rate_card',
                'active' => [],
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'display_name' => 'display_name',
                'id' => 'obj_123',
                'live_version' => 'live_version',
                'livemode' => [],
                'service_cycle' => [
                    'interval' => 'month',
                    'interval_count' => [],
                ],
                'tax_behavior' => 'exclusive',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->rateCards->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\RateCard::class, $result);
    }

    public function testV2BillingRateCardPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/rate_cards/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.rate_card',
                'active' => [],
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'display_name' => 'display_name',
                'id' => 'obj_123',
                'live_version' => 'live_version',
                'livemode' => [],
                'service_cycle' => [
                    'interval' => 'month',
                    'interval_count' => [],
                ],
                'tax_behavior' => 'exclusive',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->rateCards->update('id_123', []);
        self::assertInstanceOf(V2\Billing\RateCard::class, $result);
    }

    public function testV2BillingRateCardPost3()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/rate_cards/id_123/modify_rates',
            [
                'rates_to_create' => [
                    [
                        'metadata' => ['key' => 'metadata'],
                        'metered_item' => 'metered_item',
                        'metered_item_data' => [
                            'display_name' => 'display_name',
                            'lookup_key' => 'lookup_key',
                            'meter' => 'meter',
                            'meter_segment_conditions' => [
                                [
                                    'dimension' => 'dimension',
                                    'value' => 'value',
                                ],
                            ],
                            'unit_label' => 'unit_label',
                        ],
                        'tiering_mode' => 'graduated',
                        'tiers' => [
                            [
                                'flat_amount' => 'flat_amount',
                                'unit_amount' => 'unit_amount',
                                'up_to_decimal' => '1387931359.3333333',
                                'up_to_inf' => 'inf',
                            ],
                        ],
                        'transform_quantity' => [
                            'divide_by' => '1592560163',
                            'round' => 'down',
                        ],
                        'unit_amount' => 'unit_amount',
                    ],
                ],
                'rates_to_delete' => [['id' => 'obj_123']],
            ],
            [],
            false,
            [
                'object' => 'v2.billing.rate_card_version',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'rate_card_id' => 'rate_card_id',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->rateCards->modifyRates(
            'id_123',
            [
                'rates_to_create' => [
                    [
                        'metadata' => ['key' => 'metadata'],
                        'metered_item' => 'metered_item',
                        'metered_item_data' => [
                            'display_name' => 'display_name',
                            'lookup_key' => 'lookup_key',
                            'meter' => 'meter',
                            'meter_segment_conditions' => [
                                [
                                    'dimension' => 'dimension',
                                    'value' => 'value',
                                ],
                            ],
                            'unit_label' => 'unit_label',
                        ],
                        'tiering_mode' => 'graduated',
                        'tiers' => [
                            [
                                'flat_amount' => 'flat_amount',
                                'unit_amount' => 'unit_amount',
                                'up_to_decimal' => '1387931359.3333333',
                                'up_to_inf' => 'inf',
                            ],
                        ],
                        'transform_quantity' => [
                            'divide_by' => 1592560163,
                            'round' => 'down',
                        ],
                        'unit_amount' => 'unit_amount',
                    ],
                ],
                'rates_to_delete' => [['id' => 'obj_123']],
            ]
        );
        self::assertInstanceOf(V2\Billing\RateCardVersion::class, $result);
    }

    public function testV2BillingRateCardsCustomPricingUnitOverageRateGet()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/rate_cards/rate_card_id_123/custom_pricing_unit_overage_rates',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.billing.rate_card_custom_pricing_unit_overage_rate',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'custom_pricing_unit' => 'custom_pricing_unit',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'one_time_item' => [
                            'object' => 'v2.billing.one_time_item',
                            'created' => '1970-01-12T21:42:34.472Z',
                            'display_name' => 'display_name',
                            'id' => 'obj_123',
                            'livemode' => [],
                        ],
                        'rate_card' => 'rate_card',
                        'rate_card_version' => 'rate_card_version',
                        'unit_amount' => 'unit_amount',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->rateCards->customPricingUnitOverageRates->all(
            'rate_card_id_123',
            []
        );
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Billing\RateCardCustomPricingUnitOverageRate::class, $result->data[0]);
    }

    public function testV2BillingRateCardsCustomPricingUnitOverageRatePost()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/rate_cards/rate_card_id_123/custom_pricing_unit_overage_rates',
            [
                'custom_pricing_unit' => 'custom_pricing_unit',
                'one_time_item' => 'one_time_item',
                'unit_amount' => 'unit_amount',
            ],
            [],
            false,
            [
                'object' => 'v2.billing.rate_card_custom_pricing_unit_overage_rate',
                'created' => '1970-01-12T21:42:34.472Z',
                'custom_pricing_unit' => 'custom_pricing_unit',
                'id' => 'obj_123',
                'livemode' => [],
                'one_time_item' => [
                    'object' => 'v2.billing.one_time_item',
                    'created' => '1970-01-12T21:42:34.472Z',
                    'display_name' => 'display_name',
                    'id' => 'obj_123',
                    'livemode' => [],
                ],
                'rate_card' => 'rate_card',
                'rate_card_version' => 'rate_card_version',
                'unit_amount' => 'unit_amount',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->rateCards->customPricingUnitOverageRates->create(
            'rate_card_id_123',
            [
                'custom_pricing_unit' => 'custom_pricing_unit',
                'one_time_item' => 'one_time_item',
                'unit_amount' => 'unit_amount',
            ]
        );
        self::assertInstanceOf(V2\Billing\RateCardCustomPricingUnitOverageRate::class, $result);
    }

    public function testV2BillingRateCardsCustomPricingUnitOverageRateDelete()
    {
        $this->stubRequest(
            'delete',
            '/v2/billing/rate_cards/rate_card_id_123/custom_pricing_unit_overage_rates/id_123',
            [],
            [],
            false,
            [
                'id' => 'abc_123',
                'object' => 'some.object.tag',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->rateCards->customPricingUnitOverageRates->delete(
            'rate_card_id_123',
            'id_123',
            []
        );
        self::assertInstanceOf(V2\DeletedObject::class, $result);
    }

    public function testV2BillingRateCardsCustomPricingUnitOverageRateGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/rate_cards/rate_card_id_123/custom_pricing_unit_overage_rates/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.rate_card_custom_pricing_unit_overage_rate',
                'created' => '1970-01-12T21:42:34.472Z',
                'custom_pricing_unit' => 'custom_pricing_unit',
                'id' => 'obj_123',
                'livemode' => [],
                'one_time_item' => [
                    'object' => 'v2.billing.one_time_item',
                    'created' => '1970-01-12T21:42:34.472Z',
                    'display_name' => 'display_name',
                    'id' => 'obj_123',
                    'livemode' => [],
                ],
                'rate_card' => 'rate_card',
                'rate_card_version' => 'rate_card_version',
                'unit_amount' => 'unit_amount',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->rateCards->customPricingUnitOverageRates->retrieve(
            'rate_card_id_123',
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\RateCardCustomPricingUnitOverageRate::class, $result);
    }

    public function testV2BillingRateCardsRateGet()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/rate_cards/rate_card_id_123/rates',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.billing.rate_card_rate',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'metered_item' => [
                            'object' => 'v2.billing.metered_item',
                            'created' => '1970-01-12T21:42:34.472Z',
                            'display_name' => 'display_name',
                            'id' => 'obj_123',
                            'invoice_presentation_dimensions' => [
                                '0' => 'invoice_presentation_dimensions',
                            ],
                            'livemode' => [],
                            'meter' => 'meter',
                            'meter_segment_conditions' => [
                                '0' => [
                                    'dimension' => 'dimension',
                                    'value' => 'value',
                                ],
                            ],
                        ],
                        'rate_card' => 'rate_card',
                        'rate_card_version' => 'rate_card_version',
                        'tiers' => ['0' => []],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->rateCards->rates->all(
            'rate_card_id_123',
            []
        );
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Billing\RateCardRate::class, $result->data[0]);
    }

    public function testV2BillingRateCardsRatePost()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/rate_cards/rate_card_id_123/rates',
            ['metered_item' => 'metered_item'],
            [],
            false,
            [
                'object' => 'v2.billing.rate_card_rate',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'metered_item' => [
                    'object' => 'v2.billing.metered_item',
                    'created' => '1970-01-12T21:42:34.472Z',
                    'display_name' => 'display_name',
                    'id' => 'obj_123',
                    'invoice_presentation_dimensions' => [
                        '0' => 'invoice_presentation_dimensions',
                    ],
                    'livemode' => [],
                    'meter' => 'meter',
                    'meter_segment_conditions' => [
                        '0' => [
                            'dimension' => 'dimension',
                            'value' => 'value',
                        ],
                    ],
                ],
                'rate_card' => 'rate_card',
                'rate_card_version' => 'rate_card_version',
                'tiers' => ['0' => []],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->rateCards->rates->create(
            'rate_card_id_123',
            ['metered_item' => 'metered_item']
        );
        self::assertInstanceOf(V2\Billing\RateCardRate::class, $result);
    }

    public function testV2BillingRateCardsRateDelete()
    {
        $this->stubRequest(
            'delete',
            '/v2/billing/rate_cards/rate_card_id_123/rates/id_123',
            [],
            [],
            false,
            [
                'id' => 'abc_123',
                'object' => 'some.object.tag',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->rateCards->rates->delete(
            'rate_card_id_123',
            'id_123',
            []
        );
        self::assertInstanceOf(V2\DeletedObject::class, $result);
    }

    public function testV2BillingRateCardsRateGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/rate_cards/rate_card_id_123/rates/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.rate_card_rate',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'metered_item' => [
                    'object' => 'v2.billing.metered_item',
                    'created' => '1970-01-12T21:42:34.472Z',
                    'display_name' => 'display_name',
                    'id' => 'obj_123',
                    'invoice_presentation_dimensions' => [
                        '0' => 'invoice_presentation_dimensions',
                    ],
                    'livemode' => [],
                    'meter' => 'meter',
                    'meter_segment_conditions' => [
                        '0' => [
                            'dimension' => 'dimension',
                            'value' => 'value',
                        ],
                    ],
                ],
                'rate_card' => 'rate_card',
                'rate_card_version' => 'rate_card_version',
                'tiers' => ['0' => []],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->rateCards->rates->retrieve(
            'rate_card_id_123',
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\RateCardRate::class, $result);
    }

    public function testV2BillingRateCardsVersionGet()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/rate_cards/rate_card_id_123/versions',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.billing.rate_card_version',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'rate_card_id' => 'rate_card_id',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->rateCards->versions->all(
            'rate_card_id_123',
            []
        );
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Billing\RateCardVersion::class, $result->data[0]);
    }

    public function testV2BillingRateCardsVersionGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/rate_cards/rate_card_id_123/versions/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.rate_card_version',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'rate_card_id' => 'rate_card_id',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->rateCards->versions->retrieve(
            'rate_card_id_123',
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\RateCardVersion::class, $result);
    }

    public function testV2BillingRateCardSubscriptionGet()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/rate_card_subscriptions',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.billing.rate_card_subscription',
                        'billing_group' => 'billing_group',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'rate_card' => 'rate_card',
                        'rate_card_version' => 'rate_card_version',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->rateCardSubscriptions->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Billing\RateCardSubscription::class, $result->data[0]);
    }

    public function testV2BillingRateCardSubscriptionPost()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/rate_card_subscriptions',
            ['billing_group' => 'billing_group', 'rate_card' => 'rate_card'],
            [],
            false,
            [
                'object' => 'v2.billing.rate_card_subscription',
                'billing_group' => 'billing_group',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'rate_card' => 'rate_card',
                'rate_card_version' => 'rate_card_version',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->rateCardSubscriptions->create([
            'billing_group' => 'billing_group',
            'rate_card' => 'rate_card',
        ]);
        self::assertInstanceOf(V2\Billing\RateCardSubscription::class, $result);
    }

    public function testV2BillingRateCardSubscriptionGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/rate_card_subscriptions/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.rate_card_subscription',
                'billing_group' => 'billing_group',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'rate_card' => 'rate_card',
                'rate_card_version' => 'rate_card_version',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->rateCardSubscriptions->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\RateCardSubscription::class, $result);
    }

    public function testV2BillingRateCardSubscriptionPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/rate_card_subscriptions/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.rate_card_subscription',
                'billing_group' => 'billing_group',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'rate_card' => 'rate_card',
                'rate_card_version' => 'rate_card_version',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->rateCardSubscriptions->update(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\RateCardSubscription::class, $result);
    }

    public function testV2BillingRateCardSubscriptionPost3()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/rate_card_subscriptions/id_123/cancel',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.rate_card_subscription',
                'billing_group' => 'billing_group',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'rate_card' => 'rate_card',
                'rate_card_version' => 'rate_card_version',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->rateCardSubscriptions->cancel(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\RateCardSubscription::class, $result);
    }

    public function testV2BillingServiceActionPost()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/service_actions',
            [
                'service_interval' => 'month',
                'service_interval_count' => 1375336415,
                'type' => 'credit_grant',
            ],
            [],
            false,
            [
                'object' => 'v2.billing.service_action',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'service_interval' => 'month',
                'service_interval_count' => [],
                'type' => 'credit_grant',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->serviceActions->create([
            'service_interval' => 'month',
            'service_interval_count' => 1375336415,
            'type' => 'credit_grant',
        ]);
        self::assertInstanceOf(V2\Billing\ServiceAction::class, $result);
    }

    public function testV2BillingServiceActionGet()
    {
        $this->stubRequest(
            'get',
            '/v2/billing/service_actions/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.service_action',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'service_interval' => 'month',
                'service_interval_count' => [],
                'type' => 'credit_grant',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->serviceActions->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\ServiceAction::class, $result);
    }

    public function testV2BillingServiceActionPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/service_actions/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.billing.service_action',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'service_interval' => 'month',
                'service_interval_count' => [],
                'type' => 'credit_grant',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->billing->serviceActions->update(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Billing\ServiceAction::class, $result);
    }

    public function testV2CommerceProductCatalogImportGet()
    {
        $this->stubRequest(
            'get',
            '/v2/commerce/product_catalog/imports',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.commerce.product_catalog_import',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'feed_type' => 'pricing',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'metadata' => ['key' => 'metadata'],
                        'mode' => 'upsert',
                        'status' => 'awaiting_upload',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->commerce->productCatalog->imports->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Commerce\ProductCatalogImport::class, $result->data[0]);
    }

    public function testV2CommerceProductCatalogImportPost()
    {
        $this->stubRequest(
            'post',
            '/v2/commerce/product_catalog/imports',
            [
                'feed_type' => 'pricing',
                'metadata' => ['key' => 'metadata'],
                'mode' => 'upsert',
            ],
            [],
            false,
            [
                'object' => 'v2.commerce.product_catalog_import',
                'created' => '1970-01-12T21:42:34.472Z',
                'feed_type' => 'pricing',
                'id' => 'obj_123',
                'livemode' => [],
                'metadata' => ['key' => 'metadata'],
                'mode' => 'upsert',
                'status' => 'awaiting_upload',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->commerce->productCatalog->imports->create([
            'feed_type' => 'pricing',
            'metadata' => ['key' => 'metadata'],
            'mode' => 'upsert',
        ]);
        self::assertInstanceOf(V2\Commerce\ProductCatalogImport::class, $result);
    }

    public function testV2CommerceProductCatalogImportGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/commerce/product_catalog/imports/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.commerce.product_catalog_import',
                'created' => '1970-01-12T21:42:34.472Z',
                'feed_type' => 'pricing',
                'id' => 'obj_123',
                'livemode' => [],
                'metadata' => ['key' => 'metadata'],
                'mode' => 'upsert',
                'status' => 'awaiting_upload',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->commerce->productCatalog->imports->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Commerce\ProductCatalogImport::class, $result);
    }

    public function testV2CoreAccountGet()
    {
        $this->stubRequest(
            'get',
            '/v2/core/accounts',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.core.account',
                        'applied_configurations' => ['0' => 'money_manager'],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->accounts->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Core\Account::class, $result->data[0]);
    }

    public function testV2CoreAccountPost()
    {
        $this->stubRequest(
            'post',
            '/v2/core/accounts',
            [],
            [],
            false,
            [
                'object' => 'v2.core.account',
                'applied_configurations' => ['0' => 'money_manager'],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->accounts->create([]);
        self::assertInstanceOf(V2\Core\Account::class, $result);
    }

    public function testV2CoreAccountGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/core/accounts/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.core.account',
                'applied_configurations' => ['0' => 'money_manager'],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->accounts->retrieve('id_123', []);
        self::assertInstanceOf(V2\Core\Account::class, $result);
    }

    public function testV2CoreAccountPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/core/accounts/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.core.account',
                'applied_configurations' => ['0' => 'money_manager'],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->accounts->update('id_123', []);
        self::assertInstanceOf(V2\Core\Account::class, $result);
    }

    public function testV2CoreAccountPost3()
    {
        $this->stubRequest(
            'post',
            '/v2/core/accounts/id_123/close',
            [],
            [],
            false,
            [
                'object' => 'v2.core.account',
                'applied_configurations' => ['0' => 'money_manager'],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->accounts->close('id_123', []);
        self::assertInstanceOf(V2\Core\Account::class, $result);
    }

    public function testV2CoreAccountPost4()
    {
        $this->stubRequest(
            'post',
            '/v2/core/accounts/id_123/reject',
            ['reason' => 'fraud_no_intent_to_fulfill'],
            [],
            false,
            [
                'object' => 'v2.core.account',
                'applied_configurations' => ['0' => 'money_manager'],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->accounts->reject(
            'id_123',
            ['reason' => 'fraud_no_intent_to_fulfill']
        );
        self::assertInstanceOf(V2\Core\Account::class, $result);
    }

    public function testV2CoreAccountPost5()
    {
        $this->stubRequest(
            'post',
            '/v2/core/accounts/id_123/unreject',
            [],
            [],
            false,
            [
                'object' => 'v2.core.account',
                'applied_configurations' => ['0' => 'money_manager'],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->accounts->unreject('id_123', []);
        self::assertInstanceOf(V2\Core\Account::class, $result);
    }

    public function testV2CoreAccountPost6()
    {
        $this->stubRequest(
            'post',
            '/v2/core/accounts/id_123/update_tax_information_requirements',
            [],
            [],
            false,
            [
                'object' => 'v2.core.account_tax_information_requirements_update_result',
                'livemode' => [],
                'success' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->accounts->updateTaxInformationRequirements(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\AccountTaxInformationRequirementsUpdateResult::class, $result);
    }

    public function testV2CoreAccountsMergePost()
    {
        $this->stubRequest(
            'post',
            '/v2/core/accounts/account_id_123/merges',
            [
                'source' => [
                    'customer' => 'customer',
                    'type' => 'customer',
                ],
            ],
            [],
            false,
            [
                'object' => 'v2.core.account_merge',
                'account' => 'account',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'populate_null_target_fields_from_source' => [],
                'source' => [
                    'customer' => 'customer',
                    'type' => 'customer',
                ],
                'status' => 'reverted',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->accounts->merges->create(
            'account_id_123',
            [
                'source' => [
                    'customer' => 'customer',
                    'type' => 'customer',
                ],
            ]
        );
        self::assertInstanceOf(V2\Core\AccountMerge::class, $result);
    }

    public function testV2CoreAccountsMergeGet()
    {
        $this->stubRequest(
            'get',
            '/v2/core/accounts/account_id_123/merges/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.core.account_merge',
                'account' => 'account',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'populate_null_target_fields_from_source' => [],
                'source' => [
                    'customer' => 'customer',
                    'type' => 'customer',
                ],
                'status' => 'reverted',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->accounts->merges->retrieve(
            'account_id_123',
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\AccountMerge::class, $result);
    }

    public function testV2CoreAccountsPersonGet()
    {
        $this->stubRequest(
            'get',
            '/v2/core/accounts/account_id_123/persons',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.core.account_person',
                        'account' => 'account',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'updated' => '1970-01-03T17:07:10.277Z',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->accounts->persons->all(
            'account_id_123',
            []
        );
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Core\AccountPerson::class, $result->data[0]);
    }

    public function testV2CoreAccountsPersonPost()
    {
        $this->stubRequest(
            'post',
            '/v2/core/accounts/account_id_123/persons',
            [],
            [],
            false,
            [
                'object' => 'v2.core.account_person',
                'account' => 'account',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'updated' => '1970-01-03T17:07:10.277Z',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->accounts->persons->create(
            'account_id_123',
            []
        );
        self::assertInstanceOf(V2\Core\AccountPerson::class, $result);
    }

    public function testV2CoreAccountsPersonDelete()
    {
        $this->stubRequest(
            'delete',
            '/v2/core/accounts/account_id_123/persons/id_123',
            [],
            [],
            false,
            [
                'id' => 'abc_123',
                'object' => 'some.object.tag',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->accounts->persons->delete(
            'account_id_123',
            'id_123',
            []
        );
        self::assertInstanceOf(V2\DeletedObject::class, $result);
    }

    public function testV2CoreAccountsPersonGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/core/accounts/account_id_123/persons/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.core.account_person',
                'account' => 'account',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'updated' => '1970-01-03T17:07:10.277Z',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->accounts->persons->retrieve(
            'account_id_123',
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\AccountPerson::class, $result);
    }

    public function testV2CoreAccountsPersonPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/core/accounts/account_id_123/persons/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.core.account_person',
                'account' => 'account',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'updated' => '1970-01-03T17:07:10.277Z',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->accounts->persons->update(
            'account_id_123',
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\AccountPerson::class, $result);
    }

    public function testV2CoreAccountsPersonTokenPost()
    {
        $this->stubRequest(
            'post',
            '/v2/core/accounts/account_id_123/person_tokens',
            [],
            [],
            false,
            [
                'object' => 'v2.core.account_person_token',
                'created' => '1970-01-12T21:42:34.472Z',
                'expires_at' => '1970-01-10T15:36:51.170Z',
                'id' => 'obj_123',
                'livemode' => [],
                'used' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->accounts->personTokens->create(
            'account_id_123',
            []
        );
        self::assertInstanceOf(V2\Core\AccountPersonToken::class, $result);
    }

    public function testV2CoreAccountsPersonTokenGet()
    {
        $this->stubRequest(
            'get',
            '/v2/core/accounts/account_id_123/person_tokens/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.core.account_person_token',
                'created' => '1970-01-12T21:42:34.472Z',
                'expires_at' => '1970-01-10T15:36:51.170Z',
                'id' => 'obj_123',
                'livemode' => [],
                'used' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->accounts->personTokens->retrieve(
            'account_id_123',
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\AccountPersonToken::class, $result);
    }

    public function testV2CoreAccountEvaluationPost()
    {
        $this->stubRequest(
            'post',
            '/v2/core/account_evaluations',
            ['signals' => ['user_affinity']],
            [],
            false,
            [
                'object' => 'v2.core.account_evaluation',
                'created' => '1970-01-12T21:42:34.472Z',
                'evaluations_triggered' => ['0' => 'user_multi_accounting'],
                'id' => 'obj_123',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->accountEvaluations->create([
            'signals' => ['user_affinity'],
        ]);
        self::assertInstanceOf(V2\Core\AccountEvaluation::class, $result);
    }

    public function testV2CoreAccountLinkPost()
    {
        $this->stubRequest(
            'post',
            '/v2/core/account_links',
            [
                'account' => 'account',
                'use_case' => [
                    'account_dashboard' => ['refresh_url' => 'refresh_url'],
                    'account_onboarding' => [
                        'collection_options' => [
                            'fields' => 'eventually_due',
                            'future_requirements' => 'include',
                        ],
                        'refresh_url' => 'refresh_url',
                        'return_url' => 'return_url',
                    ],
                    'account_update' => [
                        'collection_options' => [
                            'fields' => 'eventually_due',
                            'future_requirements' => 'include',
                        ],
                        'refresh_url' => 'refresh_url',
                        'return_url' => 'return_url',
                    ],
                    'recipient_onboarding' => [
                        'collection_options' => [
                            'fields' => 'eventually_due',
                            'future_requirements' => 'include',
                        ],
                        'refresh_url' => 'refresh_url',
                        'return_url' => 'return_url',
                    ],
                    'recipient_update' => [
                        'collection_options' => [
                            'fields' => 'eventually_due',
                            'future_requirements' => 'include',
                        ],
                        'refresh_url' => 'refresh_url',
                        'return_url' => 'return_url',
                    ],
                    'type' => 'account_dashboard',
                ],
            ],
            [],
            false,
            [
                'object' => 'v2.core.account_link',
                'account' => 'account',
                'created' => '1970-01-12T21:42:34.472Z',
                'expires_at' => '1970-01-10T15:36:51.170Z',
                'livemode' => [],
                'url' => 'url',
                'use_case' => ['type' => 'account_dashboard'],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->accountLinks->create([
            'account' => 'account',
            'use_case' => [
                'account_dashboard' => ['refresh_url' => 'refresh_url'],
                'account_onboarding' => [
                    'collection_options' => [
                        'fields' => 'eventually_due',
                        'future_requirements' => 'include',
                    ],
                    'refresh_url' => 'refresh_url',
                    'return_url' => 'return_url',
                ],
                'account_update' => [
                    'collection_options' => [
                        'fields' => 'eventually_due',
                        'future_requirements' => 'include',
                    ],
                    'refresh_url' => 'refresh_url',
                    'return_url' => 'return_url',
                ],
                'recipient_onboarding' => [
                    'collection_options' => [
                        'fields' => 'eventually_due',
                        'future_requirements' => 'include',
                    ],
                    'refresh_url' => 'refresh_url',
                    'return_url' => 'return_url',
                ],
                'recipient_update' => [
                    'collection_options' => [
                        'fields' => 'eventually_due',
                        'future_requirements' => 'include',
                    ],
                    'refresh_url' => 'refresh_url',
                    'return_url' => 'return_url',
                ],
                'type' => 'account_dashboard',
            ],
        ]);
        self::assertInstanceOf(V2\Core\AccountLink::class, $result);
    }

    public function testV2CoreAccountSessionPost()
    {
        $this->stubRequest(
            'post',
            '/v2/core/account_sessions',
            [
                'account' => 'account',
                'components' => [
                    'account_management' => ['enabled' => true],
                    'account_onboarding' => ['enabled' => true],
                    'agentic_commerce_settings' => ['enabled' => true],
                    'app_install' => ['enabled' => true],
                    'app_viewport' => ['enabled' => true],
                    'balance_report' => ['enabled' => true],
                    'balances' => ['enabled' => true],
                    'bills' => ['enabled' => true],
                    'business_profile_management' => ['enabled' => true],
                    'capital_financing' => ['enabled' => true],
                    'capital_financing_application' => ['enabled' => true],
                    'capital_financing_promotion' => ['enabled' => true],
                    'check_scanning' => ['enabled' => true],
                    'disputes_list' => ['enabled' => true],
                    'documents' => ['enabled' => true],
                    'export_tax_transactions' => ['enabled' => true],
                    'financial_account_rewards' => ['enabled' => true],
                    'financial_accounts' => ['enabled' => true],
                    'financial_accounts_transactions' => ['enabled' => true],
                    'instant_payouts_promotion' => ['enabled' => true],
                    'invoice_history' => ['enabled' => true],
                    'issuing_card' => ['enabled' => true],
                    'issuing_cards_list' => ['enabled' => true],
                    'network_cost_passthrough_report' => ['enabled' => true],
                    'notification_banner' => ['enabled' => true],
                    'payment_details' => ['enabled' => true],
                    'payment_disputes' => ['enabled' => true],
                    'payment_method_settings' => ['enabled' => true],
                    'payments' => ['enabled' => true],
                    'payout_details' => ['enabled' => true],
                    'payout_reconciliation_report' => ['enabled' => true],
                    'payouts' => ['enabled' => true],
                    'payouts_list' => ['enabled' => true],
                    'product_tax_code_selector' => ['enabled' => true],
                    'reporting_chart' => ['enabled' => true],
                    'tax_registrations' => ['enabled' => true],
                    'tax_settings' => ['enabled' => true],
                    'tax_threshold_monitoring' => ['enabled' => true],
                    'terminal_hardware_orders' => ['enabled' => true],
                    'terminal_hardware_shop' => ['enabled' => true],
                ],
            ],
            [],
            false,
            [
                'object' => 'v2.core.account_session',
                'account' => 'account',
                'client_secret' => 'client_secret',
                'components' => [
                    'account_management' => [
                        'enabled' => [],
                        'scopes' => [
                            'disable_stripe_user_authentication' => 'enabled',
                            'manage_payout_methods' => 'enabled',
                        ],
                    ],
                    'account_onboarding' => [
                        'enabled' => [],
                        'scopes' => [
                            'disable_stripe_user_authentication' => 'enabled',
                            'manage_payout_methods' => 'enabled',
                        ],
                    ],
                    'agentic_commerce_settings' => [
                        'enabled' => [],
                        'scopes' => [],
                    ],
                    'app_install' => [
                        'enabled' => [],
                        'scopes' => [
                            'allowed_stripe_app_ids' => [
                                '0' => 'allowed_stripe_app_ids',
                            ],
                        ],
                    ],
                    'app_viewport' => [
                        'enabled' => [],
                        'scopes' => [
                            'allowed_stripe_app_ids' => [
                                '0' => 'allowed_stripe_app_ids',
                            ],
                        ],
                    ],
                    'balance_report' => [
                        'enabled' => [],
                        'scopes' => [],
                    ],
                    'balances' => [
                        'enabled' => [],
                        'scopes' => [
                            'create_payout_schedule' => 'enabled',
                            'create_standard_payouts' => 'disabled',
                            'disable_stripe_user_authentication' => 'enabled',
                            'manage_payout_methods' => 'enabled',
                        ],
                    ],
                    'bills' => [
                        'enabled' => [],
                        'scopes' => [
                            'create_outbound_payments' => 'enabled',
                            'disable_stripe_user_authentication' => 'enabled',
                            'manage_bills' => 'disabled',
                        ],
                    ],
                    'business_profile_management' => [
                        'enabled' => [],
                        'scopes' => [],
                    ],
                    'capital_financing' => [
                        'enabled' => [],
                        'scopes' => [],
                    ],
                    'capital_financing_application' => [
                        'enabled' => [],
                        'scopes' => [],
                    ],
                    'capital_financing_promotion' => [
                        'enabled' => [],
                        'scopes' => [],
                    ],
                    'check_scanning' => [
                        'enabled' => [],
                        'scopes' => [
                            'create_us_paper_check_on_application' => 'disabled',
                        ],
                    ],
                    'disputes_list' => [
                        'enabled' => [],
                        'scopes' => [
                            'capture_payments' => 'disabled',
                            'manage_destination_on_behalf_of_charges' => 'enabled',
                            'manage_payment_disputes' => 'disabled',
                            'manage_refund_payments' => 'disabled',
                            'manage_smart_disputes' => 'enabled',
                        ],
                    ],
                    'documents' => [
                        'enabled' => [],
                        'scopes' => [],
                    ],
                    'export_tax_transactions' => [
                        'enabled' => [],
                        'scopes' => [],
                    ],
                    'financial_account_rewards' => [
                        'enabled' => [],
                        'scopes' => [],
                    ],
                    'financial_accounts' => [
                        'enabled' => [],
                        'scopes' => [
                            'create_outbound_payments' => 'enabled',
                            'create_payout_schedule' => 'enabled',
                            'disable_stripe_user_authentication' => 'enabled',
                            'manage_bills' => 'disabled',
                            'manage_issuing_cards' => 'disabled',
                            'manage_payout_methods' => 'enabled',
                        ],
                    ],
                    'financial_accounts_transactions' => [
                        'enabled' => [],
                        'scopes' => [
                            'capture_payments' => 'disabled',
                            'manage_destination_on_behalf_of_charges' => 'enabled',
                            'manage_issuing_cards' => 'disabled',
                            'manage_issuing_disputes' => 'disabled',
                            'manage_payment_disputes' => 'disabled',
                            'manage_refund_payments' => 'disabled',
                        ],
                    ],
                    'instant_payouts_promotion' => [
                        'enabled' => [],
                        'scopes' => [
                            'disable_stripe_user_authentication' => 'enabled',
                            'manage_payout_methods' => 'enabled',
                        ],
                    ],
                    'invoice_history' => [
                        'enabled' => [],
                        'scopes' => [],
                    ],
                    'issuing_card' => [
                        'enabled' => [],
                        'scopes' => [
                            'manage_issuing_cardholders' => 'disabled',
                            'manage_issuing_cards' => 'disabled',
                            'manage_issuing_disputes' => 'disabled',
                            'manage_issuing_spending_controls' => 'disabled',
                        ],
                    ],
                    'issuing_cards_list' => [
                        'enabled' => [],
                        'scopes' => [
                            'disable_stripe_user_authentication' => 'enabled',
                            'manage_issuing_cardholders' => 'disabled',
                            'manage_issuing_cards' => 'disabled',
                            'manage_issuing_disputes' => 'disabled',
                            'manage_issuing_spending_controls' => 'disabled',
                        ],
                    ],
                    'network_cost_passthrough_report' => [
                        'enabled' => [],
                        'scopes' => [],
                    ],
                    'notification_banner' => [
                        'enabled' => [],
                        'scopes' => [
                            'disable_stripe_user_authentication' => 'enabled',
                            'manage_payout_methods' => 'enabled',
                        ],
                    ],
                    'payment_details' => [
                        'enabled' => [],
                        'scopes' => [
                            'capture_payments' => 'disabled',
                            'manage_destination_on_behalf_of_charges' => 'enabled',
                            'manage_payment_disputes' => 'disabled',
                            'manage_refund_payments' => 'disabled',
                            'manage_smart_disputes' => 'enabled',
                        ],
                    ],
                    'payment_disputes' => [
                        'enabled' => [],
                        'scopes' => [
                            'manage_destination_on_behalf_of_charges' => 'enabled',
                            'manage_payment_disputes' => 'disabled',
                            'manage_refund_payments' => 'disabled',
                            'manage_smart_disputes' => 'enabled',
                        ],
                    ],
                    'payment_method_settings' => [
                        'enabled' => [],
                        'scopes' => [
                            'disable_stripe_user_authentication' => 'enabled',
                        ],
                    ],
                    'payments' => [
                        'enabled' => [],
                        'scopes' => [
                            'capture_payments' => 'disabled',
                            'manage_destination_on_behalf_of_charges' => 'enabled',
                            'manage_payment_disputes' => 'disabled',
                            'manage_refund_payments' => 'disabled',
                            'manage_smart_disputes' => 'enabled',
                        ],
                    ],
                    'payout_details' => [
                        'enabled' => [],
                        'scopes' => [],
                    ],
                    'payout_reconciliation_report' => [
                        'enabled' => [],
                        'scopes' => [],
                    ],
                    'payouts' => [
                        'enabled' => [],
                        'scopes' => [
                            'create_payout_schedule' => 'enabled',
                            'create_standard_payouts' => 'disabled',
                            'disable_stripe_user_authentication' => 'enabled',
                            'manage_payout_methods' => 'enabled',
                        ],
                    ],
                    'payouts_list' => [
                        'enabled' => [],
                        'scopes' => [],
                    ],
                    'product_tax_code_selector' => [
                        'enabled' => [],
                        'scopes' => [],
                    ],
                    'reporting_chart' => [
                        'enabled' => [],
                        'scopes' => [],
                    ],
                    'tax_registrations' => [
                        'enabled' => [],
                        'scopes' => [],
                    ],
                    'tax_settings' => [
                        'enabled' => [],
                        'scopes' => [],
                    ],
                    'tax_threshold_monitoring' => [
                        'enabled' => [],
                        'scopes' => [],
                    ],
                    'terminal_hardware_orders' => [
                        'enabled' => [],
                        'scopes' => [],
                    ],
                    'terminal_hardware_shop' => [
                        'enabled' => [],
                        'scopes' => [],
                    ],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'expires_at' => '1970-01-10T15:36:51.170Z',
                'id' => 'obj_123',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->accountSessions->create([
            'account' => 'account',
            'components' => [
                'account_management' => ['enabled' => true],
                'account_onboarding' => ['enabled' => true],
                'agentic_commerce_settings' => ['enabled' => true],
                'app_install' => ['enabled' => true],
                'app_viewport' => ['enabled' => true],
                'balance_report' => ['enabled' => true],
                'balances' => ['enabled' => true],
                'bills' => ['enabled' => true],
                'business_profile_management' => ['enabled' => true],
                'capital_financing' => ['enabled' => true],
                'capital_financing_application' => ['enabled' => true],
                'capital_financing_promotion' => ['enabled' => true],
                'check_scanning' => ['enabled' => true],
                'disputes_list' => ['enabled' => true],
                'documents' => ['enabled' => true],
                'export_tax_transactions' => ['enabled' => true],
                'financial_account_rewards' => ['enabled' => true],
                'financial_accounts' => ['enabled' => true],
                'financial_accounts_transactions' => ['enabled' => true],
                'instant_payouts_promotion' => ['enabled' => true],
                'invoice_history' => ['enabled' => true],
                'issuing_card' => ['enabled' => true],
                'issuing_cards_list' => ['enabled' => true],
                'network_cost_passthrough_report' => ['enabled' => true],
                'notification_banner' => ['enabled' => true],
                'payment_details' => ['enabled' => true],
                'payment_disputes' => ['enabled' => true],
                'payment_method_settings' => ['enabled' => true],
                'payments' => ['enabled' => true],
                'payout_details' => ['enabled' => true],
                'payout_reconciliation_report' => ['enabled' => true],
                'payouts' => ['enabled' => true],
                'payouts_list' => ['enabled' => true],
                'product_tax_code_selector' => ['enabled' => true],
                'reporting_chart' => ['enabled' => true],
                'tax_registrations' => ['enabled' => true],
                'tax_settings' => ['enabled' => true],
                'tax_threshold_monitoring' => ['enabled' => true],
                'terminal_hardware_orders' => ['enabled' => true],
                'terminal_hardware_shop' => ['enabled' => true],
            ],
        ]);
        self::assertInstanceOf(V2\Core\AccountSession::class, $result);
    }

    public function testV2CoreAccountTokenPost()
    {
        $this->stubRequest(
            'post',
            '/v2/core/account_tokens',
            [],
            [],
            false,
            [
                'object' => 'v2.core.account_token',
                'created' => '1970-01-12T21:42:34.472Z',
                'expires_at' => '1970-01-10T15:36:51.170Z',
                'id' => 'obj_123',
                'livemode' => [],
                'used' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->accountTokens->create([]);
        self::assertInstanceOf(V2\Core\AccountToken::class, $result);
    }

    public function testV2CoreAccountTokenGet()
    {
        $this->stubRequest(
            'get',
            '/v2/core/account_tokens/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.core.account_token',
                'created' => '1970-01-12T21:42:34.472Z',
                'expires_at' => '1970-01-10T15:36:51.170Z',
                'id' => 'obj_123',
                'livemode' => [],
                'used' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->accountTokens->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\AccountToken::class, $result);
    }

    public function testV2CoreApprovalRequestGet()
    {
        $this->stubRequest(
            'get',
            '/v2/core/approval_requests',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.core.approval_request',
                        'action' => 'refund.create',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'expires_at' => '1970-01-10T15:36:51.170Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'requested_by' => ['type' => 'api_key'],
                        'status' => 'failed',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->approvalRequests->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Core\ApprovalRequest::class, $result->data[0]);
    }

    public function testV2CoreApprovalRequestGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/core/approval_requests/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.core.approval_request',
                'action' => 'refund.create',
                'created' => '1970-01-12T21:42:34.472Z',
                'expires_at' => '1970-01-10T15:36:51.170Z',
                'id' => 'obj_123',
                'livemode' => [],
                'requested_by' => ['type' => 'api_key'],
                'status' => 'failed',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->approvalRequests->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\ApprovalRequest::class, $result);
    }

    public function testV2CoreApprovalRequestPost()
    {
        $this->stubRequest(
            'post',
            '/v2/core/approval_requests/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.core.approval_request',
                'action' => 'refund.create',
                'created' => '1970-01-12T21:42:34.472Z',
                'expires_at' => '1970-01-10T15:36:51.170Z',
                'id' => 'obj_123',
                'livemode' => [],
                'requested_by' => ['type' => 'api_key'],
                'status' => 'failed',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->approvalRequests->update(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\ApprovalRequest::class, $result);
    }

    public function testV2CoreApprovalRequestPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/core/approval_requests/id_123/cancel',
            [],
            [],
            false,
            [
                'object' => 'v2.core.approval_request',
                'action' => 'refund.create',
                'created' => '1970-01-12T21:42:34.472Z',
                'expires_at' => '1970-01-10T15:36:51.170Z',
                'id' => 'obj_123',
                'livemode' => [],
                'requested_by' => ['type' => 'api_key'],
                'status' => 'failed',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->approvalRequests->cancel(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\ApprovalRequest::class, $result);
    }

    public function testV2CoreBatchJobPost()
    {
        $this->stubRequest(
            'post',
            '/v2/core/batch_jobs',
            [
                'endpoint' => [
                    'http_method' => 'delete',
                    'path' => '/v1/products',
                ],
                'skip_validation' => true,
            ],
            [],
            false,
            [
                'object' => 'v2.core.batch_job',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'metadata' => ['key' => 'metadata'],
                'skip_validation' => [],
                'status' => 'batch_failed',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->batchJobs->create([
            'endpoint' => [
                'http_method' => 'delete',
                'path' => '/v1/products',
            ],
            'skip_validation' => true,
        ]);
        self::assertInstanceOf(V2\Core\BatchJob::class, $result);
    }

    public function testV2CoreBatchJobGet()
    {
        $this->stubRequest(
            'get',
            '/v2/core/batch_jobs/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.core.batch_job',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'metadata' => ['key' => 'metadata'],
                'skip_validation' => [],
                'status' => 'batch_failed',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->batchJobs->retrieve('id_123', []);
        self::assertInstanceOf(V2\Core\BatchJob::class, $result);
    }

    public function testV2CoreBatchJobPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/core/batch_jobs/id_123/cancel',
            [],
            [],
            false,
            [
                'object' => 'v2.core.batch_job',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'metadata' => ['key' => 'metadata'],
                'skip_validation' => [],
                'status' => 'batch_failed',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->batchJobs->cancel('id_123', []);
        self::assertInstanceOf(V2\Core\BatchJob::class, $result);
    }

    public function testV2CoreClaimableSandboxPost()
    {
        $this->stubRequest(
            'post',
            '/v2/core/claimable_sandboxes',
            [
                'enable_mcp_access' => true,
                'onboarding_link_details' => [
                    'refresh_url' => 'refresh_url',
                    'return_url' => 'return_url',
                ],
                'prefill' => [
                    'country' => 'country',
                    'email' => 'email',
                    'name' => 'name',
                ],
            ],
            [],
            false,
            [
                'object' => 'v2.core.claimable_sandbox',
                'channel' => 'testing',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'prefill' => [
                    'country' => 'country',
                    'email' => 'email',
                    'name' => 'name',
                ],
                'sandbox_details' => ['account' => 'account'],
                'status' => 'live',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->claimableSandboxes->create([
            'enable_mcp_access' => true,
            'onboarding_link_details' => [
                'refresh_url' => 'refresh_url',
                'return_url' => 'return_url',
            ],
            'prefill' => [
                'country' => 'country',
                'email' => 'email',
                'name' => 'name',
            ],
        ]);
        self::assertInstanceOf(V2\Core\ClaimableSandbox::class, $result);
    }

    public function testV2CoreClaimableSandboxGet()
    {
        $this->stubRequest(
            'get',
            '/v2/core/claimable_sandboxes/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.core.claimable_sandbox',
                'channel' => 'testing',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'prefill' => [
                    'country' => 'country',
                    'email' => 'email',
                    'name' => 'name',
                ],
                'sandbox_details' => ['account' => 'account'],
                'status' => 'live',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->claimableSandboxes->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\ClaimableSandbox::class, $result);
    }

    public function testV2CoreClaimableSandboxPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/core/claimable_sandboxes/id_123/renew_onboarding_link',
            [],
            [],
            false,
            [
                'object' => 'v2.core.claimable_sandbox',
                'channel' => 'testing',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'prefill' => [
                    'country' => 'country',
                    'email' => 'email',
                    'name' => 'name',
                ],
                'sandbox_details' => ['account' => 'account'],
                'status' => 'live',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->claimableSandboxes->renewOnboardingLink(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\ClaimableSandbox::class, $result);
    }

    public function testV2CoreConnectionSessionPost()
    {
        $this->stubRequest(
            'post',
            '/v2/core/connection_sessions',
            ['account' => 'account'],
            [],
            false,
            [
                'object' => 'v2.core.connection_session',
                'account' => 'account',
                'client_secret' => 'client_secret',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->connectionSessions->create([
            'account' => 'account',
        ]);
        self::assertInstanceOf(V2\Core\ConnectionSession::class, $result);
    }

    public function testV2CoreConnectionSessionGet()
    {
        $this->stubRequest(
            'get',
            '/v2/core/connection_sessions/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.core.connection_session',
                'account' => 'account',
                'client_secret' => 'client_secret',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->connectionSessions->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\ConnectionSession::class, $result);
    }

    public function testV2CoreEventGet()
    {
        $this->stubRequest(
            'get',
            '/v2/core/events',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.core.event',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'type' => 'type',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->events->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Core\Event::class, $result->data[0]);
    }

    public function testV2CoreEventGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/core/events/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.core.event',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'type' => 'type',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->events->retrieve('id_123', []);
        self::assertInstanceOf(V2\Core\Event::class, $result);
    }

    public function testV2CoreEventDestinationGet()
    {
        $this->stubRequest(
            'get',
            '/v2/core/event_destinations',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.core.event_destination',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'description' => 'description',
                        'enabled_events' => ['0' => 'enabled_events'],
                        'event_filters' => [
                            'key' => [
                                'language' => 'typescript',
                                'typescript' => ['source' => 'source'],
                            ],
                        ],
                        'event_payload' => 'thin',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'name' => 'name',
                        'status' => 'disabled',
                        'type' => 'amazon_eventbridge',
                        'updated' => '1970-01-03T17:07:10.277Z',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->eventDestinations->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Core\EventDestination::class, $result->data[0]);
    }

    public function testV2CoreEventDestinationPost()
    {
        $this->stubRequest(
            'post',
            '/v2/core/event_destinations',
            [
                'enabled_events' => ['enabled_events'],
                'event_payload' => 'thin',
                'name' => 'name',
                'type' => 'amazon_eventbridge',
            ],
            [],
            false,
            [
                'object' => 'v2.core.event_destination',
                'created' => '1970-01-12T21:42:34.472Z',
                'description' => 'description',
                'enabled_events' => ['0' => 'enabled_events'],
                'event_filters' => [
                    'key' => [
                        'language' => 'typescript',
                        'typescript' => ['source' => 'source'],
                    ],
                ],
                'event_payload' => 'thin',
                'id' => 'obj_123',
                'livemode' => [],
                'name' => 'name',
                'status' => 'disabled',
                'type' => 'amazon_eventbridge',
                'updated' => '1970-01-03T17:07:10.277Z',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->eventDestinations->create([
            'enabled_events' => ['enabled_events'],
            'event_payload' => 'thin',
            'name' => 'name',
            'type' => 'amazon_eventbridge',
        ]);
        self::assertInstanceOf(V2\Core\EventDestination::class, $result);
    }

    public function testV2CoreEventDestinationDelete()
    {
        $this->stubRequest(
            'delete',
            '/v2/core/event_destinations/id_123',
            [],
            [],
            false,
            [
                'id' => 'abc_123',
                'object' => 'some.object.tag',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->eventDestinations->delete(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\DeletedObject::class, $result);
    }

    public function testV2CoreEventDestinationGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/core/event_destinations/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.core.event_destination',
                'created' => '1970-01-12T21:42:34.472Z',
                'description' => 'description',
                'enabled_events' => ['0' => 'enabled_events'],
                'event_filters' => [
                    'key' => [
                        'language' => 'typescript',
                        'typescript' => ['source' => 'source'],
                    ],
                ],
                'event_payload' => 'thin',
                'id' => 'obj_123',
                'livemode' => [],
                'name' => 'name',
                'status' => 'disabled',
                'type' => 'amazon_eventbridge',
                'updated' => '1970-01-03T17:07:10.277Z',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->eventDestinations->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\EventDestination::class, $result);
    }

    public function testV2CoreEventDestinationPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/core/event_destinations/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.core.event_destination',
                'created' => '1970-01-12T21:42:34.472Z',
                'description' => 'description',
                'enabled_events' => ['0' => 'enabled_events'],
                'event_filters' => [
                    'key' => [
                        'language' => 'typescript',
                        'typescript' => ['source' => 'source'],
                    ],
                ],
                'event_payload' => 'thin',
                'id' => 'obj_123',
                'livemode' => [],
                'name' => 'name',
                'status' => 'disabled',
                'type' => 'amazon_eventbridge',
                'updated' => '1970-01-03T17:07:10.277Z',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->eventDestinations->update(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\EventDestination::class, $result);
    }

    public function testV2CoreEventDestinationPost3()
    {
        $this->stubRequest(
            'post',
            '/v2/core/event_destinations/id_123/disable',
            [],
            [],
            false,
            [
                'object' => 'v2.core.event_destination',
                'created' => '1970-01-12T21:42:34.472Z',
                'description' => 'description',
                'enabled_events' => ['0' => 'enabled_events'],
                'event_filters' => [
                    'key' => [
                        'language' => 'typescript',
                        'typescript' => ['source' => 'source'],
                    ],
                ],
                'event_payload' => 'thin',
                'id' => 'obj_123',
                'livemode' => [],
                'name' => 'name',
                'status' => 'disabled',
                'type' => 'amazon_eventbridge',
                'updated' => '1970-01-03T17:07:10.277Z',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->eventDestinations->disable(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\EventDestination::class, $result);
    }

    public function testV2CoreEventDestinationPost4()
    {
        $this->stubRequest(
            'post',
            '/v2/core/event_destinations/id_123/enable',
            [],
            [],
            false,
            [
                'object' => 'v2.core.event_destination',
                'created' => '1970-01-12T21:42:34.472Z',
                'description' => 'description',
                'enabled_events' => ['0' => 'enabled_events'],
                'event_filters' => [
                    'key' => [
                        'language' => 'typescript',
                        'typescript' => ['source' => 'source'],
                    ],
                ],
                'event_payload' => 'thin',
                'id' => 'obj_123',
                'livemode' => [],
                'name' => 'name',
                'status' => 'disabled',
                'type' => 'amazon_eventbridge',
                'updated' => '1970-01-03T17:07:10.277Z',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->eventDestinations->enable(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\EventDestination::class, $result);
    }

    public function testV2CoreEventDestinationPost5()
    {
        $this->stubRequest(
            'post',
            '/v2/core/event_destinations/id_123/ping',
            [],
            [],
            false,
            [
                'object' => 'v2.core.event',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'type' => 'type',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->eventDestinations->ping(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\Event::class, $result);
    }

    public function testV2CoreFeeBatchGet()
    {
        $this->stubRequest(
            'get',
            '/v2/core/fee_batches',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.core.fee_batch',
                        'amount' => [
                            'currency' => 'usd',
                            'value' => 'value',
                        ],
                        'collected_by' => [
                            'type' => 'shared_payment_token_issuer',
                        ],
                        'collection_records' => [
                            '0' => [
                                'amount' => [
                                    'currency' => 'usd',
                                    'value' => 'value',
                                ],
                                'type' => 'balance_transaction',
                            ],
                        ],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'status' => 'billed',
                        'status_transitions' => [],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->feeBatches->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Core\FeeBatch::class, $result->data[0]);
    }

    public function testV2CoreFeeBatchGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/core/fee_batches/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.core.fee_batch',
                'amount' => [
                    'currency' => 'usd',
                    'value' => 'value',
                ],
                'collected_by' => ['type' => 'shared_payment_token_issuer'],
                'collection_records' => [
                    '0' => [
                        'amount' => [
                            'currency' => 'usd',
                            'value' => 'value',
                        ],
                        'type' => 'balance_transaction',
                    ],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'billed',
                'status_transitions' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->feeBatches->retrieve('id_123', []);
        self::assertInstanceOf(V2\Core\FeeBatch::class, $result);
    }

    public function testV2CoreFeeEntryGet()
    {
        $this->stubRequest(
            'get',
            '/v2/core/fee_entries',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.core.fee_entry',
                        'amount' => [
                            'currency' => 'usd',
                            'value' => 'value',
                        ],
                        'charged_by' => [
                            'type' => 'shared_payment_token_issuer',
                        ],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'incurred_by' => [
                            'id' => 'obj_123',
                            'type' => 'type',
                        ],
                        'livemode' => [],
                        'reason' => 'reprice',
                        'status' => 'assessed',
                        'type' => 'referral_fee',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->feeEntries->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Core\FeeEntry::class, $result->data[0]);
    }

    public function testV2CoreFeeEntryGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/core/fee_entries/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.core.fee_entry',
                'amount' => [
                    'currency' => 'usd',
                    'value' => 'value',
                ],
                'charged_by' => ['type' => 'shared_payment_token_issuer'],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'incurred_by' => [
                    'id' => 'obj_123',
                    'type' => 'type',
                ],
                'livemode' => [],
                'reason' => 'reprice',
                'status' => 'assessed',
                'type' => 'referral_fee',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->feeEntries->retrieve('id_123', []);
        self::assertInstanceOf(V2\Core\FeeEntry::class, $result);
    }

    public function testV2CoreHealthAlertGet()
    {
        $this->stubRequest(
            'get',
            '/v2/core/health/alerts',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.core.health.alert',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'documentation_links' => [
                            '0' => [
                                'label' => 'label',
                                'url' => 'url',
                            ],
                        ],
                        'grouping_key' => 'grouping_key',
                        'grouping_type' => 'incident',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'severity' => 'non_critical',
                        'started_at' => '1970-01-19T03:34:50.959Z',
                        'status' => 'open',
                        'summary' => 'summary',
                        'type' => 'meter_event_summaries_delayed',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->health->alerts->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Core\Health\Alert::class, $result->data[0]);
    }

    public function testV2CoreHealthAlertGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/core/health/alerts/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.core.health.alert',
                'created' => '1970-01-12T21:42:34.472Z',
                'documentation_links' => [
                    '0' => [
                        'label' => 'label',
                        'url' => 'url',
                    ],
                ],
                'grouping_key' => 'grouping_key',
                'grouping_type' => 'incident',
                'id' => 'obj_123',
                'livemode' => [],
                'severity' => 'non_critical',
                'started_at' => '1970-01-19T03:34:50.959Z',
                'status' => 'open',
                'summary' => 'summary',
                'type' => 'meter_event_summaries_delayed',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->health->alerts->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\Health\Alert::class, $result);
    }

    public function testV2CoreHealthAlertsHistoryGet()
    {
        $this->stubRequest(
            'get',
            '/v2/core/health/alerts/id_123/history',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.core.health.alert_history_entry',
                        'at' => '1970-01-01T00:00:03.123Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'transition' => 'impact_updated',
                        'type' => 'meter_event_summaries_delayed',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->health->alerts->history->all(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Core\Health\AlertHistoryEntry::class, $result->data[0]);
    }

    public function testV2CoreVaultGbBankAccountGet()
    {
        $this->stubRequest(
            'get',
            '/v2/core/vault/gb_bank_accounts',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.core.vault.gb_bank_account',
                        'archived' => [],
                        'bank_account_type' => 'savings',
                        'bank_name' => 'bank_name',
                        'confirmation_of_payee' => [
                            'result' => [
                                'created' => '1970-01-12T21:42:34.472Z',
                                'match_result' => 'unavailable',
                                'matched' => [],
                                'message' => 'message',
                                'provided' => [
                                    'business_type' => 'personal',
                                    'name' => 'name',
                                ],
                            ],
                            'status' => 'awaiting_acknowledgement',
                        ],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'last4' => 'last4',
                        'livemode' => [],
                        'restricted' => [],
                        'supported_currencies' => [
                            '0' => 'supported_currencies',
                        ],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->vault->gbBankAccounts->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Core\Vault\GbBankAccount::class, $result->data[0]);
    }

    public function testV2CoreVaultGbBankAccountPost()
    {
        $this->stubRequest(
            'post',
            '/v2/core/vault/gb_bank_accounts',
            ['currency' => 'usd'],
            [],
            false,
            [
                'object' => 'v2.core.vault.gb_bank_account',
                'archived' => [],
                'bank_account_type' => 'savings',
                'bank_name' => 'bank_name',
                'confirmation_of_payee' => [
                    'result' => [
                        'created' => '1970-01-12T21:42:34.472Z',
                        'match_result' => 'unavailable',
                        'matched' => [],
                        'message' => 'message',
                        'provided' => [
                            'business_type' => 'personal',
                            'name' => 'name',
                        ],
                    ],
                    'status' => 'awaiting_acknowledgement',
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'last4' => 'last4',
                'livemode' => [],
                'restricted' => [],
                'supported_currencies' => ['0' => 'supported_currencies'],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->vault->gbBankAccounts->create([
            'currency' => 'usd',
        ]);
        self::assertInstanceOf(V2\Core\Vault\GbBankAccount::class, $result);
    }

    public function testV2CoreVaultGbBankAccountGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/core/vault/gb_bank_accounts/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.core.vault.gb_bank_account',
                'archived' => [],
                'bank_account_type' => 'savings',
                'bank_name' => 'bank_name',
                'confirmation_of_payee' => [
                    'result' => [
                        'created' => '1970-01-12T21:42:34.472Z',
                        'match_result' => 'unavailable',
                        'matched' => [],
                        'message' => 'message',
                        'provided' => [
                            'business_type' => 'personal',
                            'name' => 'name',
                        ],
                    ],
                    'status' => 'awaiting_acknowledgement',
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'last4' => 'last4',
                'livemode' => [],
                'restricted' => [],
                'supported_currencies' => ['0' => 'supported_currencies'],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->vault->gbBankAccounts->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\Vault\GbBankAccount::class, $result);
    }

    public function testV2CoreVaultGbBankAccountPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/core/vault/gb_bank_accounts/id_123/archive',
            [],
            [],
            false,
            [
                'object' => 'v2.core.vault.gb_bank_account',
                'archived' => [],
                'bank_account_type' => 'savings',
                'bank_name' => 'bank_name',
                'confirmation_of_payee' => [
                    'result' => [
                        'created' => '1970-01-12T21:42:34.472Z',
                        'match_result' => 'unavailable',
                        'matched' => [],
                        'message' => 'message',
                        'provided' => [
                            'business_type' => 'personal',
                            'name' => 'name',
                        ],
                    ],
                    'status' => 'awaiting_acknowledgement',
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'last4' => 'last4',
                'livemode' => [],
                'restricted' => [],
                'supported_currencies' => ['0' => 'supported_currencies'],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->vault->gbBankAccounts->archive(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\Vault\GbBankAccount::class, $result);
    }

    public function testV2CoreVaultGbBankAccountPost3()
    {
        $this->stubRequest(
            'post',
            '/v2/core/vault/gb_bank_accounts/id_123/unarchive',
            [],
            [],
            false,
            [
                'object' => 'v2.core.vault.gb_bank_account',
                'archived' => [],
                'bank_account_type' => 'savings',
                'bank_name' => 'bank_name',
                'confirmation_of_payee' => [
                    'result' => [
                        'created' => '1970-01-12T21:42:34.472Z',
                        'match_result' => 'unavailable',
                        'matched' => [],
                        'message' => 'message',
                        'provided' => [
                            'business_type' => 'personal',
                            'name' => 'name',
                        ],
                    ],
                    'status' => 'awaiting_acknowledgement',
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'last4' => 'last4',
                'livemode' => [],
                'restricted' => [],
                'supported_currencies' => ['0' => 'supported_currencies'],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->vault->gbBankAccounts->unarchive(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\Vault\GbBankAccount::class, $result);
    }

    public function testV2CoreVaultNetworkTokenPost()
    {
        $this->stubRequest(
            'post',
            '/v2/core/vault/network_tokens',
            ['type' => 'card'],
            [],
            false,
            [
                'object' => 'v2.core.vault.network_token',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'origin' => 'card_on_file',
                'status' => 'active',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->vault->networkTokens->create([
            'type' => 'card',
        ]);
        self::assertInstanceOf(V2\Core\Vault\NetworkToken::class, $result);
    }

    public function testV2CoreVaultNetworkTokenPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/core/vault/network_tokens/create_from_credential',
            ['type' => 'card'],
            [],
            false,
            [
                'object' => 'v2.core.vault.network_token',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'origin' => 'card_on_file',
                'status' => 'active',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->vault->networkTokens->createFromCredential([
            'type' => 'card',
        ]);
        self::assertInstanceOf(V2\Core\Vault\NetworkToken::class, $result);
    }

    public function testV2CoreVaultNetworkTokenGet()
    {
        $this->stubRequest(
            'get',
            '/v2/core/vault/network_tokens/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.core.vault.network_token',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'origin' => 'card_on_file',
                'status' => 'active',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->vault->networkTokens->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\Vault\NetworkToken::class, $result);
    }

    public function testV2CoreVaultNetworkTokenPost3()
    {
        $this->stubRequest(
            'post',
            '/v2/core/vault/network_tokens/id_123/generate_cryptogram',
            [],
            [],
            false,
            [
                'object' => 'v2.core.vault.network_token',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'origin' => 'card_on_file',
                'status' => 'active',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->vault->networkTokens->generateCryptogram(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\Vault\NetworkToken::class, $result);
    }

    public function testV2CoreVaultOutboundRouteGet()
    {
        $this->stubRequest(
            'get',
            '/v2/core/vault/outbound_routes',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.core.vault.outbound_route',
                        'content_type' => 'FORM_URLENCODED',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'host' => 'host',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'name' => 'name',
                        'operation' => ['type' => 'POST'],
                        'proxy_url' => 'proxy_url',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->vault->outboundRoutes->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Core\Vault\OutboundRoute::class, $result->data[0]);
    }

    public function testV2CoreVaultOutboundRoutePost()
    {
        $this->stubRequest(
            'post',
            '/v2/core/vault/outbound_routes',
            [
                'content_type' => 'FORM_URLENCODED',
                'host' => 'host',
                'name' => 'name',
                'operation' => ['type' => 'POST'],
            ],
            [],
            false,
            [
                'object' => 'v2.core.vault.outbound_route',
                'content_type' => 'FORM_URLENCODED',
                'created' => '1970-01-12T21:42:34.472Z',
                'host' => 'host',
                'id' => 'obj_123',
                'livemode' => [],
                'name' => 'name',
                'operation' => ['type' => 'POST'],
                'proxy_url' => 'proxy_url',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->vault->outboundRoutes->create([
            'content_type' => 'FORM_URLENCODED',
            'host' => 'host',
            'name' => 'name',
            'operation' => ['type' => 'POST'],
        ]);
        self::assertInstanceOf(V2\Core\Vault\OutboundRoute::class, $result);
    }

    public function testV2CoreVaultOutboundRouteDelete()
    {
        $this->stubRequest(
            'delete',
            '/v2/core/vault/outbound_routes/id_123',
            [],
            [],
            false,
            [
                'id' => 'abc_123',
                'object' => 'some.object.tag',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->vault->outboundRoutes->delete(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\DeletedObject::class, $result);
    }

    public function testV2CoreVaultOutboundRouteGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/core/vault/outbound_routes/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.core.vault.outbound_route',
                'content_type' => 'FORM_URLENCODED',
                'created' => '1970-01-12T21:42:34.472Z',
                'host' => 'host',
                'id' => 'obj_123',
                'livemode' => [],
                'name' => 'name',
                'operation' => ['type' => 'POST'],
                'proxy_url' => 'proxy_url',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->vault->outboundRoutes->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\Vault\OutboundRoute::class, $result);
    }

    public function testV2CoreVaultOutboundRoutePost2()
    {
        $this->stubRequest(
            'post',
            '/v2/core/vault/outbound_routes/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.core.vault.outbound_route',
                'content_type' => 'FORM_URLENCODED',
                'created' => '1970-01-12T21:42:34.472Z',
                'host' => 'host',
                'id' => 'obj_123',
                'livemode' => [],
                'name' => 'name',
                'operation' => ['type' => 'POST'],
                'proxy_url' => 'proxy_url',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->vault->outboundRoutes->update(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\Vault\OutboundRoute::class, $result);
    }

    public function testV2CoreVaultUsBankAccountGet()
    {
        $this->stubRequest(
            'get',
            '/v2/core/vault/us_bank_accounts',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.core.vault.us_bank_account',
                        'archived' => [],
                        'bank_account_type' => 'savings',
                        'bank_name' => 'bank_name',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'last4' => 'last4',
                        'livemode' => [],
                        'restricted' => [],
                        'supported_currencies' => [
                            '0' => 'supported_currencies',
                        ],
                        'verification' => ['status' => 'verification_failed'],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->vault->usBankAccounts->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Core\Vault\UsBankAccount::class, $result->data[0]);
    }

    public function testV2CoreVaultUsBankAccountPost()
    {
        $this->stubRequest(
            'post',
            '/v2/core/vault/us_bank_accounts',
            ['account_number' => 'account_number', 'currency' => 'usd'],
            [],
            false,
            [
                'object' => 'v2.core.vault.us_bank_account',
                'archived' => [],
                'bank_account_type' => 'savings',
                'bank_name' => 'bank_name',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'last4' => 'last4',
                'livemode' => [],
                'restricted' => [],
                'supported_currencies' => ['0' => 'supported_currencies'],
                'verification' => ['status' => 'verification_failed'],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->vault->usBankAccounts->create([
            'account_number' => 'account_number',
            'currency' => 'usd',
        ]);
        self::assertInstanceOf(V2\Core\Vault\UsBankAccount::class, $result);
    }

    public function testV2CoreVaultUsBankAccountGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/core/vault/us_bank_accounts/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.core.vault.us_bank_account',
                'archived' => [],
                'bank_account_type' => 'savings',
                'bank_name' => 'bank_name',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'last4' => 'last4',
                'livemode' => [],
                'restricted' => [],
                'supported_currencies' => ['0' => 'supported_currencies'],
                'verification' => ['status' => 'verification_failed'],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->vault->usBankAccounts->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\Vault\UsBankAccount::class, $result);
    }

    public function testV2CoreVaultUsBankAccountPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/core/vault/us_bank_accounts/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.core.vault.us_bank_account',
                'archived' => [],
                'bank_account_type' => 'savings',
                'bank_name' => 'bank_name',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'last4' => 'last4',
                'livemode' => [],
                'restricted' => [],
                'supported_currencies' => ['0' => 'supported_currencies'],
                'verification' => ['status' => 'verification_failed'],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->vault->usBankAccounts->update(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\Vault\UsBankAccount::class, $result);
    }

    public function testV2CoreVaultUsBankAccountPost3()
    {
        $this->stubRequest(
            'post',
            '/v2/core/vault/us_bank_accounts/id_123/archive',
            [],
            [],
            false,
            [
                'object' => 'v2.core.vault.us_bank_account',
                'archived' => [],
                'bank_account_type' => 'savings',
                'bank_name' => 'bank_name',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'last4' => 'last4',
                'livemode' => [],
                'restricted' => [],
                'supported_currencies' => ['0' => 'supported_currencies'],
                'verification' => ['status' => 'verification_failed'],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->vault->usBankAccounts->archive(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\Vault\UsBankAccount::class, $result);
    }

    public function testV2CoreVaultUsBankAccountPost4()
    {
        $this->stubRequest(
            'post',
            '/v2/core/vault/us_bank_accounts/id_123/confirm_microdeposits',
            [],
            [],
            false,
            [
                'object' => 'v2.core.vault.us_bank_account',
                'archived' => [],
                'bank_account_type' => 'savings',
                'bank_name' => 'bank_name',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'last4' => 'last4',
                'livemode' => [],
                'restricted' => [],
                'supported_currencies' => ['0' => 'supported_currencies'],
                'verification' => ['status' => 'verification_failed'],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->vault->usBankAccounts->confirmMicrodeposits(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\Vault\UsBankAccount::class, $result);
    }

    public function testV2CoreVaultUsBankAccountPost5()
    {
        $this->stubRequest(
            'post',
            '/v2/core/vault/us_bank_accounts/id_123/send_microdeposits',
            [],
            [],
            false,
            [
                'object' => 'v2.core.vault.us_bank_account',
                'archived' => [],
                'bank_account_type' => 'savings',
                'bank_name' => 'bank_name',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'last4' => 'last4',
                'livemode' => [],
                'restricted' => [],
                'supported_currencies' => ['0' => 'supported_currencies'],
                'verification' => ['status' => 'verification_failed'],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->vault->usBankAccounts->sendMicrodeposits(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\Vault\UsBankAccount::class, $result);
    }

    public function testV2CoreVaultUsBankAccountPost6()
    {
        $this->stubRequest(
            'post',
            '/v2/core/vault/us_bank_accounts/id_123/unarchive',
            [],
            [],
            false,
            [
                'object' => 'v2.core.vault.us_bank_account',
                'archived' => [],
                'bank_account_type' => 'savings',
                'bank_name' => 'bank_name',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'last4' => 'last4',
                'livemode' => [],
                'restricted' => [],
                'supported_currencies' => ['0' => 'supported_currencies'],
                'verification' => ['status' => 'verification_failed'],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->core->vault->usBankAccounts->unarchive(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Core\Vault\UsBankAccount::class, $result);
    }

    public function testV2DataAnalyticsMetricQueryPost()
    {
        $this->stubRequest(
            'post',
            '/v2/data/analytics/metric_query',
            [
                'ends_at' => '1970-01-19T14:12:09.638Z',
                'granularity' => 'week',
                'metrics' => [
                    [
                        'id' => 'obj_123',
                        'name' => 'name',
                    ],
                ],
                'starts_at' => '1970-01-25T15:13:01.215Z',
            ],
            [],
            false,
            [
                'object' => 'v2.data.analytics.metric_query_result',
                'created' => '1970-01-12T21:42:34.472Z',
                'data' => [
                    '0' => [
                        'dimensions' => ['key' => 'dimensions'],
                        'id' => 'obj_123',
                        'results' => [
                            '0' => [
                                'metric' => 'metric',
                                'name' => 'name',
                                'value' => '111972721',
                            ],
                        ],
                        'timestamp' => '1970-01-01T15:18:46.294Z',
                    ],
                ],
                'id' => 'obj_123',
                'livemode' => [],
                'refreshed_at' => '1970-01-01T11:25:45.896Z',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->data->analytics->metricQuery->create([
            'ends_at' => '1970-01-19T14:12:09.638Z',
            'granularity' => 'week',
            'metrics' => [
                [
                    'id' => 'obj_123',
                    'name' => 'name',
                ],
            ],
            'starts_at' => '1970-01-25T15:13:01.215Z',
        ]);
        self::assertInstanceOf(V2\Data\Analytics\MetricQueryResult::class, $result);
    }

    public function testV2DataOperationSearchPostRequired()
    {
        $this->stubRequest(
            'post',
            '/v2/data/operations/search',
            ['query' => 'query'],
            [],
            false,
            [
                'object' => 'v2.data.search_result_list',
                'context' => [
                    'business_concepts' => [
                        '0' => [
                            'definition' => 'definition',
                            'term' => 'term',
                        ],
                    ],
                    'domain' => 'domain',
                    'guidance' => 'guidance',
                ],
                'data' => [
                    '0' => [
                        'description' => 'description',
                        'execution_spec' => [
                            'execution_url' => 'execution_url',
                            'http_method' => 'GET',
                            'id' => 'obj_123',
                        ],
                        'extended_description' => 'extended_description',
                        'id' => 'obj_123',
                        'name' => 'name',
                        'object_type' => 'object_type',
                        'reference_url' => 'reference_url',
                        'refreshed_at' => '1970-01-01T11:25:45.896Z',
                        'relevance_score' => '1104594632',
                        'catalog' => 'schemas',
                        'schemas' => [
                            'columns' => [
                                '0' => [
                                    'description' => 'description',
                                    'foreign_keys_from' => [
                                        '0' => [
                                            'column' => 'column',
                                            'schema' => 'schema',
                                            'schema_name' => 'schema_name',
                                        ],
                                    ],
                                    'foreign_keys_to' => [
                                        '0' => [
                                            'column' => 'column',
                                            'schema' => 'schema',
                                            'schema_name' => 'schema_name',
                                        ],
                                    ],
                                    'is_primary_key' => [],
                                    'name' => 'name',
                                    'type' => 'bigint',
                                ],
                            ],
                            'dataset' => 'analytical',
                            'relevant_reports' => [
                                '0' => [
                                    'description' => 'description',
                                    'id' => 'obj_123',
                                    'name' => 'name',
                                    'reference_url' => 'reference_url',
                                ],
                            ],
                        ],
                    ],
                ],
                'livemode' => [],
                'next_page_url' => 'next_page_url',
                'previous_page_url' => 'previous_page_url',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->data->operations->search([
            'query' => 'query',
        ]);
        self::assertInstanceOf(V2\Data\SearchResultList::class, $result);
    }

    public function testV2DataOperationSearchPostAll()
    {
        $this->stubRequest(
            'post',
            '/v2/data/operations/search',
            [
                'catalogs' => ['schemas'],
                'limit' => 102976443,
                'page' => 'page',
                'query' => 'query',
            ],
            [],
            false,
            [
                'object' => 'v2.data.search_result_list',
                'context' => [
                    'business_concepts' => [
                        '0' => [
                            'definition' => 'definition',
                            'term' => 'term',
                        ],
                    ],
                    'domain' => 'domain',
                    'guidance' => 'guidance',
                ],
                'data' => [
                    '0' => [
                        'description' => 'description',
                        'execution_spec' => [
                            'execution_url' => 'execution_url',
                            'http_method' => 'GET',
                            'id' => 'obj_123',
                        ],
                        'extended_description' => 'extended_description',
                        'id' => 'obj_123',
                        'name' => 'name',
                        'object_type' => 'object_type',
                        'reference_url' => 'reference_url',
                        'refreshed_at' => '1970-01-01T11:25:45.896Z',
                        'relevance_score' => '1104594632',
                        'catalog' => 'schemas',
                        'schemas' => [
                            'columns' => [
                                '0' => [
                                    'description' => 'description',
                                    'foreign_keys_from' => [
                                        '0' => [
                                            'column' => 'column',
                                            'schema' => 'schema',
                                            'schema_name' => 'schema_name',
                                        ],
                                    ],
                                    'foreign_keys_to' => [
                                        '0' => [
                                            'column' => 'column',
                                            'schema' => 'schema',
                                            'schema_name' => 'schema_name',
                                        ],
                                    ],
                                    'is_primary_key' => [],
                                    'name' => 'name',
                                    'type' => 'bigint',
                                ],
                            ],
                            'dataset' => 'analytical',
                            'relevant_reports' => [
                                '0' => [
                                    'description' => 'description',
                                    'id' => 'obj_123',
                                    'name' => 'name',
                                    'reference_url' => 'reference_url',
                                ],
                            ],
                        ],
                    ],
                ],
                'livemode' => [],
                'next_page_url' => 'next_page_url',
                'previous_page_url' => 'previous_page_url',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->data->operations->search([
            'catalogs' => ['schemas'],
            'limit' => 102976443,
            'page' => 'page',
            'query' => 'query',
        ]);
        self::assertInstanceOf(V2\Data\SearchResultList::class, $result);
    }

    public function testV2DataQueryRunPost()
    {
        $this->stubRequest(
            'post',
            '/v2/data/query_runs',
            [
                'dataset' => 'analytical',
                'format' => 'csv',
                'query' => ['sql' => 'sql'],
            ],
            [],
            false,
            [
                'object' => 'v2.data.query_run',
                'created' => '1970-01-12T21:42:34.472Z',
                'dataset' => 'analytical',
                'format' => 'csv',
                'id' => 'obj_123',
                'livemode' => [],
                'query' => [],
                'status' => 'running',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->data->queryRuns->create([
            'dataset' => 'analytical',
            'format' => 'csv',
            'query' => ['sql' => 'sql'],
        ]);
        self::assertInstanceOf(V2\Data\QueryRun::class, $result);
    }

    public function testV2DataQueryRunGet()
    {
        $this->stubRequest(
            'get',
            '/v2/data/query_runs/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.data.query_run',
                'created' => '1970-01-12T21:42:34.472Z',
                'dataset' => 'analytical',
                'format' => 'csv',
                'id' => 'obj_123',
                'livemode' => [],
                'query' => [],
                'status' => 'running',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->data->queryRuns->retrieve('id_123', []);
        self::assertInstanceOf(V2\Data\QueryRun::class, $result);
    }

    public function testV2DataReportGet()
    {
        $this->stubRequest(
            'get',
            '/v2/data/reports',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.data.report',
                        'description' => 'description',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'name' => 'name',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->data->reports->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Data\Report::class, $result->data[0]);
    }

    public function testV2DataReportGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/data/reports/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.data.report',
                'description' => 'description',
                'id' => 'obj_123',
                'livemode' => [],
                'name' => 'name',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->data->reports->retrieve('id_123', []);
        self::assertInstanceOf(V2\Data\Report::class, $result);
    }

    public function testV2DataReportRunPost()
    {
        $this->stubRequest(
            'post',
            '/v2/data/report_runs',
            [
                'format' => 'csv',
                'parameters' => [
                    'int_key' => 123,
                    'string_key' => 'value',
                    'boolean_key' => true,
                    'object_key' => [
                        'object_int_key' => 123,
                        'object_string_key' => 'value',
                        'object_boolean_key' => true,
                    ],
                    'array_key' => [1, 2, 3],
                ],
                'report' => [
                    'id' => 'obj_123',
                    'name' => 'name',
                ],
            ],
            [],
            false,
            [
                'object' => 'v2.data.report_run',
                'created' => '1970-01-12T21:42:34.472Z',
                'format' => 'csv',
                'id' => 'obj_123',
                'livemode' => [],
                'name' => 'name',
                'parameters' => [
                    'int_key' => [],
                    'string_key' => 'value',
                    'boolean_key' => [],
                    'object_key' => [
                        'object_int_key' => [],
                        'object_string_key' => 'value',
                        'object_boolean_key' => [],
                    ],
                    'array_key' => [
                        '0' => [],
                        '1' => [],
                        '2' => [],
                    ],
                ],
                'report' => 'report',
                'status' => 'running',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->data->reportRuns->create([
            'format' => 'csv',
            'parameters' => [
                'int_key' => 123,
                'string_key' => 'value',
                'boolean_key' => true,
                'object_key' => [
                    'object_int_key' => 123,
                    'object_string_key' => 'value',
                    'object_boolean_key' => true,
                ],
                'array_key' => [1, 2, 3],
            ],
            'report' => [
                'id' => 'obj_123',
                'name' => 'name',
            ],
        ]);
        self::assertInstanceOf(V2\Data\ReportRun::class, $result);
    }

    public function testV2DataReportRunGet()
    {
        $this->stubRequest(
            'get',
            '/v2/data/report_runs/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.data.report_run',
                'created' => '1970-01-12T21:42:34.472Z',
                'format' => 'csv',
                'id' => 'obj_123',
                'livemode' => [],
                'name' => 'name',
                'parameters' => [
                    'int_key' => [],
                    'string_key' => 'value',
                    'boolean_key' => [],
                    'object_key' => [
                        'object_int_key' => [],
                        'object_string_key' => 'value',
                        'object_boolean_key' => [],
                    ],
                    'array_key' => [
                        '0' => [],
                        '1' => [],
                        '2' => [],
                    ],
                ],
                'report' => 'report',
                'status' => 'running',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->data->reportRuns->retrieve('id_123', []);
        self::assertInstanceOf(V2\Data\ReportRun::class, $result);
    }

    public function testV2DataReportingQueryRunPost()
    {
        $this->stubRequest(
            'post',
            '/v2/data/reporting/query_runs',
            ['sql' => 'sql'],
            [],
            false,
            [
                'object' => 'v2.data.reporting.query_run',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'sql' => 'sql',
                'status' => 'failed',
                'status_details' => ['key' => []],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->data->reporting->queryRuns->create([
            'sql' => 'sql',
        ]);
        self::assertInstanceOf(V2\Data\Reporting\QueryRun::class, $result);
    }

    public function testV2DataReportingQueryRunGet()
    {
        $this->stubRequest(
            'get',
            '/v2/data/reporting/query_runs/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.data.reporting.query_run',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'sql' => 'sql',
                'status' => 'failed',
                'status_details' => ['key' => []],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->data->reporting->queryRuns->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Data\Reporting\QueryRun::class, $result);
    }

    public function testV2DataSchemaGet()
    {
        $this->stubRequest(
            'get',
            '/v2/data/schemas',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.data.schema',
                        'columns' => [
                            '0' => [
                                'description' => 'description',
                                'foreign_keys_from' => [
                                    '0' => [
                                        'column' => 'column',
                                        'schema' => 'schema',
                                        'schema_name' => 'schema_name',
                                    ],
                                ],
                                'foreign_keys_to' => [
                                    '0' => [
                                        'column' => 'column',
                                        'schema' => 'schema',
                                        'schema_name' => 'schema_name',
                                    ],
                                ],
                                'is_primary_key' => [],
                                'name' => 'name',
                                'type' => 'bigint',
                            ],
                        ],
                        'dataset' => 'analytical',
                        'description' => 'description',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'name' => 'name',
                        'refreshed_at' => '1970-01-01T11:25:45.896Z',
                        'relevant_reports' => [
                            '0' => [
                                'description' => 'description',
                                'id' => 'obj_123',
                                'name' => 'name',
                            ],
                        ],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->data->schemas->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Data\Schema::class, $result->data[0]);
    }

    public function testV2DataSchemaGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/data/schemas/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.data.schema',
                'columns' => [
                    '0' => [
                        'description' => 'description',
                        'foreign_keys_from' => [
                            '0' => [
                                'column' => 'column',
                                'schema' => 'schema',
                                'schema_name' => 'schema_name',
                            ],
                        ],
                        'foreign_keys_to' => [
                            '0' => [
                                'column' => 'column',
                                'schema' => 'schema',
                                'schema_name' => 'schema_name',
                            ],
                        ],
                        'is_primary_key' => [],
                        'name' => 'name',
                        'type' => 'bigint',
                    ],
                ],
                'dataset' => 'analytical',
                'description' => 'description',
                'id' => 'obj_123',
                'livemode' => [],
                'name' => 'name',
                'refreshed_at' => '1970-01-01T11:25:45.896Z',
                'relevant_reports' => [
                    '0' => [
                        'description' => 'description',
                        'id' => 'obj_123',
                        'name' => 'name',
                    ],
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->data->schemas->retrieve('id_123', []);
        self::assertInstanceOf(V2\Data\Schema::class, $result);
    }

    public function testV2ExtendExtensionGet()
    {
        $this->stubRequest(
            'get',
            '/v2/extend/extensions',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.extend.extension',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'in_use' => [],
                        'interface_id' => 'interface_id',
                        'livemode' => [],
                        'name' => 'name',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->extend->extensions->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Extend\Extension::class, $result->data[0]);
    }

    public function testV2ExtendExtensionGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/extend/extensions/extension_id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.extend.extension',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'in_use' => [],
                'interface_id' => 'interface_id',
                'livemode' => [],
                'name' => 'name',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->extend->extensions->retrieve(
            'extension_id_123',
            []
        );
        self::assertInstanceOf(V2\Extend\Extension::class, $result);
    }

    public function testV2ExtendExtensionsVersionGet()
    {
        $this->stubRequest(
            'get',
            '/v2/extend/extensions/extension_id_123/versions',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.extend.extension_version',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'extension' => 'extension',
                        'id' => 'obj_123',
                        'in_use' => [],
                        'livemode' => [],
                        'parent_details' => [
                            'id' => 'obj_123',
                            'interface_id' => 'interface_id',
                            'name' => 'name',
                        ],
                        'schemas' => [
                            'configuration' => [
                                'json_schema' => [
                                    'int_key' => [],
                                    'string_key' => 'value',
                                    'boolean_key' => [],
                                    'object_key' => [
                                        'object_int_key' => [],
                                        'object_string_key' => 'value',
                                        'object_boolean_key' => [],
                                    ],
                                    'array_key' => [
                                        '0' => [],
                                        '1' => [],
                                        '2' => [],
                                    ],
                                ],
                                'type' => 'json_schema',
                            ],
                            'input' => [
                                'json_schema' => [
                                    'int_key' => [],
                                    'string_key' => 'value',
                                    'boolean_key' => [],
                                    'object_key' => [
                                        'object_int_key' => [],
                                        'object_string_key' => 'value',
                                        'object_boolean_key' => [],
                                    ],
                                    'array_key' => [
                                        '0' => [],
                                        '1' => [],
                                        '2' => [],
                                    ],
                                ],
                                'type' => 'json_schema',
                            ],
                            'output' => [
                                'json_schema' => [
                                    'int_key' => [],
                                    'string_key' => 'value',
                                    'boolean_key' => [],
                                    'object_key' => [
                                        'object_int_key' => [],
                                        'object_string_key' => 'value',
                                        'object_boolean_key' => [],
                                    ],
                                    'array_key' => [
                                        '0' => [],
                                        '1' => [],
                                        '2' => [],
                                    ],
                                ],
                                'type' => 'json_schema',
                            ],
                        ],
                        'status' => 'archived',
                        'version' => 'version',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->extend->extensions->versions->all(
            'extension_id_123',
            []
        );
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Extend\ExtensionVersion::class, $result->data[0]);
    }

    public function testV2ExtendExtensionsVersionGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/extend/extensions/extension_id_123/versions/extension_version_id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.extend.extension_version',
                'created' => '1970-01-12T21:42:34.472Z',
                'extension' => 'extension',
                'id' => 'obj_123',
                'in_use' => [],
                'livemode' => [],
                'parent_details' => [
                    'id' => 'obj_123',
                    'interface_id' => 'interface_id',
                    'name' => 'name',
                ],
                'schemas' => [
                    'configuration' => [
                        'json_schema' => [
                            'int_key' => [],
                            'string_key' => 'value',
                            'boolean_key' => [],
                            'object_key' => [
                                'object_int_key' => [],
                                'object_string_key' => 'value',
                                'object_boolean_key' => [],
                            ],
                            'array_key' => [
                                '0' => [],
                                '1' => [],
                                '2' => [],
                            ],
                        ],
                        'type' => 'json_schema',
                    ],
                    'input' => [
                        'json_schema' => [
                            'int_key' => [],
                            'string_key' => 'value',
                            'boolean_key' => [],
                            'object_key' => [
                                'object_int_key' => [],
                                'object_string_key' => 'value',
                                'object_boolean_key' => [],
                            ],
                            'array_key' => [
                                '0' => [],
                                '1' => [],
                                '2' => [],
                            ],
                        ],
                        'type' => 'json_schema',
                    ],
                    'output' => [
                        'json_schema' => [
                            'int_key' => [],
                            'string_key' => 'value',
                            'boolean_key' => [],
                            'object_key' => [
                                'object_int_key' => [],
                                'object_string_key' => 'value',
                                'object_boolean_key' => [],
                            ],
                            'array_key' => [
                                '0' => [],
                                '1' => [],
                                '2' => [],
                            ],
                        ],
                        'type' => 'json_schema',
                    ],
                ],
                'status' => 'archived',
                'version' => 'version',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->extend->extensions->versions->retrieve(
            'extension_id_123',
            'extension_version_id_123',
            []
        );
        self::assertInstanceOf(V2\Extend\ExtensionVersion::class, $result);
    }

    public function testV2ExtendExtensionsVersionPost()
    {
        $this->stubRequest(
            'post',
            '/v2/extend/extensions/extension_id_123/versions/extension_version_id_123/invoke',
            [],
            [],
            false,
            [
                'object' => 'v2.extend.extension_run',
                'account' => 'account',
                'completed_at' => '1970-01-05T17:45:46.073Z',
                'created' => '1970-01-12T21:42:34.472Z',
                'extension_version' => 'extension_version',
                'id' => 'obj_123',
                'input' => [
                    'int_key' => [],
                    'string_key' => 'value',
                    'boolean_key' => [],
                    'object_key' => [
                        'object_int_key' => [],
                        'object_string_key' => 'value',
                        'object_boolean_key' => [],
                    ],
                    'array_key' => [
                        '0' => [],
                        '1' => [],
                        '2' => [],
                    ],
                ],
                'livemode' => [],
                'started_at' => '1970-01-19T03:34:50.959Z',
                'status' => 'failed',
                'status_details' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->extend->extensions->versions->invoke(
            'extension_id_123',
            'extension_version_id_123',
            []
        );
        self::assertInstanceOf(V2\Extend\ExtensionRun::class, $result);
    }

    public function testV2ExtendObjectDefinitionGet()
    {
        $this->stubRequest(
            'get',
            '/v2/extend/object_definitions',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.extend.object_definition',
                        'api_name_plural' => 'api_name_plural',
                        'api_name_singular' => 'api_name_singular',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'latest_version' => 'latest_version',
                        'livemode' => [],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->extend->objectDefinitions->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Extend\ObjectDefinition::class, $result->data[0]);
    }

    public function testV2ExtendObjectDefinitionGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/extend/object_definitions/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.extend.object_definition',
                'api_name_plural' => 'api_name_plural',
                'api_name_singular' => 'api_name_singular',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'latest_version' => 'latest_version',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->extend->objectDefinitions->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Extend\ObjectDefinition::class, $result);
    }

    public function testV2ExtendObjectDefinitionsVersionGet()
    {
        $this->stubRequest(
            'get',
            '/v2/extend/object_definitions/object_definition_id_123/versions',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.extend.object_definition_version',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'display_name_plural' => 'display_name_plural',
                        'display_name_singular' => 'display_name_singular',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'object_definition' => 'object_definition',
                        'parent_details' => [
                            'api_name_plural' => 'api_name_plural',
                            'api_name_singular' => 'api_name_singular',
                            'id' => 'obj_123',
                        ],
                        'properties' => ['key' => ['type' => 'array']],
                        'version' => 'version',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->extend->objectDefinitions->versions->all(
            'object_definition_id_123',
            []
        );
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Extend\ObjectDefinitionVersion::class, $result->data[0]);
    }

    public function testV2ExtendObjectDefinitionsVersionGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/extend/object_definitions/object_definition_id_123/versions/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.extend.object_definition_version',
                'created' => '1970-01-12T21:42:34.472Z',
                'display_name_plural' => 'display_name_plural',
                'display_name_singular' => 'display_name_singular',
                'id' => 'obj_123',
                'livemode' => [],
                'object_definition' => 'object_definition',
                'parent_details' => [
                    'api_name_plural' => 'api_name_plural',
                    'api_name_singular' => 'api_name_singular',
                    'id' => 'obj_123',
                ],
                'properties' => ['key' => ['type' => 'array']],
                'version' => 'version',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->extend->objectDefinitions->versions->retrieve(
            'object_definition_id_123',
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Extend\ObjectDefinitionVersion::class, $result);
    }

    public function testV2ExtendWorkflowGet()
    {
        $this->stubRequest(
            'get',
            '/v2/extend/workflows',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.extend.workflow',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'status' => 'draft',
                        'title' => 'title',
                        'triggers' => ['0' => ['type' => 'event_trigger']],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->extend->workflows->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Extend\Workflow::class, $result->data[0]);
    }

    public function testV2ExtendWorkflowGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/extend/workflows/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.extend.workflow',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'draft',
                'title' => 'title',
                'triggers' => ['0' => ['type' => 'event_trigger']],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->extend->workflows->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Extend\Workflow::class, $result);
    }

    public function testV2ExtendWorkflowPost()
    {
        $this->stubRequest(
            'post',
            '/v2/extend/workflows/id_123/invoke',
            [
                'input_parameters' => [
                    'int_key' => 123,
                    'string_key' => 'value',
                    'boolean_key' => true,
                    'object_key' => [
                        'object_int_key' => 123,
                        'object_string_key' => 'value',
                        'object_boolean_key' => true,
                    ],
                    'array_key' => [1, 2, 3],
                ],
            ],
            [],
            false,
            [
                'object' => 'v2.extend.workflow_run',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'failed',
                'status_transitions' => [],
                'trigger' => ['type' => 'event_trigger'],
                'workflow' => 'workflow',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->extend->workflows->invoke(
            'id_123',
            [
                'input_parameters' => [
                    'int_key' => 123,
                    'string_key' => 'value',
                    'boolean_key' => true,
                    'object_key' => [
                        'object_int_key' => 123,
                        'object_string_key' => 'value',
                        'object_boolean_key' => true,
                    ],
                    'array_key' => [1, 2, 3],
                ],
            ]
        );
        self::assertInstanceOf(V2\Extend\WorkflowRun::class, $result);
    }

    public function testV2ExtendWorkflowRunGet()
    {
        $this->stubRequest(
            'get',
            '/v2/extend/workflow_runs',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.extend.workflow_run',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'status' => 'failed',
                        'status_transitions' => [],
                        'trigger' => ['type' => 'event_trigger'],
                        'workflow' => 'workflow',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->extend->workflowRuns->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Extend\WorkflowRun::class, $result->data[0]);
    }

    public function testV2ExtendWorkflowRunGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/extend/workflow_runs/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.extend.workflow_run',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'failed',
                'status_transitions' => [],
                'trigger' => ['type' => 'event_trigger'],
                'workflow' => 'workflow',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->extend->workflowRuns->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Extend\WorkflowRun::class, $result);
    }

    public function testV2IamActivityLogGet()
    {
        $this->stubRequest(
            'get',
            '/v2/iam/activity_logs',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.iam.activity_log',
                        'actor' => ['type' => 'api_key'],
                        'context' => 'context',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'details' => ['type' => 'scim'],
                        'id' => 'obj_123',
                        'livemode' => [],
                        'type' => 'anomaly_detection_settings_updated',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->iam->activityLogs->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Iam\ActivityLog::class, $result->data[0]);
    }

    public function testV2IamActivityLogGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/iam/activity_logs/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.iam.activity_log',
                'actor' => ['type' => 'api_key'],
                'context' => 'context',
                'created' => '1970-01-12T21:42:34.472Z',
                'details' => ['type' => 'scim'],
                'id' => 'obj_123',
                'livemode' => [],
                'type' => 'anomaly_detection_settings_updated',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->iam->activityLogs->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Iam\ActivityLog::class, $result);
    }

    public function testV2IamApiKeyGet()
    {
        $this->stubRequest(
            'get',
            '/v2/iam/api_keys',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.iam.api_key',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'ip_allowlist' => ['0' => 'ip_allowlist'],
                        'livemode' => [],
                        'status' => 'active',
                        'type' => 'publishable_key',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->iam->apiKeys->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Iam\ApiKey::class, $result->data[0]);
    }

    public function testV2IamApiKeyPost()
    {
        $this->stubRequest(
            'post',
            '/v2/iam/api_keys',
            ['type' => 'publishable_key'],
            [],
            false,
            [
                'object' => 'v2.iam.api_key',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'ip_allowlist' => ['0' => 'ip_allowlist'],
                'livemode' => [],
                'status' => 'active',
                'type' => 'publishable_key',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->iam->apiKeys->create([
            'type' => 'publishable_key',
        ]);
        self::assertInstanceOf(V2\Iam\ApiKey::class, $result);
    }

    public function testV2IamApiKeyGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/iam/api_keys/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.iam.api_key',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'ip_allowlist' => ['0' => 'ip_allowlist'],
                'livemode' => [],
                'status' => 'active',
                'type' => 'publishable_key',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->iam->apiKeys->retrieve('id_123', []);
        self::assertInstanceOf(V2\Iam\ApiKey::class, $result);
    }

    public function testV2IamApiKeyPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/iam/api_keys/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.iam.api_key',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'ip_allowlist' => ['0' => 'ip_allowlist'],
                'livemode' => [],
                'status' => 'active',
                'type' => 'publishable_key',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->iam->apiKeys->update('id_123', []);
        self::assertInstanceOf(V2\Iam\ApiKey::class, $result);
    }

    public function testV2IamApiKeyPost3()
    {
        $this->stubRequest(
            'post',
            '/v2/iam/api_keys/id_123/expire',
            [],
            [],
            false,
            [
                'object' => 'v2.iam.api_key',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'ip_allowlist' => ['0' => 'ip_allowlist'],
                'livemode' => [],
                'status' => 'active',
                'type' => 'publishable_key',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->iam->apiKeys->expire('id_123', []);
        self::assertInstanceOf(V2\Iam\ApiKey::class, $result);
    }

    public function testV2IamApiKeyPost4()
    {
        $this->stubRequest(
            'post',
            '/v2/iam/api_keys/id_123/rotate',
            [],
            [],
            false,
            [
                'object' => 'v2.iam.api_key',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'ip_allowlist' => ['0' => 'ip_allowlist'],
                'livemode' => [],
                'status' => 'active',
                'type' => 'publishable_key',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->iam->apiKeys->rotate('id_123', []);
        self::assertInstanceOf(V2\Iam\ApiKey::class, $result);
    }

    public function testV2MoneyManagementAdjustmentGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/adjustments',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.money_management.adjustment',
                        'amount' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'financial_account' => 'financial_account',
                        'id' => 'obj_123',
                        'livemode' => [],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->adjustments->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\MoneyManagement\Adjustment::class, $result->data[0]);
    }

    public function testV2MoneyManagementAdjustmentGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/adjustments/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.adjustment',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'financial_account' => 'financial_account',
                'id' => 'obj_123',
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->adjustments->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\Adjustment::class, $result);
    }

    public function testV2MoneyManagementCurrencyConversionGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/currency_conversions',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.money_management.currency_conversion',
                        'balance_type' => 'payments',
                        'base_rate' => 'base_rate',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'from' => [
                            'amount' => [
                                'currency' => 'USD',
                                'value' => [],
                            ],
                        ],
                        'id' => 'obj_123',
                        'livemode' => [],
                        'to' => [
                            'amount' => [
                                'currency' => 'USD',
                                'value' => [],
                            ],
                        ],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->currencyConversions->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\MoneyManagement\CurrencyConversion::class, $result->data[0]);
    }

    public function testV2MoneyManagementCurrencyConversionPost()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/currency_conversions',
            [
                'from' => [
                    'amount' => [
                        'currency' => 'USD',
                        'value' => 96,
                    ],
                    'currency' => 'usd',
                ],
                'to' => [
                    'amount' => [
                        'currency' => 'USD',
                        'value' => 96,
                    ],
                    'currency' => 'usd',
                ],
            ],
            [],
            false,
            [
                'object' => 'v2.money_management.currency_conversion',
                'balance_type' => 'payments',
                'base_rate' => 'base_rate',
                'created' => '1970-01-12T21:42:34.472Z',
                'from' => [
                    'amount' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                ],
                'id' => 'obj_123',
                'livemode' => [],
                'to' => [
                    'amount' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->currencyConversions->create([
            'from' => [
                'amount' => [
                    'currency' => 'USD',
                    'value' => 96,
                ],
                'currency' => 'usd',
            ],
            'to' => [
                'amount' => [
                    'currency' => 'USD',
                    'value' => 96,
                ],
                'currency' => 'usd',
            ],
        ]);
        self::assertInstanceOf(V2\MoneyManagement\CurrencyConversion::class, $result);
    }

    public function testV2MoneyManagementCurrencyConversionGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/currency_conversions/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.currency_conversion',
                'balance_type' => 'payments',
                'base_rate' => 'base_rate',
                'created' => '1970-01-12T21:42:34.472Z',
                'from' => [
                    'amount' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                ],
                'id' => 'obj_123',
                'livemode' => [],
                'to' => [
                    'amount' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->currencyConversions->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\CurrencyConversion::class, $result);
    }

    public function testV2MoneyManagementDebitDisputeGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/debit_disputes',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.money_management.debit_dispute',
                        'amount' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'financial_account' => 'financial_account',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'received_debit' => 'received_debit',
                        'status' => 'failed',
                        'type' => 'bank_transfer',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->debitDisputes->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\MoneyManagement\DebitDispute::class, $result->data[0]);
    }

    public function testV2MoneyManagementDebitDisputePost()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/debit_disputes',
            ['received_debit' => 'received_debit'],
            [],
            false,
            [
                'object' => 'v2.money_management.debit_dispute',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'financial_account' => 'financial_account',
                'id' => 'obj_123',
                'livemode' => [],
                'received_debit' => 'received_debit',
                'status' => 'failed',
                'type' => 'bank_transfer',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->debitDisputes->create([
            'received_debit' => 'received_debit',
        ]);
        self::assertInstanceOf(V2\MoneyManagement\DebitDispute::class, $result);
    }

    public function testV2MoneyManagementDebitDisputeGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/debit_disputes/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.debit_dispute',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'financial_account' => 'financial_account',
                'id' => 'obj_123',
                'livemode' => [],
                'received_debit' => 'received_debit',
                'status' => 'failed',
                'type' => 'bank_transfer',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->debitDisputes->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\DebitDispute::class, $result);
    }

    public function testV2MoneyManagementDisputeGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/disputes',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.money_management.dispute',
                        'amount' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'financial_account' => 'financial_account',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'reason' => 'other',
                        'status' => 'lost',
                        'target' => ['type' => 'received_debit'],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->disputes->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\MoneyManagement\Dispute::class, $result->data[0]);
    }

    public function testV2MoneyManagementDisputePost()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/disputes',
            [
                'reason' => 'other',
                'target' => [
                    'received_debit' => 'received_debit',
                    'type' => 'received_debit',
                ],
            ],
            [],
            false,
            [
                'object' => 'v2.money_management.dispute',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'financial_account' => 'financial_account',
                'id' => 'obj_123',
                'livemode' => [],
                'reason' => 'other',
                'status' => 'lost',
                'target' => ['type' => 'received_debit'],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->disputes->create([
            'reason' => 'other',
            'target' => [
                'received_debit' => 'received_debit',
                'type' => 'received_debit',
            ],
        ]);
        self::assertInstanceOf(V2\MoneyManagement\Dispute::class, $result);
    }

    public function testV2MoneyManagementDisputeGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/disputes/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.dispute',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'financial_account' => 'financial_account',
                'id' => 'obj_123',
                'livemode' => [],
                'reason' => 'other',
                'status' => 'lost',
                'target' => ['type' => 'received_debit'],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->disputes->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\Dispute::class, $result);
    }

    public function testV2MoneyManagementDisputeAdjustmentGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/dispute_adjustments',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.money_management.dispute_adjustment',
                        'amount' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'financial_account' => 'financial_account',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'related_dispute' => ['type' => 'dispute'],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->disputeAdjustments->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\MoneyManagement\DisputeAdjustment::class, $result->data[0]);
    }

    public function testV2MoneyManagementDisputeAdjustmentGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/dispute_adjustments/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.dispute_adjustment',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'financial_account' => 'financial_account',
                'id' => 'obj_123',
                'livemode' => [],
                'related_dispute' => ['type' => 'dispute'],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->disputeAdjustments->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\DisputeAdjustment::class, $result);
    }

    public function testV2MoneyManagementEarnedCreditGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/earned_credits',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.money_management.earned_credit',
                        'amount' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'description' => 'description',
                        'financial_account' => 'financial_account',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'status' => 'succeeded',
                        'status_transitions' => [],
                        'type' => 'interest',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->earnedCredits->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\MoneyManagement\EarnedCredit::class, $result->data[0]);
    }

    public function testV2MoneyManagementEarnedCreditGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/earned_credits/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.earned_credit',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'description' => 'description',
                'financial_account' => 'financial_account',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'succeeded',
                'status_transitions' => [],
                'type' => 'interest',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->earnedCredits->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\EarnedCredit::class, $result);
    }

    public function testV2MoneyManagementFinancialAccountGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/financial_accounts',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.money_management.financial_account',
                        'balance' => [
                            'available' => [
                                'key' => [
                                    'currency' => 'USD',
                                    'value' => [],
                                ],
                            ],
                            'inbound_pending' => [
                                'key' => [
                                    'currency' => 'USD',
                                    'value' => [],
                                ],
                            ],
                            'outbound_pending' => [
                                'key' => [
                                    'currency' => 'USD',
                                    'value' => [],
                                ],
                            ],
                        ],
                        'country' => 'country',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'status' => 'closed',
                        'type' => 'other',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->financialAccounts->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\MoneyManagement\FinancialAccount::class, $result->data[0]);
    }

    public function testV2MoneyManagementFinancialAccountPost()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/financial_accounts',
            ['type' => 'credit'],
            [],
            false,
            [
                'object' => 'v2.money_management.financial_account',
                'balance' => [
                    'available' => [
                        'key' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                    ],
                    'inbound_pending' => [
                        'key' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                    ],
                    'outbound_pending' => [
                        'key' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                    ],
                ],
                'country' => 'country',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'closed',
                'type' => 'other',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->financialAccounts->create([
            'type' => 'credit',
        ]);
        self::assertInstanceOf(V2\MoneyManagement\FinancialAccount::class, $result);
    }

    public function testV2MoneyManagementFinancialAccountGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/financial_accounts/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.financial_account',
                'balance' => [
                    'available' => [
                        'key' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                    ],
                    'inbound_pending' => [
                        'key' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                    ],
                    'outbound_pending' => [
                        'key' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                    ],
                ],
                'country' => 'country',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'closed',
                'type' => 'other',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->financialAccounts->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\FinancialAccount::class, $result);
    }

    public function testV2MoneyManagementFinancialAccountPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/financial_accounts/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.financial_account',
                'balance' => [
                    'available' => [
                        'key' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                    ],
                    'inbound_pending' => [
                        'key' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                    ],
                    'outbound_pending' => [
                        'key' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                    ],
                ],
                'country' => 'country',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'closed',
                'type' => 'other',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->financialAccounts->update(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\FinancialAccount::class, $result);
    }

    public function testV2MoneyManagementFinancialAccountPost3()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/financial_accounts/id_123/close',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.financial_account',
                'balance' => [
                    'available' => [
                        'key' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                    ],
                    'inbound_pending' => [
                        'key' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                    ],
                    'outbound_pending' => [
                        'key' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                    ],
                ],
                'country' => 'country',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'closed',
                'type' => 'other',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->financialAccounts->close(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\FinancialAccount::class, $result);
    }

    public function testV2MoneyManagementFinancialAccountsStatementGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/financial_accounts/financial_account_id_123/statements',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.money_management.financial_account_statement',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'ending_balance' => [
                            'key' => [
                                'currency' => 'USD',
                                'value' => [],
                            ],
                        ],
                        'financial_account' => 'financial_account',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'period' => [
                            'end_date' => 'end_date',
                            'start_date' => 'start_date',
                        ],
                        'starting_balance' => [
                            'key' => [
                                'currency' => 'USD',
                                'value' => [],
                            ],
                        ],
                        'status' => 'active',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->financialAccounts->statements->all(
            'financial_account_id_123',
            []
        );
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\MoneyManagement\FinancialAccountStatement::class, $result->data[0]);
    }

    public function testV2MoneyManagementFinancialAccountsStatementGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/financial_accounts/financial_account_id_123/statements/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.financial_account_statement',
                'created' => '1970-01-12T21:42:34.472Z',
                'ending_balance' => [
                    'key' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                ],
                'financial_account' => 'financial_account',
                'id' => 'obj_123',
                'livemode' => [],
                'period' => [
                    'end_date' => 'end_date',
                    'start_date' => 'start_date',
                ],
                'starting_balance' => [
                    'key' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                ],
                'status' => 'active',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->financialAccounts->statements->retrieve(
            'financial_account_id_123',
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\FinancialAccountStatement::class, $result);
    }

    public function testV2MoneyManagementFinancialAccountsWalletExportGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/financial_accounts/id_123/wallet_export',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.financial_account_wallet_export',
                'financial_account' => 'financial_account',
                'livemode' => [],
                'status' => 'complete',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->financialAccounts->walletExport->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\FinancialAccountWalletExport::class, $result);
    }

    public function testV2MoneyManagementFinancialAccountsWalletExportPost()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/financial_accounts/id_123/wallet_export/export_credentials',
            [
                'encryption' => [
                    'recipient_public_key' => 'recipient_public_key',
                    'type' => 'hpke',
                ],
            ],
            [],
            false,
            [
                'object' => 'v2.money_management.financial_account_wallet_export_credentials',
                'credentials_available_until' => '1970-01-18T02:11:26.629Z',
                'livemode' => [],
                'wallets' => [
                    '0' => [
                        'address' => 'address',
                        'credentials_encrypted' => [
                            'ciphertext' => 'ciphertext',
                            'encapsulated_key' => 'encapsulated_key',
                            'type' => 'hpke',
                        ],
                        'currency_networks' => ['key' => 'tempo'],
                        'network_type' => 'ethereum',
                    ],
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->financialAccounts->walletExport->exportCredentials(
            'id_123',
            [
                'encryption' => [
                    'recipient_public_key' => 'recipient_public_key',
                    'type' => 'hpke',
                ],
            ]
        );
        self::assertInstanceOf(V2\MoneyManagement\FinancialAccountWalletExportCredentials::class, $result);
    }

    public function testV2MoneyManagementFinancialAddressGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/financial_addresses',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.money_management.financial_address',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'financial_account' => 'financial_account',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'settlement_currency' => 'usd',
                        'status' => 'failed',
                        'type' => 'bank_account',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->financialAddresses->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\MoneyManagement\FinancialAddress::class, $result->data[0]);
    }

    public function testV2MoneyManagementFinancialAddressPost()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/financial_addresses',
            [
                'financial_account' => 'financial_account',
                'type' => 'bank_account',
            ],
            [],
            false,
            [
                'object' => 'v2.money_management.financial_address',
                'created' => '1970-01-12T21:42:34.472Z',
                'financial_account' => 'financial_account',
                'id' => 'obj_123',
                'livemode' => [],
                'settlement_currency' => 'usd',
                'status' => 'failed',
                'type' => 'bank_account',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->financialAddresses->create([
            'financial_account' => 'financial_account',
            'type' => 'bank_account',
        ]);
        self::assertInstanceOf(V2\MoneyManagement\FinancialAddress::class, $result);
    }

    public function testV2MoneyManagementFinancialAddressGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/financial_addresses/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.financial_address',
                'created' => '1970-01-12T21:42:34.472Z',
                'financial_account' => 'financial_account',
                'id' => 'obj_123',
                'livemode' => [],
                'settlement_currency' => 'usd',
                'status' => 'failed',
                'type' => 'bank_account',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->financialAddresses->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\FinancialAddress::class, $result);
    }

    public function testV2MoneyManagementFundingIntentGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/funding_intents',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.money_management.funding_intent',
                        'amount' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                        'cancelable' => [],
                        'confirmation_method' => 'manual',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'status' => 'canceled',
                        'status_transitions' => [],
                        'to' => [
                            'currency' => 'usd',
                            'financial_account' => 'financial_account',
                        ],
                        'type' => 'check',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->fundingIntents->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\MoneyManagement\FundingIntent::class, $result->data[0]);
    }

    public function testV2MoneyManagementFundingIntentPost()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/funding_intents',
            [
                'amount' => [
                    'currency' => 'USD',
                    'value' => 96,
                ],
                'to' => [
                    'currency' => 'usd',
                    'financial_account' => 'financial_account',
                ],
                'type' => 'check',
            ],
            [],
            false,
            [
                'object' => 'v2.money_management.funding_intent',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'cancelable' => [],
                'confirmation_method' => 'manual',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'canceled',
                'status_transitions' => [],
                'to' => [
                    'currency' => 'usd',
                    'financial_account' => 'financial_account',
                ],
                'type' => 'check',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->fundingIntents->create([
            'amount' => [
                'currency' => 'USD',
                'value' => 96,
            ],
            'to' => [
                'currency' => 'usd',
                'financial_account' => 'financial_account',
            ],
            'type' => 'check',
        ]);
        self::assertInstanceOf(V2\MoneyManagement\FundingIntent::class, $result);
    }

    public function testV2MoneyManagementFundingIntentGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/funding_intents/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.funding_intent',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'cancelable' => [],
                'confirmation_method' => 'manual',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'canceled',
                'status_transitions' => [],
                'to' => [
                    'currency' => 'usd',
                    'financial_account' => 'financial_account',
                ],
                'type' => 'check',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->fundingIntents->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\FundingIntent::class, $result);
    }

    public function testV2MoneyManagementFundingIntentPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/funding_intents/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.funding_intent',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'cancelable' => [],
                'confirmation_method' => 'manual',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'canceled',
                'status_transitions' => [],
                'to' => [
                    'currency' => 'usd',
                    'financial_account' => 'financial_account',
                ],
                'type' => 'check',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->fundingIntents->update(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\FundingIntent::class, $result);
    }

    public function testV2MoneyManagementFundingIntentPost3()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/funding_intents/id_123/cancel',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.funding_intent',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'cancelable' => [],
                'confirmation_method' => 'manual',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'canceled',
                'status_transitions' => [],
                'to' => [
                    'currency' => 'usd',
                    'financial_account' => 'financial_account',
                ],
                'type' => 'check',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->fundingIntents->cancel(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\FundingIntent::class, $result);
    }

    public function testV2MoneyManagementFundingIntentPost4()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/funding_intents/id_123/confirm',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.funding_intent',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'cancelable' => [],
                'confirmation_method' => 'manual',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'canceled',
                'status_transitions' => [],
                'to' => [
                    'currency' => 'usd',
                    'financial_account' => 'financial_account',
                ],
                'type' => 'check',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->fundingIntents->confirm(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\FundingIntent::class, $result);
    }

    public function testV2MoneyManagementFundingSessionPost()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/funding_sessions',
            [
                'account' => 'account',
                'financial_account' => 'financial_account',
                'financial_address_options' => [
                    'crypto_wallet' => ['settlement_currency' => 'usd'],
                ],
                'financial_address_types' => ['bank_account'],
                'return_url' => 'return_url',
            ],
            [],
            false,
            [
                'object' => 'v2.money_management.funding_session',
                'account' => 'account',
                'created' => '1970-01-12T21:42:34.472Z',
                'financial_account' => 'financial_account',
                'financial_address_options' => [],
                'financial_address_types' => ['0' => 'bank_account'],
                'id' => 'obj_123',
                'livemode' => [],
                'return_url' => 'return_url',
                'url' => 'url',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->fundingSessions->create([
            'account' => 'account',
            'financial_account' => 'financial_account',
            'financial_address_options' => [
                'crypto_wallet' => ['settlement_currency' => 'usd'],
            ],
            'financial_address_types' => ['bank_account'],
            'return_url' => 'return_url',
        ]);
        self::assertInstanceOf(V2\MoneyManagement\FundingSession::class, $result);
    }

    public function testV2MoneyManagementInboundFundingGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/inbound_fundings',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.money_management.inbound_funding',
                        'amount' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'from' => [
                            'debited' => [
                                'currency' => 'USD',
                                'value' => [],
                            ],
                            'payment_method' => ['type' => 'type'],
                        ],
                        'history' => [
                            '0' => [
                                'created' => '1970-01-12T21:42:34.472Z',
                                'effective_at' => '1970-01-03T20:38:28.043Z',
                                'id' => 'obj_123',
                                'type' => 'check_failed',
                            ],
                        ],
                        'id' => 'obj_123',
                        'livemode' => [],
                        'status' => 'failed',
                        'to' => [
                            'credited' => [
                                'currency' => 'USD',
                                'value' => [],
                            ],
                            'financial_account' => 'financial_account',
                        ],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->inboundFundings->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\MoneyManagement\InboundFunding::class, $result->data[0]);
    }

    public function testV2MoneyManagementInboundFundingGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/inbound_fundings/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.inbound_funding',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'from' => [
                    'debited' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'payment_method' => ['type' => 'type'],
                ],
                'history' => [
                    '0' => [
                        'created' => '1970-01-12T21:42:34.472Z',
                        'effective_at' => '1970-01-03T20:38:28.043Z',
                        'id' => 'obj_123',
                        'type' => 'check_failed',
                    ],
                ],
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'failed',
                'to' => [
                    'credited' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'financial_account' => 'financial_account',
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->inboundFundings->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\InboundFunding::class, $result);
    }

    public function testV2MoneyManagementInboundTransferGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/inbound_transfers',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.money_management.inbound_transfer',
                        'amount' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'description' => 'description',
                        'from' => [
                            'debited' => [
                                'currency' => 'USD',
                                'value' => [],
                            ],
                            'payment_method' => ['type' => 'type'],
                        ],
                        'id' => 'obj_123',
                        'livemode' => [],
                        'to' => [
                            'credited' => [
                                'currency' => 'USD',
                                'value' => [],
                            ],
                            'financial_account' => 'financial_account',
                        ],
                        'transfer_history' => [
                            '0' => [
                                'created' => '1970-01-12T21:42:34.472Z',
                                'effective_at' => '1970-01-03T20:38:28.043Z',
                                'id' => 'obj_123',
                                'type' => 'bank_debit_failed',
                            ],
                        ],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->inboundTransfers->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\MoneyManagement\InboundTransfer::class, $result->data[0]);
    }

    public function testV2MoneyManagementInboundTransferPost()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/inbound_transfers',
            [
                'amount' => [
                    'currency' => 'USD',
                    'value' => 96,
                ],
                'from' => [
                    'currency' => 'usd',
                    'payment_method' => 'payment_method',
                ],
                'to' => [
                    'currency' => 'usd',
                    'financial_account' => 'financial_account',
                ],
            ],
            [],
            false,
            [
                'object' => 'v2.money_management.inbound_transfer',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'description' => 'description',
                'from' => [
                    'debited' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'payment_method' => ['type' => 'type'],
                ],
                'id' => 'obj_123',
                'livemode' => [],
                'to' => [
                    'credited' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'financial_account' => 'financial_account',
                ],
                'transfer_history' => [
                    '0' => [
                        'created' => '1970-01-12T21:42:34.472Z',
                        'effective_at' => '1970-01-03T20:38:28.043Z',
                        'id' => 'obj_123',
                        'type' => 'bank_debit_failed',
                    ],
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->inboundTransfers->create([
            'amount' => [
                'currency' => 'USD',
                'value' => 96,
            ],
            'from' => [
                'currency' => 'usd',
                'payment_method' => 'payment_method',
            ],
            'to' => [
                'currency' => 'usd',
                'financial_account' => 'financial_account',
            ],
        ]);
        self::assertInstanceOf(V2\MoneyManagement\InboundTransfer::class, $result);
    }

    public function testV2MoneyManagementInboundTransferGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/inbound_transfers/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.inbound_transfer',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'description' => 'description',
                'from' => [
                    'debited' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'payment_method' => ['type' => 'type'],
                ],
                'id' => 'obj_123',
                'livemode' => [],
                'to' => [
                    'credited' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'financial_account' => 'financial_account',
                ],
                'transfer_history' => [
                    '0' => [
                        'created' => '1970-01-12T21:42:34.472Z',
                        'effective_at' => '1970-01-03T20:38:28.043Z',
                        'id' => 'obj_123',
                        'type' => 'bank_debit_failed',
                    ],
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->inboundTransfers->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\InboundTransfer::class, $result);
    }

    public function testV2MoneyManagementInboundTransferMandateGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/inbound_transfer_mandates',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.money_management.inbound_transfer_mandate',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'credential' => 'credential',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'status' => 'expired',
                        'status_details' => [],
                        'status_transitions' => [],
                        'type' => 'nz_becs',
                        'user_accepted_details' => [],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->inboundTransferMandates->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\MoneyManagement\InboundTransferMandate::class, $result->data[0]);
    }

    public function testV2MoneyManagementInboundTransferMandatePost()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/inbound_transfer_mandates',
            ['credential' => 'credential', 'type' => 'nz_becs'],
            [],
            false,
            [
                'object' => 'v2.money_management.inbound_transfer_mandate',
                'created' => '1970-01-12T21:42:34.472Z',
                'credential' => 'credential',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'expired',
                'status_details' => [],
                'status_transitions' => [],
                'type' => 'nz_becs',
                'user_accepted_details' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->inboundTransferMandates->create([
            'credential' => 'credential',
            'type' => 'nz_becs',
        ]);
        self::assertInstanceOf(V2\MoneyManagement\InboundTransferMandate::class, $result);
    }

    public function testV2MoneyManagementInboundTransferMandateGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/inbound_transfer_mandates/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.inbound_transfer_mandate',
                'created' => '1970-01-12T21:42:34.472Z',
                'credential' => 'credential',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'expired',
                'status_details' => [],
                'status_transitions' => [],
                'type' => 'nz_becs',
                'user_accepted_details' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->inboundTransferMandates->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\InboundTransferMandate::class, $result);
    }

    public function testV2MoneyManagementInboundTransferMandatePost2()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/inbound_transfer_mandates/id_123/cancel',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.inbound_transfer_mandate',
                'created' => '1970-01-12T21:42:34.472Z',
                'credential' => 'credential',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'expired',
                'status_details' => [],
                'status_transitions' => [],
                'type' => 'nz_becs',
                'user_accepted_details' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->inboundTransferMandates->cancel(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\InboundTransferMandate::class, $result);
    }

    public function testV2MoneyManagementOutboundPaymentGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/outbound_payments',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.money_management.outbound_payment',
                        'amount' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                        'cancelable' => [],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'from' => [
                            'debited' => [
                                'currency' => 'USD',
                                'value' => [],
                            ],
                            'financial_account' => 'financial_account',
                        ],
                        'id' => 'obj_123',
                        'livemode' => [],
                        'recipient_notification' => ['setting' => 'configured'],
                        'statement_descriptor' => 'statement_descriptor',
                        'status' => 'canceled',
                        'to' => [
                            'credited' => [
                                'currency' => 'USD',
                                'value' => [],
                            ],
                            'recipient' => 'recipient',
                        ],
                        'trace_id' => ['status' => 'pending'],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->outboundPayments->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\MoneyManagement\OutboundPayment::class, $result->data[0]);
    }

    public function testV2MoneyManagementOutboundPaymentPost()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/outbound_payments',
            [
                'amount' => [
                    'currency' => 'USD',
                    'value' => 96,
                ],
                'from' => [
                    'currency' => 'usd',
                    'financial_account' => 'financial_account',
                ],
                'to' => [
                    'currency' => 'usd',
                    'payout_method' => 'payout_method',
                    'payout_method_options' => [
                        'bank_account' => [
                            'preferred_network_options' => [
                                'ach' => [
                                    'addenda' => 'addenda',
                                    'submission' => 'next_day',
                                    'transaction_purpose' => 'payroll',
                                ],
                            ],
                            'preferred_networks' => ['sepa_instant'],
                        ],
                        'check_send' => [
                            'attachment_file' => 'attachment_file',
                            'memo' => 'memo',
                            'shipping_speed' => 'priority',
                            'signature' => 'signature',
                        ],
                    ],
                    'recipient' => 'recipient',
                ],
            ],
            [],
            false,
            [
                'object' => 'v2.money_management.outbound_payment',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'cancelable' => [],
                'created' => '1970-01-12T21:42:34.472Z',
                'from' => [
                    'debited' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'financial_account' => 'financial_account',
                ],
                'id' => 'obj_123',
                'livemode' => [],
                'recipient_notification' => ['setting' => 'configured'],
                'statement_descriptor' => 'statement_descriptor',
                'status' => 'canceled',
                'to' => [
                    'credited' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'recipient' => 'recipient',
                ],
                'trace_id' => ['status' => 'pending'],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->outboundPayments->create([
            'amount' => [
                'currency' => 'USD',
                'value' => 96,
            ],
            'from' => [
                'currency' => 'usd',
                'financial_account' => 'financial_account',
            ],
            'to' => [
                'currency' => 'usd',
                'payout_method' => 'payout_method',
                'payout_method_options' => [
                    'bank_account' => [
                        'preferred_network_options' => [
                            'ach' => [
                                'addenda' => 'addenda',
                                'submission' => 'next_day',
                                'transaction_purpose' => 'payroll',
                            ],
                        ],
                        'preferred_networks' => ['sepa_instant'],
                    ],
                    'check_send' => [
                        'attachment_file' => 'attachment_file',
                        'memo' => 'memo',
                        'shipping_speed' => 'priority',
                        'signature' => 'signature',
                    ],
                ],
                'recipient' => 'recipient',
            ],
        ]);
        self::assertInstanceOf(V2\MoneyManagement\OutboundPayment::class, $result);
    }

    public function testV2MoneyManagementOutboundPaymentGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/outbound_payments/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.outbound_payment',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'cancelable' => [],
                'created' => '1970-01-12T21:42:34.472Z',
                'from' => [
                    'debited' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'financial_account' => 'financial_account',
                ],
                'id' => 'obj_123',
                'livemode' => [],
                'recipient_notification' => ['setting' => 'configured'],
                'statement_descriptor' => 'statement_descriptor',
                'status' => 'canceled',
                'to' => [
                    'credited' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'recipient' => 'recipient',
                ],
                'trace_id' => ['status' => 'pending'],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->outboundPayments->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\OutboundPayment::class, $result);
    }

    public function testV2MoneyManagementOutboundPaymentPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/outbound_payments/id_123/cancel',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.outbound_payment',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'cancelable' => [],
                'created' => '1970-01-12T21:42:34.472Z',
                'from' => [
                    'debited' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'financial_account' => 'financial_account',
                ],
                'id' => 'obj_123',
                'livemode' => [],
                'recipient_notification' => ['setting' => 'configured'],
                'statement_descriptor' => 'statement_descriptor',
                'status' => 'canceled',
                'to' => [
                    'credited' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'recipient' => 'recipient',
                ],
                'trace_id' => ['status' => 'pending'],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->outboundPayments->cancel(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\OutboundPayment::class, $result);
    }

    public function testV2MoneyManagementOutboundPaymentQuotePost()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/outbound_payment_quotes',
            [
                'amount' => [
                    'currency' => 'USD',
                    'value' => 96,
                ],
                'from' => [
                    'currency' => 'usd',
                    'financial_account' => 'financial_account',
                ],
                'to' => [
                    'currency' => 'usd',
                    'payout_method' => 'payout_method',
                    'payout_method_options' => [
                        'bank_account' => [
                            'preferred_network_options' => [
                                'ach' => [
                                    'addenda' => 'addenda',
                                    'submission' => 'next_day',
                                    'transaction_purpose' => 'payroll',
                                ],
                            ],
                            'preferred_networks' => ['sepa_instant'],
                        ],
                    ],
                    'recipient' => 'recipient',
                ],
            ],
            [],
            false,
            [
                'object' => 'v2.money_management.outbound_payment_quote',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'estimated_fees' => [
                    '0' => [
                        'amount' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                        'type' => 'instant_payout_fee',
                    ],
                ],
                'from' => [
                    'debited' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'financial_account' => 'financial_account',
                ],
                'fx_quote' => [
                    'lock_duration' => 'five_minutes',
                    'lock_status' => 'active',
                    'rates' => ['key' => ['exchange_rate' => 'exchange_rate']],
                    'to_currency' => 'usd',
                ],
                'id' => 'obj_123',
                'livemode' => [],
                'to' => [
                    'credited' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'payout_method' => 'payout_method',
                    'recipient' => 'recipient',
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->outboundPaymentQuotes->create([
            'amount' => [
                'currency' => 'USD',
                'value' => 96,
            ],
            'from' => [
                'currency' => 'usd',
                'financial_account' => 'financial_account',
            ],
            'to' => [
                'currency' => 'usd',
                'payout_method' => 'payout_method',
                'payout_method_options' => [
                    'bank_account' => [
                        'preferred_network_options' => [
                            'ach' => [
                                'addenda' => 'addenda',
                                'submission' => 'next_day',
                                'transaction_purpose' => 'payroll',
                            ],
                        ],
                        'preferred_networks' => ['sepa_instant'],
                    ],
                ],
                'recipient' => 'recipient',
            ],
        ]);
        self::assertInstanceOf(V2\MoneyManagement\OutboundPaymentQuote::class, $result);
    }

    public function testV2MoneyManagementOutboundPaymentQuoteGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/outbound_payment_quotes/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.outbound_payment_quote',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'estimated_fees' => [
                    '0' => [
                        'amount' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                        'type' => 'instant_payout_fee',
                    ],
                ],
                'from' => [
                    'debited' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'financial_account' => 'financial_account',
                ],
                'fx_quote' => [
                    'lock_duration' => 'five_minutes',
                    'lock_status' => 'active',
                    'rates' => ['key' => ['exchange_rate' => 'exchange_rate']],
                    'to_currency' => 'usd',
                ],
                'id' => 'obj_123',
                'livemode' => [],
                'to' => [
                    'credited' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'payout_method' => 'payout_method',
                    'recipient' => 'recipient',
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->outboundPaymentQuotes->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\OutboundPaymentQuote::class, $result);
    }

    public function testV2MoneyManagementOutboundSetupIntentGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/outbound_setup_intents',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.money_management.outbound_setup_intent',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'status' => 'requires_payout_method',
                        'usage_intent' => 'payment',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->outboundSetupIntents->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\MoneyManagement\OutboundSetupIntent::class, $result->data[0]);
    }

    public function testV2MoneyManagementOutboundSetupIntentPost()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/outbound_setup_intents',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.outbound_setup_intent',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'requires_payout_method',
                'usage_intent' => 'payment',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->outboundSetupIntents->create([]);
        self::assertInstanceOf(V2\MoneyManagement\OutboundSetupIntent::class, $result);
    }

    public function testV2MoneyManagementOutboundSetupIntentPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/outbound_setup_intents/create_from_financial_connections',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.outbound_setup_intent',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'requires_payout_method',
                'usage_intent' => 'payment',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->outboundSetupIntents->createFromFinancialConnections([]);
        self::assertInstanceOf(V2\MoneyManagement\OutboundSetupIntent::class, $result);
    }

    public function testV2MoneyManagementOutboundSetupIntentPost3()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/outbound_setup_intents/create_from_token',
            ['token' => 'token'],
            [],
            false,
            [
                'object' => 'v2.money_management.outbound_setup_intent',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'requires_payout_method',
                'usage_intent' => 'payment',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->outboundSetupIntents->createFromToken([
            'token' => 'token',
        ]);
        self::assertInstanceOf(V2\MoneyManagement\OutboundSetupIntent::class, $result);
    }

    public function testV2MoneyManagementOutboundSetupIntentGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/outbound_setup_intents/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.outbound_setup_intent',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'requires_payout_method',
                'usage_intent' => 'payment',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->outboundSetupIntents->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\OutboundSetupIntent::class, $result);
    }

    public function testV2MoneyManagementOutboundSetupIntentPost4()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/outbound_setup_intents/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.outbound_setup_intent',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'requires_payout_method',
                'usage_intent' => 'payment',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->outboundSetupIntents->update(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\OutboundSetupIntent::class, $result);
    }

    public function testV2MoneyManagementOutboundSetupIntentPost5()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/outbound_setup_intents/id_123/cancel',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.outbound_setup_intent',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'requires_payout_method',
                'usage_intent' => 'payment',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->outboundSetupIntents->cancel(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\OutboundSetupIntent::class, $result);
    }

    public function testV2MoneyManagementOutboundTransferGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/outbound_transfers',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.money_management.outbound_transfer',
                        'amount' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                        'cancelable' => [],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'from' => [
                            'debited' => [
                                'currency' => 'USD',
                                'value' => [],
                            ],
                            'financial_account' => 'financial_account',
                        ],
                        'id' => 'obj_123',
                        'livemode' => [],
                        'statement_descriptor' => 'statement_descriptor',
                        'status' => 'canceled',
                        'to' => [
                            'credited' => [
                                'currency' => 'USD',
                                'value' => [],
                            ],
                            'payout_method' => 'payout_method',
                        ],
                        'trace_id' => ['status' => 'pending'],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->outboundTransfers->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\MoneyManagement\OutboundTransfer::class, $result->data[0]);
    }

    public function testV2MoneyManagementOutboundTransferPost()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/outbound_transfers',
            [
                'amount' => [
                    'currency' => 'USD',
                    'value' => 96,
                ],
                'from' => [
                    'currency' => 'usd',
                    'financial_account' => 'financial_account',
                ],
                'to' => [
                    'currency' => 'usd',
                    'payout_method' => 'payout_method',
                    'payout_method_options' => [
                        'bank_account' => [
                            'preferred_network_options' => [
                                'ach' => ['addenda' => 'addenda'],
                            ],
                            'preferred_networks' => ['sepa_instant'],
                        ],
                    ],
                ],
            ],
            [],
            false,
            [
                'object' => 'v2.money_management.outbound_transfer',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'cancelable' => [],
                'created' => '1970-01-12T21:42:34.472Z',
                'from' => [
                    'debited' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'financial_account' => 'financial_account',
                ],
                'id' => 'obj_123',
                'livemode' => [],
                'statement_descriptor' => 'statement_descriptor',
                'status' => 'canceled',
                'to' => [
                    'credited' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'payout_method' => 'payout_method',
                ],
                'trace_id' => ['status' => 'pending'],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->outboundTransfers->create([
            'amount' => [
                'currency' => 'USD',
                'value' => 96,
            ],
            'from' => [
                'currency' => 'usd',
                'financial_account' => 'financial_account',
            ],
            'to' => [
                'currency' => 'usd',
                'payout_method' => 'payout_method',
                'payout_method_options' => [
                    'bank_account' => [
                        'preferred_network_options' => [
                            'ach' => ['addenda' => 'addenda'],
                        ],
                        'preferred_networks' => ['sepa_instant'],
                    ],
                ],
            ],
        ]);
        self::assertInstanceOf(V2\MoneyManagement\OutboundTransfer::class, $result);
    }

    public function testV2MoneyManagementOutboundTransferGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/outbound_transfers/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.outbound_transfer',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'cancelable' => [],
                'created' => '1970-01-12T21:42:34.472Z',
                'from' => [
                    'debited' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'financial_account' => 'financial_account',
                ],
                'id' => 'obj_123',
                'livemode' => [],
                'statement_descriptor' => 'statement_descriptor',
                'status' => 'canceled',
                'to' => [
                    'credited' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'payout_method' => 'payout_method',
                ],
                'trace_id' => ['status' => 'pending'],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->outboundTransfers->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\OutboundTransfer::class, $result);
    }

    public function testV2MoneyManagementOutboundTransferPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/outbound_transfers/id_123/cancel',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.outbound_transfer',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'cancelable' => [],
                'created' => '1970-01-12T21:42:34.472Z',
                'from' => [
                    'debited' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'financial_account' => 'financial_account',
                ],
                'id' => 'obj_123',
                'livemode' => [],
                'statement_descriptor' => 'statement_descriptor',
                'status' => 'canceled',
                'to' => [
                    'credited' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'payout_method' => 'payout_method',
                ],
                'trace_id' => ['status' => 'pending'],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->outboundTransfers->cancel(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\OutboundTransfer::class, $result);
    }

    public function testV2MoneyManagementPayoutIntentGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/payout_intents',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.money_management.payout_intent',
                        'amount' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                        'confirmation_method' => 'manual',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'from' => [
                            'currency' => 'usd',
                            'financial_account' => 'financial_account',
                        ],
                        'id' => 'obj_123',
                        'livemode' => [],
                        'status' => 'canceled',
                        'to' => [],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->payoutIntents->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\MoneyManagement\PayoutIntent::class, $result->data[0]);
    }

    public function testV2MoneyManagementPayoutIntentPost()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/payout_intents',
            [
                'amount' => [
                    'currency' => 'USD',
                    'value' => 96,
                ],
                'from' => [
                    'currency' => 'usd',
                    'financial_account' => 'financial_account',
                ],
                'to' => [
                    'currency' => 'usd',
                    'payout_method' => 'payout_method',
                    'payout_method_options' => [
                        'bank_account' => [
                            'preferred_network_options' => [
                                'ach' => [
                                    'addenda' => 'addenda',
                                    'submission' => 'next_day',
                                    'transaction_purpose' => 'payroll',
                                ],
                            ],
                            'preferred_networks' => ['sepa_instant'],
                        ],
                        'check_send' => [
                            'attachment_file' => 'attachment_file',
                            'memo' => 'memo',
                            'shipping_speed' => 'priority',
                            'signature' => 'signature',
                        ],
                    ],
                    'recipient' => 'recipient',
                ],
            ],
            [],
            false,
            [
                'object' => 'v2.money_management.payout_intent',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'confirmation_method' => 'manual',
                'created' => '1970-01-12T21:42:34.472Z',
                'from' => [
                    'currency' => 'usd',
                    'financial_account' => 'financial_account',
                ],
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'canceled',
                'to' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->payoutIntents->create([
            'amount' => [
                'currency' => 'USD',
                'value' => 96,
            ],
            'from' => [
                'currency' => 'usd',
                'financial_account' => 'financial_account',
            ],
            'to' => [
                'currency' => 'usd',
                'payout_method' => 'payout_method',
                'payout_method_options' => [
                    'bank_account' => [
                        'preferred_network_options' => [
                            'ach' => [
                                'addenda' => 'addenda',
                                'submission' => 'next_day',
                                'transaction_purpose' => 'payroll',
                            ],
                        ],
                        'preferred_networks' => ['sepa_instant'],
                    ],
                    'check_send' => [
                        'attachment_file' => 'attachment_file',
                        'memo' => 'memo',
                        'shipping_speed' => 'priority',
                        'signature' => 'signature',
                    ],
                ],
                'recipient' => 'recipient',
            ],
        ]);
        self::assertInstanceOf(V2\MoneyManagement\PayoutIntent::class, $result);
    }

    public function testV2MoneyManagementPayoutIntentGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/payout_intents/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.payout_intent',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'confirmation_method' => 'manual',
                'created' => '1970-01-12T21:42:34.472Z',
                'from' => [
                    'currency' => 'usd',
                    'financial_account' => 'financial_account',
                ],
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'canceled',
                'to' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->payoutIntents->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\PayoutIntent::class, $result);
    }

    public function testV2MoneyManagementPayoutIntentPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/payout_intents/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.payout_intent',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'confirmation_method' => 'manual',
                'created' => '1970-01-12T21:42:34.472Z',
                'from' => [
                    'currency' => 'usd',
                    'financial_account' => 'financial_account',
                ],
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'canceled',
                'to' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->payoutIntents->update(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\PayoutIntent::class, $result);
    }

    public function testV2MoneyManagementPayoutIntentPost3()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/payout_intents/id_123/cancel',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.payout_intent',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'confirmation_method' => 'manual',
                'created' => '1970-01-12T21:42:34.472Z',
                'from' => [
                    'currency' => 'usd',
                    'financial_account' => 'financial_account',
                ],
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'canceled',
                'to' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->payoutIntents->cancel(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\PayoutIntent::class, $result);
    }

    public function testV2MoneyManagementPayoutIntentPost4()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/payout_intents/id_123/confirm',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.payout_intent',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'confirmation_method' => 'manual',
                'created' => '1970-01-12T21:42:34.472Z',
                'from' => [
                    'currency' => 'usd',
                    'financial_account' => 'financial_account',
                ],
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'canceled',
                'to' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->payoutIntents->confirm(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\PayoutIntent::class, $result);
    }

    public function testV2MoneyManagementPayoutIntentPost5()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/payout_intents/id_123/refresh_fx_quote',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.payout_intent',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'confirmation_method' => 'manual',
                'created' => '1970-01-12T21:42:34.472Z',
                'from' => [
                    'currency' => 'usd',
                    'financial_account' => 'financial_account',
                ],
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'canceled',
                'to' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->payoutIntents->refreshFxQuote(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\PayoutIntent::class, $result);
    }

    public function testV2MoneyManagementPayoutIntentPost6()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/payout_intents/id_123/refresh_recipient_verification',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.payout_intent',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'confirmation_method' => 'manual',
                'created' => '1970-01-12T21:42:34.472Z',
                'from' => [
                    'currency' => 'usd',
                    'financial_account' => 'financial_account',
                ],
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'canceled',
                'to' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->payoutIntents->refreshRecipientVerification(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\PayoutIntent::class, $result);
    }

    public function testV2MoneyManagementPayoutMethodGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/payout_methods',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.money_management.payout_method',
                        'archived' => [],
                        'available_payout_speeds' => ['0' => 'standard'],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'restricted' => [],
                        'type' => 'check_send',
                        'usage_status' => [
                            'payments' => 'invalid',
                            'transfers' => 'invalid',
                        ],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->payoutMethods->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\MoneyManagement\PayoutMethod::class, $result->data[0]);
    }

    public function testV2MoneyManagementPayoutMethodGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/payout_methods/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.payout_method',
                'archived' => [],
                'available_payout_speeds' => ['0' => 'standard'],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'restricted' => [],
                'type' => 'check_send',
                'usage_status' => [
                    'payments' => 'invalid',
                    'transfers' => 'invalid',
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->payoutMethods->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\PayoutMethod::class, $result);
    }

    public function testV2MoneyManagementPayoutMethodPost()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/payout_methods/id_123/archive',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.payout_method',
                'archived' => [],
                'available_payout_speeds' => ['0' => 'standard'],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'restricted' => [],
                'type' => 'check_send',
                'usage_status' => [
                    'payments' => 'invalid',
                    'transfers' => 'invalid',
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->payoutMethods->archive(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\PayoutMethod::class, $result);
    }

    public function testV2MoneyManagementPayoutMethodPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/payout_methods/id_123/disable',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.payout_method',
                'archived' => [],
                'available_payout_speeds' => ['0' => 'standard'],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'restricted' => [],
                'type' => 'check_send',
                'usage_status' => [
                    'payments' => 'invalid',
                    'transfers' => 'invalid',
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->payoutMethods->disable(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\PayoutMethod::class, $result);
    }

    public function testV2MoneyManagementPayoutMethodPost3()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/payout_methods/id_123/unarchive',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.payout_method',
                'archived' => [],
                'available_payout_speeds' => ['0' => 'standard'],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'restricted' => [],
                'type' => 'check_send',
                'usage_status' => [
                    'payments' => 'invalid',
                    'transfers' => 'invalid',
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->payoutMethods->unarchive(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\PayoutMethod::class, $result);
    }

    public function testV2MoneyManagementPayoutMethodsBankAccountSpecGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/payout_methods_bank_account_spec',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.payout_methods_bank_account_spec',
                'countries' => [
                    'key' => [
                        'fields' => [
                            '0' => [
                                'local_name' => 'local_name',
                                'local_name_human' => [
                                    'content' => 'content',
                                    'localization_key' => 'localization_key',
                                ],
                                'max_length' => [],
                                'min_length' => [],
                                'placeholder' => 'placeholder',
                                'stripe_name' => 'stripe_name',
                                'validation_regex' => 'validation_regex',
                            ],
                        ],
                    ],
                ],
                'livemode' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->payoutMethodsBankAccountSpec->retrieve([]);
        self::assertInstanceOf(V2\MoneyManagement\PayoutMethodsBankAccountSpec::class, $result);
    }

    public function testV2MoneyManagementReceivedCreditGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/received_credits',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.money_management.received_credit',
                        'amount' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                        'amount_received' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'financial_account' => 'financial_account',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'status' => 'returned',
                        'type' => 'crypto_wallet_transfer',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->receivedCredits->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\MoneyManagement\ReceivedCredit::class, $result->data[0]);
    }

    public function testV2MoneyManagementReceivedCreditGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/received_credits/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.received_credit',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'amount_received' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'financial_account' => 'financial_account',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'returned',
                'type' => 'crypto_wallet_transfer',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->receivedCredits->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\ReceivedCredit::class, $result);
    }

    public function testV2MoneyManagementReceivedDebitGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/received_debits',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.money_management.received_debit',
                        'amount' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'disputed' => [],
                        'financial_account' => 'financial_account',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'status' => 'canceled',
                        'type' => 'balance_transfer',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->receivedDebits->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\MoneyManagement\ReceivedDebit::class, $result->data[0]);
    }

    public function testV2MoneyManagementReceivedDebitGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/received_debits/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.received_debit',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'disputed' => [],
                'financial_account' => 'financial_account',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'canceled',
                'type' => 'balance_transfer',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->receivedDebits->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\ReceivedDebit::class, $result);
    }

    public function testV2MoneyManagementReceivedDebitMandateGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/received_debit_mandates',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.money_management.received_debit_mandate',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'currency' => 'usd',
                        'financial_account' => 'financial_account',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'status' => 'expired',
                        'type' => 'bank_transfer',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->receivedDebitMandates->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\MoneyManagement\ReceivedDebitMandate::class, $result->data[0]);
    }

    public function testV2MoneyManagementReceivedDebitMandateGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/received_debit_mandates/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.received_debit_mandate',
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'financial_account' => 'financial_account',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'expired',
                'type' => 'bank_transfer',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->receivedDebitMandates->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\ReceivedDebitMandate::class, $result);
    }

    public function testV2MoneyManagementReceivedDebitMandatePost()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/received_debit_mandates/id_123/cancel',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.received_debit_mandate',
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'financial_account' => 'financial_account',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'expired',
                'type' => 'bank_transfer',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->receivedDebitMandates->cancel(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\ReceivedDebitMandate::class, $result);
    }

    public function testV2MoneyManagementRecipientVerificationPost()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/recipient_verifications',
            ['payout_method' => 'payout_method'],
            [],
            false,
            [
                'object' => 'v2.money_management.recipient_verification',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'match_result' => 'unavailable',
                'match_result_details' => [
                    'message' => 'message',
                    'provided_name' => 'provided_name',
                ],
                'payout_method' => 'payout_method',
                'status' => 'acknowledged',
                'verification_type' => 'confirmation_of_payee',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->recipientVerifications->create([
            'payout_method' => 'payout_method',
        ]);
        self::assertInstanceOf(V2\MoneyManagement\RecipientVerification::class, $result);
    }

    public function testV2MoneyManagementRecipientVerificationGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/recipient_verifications/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.recipient_verification',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'match_result' => 'unavailable',
                'match_result_details' => [
                    'message' => 'message',
                    'provided_name' => 'provided_name',
                ],
                'payout_method' => 'payout_method',
                'status' => 'acknowledged',
                'verification_type' => 'confirmation_of_payee',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->recipientVerifications->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\RecipientVerification::class, $result);
    }

    public function testV2MoneyManagementRecipientVerificationPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/recipient_verifications/id_123/acknowledge',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.recipient_verification',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'match_result' => 'unavailable',
                'match_result_details' => [
                    'message' => 'message',
                    'provided_name' => 'provided_name',
                ],
                'payout_method' => 'payout_method',
                'status' => 'acknowledged',
                'verification_type' => 'confirmation_of_payee',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->recipientVerifications->acknowledge(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\RecipientVerification::class, $result);
    }

    public function testV2MoneyManagementRewardProgramGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/reward_programs',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.money_management.reward_program',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'fulfilled_by' => 'application',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'name' => 'name',
                        'status' => 'active',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->rewardPrograms->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\MoneyManagement\RewardProgram::class, $result->data[0]);
    }

    public function testV2MoneyManagementRewardProgramPost()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/reward_programs',
            ['fulfilled_by' => 'application', 'name' => 'name'],
            [],
            false,
            [
                'object' => 'v2.money_management.reward_program',
                'created' => '1970-01-12T21:42:34.472Z',
                'fulfilled_by' => 'application',
                'id' => 'obj_123',
                'livemode' => [],
                'name' => 'name',
                'status' => 'active',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->rewardPrograms->create([
            'fulfilled_by' => 'application',
            'name' => 'name',
        ]);
        self::assertInstanceOf(V2\MoneyManagement\RewardProgram::class, $result);
    }

    public function testV2MoneyManagementRewardProgramGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/reward_programs/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.reward_program',
                'created' => '1970-01-12T21:42:34.472Z',
                'fulfilled_by' => 'application',
                'id' => 'obj_123',
                'livemode' => [],
                'name' => 'name',
                'status' => 'active',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->rewardPrograms->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\RewardProgram::class, $result);
    }

    public function testV2MoneyManagementRewardProgramPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/reward_programs/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.reward_program',
                'created' => '1970-01-12T21:42:34.472Z',
                'fulfilled_by' => 'application',
                'id' => 'obj_123',
                'livemode' => [],
                'name' => 'name',
                'status' => 'active',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->rewardPrograms->update(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\RewardProgram::class, $result);
    }

    public function testV2MoneyManagementRewardProgramPost3()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/reward_programs/id_123/activate',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.reward_program',
                'created' => '1970-01-12T21:42:34.472Z',
                'fulfilled_by' => 'application',
                'id' => 'obj_123',
                'livemode' => [],
                'name' => 'name',
                'status' => 'active',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->rewardPrograms->activate(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\RewardProgram::class, $result);
    }

    public function testV2MoneyManagementRewardProgramPost4()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/reward_programs/id_123/deactivate',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.reward_program',
                'created' => '1970-01-12T21:42:34.472Z',
                'fulfilled_by' => 'application',
                'id' => 'obj_123',
                'livemode' => [],
                'name' => 'name',
                'status' => 'active',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->rewardPrograms->deactivate(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\RewardProgram::class, $result);
    }

    public function testV2MoneyManagementRewardProgramsRuleGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/reward_programs/reward_program_id_123/rules',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.money_management.reward_program_rule',
                        'condition' => [],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'name' => 'name',
                        'reward' => [
                            'cashback' => ['rate' => '2328725.3333333335'],
                        ],
                        'reward_program' => 'reward_program',
                        'status' => 'active',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->rewardPrograms->rules->all(
            'reward_program_id_123',
            []
        );
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\MoneyManagement\RewardProgramRule::class, $result->data[0]);
    }

    public function testV2MoneyManagementRewardProgramsRulePost()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/reward_programs/reward_program_id_123/rules',
            [
                'name' => 'name',
                'reward' => ['cashback' => ['rate' => '2328725.3333333335']],
            ],
            [],
            false,
            [
                'object' => 'v2.money_management.reward_program_rule',
                'condition' => [],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'name' => 'name',
                'reward' => ['cashback' => ['rate' => '2328725.3333333335']],
                'reward_program' => 'reward_program',
                'status' => 'active',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->rewardPrograms->rules->create(
            'reward_program_id_123',
            [
                'name' => 'name',
                'reward' => ['cashback' => ['rate' => '2328725.3333333335']],
            ]
        );
        self::assertInstanceOf(V2\MoneyManagement\RewardProgramRule::class, $result);
    }

    public function testV2MoneyManagementRewardProgramsRuleGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/reward_programs/reward_program_id_123/rules/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.reward_program_rule',
                'condition' => [],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'name' => 'name',
                'reward' => ['cashback' => ['rate' => '2328725.3333333335']],
                'reward_program' => 'reward_program',
                'status' => 'active',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->rewardPrograms->rules->retrieve(
            'reward_program_id_123',
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\RewardProgramRule::class, $result);
    }

    public function testV2MoneyManagementRewardProgramsRulePost2()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/reward_programs/reward_program_id_123/rules/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.reward_program_rule',
                'condition' => [],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'name' => 'name',
                'reward' => ['cashback' => ['rate' => '2328725.3333333335']],
                'reward_program' => 'reward_program',
                'status' => 'active',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->rewardPrograms->rules->update(
            'reward_program_id_123',
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\RewardProgramRule::class, $result);
    }

    public function testV2MoneyManagementRewardProgramsRulePost3()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/reward_programs/reward_program_id_123/rules/id_123/activate',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.reward_program_rule',
                'condition' => [],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'name' => 'name',
                'reward' => ['cashback' => ['rate' => '2328725.3333333335']],
                'reward_program' => 'reward_program',
                'status' => 'active',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->rewardPrograms->rules->activate(
            'reward_program_id_123',
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\RewardProgramRule::class, $result);
    }

    public function testV2MoneyManagementRewardProgramsRulePost4()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/reward_programs/reward_program_id_123/rules/id_123/deactivate',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.reward_program_rule',
                'condition' => [],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'name' => 'name',
                'reward' => ['cashback' => ['rate' => '2328725.3333333335']],
                'reward_program' => 'reward_program',
                'status' => 'active',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->rewardPrograms->rules->deactivate(
            'reward_program_id_123',
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\RewardProgramRule::class, $result);
    }

    public function testV2MoneyManagementRewardProgramEnrollmentGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/reward_program_enrollments',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.money_management.reward_program_enrollment',
                        'account' => 'account',
                        'card_spend' => ['issuer_program' => 'issuer_program'],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'reward_program' => 'reward_program',
                        'status' => 'active',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->rewardProgramEnrollments->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\MoneyManagement\RewardProgramEnrollment::class, $result->data[0]);
    }

    public function testV2MoneyManagementRewardProgramEnrollmentPost()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/reward_program_enrollments',
            [
                'account' => 'account',
                'card_spend' => ['issuer_program' => 'issuer_program'],
                'reward_program' => 'reward_program',
            ],
            [],
            false,
            [
                'object' => 'v2.money_management.reward_program_enrollment',
                'account' => 'account',
                'card_spend' => ['issuer_program' => 'issuer_program'],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'reward_program' => 'reward_program',
                'status' => 'active',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->rewardProgramEnrollments->create([
            'account' => 'account',
            'card_spend' => ['issuer_program' => 'issuer_program'],
            'reward_program' => 'reward_program',
        ]);
        self::assertInstanceOf(V2\MoneyManagement\RewardProgramEnrollment::class, $result);
    }

    public function testV2MoneyManagementRewardProgramEnrollmentGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/reward_program_enrollments/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.reward_program_enrollment',
                'account' => 'account',
                'card_spend' => ['issuer_program' => 'issuer_program'],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'reward_program' => 'reward_program',
                'status' => 'active',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->rewardProgramEnrollments->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\RewardProgramEnrollment::class, $result);
    }

    public function testV2MoneyManagementRewardProgramEnrollmentPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/reward_program_enrollments/id_123/activate',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.reward_program_enrollment',
                'account' => 'account',
                'card_spend' => ['issuer_program' => 'issuer_program'],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'reward_program' => 'reward_program',
                'status' => 'active',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->rewardProgramEnrollments->activate(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\RewardProgramEnrollment::class, $result);
    }

    public function testV2MoneyManagementRewardProgramEnrollmentPost3()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/reward_program_enrollments/id_123/deactivate',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.reward_program_enrollment',
                'account' => 'account',
                'card_spend' => ['issuer_program' => 'issuer_program'],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'reward_program' => 'reward_program',
                'status' => 'active',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->rewardProgramEnrollments->deactivate(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\RewardProgramEnrollment::class, $result);
    }

    public function testV2MoneyManagementSpendingMandateGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/spending_mandates',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.money_management.spending_mandate',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'currency' => 'usd',
                        'financial_account' => 'financial_account',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'status' => 'expired',
                        'type' => 'bank_transfer',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->spendingMandates->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\MoneyManagement\SpendingMandate::class, $result->data[0]);
    }

    public function testV2MoneyManagementSpendingMandatePost()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/spending_mandates',
            [
                'financial_account' => 'financial_account',
                'type' => 'bank_transfer',
            ],
            [],
            false,
            [
                'object' => 'v2.money_management.spending_mandate',
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'financial_account' => 'financial_account',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'expired',
                'type' => 'bank_transfer',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->spendingMandates->create([
            'financial_account' => 'financial_account',
            'type' => 'bank_transfer',
        ]);
        self::assertInstanceOf(V2\MoneyManagement\SpendingMandate::class, $result);
    }

    public function testV2MoneyManagementSpendingMandateGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/spending_mandates/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.spending_mandate',
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'financial_account' => 'financial_account',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'expired',
                'type' => 'bank_transfer',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->spendingMandates->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\SpendingMandate::class, $result);
    }

    public function testV2MoneyManagementSpendingMandatePost2()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/spending_mandates/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.spending_mandate',
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'financial_account' => 'financial_account',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'expired',
                'type' => 'bank_transfer',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->spendingMandates->update(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\SpendingMandate::class, $result);
    }

    public function testV2MoneyManagementSpendingMandatePost3()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/spending_mandates/id_123/cancel',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.spending_mandate',
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'financial_account' => 'financial_account',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'expired',
                'type' => 'bank_transfer',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->spendingMandates->cancel(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\SpendingMandate::class, $result);
    }

    public function testV2MoneyManagementTestHelperPost()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/test_helpers/earned_credits',
            [
                'amount' => [
                    'currency' => 'USD',
                    'value' => 96,
                ],
                'financial_account' => 'financial_account',
                'type' => 'interest',
            ],
            [],
            false,
            [
                'object' => 'v2.money_management.earned_credit_simulation',
                'livemode' => [],
                'status' => 'accepted',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->testHelpers->earnedCredits([
            'amount' => [
                'currency' => 'USD',
                'value' => 96,
            ],
            'financial_account' => 'financial_account',
            'type' => 'interest',
        ]);
        self::assertInstanceOf(V2\MoneyManagement\EarnedCreditSimulation::class, $result);
    }

    public function testV2MoneyManagementTestHelpersFinancialAddressPost()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/test_helpers/financial_addresses/id_123/credit',
            [
                'amount' => [
                    'currency' => 'USD',
                    'value' => 96,
                ],
                'network' => 'fedwire',
            ],
            [],
            false,
            [
                'object' => 'v2.money_management.financial_address_credit_simulation',
                'livemode' => [],
                'status' => 'status',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->testHelpers->financialAddresses->credit(
            'id_123',
            [
                'amount' => [
                    'currency' => 'USD',
                    'value' => 96,
                ],
                'network' => 'fedwire',
            ]
        );
        self::assertInstanceOf(V2\MoneyManagement\FinancialAddressCreditSimulation::class, $result);
    }

    public function testV2MoneyManagementTestHelpersFinancialAddressPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/test_helpers/financial_addresses/id_123/debit',
            [
                'amount' => [
                    'currency' => 'USD',
                    'value' => 96,
                ],
                'network' => 'sepa',
            ],
            [],
            false,
            [
                'object' => 'v2.money_management.financial_address_debit_simulation',
                'livemode' => [],
                'status' => 'status',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->testHelpers->financialAddresses->debit(
            'id_123',
            [
                'amount' => [
                    'currency' => 'USD',
                    'value' => 96,
                ],
                'network' => 'sepa',
            ]
        );
        self::assertInstanceOf(V2\MoneyManagement\FinancialAddressDebitSimulation::class, $result);
    }

    public function testV2MoneyManagementTestHelpersFinancialAddressPost3()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/test_helpers/financial_addresses/id_123/generate_microdeposits',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.financial_address_generated_microdeposits',
                'amounts' => [
                    '0' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                ],
                'livemode' => [],
                'status' => 'accepted',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->testHelpers->financialAddresses->generateMicrodeposits(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\FinancialAddressGeneratedMicrodeposits::class, $result);
    }

    public function testV2MoneyManagementTransactionGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/transactions',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.money_management.transaction',
                        'amount' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                        'balance_impact' => [
                            'available' => [
                                'currency' => 'USD',
                                'value' => [],
                            ],
                            'inbound_pending' => [
                                'currency' => 'USD',
                                'value' => [],
                            ],
                            'outbound_pending' => [
                                'currency' => 'USD',
                                'value' => [],
                            ],
                        ],
                        'category' => 'platform_earning_refund',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'financial_account' => 'financial_account',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'regulatory_receipt' => ['status' => 'pending'],
                        'status' => 'pending',
                        'status_transitions' => [],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->transactions->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\MoneyManagement\Transaction::class, $result->data[0]);
    }

    public function testV2MoneyManagementTransactionGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/transactions/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.transaction',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'balance_impact' => [
                    'available' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'inbound_pending' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'outbound_pending' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                ],
                'category' => 'platform_earning_refund',
                'created' => '1970-01-12T21:42:34.472Z',
                'financial_account' => 'financial_account',
                'id' => 'obj_123',
                'livemode' => [],
                'regulatory_receipt' => ['status' => 'pending'],
                'status' => 'pending',
                'status_transitions' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->transactions->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\Transaction::class, $result);
    }

    public function testV2MoneyManagementTransactionPost()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/transactions/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.transaction',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'balance_impact' => [
                    'available' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'inbound_pending' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'outbound_pending' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                ],
                'category' => 'platform_earning_refund',
                'created' => '1970-01-12T21:42:34.472Z',
                'financial_account' => 'financial_account',
                'id' => 'obj_123',
                'livemode' => [],
                'regulatory_receipt' => ['status' => 'pending'],
                'status' => 'pending',
                'status_transitions' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->transactions->update(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\Transaction::class, $result);
    }

    public function testV2MoneyManagementTransactionPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/transactions/id_123/refresh_regulatory_receipt',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.transaction',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'balance_impact' => [
                    'available' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'inbound_pending' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'outbound_pending' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                ],
                'category' => 'platform_earning_refund',
                'created' => '1970-01-12T21:42:34.472Z',
                'financial_account' => 'financial_account',
                'id' => 'obj_123',
                'livemode' => [],
                'regulatory_receipt' => ['status' => 'pending'],
                'status' => 'pending',
                'status_transitions' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->transactions->refreshRegulatoryReceipt(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\Transaction::class, $result);
    }

    public function testV2MoneyManagementTransactionEntryGet()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/transaction_entries',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.money_management.transaction_entry',
                        'balance_impact' => [
                            'available' => [
                                'currency' => 'USD',
                                'value' => [],
                            ],
                            'inbound_pending' => [
                                'currency' => 'USD',
                                'value' => [],
                            ],
                            'outbound_pending' => [
                                'currency' => 'USD',
                                'value' => [],
                            ],
                        ],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'effective_at' => '1970-01-03T20:38:28.043Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'transaction' => 'transaction',
                        'transaction_details' => [
                            'category' => 'platform_earning_refund',
                            'financial_account' => 'financial_account',
                        ],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->transactionEntries->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\MoneyManagement\TransactionEntry::class, $result->data[0]);
    }

    public function testV2MoneyManagementTransactionEntryGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/money_management/transaction_entries/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.transaction_entry',
                'balance_impact' => [
                    'available' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'inbound_pending' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'outbound_pending' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'effective_at' => '1970-01-03T20:38:28.043Z',
                'id' => 'obj_123',
                'livemode' => [],
                'transaction' => 'transaction',
                'transaction_details' => [
                    'category' => 'platform_earning_refund',
                    'financial_account' => 'financial_account',
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->moneyManagement->transactionEntries->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\TransactionEntry::class, $result);
    }

    public function testV2NetworkBusinessProfileGet()
    {
        $this->stubRequest(
            'get',
            '/v2/network/business_profiles/me',
            [],
            [],
            false,
            [
                'object' => 'v2.network.business_profile',
                'display_name' => 'display_name',
                'id' => 'obj_123',
                'livemode' => [],
                'username' => 'username',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->network->businessProfiles->me([]);
        self::assertInstanceOf(V2\Network\BusinessProfile::class, $result);
    }

    public function testV2NetworkBusinessProfileGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/network/business_profiles/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.network.business_profile',
                'display_name' => 'display_name',
                'id' => 'obj_123',
                'livemode' => [],
                'username' => 'username',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->network->businessProfiles->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Network\BusinessProfile::class, $result);
    }

    public function testV2OrchestratedCommerceAgreementGet()
    {
        $this->stubRequest(
            'get',
            '/v2/orchestrated_commerce/agreements',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.orchestrated_commerce.agreement',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'initiated_by' => 'seller',
                        'livemode' => [],
                        'orchestrator_details' => [
                            'name' => 'name',
                            'network_business_profile' => 'network_business_profile',
                        ],
                        'seller_details' => [
                            'network_business_profile' => 'network_business_profile',
                        ],
                        'status' => 'partially_confirmed',
                        'status_transitions' => [],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->orchestratedCommerce->agreements->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\OrchestratedCommerce\Agreement::class, $result->data[0]);
    }

    public function testV2OrchestratedCommerceAgreementPost()
    {
        $this->stubRequest(
            'post',
            '/v2/orchestrated_commerce/agreements',
            ['orchestrator' => 'orchestrator'],
            [],
            false,
            [
                'object' => 'v2.orchestrated_commerce.agreement',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'initiated_by' => 'seller',
                'livemode' => [],
                'orchestrator_details' => [
                    'name' => 'name',
                    'network_business_profile' => 'network_business_profile',
                ],
                'seller_details' => [
                    'network_business_profile' => 'network_business_profile',
                ],
                'status' => 'partially_confirmed',
                'status_transitions' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->orchestratedCommerce->agreements->create([
            'orchestrator' => 'orchestrator',
        ]);
        self::assertInstanceOf(V2\OrchestratedCommerce\Agreement::class, $result);
    }

    public function testV2OrchestratedCommerceAgreementGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/orchestrated_commerce/agreements/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.orchestrated_commerce.agreement',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'initiated_by' => 'seller',
                'livemode' => [],
                'orchestrator_details' => [
                    'name' => 'name',
                    'network_business_profile' => 'network_business_profile',
                ],
                'seller_details' => [
                    'network_business_profile' => 'network_business_profile',
                ],
                'status' => 'partially_confirmed',
                'status_transitions' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->orchestratedCommerce->agreements->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\OrchestratedCommerce\Agreement::class, $result);
    }

    public function testV2OrchestratedCommerceAgreementPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/orchestrated_commerce/agreements/id_123/confirm',
            [],
            [],
            false,
            [
                'object' => 'v2.orchestrated_commerce.agreement',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'initiated_by' => 'seller',
                'livemode' => [],
                'orchestrator_details' => [
                    'name' => 'name',
                    'network_business_profile' => 'network_business_profile',
                ],
                'seller_details' => [
                    'network_business_profile' => 'network_business_profile',
                ],
                'status' => 'partially_confirmed',
                'status_transitions' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->orchestratedCommerce->agreements->confirm(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\OrchestratedCommerce\Agreement::class, $result);
    }

    public function testV2OrchestratedCommerceAgreementPost3()
    {
        $this->stubRequest(
            'post',
            '/v2/orchestrated_commerce/agreements/id_123/terminate',
            [],
            [],
            false,
            [
                'object' => 'v2.orchestrated_commerce.agreement',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'initiated_by' => 'seller',
                'livemode' => [],
                'orchestrator_details' => [
                    'name' => 'name',
                    'network_business_profile' => 'network_business_profile',
                ],
                'seller_details' => [
                    'network_business_profile' => 'network_business_profile',
                ],
                'status' => 'partially_confirmed',
                'status_transitions' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->orchestratedCommerce->agreements->terminate(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\OrchestratedCommerce\Agreement::class, $result);
    }

    public function testV2PaymentsOffSessionPaymentGet()
    {
        $this->stubRequest(
            'get',
            '/v2/payments/off_session_payments',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.payments.off_session_payment',
                        'amount_total' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'currency' => 'usd',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'metadata' => ['key' => 'metadata'],
                        'payment_method' => 'payment_method',
                        'payments_orchestration' => ['enabled' => []],
                        'retries' => [
                            'attempts' => [],
                            'enabled' => [],
                        ],
                        'status' => 'paused',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->payments->offSessionPayments->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Payments\OffSessionPayment::class, $result->data[0]);
    }

    public function testV2PaymentsOffSessionPaymentPost()
    {
        $this->stubRequest(
            'post',
            '/v2/payments/off_session_payments',
            [
                'retries' => [
                    'enabled' => true,
                    'retry_policy' => 'retry_policy',
                ],
            ],
            [],
            false,
            [
                'object' => 'v2.payments.off_session_payment',
                'amount_total' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'id' => 'obj_123',
                'livemode' => [],
                'metadata' => ['key' => 'metadata'],
                'payment_method' => 'payment_method',
                'payments_orchestration' => ['enabled' => []],
                'retries' => [
                    'attempts' => [],
                    'enabled' => [],
                ],
                'status' => 'paused',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->payments->offSessionPayments->create([
            'retries' => [
                'enabled' => true,
                'retry_policy' => 'retry_policy',
            ],
        ]);
        self::assertInstanceOf(V2\Payments\OffSessionPayment::class, $result);
    }

    public function testV2PaymentsOffSessionPaymentGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/payments/off_session_payments/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.payments.off_session_payment',
                'amount_total' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'id' => 'obj_123',
                'livemode' => [],
                'metadata' => ['key' => 'metadata'],
                'payment_method' => 'payment_method',
                'payments_orchestration' => ['enabled' => []],
                'retries' => [
                    'attempts' => [],
                    'enabled' => [],
                ],
                'status' => 'paused',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->payments->offSessionPayments->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Payments\OffSessionPayment::class, $result);
    }

    public function testV2PaymentsOffSessionPaymentPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/payments/off_session_payments/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.payments.off_session_payment',
                'amount_total' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'id' => 'obj_123',
                'livemode' => [],
                'metadata' => ['key' => 'metadata'],
                'payment_method' => 'payment_method',
                'payments_orchestration' => ['enabled' => []],
                'retries' => [
                    'attempts' => [],
                    'enabled' => [],
                ],
                'status' => 'paused',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->payments->offSessionPayments->update(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Payments\OffSessionPayment::class, $result);
    }

    public function testV2PaymentsOffSessionPaymentPost3()
    {
        $this->stubRequest(
            'post',
            '/v2/payments/off_session_payments/id_123/cancel',
            [],
            [],
            false,
            [
                'object' => 'v2.payments.off_session_payment',
                'amount_total' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'id' => 'obj_123',
                'livemode' => [],
                'metadata' => ['key' => 'metadata'],
                'payment_method' => 'payment_method',
                'payments_orchestration' => ['enabled' => []],
                'retries' => [
                    'attempts' => [],
                    'enabled' => [],
                ],
                'status' => 'paused',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->payments->offSessionPayments->cancel(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Payments\OffSessionPayment::class, $result);
    }

    public function testV2PaymentsOffSessionPaymentPost4()
    {
        $this->stubRequest(
            'post',
            '/v2/payments/off_session_payments/id_123/pause',
            [],
            [],
            false,
            [
                'object' => 'v2.payments.off_session_payment',
                'amount_total' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'id' => 'obj_123',
                'livemode' => [],
                'metadata' => ['key' => 'metadata'],
                'payment_method' => 'payment_method',
                'payments_orchestration' => ['enabled' => []],
                'retries' => [
                    'attempts' => [],
                    'enabled' => [],
                ],
                'status' => 'paused',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->payments->offSessionPayments->pause(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Payments\OffSessionPayment::class, $result);
    }

    public function testV2PaymentsOffSessionPaymentPost5()
    {
        $this->stubRequest(
            'post',
            '/v2/payments/off_session_payments/id_123/resume',
            [],
            [],
            false,
            [
                'object' => 'v2.payments.off_session_payment',
                'amount_total' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'currency' => 'usd',
                'id' => 'obj_123',
                'livemode' => [],
                'metadata' => ['key' => 'metadata'],
                'payment_method' => 'payment_method',
                'payments_orchestration' => ['enabled' => []],
                'retries' => [
                    'attempts' => [],
                    'enabled' => [],
                ],
                'status' => 'paused',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->payments->offSessionPayments->resume(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Payments\OffSessionPayment::class, $result);
    }

    public function testV2PaymentsSettlementAllocationIntentGet()
    {
        $this->stubRequest(
            'get',
            '/v2/payments/settlement_allocation_intents',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.payments.settlement_allocation_intent',
                        'amount' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'expected_settlement_date' => '1970-01-22T14:14:13.629Z',
                        'financial_account' => 'financial_account',
                        'id' => 'obj_123',
                        'linked_credits' => ['0' => 'linked_credits'],
                        'livemode' => [],
                        'reference' => 'reference',
                        'status' => 'canceled',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->payments->settlementAllocationIntents->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Payments\SettlementAllocationIntent::class, $result->data[0]);
    }

    public function testV2PaymentsSettlementAllocationIntentPost()
    {
        $this->stubRequest(
            'post',
            '/v2/payments/settlement_allocation_intents',
            [
                'amount' => [
                    'currency' => 'USD',
                    'value' => 96,
                ],
                'expected_settlement_date' => '1970-01-22T14:14:13.629Z',
                'financial_account' => 'financial_account',
                'reference' => 'reference',
            ],
            [],
            false,
            [
                'object' => 'v2.payments.settlement_allocation_intent',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'expected_settlement_date' => '1970-01-22T14:14:13.629Z',
                'financial_account' => 'financial_account',
                'id' => 'obj_123',
                'linked_credits' => ['0' => 'linked_credits'],
                'livemode' => [],
                'reference' => 'reference',
                'status' => 'canceled',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->payments->settlementAllocationIntents->create([
            'amount' => [
                'currency' => 'USD',
                'value' => 96,
            ],
            'expected_settlement_date' => '1970-01-22T14:14:13.629Z',
            'financial_account' => 'financial_account',
            'reference' => 'reference',
        ]);
        self::assertInstanceOf(V2\Payments\SettlementAllocationIntent::class, $result);
    }

    public function testV2PaymentsSettlementAllocationIntentGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/payments/settlement_allocation_intents/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.payments.settlement_allocation_intent',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'expected_settlement_date' => '1970-01-22T14:14:13.629Z',
                'financial_account' => 'financial_account',
                'id' => 'obj_123',
                'linked_credits' => ['0' => 'linked_credits'],
                'livemode' => [],
                'reference' => 'reference',
                'status' => 'canceled',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->payments->settlementAllocationIntents->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Payments\SettlementAllocationIntent::class, $result);
    }

    public function testV2PaymentsSettlementAllocationIntentPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/payments/settlement_allocation_intents/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.payments.settlement_allocation_intent',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'expected_settlement_date' => '1970-01-22T14:14:13.629Z',
                'financial_account' => 'financial_account',
                'id' => 'obj_123',
                'linked_credits' => ['0' => 'linked_credits'],
                'livemode' => [],
                'reference' => 'reference',
                'status' => 'canceled',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->payments->settlementAllocationIntents->update(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Payments\SettlementAllocationIntent::class, $result);
    }

    public function testV2PaymentsSettlementAllocationIntentPost3()
    {
        $this->stubRequest(
            'post',
            '/v2/payments/settlement_allocation_intents/id_123/cancel',
            [],
            [],
            false,
            [
                'object' => 'v2.payments.settlement_allocation_intent',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'expected_settlement_date' => '1970-01-22T14:14:13.629Z',
                'financial_account' => 'financial_account',
                'id' => 'obj_123',
                'linked_credits' => ['0' => 'linked_credits'],
                'livemode' => [],
                'reference' => 'reference',
                'status' => 'canceled',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->payments->settlementAllocationIntents->cancel(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Payments\SettlementAllocationIntent::class, $result);
    }

    public function testV2PaymentsSettlementAllocationIntentPost4()
    {
        $this->stubRequest(
            'post',
            '/v2/payments/settlement_allocation_intents/id_123/submit',
            [],
            [],
            false,
            [
                'object' => 'v2.payments.settlement_allocation_intent',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'expected_settlement_date' => '1970-01-22T14:14:13.629Z',
                'financial_account' => 'financial_account',
                'id' => 'obj_123',
                'linked_credits' => ['0' => 'linked_credits'],
                'livemode' => [],
                'reference' => 'reference',
                'status' => 'canceled',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->payments->settlementAllocationIntents->submit(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Payments\SettlementAllocationIntent::class, $result);
    }

    public function testV2PaymentsSettlementAllocationIntentsSplitGet()
    {
        $this->stubRequest(
            'get',
            '/v2/payments/settlement_allocation_intents/settlement_allocation_intent_id_123/splits',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.payments.settlement_allocation_intent_split',
                        'account' => 'account',
                        'amount' => [
                            'currency' => 'USD',
                            'value' => [],
                        ],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'settlement_allocation_intent' => 'settlement_allocation_intent',
                        'status' => 'canceled',
                        'type' => 'credit',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->payments->settlementAllocationIntents->splits->all(
            'settlement_allocation_intent_id_123',
            []
        );
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Payments\SettlementAllocationIntentSplit::class, $result->data[0]);
    }

    public function testV2PaymentsSettlementAllocationIntentsSplitPost()
    {
        $this->stubRequest(
            'post',
            '/v2/payments/settlement_allocation_intents/settlement_allocation_intent_id_123/splits',
            [
                'account' => 'account',
                'amount' => [
                    'currency' => 'USD',
                    'value' => 96,
                ],
                'type' => 'credit',
            ],
            [],
            false,
            [
                'object' => 'v2.payments.settlement_allocation_intent_split',
                'account' => 'account',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'settlement_allocation_intent' => 'settlement_allocation_intent',
                'status' => 'canceled',
                'type' => 'credit',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->payments->settlementAllocationIntents->splits->create(
            'settlement_allocation_intent_id_123',
            [
                'account' => 'account',
                'amount' => [
                    'currency' => 'USD',
                    'value' => 96,
                ],
                'type' => 'credit',
            ]
        );
        self::assertInstanceOf(V2\Payments\SettlementAllocationIntentSplit::class, $result);
    }

    public function testV2PaymentsSettlementAllocationIntentsSplitGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/payments/settlement_allocation_intents/settlement_allocation_intent_id_123/splits/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.payments.settlement_allocation_intent_split',
                'account' => 'account',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'settlement_allocation_intent' => 'settlement_allocation_intent',
                'status' => 'canceled',
                'type' => 'credit',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->payments->settlementAllocationIntents->splits->retrieve(
            'settlement_allocation_intent_id_123',
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Payments\SettlementAllocationIntentSplit::class, $result);
    }

    public function testV2PaymentsSettlementAllocationIntentsSplitPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/payments/settlement_allocation_intents/settlement_allocation_intent_id_123/splits/id_123/cancel',
            [],
            [],
            false,
            [
                'object' => 'v2.payments.settlement_allocation_intent_split',
                'account' => 'account',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'settlement_allocation_intent' => 'settlement_allocation_intent',
                'status' => 'canceled',
                'type' => 'credit',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->payments->settlementAllocationIntents->splits->cancel(
            'settlement_allocation_intent_id_123',
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Payments\SettlementAllocationIntentSplit::class, $result);
    }

    public function testV2ProvisioningCatalogProviderGet()
    {
        $this->stubRequest(
            'get',
            '/v2/provisioning/catalog/providers',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.provisioning.provider',
                        'capabilities' => ['0' => 'capabilities'],
                        'categories' => ['0' => 'categories'],
                        'configuration_schema' => [
                            'int_key' => [],
                            'string_key' => 'value',
                            'boolean_key' => [],
                            'object_key' => [
                                'object_int_key' => [],
                                'object_string_key' => 'value',
                                'object_boolean_key' => [],
                            ],
                            'array_key' => [
                                '0' => [],
                                '1' => [],
                                '2' => [],
                            ],
                        ],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'deep_link_purposes' => ['0' => 'deep_link_purposes'],
                        'description' => 'description',
                        'development' => [],
                        'id' => 'obj_123',
                        'livemode' => [],
                        'name' => 'name',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->provisioning->catalog->providers->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Provisioning\Provider::class, $result->data[0]);
    }

    public function testV2ProvisioningCatalogServiceGet()
    {
        $this->stubRequest(
            'get',
            '/v2/provisioning/catalog/services',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.provisioning.provider_service_detail',
                        'allowed_updates' => [
                            '0' => [
                                'direction' => 'down',
                                'service' => 'service',
                            ],
                        ],
                        'availability' => 'not_in_country',
                        'categories' => ['0' => 'categories'],
                        'configuration_schema' => [
                            'int_key' => [],
                            'string_key' => 'value',
                            'boolean_key' => [],
                            'object_key' => [
                                'object_int_key' => [],
                                'object_string_key' => 'value',
                                'object_boolean_key' => [],
                            ],
                            'array_key' => [
                                '0' => [],
                                '1' => [],
                                '2' => [],
                            ],
                        ],
                        'constraints' => ['0' => ['type' => 'count']],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'description' => 'description',
                        'development' => [],
                        'id' => 'obj_123',
                        'kind' => 'deployable',
                        'livemode' => [],
                        'pricing' => [
                            'component' => [
                                'options' => [
                                    '0' => [
                                        'paid' => ['type' => 'free'],
                                        'parent_services' => [
                                            '0' => 'parent_services',
                                        ],
                                        'type' => 'free',
                                    ],
                                ],
                            ],
                            'paid' => ['type' => 'free'],
                            'paid_pricing' => [
                                '0' => [
                                    'configuration' => [
                                        'int_key' => [],
                                        'string_key' => 'value',
                                        'boolean_key' => [],
                                        'object_key' => [
                                            'object_int_key' => [],
                                            'object_string_key' => 'value',
                                            'object_boolean_key' => [],
                                        ],
                                        'array_key' => [
                                            '0' => [],
                                            '1' => [],
                                            '2' => [],
                                        ],
                                    ],
                                    'type' => 'free',
                                ],
                            ],
                            'type' => 'component',
                        ],
                        'provider' => 'provider',
                        'provider_name' => 'provider_name',
                        'scope' => 'account',
                        'service_id' => 'service_id',
                        'updateable_to' => ['0' => 'updateable_to'],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->provisioning->catalog->services->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Provisioning\ProviderServiceDetail::class, $result->data[0]);
    }

    public function testV2ProvisioningEligibilityGet()
    {
        $this->stubRequest(
            'get',
            '/v2/provisioning/eligibility',
            [],
            [],
            false,
            [
                'object' => 'v2.provisioning.eligibility',
                'is_eligible' => [],
                'livemode' => [],
                'requirements' => ['0' => 'requirements'],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->provisioning->eligibility->retrieve([]);
        self::assertInstanceOf(V2\Provisioning\Eligibility::class, $result);
    }

    public function testV2ProvisioningPaymentMethodRequestPost()
    {
        $this->stubRequest(
            'post',
            '/v2/provisioning/payment_method_requests',
            [],
            [],
            false,
            [
                'object' => 'v2.provisioning.payment_method_request',
                'checkout_session_url' => 'checkout_session_url',
                'livemode' => [],
                'status' => 'checkout_initiated',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->provisioning->paymentMethodRequests->create([]);
        self::assertInstanceOf(V2\Provisioning\PaymentMethodRequest::class, $result);
    }

    public function testV2ProvisioningPaymentProfileGet()
    {
        $this->stubRequest(
            'get',
            '/v2/provisioning/payment_profile',
            [],
            [],
            false,
            [
                'object' => 'v2.provisioning.payment_profile',
                'card_last4' => 'card_last4',
                'livemode' => [],
                'providers' => ['0' => ['provider' => 'provider']],
                'shared_with_providers' => ['0' => 'shared_with_providers'],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->provisioning->paymentProfile->retrieve([]);
        self::assertInstanceOf(V2\Provisioning\PaymentProfile::class, $result);
    }

    public function testV2ProvisioningPaymentProfilePost()
    {
        $this->stubRequest(
            'post',
            '/v2/provisioning/payment_profile/update_limit',
            [
                'usage_limits' => [
                    'currency' => 'usd',
                    'max_amount' => '803901331',
                    'recurring_interval' => 'year',
                ],
            ],
            [],
            false,
            [
                'object' => 'v2.provisioning.payment_profile',
                'card_last4' => 'card_last4',
                'livemode' => [],
                'providers' => ['0' => ['provider' => 'provider']],
                'shared_with_providers' => ['0' => 'shared_with_providers'],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->provisioning->paymentProfile->updateLimit([
            'usage_limits' => [
                'currency' => 'usd',
                'max_amount' => 803901331,
                'recurring_interval' => 'year',
            ],
        ]);
        self::assertInstanceOf(V2\Provisioning\PaymentProfile::class, $result);
    }

    public function testV2ProvisioningProjectPost()
    {
        $this->stubRequest(
            'post',
            '/v2/provisioning/projects',
            ['name' => 'name'],
            [],
            false,
            [
                'object' => 'v2.provisioning.project',
                'catalog' => 'testing',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'name' => 'name',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->provisioning->projects->create([
            'name' => 'name',
        ]);
        self::assertInstanceOf(V2\Provisioning\Project::class, $result);
    }

    public function testV2ProvisioningProviderConnectionGet()
    {
        $this->stubRequest(
            'get',
            '/v2/provisioning/provider_connections',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.provisioning.provider_connection',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'provider' => 'provider',
                        'status' => 'active',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->provisioning->providerConnections->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Provisioning\ProviderConnection::class, $result->data[0]);
    }

    public function testV2ProvisioningProviderConnectionPost()
    {
        $this->stubRequest(
            'post',
            '/v2/provisioning/provider_connections/id_123/unlink',
            [],
            [],
            false,
            [
                'object' => 'v2.provisioning.provider_connection',
                'id' => 'obj_123',
                'livemode' => [],
                'provider' => 'provider',
                'status' => 'active',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->provisioning->providerConnections->unlink(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Provisioning\ProviderConnection::class, $result);
    }

    public function testV2ProvisioningProviderConnectionRequestPost()
    {
        $this->stubRequest(
            'post',
            '/v2/provisioning/provider_connection_requests',
            [
                'configuration' => [
                    'int_key' => 123,
                    'string_key' => 'value',
                    'boolean_key' => true,
                    'object_key' => [
                        'object_int_key' => 123,
                        'object_string_key' => 'value',
                        'object_boolean_key' => true,
                    ],
                    'array_key' => [1, 2, 3],
                ],
            ],
            [],
            false,
            [
                'object' => 'v2.provisioning.provider_connection_request',
                'id' => 'obj_123',
                'livemode' => [],
                'provider' => 'provider',
                'request_status' => 'error',
                'scopes' => ['0' => 'scopes'],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->provisioning->providerConnectionRequests->create([
            'configuration' => [
                'int_key' => 123,
                'string_key' => 'value',
                'boolean_key' => true,
                'object_key' => [
                    'object_int_key' => 123,
                    'object_string_key' => 'value',
                    'object_boolean_key' => true,
                ],
                'array_key' => [1, 2, 3],
            ],
        ]);
        self::assertInstanceOf(V2\Provisioning\ProviderConnectionRequest::class, $result);
    }

    public function testV2ProvisioningProviderConnectionRequestGet()
    {
        $this->stubRequest(
            'get',
            '/v2/provisioning/provider_connection_requests/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.provisioning.provider_connection_request',
                'id' => 'obj_123',
                'livemode' => [],
                'provider' => 'provider',
                'request_status' => 'error',
                'scopes' => ['0' => 'scopes'],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->provisioning->providerConnectionRequests->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Provisioning\ProviderConnectionRequest::class, $result);
    }

    public function testV2ProvisioningProviderConnectionRequestPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/provisioning/provider_connection_requests/id_123/submit_information',
            [
                'information' => [
                    'int_key' => 123,
                    'string_key' => 'value',
                    'boolean_key' => true,
                    'object_key' => [
                        'object_int_key' => 123,
                        'object_string_key' => 'value',
                        'object_boolean_key' => true,
                    ],
                    'array_key' => [1, 2, 3],
                ],
            ],
            [],
            false,
            [
                'object' => 'v2.provisioning.provider_connection_request',
                'id' => 'obj_123',
                'livemode' => [],
                'provider' => 'provider',
                'request_status' => 'error',
                'scopes' => ['0' => 'scopes'],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->provisioning->providerConnectionRequests->submitInformation(
            'id_123',
            [
                'information' => [
                    'int_key' => 123,
                    'string_key' => 'value',
                    'boolean_key' => true,
                    'object_key' => [
                        'object_int_key' => 123,
                        'object_string_key' => 'value',
                        'object_boolean_key' => true,
                    ],
                    'array_key' => [1, 2, 3],
                ],
            ]
        );
        self::assertInstanceOf(V2\Provisioning\ProviderConnectionRequest::class, $result);
    }

    public function testV2ProvisioningResourcePost()
    {
        $this->stubRequest(
            'post',
            '/v2/provisioning/resources',
            [
                'configuration' => [
                    'int_key' => 123,
                    'string_key' => 'value',
                    'boolean_key' => true,
                    'object_key' => [
                        'object_int_key' => 123,
                        'object_string_key' => 'value',
                        'object_boolean_key' => true,
                    ],
                    'array_key' => [1, 2, 3],
                ],
                'provider' => 'provider',
                'service_ref' => 'service_ref',
            ],
            [],
            false,
            [
                'object' => 'v2.provisioning.resource',
                'created' => '1970-01-12T21:42:34.472Z',
                'environment' => 'prod',
                'id' => 'obj_123',
                'livemode' => [],
                'provider' => 'provider',
                'service_ref' => 'service_ref',
                'status' => 'complete',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->provisioning->resources->create([
            'configuration' => [
                'int_key' => 123,
                'string_key' => 'value',
                'boolean_key' => true,
                'object_key' => [
                    'object_int_key' => 123,
                    'object_string_key' => 'value',
                    'object_boolean_key' => true,
                ],
                'array_key' => [1, 2, 3],
            ],
            'provider' => 'provider',
            'service_ref' => 'service_ref',
        ]);
        self::assertInstanceOf(V2\Provisioning\Resource::class, $result);
    }

    public function testV2ProvisioningResourcePost2()
    {
        $this->stubRequest(
            'post',
            '/v2/provisioning/resources/link',
            ['provider' => 'provider', 'service_ref' => 'service_ref'],
            [],
            false,
            [
                'object' => 'v2.provisioning.resource',
                'created' => '1970-01-12T21:42:34.472Z',
                'environment' => 'prod',
                'id' => 'obj_123',
                'livemode' => [],
                'provider' => 'provider',
                'service_ref' => 'service_ref',
                'status' => 'complete',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->provisioning->resources->link([
            'provider' => 'provider',
            'service_ref' => 'service_ref',
        ]);
        self::assertInstanceOf(V2\Provisioning\Resource::class, $result);
    }

    public function testV2ProvisioningResourceGet()
    {
        $this->stubRequest(
            'get',
            '/v2/provisioning/resources/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.provisioning.resource',
                'created' => '1970-01-12T21:42:34.472Z',
                'environment' => 'prod',
                'id' => 'obj_123',
                'livemode' => [],
                'provider' => 'provider',
                'service_ref' => 'service_ref',
                'status' => 'complete',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->provisioning->resources->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Provisioning\Resource::class, $result);
    }

    public function testV2ProvisioningResourcePost3()
    {
        $this->stubRequest(
            'post',
            '/v2/provisioning/resources/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.provisioning.resource',
                'created' => '1970-01-12T21:42:34.472Z',
                'environment' => 'prod',
                'id' => 'obj_123',
                'livemode' => [],
                'provider' => 'provider',
                'service_ref' => 'service_ref',
                'status' => 'complete',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->provisioning->resources->update(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Provisioning\Resource::class, $result);
    }

    public function testV2ProvisioningResourcePost4()
    {
        $this->stubRequest(
            'post',
            '/v2/provisioning/resources/id_123/remove',
            [],
            [],
            false,
            [
                'object' => 'v2.provisioning.resource',
                'created' => '1970-01-12T21:42:34.472Z',
                'environment' => 'prod',
                'id' => 'obj_123',
                'livemode' => [],
                'provider' => 'provider',
                'service_ref' => 'service_ref',
                'status' => 'complete',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->provisioning->resources->remove(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Provisioning\Resource::class, $result);
    }

    public function testV2ProvisioningResourcePost5()
    {
        $this->stubRequest(
            'post',
            '/v2/provisioning/resources/id_123/reveal_access_configuration',
            [],
            [],
            false,
            [
                'object' => 'v2.provisioning.resource_access_configuration',
                'configuration' => ['key' => 'configuration'],
                'created' => '1970-01-12T21:42:34.472Z',
                'livemode' => [],
                'resource' => 'resource',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->provisioning->resources->revealAccessConfiguration(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Provisioning\ResourceAccessConfiguration::class, $result);
    }

    public function testV2ProvisioningResourcePost6()
    {
        $this->stubRequest(
            'post',
            '/v2/provisioning/resources/id_123/rotate_credentials',
            [],
            [],
            false,
            [
                'object' => 'v2.provisioning.resource',
                'created' => '1970-01-12T21:42:34.472Z',
                'environment' => 'prod',
                'id' => 'obj_123',
                'livemode' => [],
                'provider' => 'provider',
                'service_ref' => 'service_ref',
                'status' => 'complete',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->provisioning->resources->rotateCredentials(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Provisioning\Resource::class, $result);
    }

    public function testV2ProvisioningResourcePost7()
    {
        $this->stubRequest(
            'post',
            '/v2/provisioning/resources/id_123/submit_information',
            [
                'submitted_information' => [
                    'int_key' => 123,
                    'string_key' => 'value',
                    'boolean_key' => true,
                    'object_key' => [
                        'object_int_key' => 123,
                        'object_string_key' => 'value',
                        'object_boolean_key' => true,
                    ],
                    'array_key' => [1, 2, 3],
                ],
            ],
            [],
            false,
            [
                'object' => 'v2.provisioning.resource',
                'created' => '1970-01-12T21:42:34.472Z',
                'environment' => 'prod',
                'id' => 'obj_123',
                'livemode' => [],
                'provider' => 'provider',
                'service_ref' => 'service_ref',
                'status' => 'complete',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->provisioning->resources->submitInformation(
            'id_123',
            [
                'submitted_information' => [
                    'int_key' => 123,
                    'string_key' => 'value',
                    'boolean_key' => true,
                    'object_key' => [
                        'object_int_key' => 123,
                        'object_string_key' => 'value',
                        'object_boolean_key' => true,
                    ],
                    'array_key' => [1, 2, 3],
                ],
            ]
        );
        self::assertInstanceOf(V2\Provisioning\Resource::class, $result);
    }

    public function testV2ProvisioningResourcePost8()
    {
        $this->stubRequest(
            'post',
            '/v2/provisioning/resources/id_123/unlink',
            [],
            [],
            false,
            [
                'object' => 'v2.provisioning.resource',
                'created' => '1970-01-12T21:42:34.472Z',
                'environment' => 'prod',
                'id' => 'obj_123',
                'livemode' => [],
                'provider' => 'provider',
                'service_ref' => 'service_ref',
                'status' => 'complete',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->provisioning->resources->unlink(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Provisioning\Resource::class, $result);
    }

    public function testV2ReportingReportGet()
    {
        $this->stubRequest(
            'get',
            '/v2/reporting/reports/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.reporting.report',
                'id' => 'obj_123',
                'livemode' => [],
                'name' => 'name',
                'parameters' => [
                    'key' => [
                        'description' => 'description',
                        'required' => [],
                        'type' => 'string',
                    ],
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->reporting->reports->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Reporting\Report::class, $result);
    }

    public function testV2ReportingReportRunPost()
    {
        $this->stubRequest(
            'post',
            '/v2/reporting/report_runs',
            [
                'report' => 'report',
                'report_parameters' => [
                    'int_key' => 123,
                    'string_key' => 'value',
                    'boolean_key' => true,
                    'object_key' => [
                        'object_int_key' => 123,
                        'object_string_key' => 'value',
                        'object_boolean_key' => true,
                    ],
                    'array_key' => [1, 2, 3],
                ],
            ],
            [],
            false,
            [
                'object' => 'v2.reporting.report_run',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'report' => 'report',
                'report_name' => 'report_name',
                'report_parameters' => [
                    'int_key' => [],
                    'string_key' => 'value',
                    'boolean_key' => [],
                    'object_key' => [
                        'object_int_key' => [],
                        'object_string_key' => 'value',
                        'object_boolean_key' => [],
                    ],
                    'array_key' => [
                        '0' => [],
                        '1' => [],
                        '2' => [],
                    ],
                ],
                'status' => 'failed',
                'status_details' => ['key' => []],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->reporting->reportRuns->create([
            'report' => 'report',
            'report_parameters' => [
                'int_key' => 123,
                'string_key' => 'value',
                'boolean_key' => true,
                'object_key' => [
                    'object_int_key' => 123,
                    'object_string_key' => 'value',
                    'object_boolean_key' => true,
                ],
                'array_key' => [1, 2, 3],
            ],
        ]);
        self::assertInstanceOf(V2\Reporting\ReportRun::class, $result);
    }

    public function testV2ReportingReportRunGet()
    {
        $this->stubRequest(
            'get',
            '/v2/reporting/report_runs/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.reporting.report_run',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'report' => 'report',
                'report_name' => 'report_name',
                'report_parameters' => [
                    'int_key' => [],
                    'string_key' => 'value',
                    'boolean_key' => [],
                    'object_key' => [
                        'object_int_key' => [],
                        'object_string_key' => 'value',
                        'object_boolean_key' => [],
                    ],
                    'array_key' => [
                        '0' => [],
                        '1' => [],
                        '2' => [],
                    ],
                ],
                'status' => 'failed',
                'status_details' => ['key' => []],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->reporting->reportRuns->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Reporting\ReportRun::class, $result);
    }

    public function testV2RiskEvaluationOutcomeGet()
    {
        $this->stubRequest(
            'get',
            '/v2/risk/evaluation_outcomes',
            ['account_details' => ['account' => 'account']],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.risk.evaluation_outcome',
                        'account_details' => [],
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'origin' => 'rule_outcome',
                        'type' => 'delinquency',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->risk->evaluationOutcomes->all([
            'account_details' => ['account' => 'account'],
        ]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Risk\EvaluationOutcome::class, $result->data[0]);
    }

    public function testV2RiskEvaluationOutcomeGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/risk/evaluation_outcomes/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.risk.evaluation_outcome',
                'account_details' => [],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'origin' => 'rule_outcome',
                'type' => 'delinquency',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->risk->evaluationOutcomes->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Risk\EvaluationOutcome::class, $result);
    }

    public function testV2RiskFormGet()
    {
        $this->stubRequest(
            'get',
            '/v2/risk/forms/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.risk.form',
                'closed_at' => '1970-01-06T13:53:35.258Z',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'opened_at' => '1970-01-18T22:56:33.737Z',
                'status' => 'closed',
                'type' => 'appeal',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->risk->forms->retrieve('id_123', []);
        self::assertInstanceOf(V2\Risk\Form::class, $result);
    }

    public function testV2RiskFormPost()
    {
        $this->stubRequest(
            'post',
            '/v2/risk/forms/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.risk.form',
                'closed_at' => '1970-01-06T13:53:35.258Z',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'opened_at' => '1970-01-18T22:56:33.737Z',
                'status' => 'closed',
                'type' => 'appeal',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->risk->forms->update('id_123', []);
        self::assertInstanceOf(V2\Risk\Form::class, $result);
    }

    public function testV2SignalsAccountActivityPost()
    {
        $this->stubRequest(
            'post',
            '/v2/signals/account_activities',
            ['type' => 'mfa_addition'],
            [],
            false,
            [
                'object' => 'v2.signals.account_activity',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'occurred_at' => '1970-01-10T01:49:44.717Z',
                'type' => 'mfa_addition',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->signals->accountActivities->create([
            'type' => 'mfa_addition',
        ]);
        self::assertInstanceOf(V2\Signals\AccountActivity::class, $result);
    }

    public function testV2SignalsAccountActivityDelete()
    {
        $this->stubRequest(
            'delete',
            '/v2/signals/account_activities/id_123',
            [],
            [],
            false,
            [
                'id' => 'abc_123',
                'object' => 'some.object.tag',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->signals->accountActivities->delete(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\DeletedObject::class, $result);
    }

    public function testV2SignalsAccountActivityGet()
    {
        $this->stubRequest(
            'get',
            '/v2/signals/account_activities/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.signals.account_activity',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'occurred_at' => '1970-01-10T01:49:44.717Z',
                'type' => 'mfa_addition',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->signals->accountActivities->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Signals\AccountActivity::class, $result);
    }

    public function testV2SignalsAccountEvaluationPost()
    {
        $this->stubRequest(
            'post',
            '/v2/signals/account_evaluations',
            [
                'account_details' => [
                    'account' => 'account',
                    'customer' => 'customer',
                    'data' => [
                        'contact_email' => 'contact_email',
                        'defaults' => [
                            'profile' => [
                                'business_url' => 'business_url',
                                'doing_business_as' => 'doing_business_as',
                                'product_description' => 'product_description',
                            ],
                        ],
                        'identity' => [
                            'business_details' => [
                                'registered_name' => 'registered_name',
                            ],
                        ],
                    ],
                ],
                'requested_signals' => ['user_account_sharing'],
            ],
            [],
            false,
            [
                'object' => 'v2.signals.account_evaluation',
                'account_details' => [],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'pending_signals' => ['0' => 'user_affinity'],
                'requested_signals' => ['0' => 'user_account_sharing'],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->signals->accountEvaluations->create([
            'account_details' => [
                'account' => 'account',
                'customer' => 'customer',
                'data' => [
                    'contact_email' => 'contact_email',
                    'defaults' => [
                        'profile' => [
                            'business_url' => 'business_url',
                            'doing_business_as' => 'doing_business_as',
                            'product_description' => 'product_description',
                        ],
                    ],
                    'identity' => [
                        'business_details' => [
                            'registered_name' => 'registered_name',
                        ],
                    ],
                ],
            ],
            'requested_signals' => ['user_account_sharing'],
        ]);
        self::assertInstanceOf(V2\Signals\AccountEvaluation::class, $result);
    }

    public function testV2SignalsAccountEvaluationGet()
    {
        $this->stubRequest(
            'get',
            '/v2/signals/account_evaluations/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.signals.account_evaluation',
                'account_details' => [],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'pending_signals' => ['0' => 'user_affinity'],
                'requested_signals' => ['0' => 'user_account_sharing'],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->signals->accountEvaluations->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Signals\AccountEvaluation::class, $result);
    }

    public function testV2SignalsAccountSignalGet()
    {
        $this->stubRequest(
            'get',
            '/v2/signals/account_signals',
            [
                'account_details' => [
                    'account' => 'account',
                    'customer' => 'customer',
                ],
                'type' => ['account_takeover'],
            ],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.signals.account_signal',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'type' => 'account_takeover',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->signals->accountSignals->all([
            'account_details' => [
                'account' => 'account',
                'customer' => 'customer',
            ],
            'type' => ['account_takeover'],
        ]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Signals\AccountSignal::class, $result->data[0]);
    }

    public function testV2SignalsAccountSignalGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/signals/account_signals/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.signals.account_signal',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'type' => 'account_takeover',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->signals->accountSignals->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Signals\AccountSignal::class, $result);
    }

    public function testV2SignalsPaymentRetryEvaluationPost()
    {
        $this->stubRequest(
            'post',
            '/v2/signals/payment_retry_evaluations',
            [],
            [],
            false,
            [
                'object' => 'v2.signals.payment_retry_evaluation',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'latest_signal' => [
                    'object' => 'v2.signals.payment_retry_signal',
                    'created' => '1970-01-12T21:42:34.472Z',
                    'evaluation' => 'evaluation',
                    'id' => 'obj_123',
                    'livemode' => [],
                    'recommendation' => [
                        'action' => 'wait',
                        'reason' => 'reason',
                    ],
                ],
                'livemode' => [],
                'status' => 'expired',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->signals->paymentRetryEvaluations->create([]);
        self::assertInstanceOf(V2\Signals\PaymentRetryEvaluation::class, $result);
    }

    public function testV2SignalsPaymentRetryEvaluationGet()
    {
        $this->stubRequest(
            'get',
            '/v2/signals/payment_retry_evaluations/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.signals.payment_retry_evaluation',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'latest_signal' => [
                    'object' => 'v2.signals.payment_retry_signal',
                    'created' => '1970-01-12T21:42:34.472Z',
                    'evaluation' => 'evaluation',
                    'id' => 'obj_123',
                    'livemode' => [],
                    'recommendation' => [
                        'action' => 'wait',
                        'reason' => 'reason',
                    ],
                ],
                'livemode' => [],
                'status' => 'expired',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->signals->paymentRetryEvaluations->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Signals\PaymentRetryEvaluation::class, $result);
    }

    public function testV2SignalsPaymentRetryEvaluationPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/signals/payment_retry_evaluations/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.signals.payment_retry_evaluation',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'latest_signal' => [
                    'object' => 'v2.signals.payment_retry_signal',
                    'created' => '1970-01-12T21:42:34.472Z',
                    'evaluation' => 'evaluation',
                    'id' => 'obj_123',
                    'livemode' => [],
                    'recommendation' => [
                        'action' => 'wait',
                        'reason' => 'reason',
                    ],
                ],
                'livemode' => [],
                'status' => 'expired',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->signals->paymentRetryEvaluations->update(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Signals\PaymentRetryEvaluation::class, $result);
    }

    public function testV2SignalsPaymentRetryEvaluationPost3()
    {
        $this->stubRequest(
            'post',
            '/v2/signals/payment_retry_evaluations/id_123/cancel',
            [],
            [],
            false,
            [
                'object' => 'v2.signals.payment_retry_evaluation',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'latest_signal' => [
                    'object' => 'v2.signals.payment_retry_signal',
                    'created' => '1970-01-12T21:42:34.472Z',
                    'evaluation' => 'evaluation',
                    'id' => 'obj_123',
                    'livemode' => [],
                    'recommendation' => [
                        'action' => 'wait',
                        'reason' => 'reason',
                    ],
                ],
                'livemode' => [],
                'status' => 'expired',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->signals->paymentRetryEvaluations->cancel(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Signals\PaymentRetryEvaluation::class, $result);
    }

    public function testV2SignalsPaymentRetrySignalGet()
    {
        $this->stubRequest(
            'get',
            '/v2/signals/payment_retry_signals/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.signals.payment_retry_signal',
                'created' => '1970-01-12T21:42:34.472Z',
                'evaluation' => 'evaluation',
                'id' => 'obj_123',
                'livemode' => [],
                'recommendation' => [
                    'action' => 'wait',
                    'reason' => 'reason',
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->signals->paymentRetrySignals->retrieve(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Signals\PaymentRetrySignal::class, $result);
    }

    public function testV2TaxIntegrationConfigurationGet()
    {
        $this->stubRequest(
            'get',
            '/v2/tax/integration_configurations',
            [],
            [],
            false,
            [
                'object' => 'v2.tax.integration_configuration',
                'checkout_sessions' => [
                    'automatic_tax_default_value' => 'enabled_when_possible',
                ],
                'invoices' => [
                    'automatic_tax_default_value' => 'enabled_when_possible',
                ],
                'livemode' => [],
                'subscriptions' => [
                    'automatic_tax_default_value' => 'enabled_when_possible',
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->tax->integrationConfigurations->retrieve([]);
        self::assertInstanceOf(V2\Tax\IntegrationConfiguration::class, $result);
    }

    public function testV2TaxIntegrationConfigurationPost()
    {
        $this->stubRequest(
            'post',
            '/v2/tax/integration_configurations',
            [],
            [],
            false,
            [
                'object' => 'v2.tax.integration_configuration',
                'checkout_sessions' => [
                    'automatic_tax_default_value' => 'enabled_when_possible',
                ],
                'invoices' => [
                    'automatic_tax_default_value' => 'enabled_when_possible',
                ],
                'livemode' => [],
                'subscriptions' => [
                    'automatic_tax_default_value' => 'enabled_when_possible',
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->tax->integrationConfigurations->update([]);
        self::assertInstanceOf(V2\Tax\IntegrationConfiguration::class, $result);
    }

    public function testV2TaxManualRuleGet()
    {
        $this->stubRequest(
            'get',
            '/v2/tax/manual_rules',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.tax.manual_rule',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'products' => ['0' => ['type' => 'licensed_item']],
                        'scheduled_tax_rates' => [
                            '0' => [
                                'rates' => [
                                    '0' => [
                                        'display_name' => 'display_name',
                                        'percentage' => '614555204',
                                    ],
                                ],
                            ],
                        ],
                        'status' => 'active',
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->tax->manualRules->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Tax\ManualRule::class, $result->data[0]);
    }

    public function testV2TaxManualRulePost()
    {
        $this->stubRequest(
            'post',
            '/v2/tax/manual_rules',
            [
                'scheduled_tax_rates' => [
                    [
                        'rates' => [
                            [
                                'country' => 'country',
                                'description' => 'description',
                                'display_name' => 'display_name',
                                'jurisdiction' => 'jurisdiction',
                                'percentage' => '614555204',
                                'state' => 'state',
                            ],
                        ],
                        'starts_at' => '1970-01-25T15:13:01.215Z',
                    ],
                ],
            ],
            [],
            false,
            [
                'object' => 'v2.tax.manual_rule',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'products' => ['0' => ['type' => 'licensed_item']],
                'scheduled_tax_rates' => [
                    '0' => [
                        'rates' => [
                            '0' => [
                                'display_name' => 'display_name',
                                'percentage' => '614555204',
                            ],
                        ],
                    ],
                ],
                'status' => 'active',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->tax->manualRules->create([
            'scheduled_tax_rates' => [
                [
                    'rates' => [
                        [
                            'country' => 'country',
                            'description' => 'description',
                            'display_name' => 'display_name',
                            'jurisdiction' => 'jurisdiction',
                            'percentage' => '614555204',
                            'state' => 'state',
                        ],
                    ],
                    'starts_at' => '1970-01-25T15:13:01.215Z',
                ],
            ],
        ]);
        self::assertInstanceOf(V2\Tax\ManualRule::class, $result);
    }

    public function testV2TaxManualRuleGet2()
    {
        $this->stubRequest(
            'get',
            '/v2/tax/manual_rules/id_123',
            [],
            [],
            false,
            [
                'object' => 'v2.tax.manual_rule',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'products' => ['0' => ['type' => 'licensed_item']],
                'scheduled_tax_rates' => [
                    '0' => [
                        'rates' => [
                            '0' => [
                                'display_name' => 'display_name',
                                'percentage' => '614555204',
                            ],
                        ],
                    ],
                ],
                'status' => 'active',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->tax->manualRules->retrieve('id_123', []);
        self::assertInstanceOf(V2\Tax\ManualRule::class, $result);
    }

    public function testV2TaxManualRulePost2()
    {
        $this->stubRequest(
            'post',
            '/v2/tax/manual_rules/id_123',
            [
                'scheduled_tax_rates' => [
                    [
                        'rates' => [
                            [
                                'country' => 'country',
                                'description' => 'description',
                                'display_name' => 'display_name',
                                'jurisdiction' => 'jurisdiction',
                                'percentage' => '614555204',
                                'state' => 'state',
                            ],
                        ],
                        'starts_at' => '1970-01-25T15:13:01.215Z',
                    ],
                ],
            ],
            [],
            false,
            [
                'object' => 'v2.tax.manual_rule',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'products' => ['0' => ['type' => 'licensed_item']],
                'scheduled_tax_rates' => [
                    '0' => [
                        'rates' => [
                            '0' => [
                                'display_name' => 'display_name',
                                'percentage' => '614555204',
                            ],
                        ],
                    ],
                ],
                'status' => 'active',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->tax->manualRules->update(
            'id_123',
            [
                'scheduled_tax_rates' => [
                    [
                        'rates' => [
                            [
                                'country' => 'country',
                                'description' => 'description',
                                'display_name' => 'display_name',
                                'jurisdiction' => 'jurisdiction',
                                'percentage' => '614555204',
                                'state' => 'state',
                            ],
                        ],
                        'starts_at' => '1970-01-25T15:13:01.215Z',
                    ],
                ],
            ]
        );
        self::assertInstanceOf(V2\Tax\ManualRule::class, $result);
    }

    public function testV2TaxManualRulePost3()
    {
        $this->stubRequest(
            'post',
            '/v2/tax/manual_rules/id_123/deactivate',
            [],
            [],
            false,
            [
                'object' => 'v2.tax.manual_rule',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'products' => ['0' => ['type' => 'licensed_item']],
                'scheduled_tax_rates' => [
                    '0' => [
                        'rates' => [
                            '0' => [
                                'display_name' => 'display_name',
                                'percentage' => '614555204',
                            ],
                        ],
                    ],
                ],
                'status' => 'active',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->tax->manualRules->deactivate(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\Tax\ManualRule::class, $result);
    }

    public function testV2TaxOperationResolveAddressPostRequired()
    {
        $this->stubRequest(
            'post',
            '/v2/tax/operations/resolve_address',
            ['address' => ['country' => 'country']],
            [],
            false,
            [
                'object' => 'v2.tax.operations_resolve_address_result',
                'address' => [
                    'city' => 'city',
                    'country' => 'country',
                    'line1' => 'line1',
                    'postal_code' => 'postal_code',
                    'state' => 'state',
                ],
                'livemode' => [],
                'precision' => 'none',
                'precision_details' => [
                    'issues' => [
                        '0' => [
                            'code' => 'required_for_improved_precision',
                            'field' => 'country',
                        ],
                    ],
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->tax->operations->resolveAddress([
            'address' => ['country' => 'country'],
        ]);
        self::assertInstanceOf(V2\Tax\OperationsResolveAddressResult::class, $result);
    }

    public function testV2TaxOperationResolveAddressPostAll()
    {
        $this->stubRequest(
            'post',
            '/v2/tax/operations/resolve_address',
            [
                'address' => [
                    'city' => 'city',
                    'country' => 'country',
                    'line1' => 'line1',
                    'postal_code' => 'postal_code',
                    'state' => 'state',
                ],
            ],
            [],
            false,
            [
                'object' => 'v2.tax.operations_resolve_address_result',
                'address' => [
                    'city' => 'city',
                    'country' => 'country',
                    'line1' => 'line1',
                    'postal_code' => 'postal_code',
                    'state' => 'state',
                ],
                'livemode' => [],
                'precision' => 'none',
                'precision_details' => [
                    'issues' => [
                        '0' => [
                            'code' => 'required_for_improved_precision',
                            'field' => 'country',
                        ],
                    ],
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->tax->operations->resolveAddress([
            'address' => [
                'city' => 'city',
                'country' => 'country',
                'line1' => 'line1',
                'postal_code' => 'postal_code',
                'state' => 'state',
            ],
        ]);
        self::assertInstanceOf(V2\Tax\OperationsResolveAddressResult::class, $result);
    }

    public function testV2TestHelpersMoneyManagementPost()
    {
        $this->stubRequest(
            'post',
            '/v2/test_helpers/money_management/recipient_verifications',
            [
                'match_result' => 'unavailable',
                'payout_method' => 'payout_method',
            ],
            [],
            false,
            [
                'object' => 'v2.money_management.recipient_verification',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'match_result' => 'unavailable',
                'match_result_details' => [
                    'message' => 'message',
                    'provided_name' => 'provided_name',
                ],
                'payout_method' => 'payout_method',
                'status' => 'acknowledged',
                'verification_type' => 'confirmation_of_payee',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->testHelpers->moneyManagement->recipientVerifications([
            'match_result' => 'unavailable',
            'payout_method' => 'payout_method',
        ]);
        self::assertInstanceOf(V2\MoneyManagement\RecipientVerification::class, $result);
    }

    public function testV2TestHelpersMoneyManagementInboundTransferPost()
    {
        $this->stubRequest(
            'post',
            '/v2/test_helpers/money_management/inbound_transfers/id_123/fail',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.inbound_transfer',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'description' => 'description',
                'from' => [
                    'debited' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'payment_method' => ['type' => 'type'],
                ],
                'id' => 'obj_123',
                'livemode' => [],
                'to' => [
                    'credited' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'financial_account' => 'financial_account',
                ],
                'transfer_history' => [
                    '0' => [
                        'created' => '1970-01-12T21:42:34.472Z',
                        'effective_at' => '1970-01-03T20:38:28.043Z',
                        'id' => 'obj_123',
                        'type' => 'bank_debit_failed',
                    ],
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->testHelpers->moneyManagement->inboundTransfers->fail(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\InboundTransfer::class, $result);
    }

    public function testV2TestHelpersMoneyManagementInboundTransferPost2()
    {
        $this->stubRequest(
            'post',
            '/v2/test_helpers/money_management/inbound_transfers/id_123/succeed',
            [],
            [],
            false,
            [
                'object' => 'v2.money_management.inbound_transfer',
                'amount' => [
                    'currency' => 'USD',
                    'value' => [],
                ],
                'created' => '1970-01-12T21:42:34.472Z',
                'description' => 'description',
                'from' => [
                    'debited' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'payment_method' => ['type' => 'type'],
                ],
                'id' => 'obj_123',
                'livemode' => [],
                'to' => [
                    'credited' => [
                        'currency' => 'USD',
                        'value' => [],
                    ],
                    'financial_account' => 'financial_account',
                ],
                'transfer_history' => [
                    '0' => [
                        'created' => '1970-01-12T21:42:34.472Z',
                        'effective_at' => '1970-01-03T20:38:28.043Z',
                        'id' => 'obj_123',
                        'type' => 'bank_debit_failed',
                    ],
                ],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->testHelpers->moneyManagement->inboundTransfers->succeed(
            'id_123',
            []
        );
        self::assertInstanceOf(V2\MoneyManagement\InboundTransfer::class, $result);
    }

    public function testAlreadyCanceledError()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/outbound_payments/id_123/cancel',
            [],
            [],
            false,
            [
                'error' => [
                    'type' => 'already_canceled',
                    'code' => 'outbound_payment_already_canceled',
                ],
            ],
            400,
            BaseStripeClient::DEFAULT_API_BASE
        );

        try {
            $this->v2Client->v2->moneyManagement->outboundPayments->cancel(
                'id_123',
                []
            );
        } catch (Exception\AlreadyCanceledException $e) {
        }
    }

    public function testAlreadyExistsError()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/contracts',
            [
                'contract_number' => 'contract_number',
                'currency' => 'usd',
                'customer' => 'customer',
            ],
            [],
            false,
            [
                'error' => [
                    'type' => 'already_exists',
                    'code' => 'already_exists',
                ],
            ],
            400,
            BaseStripeClient::DEFAULT_API_BASE
        );

        try {
            $this->v2Client->v2->billing->contracts->create([
                'contract_number' => 'contract_number',
                'currency' => 'usd',
                'customer' => 'customer',
            ]);
        } catch (Exception\AlreadyExistsException $e) {
        }
    }

    public function testBlockedByStripeError()
    {
        $this->stubRequest(
            'post',
            '/v2/core/vault/gb_bank_accounts',
            ['currency' => 'usd'],
            [],
            false,
            [
                'error' => [
                    'type' => 'blocked_by_stripe',
                    'code' => 'blocked_gb_bank_account',
                ],
            ],
            400,
            BaseStripeClient::DEFAULT_API_BASE
        );

        try {
            $this->v2Client->v2->core->vault->gbBankAccounts->create([
                'currency' => 'usd',
            ]);
        } catch (Exception\BlockedByStripeException $e) {
        }
    }

    public function testCannotProceedError()
    {
        $this->stubRequest(
            'delete',
            '/v2/billing/contracts/id_123',
            [],
            [],
            false,
            [
                'error' => [
                    'type' => 'cannot_proceed',
                    'code' => 'card_brand_not_supported',
                ],
            ],
            400,
            BaseStripeClient::DEFAULT_API_BASE
        );

        try {
            $this->v2Client->v2->billing->contracts->delete('id_123', []);
        } catch (Exception\CannotProceedException $e) {
        }
    }

    public function testCapabilityNotEnabledError()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/funding_intents',
            [
                'amount' => [
                    'currency' => 'USD',
                    'value' => 96,
                ],
                'to' => [
                    'currency' => 'usd',
                    'financial_account' => 'financial_account',
                ],
                'type' => 'check',
            ],
            [],
            false,
            [
                'error' => [
                    'type' => 'capability_not_enabled',
                    'code' => 'outbound_flow_from_closed_financial_account_not_supported',
                ],
            ],
            400,
            BaseStripeClient::DEFAULT_API_BASE
        );

        try {
            $this->v2Client->v2->moneyManagement->fundingIntents->create([
                'amount' => [
                    'currency' => 'USD',
                    'value' => 96,
                ],
                'to' => [
                    'currency' => 'usd',
                    'financial_account' => 'financial_account',
                ],
                'type' => 'check',
            ]);
        } catch (Exception\CapabilityNotEnabledException $e) {
        }
    }

    public function testControlledByAlternateResourceError()
    {
        $this->stubRequest(
            'post',
            '/v2/core/vault/gb_bank_accounts/id_123/archive',
            [],
            [],
            false,
            [
                'error' => [
                    'type' => 'controlled_by_alternate_resource',
                    'code' => 'gb_bank_account_cannot_be_archived',
                ],
            ],
            400,
            BaseStripeClient::DEFAULT_API_BASE
        );

        try {
            $this->v2Client->v2->core->vault->gbBankAccounts->archive('id_123', []);
        } catch (Exception\ControlledByAlternateResourceException $e) {
        }
    }

    public function testFeatureNotEnabledError()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/financial_accounts',
            ['type' => 'credit'],
            [],
            false,
            [
                'error' => [
                    'type' => 'feature_not_enabled',
                    'code' => 'funding_intent_settlement_timing_not_available_for_account_type',
                ],
            ],
            400,
            BaseStripeClient::DEFAULT_API_BASE
        );

        try {
            $this->v2Client->v2->moneyManagement->financialAccounts->create([
                'type' => 'credit',
            ]);
        } catch (Exception\FeatureNotEnabledException $e) {
        }
    }

    public function testFinancialAccountNotOpenError()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/financial_addresses',
            [
                'financial_account' => 'financial_account',
                'type' => 'bank_account',
            ],
            [],
            false,
            [
                'error' => [
                    'type' => 'financial_account_not_open',
                    'code' => 'financial_account_not_in_open_status',
                ],
            ],
            400,
            BaseStripeClient::DEFAULT_API_BASE
        );

        try {
            $this->v2Client->v2->moneyManagement->financialAddresses->create([
                'financial_account' => 'financial_account',
                'type' => 'bank_account',
            ]);
        } catch (Exception\FinancialAccountNotOpenException $e) {
        }
    }

    public function testFxQuoteExpiredError()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/currency_conversions',
            ['from' => [], 'to' => []],
            [],
            false,
            [
                'error' => [
                    'type' => 'fx_quote_expired',
                    'code' => 'currency_conversion_fx_quote_expired',
                ],
            ],
            400,
            BaseStripeClient::DEFAULT_API_BASE
        );

        try {
            $this->v2Client->v2->moneyManagement->currencyConversions->create([
                'from' => [],
                'to' => [],
            ]);
        } catch (Exception\FxQuoteExpiredException $e) {
        }
    }

    public function testFxQuoteNeedsRefreshError()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/payout_intents/id_123/confirm',
            [],
            [],
            false,
            [
                'error' => [
                    'type' => 'fx_quote_needs_refresh',
                    'code' => 'payout_intent_fx_quote_expired',
                ],
            ],
            400,
            BaseStripeClient::DEFAULT_API_BASE
        );

        try {
            $this->v2Client->v2->moneyManagement->payoutIntents->confirm(
                'id_123',
                []
            );
        } catch (Exception\FxQuoteNeedsRefreshException $e) {
        }
    }

    public function testInsufficientFundsError()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/outbound_payments',
            [
                'amount' => [
                    'currency' => 'USD',
                    'value' => 96,
                ],
                'from' => [
                    'currency' => 'usd',
                    'financial_account' => 'financial_account',
                ],
                'to' => ['recipient' => 'recipient'],
            ],
            [],
            false,
            [
                'error' => [
                    'type' => 'insufficient_funds',
                    'code' => 'insufficient_funds',
                ],
            ],
            400,
            BaseStripeClient::DEFAULT_API_BASE
        );

        try {
            $this->v2Client->v2->moneyManagement->outboundPayments->create([
                'amount' => [
                    'currency' => 'USD',
                    'value' => 96,
                ],
                'from' => [
                    'currency' => 'usd',
                    'financial_account' => 'financial_account',
                ],
                'to' => ['recipient' => 'recipient'],
            ]);
        } catch (Exception\InsufficientFundsException $e) {
        }
    }

    public function testInvalidPaymentMethodError()
    {
        $this->stubRequest(
            'post',
            '/v2/core/vault/us_bank_accounts',
            ['account_number' => 'account_number', 'currency' => 'usd'],
            [],
            false,
            [
                'error' => [
                    'type' => 'invalid_payment_method',
                    'code' => 'invalid_us_bank_account',
                ],
            ],
            400,
            BaseStripeClient::DEFAULT_API_BASE
        );

        try {
            $this->v2Client->v2->core->vault->usBankAccounts->create([
                'account_number' => 'account_number',
                'currency' => 'usd',
            ]);
        } catch (Exception\InvalidPaymentMethodException $e) {
        }
    }

    public function testInvalidPayoutMethodError()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/outbound_setup_intents',
            [],
            [],
            false,
            [
                'error' => [
                    'type' => 'invalid_payout_method',
                    'code' => 'invalid_payout_method',
                ],
            ],
            400,
            BaseStripeClient::DEFAULT_API_BASE
        );

        try {
            $this->v2Client->v2->moneyManagement->outboundSetupIntents->create([]);
        } catch (Exception\InvalidPayoutMethodException $e) {
        }
    }

    public function testInvalidVaultedCredentialError()
    {
        $this->stubRequest(
            'post',
            '/v2/core/vault/gb_bank_accounts',
            ['currency' => 'usd'],
            [],
            false,
            [
                'error' => [
                    'type' => 'invalid_vaulted_credential',
                    'code' => 'invalid_gb_bank_account',
                ],
            ],
            400,
            BaseStripeClient::DEFAULT_API_BASE
        );

        try {
            $this->v2Client->v2->core->vault->gbBankAccounts->create([
                'currency' => 'usd',
            ]);
        } catch (Exception\InvalidVaultedCredentialException $e) {
        }
    }

    public function testMerchantNotGatedError()
    {
        $this->stubRequest(
            'post',
            '/v2/core/vault/network_tokens',
            ['type' => 'card'],
            [],
            false,
            [
                'error' => [
                    'type' => 'merchant_not_gated',
                    'code' => 'permission_denied',
                ],
            ],
            400,
            BaseStripeClient::DEFAULT_API_BASE
        );

        try {
            $this->v2Client->v2->core->vault->networkTokens->create([
                'type' => 'card',
            ]);
        } catch (Exception\MerchantNotGatedException $e) {
        }
    }

    public function testNonZeroBalanceError()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/financial_accounts/id_123/close',
            [],
            [],
            false,
            [
                'error' => [
                    'type' => 'non_zero_balance',
                    'code' => 'closing_financial_account_with_non_zero_balances',
                ],
            ],
            400,
            BaseStripeClient::DEFAULT_API_BASE
        );

        try {
            $this->v2Client->v2->moneyManagement->financialAccounts->close(
                'id_123',
                []
            );
        } catch (Exception\NonZeroBalanceException $e) {
        }
    }

    public function testNotCancelableError()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/outbound_payments/id_123/cancel',
            [],
            [],
            false,
            [
                'error' => [
                    'type' => 'not_cancelable',
                    'code' => 'outbound_payment_not_cancelable',
                ],
            ],
            400,
            BaseStripeClient::DEFAULT_API_BASE
        );

        try {
            $this->v2Client->v2->moneyManagement->outboundPayments->cancel(
                'id_123',
                []
            );
        } catch (Exception\NotCancelableException $e) {
        }
    }

    public function testQuotaExceededError()
    {
        $this->stubRequest(
            'post',
            '/v2/core/vault/gb_bank_accounts',
            ['currency' => 'usd'],
            [],
            false,
            [
                'error' => [
                    'type' => 'quota_exceeded',
                    'code' => 'limit_gb_bank_account',
                ],
            ],
            400,
            BaseStripeClient::DEFAULT_API_BASE
        );

        try {
            $this->v2Client->v2->core->vault->gbBankAccounts->create([
                'currency' => 'usd',
            ]);
        } catch (Exception\QuotaExceededException $e) {
        }
    }

    public function testRateLimitError()
    {
        $this->stubRequest(
            'delete',
            '/v2/billing/contracts/id_123',
            [],
            [],
            false,
            [
                'error' => [
                    'type' => 'rate_limit',
                    'code' => 'account_rate_limit_exceeded',
                ],
            ],
            400,
            BaseStripeClient::DEFAULT_API_BASE
        );

        try {
            $this->v2Client->v2->billing->contracts->delete('id_123', []);
        } catch (Exception\RateLimitException $e) {
        }
    }

    public function testRecipientNotNotifiableError()
    {
        $this->stubRequest(
            'post',
            '/v2/money_management/outbound_payments',
            [
                'amount' => [
                    'currency' => 'USD',
                    'value' => 96,
                ],
                'from' => [
                    'currency' => 'usd',
                    'financial_account' => 'financial_account',
                ],
                'to' => ['recipient' => 'recipient'],
            ],
            [],
            false,
            [
                'error' => [
                    'type' => 'recipient_not_notifiable',
                    'code' => 'recipient_email_does_not_exist',
                ],
            ],
            400,
            BaseStripeClient::DEFAULT_API_BASE
        );

        try {
            $this->v2Client->v2->moneyManagement->outboundPayments->create([
                'amount' => [
                    'currency' => 'USD',
                    'value' => 96,
                ],
                'from' => [
                    'currency' => 'usd',
                    'financial_account' => 'financial_account',
                ],
                'to' => ['recipient' => 'recipient'],
            ]);
        } catch (Exception\RecipientNotNotifiableException $e) {
        }
    }

    public function testServiceUnavailableError()
    {
        $this->stubRequest(
            'post',
            '/v2/core/vault/network_tokens',
            ['type' => 'card'],
            [],
            false,
            [
                'error' => [
                    'type' => 'service_unavailable',
                    'code' => 'financial_account_wallet_export_temporarily_unavailable',
                ],
            ],
            400,
            BaseStripeClient::DEFAULT_API_BASE
        );

        try {
            $this->v2Client->v2->core->vault->networkTokens->create([
                'type' => 'card',
            ]);
        } catch (Exception\ServiceUnavailableException $e) {
        }
    }

    public function testTemporarySessionExpiredError()
    {
        $this->stubRequest(
            'post',
            '/v2/billing/meter_event_stream',
            [
                'events' => [
                    [
                        'event_name' => 'event_name',
                        'payload' => ['key' => 'payload'],
                    ],
                ],
            ],
            [],
            false,
            [
                'error' => [
                    'type' => 'temporary_session_expired',
                    'code' => 'billing_meter_event_session_expired',
                ],
            ],
            400,
            BaseStripeClient::DEFAULT_METER_EVENTS_BASE
        );

        try {
            $this->v2Client->v2->billing->meterEventStream->create([
                'events' => [
                    [
                        'event_name' => 'event_name',
                        'payload' => ['key' => 'payload'],
                    ],
                ],
            ]);
        } catch (Exception\TemporarySessionExpiredException $e) {
        }
    }

    public function testVerificationAttemptFailedError()
    {
        $this->stubRequest(
            'post',
            '/v2/core/vault/us_bank_accounts/id_123/confirm_microdeposits',
            [],
            [],
            false,
            [
                'error' => [
                    'type' => 'verification_attempt_failed',
                    'code' => 'us_bank_account_confirm_microdeposits_failure',
                ],
            ],
            400,
            BaseStripeClient::DEFAULT_API_BASE
        );

        try {
            $this->v2Client->v2->core->vault->usBankAccounts->confirmMicrodeposits(
                'id_123',
                []
            );
        } catch (Exception\VerificationAttemptFailedException $e) {
        }
    }

    public function testVerificationExpiredError()
    {
        $this->stubRequest(
            'post',
            '/v2/core/vault/us_bank_accounts/id_123/confirm_microdeposits',
            [],
            [],
            false,
            [
                'error' => [
                    'type' => 'verification_expired',
                    'code' => 'us_bank_account_microdeposits_timed_out',
                ],
            ],
            400,
            BaseStripeClient::DEFAULT_API_BASE
        );

        try {
            $this->v2Client->v2->core->vault->usBankAccounts->confirmMicrodeposits(
                'id_123',
                []
            );
        } catch (Exception\VerificationExpiredException $e) {
        }
    }

    public function testVerificationNotInitiatedError()
    {
        $this->stubRequest(
            'post',
            '/v2/core/vault/us_bank_accounts/id_123/confirm_microdeposits',
            [],
            [],
            false,
            [
                'error' => [
                    'type' => 'verification_not_initiated',
                    'code' => 'us_bank_account_microdeposits_not_sent_before_confirming',
                ],
            ],
            400,
            BaseStripeClient::DEFAULT_API_BASE
        );

        try {
            $this->v2Client->v2->core->vault->usBankAccounts->confirmMicrodeposits(
                'id_123',
                []
            );
        } catch (Exception\VerificationNotInitiatedException $e) {
        }
    }
}
