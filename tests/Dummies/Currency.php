<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\Dummies;

use Jawira\Sanitizer\Attribute as Filter;
use Jawira\Sanitizer\Enums\Side;

/**
 * @see https://en.wikipedia.org/wiki/ISO_4217
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
class Currency
{
  /**
   * Never initialized, used for testing purposes only.
   */
  private ?string $comments;

  public function __construct(
    #[Filter\Digits]
    #[Filter\Pad(length: 3, padString: '0', side: Side::Left)]
    private string $number,
    #[Filter\Uppercase]
    #[Filter\Trim]
    private string $code,
    #[Filter\Trim(side: Side::Left)]
    #[Filter\Trim(side: Side::Right)]
    private string $name,
    #[Filter\AtLeast]
    private int $digits,
  ) {}

  public function getNumber(): string
  {
    return $this->number;
  }

  public function getCode(): string
  {
    return $this->code;
  }

  public function getName(): string
  {
    return $this->name;
  }

  public function getDigits(): int
  {
    return $this->digits;
  }
}
