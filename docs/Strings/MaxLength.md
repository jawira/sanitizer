# MaxLength

MaxLength - Limit string length.

MaxLength only works with `string`, any other type is ignored.

## Basic usage

```php
use Jawira\Sanitizer\Attribute as Filter;

class Article {
  #[Filter\MaxLength(length: 255)]
  public string $title;
}
```

## Parameters

<dl>

<dt><em>int</em> <code>length</code>:</dt>
<dd>
If desired length is positive, the resulting string will start from the
beginning of the string.<br>
If length is negative, the resulting string will start from the ending of
the string.
</dd>

<dt><em>LengthMode</em> <code>mode</code> (optional):</dt>
<dd>
Use enum <code>\Jawira\Sanitizer\Enums\LengthMode</code> to define how to
measure string length.<br>

<ul>
<li><code>LengthMode::Characters</code> - string is measured in characters
(Unicode code points), this is how PHP multibyte functions work, like
<code>mb_strlen</code> and <code>mb_substr</code> (default value).</li>
<li><code>LengthMode::Bytes</code> - string is measured in bytes, like
<code>strlen</code>. Multibyte characters are never cut in half, so the
resulting string can be a few bytes shorter than the limit.</li>
<li><code>LengthMode::Graphemes</code> - string is measured in graphemes
(user-perceived characters), like <code>grapheme_strlen</code>. An emoji made of
several characters counts as one.</li>
</ul>
</dd>

</dl>

!!! note "Why multibyte characters are never cut in half"

    In UTF-8 a single character can use up to 4 bytes. Keeping only some of
    these bytes, as PHP's `substr` can do, produces an invalid UTF-8 string.
    The problem is often noticed later, far from its origin:

    * `json_encode` fails with the error _Malformed UTF-8 characters_.
    * Databases can reject the value.
    * The character is displayed as `�`.
    * [Pad](Pad.md) and [Replace](Replace.md) throw a `FilterException`.

    To avoid this, `LengthMode::Bytes` uses `mb_strcut`, which only cuts between
    two characters.

## Examples

Use a negative length to keep the end of the string. Use `LengthMode::Graphemes`
to keep emoji and accented letters whole: the family emoji below is a single
grapheme, but it is made of several characters joined by `\u{200D}`.

| Attribute                                 | Input                             | Output                     |
|-------------------------------------------|-----------------------------------|----------------------------|
| `#[MaxLength(5)]`                         | `"CPU-486"`                       | `"CPU-4"`                  |
| `#[MaxLength(5)]`                         | `"しょうぼうし"`                  | `"しょうぼう"`             |
| `#[MaxLength(5)]`                         | `"CPU"`                           | `"CPU"`                    |
| `#[MaxLength(5)]`                         | `123456`                          | `123456`                   |
| `#[MaxLength(-3)]`                        | `"CPU-486"`                       | `"486"`                    |
| `#[MaxLength(-3)]`                        | `"しょうぼうし"`                  | `"ぼうし"`                 |
| `#[MaxLength(3, LengthMode::Bytes)]`      | `"CPU-486"`                       | `"CPU"`                    |
| `#[MaxLength(3, LengthMode::Bytes)]`      | `"しょうぼうし"`                  | `"し"`                     |
| `#[MaxLength(-4, LengthMode::Bytes)]`     | `"しょうぼうし"`                  | `"し"`                     |
| `#[MaxLength(1, LengthMode::Characters)]` | `"👨\u{200D}👩\u{200D}👧 family"` | `"👨"`                     |
| `#[MaxLength(1, LengthMode::Graphemes)]`  | `"👨\u{200D}👩\u{200D}👧 family"` | `"👨\u{200D}👩\u{200D}👧"` |

## See also

* [Trim](Trim.md) - Strip whitespace (or other characters) from the
  beginning and end of a _string_.
