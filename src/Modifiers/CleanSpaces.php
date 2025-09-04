<?php
/**
 * Part of the "charcoal-dev/charsets-sanitizer" package.
 * @link https://github.com/charcoal-dev/charsets-sanitizer
 */

declare(strict_types=1);

namespace Charcoal\Charsets\Sanitizer\Modifiers;

use Charcoal\Base\Strings\StringHelper;
use Charcoal\Charsets\Contracts\SanitizerModifierInterface;
use Charcoal\Contracts\Charsets\Charset;

/**
 * CleanSpaces Modifier
 */
enum CleanSpaces implements SanitizerModifierInterface
{
    case All;

    public function apply(string $value, Charset $charset): string
    {
        return match ($this) {
            self::All => StringHelper::cleanSpaces($value),
        };
    }
}