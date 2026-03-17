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

final readonly class Audience
{
    /**
     * @param MergeField[] $mergeFields
     */
    public function __construct(
        public string $id,
        public string $name,
        public int $memberCount,
        public bool $doubleOptIn,
        public array $mergeFields = [],
    ) {}

    /**
     * Find a merge field by its tag (e.g., "FNAME", "LNAME").
     */
    public function getMergeFieldByTag(string $tag): ?MergeField
    {
        $tag = strtoupper($tag);

        foreach ($this->mergeFields as $field) {
            if ($field->tag === $tag) {
                return $field;
            }
        }

        return null;
    }

    /**
     * Get all required merge fields.
     *
     * @return MergeField[]
     */
    public function getRequiredFields(): array
    {
        return array_filter($this->mergeFields, fn(MergeField $f) => $f->required);
    }

    /**
     * Get a formatted summary for logging or display.
     */
    public function getSummary(): string
    {
        return sprintf(
            '%s (ID: %s) — %d members, %d merge fields, double opt-in: %s',
            $this->name,
            $this->id,
            $this->memberCount,
            count($this->mergeFields),
            $this->doubleOptIn ? 'yes' : 'no',
        );
    }
}
