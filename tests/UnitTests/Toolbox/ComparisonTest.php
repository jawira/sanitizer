<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\UnitTests\Toolbox;

use DateTime;
use DateTimeImmutable;
use DateTimeInterface;
use Jawira\Sanitizer\Toolbox\Comparison;
use Jawira\SanitizerTests\Dummies\Label;
use Jawira\SanitizerTests\Dummies\Suit;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Comparison::class)]
class ComparisonTest extends TestCase
{
  #[DataProvider('areComparableProvider')]
  public function testAreComparable(mixed $value, int|float|string|DateTimeInterface $bound, bool $expected): void
  {
    $this->assertSame($expected, Comparison::areComparable($value, $bound));
  }

  public static function areComparableProvider(): array
  {
    $date = new DateTimeImmutable('2020-01-01');

    return [
      'int, int'               => [1, 5, true],
      'float, int'             => [1.5, 5, true],
      'int, float'             => [1, 5.5, true],
      'nan, int'               => [NAN, 5, true],
      'string, string'         => ['a', 'b', true],
      'empty string, string'   => ['', 'b', true],
      'immutable, immutable'   => [new DateTimeImmutable(), $date, true],
      'mutable, immutable'     => [new DateTime(), $date, true],
      'numeric string, int'    => ['1', 5, false],
      'null, int'              => [null, 5, false],
      'bool, int'              => [true, 5, false],
      'array, int'             => [[1], 5, false],
      'int, string'            => [1, 'b', false],
      'null, string'           => [null, 'b', false],
      'stringable, string'     => [new Label('a'), 'b', false],
      'enum, string'           => [Suit::Hearts, 'b', false],
      'string, date'           => ['2019-01-01', $date, false],
      'int, date'              => [0, $date, false],
      'null, date'             => [null, $date, false],
    ];
  }
}
