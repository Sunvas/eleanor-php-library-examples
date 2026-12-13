[Русская версия](README.ru.md)

# Delayed object creation

A perfect example of shit-code is when connection to MySQL database being established during engine initialization (after reading configs):
```php$db=new \MySQLi('localhost','user','password','database');
```
When real usage of created object happens somewhere in controllers. This shitty approach is entirely flawed because:
1. Connection is being established whether it is truly needed or not. Fucking unnecessary overhead!
2. It is impossible to use the assigned variable directly in a function or method. Yeah, you can make it global or pass it as a param or use a dependency injection. But such crutches only litter and uglify the code. Abomination!

Smarter shit-coders create a sophisticated "factory" like:
```phpfunction CreateOrGetMySqliObject():\MySQLi
{
    //...
}
```
Despite it mitigates flaws above, in my opinion it still sucks.

Eleanor PHP Library offers a super elegant solution:
```phpclass Core extends Eleanor\Library
{
	/** @var null|Eleanor\Assign|\MySQLi */
	public static null|Eleanor\Assign|\MySQLi $Db;
}

\Eleanor\Assign::Bind(Core::$Db,fn()=>new \MySQLi('localhost','user','password','database'));
```
Variable `$Db` is wrapped in class `Core` just for super global availability. And now as you might guess, the `\MySQLi` object will be assigned to the static variable `Core::$Db` no sooner than it is truly needed.
