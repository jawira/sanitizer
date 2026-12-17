# Uppercase

Uppercase - Make a _string_ uppercase.

Uppercase only works with `string`, any other type is ignored.

## Basic usage

```php
use Jawira\Sanitizer\Attribute as Filter;

class User {
  #[Filter\Uppercase]
  public string $initials;
}
```

## Parameters

No parameters.

## Examples

Convert string to uppercase letters.

| Attribute      | Input             | Output            |
|----------------|-------------------|-------------------|
| `#[Uppercase]` | `"foo"`           | `"FOO"`           |
| `#[Uppercase]` | `"Bar Baz"`       | `"BAR BAZ"`       |
| `#[Uppercase]` | `"prêt-à-porter"` | `"PRÊT-À-PORTER"` |
| `#[Uppercase]` | `"FOO"`           | `"FOO"`           |
| `#[Uppercase]` | `null`            | `null`            |

## See also

* [Lowercase](Lowercase.md) - Make a _string_ lowercase.
* [Title](Title.md) - Converts the first letter of each word to uppercase and
  leaves the others as lowercase.
