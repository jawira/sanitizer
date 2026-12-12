<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\UnitTests\Filters;

use Jawira\Sanitizer\Attribute\Lowercase;
use Jawira\SanitizerTests\Dummies\Label;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Lowercase::class)]
class LowercaseTest extends TestCase
{
  #[DataProvider('checkProvider')]
  public function testCheck($value, $expected)
  {
    $filter = new Lowercase();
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
  public function testFilter($value, $expected)
  {
    $filter = new Lowercase();
    $result = $filter->filter($value);

    $this->assertSame($expected, $result);
  }

  public static function filterProvider()
  {
    return [
      ['', ''],
      ["\t", "\t"],
      ['xxx', 'xxx'],
      ['123', '123'],
      ['3.14', '3.14'],
      ['5e5', '5e5'],
      ['Hello      ', 'hello      '],
      ['      Hello', '      hello'],
      ['   Hello   ', '   hello   '],
      ['Γεια σας', 'γεια σας'],
      ['Австралия', 'австралия'],
    ];
  }

  #[DataProvider('preconditionProvider')]
  public function testPrecondition(mixed $value, bool $expected): void
  {
    $this->assertSame($expected, (new Lowercase())->precondition($value));
  }

  public static function preconditionProvider(): array
  {
    return [
      'string'     => ['ABC', true],
      'int'        => [1, false],
      'true'       => [true, false],
      'stringable' => [new Label('ABC'), false],
    ];
  }

  #[DataProvider('filterEdgeCasesProvider')]
  public function testFilterEdgeCases(string $value, string $expected): void
  {
    $this->assertSame($expected, (new Lowercase())->filter($value));
  }

  public static function filterEdgeCasesProvider(): array
  {
    return [
      'ascii'                => ['string', 'string'],
      'mixed'                => ['aBc1@3', 'abc1@3'],
      'spaced'               => ['A b C', 'a b c'],
      'shouting'             => ['HELLO WORLD!', 'hello world!'],
      'camel case'           => ['camelCaseString', 'camelcasestring'],
      'latin-1'              => ['ÀÉÎÕÜ', 'àéîõü'],
      'umlaut'               => ['Ü', 'ü'],
      'enye'                 => ['Ñ', 'ñ'],
      'umlaut, enye, digits' => ['ÜÑ123', 'üñ123'],
      'nordic'               => ['ÆØÅ', 'æøå'],
      'polish'               => ['ŁÓDŹ', 'łódź'],
      'turkish dotless'      => ['I', 'i'],
      'capital sharp s'      => ['ẞ', 'ß'],
      'greek'                => ['ΑΒΓΔ', 'αβγδ'],
      'cyrillic'             => ['ПРИВЕТ', 'привет'],
      'armenian'             => ['ԲԱՐԵՎ', 'բարեվ'],
      'georgian mtavruli'    => ['ᲒᲐᲛᲐᲠᲯᲝᲑᲐ', 'გამარჯობა'],
      'fullwidth'            => ['ＡＢＣ', 'ａｂｃ'],
      'titlecase digraph'    => ['ǅ', 'ǆ'],
      'roman numerals'       => ['ⅫⅣ', 'ⅻⅳ'],
      'circled letters'      => ['ⒶⒷ', 'ⓐⓑ'],
      'already lowercase'    => ['ß', 'ß'],
      'cjk unchanged'        => ['日本語', '日本語'],
      'emoji unchanged'      => ['😷🐘', '😷🐘'],
      'digits unchanged'     => ['0123456789', '0123456789'],
      'symbols unchanged'    => ['!@#$%^&*()', '!@#$%^&*()'],
      'whitespace unchanged' => [" \t\n\r", " \t\n\r"],
      'empty'                => ['', ''],
    ];
  }

  #[DataProvider('filterEdgeCasesProvider')]
  public function testLengthInCharactersIsStableForCommonScripts(string $value): void
  {
    $this->assertSame(mb_strlen($value), mb_strlen((new Lowercase())->filter($value)));
  }
}
