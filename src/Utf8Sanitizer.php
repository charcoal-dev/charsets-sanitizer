<?php
/**
 * Part of the "charcoal-dev/charsets-sanitizer" package.
 * @link https://github.com/charcoal-dev/charsets-sanitizer
 */

declare(strict_types=1);

namespace Charcoal\Charsets\Sanitizer;

use Charcoal\Charsets\Contracts\UnicodeLanguageRangeInterface;
use Charcoal\Charsets\Sanitizer\Exceptions\CharsetSanitizerError;
use Charcoal\Charsets\Sanitizer\Exceptions\CharsetSanitizerException;
use Charcoal\Charsets\Support\Utf8Helper;
use Charcoal\Contracts\Charsets\Charset;

/**
 * Class Utf8Sanitizer
 * Extends the functionality of AbstractSanitizer to provide UTF-8 specific
 * sanitization behavior. This class ensures that input data is properly
 * validated and processed according to UTF-8 standards.
 */
class Utf8Sanitizer extends AbstractSanitizer
{
    /** @var UnicodeLanguageRangeInterface[] */
    private array $unicodeCharsets = [];

    public function __construct(
        public bool $allowAscii = true,
        public bool $allowSpaces = true,
        public bool $multiLine = false,
        bool        $onErrorCaptureSubject = false,
    )
    {
        parent::__construct(Charset::UTF8, $onErrorCaptureSubject);
    }

    /**
     * @param UnicodeLanguageRangeInterface ...$ranges
     * @return $this
     */
    public function validateUnicodeRange(UnicodeLanguageRangeInterface ...$ranges): static
    {
        $this->unicodeCharsets = $ranges;
        return $this;
    }

    /**
     * @param string $result
     * @return string
     * @throws CharsetSanitizerException
     */
    protected function validateCharset(string $result): string
    {
        if ($this->unicodeCharsets) {
            if (!Utf8Helper::validate($result, $this->allowSpaces, $this->allowAscii, $this->multiLine, ...$this->unicodeCharsets)) {
                throw new CharsetSanitizerException(CharsetSanitizerError::CHARSET_ERROR,
                    subject: $this->onErrorCaptureSubject ? $result : null
                );
            }
        }

        return $result;
    }
}