# IntegerChars

IntegerChars - Remove all characters except `0-9`, `+`, `-`.

IntegerChars does not verify if a string is a well-formed integer string, it
only verifies that all characters belong to a certain character set.<br>
Therefore, even if it's counterintuitive, IntegerChars will leave the following
strings unmodified:

* "13"
* "-50"
* "+-8+-9"

IntegerChars only works with `string`, any other type is ignored.

## Basic usage

```php
use Jawira\Sanitizer\Attribute as Filter;

class User {
  #[Filter\IntegerChars]
  public string $age;
}
```

## Parameters

No parameters.

## Examples

Only allow `0-9`, `+`, `-` characters.

| Attribute         | Input       | Output    |
|-------------------|-------------|-----------|
| `#[IntegerChars]` | `"13 year"` | `"13"`    |
| `#[IntegerChars]` | `"+51 yo"`  | `"+51"`   |
| `#[IntegerChars]` | `"--7--"`   | `"--7--"` |
| `#[IntegerChars]` | `13`        | `13`      |
| `#[IntegerChars]` | `null`      | `null`    |

## See also

* [FloatChars](FloatChars.md) - Remove all characters except `0-9`, `+`, `-`,
  `.`
  and optionally `,`, `e`, and `E`.
* [Digits](Digits.md) - Remove all characters except digits.
