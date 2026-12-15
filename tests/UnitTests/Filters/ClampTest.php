<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\UnitTests\Filters;

use DateTime;
use DateTimeImmutable;
use DateTimeInterface;
use Jawira\Sanitizer\Attribute\Clamp;
use Jawira\Sanitizer\Exceptions\FilterException;
use Jawira\Sanitizer\Toolbox\Comparison;
use Jawira\SanitizerTests\Dummies\Label;
use Jawira\SanitizerTests\Dummies\Suit;
use LogicException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use TypeError;

/**
 * @internal
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
#[CoversClass(Clamp::class)]
#[UsesClass(Comparison::class)]
class ClampTest extends TestCase
{
  #[DataProvider('preconditionProvider')]
  public function testPrecondition(float|int $min, float|int $max, mixed $value, bool $expected): void
  {
    $this->assertSame($expected, (new Clamp($min, $max))->precondition($value));
  }

  public static function preconditionProvider(): array
  {
    return [
      'just below' => [0, 10, -1, true],
      'equal to min' => [0, 10, 0, false],
      'inside' => [0, 10, 5, false],
      'equal to max' => [0, 10, 10, false],
      'just above' => [0, 10, 11, true],
      'float just below' => [0, 10, -0.001, true],
      'float just above' => [0, 10, 10.001, true],
      'float equal to int min' => [0, 10, 0.0, false],
      'float equal to int max' => [0, 10, 10.0, false],
      'float bounds, int below' => [1.5, 2.5, 1, true],
      'float bounds, int above' => [1.5, 2.5, 3, true],
      'float bounds, inside' => [1.5, 2.5, 2, false],
      'same bounds, equal' => [5, 5, 5, false],
      'same bounds, below' => [5, 5, 4, true],
      'same bounds, above' => [5, 5, 6, true],
      'negative zero vs zero' => [0, 0, -0.0, false],
      'negative infinity' => [0, 10, -INF, true],
      'infinity' => [0, 10, INF, true],
      'nan is never outside' => [0, 10, NAN, false],
      'int min' => [0, 10, PHP_INT_MIN, true],
      'int max' => [0, 10, PHP_INT_MAX, true],
      'infinite bounds' => [-INF, INF, PHP_INT_MAX, false],
      'numeric string ignored' => [0, 10, '50', false],
      'float string ignored' => [0, 10, '-5.5', false],
      'null ignored' => [0, 10, null, false],
      'false ignored' => [1, 10, false, false],
      'true ignored' => [5, 10, true, false],
      'stringable ignored' => [0, 10, new Label('50'), false],
      'enum ignored' => [0, 10, Suit::Spades, false],
      'array ignored' => [0, 10, [50], false],
    ];
  }

  #[DataProvider('filterProvider')]
  public function testFilter(float|int $min, float|int $max, float|int $value, float|int $expected): void
  {
    $this->assertSame($expected, (new Clamp($min, $max))->filter($value));
  }

  public static function filterProvider(): array
  {
    return [
      'raise int' => [0, 10, -5, 0],
      'lower int' => [0, 10, 15, 10],
      'keep inside' => [0, 10, 5, 5],
      'keep min' => [0, 10, 0, 0],
      'keep max' => [0, 10, 10, 10],
      'raise float to float' => [1.5, 2.5, 1.2, 1.5],
      'lower float to float' => [1.5, 2.5, 2.8, 2.5],
      'raise int to float min' => [1.5, 2.5, 1, 1.5],
      'lower int to float max' => [1.5, 2.5, 3, 2.5],
      'raise float to int min' => [0, 10, -0.5, 0],
      'lower float to int max' => [0, 10, 10.5, 10],
      'keep float inside' => [0, 10, 9.5, 9.5],
      'mixed bounds, raise' => [0, 1.5, -1, 0],
      'mixed bounds, lower' => [0, 1.5, 2, 1.5],
      'same bounds, raise' => [5, 5, 1, 5],
      'same bounds, lower' => [5, 5, 9, 5],
      'negative bounds, raise' => [-10, -5, -20, -10],
      'negative bounds, lower' => [-10, -5, 0, -5],
      'negative infinity' => [0, 10, -INF, 0],
      'infinity' => [0, 10, INF, 10],
      'int min' => [0, 10, PHP_INT_MIN, 0],
      'int max' => [0, 10, PHP_INT_MAX, 10],
      'int limits as bounds' => [PHP_INT_MIN, PHP_INT_MAX, 0, 0],
      'percentage, below' => [0, 100, -0.01, 0],
      'percentage, above' => [0, 100, 100.01, 100],
      'age' => [0, 120, 999, 120],
      'php-src int inside' => [1, 3, 2, 2],
      'php-src int below' => [1, 3, 0, 1],
      'php-src int above' => [1, 3, 6, 3],
      'php-src int inside float bounds' => [1.3, 3.4, 2, 2],
      'php-src float inside int bounds' => [1, 3, 2.5, 2.5],
      'php-src float inside float bounds' => [1.3, 3.4, 2.5, 2.5],
      'php-src int below float bounds' => [1.3, 3.4, 0, 1.3],
      'php-src pi inside infinite bounds' => [-INF, INF, M_PI, M_PI],
    ];
  }

  #[DataProvider('nanProvider')]
  public function testNanIsReturnedUnchanged(float|int $min, float|int $max): void
  {
    $filter = new Clamp($min, $max);

    $this->assertFalse($filter->precondition(NAN));
    $this->assertNan($filter->filter(NAN));
  }

  public static function nanProvider(): array
  {
    return [
      'int bounds' => [0, 10],
      'php-src nan value' => [4, 6],
    ];
  }

  #[DataProvider('resultProvider')]
  public function testResultIsAlwaysBetweenBounds(float|int $min, float|int $max, float|int $value): void
  {
    $filter = new Clamp($min, $max);
    $result = $filter->precondition($value) ? $filter->filter($value) : $value;

    $this->assertGreaterThanOrEqual($min, $result);
    $this->assertLessThanOrEqual($max, $result);
    $this->assertFalse($filter->precondition($result), 'Precondition must be false after filtering.');
  }

  public static function resultProvider(): array
  {
    $data = [];
    foreach ([[-100, -1.5], [-1.5, 0], [0, 0], [0, 0.5], [0.5, 7], [7, 1e6]] as [$min, $max]) {
      foreach ([-1e9, -50, -1, -0.5, 0, 0.5, 1, 7, 50, 1e9] as $value) {
        $data["min {$min}, max {$max}, value {$value}"] = [$min, $max, $value];
      }
    }

    return $data;
  }

  #[DataProvider('stringProvider')]
  public function testStrings(string $min, string $max, string $value, string $expected): void
  {
    $filter = new Clamp($min, $max);
    $result = $filter->precondition($value) ? $filter->filter($value) : $value;

    $this->assertSame($expected, $result);
  }

  public static function stringProvider(): array
  {
    return [
      'raise' => ['b', 'y', 'a', 'b'],
      'lower' => ['b', 'y', 'z', 'y'],
      'keep inside' => ['b', 'y', 'm', 'm'],
      'keep min' => ['b', 'y', 'b', 'b'],
      'keep max' => ['b', 'y', 'y', 'y'],
      'empty string is lowest' => ['b', 'y', '', 'b'],
      'uppercase sorts before lowercase' => ['b', 'y', 'Z', 'b'],
      'byte order, not alphabetical' => ['b', 'y', 'yes', 'y'],
      'numeric strings compare as numbers' => ['5', '20', '100', '20'],
      'php-src raise letter' => ['c', 'g', 'a', 'c'],
      'php-src keep letter' => ['c', 'g', 'd', 'd'],
      'php-src raise date string' => ['2025-08-15', '2025-09-15', '2025-08-01', '2025-08-15'],
      'php-src keep date string' => ['2025-08-15', '2025-09-15', '2025-08-20', '2025-08-20'],
    ];
  }

  #[DataProvider('dateProvider')]
  public function testDates(string $min, string $max, string $value, string $expected): void
  {
    $filter = new Clamp(new DateTimeImmutable($min), new DateTimeImmutable($max));
    $date = new DateTimeImmutable($value);
    $result = $filter->precondition($date) ? $filter->filter($date) : $date;

    $this->assertInstanceOf(DateTimeInterface::class, $result);
    $this->assertSame($expected, $result->format('Y-m-d'));
  }

  public static function dateProvider(): array
  {
    return [
      'raise' => ['2020-01-01', '2020-12-31', '1999-12-31', '2020-01-01'],
      'lower' => ['2020-01-01', '2020-12-31', '2024-06-15', '2020-12-31'],
      'keep inside' => ['2020-01-01', '2020-12-31', '2020-06-15', '2020-06-15'],
      'keep min' => ['2020-01-01', '2020-12-31', '2020-01-01', '2020-01-01'],
      'keep max' => ['2020-01-01', '2020-12-31', '2020-12-31', '2020-12-31'],
      'php-src raise' => ['2025-08-15', '2025-09-15', '2025-08-01', '2025-08-15'],
      'php-src keep' => ['2025-08-15', '2025-09-15', '2025-08-20', '2025-08-20'],
    ];
  }

  public function testMutableDateIsComparedToImmutableBounds(): void
  {
    $filter = new Clamp(new DateTimeImmutable('2020-01-01'), new DateTimeImmutable('2020-12-31'));

    $this->assertTrue($filter->precondition(new DateTime('1999-01-01')));
    $this->assertTrue($filter->precondition(new DateTime('2024-01-01')));
    $this->assertFalse($filter->precondition(new DateTime('2020-06-15')));
  }

  public function testMixedDateBoundsAreAllowed(): void
  {
    $filter = new Clamp(new DateTime('2020-01-01'), new DateTimeImmutable('2020-12-31'));

    $this->assertTrue($filter->precondition(new DateTimeImmutable('1999-01-01')));
  }

  public function testDateBoundsAreCloned(): void
  {
    $min = new DateTimeImmutable('2020-01-01');
    $max = new DateTimeImmutable('2020-12-31');
    $filter = new Clamp($min, $max);

    $lower = $filter->filter(new DateTimeImmutable('1999-01-01'));
    $this->assertEquals($min, $lower);
    $this->assertNotSame($min, $lower);

    $upper = $filter->filter(new DateTimeImmutable('2024-01-01'));
    $this->assertEquals($max, $upper);
    $this->assertNotSame($max, $upper);
  }

  #[DataProvider('incompatibleTypesProvider')]
  public function testIncompatibleTypesAreIgnored(DateTimeInterface|float|int|string $min, DateTimeInterface|float|int|string $max, mixed $value): void
  {
    $this->assertFalse((new Clamp($min, $max))->precondition($value));
  }

  public static function incompatibleTypesProvider(): array
  {
    $min = new DateTimeImmutable('2020-01-01');
    $max = new DateTimeImmutable('2020-12-31');

    return [
      'int bounds, null value' => [0, 10, null],
      'int bounds, numeric string' => [0, 10, '99'],
      'int bounds, date' => [0, 10, new DateTimeImmutable('2000-01-01')],
      'string bounds, null value' => ['b', 'y', null],
      'string bounds, int value' => ['b', 'y', 99],
      'string bounds, stringable' => ['b', 'y', new Label('z')],
      'string bounds, enum' => ['b', 'y', Suit::Hearts],
      'date bounds, null value' => [$min, $max, null],
      'date bounds, date string' => [$min, $max, '2024-01-01'],
      'date bounds, timestamp' => [$min, $max, PHP_INT_MAX],
      'php-src null, bounds around zero' => [-1, 1, null],
      'php-src null, positive bounds' => [1, 3, null],
      'php-src null, negative bounds' => [-3, -1, null],
    ];
  }

  #[DataProvider('invalidBoundsProvider')]
  public function testInvalidBoundsThrowException(DateTimeInterface|float|int|string $min, DateTimeInterface|float|int|string $max, string $message): void
  {
    $this->expectException(FilterException::class);
    $this->expectExceptionMessage($message);

    new Clamp($min, $max);
  }

  public static function invalidBoundsProvider(): array
  {
    return [
      'min greater than max' => [10, 0, 'Clamp min must be less than or equal to max.'],
      'float min greater than max' => [1.5, 1.4, 'Clamp min must be less than or equal to max.'],
      'string min greater than max' => ['y', 'b', 'Clamp min must be less than or equal to max.'],
      'date min greater than max' => [new DateTimeImmutable('2021-01-01'), new DateTimeImmutable('2020-01-01'), 'Clamp min must be less than or equal to max.'],
      'nan min' => [NAN, 10, 'Clamp min cannot be NAN.'],
      'nan max' => [0, NAN, 'Clamp max cannot be NAN.'],
      'int and string' => [0, 'z', 'Clamp min and max must be of the same kind.'],
      'string and int' => ['a', 10, 'Clamp min and max must be of the same kind.'],
      'int and date' => [0, new DateTimeImmutable('2020-01-01'), 'Clamp min and max must be of the same kind.'],
      'date and string' => [new DateTimeImmutable('2020-01-01'), '2021-01-01', 'Clamp min and max must be of the same kind.'],
      'php-src nan min' => [NAN, 6, 'Clamp min cannot be NAN.'],
      'php-src nan max' => [6, NAN, 'Clamp max cannot be NAN.'],
      'php-src min greater than max' => [3, 2, 'Clamp min must be less than or equal to max.'],
    ];
  }

  /**
   * Adapted from php-src clamp.phpt: clamp() accepts null and any object as
   * bounds, the sanitizer only accepts numbers, strings and dates.
   */
  #[DataProvider('unsupportedBoundsProvider')]
  public function testUnsupportedBoundsThrowTypeError(mixed $min, mixed $max): void
  {
    $this->expectException(TypeError::class);

    new Clamp($min, $max);
  }

  public static function unsupportedBoundsProvider(): array
  {
    return [
      'php-src null min' => [null, 10],
      'php-src null max' => [5, null],
      'php-src object bounds' => [new RuntimeException('b'), new LogicException('c')],
    ];
  }
}
