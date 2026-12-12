<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\Dummies;

/**
 * Backed enum used to check filters ignore enum cases.
 */
enum Suit: string
{
  case Hearts = 'H';
  case Spades = 'S';
}
