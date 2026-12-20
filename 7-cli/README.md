[Русская версия](README.ru.md)

# Terminal output

Run [index.php](index.php) in a terminal from the examples root:

```sh
php 7-cli/index.php
```

`CLI` combines ANSI styles, accumulates a string through fluent calls, resets styling and writes to a stream. This example uses a secondary builder and `Write(cr:true)` to update a single line, including when the new text is shorter.

Use an ANSI-capable terminal. Line replacement measures bytes, so this example uses ASCII rather than multibyte text.
