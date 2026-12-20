[Русская версия](README.ru.md)

# Error handling

Use a local development server only. Open [the example](http://[::1]:7727/6-error-handling/).

## Who can resolve the problem?

EPL classifies errors by who can correct their cause, rather than merely by how the error was detected.

| Category | Who can address it | Example |
| --- | --- | --- |
| `E::PHP` | Developer | Programming error |
| `E::SYSTEM` | System administrator | Missing file permissions |
| `E::DATA` | Data author or maintainer | Invalid catalog price |
| `E::USER` | User corrects their input; no software or system defect is implied | Invalid form value |
| `E::EXTERNAL` | External service or resource provider | Invalid API response |

## Diagnostics and logging

- [Caught exception](http://[::1]:7727/6-error-handling/?mode=caught) — the application catches `E`, explicitly logs it and returns a generic HTTP 500 response.
- Uncaught exception — EPL's global handler logs the exception under its assigned category, then renders diagnostics as [HTML](http://[::1]:7727/6-error-handling/?mode=html), [plain text](http://[::1]:7727/6-error-handling/?mode=text) or [JSON](http://[::1]:7727/6-error-handling/?mode=json) with HTTP 503.

The exception uses category `E::DATA` and supplies a hint and the invalid price. Repeat one diagnostic request and inspect `data.log` and `data.json` in the private temporary directory created by [directory.php](../shared/directory.php). Equivalent exceptions are grouped and their counter increases.

The built-in diagnostic response may include file paths and input data. Do not expose it to untrusted users.
