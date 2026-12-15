<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\UnitTests\Toolbox;

use Jawira\Sanitizer\Exceptions\FilterException;
use Jawira\Sanitizer\Toolbox\Unicode;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
#[CoversClass(Unicode::class)]
class UnicodeTest extends TestCase
{
  #[DataProvider('normalizeProvider')]
  public function testNormalize(string $value, string $expected): void
  {
    $this->assertSame($expected, Unicode::normalize($value, 'error'));
  }

  public static function normalizeProvider(): array
  {
    return [
      'empty' => ['', ''],
      'ascii' => ['hello', 'hello'],
      'decomposed é' => ["e\u{301}", "\u{E9}"],
      'precomposed é' => ["\u{E9}", "\u{E9}"],
      'hangul jamo' => ["\u{1100}\u{1161}", "\u{AC00}"],
      'emoji' => ['😷', '😷'],
      'mixed sentence' => ["cafe\u{301} cre\u{300}me", "caf\u{E9} cr\u{E8}me"],
    ];
  }

  public function testInvalidUtf8Throws(): void
  {
    $this->expectException(FilterException::class);
    $this->expectExceptionMessage('custom message');
    Unicode::normalize("\xff", 'custom message');
  }
}
