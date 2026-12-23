---
title: Report request outcome in client telemetry
semver_level: minor
released_in_version: 24.0.0
---

Client telemetry now includes `http_status`, `error`, `request_start_ms`, `retry_count`, and `request_metric_id`, and is also recorded for requests that fail without a response (timeouts and connection errors). `request_id` is omitted when the response has none.

`CurlClient::request()` and `CurlClient::requestStream()` now return the retry count as an optional fourth element of their result.
