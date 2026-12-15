<?php declare(strict_types=1);

namespace Jawira\Sanitizer\Attribute;

use Attribute;
use Override;

use function abs;
use function assert;
use function is_float;
use function is_int;

/**
 * Absolute value.
 *
 * @see https://jawira.github.io/sanitizer/Numbers/Absolute.html
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
#[Attribute(Attribute::IS_REPEATABLE | Attribute::TARGET_PROPERTY)]
class Absolute implements CleanerInterface
{
  #[Override]
  public function precondition(mixed $value): bool
  {
    return is_int($value) || is_float($value);
  }

  #[Override]
  public function filter(mixed $value): float|int
  {
    assert(is_int($value) || is_float($value));

    return abs($value);
  }
}
