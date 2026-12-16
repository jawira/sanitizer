# Digits

Digits - Remove all characters except digits.

The following characters are considered a digit `0123456789`.

Digits only works with `string`, any other type is ignored.

## Basic usage

```php
use Jawira\Sanitizer\Attribute as Filter;

class Phone {
  #[Filter\Digits]
  public string $pinCode;
}
```

## Parameters

No parameters.

## Examples

Remove all characters but digits.

| Attribute | Input | Output |
|---|---|---|
| `#[Digits]` | `"9 7 0 1"` | `"9701"` |
| `#[Digits]` | `" Code 4587"` | `"4587"` |
| `#[Digits]` | `"Hello"` | `""` |
| `#[Digits]` | `"0011"` | `"0011"` |
| `#[Digits]` | `-11` | `-11` |
| `#[Digits]` | `null` | `null` |

## See also

* [IntegerChars](IntegerChars.md) - Remove all characters except `0-9`, `+`, `-`.

