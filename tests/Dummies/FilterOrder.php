<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\Dummies;

use Jawira\Sanitizer\Attribute as Filter;

/**
 * Pairs of properties with the same sanitizers declared in reverse order,
 * sanitizers must be applied in declaration order.
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
class FilterOrder
{
  #[Filter\Slug]
  #[Filter\Uppercase]
  public string $slugThenUppercase;

  #[Filter\Uppercase]
  #[Filter\Slug]
  public string $uppercaseThenSlug;

  #[Filter\Trim]
  #[Filter\EmptyStringToNull]
  public ?string $trimThenNull;

  #[Filter\EmptyStringToNull]
  #[Filter\Trim]
  public ?string $nullThenTrim;

  #[Filter\Replace(search: 'a', replace: 'b')]
  #[Filter\Replace(search: 'b', replace: 'c')]
  public string $replaceAThenB;

  #[Filter\Replace(search: 'b', replace: 'c')]
  #[Filter\Replace(search: 'a', replace: 'b')]
  public string $replaceBThenA;

  #[Filter\MaxLength(length: 5)]
  #[Filter\Pad(length: 5, padString: '*')]
  public string $truncateThenPad;

  #[Filter\Pad(length: 5, padString: '*')]
  #[Filter\MaxLength(length: 3)]
  public string $padThenTruncate;
}
