# Clamp

Clamp - Value is kept between provided bounds.

Clamp is heavily inspired by the
[`clamp()`](https://www.php.net/manual/en/function.clamp.php) function
introduced in PHP 8.6, but it also works with older PHP versions.

Clamp works with numbers, strings, and dates. The value is only compared when
its type matches the bounds, any other value is ignored:

| Bounds type         | Value type          |
|---------------------|---------------------|
| `int`, `float`      | `int`, `float`      |
| `string`            | `string`            |
| `DateTimeInterface` | `DateTimeInterface` |

!!! note "Numeric strings are not numbers"

    When the bounds are `int` or `float`, only `int` and `float` values are
    compared. Numeric strings like `"5"`, as well as `null`, are left
    untouched, even if PHP is able to compare them with a number. This way
    Clamp never changes the type of a value: clamping `"50"` with
    `Clamp(0, 10)` would return the `int` `10`.

    To clamp numeric strings, cast them first with [ToInt](../Cast/ToInt.md):

    ```php
    #[Filter\ToInt]
    #[Filter\Clamp(min: 0, max: 10)]
    public int|string $level;
    ```

## Basic usage

```php
use Jawira\Sanitizer\Attribute as Filter;

class Customer {
  #[Filter\Clamp(min: 0, max: 120)]
  public int $age;
}
```

## Parameters

<dl>
<dt><em>int|float|string|DateTimeInterface</em> <code>min</code>:</dt>
<dd>
Lower bound, if value is <strong>less than</strong> <code>min</code> then
<code>min</code> will be used instead.
</dd>
<dt><em>int|float|string|DateTimeInterface</em> <code>max</code>:</dt>
<dd>
Upper bound, if value is <strong>greater than</strong> <code>max</code> then
<code>max</code> will be used instead.<br>
<code>max</code> must be of the same kind as <code>min</code>, and greater or
equal than <code>min</code>.
</dd>
</dl>

!!! warning

    Like PHP's `clamp()`, invalid bounds throw an exception: when `min` is
    greater than `max`, when a bound is `NAN`, or when `min` and `max` are not
    of the same kind (e.g. an `int` and a `string`). A `FilterException` is
    thrown when the sanitizer is applied.

## Examples

Values outside the bounds are replaced by the nearest bound, any other value is
left untouched.

* Strings are compared byte by byte, therefore uppercase letters come before
  lowercase letters. Numeric strings are compared as numbers.
* Dates are set using `new` in the attribute.

| Attribute                                                                            | Input                        | Output                                |
|--------------------------------------------------------------------------------------|------------------------------|---------------------------------------|
| `#[Clamp(min: 0, max: 100)]`                                                         | `-5`                         | `0`                                   |
| `#[Clamp(min: 0, max: 100)]`                                                         | `150`                        | `100`                                 |
| `#[Clamp(min: 0, max: 100)]`                                                         | `0`                          | `0`                                   |
| `#[Clamp(min: 0, max: 100)]`                                                         | `42.5`                       | `42.5`                                |
| `#[Clamp(min: 0, max: 100)]`                                                         | `100`                        | `100`                                 |
| `#[Clamp(min: 0, max: 100)]`                                                         | `"150"`                      | `"150"`                               |
| `#[Clamp(min: 0, max: 100)]`                                                         | `null`                       | `null`                                |
| `#[Clamp(min: -273.15, max: 1000)]`                                                  | `-3000`                      | `-273.15`                             |
| `#[Clamp(min: -273.15, max: 1000)]`                                                  | `53`                         | `53`                                  |
| `#[Clamp(min: -273.15, max: 1000)]`                                                  | `5000`                       | `1000`                                |
| `#[Clamp('A', 'D')]`                                                                 | `"A"`                        | `"A"`                                 |
| `#[Clamp('A', 'D')]`                                                                 | `"C"`                        | `"C"`                                 |
| `#[Clamp('A', 'D')]`                                                                 | `"F"`                        | `"D"`                                 |
| `#[Clamp('A', 'D')]`                                                                 | `"a"`                        | `"D"`                                 |
| `#[Clamp(new DateTimeImmutable('2026-01-01'), new DateTimeImmutable('2026-12-31'))]` | `new DateTime('2025-06-01')` | `new DateTimeImmutable('2026-01-01')` |
| `#[Clamp(new DateTimeImmutable('2026-01-01'), new DateTimeImmutable('2026-12-31'))]` | `new DateTime('2026-03-15')` | `new DateTime('2026-03-15')`          |
| `#[Clamp(new DateTimeImmutable('2026-01-01'), new DateTimeImmutable('2026-12-31'))]` | `new DateTime('2027-03-03')` | `new DateTimeImmutable('2026-12-31')` |

## See also

* [AtLeast](AtLeast.md) - Value is at least equal to provided bound.
* [AtMost](AtMost.md) - Value is at most equal to provided bound.
