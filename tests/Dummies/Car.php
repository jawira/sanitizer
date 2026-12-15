<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\Dummies;

use Jawira\Sanitizer\Attribute as Filter;

/**
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
class Car
{
  #[Filter\Trim]
  public string $constructor;

  #[Filter\Digits]
  public string $year;

  #[Filter\Absolute]
  public float $speed;

  #[Filter\AtLeast(0)]
  #[Filter\AtMost(130)]
  public float $odometer;
}
