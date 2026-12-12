<?php declare(strict_types=1);

namespace Jawira\Sanitizer\Toolbox;

use DateTimeInterface;
use function is_float;
use function is_int;
use function is_string;

/**
 * Comparison helpers shared by filters.
 */
class Comparison
{
  /**
   * Tell if `$value` can be safely compared to `$bound` using `<` and `>`.
   *
   * PHP can compare almost anything with `<` and `>`, but comparing
   * unrelated types gives surprising results, for example `null < 5` is
   * true. To avoid this, values are only compared to bounds of the same kind:
   *
   * - int or float with int or float.
   * - string with string.
   * - DateTimeInterface with DateTimeInterface.
   *
   * @param mixed                            $value Value to compare.
   * @param int|float|string|DateTimeInterface $bound Bound to compare against.
   */
  public static function areComparable(mixed $value, int|float|string|DateTimeInterface $bound): bool
  {
    return match (true) {
      is_int($bound), is_float($bound) => is_int($value) || is_float($value),
      is_string($bound) => is_string($value),
      default => $value instanceof DateTimeInterface,
    };
  }
}
