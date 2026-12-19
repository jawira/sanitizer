<?php declare(strict_types=1);

namespace Jawira\Sanitizer\Attribute;

use Attribute;
use Jawira\Sanitizer\Enums\Side;
use Jawira\Sanitizer\Exceptions\FilterException;
use Jawira\Sanitizer\Toolbox\Unicode;
use Override;

use function grapheme_strlen;
use function grapheme_substr;
use function intdiv;
use function is_int;
use function is_string;
use function str_repeat;

/**
 * @see https://jawira.github.io/sanitizer/Strings/Pad.html
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
#[Attribute(Attribute::IS_REPEATABLE | Attribute::TARGET_PROPERTY)]
class Pad implements CleanerInterface
{
  /**
   * @param int    $length    length of resulting string, in graphemes
   * @param string $padString string used as pad, normalized to NFC
   * @param Side   $side      where to apply pad
   *
   * @throws FilterException when `$padString` is empty, or is not valid UTF-8
   */
  public function __construct(
    private int $length,
    private string $padString = ' ',
    private Side $side = Side::Right
  ) {
    '' !== $padString or throw new FilterException('Pad padString must not be empty.');
    $this->padString = Unicode::normalize($padString, 'Pad padString must be valid UTF-8.');
  }

  /**
   * Only strings can be padded.
   */
  #[Override]
  public function precondition(mixed $value): bool
  {
    return is_string($value);
  }

  /**
   * Pad value to `length` graphemes using `padString`.
   *
   * Value and pad string are normalized to NFC, lengths are counted in
   * graphemes (user-perceived characters), like a multibyte-aware `str_pad`.
   *
   * Normalization is not needed to count length, `grapheme_strlen` already
   * counts precomposed and decomposed characters as one. It keeps backward
   * compatibility: this filter used to rely on symfony/string, which always
   * returns NFC strings, even when no padding is added.
   * See {@see Unicode::normalize()}.
   */
  #[Override]
  public function filter(mixed $value): string
  {
    is_string($value) or throw new FilterException('Pad value must be string');

    $value = Unicode::normalize($value, 'Pad value must be valid UTF-8.');
    $missing = $this->length - $this->length($value);

    if ($missing <= 0) {
      return $value;
    }

    return match ($this->side) {
      Side::Left => $this->repeat($this->padString, $missing).$value,
      Side::Right => $value.$this->repeat($this->padString, $missing),
      Side::Both => $this->repeat($this->padString, intdiv($missing, 2))
                    .$value
                    .$this->repeat($this->padString, $missing - intdiv($missing, 2)),
    };
  }

  /**
   * String length in graphemes.
   */
  private function length(string $string): int
  {
    $length = grapheme_strlen($string);
    is_int($length) or throw new FilterException('Unable to compute string length.');

    return $length;
  }

  /**
   * Repeat `$pad` until exactly `$graphemes` graphemes long.
   */
  private function repeat(string $pad, int $graphemes): string
  {
    $times = intdiv($graphemes, $this->length($pad)) + 1;
    $repeated = grapheme_substr(str_repeat($pad, $times), 0, $graphemes);
    is_string($repeated) or throw new FilterException('Unable to build padding.');

    return $repeated;
  }
}
