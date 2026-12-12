<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\UnitTests\Filters;

use DateTime;
use DateTimeImmutable;
use DateTimeInterface;
use Jawira\Sanitizer\Attribute\AtLeast;
use Jawira\Sanitizer\Toolbox\Comparison;
use Jawira\SanitizerTests\Dummies\Label;
use Jawira\SanitizerTests\Dummies\Suit;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(AtLeast::class)]
#[UsesClass(Comparison::class)]
class AtLeastTest extends TestCase
{
  #[DataProvider('checkProvider')]
  public function testCheck($value, $expected)
  {
    $filter = new AtLeast();
    $result = $filter->precondition($value);

    $this->assertSame($expected, $result);
  }

  public static function checkProvider()
  {
    return [
      // false
      [123, false],
      [0, false],
      [1.1, false],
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
      [-1.1, true],
      [-0.0000001, true],
      [-500, true],
      [-5, true],
    ];
  }

  #[DataProvider('filterProvider')]
  public function testFilter($value = -5, $expected = 0)
  {
    $filter = new AtLeast();
    $result = $filter->filter($value);

    $this->assertSame($expected, $result);
  }

  public static function filterProvider()
  {
    return [
      [-1, 0],
      [-1.5, 0],
      [-500_000, 0],
      [-500.321654, 0],
      [0, 0],
      [10, 10],
      [+1.5, 1.5],
    ];
  }

  #[DataProvider('filterWithNumberProvider')]
  public function testFilterWithNumber($value = -5, $number = 0, $expected = 0)
  {
    $filter = new AtLeast($number);
    $result = $filter->filter($value);

    $this->assertSame($expected, $result);
  }

  public static function filterWithNumberProvider()
  {
    return [
      // Value is selected
      [-1, -5, -1],
      [-1.5, -10, -1.5],
      [-500_000, -500_001, -500_000],
      [-500.321654, -500.6, -500.321654],
      [10, 0, 10],
      [5, 1, 5],
      [+2.5, 2, +2.5],
      // Number is selected
      [-1, 11, 11],
      [-1.5, 2.5, 2.5],
      [-500_000, -400_000, -400_000],
      [-500.321654, 0, 0],
      [0, 10, 10],
      [10, 10, 10],
      [+1.5, 2, 2],
    ];
  }

  #[DataProvider('preconditionProvider')]
  public function testPrecondition(int|float $minimum, mixed $value, bool $expected): void
  {
    $this->assertSame($expected, (new AtLeast($minimum))->precondition($value));
  }

  public static function preconditionProvider(): array
  {
    return [
      'just below'                 => [10, 9, true],
      'equal'                      => [10, 10, false],
      'just above'                 => [10, 11, false],
      'float just below'           => [10, 9.999, true],
      'float equal to int'         => [10, 10.0, false],
      'float minimum, int below'   => [1.5, 1, true],
      'float minimum, int above'   => [1.5, 2, false],
      'negative minimum, below'    => [-10, -11, true],
      'negative minimum, above'    => [-10, -9, false],
      'negative zero vs zero'      => [0, -0.0, false],
      'negative infinity'          => [0, -INF, true],
      'infinity'                   => [0, INF, false],
      'nan is never below'         => [0, NAN, false],
      'int min'                    => [0, PHP_INT_MIN, true],
      'int max minimum'            => [PHP_INT_MAX, PHP_INT_MAX - 1, true],
      'numeric string ignored'     => [10, '5', false],
      'float string ignored'       => [10, '5.5', false],
      'null ignored'               => [10, null, false],
      'false ignored'              => [10, false, false],
      'true ignored'               => [10, true, false],
      'stringable ignored'         => [10, new Label('5'), false],
      'enum ignored'               => [10, Suit::Hearts, false],
      'array ignored'              => [10, [5], false],
      'default minimum, negative'  => [0, -1, true],
      'default minimum, positive'  => [0, 1, false],
    ];
  }

  public function testDefaultMinimumIsZero(): void
  {
    $filter = new AtLeast();

    $this->assertTrue($filter->precondition(-1));
    $this->assertFalse($filter->precondition(0));
    $this->assertSame(0, $filter->filter(-1));
  }

  #[DataProvider('filterEdgeCasesProvider')]
  public function testFilterEdgeCases(int|float $minimum, int|float $value, int|float $expected): void
  {
    $this->assertSame($expected, (new AtLeast($minimum))->filter($value));
  }

  public static function filterEdgeCasesProvider(): array
  {
    return [
      'raise int'                 => [10, 5, 10],
      'raise negative'            => [10, -5, 10],
      'keep above'                => [10, 15, 15],
      'keep equal'                => [10, 10, 10],
      'raise float to float'      => [1.5, 1.2, 1.5],
      'raise int to float min'    => [1.5, 1, 1.5],
      'raise float to int min'    => [10, 5.5, 10],
      'keep float above'          => [10, 10.5, 10.5],
      'negative minimum'          => [-10, -20, -10],
      'negative minimum, above'   => [-10, -5, -5],
      'negative infinity'         => [0, -INF, 0],
      'int min'                   => [0, PHP_INT_MIN, 0],
      'int max minimum'           => [PHP_INT_MAX, 0, PHP_INT_MAX],
      'tiny float minimum'        => [PHP_FLOAT_EPSILON, 0.0, PHP_FLOAT_EPSILON],
      'scientific minimum'        => [1e3, 999, 1e3],
      'percentage lower bound'    => [0, -0.01, 0],
      'age lower bound'           => [18, 17, 18],
    ];
  }

  #[DataProvider('resultProvider')]
  public function testResultNeverBelowMinimum(int|float $minimum, int|float $value): void
  {
    $filter = new AtLeast($minimum);
    $result = $filter->precondition($value) ? $filter->filter($value) : $value;

    $this->assertGreaterThanOrEqual($minimum, $result);
    $this->assertFalse($filter->precondition($result), 'Precondition must be false after filtering.');
  }

  public static function resultProvider(): array
  {
    $data = [];
    foreach ([-100, -1.5, 0, 0.5, 7, 1e6] as $minimum) {
      foreach ([-1e9, -50, -1, -0.5, 0, 0.5, 1, 7, 50, 1e9] as $value) {
        $data["min $minimum, value $value"] = [$minimum, $value];
      }
    }

    return $data;
  }

  #[DataProvider('stringProvider')]
  public function testStrings(string $bound, string $value, string $expected): void
  {
    $filter = new AtLeast($bound);
    $result = $filter->precondition($value) ? $filter->filter($value) : $value;

    $this->assertSame($expected, $result);
  }

  public static function stringProvider(): array
  {
    return [
      'raise'                         => ['m', 'a', 'm'],
      'keep above'                    => ['m', 'z', 'z'],
      'keep equal'                    => ['m', 'm', 'm'],
      'empty string is lowest'        => ['a', '', 'a'],
      'uppercase sorts before lowercase' => ['a', 'Z', 'a'],
      'byte order, not alphabetical'  => ['b', 'apple', 'b'],
      'numeric strings compare as numbers' => ['9', '10', '10'],
    ];
  }

  #[DataProvider('dateProvider')]
  public function testDates(string $bound, string $value, string $expected): void
  {
    $filter = new AtLeast(new DateTimeImmutable($bound));
    $date   = new DateTimeImmutable($value);
    $result = $filter->precondition($date) ? $filter->filter($date) : $date;

    $this->assertInstanceOf(DateTimeInterface::class, $result);
    $this->assertSame($expected, $result->format('Y-m-d'));
  }

  public static function dateProvider(): array
  {
    return [
      'raise'      => ['2020-01-01', '1999-12-31', '2020-01-01'],
      'keep after' => ['2020-01-01', '2024-06-15', '2024-06-15'],
      'keep equal' => ['2020-01-01', '2020-01-01', '2020-01-01'],
    ];
  }

  public function testMutableDateIsComparedToImmutableBound(): void
  {
    $filter = new AtLeast(new DateTimeImmutable('2020-01-01'));

    $this->assertTrue($filter->precondition(new DateTime('1999-01-01')));
  }

  public function testDateBoundIsCloned(): void
  {
    $bound  = new DateTimeImmutable('2020-01-01');
    $filter = new AtLeast($bound);
    $result = $filter->filter(new DateTimeImmutable('1999-01-01'));

    $this->assertEquals($bound, $result);
    $this->assertNotSame($bound, $result);
  }

  #[DataProvider('incompatibleTypesProvider')]
  public function testIncompatibleTypesAreIgnored(int|float|string|DateTimeInterface $bound, mixed $value): void
  {
    $this->assertFalse((new AtLeast($bound))->precondition($value));
  }

  public static function incompatibleTypesProvider(): array
  {
    return [
      'int bound, null value'       => [5, null],
      'int bound, numeric string'   => [5, '1'],
      'int bound, date'             => [5, new DateTimeImmutable('2000-01-01')],
      'string bound, null value'    => ['m', null],
      'string bound, int value'     => ['m', 0],
      'string bound, stringable'    => ['m', new Label('a')],
      'string bound, enum'          => ['m', Suit::Hearts],
      'date bound, null value'      => [new DateTimeImmutable('2020-01-01'), null],
      'date bound, date string'     => [new DateTimeImmutable('2020-01-01'), '1999-01-01'],
      'date bound, timestamp'       => [new DateTimeImmutable('2020-01-01'), 0],
    ];
  }
}
