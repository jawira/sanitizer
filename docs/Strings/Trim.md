# Trim

Trim - Strip whitespace (or other characters) from the beginning and end of a
_string_.

Trim only works with `string`, any other type is ignored.

## Basic usage

```php
use Jawira\Sanitizer\Attribute as Filter;

class User {
  #[Filter\Trim]
  public string $name;
}
```

## Parameters

<dl>
<dt><em>string</em> <code>characters</code> (optional):</dt>
<dd>
Set of characters you want to remove.<br>
Like PHP's <code>trim</code> function, characters are compared byte by byte,
only use single-byte (ascii) characters.<br>
Default value is "<code> \t\n\r\0\x0B</code>".
</dd>
<dt><em>Side</em> <code>side</code> (optional):</dt>
<dd>
Use enum <code>\Jawira\Sanitizer\Enums\Side</code> to specify trim
behaviour.<br>
<ul>
<li><code>Side::Both</code> - to apply trim at the beginning and the end of
string (default value).</li>
<li><code>Side::Left</code> - to apply trim at the beginning of string.</li>
<li><code>Side::Right</code> - to apply trim at the end of string.</li>
</ul>
</dd>
</dl>

## Examples

By default whitespace is removed from both sides. Use `side` to trim only one
side, and `characters` to remove other characters.

| Attribute                                     | Input            | Output       |
|-----------------------------------------------|------------------|--------------|
| `#[Trim]`                                     | `" Paul "`       | `"Paul"`     |
| `#[Trim]`                                     | `"\t\tPaul"`     | `"Paul"`     |
| `#[Trim]`                                     | `"Paul\r\n"`     | `"Paul"`     |
| `#[Trim]`                                     | `"Paul"`         | `"Paul"`     |
| `#[Trim]`                                     | `null`           | `null`       |
| `#[Trim(side: Side::Right)]`                  | `" Paul "`       | `" Paul"`    |
| `#[Trim(side: Side::Right)]`                  | `"\t\tPaul"`     | `"\t\tPaul"` |
| `#[Trim(side: Side::Right)]`                  | `"Paul\r\n"`     | `"Paul"`     |
| `#[Trim(characters: '+-', side: Side::Left)]` | `"-+-+Paul+-+-"` | `"Paul+-+-"` |
| `#[Trim(characters: '+-', side: Side::Left)]` | `" Paul "`       | `" Paul "`   |

## See also

* [NullIf](../Cast/NullIf.md) - Set _null_ if value is identical to one of the provided values.
* [Pad](Pad.md) - Pad a _string_ to a certain length with another _string_.
