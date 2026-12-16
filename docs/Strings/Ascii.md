# Ascii

Ascii - Remove all characters except ascii characters.

In practice this means that all characters with a numerical value greater than
127 are removed.

Ascii sanitizer only works with `string`, any other type is ignored.

## Basic usage

```php
use Jawira\Sanitizer\Attribute as Filter;

class User {
  #[Filter\Ascii]
  public string $username;
}
```

## Parameters

<dl>
<dt><em>bool</em> <code>onlyPrintable</code> (optional):</dt>
<dd>
Default value is <em>false</em>, all ascii characters are preserved.<br>
When <em>true</em> all characters with numerical value less than 32 are
also removed, this is the first column of the following table.
</dd>
</dl>

![Ascii table](asciifull.gif)

## Examples

Remove all non-ascii characters. Set `onlyPrintable` to _true_ to also remove
non-printable characters.

| Attribute                       | Input        | Output       |
|---------------------------------|--------------|--------------|
| `#[Ascii]`                      | `"Único"`    | `"nico"`     |
| `#[Ascii]`                      | `"Γεια σας"` | `" "`        |
| `#[Ascii]`                      | `"Foo\nBar"` | `"Foo\nBar"` |
| `#[Ascii]`                      | `"\tHello"`  | `"\tHello"`  |
| `#[Ascii]`                      | `null`       | `null`       |
| `#[Ascii(onlyPrintable: true)]` | `"Único"`    | `"nico"`     |
| `#[Ascii(onlyPrintable: true)]` | `"Γεια σας"` | `" "`        |
| `#[Ascii(onlyPrintable: true)]` | `"Foo\nBar"` | `"FooBar"`   |
| `#[Ascii(onlyPrintable: true)]` | `"\tHello"`  | `"Hello"`    |

## See also

\-
