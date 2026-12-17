# Absolute

Absolute - Absolute value.

Absolute only works with `int` and `float`, any other type is ignored.

## Basic usage

```php
use Jawira\Sanitizer\Attribute as Filter;

class Travel {
  #[Filter\Absolute]
  public int $km;
}
```

## Parameters

No parameters.

## Examples

Absolute value, numeric strings are left untouched.

| Attribute     | Input  | Output |
|---------------|--------|--------|
| `#[Absolute]` | `-5`   | `5`    |
| `#[Absolute]` | `-1.5` | `1.5`  |
| `#[Absolute]` | `10`   | `10`   |
| `#[Absolute]` | `3.14` | `3.14` |
| `#[Absolute]` | `"-5"` | `"-5"` |
| `#[Absolute]` | `null` | `null` |

## See also

\-
