<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\UnitTests\Filters;

use Jawira\Sanitizer\Attribute\Trim;
use Jawira\Sanitizer\Enums\Side;
use Jawira\SanitizerTests\Dummies\Label;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use stdClass;

#[CoversClass(Trim::class)]
class TrimTest extends TestCase
{
  #[DataProvider('checkProvider')]
  public function testCheck($value, $expected)
  {
    $filter = new Trim();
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
      [array(), false],
      [new stdClass(), false],
    ];
  }

  #[DataProvider('filterProvider')]
  public function testFilter($value, $direction, $expected)
  {
    $filter = new Trim(side: $direction);
    $result = $filter->filter($value);
    $this->assertSame($expected, $result);
  }

  public static function filterProvider()
  {
    return [
      ['', Side::Both, ''],
      ["\t", Side::Both, ''],
      ["\r\n", Side::Both, ''],
      ['xxx', Side::Both, 'xxx'],
      ['123', Side::Both, '123'],
      ['5e5', Side::Both, '5e5'],
      ['      Hello', Side::Both, 'Hello'],
      ['   Hello   ', Side::Both, 'Hello'],
      ['Hello      ', Side::Both, 'Hello'],
      ['      Hello', Side::Left, 'Hello'],
      ['   Hello   ', Side::Left, 'Hello   '],
      ['Hello      ', Side::Left, 'Hello      '],
      ['      Hello', Side::Right, '      Hello'],
      ['   Hello   ', Side::Right, '   Hello'],
      ['Hello      ', Side::Right, 'Hello'],
    ];
  }

  #[DataProvider('preconditionProvider')]
  public function testPrecondition(mixed $value, bool $expected): void
  {
    $this->assertSame($expected, (new Trim())->precondition($value));
  }

  public static function preconditionProvider(): array
  {
    return [
      'string'     => [' a ', true],
      'int'        => [123, false],
      'float'      => [1.23, false],
      'list'       => [['Foo'], false],
      'stringable' => [new Label(' a '), false],
    ];
  }

  #[DataProvider('defaultProvider')]
  public function testDefaultCharacters(string $value, string $expected): void
  {
    $this->assertSame($expected, (new Trim())->filter($value));
  }

  public static function defaultProvider(): array
  {
    return [
      'ascii, no whitespace'        => ['string', 'string'],
      'empty string'                => ['', ''],
      'only ascii whitespace'       => ["   \n\t   ", ''],
      'null byte'                   => ["\0abc\0", 'abc'],
      'vertical tab'                => ["\x0Babc\x0B", 'abc'],
      'carriage return'             => ["\r\nabc\r\n", 'abc'],
      'inner whitespace kept'       => ['  a  b  ', 'a  b'],
      'form feed is not trimmed'    => ["\fabc\f", "\fabc\f"],
      'cyrillic'                    => ['   Зенд   ', 'Зенд'],
      'cyrillic, no spaces'         => ['Расчет', 'Расчет'],
      'slash'                       => ['/', '/'],
      'no-break space is not trimmed' => ["\u{00A0}foo\u{00A0}", "\u{00A0}foo\u{00A0}"],
      'em space is not trimmed'     => ["\u{2003}foo\u{2003}", "\u{2003}foo\u{2003}"],
      'bom is not trimmed'          => ["\u{FEFF}foo", "\u{FEFF}foo"],
      'emoji'                       => [' 😷 ', '😷'],
    ];
  }

  #[DataProvider('charactersProvider')]
  public function testCustomCharacters(string $characters, Side $side, string $value, string $expected): void
  {
    $this->assertSame($expected, (new Trim($characters, $side))->filter($value));
  }

  public static function charactersProvider(): array
  {
    return [
      'slashes'                     => ['/', Side::Both, '/path/to/', 'path/to'],
      'trailing slash'              => ['/', Side::Right, '/path/to/', '/path/to'],
      'leading zeros'               => ['0', Side::Left, '000123', '123'],
      'leading zeros keep inner'    => ['0', Side::Left, '000102030', '102030'],
      'trailing zeros'              => ['0', Side::Right, '1.500', '1.5'],
      'several chars'               => ['xyz', Side::Both, 'xxhixyz', 'hi'],
      'special chars'               => ['@&*', Side::Both, '@&*Foo*&@', 'Foo'],
      'range'                       => ['a..z', Side::Both, 'abcHELLOxyz', 'HELLO'],
      'digit range'                 => ['0..9', Side::Both, '123abc456', 'abc'],
      'quotes'                      => ['"\'', Side::Both, '"\'quoted\'"', 'quoted'],
      'punctuation'                 => ['.!?', Side::Right, 'Hello?!...', 'Hello'],
      'space only keeps tabs'       => [' ', Side::Both, " \tfoo\t ", "\tfoo\t"],
      'empty characters'            => ['', Side::Both, '  foo  ', '  foo  '],
      'everything trimmed'          => ['ab', Side::Both, 'abba', ''],
      'nothing to trim'             => ['x', Side::Both, 'foo', 'foo'],
    ];
  }

  #[DataProvider('sideProvider')]
  public function testSides(Side $side, string $expected): void
  {
    $this->assertSame($expected, (new Trim(side: $side))->filter(" \t foo bar \n "));
  }

  public static function sideProvider(): array
  {
    return [
      'both'  => [Side::Both, 'foo bar'],
      'left'  => [Side::Left, "foo bar \n "],
      'right' => [Side::Right, " \t foo bar"],
    ];
  }

  public function testLeftThenRightEqualsBoth(): void
  {
    $value = "\t\n  Hello World  \r\n";
    $left = (new Trim(side: Side::Left))->filter($value);
    $leftRight = (new Trim(side: Side::Right))->filter($left);

    $this->assertSame((new Trim())->filter($value), $leftRight);
  }
}
