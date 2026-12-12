<?php declare(strict_types=1);

namespace Jawira\Sanitizer\Attribute;

use Attribute;
use Jawira\Sanitizer\Enums\Side;
use Jawira\Sanitizer\Exceptions\FilterException;
use Override;
use function function_exists;
use function grapheme_strlen;
use function grapheme_substr;
use function intdiv;
use function is_int;
use function is_string;
use function normalizer_normalize;
use function str_repeat;

#[Attribute(Attribute::IS_REPEATABLE | Attribute::TARGET_PROPERTY)]
class Pad implements CleanerInterface
{
  public function __construct(private int    $length,
                              private string $padString = ' ',
                              private Side   $side = Side::Right)
  {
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
   */
  #[Override]
  public function filter(mixed $value): string
  {
    is_string($value) or throw new FilterException('Pad value must be string');
    function_exists('grapheme_strlen') or throw new FilterException('grapheme_strlen function required, install intl extension.');

    $value     = $this->normalize($value, 'Pad value must be valid UTF-8.');
    $padString = $this->normalize($this->padString, 'Pad string must be valid UTF-8.');
    $missing   = $this->length - $this->length($value);

    if ($missing <= 0) {
      return $value;
    }

    $this->length($padString) > 0 or throw new FilterException('Pad string must not be empty.');

    return match ($this->side) {
      Side::Left => $this->repeat($padString, $missing) . $value,
      Side::Right => $value . $this->repeat($padString, $missing),
      Side::Both => $this->repeat($padString, intdiv($missing, 2))
                    . $value
                    . $this->repeat($padString, $missing - intdiv($missing, 2)),
    };
  }

  /**
   * Normalize string to Unicode NFC (Normalization Form C).
   *
   * The same text can be encoded in different ways, for example "é" can be:
   *
   * - precomposed, a single code point: "\u{E9}"
   * - decomposed, "e" followed by a combining accent: "e\u{301}"
   *
   * Both look identical but are different strings. NFC converts the text to
   * its precomposed form, so "e\u{301}" becomes "\u{E9}".
   *
   * This is not needed to count length, `grapheme_strlen` already counts both
   * forms as one character. It exists to keep backward compatibility: this
   * filter used to rely on symfony/string, which always returns NFC strings,
   * even when no padding is added.
   *
   * It also acts as UTF-8 validation: `normalizer_normalize` returns false on
   * invalid UTF-8, in that case a FilterException is thrown.
   *
   * @param string $string String to normalize.
   * @param string $error  Exception message used when $string is not valid UTF-8.
   */
  private function normalize(string $string, string $error): string
  {
    $normalized = normalizer_normalize($string);
    is_string($normalized) or throw new FilterException($error);

    return $normalized;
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
    $times    = intdiv($graphemes, $this->length($pad)) + 1;
    $repeated = grapheme_substr(str_repeat($pad, $times), 0, $graphemes);
    is_string($repeated) or throw new FilterException('Unable to build padding.');

    return $repeated;
  }
}
