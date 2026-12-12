<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\UnitTests\Filters;

use Jawira\Sanitizer\Attribute\IntegerChars;
use Jawira\SanitizerTests\Dummies\Label;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(IntegerChars::class)]
class IntegerCharsTest extends TestCase
{
  #[DataProvider('checkProvider')]
  public function testCheck($value, $expected)
  {
    $filter = new IntegerChars();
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
  public function testFilter($value, $expected)
  {
    $filter = new IntegerChars();
    $result = $filter->filter($value);

    $this->assertSame($expected, $result);
  }

  public static function filterProvider()
  {
    return [
      ['', ''],
      ["\t", ''],
      ['xxx', ''],
      ['032', '032'],
      ['+24', '+24'],
      ['++032', '++032'],
      ['--032', '--032'],
      ['-64 with text', '-64'],
      ['00032', '00032'],
      ['000003200000', '000003200000'],
      ['123', '123'],
      ['3.14', '314'],
      ['-3.14', '-314'],
      ['5e5', '55'],
      ['Hello      ', ''],
      ['      Hello', ''],
      ['   Hello   ', ''],
      ['Γεια σας', ''],
      ['H3ll0', '30'],
    ];
  }

  #[DataProvider('preconditionProvider')]
  public function testPrecondition(mixed $value, bool $expected): void
  {
    $this->assertSame($expected, (new IntegerChars())->precondition($value));
  }

  public static function preconditionProvider(): array
  {
    return [
      'string'     => ['12', true],
      'empty'      => ['', true],
      'int'        => [12, false],
      'float'      => [1.2, false],
      'stringable' => [new Label('12'), false],
    ];
  }

  #[DataProvider('filterEdgeCasesProvider')]
  public function testFilterEdgeCases(string $value, string $expected): void
  {
    $this->assertSame($expected, (new IntegerChars())->filter($value));
  }

  public static function filterEdgeCasesProvider(): array
  {
    return [
      'already integer'        => ['42', '42'],
      'negative'               => ['-42', '-42'],
      'positive sign'          => ['+42', '+42'],
      'signs are not checked'  => ['+-1-2+', '+-1-2+'],
      'decimal point removed'  => ['3.14', '314'],
      'comma removed'          => ['1,000', '1000'],
      'scientific'             => ['1e5', '15'],
      'surrounding spaces'     => [' 42 ', '42'],
      'inner spaces'           => ['4 2', '42'],
      'hex'                    => ['0x1A', '01'],
      'currency'               => ['$ -1,234.50', '-123450'],
      'text'                   => ['abc', ''],
      'phone'                  => ['+1 (555) 010-9999', '+1555010-9999'],
      'date'                   => ['2026-12-12', '2026-12-12'],
      'en dash removed'        => ['1–2', '12'],
      'unicode minus removed'  => ['−5', '5'],
      'fullwidth removed'      => ['４２', ''],
      'arabic-indic removed'   => ['٣', ''],
      'emoji'                  => ['😷-1😷', '-1'],
      'tabs and newlines'      => ["\t1\n2\r", '12'],
      'invalid utf-8'          => ["4\xff2", '42'],
      'empty'                  => ['', ''],
    ];
  }

  #[DataProvider('filterEdgeCasesProvider')]
  public function testResultOnlyContainsAllowedChars(string $value): void
  {
    $this->assertMatchesRegularExpression('/^[0-9+\-]*$/D', (new IntegerChars())->filter($value));
  }
}
