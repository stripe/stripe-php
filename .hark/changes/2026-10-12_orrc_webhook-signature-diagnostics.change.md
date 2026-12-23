---
title: Improve webhook signature verification error messages
pr_url: https://github.com/stripe/stripe-php/pull/2185
semver_level: patch
released_in_version: 23.0.0
---

- When diagnostic metadata is present in the `Stripe-Signature` header, error messages help identify an incorrect signing secret or altered request body.
