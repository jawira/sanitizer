<?php declare(strict_types=1);

namespace Jawira\Sanitizer\Attribute;

use Attribute;
use DateTimeInterface;
use Jawira\Sanitizer\Exceptions\FilterException;
use Jawira\Sanitizer\Toolbox\Comparison;
use Override;

use function assert;
use function is_float;
use function is_nan;
use function is_object;

/**
 * Value is kept between provided bounds.
 *
 * Mimics the `clamp()` function introduced in PHP 8.6.
 *
 * Works with numbers, strings, and dates, see {@see Comparison::areComparable()}.
 *
 * @see https://jawira.github.io/sanitizer/Comparison/Clamp.html
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
#[Attribute(Attribute::IS_REPEATABLE | Attribute::TARGET_PROPERTY)]
class Clamp implements CleanerInterface
{
  /**
   * @param DateTimeInterface|float|int|string $min lower bound
   * @param DateTimeInterface|float|int|string $max upper bound
   *
   * @throws FilterException when bounds are NAN, of different kinds, or when `$min` is greater than `$max`
   */
  public function __construct(
    private DateTimeInterface|float|int|string $min,
    private DateTimeInterface|float|int|string $max,
  ) {
    (is_float($min) && is_nan($min)) and throw new FilterException('Clamp min cannot be NAN.');
    (is_float($max) && is_nan($max)) and throw new FilterException('Clamp max cannot be NAN.');
    Comparison::areComparable($max, $min) or throw new FilterException('Clamp min and max must be of the same kind.');
    $min <= $max or throw new FilterException('Clamp min must be less than or equal to max.');
  }

  /**
   * Value must be comparable to bounds and outside them.
   */
  #[Override]
  public function precondition(mixed $value): bool
  {
    return Comparison::areComparable($value, $this->min) && ($value < $this->min || $value > $this->max);
  }

  /**
   * Return min when value is less than min, max when value is greater than
   * max, otherwise return value.
   *
   * Objects (dates) are cloned, so bounds are never shared.
   */
  #[Override]
  public function filter(mixed $value): mixed
  {
    assert(Comparison::areComparable($value, $this->min));

    if ($value < $this->min) {
      return is_object($this->min) ? clone $this->min : $this->min;
    }

    if ($value > $this->max) {
      return is_object($this->max) ? clone $this->max : $this->max;
    }

    return $value;
  }
}
