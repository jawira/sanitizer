<?php declare(strict_types=1);

namespace Jawira\Sanitizer\Attribute;

use Attribute;
use Jawira\Sanitizer\Exceptions\FilterException;
use Jawira\Sanitizer\Toolbox\Unicode;
use Override;

use function is_string;
use function preg_quote;
use function preg_replace;
use function sprintf;

/**
 * @see https://jawira.github.io/sanitizer/Strings/Replace.html
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
#[Attribute(Attribute::IS_REPEATABLE | Attribute::TARGET_PROPERTY)]
class Replace implements CleanerInterface
{
  private const DELIMITER = '#';

  public function __construct(
    private string $search,
    private string $replace,
    private bool $caseSensitive = true
  ) {}

  #[Override]
  public function precondition(mixed $value): bool
  {
    return is_string($value);
  }

  /**
   * Replace every occurrence of `search` by `replace`.
   *
   * Value, search and replace strings are normalized to Unicode NFC before
   * replacing, so precomposed and decomposed forms of the same character
   * match each other, see {@see Unicode::normalize()}.
   */
  #[Override]
  public function filter(mixed $value): string
  {
    is_string($value) or throw new FilterException('Value must be a string or a stringable object.'); // Make psalm happy.

    $value = Unicode::normalize($value, 'Replace value must be valid UTF-8.');
    $search = Unicode::normalize($this->search, 'Replace search must be valid UTF-8.');
    $replace = Unicode::normalize($this->replace, 'Replace replacement must be valid UTF-8.');

    $modifiers = 'u';
    if (!$this->caseSensitive) {
      $modifiers .= 'i';
    }
    $quoted = preg_quote($search, self::DELIMITER);
    $pattern = sprintf('%s%s%s%s', self::DELIMITER, $quoted, self::DELIMITER, $modifiers);
    $result = preg_replace($pattern, $replace, $value);
    is_string($result) or throw new FilterException('String must be returned.'); // Make psalm happy.

    return $result;
  }
}
