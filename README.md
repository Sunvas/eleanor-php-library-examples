[Русская версия](README.ru.md)

# Eleanor PHP Library examples

Ten independent examples show how to use [Eleanor PHP Library](https://github.com/Sunvas/eleanor-php-library).

## Run locally

Use PHP 8.6 or later. Clone the examples with the EPL submodule.

```sh
git clone --recurse-submodules https://github.com/Sunvas/eleanor-php-library-examples.git
cd eleanor-php-library-examples
```

For an existing clone, run `git submodule update --init -- library` from its root. Without Git, extract the [examples ZIP](https://github.com/Sunvas/eleanor-php-library-examples/archive/refs/heads/main.zip), download the [EPL ZIP](https://github.com/Sunvas/eleanor-php-library/archive/refs/heads/main.zip) and place the library's contents in `library/` alongside the examples. Verify that `library/core.php` exists.

Start the development server from the repository root.

```sh
php -S "[::1]:7727"
```

Open [the examples](http://[::1]:7727/). Run the examples locally because the error pages deliberately display diagnostics.

## Examples

| Example | Demonstration | Mode |
| --- | --- | --- |
| [0 · Hello, world!](0-hello-world/README.md) | Output types, HTTP caching and loading overhead | HTTP |
| [1 · Delayed object creation](1-delayed-object-creation/README.md) | Create an object or open a database connection only when needed | HTTP |
| [2 · Template engine](2-templates-engine/README.md) | Source priority, variables, independent chains and template overrides | HTTP |
| [3 · Localization](3-localization/README.md) | Programmable translations, plural forms and localized data | HTTP |
| [4 · Cache](4-cache/README.md) | TTL, cache misses and JSON backup restoration | HTTP |
| [5 · MySQL](5-mysql/README.md) | SQL generation, mass operations and prepared statements | HTTP / CLI |
| [6 · Error handling](6-error-handling/README.md) | Exception classification, diagnostics and logging | HTTP |
| [7 · CLI](7-cli/README.md) | ANSI styles and in-place line updates | CLI |
| [8 · Files](8-files/README.md) | In-place replacement of bytes in streams | CLI |
| [9 · TOTP](9-totp/README.md) | QR enrollment, verification and replay prevention | HTTP / CLI |

For console examples, run `php 7-cli/index.php`, `php 8-files/index.php` or `php 9-totp/index.php` from the repository root. MySQL access is optional. The connection example and the real queries require mysqli and configured credentials. See [MySQL setup](5-mysql/README.md#execute-queries).

Caching and logging need a writable temporary directory. Interactive TOTP enrollment requires PHP sessions. No framework, Composer installation or persistent database tables are required.

## Smoke and regression tests

Run the base suite from the repository root with PHP CLI. It tests SQL generation and file caching without a database, Memcached or a web server. The runner removes its temporary directory after the run.

```sh
php tests/run.php
```

Combine options to run additional checks. For example, start the [local server](#run-locally) and run the following command in another terminal.

```sh
php tests/run.php --http --cli --concurrency
```

| Option | What it checks |
| --- | --- |
| `--http` | Examples served at `http://[::1]:7727`. For another local address, use e.g. `--http=http://localhost:8080` |
| `--cli` | Console examples in child processes using `proc_open()` |
| `--concurrency` | Two processes writing to the same log using `proc_open()` |
| `--mysql` | Queries against a [test database](5-mysql/README.md#execute-queries) using mysqli |
| `--memcached` | Cache manager with the Memcached extension and a running local service |
| `--help` | Show usage and exit |

With the Memcached extension loaded, the cache manager checks require `--memcached`. File caching is always tested. Use a dedicated test database.

The runner reports passed, failed and skipped checks for each component. Exit codes are `0` for success, `1` for a failed check or a missing prerequisite for a requested check, and `2` for invalid arguments.

## Library version

The submodule records a particular EPL revision. Run this command to try the latest revision of `main`.

```sh
git submodule update --init --remote -- library
```

Use `git submodule update -- library` to return to the recorded revision. The examples and tests target the PHP 8.6 EPL API.

## Run a single example

Place the example directory and `library/` side by side. For examples 1 and 9 (web), also copy `shared/demo.css`. For examples 4 and 6, copy `shared/directory.php`. Keep the `shared/` directory alongside `library/`. Run commands or start the server from their parent directory.
