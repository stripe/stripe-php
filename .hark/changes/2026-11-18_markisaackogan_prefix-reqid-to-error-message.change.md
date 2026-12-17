---
title: Prefix request ID to the error message as `[req_xxx]` if a request ID exists
released_in_version: 24.0.0
---

`getMessage()` now returns `[req_xxx] message`, and `__toString()` no longer repeats the request ID as `(Request req_xxx)`.
