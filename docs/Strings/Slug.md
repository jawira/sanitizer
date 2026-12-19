# Slug

Slug - Converts text into a lowercase, URL friendly format.

1. Any script (Cyrillic, Chinese, Japanese, Korean, etc.) is transliterated to
   Latin, then to ASCII (`é` → `e`, `Æ` → `AE`, `ß` → `ss`).
2. Text is converted to lowercase.
3. Every sequence of characters other than `a-z` and `0-9` is replaced by a
   single hyphen `-`.
4. Leading and trailing hyphens are removed.

Slug only works with `string`, any other type is ignored.

This function is multibyte safe and requires the `intl` extension.

## Basic usage

```php
use Jawira\Sanitizer\Attribute as Filter;

class Product {
  #[Filter\Slug]
  public string $code;
}
```

## Parameters

No parameters.

## Examples

Create a slug from a blog post title:

```php
use Jawira\Sanitizer\Attribute as Filter;

class BlogPost {
  #[Filter\Slug]
  public string $slug;
}
```

```php
"Moño Fácil 123"     → "mono-facil-123"
"Hello, World!"      → "hello-world"
"  Crème Brûlée  "   → "creme-brulee"
"User: John_Doe"     → "user-john-doe"
"Привет мир"         → "privet-mir"
"はい"               → "hai"
"Happy Halloween 🎃" → "happy-halloween"
"!!!"                → ""
```

## See also

- [Ascii](Ascii.md) - Remove all characters except ascii characters.
- [Trim](Trim.md) - Strip whitespace (or other characters) from the beginning
  and end of a string.
