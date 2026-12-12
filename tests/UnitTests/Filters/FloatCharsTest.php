<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\UnitTests\Filters;

use Jawira\Sanitizer\Attribute\FloatChars;
use Jawira\SanitizerTests\Dummies\Label;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(FloatChars::class)]
class FloatCharsTest extends TestCase
{
  #[DataProvider('checkProvider')]
  public function testCheck($value, $expected)
  {
    $filter = new FloatChars();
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
    $filter = new FloatChars();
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
      ['124,123.00', '124123.00'],
      ['3.14', '3.14'],
      ['5e5', '55'],
      ['5E5', '55'],
      ['-123', '-123'],
      ['-3.14', '-3.14'],
      ['-5e5', '-55'],
      ['Hello      ', ''],
      ['      Hello', ''],
      ['   Hello   ', ''],
      ['Γεια σας', ''],
      ['H3ll0', '30'],
      ['-654-.-546-', '-654-.-546-'],
    ];
  }

  #[DataProvider('filterAllowThousandProvider')]
  public function testFilterAllowThousand($value, $expected)
  {
    $filter = new FloatChars(allowThousand: true);
    $result = $filter->filter($value);

    $this->assertSame($expected, $result);
  }

  public static function filterAllowThousandProvider()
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
      ['124,123.00', '124,123.00'],
      ['3.14', '3.14'],
      ['5e5', '55'],
      ['5E5', '55'],
      ['-123', '-123'],
      ['-3.14', '-3.14'],
      ['-5e5', '-55'],
      ['Hello      ', ''],
      ['      Hello', ''],
      ['   Hello   ', ''],
      ['Γεια σας', ''],
      ['H3ll0', '30'],
      ['437.50F', '437.50'],
      ['-64,.,56-', '-64,.,56-'],
    ];
  }

  #[DataProvider('filterAllowScientificProvider')]
  public function testFilterAllowScientific($value, $expected)
  {
    $filter = new FloatChars(allowScientific: true);
    $result = $filter->filter($value);

    $this->assertSame($expected, $result);
  }

  public static function filterAllowScientificProvider()
  {
    return [
      ['', ''],
      ["\t", ''],
      ['xxx', ''],
      ['032', '032'],
      ['+24', '+24'],
      ['++032', '++032'],
      ['--032', '--032'],
      ['-64 with text', '-64e'],
      ['00032', '00032'],
      ['000003200000', '000003200000'],
      ['123', '123'],
      ['124,123.00', '124123.00'],
      ['3.14', '3.14'],
      ['5e5', '5e5'],
      ['5E5', '5E5'],
      ['-123', '-123'],
      ['-3.14', '-3.14'],
      ['-5e5', '-5e5'],
      ['Hello      ', 'e'],
      ['      Hello', 'e'],
      ['   Hello   ', 'e'],
      ['Γεια σας', ''],
      ['H3ll0', '30'],
      ['Foo 33 Bar', '33'],
      ['-+E123...', '-+E123...'],
    ];
  }

  #[DataProvider('preconditionProvider')]
  public function testPrecondition(mixed $value, bool $expected): void
  {
    $this->assertSame($expected, (new FloatChars(true, true))->precondition($value));
  }

  public static function preconditionProvider(): array
  {
    return [
      'string'     => ['1.5', true],
      'empty'      => ['', true],
      'int'        => [1, false],
      'float'      => [1.5, false],
      'infinity'   => [INF, false],
      'stringable' => [new Label('1.5'), false],
    ];
  }

  #[DataProvider('filterEdgeCasesProvider')]
  public function testFilterEdgeCases(string $value, bool $thousand, bool $scientific, string $expected): void
  {
    $this->assertSame($expected, (new FloatChars($thousand, $scientific))->filter($value));
  }

  public static function filterEdgeCasesProvider(): array
  {
    return [
      'plain float'                       => ['3.14', false, false, '3.14'],
      'leading dot'                       => ['.5', false, false, '.5'],
      'negative leading dot'              => ['-.5', false, false, '-.5'],
      'trailing dot'                      => ['5.', false, false, '5.'],
      'several dots are kept'             => ['1.2.3', false, false, '1.2.3'],
      'thousand removed by default'       => ['1,234.56', false, false, '1234.56'],
      'thousand kept'                     => ['1,234.56', true, false, '1,234.56'],
      'european decimal comma removed'    => ['12,50 €', false, false, '1250'],
      'european decimal comma kept'       => ['12,50 €', true, false, '12,50'],
      'scientific removed by default'     => ['1.5e3', false, false, '1.53'],
      'scientific kept'                   => ['1.5e3', false, true, '1.5e3'],
      'uppercase scientific kept'         => ['1.5E-3', false, true, '1.5E-3'],
      'every e is kept'                   => ['eee', false, true, 'eee'],
      'all flags'                         => ['1,000.5E+3', true, true, '1,000.5E+3'],
      'all flags, noise removed'          => ['~1,000.5E+3 units', true, true, '1,000.5E+3'],
      'no flags, all removed'             => ['1,000.5E+3', false, false, '1000.5+3'],
      'currency prefix'                   => ['$ 12.50', false, false, '12.50'],
      'currency suffix'                   => ['12.50 USD', false, false, '12.50'],
      'percentage'                        => ['-12.5%', false, false, '-12.5'],
      'inner spaces'                      => ['1 234.5', false, false, '1234.5'],
      'apostrophe thousand removed'       => ["1'234.5", true, false, '1234.5'],
      'fullwidth removed'                 => ['１．５', true, true, ''],
      'arabic-indic removed'              => ['١٫٥', true, true, ''],
      'emoji'                             => ['😷1.5😷', false, false, '1.5'],
      'text'                              => ['not a number', false, false, ''],
      'text with e'                       => ['seven', false, true, 'ee'],
      'invalid utf-8'                     => ["1\xff.5", false, false, '1.5'],
      'empty'                             => ['', true, true, ''],
    ];
  }

  #[DataProvider('filterEdgeCasesProvider')]
  public function testResultOnlyContainsAllowedChars(string $value, bool $thousand, bool $scientific): void
  {
    $allowed = '0-9+\-.' . ($thousand ? ',' : '') . ($scientific ? 'eE' : '');
    $result = (new FloatChars($thousand, $scientific))->filter($value);

    $this->assertMatchesRegularExpression("/^[$allowed]*$/D", $result);
  }

  public function testDefaultsDisableThousandAndScientific(): void
  {
    $this->assertSame('1000.51', (new FloatChars())->filter('1,000.5e1'));
  }
}
