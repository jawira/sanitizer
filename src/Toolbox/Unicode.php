<?php declare(strict_types=1);

namespace Jawira\Sanitizer\Toolbox;

use Jawira\Sanitizer\Exceptions\FilterException;

use function is_string;
use function normalizer_normalize;

/**
 * Unicode helpers shared by filters.
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
class Unicode
{
  /**
   * Normalize string to Unicode NFC (Normalization Form C).
   *
   * The same text can be encoded in different ways, for example "é" can be:
   *
   * - precomposed, a single code point: "\u{E9}"
   * - decomposed, "e" followed by a combining accent: "e\u{301}"
   *
   * Both look identical but are different strings. NFC converts the text to
   * its precomposed form, so "e\u{301}" becomes "\u{E9}". This lets strings
   * be compared or searched regardless of how they were encoded; decomposed
   * text is common, for example in macOS file names or copy-pasted text.
   *
   * It also acts as UTF-8 validation: `normalizer_normalize` returns false on
   * invalid UTF-8, in that case a FilterException is thrown.
   *
   * @param string $string string to normalize
   * @param string $error  exception message used when $string is not valid UTF-8
   */
  public static function normalize(string $string, string $error): string
  {
    $normalized = normalizer_normalize($string);
    is_string($normalized) or throw new FilterException($error);

    return $normalized;
  }
}
