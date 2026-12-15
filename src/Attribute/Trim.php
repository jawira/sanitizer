<?php declare(strict_types=1);

namespace Jawira\Sanitizer\Attribute;

use Attribute;
use Jawira\Sanitizer\Enums\Side;
use Override;

use function assert;
use function is_string;
use function ltrim;
use function rtrim;
use function trim;

/**
 * @see https://jawira.github.io/sanitizer/Strings/Trim.html
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
#[Attribute(Attribute::IS_REPEATABLE | Attribute::TARGET_PROPERTY)]
class Trim implements CleanerInterface
{
  public function __construct(
    private string $characters = " \t\n\r\0\x0B",
    private Side $side = Side::Both
  ) {}

  /**
   * `trim` function only accepts strings.
   */
  #[Override]
  public function precondition(mixed $value): bool
  {
    return is_string($value);
  }

  /**
   * Apply `trim` function.
   */
  #[Override]
  public function filter(mixed $value): string
  {
    assert(is_string($value));

    return match ($this->side) {
      Side::Left => ltrim($value, $this->characters),
      Side::Right => rtrim($value, $this->characters),
      Side::Both => trim($value, $this->characters),
    };
  }
}
