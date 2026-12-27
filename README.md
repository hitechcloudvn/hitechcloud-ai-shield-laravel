# HiTechCloud AI Shield for Laravel

[Tiếng Việt](README.vi.md)

Laravel integration for the [HiTechCloud AI Shield PHP SDK](https://github.com/hitechcloudvn/hitechcloud-ai-shield-sdk) (`hitechcloud/ai-shield-sdk`), built on [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Requirements: PHP 8.2+, Laravel 10, 11 or 12 (Laravel 12 recommended: 10 and 11 are end-of-life and have unpatched security advisories, so Composer blocks them unless you allow it).

## Installation

Until the packages are published on Packagist, add the repositories to your application's `composer.json`:

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-ai-shield-laravel"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-ai-shield-sdk"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-laravel-core"}
]
```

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

## Usage

```php
use HiTechCloud\AiShield\AiShieldClient;
use HiTechCloud\Laravel\AiShield\Facades\AiShield;

$result = AiShield::client()->models->listModels();

// or inject the client
public function show(AiShieldClient $client) { return $client->models->listModels(); }
```

Errors are `HiTechCloud\AiShield\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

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
