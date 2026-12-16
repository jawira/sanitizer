# ToInt

ToInt - Casts value to _integer_.

Empty arrays return _0_, non-empty arrays return _1_.

ToInt only works with `null`, `bool`, `float`, `string`, `array`, any other type
is ignored.

!!! warning

    Floats outside the integer range (e.g. `4.2E+20`), as well as `NAN` and
    `INF`, are not representable as _integer_. The result of the cast is
    undefined and platform dependent. Since PHP 8.5 this cast also triggers a
    warning: _The float 4.2E+20 is not representable as an int, cast occurred_.

## Basic usage

```php
use Jawira\Sanitizer\Attribute as Filter;

class User {
  #[Filter\ToInt]
  public int|string $age;
}
```

## Parameters

<dl>
<dt><em>int</em> <code>base</code> (optional):</dt>
<dd>
<p>Sets the base, only used when value is <em>string</em>.</p>
<p>When the base is set to <em>0</em>, the base is determined by string prefix.<br>
If the string starts with:</p>
<ul>
<li><code>0b</code> or <code>0B</code> the base is <em>2</em>.</li>
<li><code>0x</code> or <code>0X</code> the base is <em>16</em>.</li>
<li><code>0</code> the base is <em>8</em>.</li>
</ul>
<p> Default value is <em>10</em>.</p>
</dd>
</dl>

## Examples

Cast value to integer. When value is a string, use `base` to cast binary, octal,
or hexadecimal strings, or set it to _0_ to detect the base from the prefix.

| Attribute           | Input            | Output |
|---------------------|------------------|--------|
| `#[ToInt]`          | `null`           | `0`    |
| `#[ToInt]`          | `true`           | `1`    |
| `#[ToInt]`          | `false`          | `0`    |
| `#[ToInt]`          | `8.0`            | `8`    |
| `#[ToInt]`          | `8.1`            | `8`    |
| `#[ToInt]`          | `"15"`           | `15`   |
| `#[ToInt]`          | `"-15"`          | `-15`  |
| `#[ToInt]`          | `"70.99"`        | `70`   |
| `#[ToInt]`          | `"-70.99"`       | `-70`  |
| `#[ToInt]`          | `"5e3"`          | `5000` |
| `#[ToInt]`          | `[]`             | `0`    |
| `#[ToInt]`          | `['foo', 'bar']` | `1`    |
| `#[ToInt]`          | `450`            | `450`  |
| `#[ToInt(base: 2)]` | `"10011"`        | `19`   |
| `#[ToInt(base: 2)]` | `"0b10011"`      | `19`   |
| `#[ToInt(base: 0)]` | `"0b10011"`      | `19`   |
| `#[ToInt(base: 0)]` | `"0x1A"`         | `26`   |
| `#[ToInt(base: 0)]` | `"077"`          | `63`   |

## See also

* [ToString](ToString.md) - Casts value to _string_.
