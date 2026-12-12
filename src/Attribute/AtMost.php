<?php declare(strict_types=1);

namespace Jawira\Sanitizer\Attribute;

use Attribute;
use DateTimeInterface;
use Jawira\Sanitizer\Toolbox\Comparison;
use Override;
use function assert;
use function is_object;

/**
 * Value is at most equal to provided bound.
 *
 * Works with numbers, strings, and dates, see {@see Comparison::areComparable()}.
 *
 * @link https://jawira.github.io/sanitizer/Comparison/AtMost.html
 */
#[Attribute(Attribute::IS_REPEATABLE | Attribute::TARGET_PROPERTY)]
class AtMost implements CleanerInterface
{
  /**
   * @param int|float|string|DateTimeInterface $number Upper bound.
   */
  public function __construct(private int|float|string|DateTimeInterface $number = 0)
  {
  }

  /**
   * Value must be comparable to bound and greater than bound.
   */
  #[Override]
  public function precondition(mixed $value): bool
  {
    return Comparison::areComparable($value, $this->number) && $value > $this->number;
  }

  /**
   * Return bound when value is greater than bound, otherwise return value.
   *
   * Objects (dates) are cloned, so the bound is never shared.
   */
  #[Override]
  public function filter(mixed $value): mixed
  {
    assert(Comparison::areComparable($value, $this->number));

    if ($value > $this->number) {
      return is_object($this->number) ? clone $this->number : $this->number;
    }

    return $value;
  }
}
