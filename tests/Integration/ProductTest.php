<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\Integration;

use Jawira\Sanitizer\Attribute\Absolute;
use Jawira\Sanitizer\Attribute\Ascii;
use Jawira\Sanitizer\Attribute\AtMost;
use Jawira\Sanitizer\Attribute\Clamp;
use Jawira\Sanitizer\Attribute\IntegerChars;
use Jawira\Sanitizer\Attribute\MaxLength;
use Jawira\Sanitizer\Attribute\Pad;
use Jawira\Sanitizer\Attribute\Replace;
use Jawira\Sanitizer\Attribute\ToInt;
use Jawira\Sanitizer\Attribute\ToString;
use Jawira\Sanitizer\Attribute\Trim;
use Jawira\Sanitizer\Attribute\Uppercase;
use Jawira\Sanitizer\Sanitizer;
use Jawira\Sanitizer\Toolbox\Comparison;
use Jawira\Sanitizer\Toolbox\Unicode;
use Jawira\SanitizerTests\Dummies\Product;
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
#[CoversClass(Absolute::class)]
#[CoversClass(Ascii::class)]
#[CoversClass(AtMost::class)]
#[CoversClass(Clamp::class)]
#[CoversClass(IntegerChars::class)]
#[CoversClass(MaxLength::class)]
#[CoversClass(Pad::class)]
#[CoversClass(Replace::class)]
#[CoversClass(Sanitizer::class)]
#[CoversClass(ToInt::class)]
#[CoversClass(ToString::class)]
#[CoversClass(Trim::class)]
#[CoversClass(Uppercase::class)]
#[UsesClass(Comparison::class)]
#[UsesClass(Unicode::class)]
class ProductTest extends TestCase
{
  private Sanitizer $sanitizer;

  public function setUp(): void
  {
    $this->sanitizer = new Sanitizer();
  }

  #[DataProvider('skuProvider')]
  public function testSku(string $value, string $expected): void
  {
    $product = new Product();
    $product->sku = $value;
    $this->sanitizer->sanitize($product);

    $this->assertSame($expected, $product->sku);
  }

  public static function skuProvider(): array
  {
    return [
      'trimmed, uppercased, dashed and padded' => [' ab 12 ', '00000AB-12'],
      'already ten characters' => ['xyz-123456', 'XYZ-123456'],
      'longer than pad length is kept' => ['abc def ghi', 'ABC-DEF-GHI'],
      'blank' => ['   ', '0000000000'],
    ];
  }

  #[DataProvider('quantityProvider')]
  public function testQuantity(int|string $value, int $expected): void
  {
    $product = new Product();
    $product->quantity = $value;
    $this->sanitizer->sanitize($product);

    $this->assertSame($expected, $product->quantity);
  }

  public static function quantityProvider(): array
  {
    return [
      'string with text' => [' 12 pcs', 12],
      'string above max' => ['qty: 500', 99],
      'negative string' => ['-3', 1],
      'no digits' => ['abc', 1],
      'int in range skips string filters' => [42, 42],
      'int above max skips string filters' => [150, 99],
    ];
  }

  #[DataProvider('discountProvider')]
  public function testDiscount(float $value, float $expected): void
  {
    $product = new Product();
    $product->discount = $value;
    $this->sanitizer->sanitize($product);

    $this->assertSame($expected, $product->discount);
  }

  public static function discountProvider(): array
  {
    return [
      [-15.5, 15.5],
      [15.5, 15.5],
      [-150.0, 100.0],
      [100.0, 100.0],
      [0.0, 0.0],
    ];
  }

  #[DataProvider('barcodeProvider')]
  public function testBarcode(int|string $value, string $expected): void
  {
    $product = new Product();
    $product->barcode = $value;
    $this->sanitizer->sanitize($product);

    $this->assertSame($expected, $product->barcode);
  }

  public static function barcodeProvider(): array
  {
    return [
      'int converted then padded' => [42, '000042'],
      'string is only padded' => ['7', '000007'],
      'long int' => [12345678, '12345678'],
    ];
  }

  #[DataProvider('labelProvider')]
  public function testLabel(string $value, string $expected): void
  {
    $product = new Product();
    $product->label = $value;
    $this->sanitizer->sanitize($product);

    $this->assertSame($expected, $product->label);
  }

  public static function labelProvider(): array
  {
    return [
      'control and non ascii removed, then truncated and trimmed' => ["\tCafé Latte Grande\n", 'Caf Latte'],
      'short label' => [' Tea ', 'Tea'],
      'only non ascii' => ['日本', ''],
    ];
  }

  public function testWholeObject(): void
  {
    $product = new Product();
    $product->sku = ' ab 12 ';
    $product->quantity = 'qty: 500';
    $product->discount = -15.5;
    $product->barcode = 42;
    $product->label = "\tCafé Latte Grande\n";
    $this->sanitizer->sanitize($product);

    $this->assertSame('00000AB-12', $product->sku);
    $this->assertSame(99, $product->quantity);
    $this->assertSame(15.5, $product->discount);
    $this->assertSame('000042', $product->barcode);
    $this->assertSame('Caf Latte', $product->label);
  }
}
