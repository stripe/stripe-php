---
title: Add namespace origin of requests in telemetry usage to disinguish use of root and v1 namespaces
released_in_version: 24.0.0
---

- Add an `SdkUsage` trait on list and search result objects, so follow-up page requests they make themselves keep the same labels
- Add an `SdkNamespaceTrait` which exists on services and is either `v1`, `v2`, `root`, or `not_applicable`
- Add `createService` function so top level services get an sdkNamespace parameter based on the service name (nested services will just inherit the sdkNamespace of their parent)
- Add `withSdkNamespace()` in BaseStripeClient and use in AbstractService so services can attach their namespace to their clients and subsequent requests
