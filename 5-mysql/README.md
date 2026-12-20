[Русская версия](README.ru.md)

# MySQL

## Generate SQL without a connection

Open [insert.php](http://[::1]:7727/5-mysql/insert.php) after [starting the local server](../README.md#run-locally). `MySQL::Insert4()` returns a field list and VALUES clause, plus the parameters in placeholder order. Neither MySQL nor mysqli is needed for this example.

## Execute queries

Enable mysqli and configure an existing test database with the CREATE TEMPORARY TABLES privilege. Set environment variables:

| Variable | Meaning |
| --- | --- |
| `EPL_MYSQL_DATABASE` | Test database (required) |
| `EPL_MYSQL_USER` | MySQL user (required) |
| `EPL_MYSQL_PASSWORD` | Password (empty by default) |
| `EPL_MYSQL_HOST` | Host (localhost by default) |
| `EPL_MYSQL_PORT` | TCP port (3306 by default) |

From the examples root, run:

```sh
php 5-mysql/index.php
```

The example inserts multiple rows in column-oriented and row-oriented formats, uses a trusted closure as an SQL expression, updates, replaces and deletes rows, then selects records using a prepared statement. Do not put user input into raw SQL closures. The temporary table disappears when its connection closes.

The final JSON contains A3 (3), A4 (9) and A5 (7). The note for A5 is null.

Add `--error` to the command to see how a failed SQL query is reported through `EM`.

Backticks are used in handwritten SQL fragments. Pass table and field names unquoted to EPL methods such as `Insert()` and `Update()`: the library adds backticks itself.
