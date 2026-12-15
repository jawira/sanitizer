<?php declare(strict_types=1);

namespace Jawira\Sanitizer\Enums;

/**
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
enum LengthMode: string
{
  case Bytes = 'bytes';
  case Characters = 'characters';
  case Graphemes = 'graphemes';
}
