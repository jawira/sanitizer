<?php declare(strict_types=1);

namespace Jawira\SanitizerTests\Dummies;

/**
 * Backed enum used to check filters ignore enum cases.
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
enum Suit: string
{
  case Hearts = 'H';
  case Spades = 'S';
}
