<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\UnitTests\Filters;

use Jawira\Sanitizer\Attribute\NullIf;
use Jawira\Sanitizer\Exceptions\FilterException;
use Jawira\SanitizerTests\Dummies\Label;
use Jawira\SanitizerTests\Dummies\Suit;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use stdClass;

use function pi;

/**
 * @internal
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
#[CoversClass(NullIf::class)]
class NullIfTest extends TestCase
{
  #[DataProvider('matchProvider')]
  public function testMatchingValueBecomesNull(mixed $values, mixed $value): void
  {
    $filter = new NullIf($values);

    $this->assertTrue($filter->precondition($value));
    $this->assertNull($filter->filter($value));
  }

  public static function matchProvider(): array
  {
    return [
      'empty string' => ['', ''],
      'string' => ['N/A', 'N/A'],
      'int' => [0, 0],
      'negative int' => [-1, -1],
      'float' => [1.5, 1.5],
      'zero float' => [0.0, 0.0],
      'pi' => [M_PI, M_PI],
      'pi function matches constant' => [M_PI, pi()],
      'negative zero matches zero' => [0.0, -0.0],
      'true' => [true, true],
      'false' => [false, false],
      'array, first' => [['N/A', '-', ''], 'N/A'],
      'array, middle' => [['N/A', '-', ''], '-'],
      'array, last' => [['N/A', '-', ''], ''],
      'array, mixed types' => [['none', 0, false], 0],
      'array with keys' => [['a' => 'x', 'b' => 'y'], 'y'],
      'single item array' => [['-'], '-'],
    ];
  }

  #[DataProvider('noMatchProvider')]
  public function testOtherValuesAreKept(mixed $values, mixed $value): void
  {
    $filter = new NullIf($values);

    $this->assertFalse($filter->precondition($value));
    $this->assertSame($value, $filter->filter($value));
  }

  public static function noMatchProvider(): array
  {
    return [
      'space is not empty' => ['', ' '],
      'null' => ['', null],
      'zero is not empty string' => ['', 0],
      'false is not empty string' => ['', false],
      'empty array' => ['', []],
      'array of empty' => ['', ['']],
      'empty stringable' => ['', new Label('')],
      'enum' => ['Hearts', Suit::Hearts],
      'case sensitive' => ['N/A', 'n/a'],
      'string vs int' => [0, '0'],
      'int vs string' => ['0', 0],
      'int vs float' => [1, 1.0],
      'float vs int' => [1.0, 1],
      'rounded pi' => [M_PI, 3.14],
      'true vs 1' => [true, 1],
      'false vs 0' => [false, 0],
      'array, not inside' => [['N/A', '-'], 'none'],
      'array, strict' => [[0, 1], '1'],
    ];
  }

  #[DataProvider('invalidProvider')]
  public function testInvalidValuesThrow(mixed $values, string $message): void
  {
    $this->expectException(FilterException::class);
    $this->expectExceptionMessage($message);

    new NullIf($values);
  }

  public static function invalidProvider(): array
  {
    return [
      'empty array' => [[], 'NullIf values cannot be empty.'],
      'nan' => [NAN, 'NullIf values cannot be NAN.'],
      'nan in array' => [['a', NAN], 'NullIf values cannot be NAN.'],
      'null in array' => [['a', null], 'NullIf values must be scalars.'],
      'array in array' => [['a', ['b']], 'NullIf values must be scalars.'],
      'object in array' => [[new stdClass()], 'NullIf values must be scalars.'],
      'enum in array' => [[Suit::Hearts], 'NullIf values must be scalars.'],
    ];
  }

  public function testNanIsKept(): void
  {
    $filter = new NullIf(0.0);

    $this->assertFalse($filter->precondition(NAN));
    $this->assertNan($filter->filter(NAN));
  }

  public function testIsIdempotent(): void
  {
    $filter = new NullIf(['N/A', '-']);

    $once = $filter->filter('N/A');

    $this->assertNull($once);
    $this->assertNull($filter->filter($once));
  }
}
