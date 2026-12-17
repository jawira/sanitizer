<?php declare(strict_types=1);

namespace Jawira\Sanitizer\Attribute;

use Attribute;
use Jawira\Sanitizer\Enums\LengthMode;
use Jawira\Sanitizer\Exceptions\FilterException;
use Override;

use function grapheme_substr;
use function is_string;
use function mb_strcut;
use function mb_substr;
use function strlen;

/**
 * @see https://jawira.github.io/sanitizer/Strings/MaxLength.html
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
#[Attribute(Attribute::IS_REPEATABLE | Attribute::TARGET_PROPERTY)]
class MaxLength implements CleanerInterface
{
  public function __construct(
    private int $length,
    private LengthMode $mode = LengthMode::Characters
  ) {}

  #[Override]
  public function precondition(mixed $value): bool
  {
    return is_string($value);
  }

  #[Override]
  public function filter(mixed $value): mixed
  {
    is_string($value) or throw new FilterException('MaxLength value must be string.');

    $start = 0;
    $length = $this->length;

    // If length is negative cut string from the end.
    if ($this->length < 0) {
      $start = $this->length;
      $length = null;
    }

    return match ($this->mode) {
      LengthMode::Bytes => $this->lengthInBytes($value, $start, $length),
      LengthMode::Characters => $this->lengthInCharacters($value, $start, $length),
      LengthMode::Graphemes => $this->lengthInGraphemes($value, $start, $length),
    };
  }

  /**
   * `mb_strcut` counts in bytes like `substr`, but never cuts a multibyte character in half.
   *
   * @see https://php.net/manual/en/function.mb-strcut.php
   */
  private function lengthInBytes(string $value, int $start, ?int $length): string
  {
    $result = mb_strcut($value, $start, $length);

    // A negative start is moved back to keep the first character whole, drop it if limit is exceeded.
    if ($start < 0 && strlen($result) > -$start) {
      return mb_substr($result, 1);
    }

    return $result;
  }

  private function lengthInCharacters(string $value, int $start, ?int $length): string
  {
    return mb_substr($value, $start, $length);
  }

  private function lengthInGraphemes(string $value, int $start, ?int $length): string
  {
    $result = grapheme_substr($value, $start, $length);
    is_string($result) or throw new FilterException('String must be returned.'); // Make psalm happy.

    return $result;
  }
}
