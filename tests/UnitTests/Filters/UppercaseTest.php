<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\UnitTests\Filters;

use Jawira\Sanitizer\Attribute\Uppercase;
use Jawira\SanitizerTests\Dummies\Label;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Uppercase::class)]
class UppercaseTest extends TestCase
{
  #[DataProvider('checkProvider')]
  public function testCheck($value, $expected)
  {
    $filter = new Uppercase();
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
    $filter = new Uppercase();
    $result = $filter->filter($value);

    $this->assertSame($expected, $result);
  }

  public static function filterProvider()
  {
    return [
      ['', ''],
      ["\t", "\t"],
      ['xxx', 'XXX'],
      ['123', '123'],
      ['3.14', '3.14'],
      ['5e5', '5E5'],
      ['Hello      ', 'HELLO      '],
      ['      Hello', '      HELLO'],
      ['   Hello   ', '   HELLO   '],
      ['Γεια σας', 'ΓΕΙΑ ΣΑΣ'],
      ['prêt-à-porter', 'PRÊT-À-PORTER'],
    ];
  }

  #[DataProvider('preconditionProvider')]
  public function testPrecondition(mixed $value, bool $expected): void
  {
    $this->assertSame($expected, (new Uppercase())->precondition($value));
  }

  public static function preconditionProvider(): array
  {
    return [
      'string'     => ['abc', true],
      'int'        => [1, false],
      'false'      => [false, false],
      'stringable' => [new Label('abc'), false],
    ];
  }

  #[DataProvider('filterEdgeCasesProvider')]
  public function testFilterEdgeCases(string $value, string $expected): void
  {
    $this->assertSame($expected, (new Uppercase())->filter($value));
  }

  public static function filterEdgeCasesProvider(): array
  {
    return [
      'ascii'                => ['string', 'STRING'],
      'mixed'                => ['aBc1@3', 'ABC1@3'],
      'spaced'               => ['a B c', 'A B C'],
      'latin-1'              => ['àéîõü', 'ÀÉÎÕÜ'],
      'umlaut, enye, digits' => ['üñ123', 'ÜÑ123'],
      'y with diaeresis'     => ['ÿ', 'Ÿ'],
      'nordic'               => ['æøå', 'ÆØÅ'],
      'polish'               => ['łódź', 'ŁÓDŹ'],
      'sharp s expands'      => ['straße', 'STRASSE'],
      'fi ligature expands'  => ['ﬁne', 'FINE'],
      'greek'                => ['αβγδ', 'ΑΒΓΔ'],
      'greek final sigma'    => ['ς', 'Σ'],
      'cyrillic'             => ['привет', 'ПРИВЕТ'],
      'fullwidth'            => ['ａｂｃ', 'ＡＢＣ'],
      'titlecase digraph'    => ['ǅ', 'Ǆ'],
      'circled letters'      => ['ⓐⓑ', 'ⒶⒷ'],
      'cjk unchanged'        => ['日本語', '日本語'],
      'emoji unchanged'      => ['😷🐘', '😷🐘'],
      'digits unchanged'     => ['0123456789', '0123456789'],
      'whitespace unchanged' => [" \t\n\r", " \t\n\r"],
      'empty'                => ['', ''],
    ];
  }

  #[DataProvider('filterEdgeCasesProvider')]
  public function testResultHasNoLowercaseLetters(string $value): void
  {
    $this->assertDoesNotMatchRegularExpression('/\p{Ll}/u', (new Uppercase())->filter($value));
  }
}
