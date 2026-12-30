<p align="center"><img src="docs/presentation/images/banner-en.png" alt="HiTechCloud AI Shield for Laravel: Send prompts from Laravel with personal data masked on the way out"></p>

# HiTechCloud AI Shield for Laravel

**English** · [Tiếng Việt](README.vi.md)

Laravel package for HiTechCloud AI Shield. It registers the PHP client `hitechcloud/ai-shield-sdk` in the container and adds a config file, a facade and Artisan commands. For Laravel developers who do not want to wire the client by hand. Needs PHP 8.2 or newer and Laravel 10, 11 or 12, plus an API key.

**Showcase**: [features, flow, components](docs/presentation/SHOWCASE.md) · **Overview deck**: [PowerPoint](docs/presentation/hitechcloud-ai-shield-laravel-en.pptx), [PDF](docs/presentation/hitechcloud-ai-shield-laravel-en.pdf)

<p align="center"><img src="docs/presentation/images/features-en.png" alt="Laravel pieces around the PHP client: Masking and restoring; Chat completions; Client from the container; One config file; Typed exceptions; Artisan commands"></p>

## How it works

<p align="center"><img src="docs/presentation/images/flow-en.png" alt="Install → Configure → Call → Handle errors"></p>

## Requirements

[![CI](https://github.com/hitechcloudvn/hitechcloud-ai-shield-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-ai-shield-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/ai-shield-laravel)](https://packagist.org/packages/hitechcloud/ai-shield-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 or newer
- Laravel 10, 11 or 12. Use Laravel 12 if you can: versions 10 and 11 are end of life and have unpatched security advisories, so Composer blocks them unless you allow it.
- [`hitechcloud/ai-shield-sdk`](https://github.com/hitechcloudvn/hitechcloud-ai-shield-sdk) and [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core), both installed by Composer.

## Installation

The package is on [Packagist](https://packagist.org/packages/hitechcloud/ai-shield-laravel) and is discovered automatically by Laravel:

```bash
composer require hitechcloud/ai-shield-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-ai-shield-config
```

The service provider and the `HiTechCloudAiShield` facade are registered automatically.

## Configuration

| Variable | Purpose |
| --- | --- |
| `HITECHCLOUD_AI_SHIELD_URL` | API base URL (default `https://ai-shield-api.hitechcloud.vn/v1`) |
| `HITECHCLOUD_AI_SHIELD_KEY` | API key |
| `HITECHCLOUD_AI_SHIELD_TIMEOUT`, `HITECHCLOUD_AI_SHIELD_MAX_RETRIES` | Timeout (30 s) and retries (3) |

Other keys in `config/hitechcloud-ai-shield.php`: `max_retry_delay` (longest wait before a retry, 30 s) and `headers` (sent with every request).

## Usage

```php
use HiTechCloud\AiShield\AiShieldClient;
use HiTechCloud\Laravel\AiShield\Facades\AiShield;

$result = AiShield::client()->models->listModels();

// or inject the client
public function show(AiShieldClient $client) { return $client->models->listModels(); }
```

Errors are `HiTechCloud\AiShield\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Available endpoint groups

| Group | Endpoints | Examples |
| --- | --- | --- |
| `chat` | 1 | OpenAI-compatible chat completion |
| `embeddings` | 1 | OpenAI-compatible embeddings |
| `models` | 1 | Model list of the upstream provider bound to the key |

Each group is a property of the client, for example `AiShield::client()->chat`. `php artisan hitechcloud:ai-shield:endpoints` prints every method with its path. Limits and error codes are described in the [SDK README](https://github.com/hitechcloudvn/hitechcloud-ai-shield-sdk#readme).

## Artisan

```bash
php artisan hitechcloud:ai-shield:ping        # check configuration and connectivity
php artisan hitechcloud:ai-shield:endpoints   # list the 3 endpoints
php artisan hitechcloud:about
```

## Testing

```bash
composer install
vendor/bin/phpunit
```

Bind your own `HiTechCloud\AiShield\HttpSender` in the container to fake HTTP in your application tests.

## License

MIT, see [LICENSE](LICENSE).

## Project documents

[License](LICENSE) · [Security policy](SECURITY.md) · [Contributing](CONTRIBUTING.md) · [Code of conduct](CODE_OF_CONDUCT.md) · [Support](SUPPORT.md) · [Changelog](CHANGELOG.md)
