[Русская версия](README.ru.md)

# Programmable localization

Open [the example](http://[::1]:7727/3-localization/) after [starting the local server](../README.md#run-locally). Enter two quantities, then switch between English and Russian.

| Apples | Oranges | English | Russian |
| --- | --- | --- | --- |
| 0 | 0 | We have no fruit. | Ничего нет. |
| 1 | 0 | We have only 1 apple. | Есть только 1 яблоко. |
| 2 | 5 | We have 2 apples and 5 oranges. | Есть 2 яблока и 5 апельсинов. |
| 11 | 21 | We have 11 apples and 21 oranges. | Есть 11 яблок и 21 апельсин. |

[index.php](index.php) loads the language file with `L10n` and invokes its `stock` closure. The [English](l10n/fruit-en.php) and [Russian](l10n/fruit-ru.php) language files contain both strings and executable translation logic. The closures choose the sentence structure and use `En::Plural()` or `Ru::Plural()` for the noun forms.

`L10n::Item()` selects a localized value from an existing array. `Uri::Query()` builds the language-switch links with the current quantities.
