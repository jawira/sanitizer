# NullIf

NullIf - Set _null_ if value is identical to one of the provided values.

NullIf only works with `string`, `int`, `float`, and `bool`, any other type is
ignored.

Like SQL `NULLIF()`, NullIf turns a placeholder value into _null_. Values are
compared with `===`, so `0`, `"0"`, `0.0`, and `false` are all different.

NullIf is well suited to remove sentinel values: special values used to mean "no
data", such as `'N/A'`, `'unknown'`, `-1`, or `-9999.0`, often found in CSV
files, legacy databases, or external APIs. Sentinels are exact, hard-coded
values, so strict comparison matches them reliably, even when they are floats.

## Basic usage

```php
use Jawira\Sanitizer\Attribute as Filter;

class Contact {
  #[Filter\NullIf(values: 'N/A')]
  public ?string $phone;
}
```

## Parameters

<dl>
<dt><em>string|int|float|bool|array</em> <code>values</code>:</dt>
<dd>
A scalar, or an array of scalars.
<ul>
<li>With a scalar, the value is directly compared to it: if they are
<strong>identical</strong> (<code>===</code>), then <em>null</em> is used
instead.</li>
<li>With an array, the value is compared to each element of the array, one by
one: if the value is <strong>identical</strong> (<code>===</code>) to any of
them, then <em>null</em> is used instead. The array itself is never compared
as a whole, and its keys are ignored.</li>
</ul>
</dd>
</dl>

!!! warning

    A `FilterException` is thrown when `values` is an empty array, when it
    contains something that is not a scalar (`null`, arrays, objects, or
    enums), or when it contains `NAN`.

## Examples

Use a single value, or an array to replace several placeholders. Comparison is
strict, so the case and the type of the value must match.

| Attribute                                  | Input       | Output      |
|--------------------------------------------|-------------|-------------|
| `#[NullIf(values: '')]`                    | `""`        | `null`      |
| `#[NullIf(values: ['', 'N/A', '-'])]`      | `"-"`       | `null`      |
| `#[NullIf(values: ['n/a', 'N/a', 'N/A'])]` | `"n/a"`     | `null`      |
| `#[NullIf(values: 0)]`                     | `0`         | `null`      |
| `#[NullIf(values: -9999.0)]`               | `-9999.0`   | `null`      |
| `#[NullIf(values: false)]`                 | `false`     | `null`      |
| `#[NullIf(values: 'N/A')]`                 | `"n/a"`     | `"n/a"`     |
| `#[NullIf(values: '-')]`                   | `null`      | `null`      |
| `#[NullIf(values: 'unknown')]`             | `"John"`    | `"John"`    |
| `#[NullIf(values: ['N/A', '-'])]`          | `" N/A"`    | `" N/A"`    |
| `#[NullIf(values: ['none', 'unknown'])]`   | `"Unknown"` | `"Unknown"` |
| `#[NullIf(values: -1)]`                    | `"-1"`      | `"-1"`      |
| `#[NullIf(values: 0.0)]`                   | `0`         | `0`         |
| `#[NullIf(values: 1)]`                     | `true`      | `true`      |
| `#[NullIf(values: [0, '0', false])]`       | `0.0`       | `0.0`       |

## See also

* [Trim](../Strings/Trim.md) - Strip whitespace (or other characters) from the
  beginning and end of a _string_.
