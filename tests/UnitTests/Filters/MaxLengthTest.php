<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\UnitTests\Filters;

use Jawira\Sanitizer\Attribute\MaxLength;
use Jawira\Sanitizer\Enums\LengthMode;
use Jawira\Sanitizer\Exceptions\FilterException;
use Jawira\SanitizerTests\Dummies\Label;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use stdClass;

use function abs;
use function grapheme_strlen;
use function mb_check_encoding;
use function mb_strlen;
use function str_ends_with;
use function str_starts_with;
use function strlen;

/**
 * @see https://www.kermitproject.org/utf8.html
 *
 * @internal
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
#[CoversClass(MaxLength::class)]
class MaxLengthTest extends TestCase
{
  #[DataProvider('checkProvider')]
  public function testCheck($value, $expected)
  {
    $filter = new MaxLength(0);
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
      [new stdClass(), false],
    ];
  }

  #[DataProvider('bytesProvider')]
  public function testFilterWithBytes($value, $length, $expected)
  {
    $filter = new MaxLength(length: $length, mode: LengthMode::Bytes);
    $result = $filter->filter($value);

    $this->assertSame($expected, $result);
    $this->assertLessThanOrEqual(abs($length), strlen($expected));
  }

  public static function bytesProvider()
  {
    return [
      ['Կրնամ ապակի ուտել և ինծի անհանգիստ չըներ։', -10, 'ըներ։'],
      ['Կրնամ ապակի ուտել և ինծի անհանգիստ չըներ։', 10, 'Կրնամ'],
      ['', 10, ''],
      ['', -10, ''],
      ['AAA', 0, ''],
      ['Café', -4, 'afé'],
      ['Café', 4, 'Caf'],
      ['Elephpant', -50, 'Elephpant'],
      ['Elephpant', 50, 'Elephpant'],
      ['Foo Bar Baz', -3, 'Baz'],
      ['Foo Bar Baz', 3, 'Foo'],
      ['Quiere la boca exhausta vid, kiwi, piña y fugaz jamón.', -6, 'amón.'],
      ['Quiere la boca exhausta vid, kiwi, piña y fugaz jamón.', 6, 'Quiere'],
      ['Я можу їсти шкло, й воно мені не пошкодить.', -500, 'Я можу їсти шкло, й воно мені не пошкодить.'],
      ['Я можу їсти шкло, й воно мені не пошкодить.', 500, 'Я можу їсти шкло, й воно мені не пошкодить.'],
      ['ᚠᛇᚻ᛫ᛒᛦᚦ᛫ᚠᚱᚩᚠᚢᚱ᛫ᚠᛁᚱᚪ᛫ᚷᛖᚻᚹᛦᛚᚳᚢᛗ', -3, 'ᛗ'],
      ['ᚠᛇᚻ᛫ᛒᛦᚦ᛫ᚠᚱᚩᚠᚢᚱ᛫ᚠᛁᚱᚪ᛫ᚷᛖᚻᚹᛦᛚᚳᚢᛗ', 3, 'ᚠ'],
      ['お久しぶりですね', -4, 'ね'],
      ['お久しぶりですね', 4, 'お'],
      ['나는 유리를 먹을 수 있어요. 그래도 아프지 않아요', -15, '지 않아요'],
      ['나는 유리를 먹을 수 있어요. 그래도 아프지 않아요', 15, '나는 유리'],
      ['🇧🇪🇧🇪🇧🇪🇧🇪🇧🇪', -5, '🇪'],
      ['🇧🇪🇧🇪🇧🇪🇧🇪🇧🇪', 5, '🇧'],
      ['🎃🎃👻🎃🎃', -3, ''],
      ['🎃🎃👻🎃🎃', 3, ''],
    ];
  }

  #[DataProvider('characterProvider')]
  public function testFilterWithCharacter($value, $length, $expected)
  {
    $filter = new MaxLength(length: $length, mode: LengthMode::Characters);
    $result = $filter->filter($value);

    $this->assertSame($expected, $result);
  }

  public static function characterProvider()
  {
    return [
      ['Կրնամ ապակի ուտել և ինծի անհանգիստ չըներ։', -10, 'իստ չըներ։'],
      ['Կրնամ ապակի ուտել և ինծի անհանգիստ չըներ։', 10, 'Կրնամ ապակ'],
      ['', 10, ''],
      ['', -10, ''],
      ['AAA', 0, ''],
      ['Café', -4, 'Café'],
      ['Café', 4, 'Café'],
      ['Elephpant', -50, 'Elephpant'],
      ['Elephpant', 50, 'Elephpant'],
      ['Foo Bar Baz', -3, 'Baz'],
      ['Foo Bar Baz', 3, 'Foo'],
      ['Quiere la boca exhausta vid, kiwi, piña y fugaz jamón.', -6, 'jamón.'],
      ['Quiere la boca exhausta vid, kiwi, piña y fugaz jamón.', 6, 'Quiere'],
      ['Я можу їсти шкло, й воно мені не пошкодить.', -500, 'Я можу їсти шкло, й воно мені не пошкодить.'],
      ['Я можу їсти шкло, й воно мені не пошкодить.', 500, 'Я можу їсти шкло, й воно мені не пошкодить.'],
      ['ᚠᛇᚻ᛫ᛒᛦᚦ᛫ᚠᚱᚩᚠᚢᚱ᛫ᚠᛁᚱᚪ᛫ᚷᛖᚻᚹᛦᛚᚳᚢᛗ', -3, 'ᚳᚢᛗ'],
      ['ᚠᛇᚻ᛫ᛒᛦᚦ᛫ᚠᚱᚩᚠᚢᚱ᛫ᚠᛁᚱᚪ᛫ᚷᛖᚻᚹᛦᛚᚳᚢᛗ', 3, 'ᚠᛇᚻ'],
      ['お久しぶりですね', -4, 'りですね'],
      ['お久しぶりですね', 4, 'お久しぶ'],
      ['나는 유리를 먹을 수 있어요. 그래도 아프지 않아요', -15, '어요. 그래도 아프지 않아요'],
      ['나는 유리를 먹을 수 있어요. 그래도 아프지 않아요', 15, '나는 유리를 먹을 수 있어요'],
      ['🇧🇪🇧🇪🇧🇪🇧🇪🇧🇪', -5, '🇪🇧🇪🇧🇪'],
      ['🇧🇪🇧🇪🇧🇪🇧🇪🇧🇪', 5, '🇧🇪🇧🇪🇧'],
      ['🎃🎃👻🎃🎃', -3, '👻🎃🎃'],
      ['🎃🎃👻🎃🎃', 3, '🎃🎃👻'],
    ];
  }

  #[DataProvider('graphemeProvider')]
  public function testFilterWithGrapheme($value, $length, $expected)
  {
    $filter = new MaxLength(length: $length, mode: LengthMode::Graphemes);
    $result = $filter->filter($value);

    $this->assertSame($expected, $result);
  }

  public static function graphemeProvider()
  {
    return [
      ['Կրնամ ապակի ուտել և ինծի անհանգիստ չըներ։', -10, 'իստ չըներ։'],
      ['Կրնամ ապակի ուտել և ինծի անհանգիստ չըներ։', 10, 'Կրնամ ապակ'],
      ['', 10, ''],
      ['', -10, ''],
      ['AAA', 0, ''],
      ['Café', -4, 'Café'],
      ['Café', 4, 'Café'],
      ['Elephpant', -50, 'Elephpant'],
      ['Elephpant', 50, 'Elephpant'],
      ['Foo Bar Baz', -3, 'Baz'],
      ['Foo Bar Baz', 3, 'Foo'],
      ['Quiere la boca exhausta vid, kiwi, piña y fugaz jamón.', -6, 'jamón.'],
      ['Quiere la boca exhausta vid, kiwi, piña y fugaz jamón.', 6, 'Quiere'],
      ['Я можу їсти шкло, й воно мені не пошкодить.', -500, 'Я можу їсти шкло, й воно мені не пошкодить.'],
      ['Я можу їсти шкло, й воно мені не пошкодить.', 500, 'Я можу їсти шкло, й воно мені не пошкодить.'],
      ['ᚠᛇᚻ᛫ᛒᛦᚦ᛫ᚠᚱᚩᚠᚢᚱ᛫ᚠᛁᚱᚪ᛫ᚷᛖᚻᚹᛦᛚᚳᚢᛗ', -3, 'ᚳᚢᛗ'],
      ['ᚠᛇᚻ᛫ᛒᛦᚦ᛫ᚠᚱᚩᚠᚢᚱ᛫ᚠᛁᚱᚪ᛫ᚷᛖᚻᚹᛦᛚᚳᚢᛗ', 3, 'ᚠᛇᚻ'],
      ['お久しぶりですね', -4, 'りですね'],
      ['お久しぶりですね', 4, 'お久しぶ'],
      ['나는 유리를 먹을 수 있어요. 그래도 아프지 않아요', -15, '어요. 그래도 아프지 않아요'],
      ['나는 유리를 먹을 수 있어요. 그래도 아프지 않아요', 15, '나는 유리를 먹을 수 있어요'],
      ['🇧🇪🇧🇪🇧🇪🇧🇪🇧🇪🇧🇪🇧🇪', -5, '🇧🇪🇧🇪🇧🇪🇧🇪🇧🇪'],
      ['🇧🇪🇧🇪🇧🇪🇧🇪🇧🇪🇧🇪🇧🇪', 5, '🇧🇪🇧🇪🇧🇪🇧🇪🇧🇪'],
      ['🎃🎃👻🎃🎃', -3, '👻🎃🎃'],
      ['🎃🎃👻🎃🎃', 3, '🎃🎃👻'],
    ];
  }

  #[DataProvider('preconditionProvider')]
  public function testPrecondition(mixed $value, bool $expected): void
  {
    $this->assertSame($expected, (new MaxLength(3))->precondition($value));
  }

  public static function preconditionProvider(): array
  {
    return [
      'string' => ['abcdef', true],
      'int' => [123456, false],
      'stringable' => [new Label('abcdef'), false],
    ];
  }

  public function testDefaultModeIsCharacters(): void
  {
    $this->assertSame('éé', (new MaxLength(2))->filter('ééé'));
  }

  #[DataProvider('modeProvider')]
  public function testModes(string $value, int $length, LengthMode $mode, string $expected): void
  {
    $this->assertSame($expected, (new MaxLength($length, $mode))->filter($value));
  }

  public static function modeProvider(): array
  {
    $decomposed = "e\u{301}"; // e + combining acute accent
    $family = '👨‍👩‍👧';           // man ZWJ woman ZWJ girl

    return [
      'bytes do not split a character' => ['é', 1, LengthMode::Bytes, ''],
      'bytes keep whole character' => ['é', 2, LengthMode::Bytes, 'é'],
      'bytes, 4-byte emoji' => ['😷😷', 5, LengthMode::Bytes, '😷'],
      'characters split combining sequence' => [$decomposed, 1, LengthMode::Characters, 'e'],
      'graphemes keep combining sequence' => [$decomposed, 1, LengthMode::Graphemes, $decomposed],
      'characters split zwj sequence' => [$family, 1, LengthMode::Characters, '👨'],
      'graphemes keep zwj sequence' => [$family, 1, LengthMode::Graphemes, $family],
      'graphemes, skin tone' => ['👍🏽👍🏽', 1, LengthMode::Graphemes, '👍🏽'],
      'characters, skin tone split' => ['👍🏽👍🏽', 1, LengthMode::Characters, '👍'],
      'graphemes, hangul jamo' => ["\u{1100}\u{1161}\u{11A8}x", 1, LengthMode::Graphemes, "\u{1100}\u{1161}\u{11A8}"],
      'characters, crlf' => ["\r\nabc", 1, LengthMode::Characters, "\r"],
      'graphemes, crlf is one grapheme' => ["\r\nabc", 1, LengthMode::Graphemes, "\r\n"],
      'negative bytes' => ['abcdef', -2, LengthMode::Bytes, 'ef'],
      'negative bytes drop partial character' => ['しょう', -4, LengthMode::Bytes, 'う'],
      'negative bytes, character over limit' => ['é', -1, LengthMode::Bytes, ''],
      'negative characters' => ['ñandú', -2, LengthMode::Characters, 'dú'],
      'negative graphemes' => ["ab{$decomposed}", -1, LengthMode::Graphemes, $decomposed],
      'zero, bytes' => ['abc', 0, LengthMode::Bytes, ''],
      'zero, graphemes' => ['abc', 0, LengthMode::Graphemes, ''],
      'exact length kept' => ['abc', 3, LengthMode::Characters, 'abc'],
      'exact negative length kept' => ['abc', -3, LengthMode::Characters, 'abc'],
      'empty string, bytes' => ['', 5, LengthMode::Bytes, ''],
      'empty string, graphemes' => ['', 5, LengthMode::Graphemes, ''],
      'username limit' => ['a_very_long_username', 8, LengthMode::Characters, 'a_very_l'],
    ];
  }

  #[DataProvider('limitProvider')]
  public function testResultNeverExceedsLimit(string $value, int $length): void
  {
    $this->assertLessThanOrEqual($length, strlen((new MaxLength($length, LengthMode::Bytes))->filter($value)));
    $this->assertLessThanOrEqual($length, mb_strlen((new MaxLength($length, LengthMode::Characters))->filter($value)));
    $this->assertLessThanOrEqual($length, grapheme_strlen((new MaxLength($length, LengthMode::Graphemes))->filter($value)));
  }

  #[DataProvider('limitProvider')]
  public function testResultIsPrefixOfValue(string $value, int $length): void
  {
    foreach (LengthMode::cases() as $mode) {
      $result = (new MaxLength($length, $mode))->filter($value);
      $this->assertTrue(str_starts_with($value, $result), "'{$result}' must be a prefix of '{$value}' ({$mode->value}).");
    }
  }

  #[DataProvider('limitProvider')]
  public function testBytesModeKeepsValidUtf8(string $value, int $length): void
  {
    $this->assertTrue(mb_check_encoding((new MaxLength($length, LengthMode::Bytes))->filter($value), 'UTF-8'));
  }

  #[DataProvider('limitProvider')]
  public function testNegativeBytesNeverExceedsLimit(string $value, int $length): void
  {
    $result = (new MaxLength(-$length, LengthMode::Bytes))->filter($value);

    $this->assertLessThanOrEqual($length, strlen($result));
    $this->assertTrue(str_ends_with($value, $result));
    $this->assertTrue(mb_check_encoding($result, 'UTF-8'));
  }

  public static function limitProvider(): array
  {
    $data = [];
    $samples = ['ascii' => 'Hello world', 'latin' => 'Ñandú café', 'cjk' => '日本語のテキスト', 'emoji' => '😷🐘👨‍👩‍👧🇧🇪'];
    foreach ($samples as $name => $sample) {
      foreach ([1, 2, 3, 5, 8, 13] as $length) {
        $data["{$name}, {$length}"] = [$sample, $length];
      }
    }

    return $data;
  }

  public function testFilterRejectsNonStrings(): void
  {
    $this->expectException(FilterException::class);
    (new MaxLength(3))->filter(123456);
  }
}
