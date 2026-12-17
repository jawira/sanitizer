# Pad

Pad - Pad a _string_ to a certain length with another _string_.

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
Default value is <em>space</em> character.
</dd>
<dt><em>Side</em> <code>side</code> (optional):</dt>
<dd>
Use enum <code>\Jawira\Sanitizer\Enums\Side</code> to specify pad
behaviour.<br>
<ul>
<li><code>Side::Right</code> - to apply pad at the end of string (default
value).</li>
<li><code>Side::Both</code> - to apply pad at the beginning and the end of
string, when padding is uneven the extra character goes to the end.</li>
<li><code>Side::Left</code> - to apply pad at the beginning of string.</li>
</ul>
</dd>
</dl>

!!! warning

    A `FilterException` is thrown when `padString` is empty and the value needs
    padding.

## Examples

Add leading zeros, create _ascii art_ headers, or fill the remaining space with
any character, including emoji.

| Attribute                       | Input                         | Output                             |
|---------------------------------|-------------------------------|------------------------------------|
| `#[Pad(3, '0', Side::Left)]`    | `"1"`                         | `"001"`                            |
| `#[Pad(3, '0', Side::Left)]`    | `"50"`                        | `"050"`                            |
| `#[Pad(3, '0', Side::Left)]`    | `"312"`                       | `"312"`                            |
| `#[Pad(3, '0', Side::Left)]`    | `1`                           | `1`                                |
| `#[Pad(30, '-+-', Side::Both)]` | `"CREDITS"`                   | `"-+--+--+--+CREDITS-+--+--+--+-"` |
| `#[Pad(30, '-+-', Side::Both)]` | `"DOCUMENTATION"`             | `"-+--+--+DOCUMENTATION-+--+--+-"` |
| `#[Pad(30, '-+-', Side::Both)]` | `"AUTHOR"`                    | `"-+--+--+--+-AUTHOR-+--+--+--+-"` |
| `#[Pad(30, '*')]`               | `"four thousand"`             | `"four thousand*****************"` |
| `#[Pad(30, '*')]`               | `"one thousand five hundred"` | `"one thousand five hundred*****"` |
| `#[Pad(6, '🍍', Side::Both)]`   | `"Piña"`                      | `"🍍Piña🍍"`                       |

## See also

* [Trim](Trim.md) - Strip whitespace (or other characters) from the
  beginning and end of a _string_.
