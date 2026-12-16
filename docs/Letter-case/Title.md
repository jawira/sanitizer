# Title

Title - Converts the first letter of each word to uppercase and leaves the
others as lowercase.

Title only works with `string`, any other type is ignored.

## Basic usage

```php
use Jawira\Sanitizer\Attribute as Filter;

class Article {
  #[Filter\Title]
  public string $title;
}
```

## Parameters

No parameters.

## Examples

Set value in title case, whitespace is preserved.

| Attribute  | Input             | Output            |
|------------|-------------------|-------------------|
| `#[Title]` | `"déjà vu"`       | `"Déjà Vu"`       |
| `#[Title]` | `"prêt-à-porter"` | `"Prêt-À-Porter"` |
| `#[Title]` | `"foo\tbar\nbaz"` | `"Foo\tBar\nBaz"` |
| `#[Title]` | `"Déjà Vu"`       | `"Déjà Vu"`       |
| `#[Title]` | `null`            | `null`            |

## See also

* [Lowercase](Lowercase.md) - Make a _string_ lowercase.
* [Uppercase](Uppercase.md) - Make a _string_ uppercase.
