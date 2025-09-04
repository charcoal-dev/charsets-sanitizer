<?php

declare(strict_types=1);

namespace Charcoal\Charsets\Sanitizer\Tests;

use Charcoal\Charsets\Sanitizer\AsciiSanitizer;
use Charcoal\Charsets\Sanitizer\Exceptions\CharsetSanitizerError;
use Charcoal\Charsets\Sanitizer\Exceptions\CharsetSanitizerException;
use PHPUnit\Framework\TestCase;

/**
 * This test class AsciiSanitizerTest is designed to validate and test the AsciiSanitizer class,
 * ensuring its behavior aligns with the expected functionality for processing ASCII strings.
 *
 * It includes test cases for validating correct handling of printable ASCII characters,
 * rejection of control characters when validating printable ASCII only,
 * acceptance of control characters in the ASCII range if allowed,
 * and rejection of non-ASCII characters.
 */
class AsciiSanitizerTest extends TestCase
{
    public function testPrintableOnlyAcceptsPrintableAscii(): void
    {
        $sanitizer = new AsciiSanitizer(validatePrintableOnly: true);
        $result = $sanitizer->getProcessed("Hello World! 123 ~!@#$%^&*()_+[]{};:,./<>?");
        $this->assertSame('Hello World! 123 ~!@#$%^&*()_+[]{};:,./<>?', $result);
    }

    public function testPrintableOnlyRejectsControlCharacters(): void
    {
        $this->expectException(CharsetSanitizerException::class);
        $this->expectExceptionMessage(CharsetSanitizerError::CHARSET_ERROR->name);

        $sanitizer = new AsciiSanitizer(validatePrintableOnly: true, onErrorCaptureSubject: true);
        try {
            // Includes newline \n which is a control character (non-printable)
            $sanitizer->getProcessed("Hello\nWorld");
        } catch (CharsetSanitizerException $e) {
            $this->assertSame(CharsetSanitizerError::CHARSET_ERROR, $e->errorCode);
            $this->assertSame("Hello\nWorld", $e->subject);
            throw $e;
        }
    }

    public function testInCharsetAllowsControlCharacters(): void
    {
        $sanitizer = new AsciiSanitizer(validatePrintableOnly: false);
        // Contains tab and newline; valid ASCII range even if not printable
        $withControls = "Line1\tLine2\nLine3";
        $result = $sanitizer->getProcessed($withControls);
        $this->assertSame($withControls, $result);
    }

    public function testRejectsNonAsciiCharacters(): void
    {
        $this->expectException(CharsetSanitizerException::class);
        $this->expectExceptionMessage(CharsetSanitizerError::CHARSET_ERROR->name);

        $sanitizer = new AsciiSanitizer(validatePrintableOnly: true, onErrorCaptureSubject: true);
        try {
            $sanitizer->getProcessed('Café'); // contains "é" which is not ASCII
        } catch (CharsetSanitizerException $e) {
            $this->assertSame(CharsetSanitizerError::CHARSET_ERROR, $e->errorCode);
            $this->assertSame('Café', $e->subject);
            throw $e;
        }
    }
}