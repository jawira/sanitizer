<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\Dummies;

use Jawira\Sanitizer\Attribute as Filter;
use Jawira\Sanitizer\Enums\LengthMode;
use Jawira\Sanitizer\Enums\Side;

/**
 * One property per filter, declared with named arguments, to check every
 * attribute can be instantiated by reflection.
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
class AllFilters
{
  #[Filter\Absolute]
  public mixed $absolute;

  #[Filter\Ascii(onlyPrintable: true)]
  public mixed $ascii;

  #[Filter\AtLeast(number: 1.5)]
  public mixed $atLeast;

  #[Filter\AtMost(number: -1)]
  public mixed $atMost;

  #[Filter\Clamp(min: 0, max: 100)]
  public mixed $clamp;

  #[Filter\Digits]
  public mixed $digits;

  #[Filter\EmptyStringToNull]
  public mixed $emptyStringToNull;

  #[Filter\NullIf(['N/A', '-'])]
  public mixed $nullIf;

  #[Filter\FloatChars(allowThousand: true, allowScientific: true)]
  public mixed $floatChars;

  #[Filter\IntegerChars]
  public mixed $integerChars;

  #[Filter\Lowercase]
  public mixed $lowercase;

  #[Filter\MaxLength(length: 10, mode: LengthMode::Graphemes)]
  public mixed $maxLength;

  #[Filter\Pad(length: 3, padString: '0', side: Side::Left)]
  public mixed $pad;

  #[Filter\Replace(search: 'a', replace: 'b', caseSensitive: false)]
  public mixed $replace;

  #[Filter\StripTags(allowedTags: ['b', 'i'])]
  public mixed $stripTags;

  #[Filter\Title]
  public mixed $title;

  #[Filter\ToInt(base: 16)]
  public mixed $toInt;

  #[Filter\ToString]
  public mixed $toString;

  #[Filter\Trim(characters: '/', side: Side::Right)]
  public mixed $trim;

  #[Filter\Uppercase]
  public mixed $uppercase;
}
