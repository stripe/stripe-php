---
title: "Keep API keys and webhook signing secrets out of SDK diagnostics"
semver_level: major
---

Build event notification handlers at runtime. The concrete handlers are final and cannot be serialized or restored. RequestOptions API keys still support ordinary reads and writes but are no longer declared properties.

Diagnostic dumps can identify a webhook signing secret by its masked value, such as `whsec_...abcd`.
