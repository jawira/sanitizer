<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\UnitTests\Filters;

use Jawira\Sanitizer\Attribute\StripTags;
use Jawira\SanitizerTests\Dummies\Label;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(StripTags::class)]
class StripTagsTest extends TestCase
{
  #[DataProvider('checkProvider')]

  public function testCheck($value, $expected)
  {
    $filter = new StripTags();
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
    ];
  }

  #[DataProvider('filterProvider')]
  public function testFilter($value = 'Hello <b>world</b>', $allowedTags = [], $expected = 'Hello world')
  {
    $filter = new StripTags($allowedTags);
    $result = $filter->filter($value);

    $this->assertSame($expected, $result);
  }

  public static function filterProvider()
  {
    return [
      ['Abc', [], 'Abc'],
      ['123', [], '123'],
      ['Hello <b>world</b>', [], 'Hello world'],
      ['5 < 10', [], '5 < 10'],
      ['<p>James<br>Bond</p>', [], 'JamesBond'],
      ['<p>James<br>Bond</p>', ['br'], 'James<br>Bond'],
      ['<p>James<br>Bond</p>', ['p'], '<p>JamesBond</p>'],
      ['<p>James<br>Bond</p>', ['p', 'br'], '<p>James<br>Bond</p>'],
      ['Hello <!-- comment --> World', [], 'Hello  World'],
      ['<p>Hello <strong>John</strong></p>', [], 'Hello John'],
      ['<p>Hello <strong>John</strong></p>', ['p', 'br'], '<p>Hello John</p>'],
    ];
  }

  #[DataProvider('preconditionProvider')]
  public function testPrecondition(mixed $value, bool $expected): void
  {
    $this->assertSame($expected, (new StripTags())->precondition($value));
  }

  public static function preconditionProvider(): array
  {
    return [
      'html'       => ['<b>x</b>', true],
      'int'        => [1, false],
      'stringable' => [new Label('<b>x</b>'), false],
    ];
  }

  #[DataProvider('filterEdgeCasesProvider')]
  public function testFilterEdgeCases(string $value, array $allowedTags, string $expected): void
  {
    $this->assertSame($expected, (new StripTags($allowedTags))->filter($value));
  }

  public static function filterEdgeCasesProvider(): array
  {
    return [
      'script tag removed, content kept'  => ['<script>alert(1)</script>Hi', [], 'alert(1)Hi'],
      'style tag'                         => ['<style>p{}</style>text', [], 'p{}text'],
      'php tags removed'                  => ['<?php echo 1; ?>text', [], 'text'],
      'short echo tag removed'            => ['<?= $x ?>text', [], 'text'],
      'img with onerror'                  => ['<img src=x onerror=alert(1)>pic', [], 'pic'],
      'iframe'                            => ['<iframe src="//evil"></iframe>ok', [], 'ok'],
      'link'                              => ['<a href="https://example.com">link</a>', [], 'link'],
      'uppercase tags'                    => ['<B>bold</B>', [], 'bold'],
      'self closing'                      => ['a<br/>b<br />c', [], 'abc'],
      'unclosed tag'                      => ['<b>bold', [], 'bold'],
      'orphan closing tag'                => ['bold</b>', [], 'bold'],
      'multiline tag'                     => ["<p\nclass=\"x\">hi</p>", [], 'hi'],
      'attribute with greater than'       => ['<a title="a>b">x</a>', [], 'x'],
      'nested'                            => ['<div><p><span>deep</span></p></div>', [], 'deep'],
      'comment'                           => ['A <!-- B --> C', [], 'A  C'],
      'empty comment'                     => ['A <!----> B', [], 'A  B'],
      'multiline comment'                 => ["A <!-- B\n C\n D --> E", [], 'A  E'],
      'tag inside comment'                => ['A <!-- <b>B</b> --> C', [], 'A  C'],
      'doctype'                           => ['<!DOCTYPE html>text', [], 'text'],
      'cdata'                             => ['<![CDATA[x]]>y', [], 'y'],
      'greater than alone'                => ['2 > 1', [], '2 > 1'],
      'arrow operators'                   => ['2 > 1 === true ==> $object->property', [], '2 > 1 === true ==> $object->property'],
      'less than followed by space'       => ['1 < 2', [], '1 < 2'],
      'entities are not decoded'          => ['&lt;b&gt;x&lt;/b&gt;', [], '&lt;b&gt;x&lt;/b&gt;'],
      'unicode content'                   => ['<p>Ελληνικά 😷</p>', [], 'Ελληνικά 😷'],
      'allowed tag keeps attributes'      => ['<a href="x" onclick="evil()">link</a>', ['a'], '<a href="x" onclick="evil()">link</a>'],
      'allowed tag is case insensitive'   => ['<B>bold</B>', ['b'], '<B>bold</B>'],
      'allowed self closing'              => ['a<br/>b', ['br'], 'a<br/>b'],
      'allowed and removed mix'           => ['<p><b>x</b><i>y</i></p>', ['b'], '<b>x</b>y'],
      'allowed several'                   => ['<a>1</a><b>2</b><hr><i>3</i>', ['a', 'b', 'hr'], '<a>1</a><b>2</b><hr>3'],
      'allowed tag does not allow script' => ['<b><script>x</script></b>', ['b'], '<b>x</b>'],
      'no tags'                           => ['plain text', [], 'plain text'],
      'empty'                             => ['', ['b'], ''],
    ];
  }

  #[DataProvider('filterEdgeCasesProvider')]
  public function testNoTagsRemainWhenNothingIsAllowed(string $value, array $allowedTags): void
  {
    if ($allowedTags !== []) {
      $this->assertIsString((new StripTags($allowedTags))->filter($value));

      return;
    }

    $this->assertDoesNotMatchRegularExpression('#<[a-z/!?]#i', (new StripTags())->filter($value));
  }
}
