<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\Integration;

use Jawira\Sanitizer\Attribute\EmptyStringToNull;
use Jawira\Sanitizer\Attribute\MaxLength;
use Jawira\Sanitizer\Attribute\Pad;
use Jawira\Sanitizer\Attribute\Replace;
use Jawira\Sanitizer\Attribute\Slug;
use Jawira\Sanitizer\Attribute\Trim;
use Jawira\Sanitizer\Attribute\Uppercase;
use Jawira\Sanitizer\Sanitizer;
use Jawira\Sanitizer\Toolbox\Unicode;
use Jawira\SanitizerTests\Dummies\FilterOrder;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

/**
 * Same sanitizers declared in reverse order must give different results.
 *
 * @internal
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
#[CoversClass(EmptyStringToNull::class)]
#[CoversClass(MaxLength::class)]
#[CoversClass(Pad::class)]
#[CoversClass(Replace::class)]
#[CoversClass(Sanitizer::class)]
#[CoversClass(Slug::class)]
#[CoversClass(Trim::class)]
#[CoversClass(Uppercase::class)]
#[UsesClass(Unicode::class)]
class FilterOrderTest extends TestCase
{
  private Sanitizer $sanitizer;

  public function setUp(): void
  {
    $this->sanitizer = new Sanitizer();
  }

  #[DataProvider('slugUppercaseProvider')]
  public function testSlugAndUppercase(string $value, string $slugThenUppercase, string $uppercaseThenSlug): void
  {
    $dummy = new FilterOrder();
    $dummy->slugThenUppercase = $value;
    $dummy->uppercaseThenSlug = $value;
    $this->sanitizer->sanitize($dummy);

    $this->assertSame($slugThenUppercase, $dummy->slugThenUppercase);
    $this->assertSame($uppercaseThenSlug, $dummy->uppercaseThenSlug);
  }

  public static function slugUppercaseProvider(): array
  {
    return [
      ['Hello World', 'HELLO-WORLD', 'hello-world'],
      ['Crème Brûlée', 'CREME-BRULEE', 'creme-brulee'],
    ];
  }

  #[DataProvider('trimNullProvider')]
  public function testTrimAndEmptyStringToNull(?string $value, ?string $trimThenNull, ?string $nullThenTrim): void
  {
    $dummy = new FilterOrder();
    $dummy->trimThenNull = $value;
    $dummy->nullThenTrim = $value;
    $this->sanitizer->sanitize($dummy);

    $this->assertSame($trimThenNull, $dummy->trimThenNull);
    $this->assertSame($nullThenTrim, $dummy->nullThenTrim);
  }

  public static function trimNullProvider(): array
  {
    return [
      'blank' => ['   ', null, ''],
      'empty' => ['', null, null],
      'text' => [' foo ', 'foo', 'foo'],
      'null' => [null, null, null],
    ];
  }

  #[DataProvider('replaceProvider')]
  public function testRepeatedReplace(string $value, string $aThenB, string $bThenA): void
  {
    $dummy = new FilterOrder();
    $dummy->replaceAThenB = $value;
    $dummy->replaceBThenA = $value;
    $this->sanitizer->sanitize($dummy);

    $this->assertSame($aThenB, $dummy->replaceAThenB);
    $this->assertSame($bThenA, $dummy->replaceBThenA);
  }

  public static function replaceProvider(): array
  {
    return [
      ['ab', 'cc', 'bc'],
      ['banana', 'ccncnc', 'cbnbnb'],
      ['xyz', 'xyz', 'xyz'],
    ];
  }

  #[DataProvider('maxLengthPadProvider')]
  public function testMaxLengthAndPad(string $value, string $truncateThenPad, string $padThenTruncate): void
  {
    $dummy = new FilterOrder();
    $dummy->truncateThenPad = $value;
    $dummy->padThenTruncate = $value;
    $this->sanitizer->sanitize($dummy);

    $this->assertSame($truncateThenPad, $dummy->truncateThenPad);
    $this->assertSame($padThenTruncate, $dummy->padThenTruncate);
  }

  public static function maxLengthPadProvider(): array
  {
    return [
      ['abcdefg', 'abcde', 'abc'],
      ['ab', 'ab***', 'ab*'],
      ['', '*****', '***'],
      ['ñandú', 'ñandú', 'ñan'],
    ];
  }
}
