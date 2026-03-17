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

use Chimpmatic\AudienceFinder\MergeField;
use PHPUnit\Framework\TestCase;

final class MergeFieldTest extends TestCase
{
    public function testProperties(): void
    {
        $field = new MergeField(
            mergeId: 1,
            tag: 'FNAME',
            name: 'First Name',
            type: 'text',
            required: true,
            defaultValue: 'Subscriber',
        );

        $this->assertSame(1, $field->mergeId);
        $this->assertSame('FNAME', $field->tag);
        $this->assertSame('First Name', $field->name);
        $this->assertSame('text', $field->type);
        $this->assertTrue($field->required);
        $this->assertSame('Subscriber', $field->defaultValue);
    }

    public function testGetMergeTag(): void
    {
        $field = new MergeField(mergeId: 1, tag: 'FNAME', name: 'First Name', type: 'text');

        $this->assertSame('*|FNAME|*', $field->getMergeTag());
    }

    public function testDefaults(): void
    {
        $field = new MergeField(mergeId: 5, tag: 'COMPANY', name: 'Company', type: 'text');

        $this->assertFalse($field->required);
        $this->assertSame('', $field->defaultValue);
    }
}
