<?php

// File generated from our OpenAPI spec

namespace Stripe\V2\Core\Vault;

/**
 * An OutboundRoute configures a destination for the <a href="/payments/outbound-proxy">outbound proxy</a>,
 * including where Stripe injects vaulted credentials and redacts response fields.
 *
 * @property string $id Unique identifier for the route.
 * @property string $object String representing the object's type. Objects of the same type share the same value of the object field.
 * @property string $content_type The request and response body format.
 * @property string $created Created timestamp.
 * @property string $host The destination hostname, without a scheme, port, path, or query string.
 * @property bool $livemode Has the value <code>true</code> if the object exists in live mode or the value <code>false</code> if the object exists in test mode.
 * @property string $name A name for the route.
 * @property (object{type: string}&\Stripe\StripeObject) $operation The HTTP operation permitted by the route.
 * @property string $proxy_url The Stripe-generated URL for making outbound requests through this route.
 * @property null|(object{injections?: (object{card?: (object{cvc?: (object{location: string}&\Stripe\StripeObject), expiry_month?: (object{location: string}&\Stripe\StripeObject), expiry_year?: (object{location: string}&\Stripe\StripeObject), number?: (object{location: string}&\Stripe\StripeObject), stripe_managed_network_token?: (object{cryptogram?: (object{dynamic_cvc?: (object{location: string}&\Stripe\StripeObject), token_cryptogram?: (object{location: string}&\Stripe\StripeObject)}&\Stripe\StripeObject), electronic_commerce_indicator?: (object{location: string}&\Stripe\StripeObject), expiry_month?: (object{location: string}&\Stripe\StripeObject), expiry_year?: (object{location: string}&\Stripe\StripeObject), number?: (object{location: string}&\Stripe\StripeObject), require_cryptogram?: string}&\Stripe\StripeObject)}&\Stripe\StripeObject), cvc?: (object{value?: (object{location: string}&\Stripe\StripeObject)}&\Stripe\StripeObject), network_token?: (object{cryptogram?: (object{dynamic_cvc?: (object{location: string}&\Stripe\StripeObject), token_cryptogram?: (object{location: string}&\Stripe\StripeObject)}&\Stripe\StripeObject), electronic_commerce_indicator?: (object{location: string}&\Stripe\StripeObject), expiry_month?: (object{location: string}&\Stripe\StripeObject), expiry_year?: (object{location: string}&\Stripe\StripeObject), number?: (object{location: string}&\Stripe\StripeObject), require_cryptogram?: string}&\Stripe\StripeObject), three_d_secure?: (object{authentication_response?: (object{location: string}&\Stripe\StripeObject), cryptogram?: (object{location: string}&\Stripe\StripeObject), cryptogram_algorithm?: (object{location: string}&\Stripe\StripeObject), directory_response?: (object{location: string}&\Stripe\StripeObject), ds_transaction_id?: (object{location: string}&\Stripe\StripeObject), electronic_commerce_indicator?: (object{location: string}&\Stripe\StripeObject), protocol_version?: (object{location: string}&\Stripe\StripeObject)}&\Stripe\StripeObject), us_bank_account?: (object{account_number?: (object{location: string}&\Stripe\StripeObject), routing_number?: (object{location: string}&\Stripe\StripeObject)}&\Stripe\StripeObject)}&\Stripe\StripeObject)}&\Stripe\StripeObject) $request_handling Optional configuration to transform the route's requests.
 * @property null|(object{redactions?: (object{location: string}&\Stripe\StripeObject)[]}&\Stripe\StripeObject) $response_handling Optional configuration to transform the destination's responses.
 */
class OutboundRoute extends \Stripe\ApiResource
{
    const OBJECT_NAME = 'v2.core.vault.outbound_route';

    const CONTENT_TYPE_FORM_URLENCODED = 'FORM_URLENCODED';
    const CONTENT_TYPE_JSON = 'JSON';
    const CONTENT_TYPE_XML = 'XML';
}
