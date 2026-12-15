<?php declare(strict_types=1);

namespace Jawira\Sanitizer;

/**
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2023-2026 Jawira Portugal
 */
interface SanitizerInterface
{
  /**
   * Sanitize all properties in object.
   */
  public function sanitize(object $object): void;
}
