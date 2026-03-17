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

final class AudienceFinder
{
    private string $apiKey;
    private string $datacenter;
    private int $timeout;

    public function __construct(string $apiKey, int $timeout = 10)
    {
        if (PHP_MAJOR_VERSION < 8 || (PHP_MAJOR_VERSION === 8 && PHP_MINOR_VERSION < 5)) {
            trigger_error(
                sprintf(
                    'chimpmatic/mailchimp-audience-finder requires PHP 8.5+. You are running PHP %s. '
                    . 'Upgrade to PHP 8.5 or later for full support.',
                    PHP_VERSION
                ),
                E_USER_WARNING
            );
        }

        $apiKey = trim($apiKey);

        if ($apiKey === '' || !str_contains($apiKey, '-')) {
            throw new \InvalidArgumentException(
                'Invalid Mailchimp API key format. Expected: {hash}-{datacenter} (e.g., abc123-us4). '
                . 'See https://chimpmatic.com/how-to-get-your-mailchimp-api-key'
            );
        }

        [$hash, $dc] = explode('-', $apiKey, 2);

        if (strlen($hash) !== 32 || !ctype_xdigit($hash)) {
            throw new \InvalidArgumentException(
                'Invalid Mailchimp API key hash. Must be 32 hexadecimal characters. '
                . 'See https://chimpmatic.com/how-to-get-your-mailchimp-api-key'
            );
        }

        $this->apiKey = $apiKey;
        $this->datacenter = strtolower($dc);
        $this->timeout = $timeout;
    }

    /**
     * Get all audiences (lists) for this Mailchimp account.
     *
     * @return Audience[]
     */
    public function findAll(): array
    {
        $data = $this->request('/lists', ['fields' => 'lists.id,lists.name,lists.stats.member_count,lists.double_optin']);

        $audiences = [];
        foreach ($data['lists'] ?? [] as $list) {
            $audiences[] = new Audience(
                id: $list['id'],
                name: $list['name'],
                memberCount: $list['stats']['member_count'] ?? 0,
                doubleOptIn: $list['double_optin'] ?? false,
                mergeFields: $this->getMergeFields($list['id']),
            );
        }

        return $audiences;
    }

    /**
     * Find a single audience by ID.
     */
    public function findById(string $audienceId): Audience
    {
        $data = $this->request("/lists/{$audienceId}", ['fields' => 'id,name,stats.member_count,double_optin']);

        return new Audience(
            id: $data['id'],
            name: $data['name'],
            memberCount: $data['stats']['member_count'] ?? 0,
            doubleOptIn: $data['double_optin'] ?? false,
            mergeFields: $this->getMergeFields($data['id']),
        );
    }

    /**
     * Find audience by name (case-insensitive partial match).
     */
    public function findByName(string $name): ?Audience
    {
        $audiences = $this->findAll();
        $needle = strtolower($name);

        foreach ($audiences as $audience) {
            if (str_contains(strtolower($audience->name), $needle)) {
                return $audience;
            }
        }

        return null;
    }

    /**
     * Get merge fields for an audience.
     *
     * @return MergeField[]
     */
    public function getMergeFields(string $audienceId): array
    {
        $data = $this->request(
            "/lists/{$audienceId}/merge-fields",
            ['fields' => 'merge_fields.merge_id,merge_fields.tag,merge_fields.name,merge_fields.type,merge_fields.required,merge_fields.default_value', 'count' => '100']
        );

        $fields = [];
        foreach ($data['merge_fields'] ?? [] as $field) {
            $fields[] = new MergeField(
                mergeId: $field['merge_id'],
                tag: $field['tag'],
                name: $field['name'],
                type: $field['type'],
                required: $field['required'] ?? false,
                defaultValue: $field['default_value'] ?? '',
            );
        }

        return $fields;
    }

    /**
     * @param array<string, string> $query
     * @return array<string, mixed>
     */
    private function request(string $endpoint, array $query = []): array
    {
        $url = sprintf('https://%s.api.mailchimp.com/3.0%s', $this->datacenter, $endpoint);

        if ($query !== []) {
            $url .= '?' . http_build_query($query);
        }

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ['Accept: application/json'],
            CURLOPT_USERPWD => 'anystring:' . $this->apiKey,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_CONNECTTIMEOUT => 5,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error !== '') {
            throw new ApiException("Connection failed: {$error}");
        }

        $data = json_decode($response, true, flags: JSON_THROW_ON_ERROR);

        if ($httpCode === 401) {
            throw new ApiException(
                'API key rejected. It may be revoked or disabled. '
                . 'See https://chimpmatic.com/how-to-get-your-mailchimp-api-key'
            );
        }

        if ($httpCode === 404) {
            throw new ApiException("Resource not found: {$endpoint}");
        }

        if ($httpCode >= 400) {
            $detail = $data['detail'] ?? 'Unknown error';
            throw new ApiException("Mailchimp API error ({$httpCode}): {$detail}");
        }

        return $data;
    }
}
