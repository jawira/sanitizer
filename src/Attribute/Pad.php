<?php declare(strict_types=1);

namespace Jawira\Sanitizer\Attribute;

use Attribute;
use Jawira\Sanitizer\Enums\Side;
use Jawira\Sanitizer\Exceptions\FilterException;
use Override;
use function Symfony\Component\String\u;

#[Attribute(Attribute::IS_REPEATABLE | Attribute::TARGET_PROPERTY)]
class Pad implements CleanerInterface
{
  public function __construct(private int    $length,
                              private string $padString = ' ',
                              private Side   $side = Side::Right)
  {
  }

  /**
   * `str_pad` function only accepts strings.
   */
  #[Override]
  public function precondition(mixed $value): bool
  {
    return is_string($value);
  }

  /**
   * Apply `str_pad` function adding pad to the right.
   */
  #[Override]
  public function filter(mixed $value): string
  {
    is_string($value) or throw new FilterException('Pad value must be string');

    $string = u($value);

    $padString = match ($this->side) {
      Side::Left => $string->padStart($this->length, $this->padString),
      Side::Right => $string->padEnd($this->length, $this->padString),
      Side::Both => $string->padBoth($this->length, $this->padString),
    };

    return $padString->toString();
  }
}
