<?php declare(strict_types=1);

namespace Jawira\Sanitizer\Attribute;

use Attribute;
use Override;

use function assert;
use function filter_var;
use function is_string;

use const FILTER_SANITIZE_NUMBER_INT;

/**
 * @see https://jawira.github.io/sanitizer/Numeric-strings/IntegerChars.html
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
#[Attribute(Attribute::IS_REPEATABLE | Attribute::TARGET_PROPERTY)]
class IntegerChars implements CleanerInterface
{
  #[Override]
  public function precondition(mixed $value): bool
  {
    return is_string($value);
  }

  #[Override]
  public function filter(mixed $value): string
  {
    assert(is_string($value));
    $result = filter_var($value, FILTER_SANITIZE_NUMBER_INT);

    return $result;
  }
}
