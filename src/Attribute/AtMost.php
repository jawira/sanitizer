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
 * @see https://jawira.github.io/sanitizer/Comparison/AtMost.html
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
#[Attribute(Attribute::IS_REPEATABLE | Attribute::TARGET_PROPERTY)]
class AtMost implements CleanerInterface
{
  /**
   * @param DateTimeInterface|float|int|string $number upper bound
   */
  public function __construct(private DateTimeInterface|float|int|string $number = 0) {}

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
