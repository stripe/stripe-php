---
title: Keep API keys and webhook signing secrets out of SDK diagnostics
semver_level: major
released_in_version: 24.0.0
---

- Public API methods that could accept an API key or secret have been marked with #[\SensitiveParameter].
- An opaque Secret type is used to hold API keys and webhook signing secrets. This is similar to PHP's SensitiveParameterValue, but with support across all supported PHP versions.
- StripeEventNotificationHandler can no longer be serialized.
- RequestOptions API keys are no longer declared properties.  They can be accessed in a similar way but cannot be bound like normal properties.
