<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\UnitTests\Filters;

use Jawira\Sanitizer\Attribute\EmptyStringToNull;
use Jawira\SanitizerTests\Dummies\Label;
use Jawira\SanitizerTests\Dummies\Suit;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(EmptyStringToNull::class)]
class EmptyStringToNullTest extends TestCase
{
  #[DataProvider('checkProvider')]
  public function testCheck($value, $expected)
  {
    $filter = new EmptyStringToNull();
    $result = $filter->precondition($value);

    $this->assertSame($expected, $result);
  }

  public static function checkProvider()
  {
    return [
      ['', true],
      ['a', false],
      [' ', false],
      ['hello-world', false],
      ['10e13', false],
      ['false', false],
      ['HELLO', false],
      ['Test', false],
      ["\t", false],
      [123, false],
      [1.1, false],
      [-123, false],
      [-1.1, false],
      [null, false],
      [true, false],
      [false, false],
      [array(), false],
    ];
  }

  #[DataProvider('filterProvider')]
  public function testFilter($value, $expected)
  {
    $filter = new EmptyStringToNull();
    $result = $filter->filter($value);

    $this->assertSame($expected, $result);
  }

  public static function filterProvider()
  {
    return [
      ['', null],
      ['0', '0'],
      ['-1', '-1'],
      ['Hello world', 'Hello world'],
    ];
  }


  #[DataProvider('notEmptyProvider')]
  public function testPreconditionIsFalseForEverythingButEmptyString(mixed $value): void
  {
    $this->assertFalse((new EmptyStringToNull())->precondition($value));
  }

  #[DataProvider('notEmptyProvider')]
  public function testFilterKeepsNonEmptyValues(mixed $value): void
  {
    $this->assertSame($value, (new EmptyStringToNull())->filter($value));
  }

  public static function notEmptyProvider(): array
  {
    return [
      'space'              => [' '],
      'tab'                => ["\t"],
      'newline'            => ["\n"],
      'null byte'          => ["\0"],
      'no-break space'     => ["\u{00A0}"],
      'zero width space'   => ["\u{200B}"],
      'bom'                => ["\u{FEFF}"],
      'zero string'        => ['0'],
      'false string'       => ['false'],
      'null string'        => ['null'],
      'quotes'             => ['""'],
      'zero'               => [0],
      'zero float'         => [0.0],
      'false'              => [false],
      'null'               => [null],
      'empty array'        => [[]],
      'array of empty'     => [['']],
      'empty stringable'   => [new Label('')],
      'enum'               => [Suit::Hearts],
    ];
  }

  public function testEmptyStringBecomesNull(): void
  {
    $filter = new EmptyStringToNull();

    $this->assertTrue($filter->precondition(''));
    $this->assertNull($filter->filter(''));
    $this->assertFalse($filter->precondition(null));
  }
}
