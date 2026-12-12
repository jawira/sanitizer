<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\UnitTests\Filters;

use Jawira\Sanitizer\Attribute\ToString;
use Jawira\SanitizerTests\Dummies\Label;
use Jawira\SanitizerTests\Dummies\Suit;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use stdClass;

#[CoversClass(ToString::class)]
class ToStringTest extends TestCase
{
  #[DataProvider('checkProvider')]
  public function testCheck($value, $expected)
  {
    $filter = new ToString();
    $result = $filter->precondition($value);

    $this->assertSame($expected, $result);
  }

  public static function checkProvider()
  {
    $car = new class {
      public function __toString()
      {
        return 'My super CAR';
      }
    };

    return [
      ['', false],
      ['a', false],
      [' ', false],
      ['hello-world', false],
      ['10e13', false],
      ['false', false],
      ["\t", false],
      [123, true],
      [1.1, true],
      [null, true],
      [true, true],
      [false, true],
      [array(), false],
      [new stdClass(), false],
      [$car, true],
    ];
  }

  #[DataProvider('filterProvider')]
  public function testFilter($value, $expected)
  {
    $filter = new ToString();
    $result = $filter->filter($value);

    $this->assertIsString($result);
    $this->assertSame($expected, $result);
  }

  public static function filterProvider()
  {
    $television = new class {
      public function __toString()
      {
        return 'My super TV';
      }
    };

    return [
      [null, ''],
      [true, '1'],
      [false, ''],
      [456, '456'],
      [+456, '456'],
      [-456, '-456'],
      [3.14, '3.14'],
      [-3.14, '-3.14'],
      [3e3, '3000'],
      [3e3, '3000'],
      [$television, 'My super TV'],
    ];
  }

  #[DataProvider('preconditionProvider')]
  public function testPrecondition(mixed $value, bool $expected): void
  {
    $this->assertSame($expected, (new ToString())->precondition($value));
  }

  public static function preconditionProvider(): array
  {
    return [
      'string is already string' => ['abc', false],
      'empty string'             => ['', false],
      'zero'                     => [0, true],
      'negative zero'            => [-0.0, true],
      'int max'                  => [PHP_INT_MAX, true],
      'stringable'               => [new Label('x'), true],
      'empty stringable'         => [new Label(''), true],
      'list'                     => [['a'], false],
      'enum'                     => [Suit::Hearts, false],
      'closure'                  => [fn() => 'x', false],
    ];
  }

  #[DataProvider('filterEdgeCasesProvider')]
  public function testFilterEdgeCases(mixed $value, string $expected): void
  {
    $this->assertSame($expected, (new ToString())->filter($value));
  }

  public static function filterEdgeCasesProvider(): array
  {
    return [
      'zero'               => [0, '0'],
      'negative int'       => [-1, '-1'],
      'int max'            => [PHP_INT_MAX, '9223372036854775807'],
      'int min'            => [PHP_INT_MIN, '-9223372036854775808'],
      'hex literal'        => [0xFF, '255'],
      'float'              => [-1.1, '-1.1'],
      'whole float'        => [1.0, '1'],
      'negative zero'      => [-0.0, '-0'],
      'tenth'              => [0.1, '0.1'],
      'big float'          => [1e25, '1.0E+25'],
      'small float'        => [1e-10, '1.0E-10'],
      'float int boundary' => [1e15, '1.0E+15'],
      'true'               => [true, '1'],
      'false'              => [false, ''],
      'null'               => [null, ''],
      'stringable'         => [new Label('test'), 'test'],
      'empty stringable'   => [new Label(''), ''],
      'unicode stringable' => [new Label('Ελληνικά 😷'), 'Ελληνικά 😷'],
    ];
  }

  public function testInfinity(): void
  {
    $this->assertSame('INF', (new ToString())->filter(INF));
    $this->assertSame('-INF', (new ToString())->filter(-INF));
  }

  public function testFloatToStringIsLocaleIndependent(): void
  {
    $previous = setlocale(LC_NUMERIC, '0');
    setlocale(LC_NUMERIC, 'de_DE.UTF-8', 'de_DE', 'fr_FR.UTF-8', 'fr_FR');
    try {
      $this->assertSame('3.14', (new ToString())->filter(3.14));
    } finally {
      setlocale(LC_NUMERIC, $previous);
    }
  }

  #[DataProvider('filterEdgeCasesProvider')]
  public function testPreconditionIsFalseAfterFilter(mixed $value): void
  {
    $filter = new ToString();

    $this->assertFalse($filter->precondition($filter->filter($value)));
  }
}
