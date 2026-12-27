<?php

// HiTechCloud AI Shield: configuration of hitechcloud/ai-shield-laravel.
// Publish with: php artisan vendor:publish --tag=hitechcloud-ai-shield-config

return [
    // API base URL; empty uses the SDK default (https://ai-shield-api.hitechcloud.vn/v1).
    'base_url' => env('HITECHCLOUD_AI_SHIELD_URL'),

    // API key (sent as a bearer token).
    'key' => env('HITECHCLOUD_AI_SHIELD_KEY'),

    // Request timeout (seconds) and retry policy.
    'timeout' => (float) env('HITECHCLOUD_AI_SHIELD_TIMEOUT', 30),
    'max_retries' => (int) env('HITECHCLOUD_AI_SHIELD_MAX_RETRIES', 3),
    'max_retry_delay' => (float) env('HITECHCLOUD_AI_SHIELD_MAX_RETRY_DELAY', 30),

    // Extra headers sent with every request.
    'headers' => [],
];
