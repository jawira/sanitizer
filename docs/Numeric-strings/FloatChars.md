# FloatChars

FloatChars - Remove all characters except `0-9`, `+`, `-`, `.` and
optionally `,`, `e`, and `E`.

FloatChars only works with `string`, any other type is ignored.

FloatChars does not verify if a string is a well-formed float string, it only
verifies that all characters belong to a certain character set.<br>
Therefore, even if it's counterintuitive, FloatChars will leave the following
strings unmodified:

* "13"
* "-50.3"
* "+-456...789"

## Basic usage

```php
use Jawira\Sanitizer\Attribute as Filter;

class User {
  #[Filter\FloatChars]
  public string $height;
}
```

## Parameters

<dl>
<dt><em>bool</em> <code>allowThousand</code> (optional):</dt>
<dd>
Allow a thousand separator character <code>,</code>.<br>
Default value is <em>false</em>.
</dd>
<dt><em>bool</em> <code>allowScientific</code> (optional):</dt>
<dd>
Allow scientific notation characters <code>eE</code>.<br>
Default value is <em>false</em>.
</dd>
</dl>

## Examples

By default, only `0-9`, `+`, `-` and `.` characters are allowed. Use parameters
to also allow the thousand separator `,` or the scientific notation characters
`e` and `E`.

| Attribute                              | Input           | Output          |
|----------------------------------------|-----------------|-----------------|
| `#[FloatChars]`                        | `" +13.5 "`     | `"+13.5"`       |
| `#[FloatChars]`                        | `"437.50X"`     | `"437.50"`      |
| `#[FloatChars]`                        | `"45,452.3"`    | `"45452.3"`     |
| `#[FloatChars]`                        | `"15e6"`        | `"156"`         |
| `#[FloatChars]`                        | `"Foo Bar"`     | `""`            |
| `#[FloatChars]`                        | `"152"`         | `"152"`         |
| `#[FloatChars]`                        | `"-21"`         | `"-21"`         |
| `#[FloatChars]`                        | `"-654-.-546-"` | `"-654-.-546-"` |
| `#[FloatChars]`                        | `13.5`          | `13.5`          |
| `#[FloatChars(allowThousand: true)]`   | `"45,452.3"`    | `"45,452.3"`    |
| `#[FloatChars(allowThousand: true)]`   | `"-3,500.50"`   | `"-3,500.50"`   |
| `#[FloatChars(allowThousand: true)]`   | `"Foo Bar"`     | `""`            |
| `#[FloatChars(allowThousand: true)]`   | `"-654,.,546-"` | `"-654,.,546-"` |
| `#[FloatChars(allowScientific: true)]` | `"15e6"`        | `"15e6"`        |
| `#[FloatChars(allowScientific: true)]` | `"173E-5"`      | `"173E-5"`      |
| `#[FloatChars(allowScientific: true)]` | `"Foo 33 Bar"`  | `"33"`          |
| `#[FloatChars(allowScientific: true)]` | `"-+E123..."`   | `"-+E123..."`   |

## See also

* [IntegerChars](IntegerChars.md) - Remove all characters except `0-9`, `+`,
  `-`.
