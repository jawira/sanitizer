<?php declare(strict_types=1);

namespace UnitTests\Filters;

use Jawira\Sanitizer\Attribute\Slug;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use function str_repeat;
use function substr;

/**
 * Test cases imported from cocur/slugify (MIT License).
 *
 * Only cases using default options are kept: separator "-", lowercase, trim,
 * default regexp, no custom rulesets.
 *
 * @see https://github.com/cocur/slugify/blob/master/tests/SlugifyTest.php
 *
 * @internal
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
#[CoversClass(Slug::class)]
class SlugCocurTest extends TestCase
{
  #[DataProvider('defaultRuleProvider')]
  public function testCocur(string $value, string $expected): void
  {
    $filter = new Slug();

    $this->assertSame($expected, $filter->filter($value));
  }

  public static function defaultRuleProvider(): array
  {
    return [
      // SlugifyTest::defaultRuleProvider()
      [' a  b ', 'a-b'],
      ['Hello', 'hello'],
      ['Hello World', 'hello-world'],
      ['Привет мир', 'privet-mir'],
      ['Привіт світ', 'privit-svit'],
      ['Hello: World', 'hello-world'],
      ['H+e#l1l--o/W§o r.l:d)', 'h-e-l1l-o-w-o-r-l-d'],
      [': World', 'world'],
      ['Hello World!', 'hello-world'],
      ['Ä ä Ö ö Ü ü ß', 'ae-ae-oe-oe-ue-ue-ss'],
      ['Á À á à É È é è Ó Ò ó ò Ñ ñ Ú Ù ú ù', 'a-a-a-a-e-e-e-e-o-o-o-o-n-n-u-u-u-u'],
      ['Â â Ê ê Ô ô Û û', 'a-a-e-e-o-o-u-u'],
      ['Â â Ê ê Ô ô Û 1', 'a-a-e-e-o-o-u-1'],
      ['°¹²³⁴⁵⁶⁷⁸⁹@₀₁₂₃₄₅₆₇₈₉', '0123456789at0123456789'],
      ['Mórë thån wørds', 'more-thaan-woerds'],
      ['Блоґ їжачка', 'blog-jizhachka'],
      ['фильм', 'film'],
      ['драма', 'drama'],
      ['Ύπαρξη Αυτής η Σκουληκομυρμηγκότρυπα', 'iparxi-autis-i-skoulikomirmigkotripa'],
      ['Français Œuf où à', 'francais-oeuf-ou-a'],
      ['هذه هي اللغة العربية', 'hthh-hy-llgh-laarby'],
      ['مرحبا العالم', 'mrhb-laa-lm'],
      ['Één jaar', 'een-jaar'],
      ['tiếng việt rất khó', 'tieng-viet-rat-kho'],
      ['Nguyễn Đăng Khoa', 'nguyen-dang-khoa'],
      ['နှစ်သစ်ကူးတွင် သတ္တဝါတွေ စိတ်ချမ်းသာ ကိုယ်ကျန်းမာ၍ ကောင်းခြင်း အနန္တနှင့် ပြည့်စုံကြပါစေ', 'nhitthitkutwin-thttwatwe-seikkhyaantha-koekyaanmaywae-kaungkhyin-anntnhin-pyisonkypase'],
      ['Zażółć żółcią gęślą jaźń', 'zazolc-zolcia-gesla-jazn'],
      ['Mężny bądź chroń pułk twój i sześć flag', 'mezny-badz-chron-pulk-twoj-i-szesc-flag'],
      ['ერთი ორი სამი ოთხი ხუთი', 'erti-ori-sami-otkhi-khuti'],
      ['अ ऒ न द', 'a-oii-na-tha'],
      ['Æ Ø Å æ ø å', 'ae-oe-aa-ae-oe-aa'],
      [str_repeat('Übergrößenträger', 1000), str_repeat('uebergroessentraeger', 1000)],
      [str_repeat('my🎉', 5000), substr(str_repeat('my-', 5000), 0, -1)],
      [str_repeat('hi🇦🇹', 5000), substr(str_repeat('hi-', 5000), 0, -1)],
      ['Č Ć Ž Š Đ č ć ž š đ', 'c-c-z-s-d-c-c-z-s-d'],
      ['Ą Č Ę Ė Į Š Ų Ū Ž ą č ę ė į š ų ū ž', 'a-c-e-e-i-s-u-u-z-a-c-e-e-i-s-u-u-z'],

      // SlugifyTest::testSlugifyOptionsArray(), default options only
      ['file name', 'file-name'],
      ['name(1)', 'name-1'],
      ['FILE NAME', 'file-name'],
      ['file name ', 'file-name'],
      ['<file name', 'file-name'],
      ['<p>file</p><!-- foo --> <a href="#bar">name</a>', 'p-file-p-foo-a-href-bar-name-a'],

      // SlugifyTest::testSlugifyCustomRuleSet(), default ruleset
      ['für', 'fuer'],
    ];
  }
}
