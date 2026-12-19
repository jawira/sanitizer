<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\Dummies;

use Jawira\Sanitizer\Attribute as Filter;
use Jawira\Sanitizer\Enums\Side;

/**
 * Chains mixing string and numeric sanitizers, some of them change the type of
 * the value in the middle of the chain.
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
class Product
{
  #[Filter\Trim]
  #[Filter\Uppercase]
  #[Filter\Replace(search: ' ', replace: '-')]
  #[Filter\Pad(length: 10, padString: '0', side: Side::Left)]
  public string $sku;

  /**
   * string → string (IntegerChars) → int (ToInt) → int (Clamp).
   */
  #[Filter\IntegerChars]
  #[Filter\ToInt]
  #[Filter\Clamp(min: 1, max: 99)]
  public int|string $quantity;

  #[Filter\Absolute]
  #[Filter\AtMost(100)]
  public float $discount;

  /**
   * int → string (ToString) → string (Pad).
   */
  #[Filter\ToString]
  #[Filter\Pad(length: 6, padString: '0', side: Side::Left)]
  public int|string $barcode;

  #[Filter\Ascii(onlyPrintable: true)]
  #[Filter\MaxLength(length: 10)]
  #[Filter\Trim]
  public string $label;
}
