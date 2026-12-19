**jawira/sanitizer** cleans the properties of your objects using PHP
attributes.

Data coming from users, forms, APIs, or CSV files is often messy: extra
whitespace, inconsistent letter case, stray characters, out-of-range numbers...
Instead of cleaning each value by hand, declare how each property should be
cleaned, and let the sanitizer do the work.

## Install

```console
composer require jawira/sanitizer
```

## When to use it

This library is especially useful when data comes from **non-human sources**,
where there is nobody to ask to fix the input:

* Synchronization between databases or systems.
* Third-party APIs and webhooks.
* CSV, XML, or spreadsheet imports.
* Migrations from legacy databases.

It was originally created to synchronize databases through an API, in an
automated task. Since nobody was there to fix invalid values, a single
malformed value could stop the whole execution. With sanitizers, many of these
values are fixed automatically, so the process keeps running.

When data comes from a **human**, for example through a web form, it is
usually better to show a validation error, so the user can fix the value
themselves. Sanitizers can still be used to fix harmless issues, like trimming
whitespace.

## Usage

Add sanitizer attributes to your class:

```php
use Jawira\Sanitizer\Attribute as Filter;

class User {
    #[Filter\Trim]
    #[Filter\Title]
    public string $name;
}
```

Call `Sanitizer::sanitize` method to apply sanitizers on object:

```php
use Jawira\Sanitizer\Sanitizer;

// Setting value
$user = new User();
$user->name = ' BOB ';

// Cleaning object's properties
$sanitizer = new Sanitizer();
$sanitizer->sanitize($user);

echo $user->name; // 'Bob'
```

## How it works

* **All properties are sanitized**, whatever their visibility: `public`,
  `protected`, and `private`.
* **Sanitizers are applied from top to bottom**, the output of one sanitizer is
  the input of the next one (see example below).
* **Values of the wrong type are left untouched.** Each sanitizer only works
  with some types, for example [Trim](Strings/Trim.md) only works with _string_:
  when applied to an _int_ or to _null_ it silently does nothing.
  This makes sanitizers safe to use on nullable or union-typed properties.
* **Uninitialized properties are skipped.**
* **Readonly properties are not supported**, sanitizing an initialized readonly
  property throws an `Error`.

Sanitizers order matters, in this example "a" becomes "b", then "b" becomes
"c":

```php
use Jawira\Sanitizer\Attribute as Filter;

class Example {
    #[Filter\Replace('a', 'b')]
    #[Filter\Replace('b', 'c')]
    public string $letter;
}
```

| Attribute                                   | Input  | Output |
|---------------------------------------------|--------|--------|
| `#[Replace('a', 'b')] #[Replace('b', 'c')]` | `"a"`  | `"c"`  |
| `#[Replace('a', 'b')] #[Replace('b', 'c')]` | `"b"`  | `"c"`  |
| `#[Replace('a', 'b')] #[Replace('b', 'c')]` | `"z"`  | `"z"`  |
| `#[Replace('a', 'b')] #[Replace('b', 'c')]` | `null` | `null` |

## Sanitizers are idempotent

Every sanitizer **must be idempotent**: applying it once or many times gives
the same result. In other words, sanitizing a value that has already been
sanitized never changes it again.

For example, [Trim](Strings/Trim.md) turns `" Bob "` into `"Bob"`, and
trimming `"Bob"` again still gives `"Bob"`:

| Attribute | Input     | Output  |
|-----------|-----------|---------|
| `#[Trim]` | `" Bob "` | `"Bob"` |
| `#[Trim]` | `"Bob"`   | `"Bob"` |

This makes sanitization safe to repeat: you can call `Sanitizer::sanitize` on
an object that was already cleaned, re-run an interrupted import, or sanitize
the same data at different layers of your application, without corrupting
values.

The same applies to a whole object, for example with the following class:

```php
use Jawira\Sanitizer\Attribute as Filter;

class Customer {
    #[Filter\Trim]
    #[Filter\Title]
    public string $name;

    #[Filter\Digits]
    public string $phone;

    #[Filter\AtLeast(0)]
    #[Filter\AtMost(120)]
    public int $age;
}
```

Sanitizing the object a second time leaves every value untouched:

| Property | Original value        | 1st sanitization | 2nd sanitization |
|----------|-----------------------|------------------|------------------|
| `name`   | `"  jOHN doe "`       | `"John Doe"`     | `"John Doe"`     |
| `phone`  | `"+1 (555) 123-4567"` | `"15551234567"`  | `"15551234567"`  |
| `age`    | `999`                 | `120`            | `120`            |

```php
$sanitizer->sanitize($customer); // Values are cleaned
$sanitizer->sanitize($customer); // Nothing changes
```

!!! note

    [Replace](Strings/Replace.md) is idempotent only if the replacement string
    does not contain the search string. For example `Replace('a', 'aa')` turns
    `"a"` into `"aa"`, then into `"aaaa"`... Avoid this kind of configuration.

If you write your own sanitizer by implementing `CleanerInterface`, make sure it
is idempotent too.

## Sanitization vs validation

Sanitization and validation are complementary, not interchangeable:

|                    | Sanitization                                      | Validation                            |
|--------------------|---------------------------------------------------|---------------------------------------|
| Goal               | Fix the data.                                     | Check the data.                       |
| Changes the value? | Yes.                                              | No.                                   |
| Invalid input      | Is transformed into a valid shape.                | Is rejected with an error message.    |
| Example            | `" Bob@Example.COM "` becomes `"bob@example.com"` | Is `"bob@example.com"` a valid email? |

A sanitizer never tells you that something is wrong, it just cleans the value
as much as it can. For example, [Digits](Numeric-strings/Digits.md) turns
`"Hello"` into an empty string `""`, which may still be invalid for your
application.

!!! warning

    Sanitization is not a replacement for a proper data validation mechanism
    and database constraints.

Sanitizers make data _cleaner_, not _correct_: a trimmed and lowercased string
is not necessarily a valid email address, and a number forced between 0 and
100 may still be the wrong number. Always keep:

* **Validation**, to reject values that cannot be fixed.
* **Database constraints**, as the last line of defense (`NOT NULL`, `UNIQUE`,
  foreign keys...).

Sanitizers are also not a security mechanism: they do not replace prepared
statements against SQL injection, nor output escaping against XSS.

The recommended workflow is to **sanitize first, then validate**. This way
users are not bothered with errors for trivial issues like a trailing space,
and the validator checks the final, cleaned value.

Sanitizer attributes can be mixed with attributes from other libraries, for
example
with [Symfony Validator](https://symfony.com/doc/current/validation.html)
constraints:

```php
use Jawira\Sanitizer\Attribute as Filter;
use Symfony\Component\Validator\Constraints as Assert;

class User {
    #[Filter\Trim]
    #[Filter\Lowercase]
    #[Assert\NotBlank]
    #[Assert\Email]
    public string $email;
}
```

```php
$sanitizer->sanitize($user);              // 1. Clean
$violations = $validator->validate($user); // 2. Check
```

## Interface

`Sanitizer` implements `SanitizerInterface`. Type-hint the interface rather than
the class: frameworks with dependency injection, like Symfony, can then inject
the sanitizer automatically, and it is easy to replace with a mock in tests.

```php
use Jawira\Sanitizer\SanitizerInterface;

class UserImporter {
    public function __construct(private SanitizerInterface $sanitizer) {}
}
```

In Symfony, classes from `vendor/` are not registered automatically, so register
the service and its alias in `config/services.yaml` (see
[Explicitly configuring services](https://symfony.com/doc/current/service_container.html#explicitly-configuring-services-and-arguments)
and
[Working with interfaces](https://symfony.com/doc/current/service_container/autowiring.html#working-with-interfaces)):

```yaml
services:
    Jawira\Sanitizer\Sanitizer: ~
    Jawira\Sanitizer\SanitizerInterface: '@Jawira\Sanitizer\Sanitizer'
```

## List of available sanitizers

### Cast sanitizers

| Sanitizer                                      | Works with                                      | Description                                                     |
|------------------------------------------------|-------------------------------------------------|-----------------------------------------------------------------|
| [EmptyStringToNull](Cast/EmptyStringToNull.md) | _string_                                        | Deprecated, use NullIf.                                         |
| [NullIf](Cast/NullIf.md)                       | _string_, _int_, _float_, _bool_                | Set _null_ if value is identical to one of the provided values. |
| [ToInt](Cast/ToInt.md)                         | _null_, _bool_, _float_,<br>_string_, _array_   | Cast value to _integer_.                                        |
| [ToString](Cast/ToString.md)                   | _null_, _bool_, _int_,<br>_float_, _Stringable_ | Cast value to _string_.                                         |

### Comparison sanitizers

| Sanitizer                        | Works with                                    | Description                                |
|----------------------------------|-----------------------------------------------|--------------------------------------------|
| [AtLeast](Comparison/AtLeast.md) | _int_, _float_, _string_, _DateTimeInterface_ | Value is at least equal to provided bound. |
| [AtMost](Comparison/AtMost.md)   | _int_, _float_, _string_, _DateTimeInterface_ | Value is at most equal to provided bound.  |
| [Clamp](Comparison/Clamp.md)     | _int_, _float_, _string_, _DateTimeInterface_ | Value is kept between provided bounds.     |

### Letter case sanitizers

| Sanitizer                             | Works with | Description                                                                             |
|---------------------------------------|------------|-----------------------------------------------------------------------------------------|
| [Lowercase](Letter-case/Lowercase.md) | _string_   | Make a _string_ lowercase.                                                              |
| [Title](Letter-case/Title.md)         | _string_   | Converts the first letter of each word to uppercase and leaves the others as lowercase. |
| [Uppercase](Letter-case/Uppercase.md) | _string_   | Make a _string_ uppercase.                                                              |

### Numbers sanitizers

| Sanitizer                       | Works with     | Description     |
|---------------------------------|----------------|-----------------|
| [Absolute](Numbers/Absolute.md) | _int_, _float_ | Absolute value. |

### Numeric strings sanitizers

| Sanitizer                                       | Works with | Description                                                                         |
|-------------------------------------------------|------------|-------------------------------------------------------------------------------------|
| [Digits](Numeric-strings/Digits.md)             | _string_   | Remove all characters except digits.                                                |
| [FloatChars](Numeric-strings/FloatChars.md)     | _string_   | Remove all characters except `0-9`, `+`, `-`, `.` and optionally `,`, `e`, and `E`. |
| [IntegerChars](Numeric-strings/IntegerChars.md) | _string_   | Remove all characters except `0-9`, `+`, `-`.                                       |

### Strings sanitizers

| Sanitizer                         | Works with | Description                                                                      |
|-----------------------------------|------------|----------------------------------------------------------------------------------|
| [Ascii](Strings/Ascii.md)         | _string_   | Remove all characters except ascii characters.                                   |
| [MaxLength](Strings/MaxLength.md) | _string_   | Limit string length.                                                             |
| [Pad](Strings/Pad.md)             | _string_   | Pad a _string_ to a certain length with another _string_.                        |
| [Replace](Strings/Replace.md)     | _string_   | Replace all occurrences of the search _string_ with the replacement _string_.    |
| [StripTags](Strings/StripTags.md) | _string_   | Strip HTML and PHP tags from a _string_.                                         |
| [Trim](Strings/Trim.md)           | _string_   | Strip whitespace (or other characters) from the beginning and end of a _string_. |
