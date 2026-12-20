[Русская версия](README.ru.md)

# File operations

Run [index.php](index.php) from the examples root:

```sh
php 8-files/index.php
```

`Files::FReplace()` changes a range of bytes in an open seekable stream without loading the entire file into memory. The example replaces "world" with "Eleanor" and then "Eleanor" with "PHP". The stream grows by two bytes and subsequently shrinks by four.

It uses a disposable `php://temp` stream and closes it in `finally`. For a shared real file, obtain the appropriate lock before writing.
