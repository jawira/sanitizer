<?php declare(strict_types=1);

namespace Jawira\Sanitizer\Attribute;

use Attribute;
use Jawira\Sanitizer\Exceptions\FilterException;
use Override;

use function is_string;
use function preg_replace;

/**
 * @see https://jawira.github.io/sanitizer/Numeric-strings/Digits.html
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
#[Attribute(Attribute::IS_REPEATABLE | Attribute::TARGET_PROPERTY)]
class Digits implements CleanerInterface
{
  #[Override]
  public function precondition(mixed $value): bool
  {
    return is_string($value);
  }

  #[Override]
  public function filter(mixed $value): string
  {
    is_string($value) or throw new FilterException('Value must be a string or a stringable object.');

    $result = preg_replace('#\D+#', '', $value);
    is_string($result) or throw new FilterException('String must be returned.'); // Make psalm happy.

    return $result;
  }
}
