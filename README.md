![jawira/sanitizer](https://opengraph.githubassets.com/1/jawira/sanitizer)

# 😷 jawira/sanitizer

**Sanitize your objects with attributes.**

[![Latest Stable Version](http://poser.pugx.org/jawira/sanitizer/v)](https://packagist.org/packages/jawira/sanitizer)
[![Total Downloads](http://poser.pugx.org/jawira/sanitizer/downloads)](https://packagist.org/packages/jawira/sanitizer)
[![PHP Version Require](http://poser.pugx.org/jawira/sanitizer/require/php)](https://packagist.org/packages/jawira/sanitizer)
[![License](http://poser.pugx.org/jawira/sanitizer/license)](https://packagist.org/packages/jawira/sanitizer)

This library is useful in two cases:

1. **User input** (web forms), to fix harmless issues before validation, like
   trailing whitespace or letter case in an email. Users are not bothered with
   errors for trivial mistakes.
2. **Automated imports** (APIs, CSV files, database synchronization), where
   nobody is there to fix invalid values and a single malformed value could
   stop the whole execution. Sanitizers fix many of these values automatically,
   so the process keeps running.

## Usage

Add sanitizer attributes to your class:

```php
use Jawira\Sanitizer\Attribute as Filter;

class Customer {
    #[Filter\Trim]
    #[Filter\Title]
    public string $name;

    #[Filter\Trim]
    #[Filter\Lowercase]
    public string $email;

    #[Filter\Digits]
    public string $phone;

    #[Filter\AtLeast(0)]
    #[Filter\AtMost(120)]
    public int $age;

    #[Filter\Trim]
    #[Filter\EmptyStringToNull]
    public ?string $company;
}
```

Call `Sanitizer::sanitize` method to apply sanitizers:

```php
use Jawira\Sanitizer\Sanitizer;

$customer = new Customer();
$customer->name    = '  jOHN doe ';
$customer->email   = ' John.Doe@Example.COM ';
$customer->phone   = '+1 (555) 123-4567';
$customer->age     = 999;
$customer->company = '   ';

$sanitizer = new Sanitizer();
$sanitizer->sanitize($customer);

// $customer->name    → 'John Doe'
// $customer->email   → 'john.doe@example.com'
// $customer->phone   → '15551234567'
// $customer->age     → 120
// $customer->company → null
```

Interface `SanitizerInterface` is also available.

## Documentation

<https://jawira.github.io/sanitizer/>

## Install

```console
composer require jawira/sanitizer
```

## Security

> [!WARNING]
> Sanitization is not a replacement for a proper data validation mechanism and
> database constraints.

## License

This library is licensed under the [MIT license](LICENSE.md).

***

## Packages from jawira

<dl>

<dt>
  <a href="https://packagist.org/packages/jawira/doctrine-diagram-bundle">jawira/doctrine-diagram-bundle
  <img alt="GitHub stars" src="https://badgen.net/github/stars/jawira/doctrine-diagram-bundle?icon=github"/></a>
</dt>
<dd>Symfony Bundle to generate database diagrams.</dd>

<dt>
  <a href="https://packagist.org/packages/jawira/case-converter">jawira/case-converter
  <img alt="GitHub stars" src="https://badgen.net/github/stars/jawira/case-converter?icon=github"/></a>
</dt>
<dd>Convert strings between 13 naming conventions: Snake case, Camel case,
  Pascal case, Kebab case, Ada case, Train case, Cobol case, Macro case,
  Upper case, Lower case, Sentence case, Title case and Dot notation.
</dd>

<dt>
  <a href="https://packagist.org/packages/jawira/emoji-catalog">jawira/emoji-catalog
  <img alt="GitHub stars" src="https://badgen.net/github/stars/jawira/emoji-catalog?icon=github"/></a>
</dt>
<dd>Get access to +3000 emojis as class constants.</dd>

<dt><a href="https://packagist.org/packages/jawira/">more...</a></dt>
</dl>
