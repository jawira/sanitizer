# EmptyStringToNull

EmptyStringToNull - Set _null_ if value is empty _string_.

EmptyStringToNull only works with `string`, any other type is ignored.

## Basic usage

```php
use Jawira\Sanitizer\Attribute as Filter;

class Article {
  #[Filter\EmptyStringToNull]
  public ?string $category;
}
```

## Parameters

No parameters.

## Examples

Set _null_ if value is an empty string, any other value is left untouched.

| Attribute              | Input    | Output   |
|------------------------|----------|----------|
| `#[EmptyStringToNull]` | `""`     | `null`   |
| `#[EmptyStringToNull]` | `"John"` | `"John"` |
| `#[EmptyStringToNull]` | `" "`    | `" "`    |
| `#[EmptyStringToNull]` | `0`      | `0`      |
| `#[EmptyStringToNull]` | `null`   | `null`   |

## See also

* [Trim](../Strings/Trim.md) - Strip whitespace (or other characters) from the
  beginning and end of a _string_.
