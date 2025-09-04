<?php
/**
 * Part of the "charcoal-dev/charsets-sanitizer" package.
 * @link https://github.com/charcoal-dev/charsets-sanitizer
 */

declare(strict_types=1);

namespace Charcoal\Charsets\Sanitizer\Exceptions;

/**
 * Represents an exception thrown during charset sanitization operations.
 */
class CharsetSanitizerException extends \Exception
{
    public function __construct(
        public readonly CharsetSanitizerError $errorCode,
        string                                $message = "",
        int                                   $code = 0,
        ?\Throwable                           $previous = null,
        public readonly ?string               $subject = null,
        public readonly ?int                  $index = null,
    )
    {
        parent::__construct($message ?: $this->errorCode->name, $code, $previous);
    }
}