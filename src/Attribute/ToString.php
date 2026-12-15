<?php declare(strict_types=1);

namespace Jawira\Sanitizer\Attribute;

use Attribute;
use Override;
use Stringable;

use function assert;
use function is_null;
use function is_scalar;
use function is_string;
use function strval;

/**
 * @see https://jawira.github.io/sanitizer/Cast/ToString.html
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
#[Attribute(Attribute::IS_REPEATABLE | Attribute::TARGET_PROPERTY)]
class ToString implements CleanerInterface
{
  #[Override]
  public function precondition(mixed $value): bool
  {
    if (is_string($value)) {
      return false;
    }

    return is_null($value) || is_scalar($value) || ($value instanceof Stringable);
  }

  #[Override]
  public function filter(mixed $value): string
  {
    assert(is_null($value) || is_scalar($value) || ($value instanceof Stringable));

    return strval($value);
  }
}
