# AtLeast

AtLeast - Value is at least equal to provided bound.

AtLeast works with numbers, strings, and dates. The value is only compared when
its type matches the bound, any other value is ignored:

| Bound type                  | Value type                  |
|-----------------------------|-----------------------------|
| `int`, `float`              | `int`, `float`              |
| `string`                    | `string`                    |
| `DateTimeInterface`         | `DateTimeInterface`         |

For example, a numeric bound ignores `null` and numeric strings like `"5"`.

## Basic usage

```php
use Jawira\Sanitizer\Attribute as Filter;

class Motorcycle {
  #[Filter\AtLeast(number: 2)]
  public int $wheels;
}
```

## Parameters

<dl>
<dt><em>int|float|string|DateTimeInterface</em> <code>number</code> (optional):</dt>
<dd>
The property value will be compared against this bound using the
<code><</code> operator, if value is <strong>less than</strong> the bound
then the bound will be used instead.<br>
Despite its name, this parameter also accepts strings and dates.<br>
Default value is <em>0</em>.
</dd>
</dl>

## Examples

Value must be positive or zero.

```php
use Jawira\Sanitizer\Attribute as Filter;

class Post {
  #[Filter\AtLeast]
  public int $likes;
}
```

```php
0 → 0
10 → 10
-5 → 0
```

Value must be greater or equal than _-273.15_.

```php
use Jawira\Sanitizer\Attribute as Filter;

class Chemical {
  #[Filter\AtLeast(number: -273.15)]
  public int|float $temperature;
}
```

```php
53  → 53
-100.50 → -100.50
-3000 → -273.15
```

Strings are compared byte by byte, therefore uppercase letters come before
lowercase letters. Numeric strings are compared as numbers.

```php
use Jawira\Sanitizer\Attribute as Filter;

class Exam {
  #[Filter\AtLeast('B')]
  public string $grade;
}
```

```php
"A" → "B"
"C" → "C"
"b" → "b"
```

Dates are set using `new` in the attribute.

```php
use Jawira\Sanitizer\Attribute as Filter;

class Booking {
  #[Filter\AtLeast(new DateTimeImmutable('2026-01-01'))]
  public DateTimeInterface $date;
}
```

```php
new DateTime('2025-06-01') → DateTimeImmutable('2026-01-01')
new DateTime('2026-03-15') → DateTime('2026-03-15')
```

## See also

[AtMost](AtMost.md) - Value is at most equal to provided bound.
