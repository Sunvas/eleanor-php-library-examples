[Русская версия](README.ru.md)

# Template engine

The same page can be built from files, an object or an array. Compare how each example renders the heading with `header()`.

Start [the local server](../README.md#run-locally) and open the pages below.

| Page | Template source | How the title reaches the template |
| --- | --- | --- |
| [on-files.php](http://[::1]:7727/2-templates-engine/on-files.php) ([source](on-files.php)) | [files/header.php](files/header.php) | The `title` array key becomes the local variable `$title`. |
| [on-object.php](http://[::1]:7727/2-templates-engine/on-object.php) ([source](on-object.php)) | [templates/object.php](templates/object.php) | The `header()` method receives the title as an argument. |
| [on-array.php](http://[::1]:7727/2-templates-engine/on-array.php) ([source](on-array.php)) | [templates/array.php](templates/array.php) | The closure under the `header` key receives the title. A static fragment such as `foot` can be a string. |

The templates escape plain text with `htmlspecialchars()`. The `main` template accepts trusted HTML. Default variables set through `$T['site']` are available as local variables in file templates and as named arguments in object or closure templates. The final variadic parameter `...$d` collects additional default variables; explicit named arguments override defaults.

## Combine sources

Open [the mixed example](http://[::1]:7727/2-templates-engine/mixed.php) ([source](mixed.php)) and compare the browser tab, the heading and the footer. The tab title comes from a file, the heading from the object and the footer from the array.

`$T[]` adds a source. The newest source gets the first chance to render each subsequent fragment. The inline `nl` template stays available because none of the later sources defines it. The chain collects the fragments until `echo $content` prints the page.

## Variables and independent chains

[variables.php](variables.php) ([run](http://[::1]:7727/2-templates-engine/variables.php)) registers ordinary variables through ArrayAccess and computed variables through static closures. Direct invocation returns one fragment; fluent calls accumulate fragments in independent secondary builders.

## Pass rendered content to another template

Open [content.php](http://[::1]:7727/2-templates-engine/content.php) ([source](content.php)).

```php
echo $T->table($rows)->content->index('Content flow');
```

The call to `table()` renders a fragment into the secondary builder. Accessing `content` causes the next template invocation to receive the accumulated markup as its named `content` argument and clears the previous accumulator. The outer `index()` template wraps that markup into a complete page.

## Override templates

[catalog.php](catalog.php) renders the same products as a [list](http://[::1]:7727/2-templates-engine/catalog.php) or a [table](http://[::1]:7727/2-templates-engine/catalog.php?table). The second source overrides only the item and listing templates. The layout and product loop remain unchanged.

Explicit cloning starts a secondary builder even if the catalog is empty. Each access to the `content` property passes the accumulated markup to the next template.
