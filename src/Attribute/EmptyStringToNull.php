<?php declare(strict_types=1);

namespace Jawira\Sanitizer\Attribute;

use Attribute;
use Override;

/**
 * @see https://jawira.github.io/sanitizer/Cast/EmptyStringToNull.html
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
#[Attribute(Attribute::IS_REPEATABLE | Attribute::TARGET_PROPERTY)]
class EmptyStringToNull implements CleanerInterface
{
  #[Override]
  public function precondition(mixed $value): bool
  {
    return '' === $value;
  }

  #[Override]
  public function filter(mixed $value): mixed
  {
    return '' === $value ? null : $value;
  }
}
