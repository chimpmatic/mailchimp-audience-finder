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

namespace Chimpmatic\AudienceFinder;

final readonly class MergeField
{
    public function __construct(
        public int $mergeId,
        public string $tag,
        public string $name,
        public string $type,
        public bool $required = false,
        public string $defaultValue = '',
    ) {}

    /**
     * The merge tag syntax used in Mailchimp templates (e.g., *|FNAME|*).
     */
    public function getMergeTag(): string
    {
        return "*|{$this->tag}|*";
    }
}
