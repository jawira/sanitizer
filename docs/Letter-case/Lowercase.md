# Lowercase

Lowercase - Make a _string_ lowercase.

Lowercase only works with `string`, any other type is ignored.

## Basic usage

```php
use Jawira\Sanitizer\Attribute as Filter;

class User {
  #[Filter\Lowercase]
  public string $username;
}
```

## Parameters

No parameters.

## Examples

Convert string to lowercase letters.

| Attribute      | Input        | Output       |
|----------------|--------------|--------------|
| `#[Lowercase]` | `"HELLO"`    | `"hello"`    |
| `#[Lowercase]` | `"Foo Bar"`  | `"foo bar"`  |
| `#[Lowercase]` | `"Γεια σας"` | `"γεια σας"` |
| `#[Lowercase]` | `"hello"`    | `"hello"`    |
| `#[Lowercase]` | `null`       | `null`       |

## See also

* [Title](Title.md) - Converts the first letter of each word to uppercase and
  leaves the others as lowercase.
* [Uppercase](Uppercase.md) - Make a _string_ uppercase.
