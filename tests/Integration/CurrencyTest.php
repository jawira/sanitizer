<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\Integration;

use Jawira\Sanitizer\Attribute\AtLeast;
use Jawira\Sanitizer\Attribute\Digits;
use Jawira\Sanitizer\Attribute\Pad;
use Jawira\Sanitizer\Attribute\Trim;
use Jawira\Sanitizer\Attribute\Uppercase;
use Jawira\Sanitizer\Sanitizer;
use Jawira\Sanitizer\Toolbox\Comparison;
use Jawira\Sanitizer\Toolbox\Unicode;
use Jawira\SanitizerTests\Dummies\Currency;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
#[CoversClass(AtLeast::class)]
#[CoversClass(Digits::class)]
#[CoversClass(Pad::class)]
#[CoversClass(Sanitizer::class)]
#[CoversClass(Trim::class)]
#[CoversClass(Uppercase::class)]
#[UsesClass(Comparison::class)]
#[UsesClass(Unicode::class)]
class CurrencyTest extends TestCase
{
  private Sanitizer $sanitizer;

  public function setUp(): void
  {
    $this->sanitizer = new Sanitizer();
  }

  #[DataProvider('nameProvider')]
  public function testName($number, $numberExpected, $code, $codeExpected, $name, $nameExpected, $digits, $digitsExpected)
  {
    $currency = new Currency($number, $code, $name, $digits);
    $this->sanitizer->sanitize($currency);

    $this->assertSame($numberExpected, $currency->getNumber());
    $this->assertSame($codeExpected, $currency->getCode());
    $this->assertSame($nameExpected, $currency->getName());
    $this->assertSame($digitsExpected, $currency->getDigits());
  }

  public static function nameProvider()
  {
    return [
      ['68', '068', "\tbob", 'BOB', '  Euro  ', 'Euro', 2, 2],
      ['987', '987', 'EUR', 'EUR', 'Euro', 'Euro', 2, 2],
      ['Code152', '152', 'Clp', 'CLP', ' Euro ', 'Euro', -5, 0],
    ];
  }
}
