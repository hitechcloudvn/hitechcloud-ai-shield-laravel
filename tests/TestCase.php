<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\AiShield\Tests;

use HiTechCloud\Laravel\Core\CoreServiceProvider;
use HiTechCloud\Laravel\AiShield\Facades\AiShield;
use HiTechCloud\Laravel\AiShield\AiShieldServiceProvider;
use HiTechCloud\AiShield\HttpSender;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected MockSender $sender;

    protected function setUp(): void
    {
        parent::setUp();
        $this->useSender(new MockSender());
    }

    protected function useSender(MockSender $sender): void
    {
        $this->sender = $sender;
        $this->app->instance(HttpSender::class, $sender);
        $this->app->forgetInstance(\HiTechCloud\AiShield\AiShieldClient::class);
        AiShield::clearResolvedInstances();
    }

    protected function getPackageProviders($app): array
    {
        return [CoreServiceProvider::class, AiShieldServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['HiTechCloudAiShield' => AiShield::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('hitechcloud-ai-shield.base_url', 'https://api.example.test/v1');
        $app['config']->set('hitechcloud-ai-shield.key', 'test_key');
    }
}
