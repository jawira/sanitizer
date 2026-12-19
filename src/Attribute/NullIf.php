<?php declare(strict_types=1);

namespace Jawira\Sanitizer\Attribute;

use Attribute;
use Jawira\Sanitizer\Exceptions\FilterException;
use Override;

use function in_array;
use function is_array;
use function is_float;
use function is_nan;
use function is_scalar;

/**
 * Set null when value is identical (`===`) to one of the provided values.
 *
 * Mimics SQL `NULLIF()`.
 *
 * @see https://jawira.github.io/sanitizer/Cast/NullIf.html
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
#[Attribute(Attribute::IS_REPEATABLE | Attribute::TARGET_PROPERTY)]
class NullIf implements CleanerInterface
{
  /** @var list<bool|float|int|string> */
  private array $values;

  /**
   * @param array<array-key, mixed>|bool|float|int|string $values a scalar, or an array of scalars, to be replaced by null
   *
   * @throws FilterException when list is empty, or when a value is not a scalar, or is NAN
   */
  public function __construct(array|bool|float|int|string $values)
  {
    $values = is_array($values) ? $values : [$values];
    [] === $values and throw new FilterException('NullIf values cannot be empty.');

    $this->values = [];
    foreach ($values as $value) {
      is_scalar($value) or throw new FilterException('NullIf values must be scalars.');
      (is_float($value) && is_nan($value)) and throw new FilterException('NullIf values cannot be NAN.');
      $this->values[] = $value;
    }
  }

  /**
   * Value must be identical to one of the provided values.
   */
  #[Override]
  public function precondition(mixed $value): bool
  {
    return in_array($value, $this->values, true);
  }

  #[Override]
  public function filter(mixed $value): mixed
  {
    return in_array($value, $this->values, true) ? null : $value;
  }
}
