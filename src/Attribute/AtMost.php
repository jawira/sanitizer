<?php declare(strict_types=1);

namespace Jawira\Sanitizer\Attribute;

use Attribute;
use Override;
use function assert;
use function is_float;
use function is_int;
use function min;

/**
 * @link https://jawira.github.io/sanitizer/Numbers/AtMost.html
 */
#[Attribute(Attribute::IS_REPEATABLE | Attribute::TARGET_PROPERTY)]
class AtMost implements CleanerInterface
{
  public function __construct(private int|float $number = 0)
  {
  }

  #[Override]
  public function precondition(mixed $value): bool
  {
    if (!is_int($value) && !is_float($value)) {
      return false;
    }

    return $this->number < $value;
  }

  #[Override]
  public function filter(mixed $value): int|float
  {
    assert(is_int($value) || is_float($value));

    return min($this->number, $value);
  }
}
