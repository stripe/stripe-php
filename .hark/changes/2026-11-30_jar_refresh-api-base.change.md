---
title: Make `refresh()` use the `api_base` configured on `StripeClient`
semver_level: patch
github_issues_resolved:
- https://github.com/stripe/stripe-php/pull/2181
---

Completes [#2181](https://github.com/stripe/stripe-php/pull/2181), which kept the client's `api_base` for paginated requests but not for `refresh()` on objects returned by `StripeClient`.
