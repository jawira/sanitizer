<?php declare(strict_types=1);

namespace Jawira\Sanitizer\Attribute;

use Attribute;
use Jawira\Sanitizer\Exceptions\FilterException;
use Override;
use function is_string;

#[Attribute(Attribute::IS_REPEATABLE | Attribute::TARGET_PROPERTY)]
class Replace implements CleanerInterface
{
  private const DELIMITER = '#';

  public function __construct(private string $search,
                              private string $replace,
                              private bool   $caseSensitive = true)
  {
  }

  #[Override]
  public function precondition(mixed $value): bool
  {
    return is_string($value);
  }

  #[Override]
  public function filter(mixed $value): string
  {
    $modifiers = 'u';
    if (!$this->caseSensitive) {
      $modifiers .= 'i';
    }
    $search = preg_quote($this->search, self::DELIMITER);
    $pattern = sprintf('%s%s%s%s', self::DELIMITER, $search, self::DELIMITER, $modifiers);
    is_string($value) or throw new FilterException('Value must be a string or a stringable object.'); // Make psalm happy.
    $result = preg_replace($pattern, $this->replace, $value);
    is_string($result) or throw new FilterException('String must be returned.'); // Make psalm happy.

    return $result;
  }
}
