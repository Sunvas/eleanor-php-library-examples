[Русская версия](README.ru.md)

# Create an object on demand

Start [the local server](../README.md#run-locally). Both examples use `Assign::Bind()`. It puts a proxy in a variable. The first property read runs the closure and replaces the proxy in that same variable with the new object.

## Count the calls

1. Open [the order report](http://[::1]:7727/1-delayed-object-creation/). The counter reads **0**. No database is required.
2. Click **Open report**. Reading `$Report->count` creates the report. Reading `$Report->total` reuses it. The counter shows **0 → 1 → 1**.
3. Click **Start over**. The next request binds a new report and leaves it unopened.

[index.php](index.php) records the counter after each step. [page.php](page.php) shows the results. Try adding a fourth amount to `[12,18,24]`. Which numbers change?

## Open a MySQL connection

Open [the connection example](http://[::1]:7727/1-delayed-object-creation/mysqli.php). In [mysqli.php](mysqli.php), `Core::$Db::class` returns `Eleanor\Assign` without opening a connection.

To [request the server version](http://[::1]:7727/1-delayed-object-creation/mysqli.php?connect=1), enable `mysqli` and set `EPL_MYSQL_USER` in the environment before starting the server. Set `EPL_MYSQL_HOST`, `EPL_MYSQL_PORT` and `EPL_MYSQL_PASSWORD` if needed. The defaults are `localhost`, `3306` and an empty password.

Reading `Core::$Db->server_version` opens the connection. A successful response shows `Eleanor\Assign`, the numeric server version and `mysqli` on separate lines. You can try [queries with EPL](../5-mysql/README.md) once you have a test database.
