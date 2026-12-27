# HiTechCloud AI Shield cho Laravel

[English](README.md)

Gói tích hợp Laravel cho [SDK PHP HiTechCloud AI Shield](https://github.com/hitechcloudvn/hitechcloud-ai-shield-sdk) (`hitechcloud/ai-shield-sdk`), xây trên [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Yêu cầu: PHP 8.2+, Laravel 10, 11 hoặc 12 (khuyên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép).

## Cài đặt

Khi gói chưa lên Packagist, thêm repositories vào `composer.json` của ứng dụng:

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

Service provider và facade `HiTechCloudAiShield` được đăng ký tự động.

## Cấu hình

| Biến | Ý nghĩa |
| --- | --- |
| `HITECHCLOUD_AI_SHIELD_URL` | Địa chỉ API (mặc định `https://ai-shield-api.hitechcloud.vn/v1`) |
| `HITECHCLOUD_AI_SHIELD_KEY` | Khoá API |
| `HITECHCLOUD_AI_SHIELD_TIMEOUT`, `HITECHCLOUD_AI_SHIELD_MAX_RETRIES` | Thời gian chờ (30 giây) và số lần thử lại (3) |

## Sử dụng

```php
use HiTechCloud\Laravel\AiShield\Facades\AiShield;

$result = AiShield::client()->models->listModels();
```

Lỗi là lớp con của `HiTechCloud\AiShield\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Lệnh Artisan

```bash
php artisan hitechcloud:ai-shield:ping        # kiểm tra cấu hình và kết nối
php artisan hitechcloud:ai-shield:endpoints   # liệt kê 3 endpoint
php artisan hitechcloud:about
```

## Kiểm thử

```bash
composer install
vendor/bin/phpunit
```

## Giấy phép

MIT, xem [LICENSE](LICENSE).
