# AtLeast

AtLeast - Value is at least equal to provided bound.

AtLeast works with numbers, strings, and dates. The value is only compared when
its type matches the bound, any other value is ignored:

| Bound type          | Value type          |
|---------------------|---------------------|
| `int`, `float`      | `int`, `float`      |
| `string`            | `string`            |
| `DateTimeInterface` | `DateTimeInterface` |

!!! note "Numeric strings are not numbers"

    When the bound is `int` or `float`, only `int` and `float` values are
    compared. Numeric strings like `"5"`, as well as `null`, are left
    untouched, even if PHP is able to compare them with a number. This way
    AtLeast never changes the type of a value: applying `AtLeast(10)` to `"5"`
    would return the `int` `10`.

    To sanitize numeric strings, cast them first with [ToInt](../Cast/ToInt.md):

    ```php
    #[Filter\ToInt]
    #[Filter\AtLeast(number: 10)]
    public int|string $level;
    ```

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
<dt><em>int|float|string|DateTimeInterface</em>
<code>number</code> (optional):</dt>
<dd>
The property value will be compared against this bound using the
<code><</code> operator, if value is <strong>less than</strong> the bound
then the bound will be used instead.<br>
Despite its name, this parameter also accepts strings and dates.<br>
Default value is <em>0</em>.
</dd>
</dl>

## Examples

Without parameters, the number must be positive or zero.

* Strings are compared byte by byte, therefore uppercase letters come before
  lowercase letters. Numeric strings are compared as numbers.
* Dates are set using `new` in the attribute.

| Attribute                                         | Input                        | Output                                |
|---------------------------------------------------|------------------------------|---------------------------------------|
| `#[AtLeast]`                                      | `-5`                         | `0`                                   |
| `#[AtLeast]`                                      | `0`                          | `0`                                   |
| `#[AtLeast]`                                      | `10`                         | `10`                                  |
| `#[AtLeast]`                                      | `"-5"`                       | `"-5"`                                |
| `#[AtLeast]`                                      | `null`                       | `null`                                |
| `#[AtLeast(number: -273.15)]`                     | `-3000`                      | `-273.15`                             |
| `#[AtLeast(number: -273.15)]`                     | `-100.50`                    | `-100.50`                             |
| `#[AtLeast(number: -273.15)]`                     | `53`                         | `53`                                  |
| `#[AtLeast('B')]`                                 | `"A"`                        | `"B"`                                 |
| `#[AtLeast('B')]`                                 | `"C"`                        | `"C"`                                 |
| `#[AtLeast('B')]`                                 | `"b"`                        | `"b"`                                 |
| `#[AtLeast(new DateTimeImmutable('2026-01-01'))]` | `new DateTime('2025-06-01')` | `new DateTimeImmutable('2026-01-01')` |
| `#[AtLeast(new DateTimeImmutable('2026-01-01'))]` | `new DateTime('2026-03-15')` | `new DateTime('2026-03-15')`          |

## See also

* [AtMost](AtMost.md) - Value is at most equal to provided bound.
* [Clamp](Clamp.md) - Value is kept between provided bounds.
