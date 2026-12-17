# ToString

ToString - Cast value to _string_.

ToString only works with `null`, `bool`, `int`, `float`, and `Stringable`
objects, any other type is ignored.

## Basic usage

```php
use Jawira\Sanitizer\Attribute as Filter;

class User {
  #[Filter\ToString]
  public null|string $phone;
}
```

## Parameters

No parameters.

## Examples

Objects implementing `Stringable` are cast using their `__toString()` method,
for example:

```php
class Customer implements Stringable {
  public function __construct(private string $name) {}
  public function __toString(): string { return $this->name; }
}
```

| Attribute     | Input                 | Output           |
|---------------|-----------------------|------------------|
| `#[ToString]` | `null`                | `""`             |
| `#[ToString]` | `true`                | `"1"`            |
| `#[ToString]` | `false`               | `""`             |
| `#[ToString]` | `456`                 | `"456"`          |
| `#[ToString]` | `3.14`                | `"3.14"`         |
| `#[ToString]` | `new Customer('Bob')` | `"Bob"`          |
| `#[ToString]` | `"foo"`               | `"foo"`          |
| `#[ToString]` | `['foo', 'bar']`      | `['foo', 'bar']` |

## See also

* [ToInt](ToInt.md) - Cast value to _integer_.
