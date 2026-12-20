[Русская версия](README.ru.md)

# Time-based one-time passwords

## Try it with your phone

Start the local server from the repository root.

```sh
php -S "[::1]:7727"
```

1. Open [enroll.php](http://[::1]:7727/9-totp/enroll.php) on your computer. Scan the QR code with an authenticator that supports **HMAC-SHA256**, six digits and a 30-second period. You can also copy the **Enrollment URI**.
2. Enter the current code and press **Verify**. Refreshing the page clears the message and keeps the same secret.
3. Submit the same code again. The page rejects it. Wait for the next code and try again.
4. **Generate a new secret** resets the counter. Scan the new QR code before verifying again. Remove the test entries from your authenticator when finished.

The page stores a random 32-byte secret and the last accepted counter in the PHP session. It builds the URI with `TOTP::URI()`. The bundled [Project Nayuki QR Code generator](https://www.nayuki.io/page/qr-code-generator-library) (MIT, `nayuki-qr-code-generator@1.8.0`) renders the QR code in the browser. The page does not send the secret to external services. No npm or Composer installation is required.

`TOTP::Verify()` returns the matching time-step counter relative to `Eleanor\BASE_TIME`, or `null` on failure. The page accepts only a higher counter. PHP's default file session handler keeps the session locked while the page checks and updates the counter. This protects one demo session. An application must perform the same comparison and update atomically across all sessions for the same secret.

## Run in the terminal

```sh
php 9-totp/index.php
```

[index.php](index.php) generates a separate temporary secret, prints the URI and the code from `TOTP::Code()`, then shows the counter returned by `TOTP::Verify()`. Use test data only.
