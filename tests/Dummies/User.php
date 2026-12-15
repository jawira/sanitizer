<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\Dummies;

use Jawira\Sanitizer\Attribute as Filter;

/**
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
class User
{
  #[Filter\Trim]
  public string $name;

  #[Filter\Trim]
  public string $lastName;

  #[Filter\Ascii(onlyPrintable: true)]
  public string $phone;

  #[Filter\AtLeast(0)]
  public int $age;

  public string $email;

  public string $countryCode;
}
