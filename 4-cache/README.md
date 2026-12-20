[Русская версия](README.ru.md)

# Caching

## File cache

Open [index.php](http://[::1]:7727/4-cache/) after [starting the local server](../README.md#run-locally). It uses the `Cache\Serialized` engine directly. Refresh the page to see a cache hit and the same timestamp; once the 12-second entry expires, the timestamp is regenerated.

A cached value may be `false`, an empty string or zero. Check for a cache miss with `=== null`, not a truthiness test.

## Backup recovery

[backup.php](backup.php) uses the `Cache` manager, which selects its engine automatically. It stores the prices and a JSON backup, removes the live entry and compares three reads.

| Call | [TTL 10](http://[::1]:7727/4-cache/backup.php) | [TTL 0](http://[::1]:7727/4-cache/backup.php?permanent) |
| --- | --- | --- |
| `Get($key)` | Miss | Miss |
| `Get($key,$ttl)` | Restores for 10 s, returns null | Restores without expiration and returns the value |
| `Get($key)` | Previous value | Previous value |

With a positive restore TTL, the first caller can regenerate data while subsequent callers can read the previous value. This reduces duplicate work but does not guarantee exclusive regeneration.

Each backup experiment uses a unique key and deletes both copies in `finally`. Both examples require a private writable temporary directory. If the Memcached extension is installed, the manager may connect to the local Memcached service.
