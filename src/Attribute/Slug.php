<?php declare(strict_types=1);

namespace Jawira\Sanitizer\Attribute;

use Attribute;
use Jawira\Sanitizer\Exceptions\FilterException;
use Override;

use function assert;
use function intl_get_error_message;
use function is_string;
use function preg_replace;
use function transliterator_transliterate;
use function trim;

/**
 * @see https://jawira.github.io/sanitizer/Strings/Slug.html
 * @see https://unicode-org.github.io/icu/userguide/transforms/general/
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
#[Attribute(Attribute::IS_REPEATABLE | Attribute::TARGET_PROPERTY)]
class Slug implements CleanerInterface
{
  /**
   * ICU compound transliterator:
   * 1. Any-Latin   - Romanize any script (Cyrillic, Han, Kana, Hangul…).
   * 2. Latin-ASCII - Fold Latin to ASCII (é → e, Æ → AE, ß → ss…).
   * 3. Any-Lower   - Lowercase.
   */
  private const TRANSLITERATOR = 'Any-Latin; Latin-ASCII; Any-Lower';

  #[Override]
  public function precondition(mixed $value): bool
  {
    return is_string($value);
  }

  #[Override]
  public function filter(mixed $value): string
  {
    assert(is_string($value));

    $ascii = transliterator_transliterate(self::TRANSLITERATOR, $value);
    is_string($ascii) ?: throw new FilterException('Slug transliteration failed: '.intl_get_error_message());

    // Every run of non-alphanumeric characters becomes a single hyphen
    $slug = preg_replace('/[^a-z0-9]+/', '-', $ascii);
    assert(is_string($slug));

    return trim($slug, '-');
  }
}
