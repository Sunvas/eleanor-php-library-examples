[Русская версия](README.ru.md)

# Hello, world!

Start [the local server](../README.md#run-locally). Open [index.php](index.php) in your editor and compare the responses to these three requests.

| Request | Content-Type | Body |
| --- | --- | --- |
| [Default](http://[::1]:7727/0-hello-world/) | `text/html` | A page with a heading |
| [?text](http://[::1]:7727/0-hello-world/?text) | `text/plain` | `Hello, world!` |
| [?json](http://[::1]:7727/0-hello-world/?json) | `application/json` | `{"ok":true,"text":"Hello, world!"}` |

Call `Output::SendHeaders()` before printing the body. The third argument controls caching. Here `0` disables storage.

## HTTP caching

Open the Network tab in your browser with caching enabled.

- [Conditional caching](http://[::1]:7727/0-hello-world/conditional-cache.php) uses the file's modification time as a **string** ETag. When the browser sends a matching `If-None-Match`, [conditional-cache.php](conditional-cache.php) returns `304 Not Modified` with an empty body.
- [Caching for an hour](http://[::1]:7727/0-hello-world/unconditional-cache.php) passes the **integer** `3600`. The browser can reuse the response without contacting PHP. See [unconditional-cache.php](unconditional-cache.php).

[Measure loading EPL](http://[::1]:7727/0-hello-world/overhead.php) to see elapsed time and the change in PHP memory usage around `require` in [overhead.php](overhead.php). These are measurements from a single request.

## See an error

Uncomment `CallMissedFunction();` in [index.php](index.php) and reload the page. EPL shows the source file and line. With write access to the log directory, it also records the error in `logs/php.log`. Comment out the call again when you finish.
