<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\UnitTests\Filters;

use Jawira\Sanitizer\Attribute\Ascii;
use Jawira\SanitizerTests\Dummies\Label;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Ascii::class)]
class AsciiTest extends TestCase
{
  #[DataProvider('checkProvider')]
  public function testCheck($value, $expected)
  {
    $filter = new Ascii();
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
      [1.1, false],
      [null, false],
      [true, false],
      [false, false],
      [array(), false],
    ];
  }

  #[DataProvider('filterProvider')]

  public function testFilter($value, $onlyPrintable, $expected)
  {
    $filter = new Ascii($onlyPrintable);
    $result = $filter->filter($value);

    $this->assertSame($expected, $result);
  }

  public static function filterProvider()
  {
    return [
      ['', false, ''],
      ["\t", false, "\t"],
      ["\r\n", false, "\r\n"],
      ["\u{01}A\u{10}B\u{30}C", false, "\u{01}A\u{10}B\u{30}C"],
      ["\t", true, ''],
      ["Foo\nBar", false, "Foo\nBar"],
      ["\r\n", true, ''],
      ["Hello\r\nfriend", true, 'Hellofriend'],
      ["Hello\r\nfriend", false, "Hello\r\nfriend"],
      ["A\u{00}B\u{06}C\u{20}A\u{1A}B\u{1C}C\u{1F}", true, 'ABC ABC'],
      ['Elephpant🐘', false, 'Elephpant'],
      ['xxx', false, 'xxx'],
      ['032', false, '032'],
      ['--032', false, '--032'],
      ['-64 with text', true, '-64 with text'],
      ['123', true, '123'],
      ['3.14', true, '3.14'],
      ['Γεια σας', true, ' '],
      ['H3ll0', true, 'H3ll0'],
      ['Árbol', true, 'rbol'],
      ['1-BRÚ-016', false, '1-BR-016'],
    ];
  }

  #[DataProvider('preconditionProvider')]
  public function testPrecondition(mixed $value, bool $expected): void
  {
    $this->assertSame($expected, (new Ascii())->precondition($value));
  }

  public static function preconditionProvider(): array
  {
    return [
      'invalid utf-8' => ["\xff", true],
      'binary'        => [random_bytes(16), true],
      'int'           => [65, false],
      'stringable'    => [new Label('A'), false],
    ];
  }

  #[DataProvider('filterEdgeCasesProvider')]
  public function testFilterEdgeCases(string $value, bool $onlyPrintable, string $expected): void
  {
    $this->assertSame($expected, (new Ascii($onlyPrintable))->filter($value));
  }

  public static function filterEdgeCasesProvider(): array
  {
    return [
      'accents removed, not transliterated' => ['Café crème', false, 'Caf crme'],
      'diaeresis'                           => ['naïve', false, 'nave'],
      'german'                              => ['Straße', false, 'Strae'],
      'greek'                               => ['Ελληνικά', false, ''],
      'cyrillic'                            => ['Привет, мир', false, ', '],
      'japanese mixed'                      => ['日本語abc', false, 'abc'],
      'emoji'                               => ['I ❤️ PHP 🐘', false, 'I  PHP '],
      'no-break space removed'              => ["a\u{00A0}b", false, 'ab'],
      'zero width space removed'            => ["a\u{200B}b", false, 'ab'],
      'bom removed'                         => ["\u{FEFF}abc", false, 'abc'],
      'smart quotes removed'                => ['“quoted”', false, 'quoted'],
      'en dash removed'                     => ['1–2', false, '12'],
      'invalid utf-8 removed'               => ["a\xffb\x80c", false, 'abc'],
      'latin-1 byte removed'                => ["caf\xe9", false, 'caf'],
      'null byte kept'                      => ["a\0b", false, "a\0b"],
      'null byte removed when printable'    => ["a\0b", true, 'ab'],
      'escape removed when printable'       => ["\e[31mred\e[0m", true, '[31mred[0m'],
      'bell removed when printable'         => ["ding\x07", true, 'ding'],
      'tab removed when printable'          => ["a\tb", true, 'ab'],
      'newline removed when printable'      => ["a\nb", true, 'ab'],
      'escape kept by default'              => ["\e[0m", false, "\e[0m"],
      'url'                                 => ['https://example.com/?q=1&r=2#top', true, 'https://example.com/?q=1&r=2#top'],
      'email'                               => ['bob@example.com', true, 'bob@example.com'],
      'html is not encoded'                 => ['<a href="x">\'y\'</a>', true, '<a href="x">\'y\'</a>'],
      'empty'                               => ['', true, ''],
    ];
  }

  public function testPrintableAsciiIsPreserved(): void
  {
    $printable = implode('', array_map('chr', range(32, 126)));

    $this->assertSame($printable, (new Ascii(false))->filter($printable));
    $this->assertSame($printable, (new Ascii(true))->filter($printable));
  }

  public function testLowControlCharsAreRemovedOnlyWhenPrintable(): void
  {
    $control = implode('', array_map('chr', range(0, 31)));

    $this->assertSame($control, (new Ascii(false))->filter($control));
    $this->assertSame('', (new Ascii(true))->filter($control));
  }

  public function testHighBytesAreAlwaysRemoved(): void
  {
    $high = implode('', array_map('chr', range(128, 255)));

    $this->assertSame('', (new Ascii(false))->filter($high));
    $this->assertSame('', (new Ascii(true))->filter($high));
  }

  #[DataProvider('filterEdgeCasesProvider')]
  public function testResultIsSevenBitClean(string $value, bool $onlyPrintable): void
  {
    $result = (new Ascii($onlyPrintable))->filter($value);

    $this->assertDoesNotMatchRegularExpression('/[\x80-\xFF]/', $result);
    $this->assertTrue(mb_check_encoding($result, 'ASCII'));
  }
}
