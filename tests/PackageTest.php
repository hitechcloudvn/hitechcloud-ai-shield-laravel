<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\AiShield\Tests;

use HiTechCloud\Laravel\AiShield\Console\EndpointsCommand;
use HiTechCloud\Laravel\AiShield\Facades\AiShield;
use HiTechCloud\AiShield\AiShieldClient;
use HiTechCloud\AiShield\Exception\NotFoundError;

final class PackageTest extends TestCase
{
    public function testClientIsBoundFromConfig(): void
    {
        $client = $this->app->make(AiShieldClient::class);
        self::assertSame($client, $this->app->make('hitechcloud-ai-shield'));
        self::assertSame($client, AiShield::client());
        self::assertSame('https://api.example.test/v1', $client->transport->baseUrl);
    }

    public function testRequestsGoThroughTheFakeSender(): void
    {
        AiShield::client()->models->listModels();
        self::assertSame('/v1/models', parse_url($this->sender->calls[0]['url'], PHP_URL_PATH));
        self::assertSame('GET', $this->sender->calls[0]['method']);
        self::assertStringContainsString('laravel/', $this->sender->calls[0]['headers']['User-Agent']);
        self::assertSame('Bearer test_key', $this->sender->calls[0]['headers']['Authorization']);
    }

    public function testApiErrorsAreTyped(): void
    {
        $this->useSender(new MockSender(404, '{"error":{"code":"not_found","message":"missing"}}'));
        $this->expectException(NotFoundError::class);
        AiShield::request('GET', '/missing');
    }

    public function testEndpointsCommand(): void
    {
        self::assertCount(3, EndpointsCommand::ENDPOINTS);
        $this->artisan('hitechcloud:ai-shield:endpoints')
            ->expectsOutputToContain('/chat/completions')
            ->assertExitCode(0);
    }

    public function testPingCommand(): void
    {
        $this->artisan('hitechcloud:ai-shield:ping')->expectsOutputToContain('https://api.example.test/v1')->assertExitCode(0);
        self::assertCount(1, $this->sender->calls);
    }

    public function testPingCommandFailsOnApiError(): void
    {
        $this->useSender(new MockSender(401, '{"error":"invalid_signature"}'));
        $this->artisan('hitechcloud:ai-shield:ping')->assertExitCode(1);
    }

    public function testAboutCommandListsThePackage(): void
    {
        $this->artisan('hitechcloud:about')->expectsOutputToContain('hitechcloud/ai-shield-laravel')->assertExitCode(0);
    }
}
