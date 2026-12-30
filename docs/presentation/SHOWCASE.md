<p align="center"><img src="images/banner-en.png" alt="HiTechCloud AI Shield for Laravel"></p>

# HiTechCloud AI Shield for Laravel: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

Send prompts from Laravel with personal data masked on the way out.

Download: [PowerPoint](hitechcloud-ai-shield-laravel-en.pptx) · [PDF](hitechcloud-ai-shield-laravel-en.pdf)

## From loose scripts into the application

| Before | With this project |
| --- | --- |
| Prompts built in Laravel carry customer data to the model provider | The injected client talks to AI Shield, which masks the data first |
| Nobody knows if the settings on the new server are right | hitechcloud:ai-shield:ping checks configuration and connection |
| Tests call the real API or are skipped | Bind your own HttpSender and the client runs without a network |

## Laravel pieces around the PHP client

<img src="images/features-en.png" alt="Masking and restoring; Chat completions; Client from the container; One config file; Typed exceptions; Artisan commands">

## Four steps to a working client

<img src="images/flow-en.png" alt="Install → Configure → Call → Handle errors">

## What is installed

| Part | What it does |
| --- | --- |
| hitechcloud/ai-shield-laravel | This package: provider, facade, config file and commands |
| hitechcloud/ai-shield-sdk | PHP client with 3 endpoints, installed as a dependency |
| hitechcloud/laravel-core | Shared base for all HiTechCloud Laravel packages |
| config/hitechcloud-ai-shield.php | Published configuration, every value can come from .env |
| tests/PackageTest.php | Package tests, run in CI on PHP 8.2 to 8.4 with Laravel 10 to 12 |

## Set it up

1. Require the package with Composer and publish the config file
2. Add the credentials to .env
3. Run the ping command
4. Inject the client where you need it

```bash
composer require hitechcloud/ai-shield-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-ai-shield-config

# .env
HITECHCLOUD_AI_SHIELD_KEY=...

php artisan hitechcloud:ai-shield:ping
php artisan hitechcloud:ai-shield:endpoints
```

## Before you deploy

- **One key, one provider.** Each key is bound to a single upstream provider, chosen when the key is created
- **Default limits.** 60 requests per minute, 50,000 per month and request bodies up to 2 MB
- **Use Laravel 12.** Laravel 10 and 11 are end of life: Composer blocks them for security advisories unless you allow it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-ai-shield-laravel-en.pdf)
