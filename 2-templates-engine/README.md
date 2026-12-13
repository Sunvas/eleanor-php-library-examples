[Русская версия](README.ru.md)

# Template engine

I do know about those fucking trendy-ass "compiling template engines": and all of them have one crucial defect in common: they failed with localization feature. I insist that all language entities (such as labels on buttons, fields, etc.) are always a sole **matter of the template** (not the fucking controller!). The most the controller can afford is just to pass language code to the templating engine. Later I will reveal my attitude towards a piece of shit called "gettext". CSP is an additional safeguard, not a replacement for context-appropriate escaping when rendering untrusted values.

So, Eleanor PHP Library supports 3 types of templates based on:
1. **Files** in directory. Template name means filename. Variables are passed via associative array.
2. **Object** containing methods. Template name means method. Variables are passed as method params.
3. **Array** containing key=>value pairs. Template name means array key.

Templates are chainable, you can use all 3 types simultaneously. See examples to understand how it works.
