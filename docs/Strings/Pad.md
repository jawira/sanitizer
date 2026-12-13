# Pad

Pad - Pad a string to a certain length with another string.

Pad only works with `string`, any other type is ignored.

Pad is multibyte safe: lengths are measured in graphemes (user-perceived
characters), so accented letters, emoji, and flags count as one character.<br>
Value and pad string are normalized to Unicode NFC, therefore the resulting
string is always in NFC form, even when no padding is added.

## Basic usage

```php
use Jawira\Sanitizer\Attribute as Filter;

class Report {
  #[Filter\Pad(length: 10)]
  public string $category;
}
```

## Parameters

<dl>
<dt><em>int</em> <code>length</code>:</dt>
<dd>
Length of resulting string once pad is applied, measured in graphemes.<br>
If value is already this long or longer, it is left unchanged.
</dd>
<dt><em>string</em> <code>padString</code> (optional):</dt>
<dd>
String to use as pad, it must not be empty.<br>
The default value is "<em>space</em>" character.
</dd>
<dt><em>Side</em> <code>side</code> (optional):</dt>
<dd>
Use enum <code>\Jawira\Sanitizer\Enums\Side</code> to specify pad behaviour.<br>
<ul>
<li><code>Side::Both</code> - to apply pad at the beginning and the end of string, when padding is uneven the extra character goes to the end.</li>
<li><code>Side::Left</code> - to apply pad at the beginning of string.</li>
<li><code>Side::Right</code> - to apply pad at the end of string (default value).</li>
</ul>
</dd>
</dl>

## Examples

Add leading zeros when string has less than three characters:

```php
use Jawira\Sanitizer\Attribute as Filter;
use Jawira\Sanitizer\Enums\Side;

class Classroom {
  #[Filter\Pad(length: 3, padString: '0', side: Side::Left)]
  public string $number;
}
```

```php
"1"   → "001"
"50"  → "050"
"312" → "312"
```

Create 30 characters width _ascii art_ header:

```php
use Jawira\Sanitizer\Attribute as Filter;
use Jawira\Sanitizer\Enums\Side;

class AsciiArt {
  #[Filter\Pad(length: 30, padString: '-+-', side: Side::Both)]
  public string $title;
}
```

```php
"CREDITS"       → "-+--+--+--+CREDITS-+--+--+--+-"
"DOCUMENTATION" → "-+--+--+DOCUMENTATION-+--+--+-"
"AUTHOR"        → "-+--+--+--+-AUTHOR-+--+--+--+-"
```

Right padding of 30 characters with asterisk symbol:

```php
use Jawira\Sanitizer\Attribute as Filter;

class Paycheck {
  #[Filter\Pad(length: 30, padString: '*')]
  public string $writtenAmount;
}
```

```php
"four thousand"             → "four thousand*****************"
"one thousand five hundred" → "one thousand five hundred*****"
```

Pad sanitizer is multibyte safe:

```php
use Jawira\Sanitizer\Attribute as Filter;
use Jawira\Sanitizer\Enums\Side;

class MyEmoji {
  #[Filter\Pad(length: 6, padString: '🍍', side: Side::Both)]
  public string $title;
}
```

```php
"Piña" → "🍍Piña🍍"
```

## See also

* [Trim](Trim.md) - Strip whitespace (or other characters) from the beginning and
end of a string.
