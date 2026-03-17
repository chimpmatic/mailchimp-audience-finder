# Mailchimp Audience Finder

[![Latest Version](https://img.shields.io/packagist/v/chimpmatic/mailchimp-audience-finder.svg)](https://packagist.org/packages/chimpmatic/mailchimp-audience-finder)
[![PHP Version](https://img.shields.io/packagist/php-v/chimpmatic/mailchimp-audience-finder.svg)](https://packagist.org/packages/chimpmatic/mailchimp-audience-finder)
[![License](https://img.shields.io/packagist/l/chimpmatic/mailchimp-audience-finder.svg)](https://github.com/chimpmatic/mailchimp-audience-finder/blob/main/LICENSE)

Find your Mailchimp Audience ID and merge fields using your API key. Zero config, one method call.

**Author:** [Chimpmatic](https://chimpmatic.com)

## Why This Exists

Every Mailchimp integration needs two things: an API key and an Audience ID. Getting the API key is straightforward — but finding the Audience ID means clicking through Audience → Settings → Audience name and defaults, and then you still need to know which merge fields (FNAME, LNAME, BIRTHDAY, etc.) are available.

This library does it in one call. Pass your API key, get back every audience with its ID, member count, merge fields, and opt-in settings.

Need your API key first? See [How to Get Your Mailchimp API Key](https://chimpmatic.com/how-to-get-your-mailchimp-api-key).

For a guide on merge fields and tags, see [Mailchimp Audience Fields and Merge Tags](https://chimpmatic.com/mailchimp-audience-fields-and-merge-tags).

## Requirements

- **PHP 8.5 or higher** (uses `readonly` classes and named arguments)
- `curl` extension

A runtime warning is triggered if loaded on PHP < 8.5.

## Installation

```bash
composer require chimpmatic/mailchimp-audience-finder
```

## Quick Start

```php
use Chimpmatic\AudienceFinder\AudienceFinder;

$finder = new AudienceFinder('your-api-key-us4');

// Get all audiences
$audiences = $finder->findAll();

foreach ($audiences as $audience) {
    echo $audience->id;          // "abc123def4"
    echo $audience->name;        // "Newsletter Subscribers"
    echo $audience->memberCount; // 1500
    echo $audience->doubleOptIn; // true

    // Merge fields included automatically
    foreach ($audience->mergeFields as $field) {
        echo $field->tag;         // "FNAME"
        echo $field->name;        // "First Name"
        echo $field->type;        // "text"
        echo $field->required;    // true
        echo $field->getMergeTag(); // "*|FNAME|*"
    }
}
```

## Find by ID

```php
$audience = $finder->findById('abc123def4');

echo $audience->getSummary();
// "Newsletter Subscribers (ID: abc123def4) — 1500 members, 4 merge fields, double opt-in: yes"
```

## Find by Name

```php
$audience = $finder->findByName('newsletter');
// Case-insensitive partial match — returns first match or null
```

## Working with Merge Fields

```php
$audience = $finder->findById('abc123def4');

// Find a specific field
$fname = $audience->getMergeFieldByTag('FNAME');
echo $fname->name;         // "First Name"
echo $fname->getMergeTag(); // "*|FNAME|*"

// Get all required fields
$required = $audience->getRequiredFields();
// Returns only fields where required = true
```

## Get Merge Fields Separately

```php
$fields = $finder->getMergeFields('abc123def4');

foreach ($fields as $field) {
    echo sprintf('%s (%s) — %s', $field->tag, $field->type, $field->name);
    // "FNAME (text) — First Name"
    // "BIRTHDAY (birthday) — Birthday"
}
```

## Error Handling

```php
use Chimpmatic\AudienceFinder\ApiException;

try {
    $finder = new AudienceFinder('invalid-key');
    $finder->findAll();
} catch (\InvalidArgumentException $e) {
    // Bad API key format
} catch (ApiException $e) {
    // API error (401, 404, network failure)
}
```

## Links

- [Packagist](https://packagist.org/packages/chimpmatic/mailchimp-audience-finder)
- [GitHub](https://github.com/chimpmatic/mailchimp-audience-finder)
- [Issues](https://github.com/chimpmatic/mailchimp-audience-finder/issues)
- [How to Get Your Mailchimp API Key](https://chimpmatic.com/how-to-get-your-mailchimp-api-key)
- [Mailchimp Audience Fields and Merge Tags](https://chimpmatic.com/mailchimp-audience-fields-and-merge-tags)
- [Chimpmatic — Contact Form 7 to Mailchimp](https://chimpmatic.com)

## License

MIT License. Copyright (c) 2026 [Chimpmatic](https://chimpmatic.com).
