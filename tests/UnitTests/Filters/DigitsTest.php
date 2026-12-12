<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\UnitTests\Filters;

use Jawira\Sanitizer\Attribute\Digits;
use Jawira\SanitizerTests\Dummies\Label;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Digits::class)]
class DigitsTest extends TestCase
{
  #[DataProvider('checkProvider')]
  public function testCheck($value, $expected)
  {
    $filter = new Digits();
    $result = $filter->precondition($value);

    $this->assertSame($expected, $result);
  }

  public static function checkProvider()
  {
    return [
      ['', true],
      ['a', true],
      [' ', true],
      ['hello-world', true],
      ['10e13', true],
      ['false', true],
      ['HELLO', true],
      ['Test', true],
      ['Û', true],
      ["\t", true],
      [123, false],
      [1.1, false],
      [-123, false],
      [-1.1, false],
      [0, false],
      [null, false],
      [true, false],
      [false, false],
      [array(), false],
    ];
  }

  #[DataProvider('filterProvider')]
  public function testFilter($value = '10 AM', $expected = '10')
  {
    $filter = new Digits();
    $result = $filter->filter($value);

    $this->assertSame($expected, $result);
  }

  public static function filterProvider()
  {
    $longText = <<<TEXT
    Lorem ipsum dolor 123 sit amet, 24 consectetur adipiscing elit.
    Ego vero isti, inquam, permitto 500.
    Philosophi autem in suis lectulis 88 plerumque moriuntur.
    TEXT;

    return [
      ['10 AM', '10'],
      ['Hello', ''],
      ['H3ll0', '30'],
      ['101.15', '10115'],
      ['-101.15', '10115'],
      ['-253', '253'],
      ['5e5', '55'],
      ['-5e5', '55'],
      ["500\n300", '500300'],
      ['', ''],
      ["\t", ''],
      ["13\t14", '1314'],
      ['xxx', ''],
      ['032', '032'],
      ['+24', '24'],
      ['032', '032'],
      ['++032', '032'],
      ['--032', '032'],
      ['-64 with text', '64'],
      ['00032', '00032'],
      ['000003200000', '000003200000'],
      ['123', '123'],
      ['124,123.00', '12412300'],
      ['3.14', '314'],
      ['5e5', '55'],
      ['5E5', '55'],
      ['-123', '123'],
      ['-3.14', '314'],
      ['-5e5', '55'],
      ['Hello      ', ''],
      ['      Hello', ''],
      ['   Hello   ', ''],
      ['Γεια σας', ''],
      [$longText, '1232450088'],
    ];
  }

  #[DataProvider('preconditionProvider')]
  public function testPrecondition(mixed $value, bool $expected): void
  {
    $this->assertSame($expected, (new Digits())->precondition($value));
  }

  public static function preconditionProvider(): array
  {
    return [
      'digit string'  => ['123', true],
      'unicode'       => ['１２３', true],
      'invalid utf-8' => ["1\xff2", true],
      'int'           => [123, false],
      'hex int'       => [0xFF, false],
      'float'         => [3.14, false],
      'int max'       => [PHP_INT_MAX, false],
      'stringable'    => [new Label('123'), false],
    ];
  }

  #[DataProvider('filterEdgeCasesProvider')]
  public function testFilterEdgeCases(string $value, string $expected): void
  {
    $this->assertSame($expected, (new Digits())->filter($value));
  }

  public static function filterEdgeCasesProvider(): array
  {
    return [
      'numeric string'                => ['789', '789'],
      'leading zeros kept'            => ['007', '007'],
      'only zeros'                    => ['0000', '0000'],
      'ascii alnum'                   => ['abc123', '123'],
      'ascii alnum with space'        => ['abc 123', '123'],
      'symbols'                       => ['AZ@#4.3', '43'],
      'no numbers'                    => ['abcxyz', ''],
      'float string'                  => ['1.23', '123'],
      'negative'                      => ['-42', '42'],
      'positive sign'                 => ['+42', '42'],
      'scientific'                    => ['1e10', '110'],
      'hex string'                    => ['0x9f', '09'],
      'binary string'                 => ['0b1010', '01010'],
      'thousand separators'           => ['1,234,567', '1234567'],
      'european format'               => ['1.234.567,89', '123456789'],
      'phone number'                  => ['+33 (0)6 12-34-56-78', '330612345678'],
      'credit card'                   => ['4111 1111 1111 1111', '4111111111111111'],
      'iban'                          => ['BE71 0961 2345 6769', '71096123456769'],
      'date'                          => ['2026-12-12', '20261212'],
      'time'                          => ['23:59:59', '235959'],
      'newlines and tabs'             => ["1\n2\t3\r4", '1234'],
      'null byte'                     => ["1\x002", '12'],
      'fullwidth digits removed'      => ['１２３', ''],
      'mixed unicode numerics'        => ['1９2八3四８', '123'],
      'unicode string with numbers'   => ['Ｃ 4.5B　6', '456'],
      'unicode string with numbers 2' => ['9壱8＠7．6，5＃4', '987654'],
      'arabic-indic digits removed'   => ['١٢٣', ''],
      'devanagari digits removed'     => ['१२३', ''],
      'superscripts removed'          => ['x²+y³', ''],
      'roman numerals removed'        => ['Ⅻ', ''],
      'emoji keycap'                  => ['1️⃣2️⃣', '12'],
      'emoji'                         => ['😷42😷', '42'],
      'invalid utf-8 bytes removed'   => ["1\xff2\xfe3", '123'],
      'empty'                         => ['', ''],
      'whitespace only'               => ["  \t\n", ''],
      'long number'                   => [str_repeat('9', 1000), str_repeat('9', 1000)],
    ];
  }

  #[DataProvider('filterEdgeCasesProvider')]
  public function testResultOnlyContainsAsciiDigits(string $value): void
  {
    $this->assertMatchesRegularExpression('/^[0-9]*$/D', (new Digits())->filter($value));
  }
}
