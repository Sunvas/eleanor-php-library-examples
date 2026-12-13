[Русская версия](README.ru.md)

# Hello world

In short, the simplest example of using the library is:
```php<?php
require __DIR__.'/library/core.php';
echo 'Fuck';
```

And you may ask why the fuck I need this library? Well, at least if you make a mistake, the library will tell you where you fucked up:

```php<?php
require __DIR__.'/library/core.php';
CallMissedFunction();
echo 'Fuck';
```
And now instead of a silent crash not only fucking pretty "BSoD" is displayed, but this shit is also being logged into `./logs/php.log` in a readable format!

See more examples in `.php` files. I hope even a dumbass can figure it out.
