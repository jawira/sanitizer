# Developer notes

This file explains the philosophy of the project. Read it before writing or
changing a filter.

## Objective of the project

The objective is to **clean data**: turning messy values in an object's
properties into clean values, hence the name _sanitizer_. For example,
`"  jOHN doe "` becomes `"John Doe"`, and `"+1 (555) 123-4567"` becomes
`"15551234567"`.

### The T of ETL

In ETL (Extract, Transform, Load) terms, this library only does the
**Transform** step, and more precisely the cleansing part of it: functions that
fix one field at a time, like Power Query's `Text.Trim` or Excel's `CLEAN`.

The library doesn't do the other steps:

- **No Extract:** it doesn't read data from files, APIs or databases. It works
  on objects you already have.
- **No Load:** it doesn't write data anywhere. It changes the object's
  properties in place.

Working with object properties also sets limits on what a transformation can
be:

- **One value at a time.** A filter only sees the value of one property. It
  can't look at other properties or other objects, so operations across rows,
  like _Fill Down_, _Remove Duplicates_, joins or group-by, don't belong here.
- **The type stays usable.** The result is put back into a typed property, so
  a filter shouldn't turn a value into something the property can't hold (for
  example splitting a string into an array).

### Where it is used

1. **Automated imports** (APIs, CSV files, database synchronization). Nobody
   is there to fix invalid values, and a single malformed value could stop the
   whole execution. This is the use case the library was created for.
2. **User input** (web forms), to fix harmless issues before validation, like
   trailing whitespace or letter case in an email, so users aren't bothered
   with errors for trivial mistakes.

### What it is not

Sanitization makes data _cleaner_, not _correct_. It complements validation
and database constraints, it doesn't replace them, and it isn't a security
mechanism (no protection against SQL injection or XSS). The recommended
workflow is to sanitize first, then validate.

### Consequences for filters

Every filter follows from this objective:

- It works on a single value.
- It is idempotent: sanitizing an already clean value changes nothing.
- It leaves values of types it doesn't handle untouched.
- It never rejects data (see [Filters and exceptions](#filters-and-exceptions)).

## Filters and exceptions

Filters are lenient: they clean data, they don't reject it, judging the data is
the validator's job. Filters still need to be strict about how they are
configured. These are two different kinds of input, and each has its own rule.

### 1. The value being sanitized: never throw

The value comes from outside (a form, an API, a CSV file) and can be anything.
When a filter receives a value it doesn't handle, it leaves the value
untouched:

- `precondition()` returns `false` for values the filter doesn't handle.
- `filter()` never throws because of the value.
- Values of unexpected types (`null`, arrays, objects, enums, `NAN`) pass
  through unchanged.

### 2. The attribute arguments: throw

Arguments such as `#[NullIf([])]`, `#[Clamp(min: 10, max: 0)]` or
`#[Pad(padString: '')]` are written by a developer. An invalid argument is a
bug in the code, not bad data. Ignoring it hides the bug, and the filter
silently does nothing forever, so fail early:

- Validate every argument in the constructor (see `Clamp` and `NullIf`).
- Throw `FilterException` with a message naming the filter and the argument,
  for example `Clamp min cannot be NAN.`
- Use PHP types first. A typed constructor already throws `TypeError` for
  wrong types; only check what the type system can't express (empty arrays,
  `NAN`, ranges, the content of arrays).
- Write the `@throws` tag in the constructor docblock and document the
  exception in the filter's docs page.

### The rule

> A filter may throw only because of its configuration, never because of the
> value.

The test: if the exception depends on the value being sanitized, it's wrong.
A check that only fails for some values lets a broken attribute pass the tests
and break in production on a specific input.

Attributes are only instantiated when `Sanitizer::sanitize()` runs, not when
the class is loaded. Because configuration errors don't depend on the value,
they happen on the first sanitize of that class, every time, so any test that
touches the object catches them.

### Prior art

The same split exists elsewhere:

- **Symfony Validator:** invalid data becomes violations, never exceptions. A
  badly configured constraint throws `ConstraintDefinitionException`.
- **PHP:** `clamp(5, 10, 0)` and `str_pad('x', 5, '')` throw `ValueError`.
  The problem isn't the value, it's that the call makes no sense.
