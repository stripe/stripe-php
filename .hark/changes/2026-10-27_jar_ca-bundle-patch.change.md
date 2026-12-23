---
title: "Replace the bundled CA certificates with Stripe's updated trusted root certificates."
pr_url: https://github.com/stripe/stripe-php/pull/2184
semver_level: patch
released_in_version: 22.1.0
---

- The previous bundle contained several certificates not used by Stripe, including emSign ECC Root CA - G3, whose intermediate CAs were compromised.
- See https://docs.stripe.com/tls-certificates for more info.
