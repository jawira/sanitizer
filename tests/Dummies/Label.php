<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\Dummies;

use Stringable;

/**
 * Stringable object used to check filters do not treat objects as strings.
 */
class Label implements Stringable
{
  public function __construct(private string $text)
  {
  }

  public function __toString(): string
  {
    return $this->text;
  }
}
