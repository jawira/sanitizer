<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\UnitTests\Filters;

use Jawira\Sanitizer\Attribute\ToInt;
use Jawira\SanitizerTests\Dummies\Label;
use Jawira\SanitizerTests\Dummies\Suit;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\WithoutErrorHandler;
use PHPUnit\Framework\TestCase;
use stdClass;
use const E_WARNING;
use const PHP_VERSION;
use function restore_error_handler;
use function set_error_handler;
use function version_compare;

#[CoversClass(ToInt::class)]
class ToIntTest extends TestCase
{
  #[DataProvider('checkProvider')]
  public function testCheck($value, $expected)
  {
    $filter = new ToInt();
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
      [1.1, true],
      [-123, false],
      [-1.1, true],
      [0, false],
      [null, true],
      [true, true],
      [false, true],
      [array(), true],
      [array('foo'), true],
      [new stdClass(), false],
    ];
  }

  #[DataProvider('filterProvider')]
  public function testFilter($value, $expected)
  {
    $filter = new ToInt();
    $result = $filter->filter($value);

    $this->assertSame($expected, $result);
  }

  public static function filterProvider()
  {
    return [
      [null, 0],
      [false, 0],
      [true, 1],
      [8.0, 8],
      [8.1, 8],
      [-80.1, -80],
      [-80.1, -80],
      ['', 0],
      ['1Way', 1],
      ['noWay', 0],
      ['15', 15],
      ['-15', -15],
      ['70.99', 70],
      ['-70.99', -70],
      ['15.50', 15],
      ['-15.50', -15],
      ['013', 13],
      ['+013', 13],
      ['-013', -13],
      ['5E3', 5000],
      ['1e10', 10_000_000_000],
      ['0x1A', 0],
      ['420000000000000000000', 9223372036854775807],
      ['0b10011', 0], // no binary support
      [[], 0],
      [['foo'], 1],
    ];
  }

  #[DataProvider('filterWithBaseProvider')]
  public function testFilterWithBase($value, $base, $expected)
  {
    $filter = new ToInt($base);
    $result = $filter->filter($value);

    $this->assertIsInt($result);
    $this->assertSame($expected, $result);
  }

  public static function filterWithBaseProvider()
  {
    return [
      // No strings, base has no effect
      [null, 2, 0],
      [false, 2, 0],
      [true, 2, 1],
      [8.0, 2, 8],
      [8.1, 2, 8],
      [-80.1, 2, -80],
      [-80.1, 2, -80],
      [[], 2, 0],
      [['foo'], 2, 1],
      // Base only works with strings
      ['', 8, 0],
      ['1Way', 8, 1],
      ['noWay', 8, 0],
      ['10011', 2, 19],
      ['0b10011', 2, 19],
      ['013', 8, 11],
      ['+013', 8, 11],
      ['-013', 8, -11],
      ['1e10', 10, 10_000_000_000],
      ['0x1A', 10, 0],
      ['0x1A', 16, 26],
      ['420000000000000000000', 10, 9223372036854775807],
      // Auto-mode
      ['', 0, 0],
      ['1Way', 0, 1],
      ['noWay', 0, 0],
      ['013', 0, 11],
      ['+013', 0, 11],
      ['-013', 0, -11],
      ['1e10', 0, 1], // auto mode disables scientific
      ['0x1a', 0, 26],
      ['0x1A', 0, 26],
      ['420000000000000000000', 0, 9223372036854775807],
    ];
  }

  /**
   * Floats out of int range are not representable as int.
   *
   * Since PHP 8.5 casting them triggers a warning, previous versions cast silently.
   * In both cases the result is platform dependent (undefined behavior).
   */
  #[DataProvider('filterNonRepresentableFloatProvider')]
  #[WithoutErrorHandler]
  public function testFilterNonRepresentableFloat(float $value, int $base, int $expected): void
  {
    $warnings = [];
    set_error_handler(static function (int $errno, string $errstr) use (&$warnings): bool {
      $warnings[] = $errstr;

      return true;
    }, E_WARNING);

    try {
      $result = (new ToInt($base))->filter($value);
    } finally {
      restore_error_handler();
    }

    $this->assertSame($expected, $result);
    if (version_compare(PHP_VERSION, '8.5.0', '>=')) {
      $this->assertSame(['The float 4.2E+20 is not representable as an int, cast occurred'], $warnings);
    } else {
      $this->assertSame([], $warnings);
    }
  }

  public static function filterNonRepresentableFloatProvider(): array
  {
    // Big value is stored as 4.2E+20, hence it's considered float.
    return [
      'default base' => [420000000000000000000, 10, -4275113695319687168],
      'base 2'       => [420000000000000000000, 2, -4275113695319687168],
    ];
  }

  #[DataProvider('preconditionProvider')]
  public function testPrecondition(mixed $value, bool $expected): void
  {
    $this->assertSame($expected, (new ToInt())->precondition($value));
  }

  public static function preconditionProvider(): array
  {
    return [
      'int max is already int' => [PHP_INT_MAX, false],
      'int min is already int' => [PHP_INT_MIN, false],
      'negative zero float'    => [-0.0, true],
      'numeric string'         => ['42', true],
      'empty string'           => ['', true],
      'nested array'           => [[[1]], true],
      'stringable object'      => [new Label('42'), false],
      'enum'                   => [Suit::Hearts, false],
      'closure'                => [fn() => 42, false],
    ];
  }

  #[DataProvider('filterEdgeCasesProvider')]
  public function testFilterEdgeCases(mixed $value, int $expected): void
  {
    $this->assertSame($expected, (new ToInt())->filter($value));
  }

  public static function filterEdgeCasesProvider(): array
  {
    return [
      'string'                 => ['string', 0],
      'digits'                 => ['123', 123],
      'leading digits'         => ['42abc', 42],
      'trailing digits'        => ['abc42', 0],
      'leading whitespace'     => [" \t\n42", 42],
      'trailing whitespace'    => ['42 ', 42],
      'negative string'        => ['-1', -1],
      'positive sign'          => ['+7', 7],
      'negative zero string'   => ['-0', 0],
      'leading zeros'          => ['007', 7],
      'float string'           => ['1.23', 1],
      'negative float string'  => ['-1.99', -1],
      'scientific string'      => ['1e3', 1000],
      'negative exponent'      => ['5e-1', 0],
      'hex string base 10'     => ['0x1A', 0],
      'octal string base 10'   => ['012', 12],
      'thousands separator'    => ['1,000', 1],
      'overflow string'        => ['9999999999999999999', PHP_INT_MAX],
      'underflow string'       => ['-9999999999999999999', PHP_INT_MIN],
      'int max string'         => ['9223372036854775807', PHP_INT_MAX],
      'empty string'           => ['', 0],
      'fullwidth digits'       => ['４２', 0],
      'float'                  => [1.23, 1],
      'float truncated'        => [3.99, 3],
      'negative float'         => [-3.99, -3],
      'negative zero float'    => [-0.0, 0],
      'tiny float'             => [PHP_FLOAT_EPSILON, 0],
      'whole float'            => [1e15, 1000000000000000],
      'true'                   => [true, 1],
      'false'                  => [false, 0],
      'null'                   => [null, 0],
      'empty array'            => [[], 0],
      'non-empty array'        => [[0], 1],
      'map'                    => [['a' => 'b'], 1],
    ];
  }

  #[DataProvider('baseProvider')]
  public function testFilterWithMoreBases(int $base, string $value, int $expected): void
  {
    $this->assertSame($expected, (new ToInt($base))->filter($value));
  }

  public static function baseProvider(): array
  {
    return [
      'binary'                  => [2, '101', 5],
      'binary stops at invalid' => [2, '102', 2],
      'binary with prefix'      => [2, '0b101', 5],
      'octal'                   => [8, '777', 511],
      'octal invalid digit'     => [8, '8', 0],
      'hex'                     => [16, '1A', 26],
      'hex lowercase'           => [16, 'ff', 255],
      'hex with prefix'         => [16, '0x1A', 26],
      'hex uppercase prefix'    => [16, '0X1A', 26],
      'hex negative'            => [16, '-ff', -255],
      'base 36'                 => [36, 'z', 35],
      'base 36 word'            => [36, 'php', 33037],
      'auto decimal'            => [0, '42', 42],
      'auto hex'                => [0, '0x1A', 26],
      'auto octal'              => [0, '012', 10],
      'auto binary'             => [0, '0b11', 3],
      'auto negative hex'       => [0, '-0x10', -16],
    ];
  }

  #[DataProvider('baseIgnoredProvider')]
  public function testBaseIsIgnoredForNonStrings(mixed $value, int $expected): void
  {
    $this->assertSame($expected, (new ToInt(16))->filter($value));
  }

  public static function baseIgnoredProvider(): array
  {
    return [
      'float' => [10.5, 10],
      'true'  => [true, 1],
      'null'  => [null, 0],
      'array' => [[1, 2], 1],
    ];
  }

  #[DataProvider('filterEdgeCasesProvider')]
  public function testPreconditionIsFalseAfterFilter(mixed $value): void
  {
    $filter = new ToInt();

    $this->assertFalse($filter->precondition($filter->filter($value)));
  }
}
