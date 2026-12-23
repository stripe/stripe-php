---
title: Add a v1 namespace for API services
semver_level: minor
released_in_version: 24.0.0
---

All top-level, non-[v2 API services](https://docs.stripe.com/api-v2-overview) on `StripeClient` are made available under the new `v1` namespace. For example, you can now write:

```php
 $stripe = new \Stripe\StripeClient($STRIPE_API_KEY);
 $customers = $stripe->v1->customers->all(); // recommended way to access v1 endpoints
```

The existing accessor:
```php
$customers = $stripe->customers->all(); // existing way to access v1 endpoints
```

remains supported but will be marked as deprecated in the next major release.
