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

    public function testQuotesPreviewInvoicesLinesGet()
    {
        $this->expectsRequest(
            'get',
            '/v1/quotes/qt_xyz/preview_invoices/in_xyz/lines'
        );
        $result = $this->client->v1->quotes->allPreviewInvoiceLines(
            'qt_xyz',
            'in_xyz',
            []
        );
        self::assertInstanceOf(Collection::class, $result);
        self::assertInstanceOf(InvoiceLineItem::class, $result->data[0]);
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

    public function testTaxFormsPdfGet()
    {
        $this->expectsRequestStream(
            'get',
            '/v1/tax/forms/form_xxxxxxxxxxxxx/pdf'
        );
        $result = $this->client->v1->tax->forms->pdf(
            'form_xxxxxxxxxxxxx',
            static function () {},
            []
        );
        // TODO: assert proper instance, {"shape":"file"}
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
                        'cancellation' => [],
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
                'cancellation' => [],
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
                'cancellation' => [],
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
                'cancellation' => [],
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
                'cancellation' => [],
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
                'cancellation' => [],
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
                        'type' => 'scheduled_fee',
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
                'type' => 'scheduled_fee',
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
            ['feed_type' => 'pricing', 'mode' => 'upsert'],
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
                'type' => 'account_dashboard',
            ],
        ]);
        self::assertInstanceOf(V2\Core\AccountLink::class, $result);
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
                        'action' => 'tax.registration_application.submit',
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
                'action' => 'tax.registration_application.submit',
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
                'action' => 'tax.registration_application.submit',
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
                'action' => 'tax.registration_application.submit',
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
                    'path' => '/v1/subscriptions/:subscription_exposed_id',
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
                'path' => '/v1/subscriptions/:subscription_exposed_id',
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

    public function testV2DataQueryRunGet()
    {
        $this->stubRequest(
            'get',
            '/v2/data/query_runs',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
                        'object' => 'v2.data.query_run',
                        'created' => '1970-01-12T21:42:34.472Z',
                        'format' => 'csv',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'query' => [],
                        'status' => 'running',
                        'status_transitions' => [],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->data->queryRuns->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Data\QueryRun::class, $result->data[0]);
    }

    public function testV2DataQueryRunPost()
    {
        $this->stubRequest(
            'post',
            '/v2/data/query_runs',
            ['format' => 'csv', 'query' => ['sql' => 'sql']],
            [],
            false,
            [
                'object' => 'v2.data.query_run',
                'created' => '1970-01-12T21:42:34.472Z',
                'format' => 'csv',
                'id' => 'obj_123',
                'livemode' => [],
                'query' => [],
                'status' => 'running',
                'status_transitions' => [],
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->data->queryRuns->create([
            'format' => 'csv',
            'query' => ['sql' => 'sql'],
        ]);
        self::assertInstanceOf(V2\Data\QueryRun::class, $result);
    }

    public function testV2DataQueryRunGet2()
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
                'format' => 'csv',
                'id' => 'obj_123',
                'livemode' => [],
                'query' => [],
                'status' => 'running',
                'status_transitions' => [],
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

    public function testV2DataReportRunGet()
    {
        $this->stubRequest(
            'get',
            '/v2/data/report_runs',
            [],
            [],
            false,
            [
                'data' => [
                    '0' => [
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
                        'status_transitions' => [],
                    ],
                ],
                'next_page_url' => null,
                'previous_page_url' => null,
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->data->reportRuns->all([]);
        self::assertInstanceOf(V2\Collection::class, $result);
        self::assertInstanceOf(V2\Data\ReportRun::class, $result->data[0]);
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
                'status_transitions' => [],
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

    public function testV2DataReportRunGet2()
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
                'status_transitions' => [],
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
                        'details' => ['type' => 'account_security'],
                        'id' => 'obj_123',
                        'livemode' => [],
                        'type' => 'user_two_step_authentication_backup_code_used',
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
                'details' => ['type' => 'account_security'],
                'id' => 'obj_123',
                'livemode' => [],
                'type' => 'user_two_step_authentication_backup_code_used',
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
            ['type' => 'storage'],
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
            'type' => 'storage',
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
                                    'submission' => 'next_day',
                                    'transaction_purpose' => 'payroll',
                                ],
                            ],
                            'preferred_networks' => ['swift'],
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
                                'submission' => 'next_day',
                                'transaction_purpose' => 'payroll',
                            ],
                        ],
                        'preferred_networks' => ['swift'],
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
                                    'submission' => 'next_day',
                                    'transaction_purpose' => 'payroll',
                                ],
                            ],
                            'preferred_networks' => ['swift'],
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
                        'type' => 'network_fee',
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
                                'submission' => 'next_day',
                                'transaction_purpose' => 'payroll',
                            ],
                        ],
                        'preferred_networks' => ['swift'],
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
                        'type' => 'network_fee',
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

    public function testV2MoneyManagementOutboundSetupIntentPost3()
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

    public function testV2MoneyManagementOutboundSetupIntentPost4()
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
                            'preferred_network_options' => ['ach' => []],
                            'preferred_networks' => ['sepa'],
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
                        'preferred_network_options' => ['ach' => []],
                        'preferred_networks' => ['sepa'],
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
                                    'submission' => 'next_day',
                                    'transaction_purpose' => 'payroll',
                                ],
                            ],
                            'preferred_networks' => ['swift'],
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
                                'submission' => 'next_day',
                                'transaction_purpose' => 'payroll',
                            ],
                        ],
                        'preferred_networks' => ['swift'],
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
                        'type' => 'card',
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
                'type' => 'card',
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
                'type' => 'card',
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
                'type' => 'card',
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
                'type' => 'card',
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
                        'type' => 'balance_transfer',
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
                'type' => 'balance_transfer',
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
                        'financial_account' => 'financial_account',
                        'id' => 'obj_123',
                        'livemode' => [],
                        'status' => 'canceled',
                        'type' => 'bank_transfer',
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
                'financial_account' => 'financial_account',
                'id' => 'obj_123',
                'livemode' => [],
                'status' => 'canceled',
                'type' => 'bank_transfer',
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
                        'status' => 'active',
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
                'status' => 'active',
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
                'status' => 'active',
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
                'status' => 'active',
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
                'status' => 'active',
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
                'network' => 'wire',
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
                'network' => 'wire',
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
                'network' => 'ach',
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
                'network' => 'ach',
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
                        'category' => 'received_debit_reversal',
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
                'category' => 'received_debit_reversal',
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
                'category' => 'received_debit_reversal',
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
                'category' => 'received_debit_reversal',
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
                            'category' => 'received_debit_reversal',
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
                    'category' => 'received_debit_reversal',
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
            ['retries' => ['enabled' => true]],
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
            'retries' => ['enabled' => true],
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

    public function testV2SignalsAccountActivityPost()
    {
        $this->stubRequest(
            'post',
            '/v2/signals/account_activities',
            ['type' => 'registration_attempt'],
            [],
            false,
            [
                'object' => 'v2.signals.account_activity',
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'occurred_at' => '1970-01-10T01:49:44.717Z',
                'type' => 'registration_attempt',
            ],
            200,
            BaseStripeClient::DEFAULT_API_BASE
        );
        $result = $this->v2Client->v2->signals->accountActivities->create([
            'type' => 'registration_attempt',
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
                'type' => 'registration_attempt',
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
                'requested_signals' => ['user_multi_accounting'],
            ],
            [],
            false,
            [
                'object' => 'v2.signals.account_evaluation',
                'account_details' => [],
                'created' => '1970-01-12T21:42:34.472Z',
                'id' => 'obj_123',
                'livemode' => [],
                'pending_signals' => ['0' => 'fraudulent_website'],
                'requested_signals' => ['0' => 'user_multi_accounting'],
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
            'requested_signals' => ['user_multi_accounting'],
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
                'pending_signals' => ['0' => 'fraudulent_website'],
                'requested_signals' => ['0' => 'user_multi_accounting'],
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
                'type' => ['user_account_sharing'],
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
                        'type' => 'user_account_sharing',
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
            'type' => ['user_account_sharing'],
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
                'type' => 'user_account_sharing',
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
                    'code' => 'contract_test_clock_advancing',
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
                    'type' => 'capability_not_enabled',
                    'code' => 'outbound_flow_from_closed_financial_account_not_supported',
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
            ['type' => 'storage'],
            [],
            false,
            [
                'error' => [
                    'type' => 'feature_not_enabled',
                    'code' => 'recipient_feature_not_active',
                ],
            ],
            400,
            BaseStripeClient::DEFAULT_API_BASE
        );

        try {
            $this->v2Client->v2->moneyManagement->financialAccounts->create([
                'type' => 'storage',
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

    public function testInactiveApiOperationConfirmationRequiredError()
    {
        $this->stubRequest(
            'post',
            '/v2/core/accounts',
            [],
            [],
            false,
            [
                'error' => [
                    'type' => 'inactive_api_operation_confirmation_required',
                    'code' => 'inactive_api_operation_confirmation_required',
                ],
            ],
            400,
            BaseStripeClient::DEFAULT_API_BASE
        );

        try {
            $this->v2Client->v2->core->accounts->create([]);
        } catch (Exception\InactiveApiOperationConfirmationRequiredException $e) {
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
