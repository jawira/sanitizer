# StripTags

StripTags - Strip HTML and PHP tags from a _string_.

StripTags only works with `string`, any other type is ignored.

## Basic usage

```php
use Jawira\Sanitizer\Attribute as Filter;

class Article {
  #[Filter\StripTags]
  public string $content;
}
```

## Parameters

<dl>
<dt><em>array</em> <code>allowedTags</code> (optional):</dt>
<dd>
Array of allowed tags.<br>
Default value is empty array.
</dd>
</dl>

## Examples

Strip all HTML tags, except those listed in `allowedTags`.

| Attribute                                | Input                                  | Output                |
|------------------------------------------|----------------------------------------|-----------------------|
| `#[StripTags]`                           | `"Foo<br>Bar"`                         | `"FooBar"`            |
| `#[StripTags]`                           | `"<p>Hello <strong>John</strong></p>"` | `"Hello John"`        |
| `#[StripTags]`                           | `"Foo<!-- comment -->Bar"`             | `"FooBar"`            |
| `#[StripTags]`                           | `"Hello John"`                         | `"Hello John"`        |
| `#[StripTags]`                           | `null`                                 | `null`                |
| `#[StripTags(allowedTags: ['br', 'p'])]` | `"Foo<br>Bar"`                         | `"Foo<br>Bar"`        |
| `#[StripTags(allowedTags: ['br', 'p'])]` | `"<p>Hello <strong>John</strong></p>"` | `"<p>Hello John</p>"` |

## See also

* [Replace](Replace.md) - Replace all occurrences of the search _string_ with
  the replacement _string_.
