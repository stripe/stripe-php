---
title: "Keep API keys and webhook signing secrets out of SDK diagnostics"
semver_level: major
---

Build event notification handlers at runtime. Serialized handlers omit credentials and cannot handle events after restoration. RequestOptions API keys still support ordinary reads and writes but are no longer declared properties.
