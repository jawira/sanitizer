<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\UnitTests\Filters;

use Jawira\Sanitizer\Attribute\Absolute;
use Jawira\SanitizerTests\Dummies\Label;
use Jawira\SanitizerTests\Dummies\Suit;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Absolute::class)]
class AbsoluteTest extends TestCase
{
  #[DataProvider('checkProvider')]
  public function testCheck($value, $expected)
  {
    $filter = new Absolute();
    $result = $filter->precondition($value);

    $this->assertSame($expected, $result);
  }

  public static function checkProvider()
  {
    return [
      // true
      [123, true],
      [1.1, true],
      [-123, true],
      [-1.1, true],
      [0, true],
      [10E3, true],
      [-10e3, true],
      // false
      ['a', false],
      [' ', false],
      ['13', false],
      ['hello-world', false],
      ['10e13', false],
      ['false', false],
      ['HELLO', false],
      ['Test', false],
      ['Û', false],
      ["\t", false],
      [null, false],
      [true, false],
      [false, false],
      [array(), false],
    ];
  }


  #[DataProvider('filterProvider')]
  public function testFilter($value, $expected)
  {
    $filter = new Absolute;
    $result = $filter->filter($value);

    $this->assertSame($expected, $result);
  }

  public static function filterProvider()
  {
    return [
      [0, 0],
      [+0, 0],
      [-0, 0],
      [100, 100],
      [-100, 100],
      [5000, 5000],
      [-5000, 5000],
      [123_550_800, 123550800],
      [-123_550_800, 123550800],
      [100.321, 100.321],
      [-100.321, 100.321],
      [5000.321, 5000.321],
      [-5000.321, 5000.321],
      [12e-5, 0.00012],
      [-12e-5, 0.00012],
      [700E-2, 7.0],
      [-700E-2, 7.0],
      [1_234.567, 1_234.567],
      [-1_234.567, 1_234.567],
    ];
  }

  #[DataProvider('preconditionProvider')]
  public function testPrecondition(mixed $value, bool $expected): void
  {
    $this->assertSame($expected, (new Absolute())->precondition($value));
  }

  public static function preconditionProvider(): array
  {
    return [
      'int max'           => [PHP_INT_MAX, true],
      'int min'           => [PHP_INT_MIN, true],
      'negative zero'     => [-0.0, true],
      'infinity'          => [INF, true],
      'negative infinity' => [-INF, true],
      'nan'               => [NAN, true],
      'float epsilon'     => [PHP_FLOAT_EPSILON, true],
      'numeric string'    => ['-5', false],
      'float string'      => ['-5.5', false],
      'stringable'        => [new Label('-5'), false],
      'enum'              => [Suit::Hearts, false],
      'list of numbers'   => [[-1, -2], false],
    ];
  }

  #[DataProvider('filterEdgeCasesProvider')]
  public function testFilterEdgeCases(int|float $value, int|float $expected): void
  {
    $this->assertSame($expected, (new Absolute())->filter($value));
  }

  public static function filterEdgeCasesProvider(): array
  {
    return [
      'zero'                => [0, 0],
      'one'                 => [1, 1],
      'minus one'           => [-1, 1],
      'int max'             => [PHP_INT_MAX, PHP_INT_MAX],
      'minus int max'       => [-PHP_INT_MAX, PHP_INT_MAX],
      'int min overflows'   => [PHP_INT_MIN, -(float)PHP_INT_MIN],
      'half'                => [-0.5, 0.5],
      'negative zero'       => [-0.0, 0.0],
      'infinity'            => [INF, INF],
      'negative infinity'   => [-INF, INF],
      'float max'           => [-PHP_FLOAT_MAX, PHP_FLOAT_MAX],
      'float min'           => [-PHP_FLOAT_MIN, PHP_FLOAT_MIN],
      'float epsilon'       => [-PHP_FLOAT_EPSILON, PHP_FLOAT_EPSILON],
      'scientific'          => [-1.5e-10, 1.5e-10],
      'big scientific'      => [-1e300, 1e300],
      'whole float'         => [-3.0, 3.0],
      'octal literal'       => [-0o17, 15],
      'hex literal'         => [-0xFF, 255],
      'binary literal'      => [-0b101, 5],
      'positive float kept' => [2.718281828, 2.718281828],
    ];
  }

  public function testNegativeZeroBecomesPositiveZero(): void
  {
    $result = (new Absolute())->filter(-0.0);

    $this->assertSame('0', (string)$result);
    $this->assertSame(INF, fdiv(1, $result), 'Sign bit must be cleared.');
  }

  public function testNanStaysNan(): void
  {
    $this->assertNan((new Absolute())->filter(NAN));
  }

  #[DataProvider('typePreservationProvider')]
  public function testTypeIsPreservedWhenRepresentable(int|float $value, string $expectedType): void
  {
    $this->assertSame($expectedType, get_debug_type((new Absolute())->filter($value)));
  }

  public static function typePreservationProvider(): array
  {
    return [
      [-5, 'int'],
      [5, 'int'],
      [-5.0, 'float'],
      [5.0, 'float'],
      [PHP_INT_MIN, 'float'],
    ];
  }

  #[DataProvider('symmetryProvider')]
  public function testSymmetry(int|float $value): void
  {
    $filter = new Absolute();

    $this->assertSame($filter->filter($value), $filter->filter(-$value));
    $this->assertGreaterThanOrEqual(0, $filter->filter($value));
  }

  public static function symmetryProvider(): array
  {
    return [[0], [1], [7], [123456789], [0.1], [99.99], [1e10], [PHP_INT_MAX]];
  }
}
