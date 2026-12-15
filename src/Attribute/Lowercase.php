<?php declare(strict_types=1);

namespace Jawira\Sanitizer\Attribute;

use Attribute;
use Override;

use function assert;
use function is_string;
use function mb_strtolower;

/**
 * @see https://jawira.github.io/sanitizer/Letter-case/Lowercase.html
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
#[Attribute(Attribute::IS_REPEATABLE | Attribute::TARGET_PROPERTY)]
class Lowercase implements CleanerInterface
{
  /**
   * `mb_strtolower` function only accepts strings.
   */
  #[Override]
  public function precondition(mixed $value): bool
  {
    return is_string($value);
  }

  /**
   * Apply `mb_strtolower function.
   */
  #[Override]
  public function filter(mixed $value): string
  {
    assert(is_string($value));

    return mb_strtolower($value);
  }
}
