<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\UnitTests\Filters;

use Jawira\Sanitizer\Attribute\Replace;
use Jawira\Sanitizer\Exceptions\FilterException;
use Jawira\Sanitizer\Toolbox\Unicode;
use Jawira\SanitizerTests\Dummies\Label;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

use function normalizer_is_normalized;

/**
 * @internal
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
#[CoversClass(Replace::class)]
#[UsesClass(Unicode::class)]
class ReplaceTest extends TestCase
{
  #[DataProvider('checkProvider')]
  public function testCheck($value, $expected)
  {
    $filter = new Replace('foo', 'bar');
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
      [' HELLO ', true],
      ['  HELLO   ', true],
      ['Test', true],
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
  public function testFilter($value, $expected)
  {
    $filter = new Replace(' ', '');
    $result = $filter->filter($value);
    $this->assertSame($expected, $result);
  }

  public static function filterProvider()
  {
    return [
      ['Hello World', 'HelloWorld'],
      ['   Hello World  ', 'HelloWorld'],
      ["\tHello World  ", "\tHelloWorld"],
      ['  bob@example.com   ', 'bob@example.com'],
      ['bob  @   example.com', 'bob@example.com'],
      [' bob @ example .com ', 'bob@example.com'],
    ];
  }

  #[DataProvider('removeStringProvider')]
  public function testRemoveString($search, $value, $expected)
  {
    $filter = new Replace($search, '');
    $result = $filter->filter($value);
    $this->assertSame($expected, $result);
  }

  public static function removeStringProvider()
  {
    return [
      ['Hello', 'Hello World. Hello Friend.', ' World.  Friend.'],
      ['world', 'Hello World', 'Hello World'],
      ['niño', 'Hola niño', 'Hola '],
      ['Único', 'Eres Único', 'Eres '],
      ['😷', 'Mood 😷', 'Mood '],
      ['Can', 'Can you open a can?', ' you open a can?'],
    ];
  }

  #[DataProvider('filterCustomProvider')]
  public function testFilterCustom($search, $replace, $value, $expected)
  {
    $filter = new Replace($search, $replace);
    $result = $filter->filter($value);
    $this->assertSame($expected, $result);
  }

  public static function filterCustomProvider()
  {
    return [
      ['World', 'Bob', 'Hello World', 'Hello Bob'],
      ['World', 'Bob', 'Hello World, Hi World', 'Hello Bob, Hi Bob'],
      ['world', 'Bob', 'Hello World', 'Hello World'],
      ['niño', 'nene', 'Hola niño', 'Hola nene'],
      ['Único', 'Única', 'Eres Único', 'Eres Única'],
      ['😷', '🤗', 'Mood 😷', 'Mood 🤗'],
      ['😷', '🤗', 'Mood 😷😷😷😷😷', 'Mood 🤗🤗🤗🤗🤗'],
      ['Can', 'Could', 'Can you open a can?', 'Could you open a can?'],
      ['Benjamín', 'José', "Benjamín pidió una bebida \nde kiwi y fresa.", "José pidió una bebida \nde kiwi y fresa."],
      ['JOSÉ', 'José', "Benjamín pidió una bebida \nde kiwi y fresa.", "Benjamín pidió una bebida \nde kiwi y fresa."],
    ];
  }

  #[DataProvider('removeStringInsensitiveProvider')]
  public function testRemoveStringInsensitive($search, $value, $expected)
  {
    $filter = new Replace($search, '', caseSensitive: false);
    $result = $filter->filter($value);
    $this->assertSame($expected, $result);
  }

  public static function removeStringInsensitiveProvider()
  {
    return [
      ['World', 'Hello World', 'Hello '],
      ['world', 'Hello World', 'Hello '],
      ['niño', 'Hola Niño', 'Hola '],
      ['Único', 'Eres ÚNICO', 'Eres '],
      ['😷', 'Mood 😷', 'Mood '],
      ['Can', 'Can you open a can?', ' you open a ?'],
      ['pidió', "El niño pidió una pizza\ny pidió una bebida.", "El niño  una pizza\ny  una bebida."],
    ];
  }

  #[DataProvider('filterCustomInsensitiveProvider')]
  public function testFilterCustomInsensitive($search, $replace, $value, $expected)
  {
    $filter = new Replace($search, $replace, caseSensitive: false);
    $result = $filter->filter($value);
    $this->assertSame($expected, $result);
  }

  public static function filterCustomInsensitiveProvider()
  {
    return [
      ['del toro', 'del Toro', 'Guillermo del Toro', 'Guillermo del Toro'],
      ['del toro', 'del Toro', 'Guillermo dEl tOrO', 'Guillermo del Toro'],
      ['del toro', 'del Toro', 'Guillermo DEL TORO', 'Guillermo del Toro'],
      ['World', 'Bob', 'Hello World', 'Hello Bob'],
      ['WORLD', 'Bob', 'Hello World', 'Hello Bob'],
      ['NIÑO', 'nene', 'Hola niño', 'Hola nene'],
      ['Único', 'Única', 'Eres único', 'Eres Única'],
      ['😷', '🤗', 'Mood 😷', 'Mood 🤗'],
      ['can', 'Could', 'Can you open a can?', 'Could you open a Could?'],
      ['PIDIÓ', 'compró', "El niño pidió una pizza\ny pidió una bebida.", "El niño compró una pizza\ny compró una bebida."],
    ];
  }

  #[DataProvider('preconditionProvider')]
  public function testPrecondition(mixed $value, bool $expected): void
  {
    $this->assertSame($expected, (new Replace('a', 'b'))->precondition($value));
  }

  public static function preconditionProvider(): array
  {
    return [
      'string' => ['abc', true],
      'int' => [1, false],
      'stringable' => [new Label('abc'), false],
    ];
  }

  /**
   * Search is literal: regex meta-characters and the internal delimiter must
   * be escaped.
   */
  #[DataProvider('literalSearchProvider')]
  public function testSearchIsLiteral(string $search, string $replace, string $value, string $expected): void
  {
    $this->assertSame($expected, (new Replace($search, $replace))->filter($value));
  }

  public static function literalSearchProvider(): array
  {
    return [
      'dot' => ['.', '', 'a.b.c', 'abc'],
      'star' => ['*', 'x', 'a*b', 'axb'],
      'plus' => ['+', ' plus ', '1+1', '1 plus 1'],
      'question mark' => ['?', '', 'why?', 'why'],
      'caret' => ['^', '', 'a^b', 'ab'],
      'dollar' => ['$', 'USD', '$5', 'USD5'],
      'pipe' => ['|', ',', 'a|b|c', 'a,b,c'],
      'parenthesis' => ['(', '[', 'f(x)', 'f[x)'],
      'brackets' => ['[]', '', 'list[]', 'list'],
      'braces' => ['{1}', '', 'a{1}', 'a'],
      'backslash' => ['\\', '/', 'C:\dir\file', 'C:/dir/file'],
      'delimiter' => ['#', '-', 'a#b#c', 'a-b-c'],
      'slash' => ['/', '-', '2026/12/12', '2026-12-12'],
      'dot star' => ['.*', '', 'abc.*', 'abc'],
      'regex-looking text' => ['\d+', 'N', 'match \d+ not 123', 'match N not 123'],
      'null byte' => ["\0", '', "a\0b", 'ab'],
    ];
  }

  #[DataProvider('filterEdgeCasesProvider')]
  public function testFilterEdgeCases(string $search, string $replace, bool $caseSensitive, string $value, string $expected): void
  {
    $this->assertSame($expected, (new Replace($search, $replace, $caseSensitive))->filter($value));
  }

  public static function filterEdgeCasesProvider(): array
  {
    return [
      'case sensitive skips other case' => ['hello', 'bye', true, 'Hello hello', 'Hello bye'],
      'case insensitive' => ['hello', 'bye', false, 'HeLLo hello HELLO', 'bye bye bye'],
      'case insensitive unicode' => ['niño', 'x', false, 'NIÑO Niño niño', 'x x x'],
      'case insensitive greek' => ['αβγ', 'x', false, 'ΑΒΓ', 'x'],
      'case insensitive cyrillic' => ['мир', 'world', false, 'Привет МИР', 'Привет world'],
      'case sensitive unicode' => ['niño', 'x', true, 'NIÑO', 'NIÑO'],
      'non overlapping' => ['aa', 'b', true, 'aaaaa', 'bba'],
      'replace newline' => ["\n", ' ', true, "a\nb\r\nc", "a b\r c"],
      'replace crlf' => ["\r\n", "\n", true, "a\r\nb\r\n", "a\nb\n"],
      'replace tab' => ["\t", '    ', true, "\tcode", '    code'],
      'collapse is not recursive' => ['  ', ' ', true, 'a    b', 'a  b'],
      'replace with longer' => ['&', ' and ', true, 'R&D', 'R and D'],
      'remove word' => [' the', '', true, 'all the words', 'all words'],
      'sharp s' => ['ß', 'ss', true, 'Straße', 'Strasse'],
      'combining sequence' => ["e\u{301}", 'é', true, "cafe\u{301}", 'café'],
      'zero width space' => ["\u{200B}", '', true, "a\u{200B}b", 'ab'],
      'no-break space' => ["\u{00A0}", ' ', true, "10\u{00A0}€", '10 €'],
      'emoji in replace' => [':)', '🙂', true, 'hi :) :)', 'hi 🙂 🙂'],
      'no match' => ['xyz', 'abc', true, 'hello', 'hello'],
      'empty value' => ['a', 'b', true, '', ''],
      'search equals value' => ['all', '', true, 'all', ''],
      'replace with same' => ['a', 'a', true, 'banana', 'banana'],
    ];
  }

  /**
   * Value, search and replace are normalized to NFC, so precomposed and
   * decomposed forms of the same character match each other.
   */
  #[DataProvider('normalizationProvider')]
  public function testNormalization(string $search, string $replace, bool $caseSensitive, string $value, string $expected): void
  {
    $result = (new Replace($search, $replace, $caseSensitive))->filter($value);

    $this->assertSame($expected, $result);
    $this->assertTrue(normalizer_is_normalized($result));
  }

  public static function normalizationProvider(): array
  {
    return [
      'nfc search, nfd value' => ["\u{E9}", 'E', true, "cafe\u{301}", 'cafE'],
      'nfd search, nfc value' => ["e\u{301}", 'E', true, "caf\u{E9}", 'cafE'],
      'nfd replace becomes nfc' => ['e', "e\u{301}", true, 'cafe', "caf\u{E9}"],
      'no match, nfd value becomes nfc' => ['x', 'y', true, "cafe\u{301}", "caf\u{E9}"],
      'case insensitive across forms' => ["\u{E9}", 'x', false, "CAFE\u{301}", 'CAFx'],
      'hangul jamo' => ["\u{AC00}", 'x', true, "\u{1100}\u{1161}", 'x'],
    ];
  }

  public function testInvalidUtf8ValueThrows(): void
  {
    $this->expectException(FilterException::class);
    (new Replace('a', 'b'))->filter("\xff");
  }
}
