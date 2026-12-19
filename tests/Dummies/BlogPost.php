<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\Dummies;

use Jawira\Sanitizer\Attribute as Filter;
use Jawira\Sanitizer\Enums\Side;

/**
 * String-oriented sanitizer chains.
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
class BlogPost
{
  #[Filter\StripTags]
  #[Filter\Replace(search: '&', replace: ' and ')]
  #[Filter\Slug]
  #[Filter\MaxLength(length: 30)]
  #[Filter\Trim(characters: '-', side: Side::Right)]
  public string $slug;

  #[Filter\StripTags]
  #[Filter\Trim]
  #[Filter\Lowercase]
  #[Filter\Title]
  #[Filter\MaxLength(length: 25)]
  public string $title;

  #[Filter\Trim]
  #[Filter\Lowercase]
  #[Filter\EmptyStringToNull]
  public ?string $category;

  #[Filter\AtLeast(0)]
  public int $views;

  /**
   * No filters, must never be modified.
   */
  public string $body;

  /**
   * Never initialized, sanitizer must skip it.
   */
  #[Filter\Trim]
  public string $draft;
}
