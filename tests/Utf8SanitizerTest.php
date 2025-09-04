<?php

declare(strict_types=1);

namespace Charcoal\Charsets\Sanitizer\Tests;

use Charcoal\Charsets\Enums\Unicode;
use Charcoal\Charsets\Sanitizer\Exceptions\CharsetSanitizerError;
use Charcoal\Charsets\Sanitizer\Exceptions\CharsetSanitizerException;
use Charcoal\Charsets\Sanitizer\Utf8Sanitizer;
use PHPUnit\Framework\TestCase;

/**
 * Utf8SanitizerTest is a test class for the Utf8Sanitizer utility.
 * It provides unit tests to verify the functionality of processing and sanitizing UTF-8 strings
 * according to various configurations and Unicode ranges.
 */
class Utf8SanitizerTest extends TestCase
{
    /**
     * @return void
     * @throws CharsetSanitizerException
     */
    public function testWithoutRangesAcceptsAnyUtf8(): void
    {
        $sanitizer = new Utf8Sanitizer();
        $mixed = 'Café Привет こんにちは';
        $result = $sanitizer->getProcessed($mixed);
        $this->assertSame($mixed, $result);
    }

    /**
     * @return void
     * @throws CharsetSanitizerException
     */
    public function testCyrillicRangeAcceptsCyrillicAndOptionallyAsciiAndSpaces(): void
    {
        $sanitizer = (new Utf8Sanitizer(allowAscii: true, allowSpaces: true))
            ->validateUnicodeRange(Unicode::CYRILLIC);

        $valid = 'Привет мир 123'; // Cyrillic + spaces + ASCII digits
        $result = $sanitizer->getProcessed($valid);
        $this->assertSame($valid, $result);
    }

    public function testCyrillicRangeRejectsNonAsciiNonCyrillic(): void
    {
        // Using Latin Extended A ("é") which is not Cyrillic nor ASCII
        $this->expectException(CharsetSanitizerException::class);
        $this->expectExceptionMessage(CharsetSanitizerError::CHARSET_ERROR->name);

        $sanitizer = (new Utf8Sanitizer(allowAscii: true, allowSpaces: true, onErrorCaptureSubject: true))
            ->validateUnicodeRange(Unicode::CYRILLIC);

        $invalid = 'Привет Café'; // "é" should violate Cyrillic-only + ASCII allowance
        try {
            $sanitizer->getProcessed($invalid);
        } catch (CharsetSanitizerException $e) {
            $this->assertSame(CharsetSanitizerError::CHARSET_ERROR, $e->errorCode);
            $this->assertSame($invalid, $e->subject);
            throw $e;
        }
    }

    public function testDisallowAsciiWithCyrillicRangeRejectsAsciiLettersDigits(): void
    {
        $this->expectException(CharsetSanitizerException::class);
        $this->expectExceptionMessage(CharsetSanitizerError::CHARSET_ERROR->name);

        $sanitizer = (new Utf8Sanitizer(allowAscii: false, allowSpaces: true, onErrorCaptureSubject: true))
            ->validateUnicodeRange(Unicode::CYRILLIC);

        // ASCII letters/digits should be rejected when allowAscii = false
        $invalid = 'Привет123';
        try {
            $sanitizer->getProcessed($invalid);
        } catch (CharsetSanitizerException $e) {
            $this->assertSame(CharsetSanitizerError::CHARSET_ERROR, $e->errorCode);
            $this->assertSame($invalid, $e->subject);
            throw $e;
        }
    }

    public function testInvalidUtf8FailsWhenRangesAreSet(): void
    {
        $this->expectException(CharsetSanitizerException::class);
        $this->expectExceptionMessage(CharsetSanitizerError::CHARSET_ERROR->name);

        $sanitizer = (new Utf8Sanitizer(onErrorCaptureSubject: true))
            ->validateUnicodeRange(Unicode::CYRILLIC);

        // \xFF is invalid in UTF-8; with ranges set, Utf8Helper::validate should fail
        $invalidUtf8 = "\xFF";
        try {
            $sanitizer->getProcessed($invalidUtf8);
        } catch (CharsetSanitizerException $e) {
            $this->assertSame(CharsetSanitizerError::CHARSET_ERROR, $e->errorCode);
            $this->assertSame($invalidUtf8, $e->subject);
            throw $e;
        }
    }

    /**
     * @return void
     * @throws CharsetSanitizerException
     */
    public function testLatinExtendedARangeAcceptsAccentedLatin(): void
    {
        $sanitizer = (new Utf8Sanitizer(allowAscii: true, allowSpaces: true))
            ->validateUnicodeRange(Unicode::LATIN_EXTENDED_A);

        $valid = 'Cafē Nōēl ĀČĒ';
        $this->assertSame($valid, $sanitizer->getProcessed($valid));
    }
}