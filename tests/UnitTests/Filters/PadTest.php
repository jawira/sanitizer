<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\UnitTests\Filters;

use Jawira\Sanitizer\Attribute\Pad;
use Jawira\Sanitizer\Enums\Side;
use Jawira\Sanitizer\Exceptions\FilterException;
use Jawira\Sanitizer\Toolbox\Unicode;
use Jawira\SanitizerTests\Dummies\Label;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

use function grapheme_strlen;
use function normalizer_is_normalized;
use function normalizer_normalize;

/**
 * @internal
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
#[CoversClass(Pad::class)]
#[UsesClass(Unicode::class)]
class PadTest extends TestCase
{
  #[DataProvider('checkProvider')]
  public function testCheck($value, $expected)
  {
    $filter = new Pad(0);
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
      ["\t", true],
      [123, false],
      [1.1, false],
      [null, false],
      [true, false],
      [false, false],
      [[], false],
    ];
  }

  #[DataProvider('filterProvider')]
  public function testFilter($value, $length, $expected)
  {
    $filter = new Pad(length: $length);
    $result = $filter->filter($value);
    $this->assertSame($expected, $result);
  }

  public static function filterProvider()
  {
    return [
      ['', 0, ''],
      ["\t", 3, "\t  "],
      ['xxx', 10, 'xxx       '],
      ['123', 8, '123     '],
      ['5e5', 0, '5e5'],
      ['Hello      ', 10, 'Hello      '],
    ];
  }

  #[DataProvider('filterWithPadStringProvider')]
  public function testFilterWithPadString($value, $length, $padString, $expected)
  {
    $filter = new Pad(length: $length, padString: $padString);
    $result = $filter->filter($value);
    $this->assertSame($expected, $result);
  }

  public static function filterWithPadStringProvider()
  {
    return [
      ['', 0, '*', ''],
      ["\t", 3, ' ', "\t  "],
      ['xxx', 10, '-', 'xxx-------'],
      ['123', 8, 'azerty', '123azert'],
      ['5e5', 0, 'x', '5e5'],
      ['Hello      ', 10, 'x', 'Hello      '],
      ['four thousand', 30, '*', 'four thousand*****************'],
      ['one thousand five hundred', 30, '*', 'one thousand five hundred*****'],
      ['Fire', 5, '🔥', 'Fire🔥'],
    ];
  }

  #[DataProvider('filterWithSideProvider')]
  public function testFilterWithSide($value, $length, $side, $expected)
  {
    $filter = new Pad(length: $length, side: $side);
    $result = $filter->filter($value);
    $this->assertSame($expected, $result);
  }

  public static function filterWithSideProvider()
  {
    return [
      // both
      ['', 0, Side::Both, ''],
      ["\t", 3, Side::Both, " \t "],
      ['xxx', 10, Side::Both, '   xxx    '],
      ['123', 8, Side::Both, '  123   '],
      ['5e5', 0, Side::Both, '5e5'],
      ['Hello', 10, Side::Both, '  Hello   '],
      ['Piña', 6, Side::Both, ' Piña '],
      ['🍍', 3, Side::Both, ' 🍍 '],
      // left
      ['', 0, Side::Left, ''],
      ["\t", 3, Side::Left, "  \t"],
      ['xxx', 10, Side::Left, '       xxx'],
      ['123', 8, Side::Left, '     123'],
      ['5e5', 0, Side::Left, '5e5'],
      ['Hello', 10, Side::Left, '     Hello'],
      ['Piña', 6, Side::Left, '  Piña'],
      ['🍍', 3, Side::Left, '  🍍'],
      // right
      ['', 0, Side::Right, ''],
      ["\t", 3, Side::Right, "\t  "],
      ['xxx', 10, Side::Right, 'xxx       '],
      ['123', 8, Side::Right, '123     '],
      ['5e5', 0, Side::Right, '5e5'],
      ['Hello', 10, Side::Right, 'Hello     '],
      ['Piña', 6, Side::Right, 'Piña  '],
      ['🍍', 3, Side::Right, '🍍  '],
    ];
  }

  #[DataProvider('filterWithAllOptionsProvider')]
  public function testFilterWithAllOptions($value, $length, $padString, $side, $expected)
  {
    $filter = new Pad(length: $length, padString: $padString, side: $side);
    $result = $filter->filter($value);
    $this->assertSame($expected, $result);
  }

  public static function filterWithAllOptionsProvider()
  {
    return [
      ['', 0, '*', Side::Left, ''],
      ["\t", 3, ' ', Side::Right, "\t  "],
      ['123', 8, 'azerty', Side::Left, 'azert123'],
      ['68', 3, '0', Side::Left, '068'],
      ['5e5', 0, 'x', Side::Both, '5e5'],
      ['Hello      ', 10, 'x', Side::Right, 'Hello      '],
      ['CREDITS', 30, '-+-', Side::Both, '-+--+--+--+CREDITS-+--+--+--+-'],
      ['DOCUMENTATION', 30, '-+-', Side::Both, '-+--+--+DOCUMENTATION-+--+--+-'],
      ['AUTHOR', 30, '-+-', Side::Both, '-+--+--+--+-AUTHOR-+--+--+--+-'],
      ['Piña', 6, '🍍', Side::Right, 'Piña🍍🍍'],
      ['Piña', 6, '🍍', Side::Left, '🍍🍍Piña'],
      ['Piña', 6, '🍍', Side::Both, '🍍Piña🍍'],
    ];
  }

  #[DataProvider('preconditionProvider')]
  public function testPrecondition(mixed $value, bool $expected): void
  {
    $this->assertSame($expected, (new Pad(5))->precondition($value));
  }

  public static function preconditionProvider(): array
  {
    return [
      'string' => ['abc', true],
      'int' => [42, false],
      'stringable' => [new Label('abc'), false],
    ];
  }

  #[DataProvider('filterEdgeCasesProvider')]
  public function testFilterEdgeCases(int $length, string $padString, Side $side, string $value, string $expected): void
  {
    $this->assertSame($expected, (new Pad($length, $padString, $side))->filter($value));
  }

  public static function filterEdgeCasesProvider(): array
  {
    return [
      'default pads right with space' => [5, ' ', Side::Right, 'abc', 'abc  '],
      'zero fill' => [5, '0', Side::Left, '42', '00042'],
      'zip code' => [5, '0', Side::Left, '1000', '01000'],
      'both even' => [6, '-', Side::Both, 'ab', '--ab--'],
      'both odd' => [5, '-', Side::Both, 'ab', '-ab--'],
      'multi-char pad right' => [5, 'ab', Side::Right, 'x', 'xabab'],
      'multi-char pad truncated' => [4, 'ab', Side::Right, 'x', 'xaba'],
      'multi-char pad left' => [6, '12', Side::Left, 'x', '12121x'],
      'unicode pad string' => [5, 'é', Side::Right, 'a', 'aéééé'],
      'emoji pad string' => [3, '😷', Side::Left, 'a', '😷😷a'],
      'unicode value' => [3, ' ', Side::Right, '日本', '日本 '],
      'combining value is one grapheme' => [3, '.', Side::Right, "a\u{332}", "a\u{332}.."],
      'zwj family is one grapheme' => [3, '.', Side::Right, '👨‍👩‍👧', '👨‍👩‍👧..'],
      'flag is one grapheme' => [2, '.', Side::Left, '🇧🇪', '.🇧🇪'],
      'exact length unchanged' => [3, '-', Side::Both, 'abc', 'abc'],
      'longer value unchanged' => [2, '-', Side::Both, 'abcdef', 'abcdef'],
      'zero length unchanged' => [0, '-', Side::Right, 'abc', 'abc'],
      'negative length unchanged' => [-5, '-', Side::Left, 'abc', 'abc'],
      'empty value' => [3, '*', Side::Right, '', '***'],
      'empty value, both' => [3, '*', Side::Both, '', '***'],
    ];
  }

  #[DataProvider('filterEdgeCasesProvider')]
  public function testResultIsAtLeastLength(int $length, string $padString, Side $side, string $value): void
  {
    $result = (new Pad($length, $padString, $side))->filter($value);

    $this->assertGreaterThanOrEqual($length, grapheme_strlen($result));
  }

  #[DataProvider('filterEdgeCasesProvider')]
  public function testOriginalValueIsKept(int $length, string $padString, Side $side, string $value): void
  {
    $result = (new Pad($length, $padString, $side))->filter($value);

    $this->assertStringContainsString(normalizer_normalize($value), $result);
  }

  #[DataProvider('normalizationProvider')]
  public function testValueIsNormalizedToNfc(int $length, string $value, string $expected): void
  {
    $result = (new Pad($length))->filter($value);

    $this->assertSame($expected, $result);
    $this->assertTrue(normalizer_is_normalized($result));
  }

  public static function normalizationProvider(): array
  {
    return [
      'no padding needed' => [0, "e\u{301}", "\u{E9}"],
      'with padding' => [3, "e\u{301}", "\u{E9}  "],
      'hangul jamo' => [0, "\u{1100}\u{1161}", "\u{AC00}"],
      'already nfc' => [0, "\u{E9}", "\u{E9}"],
    ];
  }

  public function testFilterRejectsNonStrings(): void
  {
    $this->expectException(FilterException::class);
    (new Pad(5))->filter(42);
  }

  #[DataProvider('invalidPadStringProvider')]
  public function testInvalidPadStringThrowsInConstructor(int $length, string $padString, string $message): void
  {
    $this->expectException(FilterException::class);
    $this->expectExceptionMessage($message);

    new Pad($length, $padString);
  }

  public static function invalidPadStringProvider(): array
  {
    return [
      'empty, padding needed' => [10, '', 'Pad padString must not be empty.'],
      'empty, no padding needed' => [0, '', 'Pad padString must not be empty.'],
      'invalid utf-8' => [10, "\xFF", 'Pad padString must be valid UTF-8.'],
      'invalid utf-8, no padding needed' => [0, "\xFF", 'Pad padString must be valid UTF-8.'],
    ];
  }

  public function testPadStringIsNormalizedToNfc(): void
  {
    $result = (new Pad(3, "e\u{301}", Side::Left))->filter('a');

    $this->assertSame("\u{E9}\u{E9}a", $result);
  }
}
