<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\UnitTests\Filters;

use Jawira\Sanitizer\Attribute\Title;
use Jawira\SanitizerTests\Dummies\Label;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Title::class)]
class TitleTest extends TestCase
{
  #[DataProvider('checkProvider')]
  public function testCheck($value, $expected)
  {
    $filter = new Title();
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
    $filter = new Title();
    $result = $filter->filter($value);

    $this->assertSame($expected, $result);
  }

  public static function filterProvider()
  {
    return [
      ['', ''],
      ["\t", "\t"],
      ['xxx', 'Xxx'],
      ['123', '123'],
      ['3.14', '3.14'],
      ['5e5', '5E5'],
      ['foo   bar   baz', 'Foo   Bar   Baz'],
      [' need4speed ', ' Need4Speed '],
      ["   FOO\tBAR   ", "   Foo\tBar   "],
      ["foo\nbar", "Foo\nBar"],
      ['Hello world', 'Hello World'],
      ['Hello World', 'Hello World'],
      ['hello world', 'Hello World'],
      ['heLLo worLd', 'Hello World'],
      ['HELLO WORLD', 'Hello World'],
      ['Γεια σας', 'Γεια Σας'],
      ['prêt-à-porter', 'Prêt-À-Porter'],
      ['Loin, très loin, au delà des monts Mots.', 'Loin, Très Loin, Au Delà Des Monts Mots.'],
    ];
  }

  #[DataProvider('preconditionProvider')]
  public function testPrecondition(mixed $value, bool $expected): void
  {
    $this->assertSame($expected, (new Title())->precondition($value));
  }

  public static function preconditionProvider(): array
  {
    return [
      'string'     => ['abc', true],
      'int'        => [123, false],
      'float'      => [123.456, false],
      'stringable' => [new Label('abc'), false],
    ];
  }

  #[DataProvider('filterEdgeCasesProvider')]
  public function testFilterEdgeCases(string $value, string $expected): void
  {
    $this->assertSame($expected, (new Title())->filter($value));
  }

  public static function filterEdgeCasesProvider(): array
  {
    return [
      'single word'           => ['string', 'String'],
      'mixed'                 => ['aBc1@3', 'Abc1@3'],
      'single letters'        => ['A b C', 'A B C'],
      'shouting'              => ['HELLO WORLD', 'Hello World'],
      'sentence'              => ['Upper CASE and lowerCase Words WRITTEN', 'Upper Case And Lowercase Words Written'],
      'already title'         => ['This Should Stay The Same', 'This Should Stay The Same'],
      'hyphenated'            => ['jean-luc picard', 'Jean-Luc Picard'],
      'underscore'            => ['snake_case', 'Snake_Case'],
      'dot'                   => ['www.example.com', 'Www.example.com'],
      'tabs and newlines'     => ["hello\tworld\nfoo", "Hello\tWorld\nFoo"],
      'multiple spaces'       => ['a   b', 'A   B'],
      'leading spaces'        => ['   bob', '   Bob'],
      'accented first letter' => ['élan vital', 'Élan Vital'],
      'enye'                  => ['ñandú', 'Ñandú'],
      'cyrillic'              => ['привет мир', 'Привет Мир'],
      'greek'                 => ['γεια σας', 'Γεια Σας'],
      'titlecase digraph'     => ['ǆemal', 'ǅemal'],
      'fullwidth'             => ['ａｂｃ ｄｅｆ', 'Ａｂｃ Ｄｅｆ'],
      'cjk unchanged'         => ['日本語 テキスト', '日本語 テキスト'],
      'emoji first'           => ['😷 mask', '😷 Mask'],
      'digits first'          => ['123 go', '123 Go'],
      'empty'                 => ['', ''],
    ];
  }
}
