# Replace

Replace - Replace all occurrences of the search _string_ with the replacement
_string_.

Replace only works with `string`, any other type is ignored.

Value, search, and replacement strings are normalized to Unicode NFC before
replacing. This means that accented characters match regardless of how they
are encoded, for example a precomposed "é" (`\u{E9}`) matches a decomposed
"é" (`e\u{301}`). As a side effect, the resulting string is always in NFC form.

!!! warning

    The replacement string must not contain the search string, otherwise
    Replace is not idempotent: every time the value is sanitized, it changes
    again. For example, `Replace('a', 'aa')` turns `"a"` into `"aa"`, then
    `"aaaa"`, then `"aaaaaaaa"`...

## Basic usage

```php
use Jawira\Sanitizer\Attribute as Filter;

class User {
  #[Filter\Replace(search: ' ', replace: '_')]
  public string $name;
}
```

## Parameters

<dl>
<dt><em>string</em> <code>search</code>:</dt>
<dd>The string you want to replace. </dd>
<dt><em>string</em> <code>replace</code>:</dt>
<dd>The replacement string.</dd>
<dt><em>bool</em> <code>caseSensitive</code> (optional):</dt>
<dd>
Search is case-sensitive, set this parameter to <em>false</em> to perform a case-insensitive search.<br>
Default value is <em>true</em>.
</dd>
</dl>

## Examples

Remove all whitespace characters.

```php
use Jawira\Sanitizer\Attribute as Filter;

class User {
  #[Filter\Replace(search: ' ', replace: '')]
  public string $email;
}
```

```php
"  bob@example.com   " → "bob@example.com"
"bob  @   example.com" → "bob@example.com"
" bob @ example .com " → "bob@example.com"
```

Replace a string by another.

```php
use Jawira\Sanitizer\Attribute as Filter;

class Order {
  #[Filter\Replace('pizza', 'fries')]
  public string $description;
}
```

```php
"Client wants pizza." → "Client wants fries."
```

Perform case-insensitive search.

```php
use Jawira\Sanitizer\Attribute as Filter;

class Famous {
  #[Filter\Replace('del toro', 'del Toro', caseSensitive: false)]
  public string $name;
}
```

```php
"Guillermo del toro" → "Guillermo del Toro"
"Guillermo DEL TORO" → "Guillermo del Toro"
```

Remove accents from "é", whatever its encoding.

```php
use Jawira\Sanitizer\Attribute as Filter;

class Menu {
  #[Filter\Replace('é', 'e', caseSensitive: false)]
  public string $dish;
}
```

```php
"Café"            → "Cafe"
"CAFE\u{301} café" → "CAFe cafe"
```

## See also

* [StripTags](StripTags.md) - Strip HTML and PHP tags from a _string_.
