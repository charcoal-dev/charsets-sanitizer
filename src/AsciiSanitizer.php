<?php
/**
 * Part of the "charcoal-dev/charsets-sanitizer" package.
 * @link https://github.com/charcoal-dev/charsets-sanitizer
 */

declare(strict_types=1);

namespace Charcoal\Charsets\Sanitizer;

use Charcoal\Charsets\Sanitizer\Exceptions\CharsetSanitizerError;
use Charcoal\Charsets\Sanitizer\Exceptions\CharsetSanitizerException;
use Charcoal\Charsets\Support\AsciiHelper;
use Charcoal\Contracts\Charsets\Charset;

/**
 * Class AsciiSanitizer
 * Extends AbstractSanitizer to validate and sanitize strings based on the ASCII character set.
 */
class AsciiSanitizer extends AbstractSanitizer
{
    /**
     * @param bool $validatePrintableOnly
     * @param bool $onErrorCaptureSubject
     */
    public function __construct(
        public readonly bool $validatePrintableOnly = true,
        bool                 $onErrorCaptureSubject = false
    )
    {
        parent::__construct(Charset::ASCII, $onErrorCaptureSubject);
    }

    /**
     * @param string $result
     * @return string
     * @throws CharsetSanitizerException
     */
    protected function validateCharset(string $result): string
    {
        $charsetCheck = match ($this->validatePrintableOnly) {
            true => AsciiHelper::isPrintableOnly($result),
            false => AsciiHelper::inCharset($result)
        };

        if (!$charsetCheck) {
            throw new CharsetSanitizerException(
                CharsetSanitizerError::CHARSET_ERROR,
                subject: $this->onErrorCaptureSubject ? $result : null
            );
        }

        return $result;
    }
}