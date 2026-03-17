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

use Chimpmatic\AudienceFinder\Audience;
use Chimpmatic\AudienceFinder\MergeField;
use PHPUnit\Framework\TestCase;

final class AudienceTest extends TestCase
{
    private Audience $audience;

    protected function setUp(): void
    {
        $this->audience = new Audience(
            id: 'abc123def4',
            name: 'Newsletter Subscribers',
            memberCount: 1500,
            doubleOptIn: true,
            mergeFields: [
                new MergeField(mergeId: 1, tag: 'FNAME', name: 'First Name', type: 'text', required: true),
                new MergeField(mergeId: 2, tag: 'LNAME', name: 'Last Name', type: 'text', required: false),
                new MergeField(mergeId: 3, tag: 'BIRTHDAY', name: 'Birthday', type: 'birthday', required: false),
                new MergeField(mergeId: 4, tag: 'PHONE', name: 'Phone', type: 'phone', required: true),
            ],
        );
    }

    public function testProperties(): void
    {
        $this->assertSame('abc123def4', $this->audience->id);
        $this->assertSame('Newsletter Subscribers', $this->audience->name);
        $this->assertSame(1500, $this->audience->memberCount);
        $this->assertTrue($this->audience->doubleOptIn);
        $this->assertCount(4, $this->audience->mergeFields);
    }

    public function testGetMergeFieldByTag(): void
    {
        $field = $this->audience->getMergeFieldByTag('FNAME');

        $this->assertNotNull($field);
        $this->assertSame('First Name', $field->name);
        $this->assertSame('text', $field->type);
        $this->assertTrue($field->required);
    }

    public function testGetMergeFieldByTagCaseInsensitive(): void
    {
        $field = $this->audience->getMergeFieldByTag('fname');

        $this->assertNotNull($field);
        $this->assertSame('FNAME', $field->tag);
    }

    public function testGetMergeFieldByTagNotFound(): void
    {
        $this->assertNull($this->audience->getMergeFieldByTag('NONEXISTENT'));
    }

    public function testGetRequiredFields(): void
    {
        $required = $this->audience->getRequiredFields();

        $this->assertCount(2, $required);

        $tags = array_map(fn(MergeField $f) => $f->tag, $required);
        $this->assertContains('FNAME', $tags);
        $this->assertContains('PHONE', $tags);
    }

    public function testGetSummary(): void
    {
        $summary = $this->audience->getSummary();

        $this->assertStringContainsString('Newsletter Subscribers', $summary);
        $this->assertStringContainsString('abc123def4', $summary);
        $this->assertStringContainsString('1500 members', $summary);
        $this->assertStringContainsString('4 merge fields', $summary);
        $this->assertStringContainsString('double opt-in: yes', $summary);
    }
}
