<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\Integration;

use Jawira\Sanitizer\Attribute\AtLeast;
use Jawira\Sanitizer\Attribute\EmptyStringToNull;
use Jawira\Sanitizer\Attribute\Lowercase;
use Jawira\Sanitizer\Attribute\MaxLength;
use Jawira\Sanitizer\Attribute\Replace;
use Jawira\Sanitizer\Attribute\Slug;
use Jawira\Sanitizer\Attribute\StripTags;
use Jawira\Sanitizer\Attribute\Title;
use Jawira\Sanitizer\Attribute\Trim;
use Jawira\Sanitizer\Sanitizer;
use Jawira\Sanitizer\Toolbox\Comparison;
use Jawira\Sanitizer\Toolbox\Unicode;
use Jawira\SanitizerTests\Dummies\BlogPost;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
#[CoversClass(AtLeast::class)]
#[CoversClass(EmptyStringToNull::class)]
#[CoversClass(Lowercase::class)]
#[CoversClass(MaxLength::class)]
#[CoversClass(Replace::class)]
#[CoversClass(Sanitizer::class)]
#[CoversClass(Slug::class)]
#[CoversClass(StripTags::class)]
#[CoversClass(Title::class)]
#[CoversClass(Trim::class)]
#[UsesClass(Comparison::class)]
#[UsesClass(Unicode::class)]
class BlogPostTest extends TestCase
{
  private Sanitizer $sanitizer;

  public function setUp(): void
  {
    $this->sanitizer = new Sanitizer();
  }

  #[DataProvider('slugProvider')]
  public function testSlug(string $value, string $expected): void
  {
    $post = new BlogPost();
    $post->slug = $value;
    $this->sanitizer->sanitize($post);

    $this->assertSame($expected, $post->slug);
  }

  public static function slugProvider(): array
  {
    return [
      'tags removed, ampersand replaced' => ['<h1>Tom & Jerry</h1>', 'tom-and-jerry'],
      'accents and punctuation' => ['Crème Brûlée!', 'creme-brulee'],
      'truncated, no trailing hyphen' => ["PHP 8.4: What's new and what's changed?", 'php-8-4-what-s-new-and-what-s'],
      'truncated mid-word' => ['The quick brown fox jumps over the lazy dog', 'the-quick-brown-fox-jumps-over'],
      'html entities are not decoded' => ['Rock &amp; Roll', 'rock-and-amp-roll'],
      'non latin' => ['<p>Привет мир</p>', 'privet-mir'],
      'only tags' => ['<br><hr>', ''],
      'only spaces' => ['   ', ''],
      'empty' => ['', ''],
    ];
  }

  #[DataProvider('titleProvider')]
  public function testTitle(string $value, string $expected): void
  {
    $post = new BlogPost();
    $post->title = $value;
    $this->sanitizer->sanitize($post);

    $this->assertSame($expected, $post->title);
  }

  public static function titleProvider(): array
  {
    return [
      'tags, spaces and case' => ['  <b>hello WORLD</b> ', 'Hello World'],
      'truncated after title case' => ['THE LORD OF THE RINGS: THE RETURN OF THE KING', 'The Lord Of The Rings: Th'],
      'multibyte' => ['élan VITAL', 'Élan Vital'],
      'already clean' => ['Hello World', 'Hello World'],
    ];
  }

  #[DataProvider('categoryProvider')]
  public function testCategory(?string $value, ?string $expected): void
  {
    $post = new BlogPost();
    $post->category = $value;
    $this->sanitizer->sanitize($post);

    $this->assertSame($expected, $post->category);
  }

  public static function categoryProvider(): array
  {
    return [
      'trimmed and lowercased' => ['  NEWS ', 'news'],
      'blank becomes null' => ['   ', null],
      'empty becomes null' => ['', null],
      'null is skipped by every filter' => [null, null],
    ];
  }

  #[DataProvider('viewsProvider')]
  public function testViews(int $value, int $expected): void
  {
    $post = new BlogPost();
    $post->views = $value;
    $this->sanitizer->sanitize($post);

    $this->assertSame($expected, $post->views);
  }

  public static function viewsProvider(): array
  {
    return [
      [-5, 0],
      [0, 0],
      [10, 10],
    ];
  }

  public function testWholeObject(): void
  {
    $post = new BlogPost();
    $post->slug = '<h1>Tom & Jerry</h1>';
    $post->title = '  <i>tom AND jerry</i>  ';
    $post->category = ' CARTOONS ';
    $post->views = -1;
    $post->body = '  <p>Raw body</p>  ';
    $this->sanitizer->sanitize($post);

    $this->assertSame('tom-and-jerry', $post->slug);
    $this->assertSame('Tom And Jerry', $post->title);
    $this->assertSame('cartoons', $post->category);
    $this->assertSame(0, $post->views);
    $this->assertSame('  <p>Raw body</p>  ', $post->body, 'Property without filters must not be modified');
  }

  public function testUninitializedPropertyIsSkipped(): void
  {
    $post = new BlogPost();
    $post->slug = 'Hello World';
    $this->sanitizer->sanitize($post);

    $this->assertSame('hello-world', $post->slug);
    $this->assertFalse(isset($post->draft));
    $this->assertFalse(isset($post->title));
  }

  public function testSanitizingTwiceGivesSameResult(): void
  {
    $post = new BlogPost();
    $post->slug = "PHP 8.4: What's new and what's changed?";
    $post->title = 'THE LORD OF THE RINGS: THE RETURN OF THE KING';
    $post->category = '  ';
    $post->views = -10;

    $this->sanitizer->sanitize($post);
    $first = clone $post;
    $this->sanitizer->sanitize($post);

    $this->assertEquals($first, $post);
  }
}
