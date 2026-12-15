<?php declare(strict_types=1);

namespace Jawira\Sanitizer\Attribute;

use Attribute;
use Override;

use function assert;
use function is_string;
use function mb_convert_case;

use const MB_CASE_TITLE;

/**
 * @see https://jawira.github.io/sanitizer/Letter-case/Title.html
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
#[Attribute(Attribute::IS_REPEATABLE | Attribute::TARGET_PROPERTY)]
class Title implements CleanerInterface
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

    return mb_convert_case($value, MB_CASE_TITLE);
  }
}
