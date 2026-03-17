<?php

/**
 * Mailchimp Audience Finder
 *
 * @package   Chimpmatic\AudienceFinder
 * @author    Chimpmatic <hello@chimpmatic.com>
 * @copyright 2026 Chimpmatic
 * @license   MIT
 * @link      https://chimpmatic.com
 */

declare(strict_types=1);

namespace Chimpmatic\AudienceFinder\Tests;

use Chimpmatic\AudienceFinder\AudienceFinder;
use PHPUnit\Framework\TestCase;

final class AudienceFinderTest extends TestCase
{
    public function testRejectsEmptyKey(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid Mailchimp API key format');

        new AudienceFinder('');
    }

    public function testRejectsKeyWithoutDash(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid Mailchimp API key format');

        new AudienceFinder('aaaaaaaaaabbbbbbbbbbccccccccccdd');
    }

    public function testRejectsShortHash(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid Mailchimp API key hash');

        new AudienceFinder('tooshort-us4');
    }

    public function testRejectsNonHexHash(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid Mailchimp API key hash');

        new AudienceFinder('ZZZZZZZZZZZZZZZZZZZZZZZZZZZZZZZZ-us4');
    }

    public function testAcceptsValidKey(): void
    {
        $finder = new AudienceFinder('aaaaaaaaaabbbbbbbbbbccccccccccdd-us4');

        $this->assertInstanceOf(AudienceFinder::class, $finder);
    }

    public function testTrimsWhitespace(): void
    {
        $finder = new AudienceFinder('  aaaaaaaaaabbbbbbbbbbccccccccccdd-us4  ');

        $this->assertInstanceOf(AudienceFinder::class, $finder);
    }
}
