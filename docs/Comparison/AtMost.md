# AtMost

AtMost - Value is at most equal to provided bound.

AtMost works with numbers, strings, and dates. The value is only compared when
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

class Exam {
  #[Filter\AtMost(number: 100)]
  public int $grade;
}
```

## Parameters

<dl>
<dt><em>int|float|string|DateTimeInterface</em> <code>number</code> (optional):</dt>
<dd>
The property value will be compared against this bound using the
<code>></code> operator, if value is <strong>greater than</strong> the bound
then the bound will be used instead.<br>
Despite its name, this parameter also accepts strings and dates.<br>
Default value is <em>0</em>.
</dd>
</dl>

## Examples

Value must be negative or zero.

```php
use Jawira\Sanitizer\Attribute as Filter;

class Submarine {
  #[Filter\AtMost]
  public int|float $depth;
}
```

```php
50 → 0
36 → 0
10 → 0
-5 → -5
-500.45 → -500.45
```

Value cannot be greater than 20.

```php
use Jawira\Sanitizer\Attribute as Filter;

class Building {
  #[Filter\AtMost(number: 20)]
  public int $levels;
}
```

```php
50 → 20
36 → 20
10 → 10
0 → 0
-2 → -2
```

Strings are compared byte by byte, therefore uppercase letters come before
lowercase letters. Numeric strings are compared as numbers.

```php
use Jawira\Sanitizer\Attribute as Filter;

class Exam {
  #[Filter\AtMost('D')]
  public string $grade;
}
```

```php
"F" → "D"
"C" → "C"
"a" → "D"
```

Dates are set using `new` in the attribute.

```php
use Jawira\Sanitizer\Attribute as Filter;

class Booking {
  #[Filter\AtMost(new DateTimeImmutable('2026-12-31'))]
  public DateTimeInterface $date;
}
```

```php
new DateTime('2027-03-03') → DateTimeImmutable('2026-12-31')
new DateTime('2026-03-15') → DateTime('2026-03-15')
```

## See also

[AtLeast](AtLeast.md) - Value is at least equal to provided bound.
