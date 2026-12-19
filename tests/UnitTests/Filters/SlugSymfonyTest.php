<?php declare(strict_types=1);

namespace UnitTests\Filters;

use Jawira\Sanitizer\Attribute\Slug;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Test cases imported from Symfony String component (MIT License).
 *
 * Only cases matching Slug behaviour are kept: default separator "-", no
 * locale, no emoji transliteration, no custom symbols map. Expected values are
 * lowercase because Slug always lowercases.
 *
 * @see https://symfony.com/doc/current/string.html#slugger
 * @see https://github.com/symfony/symfony/blob/7.4/src/Symfony/Component/String/Tests/Slugger/AsciiSluggerTest.php
 *
 * @internal
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
#[CoversClass(Slug::class)]
class SlugSymfonyTest extends TestCase
{
  #[DataProvider('symfonyProvider')]
  public function testSymfony(string $value, string $expected): void
  {
    $filter = new Slug();

    $this->assertSame($expected, $filter->filter($value));
  }

  public static function symfonyProvider(): array
  {
    return [
      // AsciiSluggerTest::provideSlugTests()
      ['', ''],
      [' foo ', 'foo'],
      ['foo bar', 'foo-bar'],
      ['foo@bar', 'foo-bar'],
      ['é$!à', 'e-a'],
      ['ä', 'a'],
      ['ғ', 'g'],

      // AsciiSluggerTest::provideSlugEmojiTests(), emoji disabled (null locale)
      ['a 😺, 🐈‍⬛, and a 🦁 go to 🏞️... 😍 🎉 💛', 'a-and-a-go-to'],
      ['un 😺, 🐈‍⬛, et un 🦁 vont au 🏞️', 'un-et-un-vont-au'],

      // Documentation: Slugger section
      ['Wôrķšƥáçè ~~sèťtïñğš~~', 'workspace-settings'],

      // Documentation: ascii() method
      ['नमस्ते', 'namaste'],
      ['さよなら', 'sayonara'],
    ];
  }
}
