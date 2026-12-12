<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\UnitTests\Filters;

use DateTime;
use DateTimeImmutable;
use DateTimeInterface;
use Jawira\Sanitizer\Attribute\AtMost;
use Jawira\Sanitizer\Toolbox\Comparison;
use Jawira\SanitizerTests\Dummies\Label;
use Jawira\SanitizerTests\Dummies\Suit;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(AtMost::class)]
#[UsesClass(Comparison::class)]
class AtMostTest extends TestCase
{
  #[DataProvider('checkProvider')]
  public function testCheck($value, $expected)
  {
    $filter = new AtMost();
    $result = $filter->precondition($value);

    $this->assertSame($expected, $result);
  }

  public static function checkProvider()
  {
    return [
      // false
      [-123, false],
      [0, false],
      [-1.1, false],
      ['', false],
      ['10e13', false],
      ['false', false],
      ['Test', false],
      ["\t", false],
      [null, false],
      [true, false],
      [false, false],
      [array(), false],
      // true
      [1.1, true],
      [0.0000001, true],
      [500, true],
      [5, true],
    ];
  }

  #[DataProvider('filterProvider')]
  public function testFilter($value, $expected)
  {
    $filter = new AtMost();
    $result = $filter->filter($value);

    $this->assertSame($expected, $result);
  }

  public static function filterProvider()
  {
    return [
      [1, 0],
      [1.5, 0],
      [500_000, 0],
      [500.321654, 0],
      [0, 0],
      [-1, -1],
      [-1.5, -1.5],
      [-500_000, -500_000],
      [-500.321654, -500.321654],
    ];
  }

  #[DataProvider('filterWithNumberProvider')]
  public function testFilterWithNumber($value = -5, $number = 0, $expected = 0)
  {
    $filter = new AtMost($number);
    $result = $filter->filter($value);

    $this->assertSame($expected, $result);
  }

  public static function filterWithNumberProvider()
  {
    return [
      // Number is selected
      [-1, -5, -5],
      [-1.5, -10, -10],
      [-500_000, -500_001, -500_001],
      [-500.321654, -500.6, -500.6],
      [10, 0, 0],
      [5, 1, 1],
      [+2.5, 2, 2],
      // Value is selected
      [-1, 11, -1],
      [-1.5, 2.5, -1.5],
      [-500_000, -400_000, -500_000],
      [-500.321654, 0, -500.321654],
      [0, 10, 0],
      [10, 10, 10],
      [+1.5, 2, +1.5],
    ];
  }

  #[DataProvider('preconditionProvider')]
  public function testPrecondition(int|float $maximum, mixed $value, bool $expected): void
  {
    $this->assertSame($expected, (new AtMost($maximum))->precondition($value));
  }

  public static function preconditionProvider(): array
  {
    return [
      'just above'                => [10, 11, true],
      'equal'                     => [10, 10, false],
      'just below'                => [10, 9, false],
      'float just above'          => [10, 10.001, true],
      'float equal to int'        => [10, 10.0, false],
      'float maximum, int above'  => [1.5, 2, true],
      'float maximum, int below'  => [1.5, 1, false],
      'negative maximum, above'   => [-10, -9, true],
      'negative maximum, below'   => [-10, -11, false],
      'zero vs negative zero'     => [0, -0.0, false],
      'infinity'                  => [0, INF, true],
      'negative infinity'         => [0, -INF, false],
      'nan is never above'        => [0, NAN, false],
      'int max'                   => [0, PHP_INT_MAX, true],
      'int min maximum'           => [PHP_INT_MIN, PHP_INT_MIN + 1, true],
      'numeric string ignored'    => [10, '50', false],
      'float string ignored'      => [10, '50.5', false],
      'null ignored'              => [10, null, false],
      'true ignored'              => [0, true, false],
      'stringable ignored'        => [10, new Label('50'), false],
      'enum ignored'              => [10, Suit::Spades, false],
      'array ignored'             => [10, [50], false],
    ];
  }

  public function testDefaultMaximumIsZero(): void
  {
    $filter = new AtMost();

    $this->assertTrue($filter->precondition(1));
    $this->assertFalse($filter->precondition(0));
    $this->assertSame(0, $filter->filter(1));
  }

  #[DataProvider('filterEdgeCasesProvider')]
  public function testFilterEdgeCases(int|float $maximum, int|float $value, int|float $expected): void
  {
    $this->assertSame($expected, (new AtMost($maximum))->filter($value));
  }

  public static function filterEdgeCasesProvider(): array
  {
    return [
      'lower int'                => [10, 15, 10],
      'keep below'               => [10, 5, 5],
      'keep negative'            => [10, -5, -5],
      'keep equal'               => [10, 10, 10],
      'lower float to float'     => [1.5, 1.8, 1.5],
      'lower int to float max'   => [1.5, 2, 1.5],
      'lower float to int max'   => [10, 10.5, 10],
      'keep float below'         => [10, 9.5, 9.5],
      'negative maximum'         => [-10, 0, -10],
      'negative maximum, below'  => [-10, -20, -20],
      'infinity'                 => [100, INF, 100],
      'int max'                  => [0, PHP_INT_MAX, 0],
      'int min maximum'          => [PHP_INT_MIN, 0, PHP_INT_MIN],
      'scientific maximum'       => [1e3, 1001, 1e3],
      'percentage upper bound'   => [100, 100.01, 100],
      'speed limit'              => [130, 131, 130],
    ];
  }

  #[DataProvider('resultProvider')]
  public function testResultNeverAboveMaximum(int|float $maximum, int|float $value): void
  {
    $filter = new AtMost($maximum);
    $result = $filter->precondition($value) ? $filter->filter($value) : $value;

    $this->assertLessThanOrEqual($maximum, $result);
    $this->assertFalse($filter->precondition($result), 'Precondition must be false after filtering.');
  }

  public static function resultProvider(): array
  {
    $data = [];
    foreach ([-100, -1.5, 0, 0.5, 7, 1e6] as $maximum) {
      foreach ([-1e9, -50, -1, -0.5, 0, 0.5, 1, 7, 50, 1e9] as $value) {
        $data["max $maximum, value $value"] = [$maximum, $value];
      }
    }

    return $data;
  }

  #[DataProvider('stringProvider')]
  public function testStrings(string $bound, string $value, string $expected): void
  {
    $filter = new AtMost($bound);
    $result = $filter->precondition($value) ? $filter->filter($value) : $value;

    $this->assertSame($expected, $result);
  }

  public static function stringProvider(): array
  {
    return [
      'lower'                         => ['m', 'z', 'm'],
      'keep below'                    => ['m', 'a', 'a'],
      'keep equal'                    => ['m', 'm', 'm'],
      'lowercase sorts after uppercase' => ['Z', 'a', 'Z'],
      'byte order, not alphabetical'  => ['b', 'banana', 'b'],
      'numeric strings compare as numbers' => ['10', '9', '9'],
    ];
  }

  #[DataProvider('dateProvider')]
  public function testDates(string $bound, string $value, string $expected): void
  {
    $filter = new AtMost(new DateTimeImmutable($bound));
    $date   = new DateTimeImmutable($value);
    $result = $filter->precondition($date) ? $filter->filter($date) : $date;

    $this->assertInstanceOf(DateTimeInterface::class, $result);
    $this->assertSame($expected, $result->format('Y-m-d'));
  }

  public static function dateProvider(): array
  {
    return [
      'lower'       => ['2020-01-01', '2024-06-15', '2020-01-01'],
      'keep before' => ['2020-01-01', '1999-12-31', '1999-12-31'],
      'keep equal'  => ['2020-01-01', '2020-01-01', '2020-01-01'],
    ];
  }

  public function testMutableDateIsComparedToImmutableBound(): void
  {
    $filter = new AtMost(new DateTimeImmutable('2020-01-01'));

    $this->assertTrue($filter->precondition(new DateTime('2024-01-01')));
  }

  public function testDateBoundIsCloned(): void
  {
    $bound  = new DateTimeImmutable('2020-01-01');
    $filter = new AtMost($bound);
    $result = $filter->filter(new DateTimeImmutable('2024-01-01'));

    $this->assertEquals($bound, $result);
    $this->assertNotSame($bound, $result);
  }

  #[DataProvider('incompatibleTypesProvider')]
  public function testIncompatibleTypesAreIgnored(int|float|string|DateTimeInterface $bound, mixed $value): void
  {
    $this->assertFalse((new AtMost($bound))->precondition($value));
  }

  public static function incompatibleTypesProvider(): array
  {
    return [
      'int bound, null value'       => [5, null],
      'int bound, numeric string'   => [5, '9'],
      'int bound, date'             => [5, new DateTimeImmutable('2000-01-01')],
      'string bound, null value'    => ['m', null],
      'string bound, int value'     => ['m', 99],
      'string bound, stringable'    => ['m', new Label('z')],
      'string bound, enum'          => ['m', Suit::Hearts],
      'date bound, null value'      => [new DateTimeImmutable('2020-01-01'), null],
      'date bound, date string'     => [new DateTimeImmutable('2020-01-01'), '2024-01-01'],
      'date bound, timestamp'       => [new DateTimeImmutable('2020-01-01'), PHP_INT_MAX],
    ];
  }
}
