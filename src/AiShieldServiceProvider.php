<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\AiShield;

use HiTechCloud\Laravel\Core\BaseServiceProvider;
use HiTechCloud\Laravel\Core\ConfigRepository;
use Illuminate\Contracts\Foundation\Application;
use HiTechCloud\AiShield\AiShieldClient;
use HiTechCloud\AiShield\HttpSender;

/** Registers the HiTechCloud AI Shield client, facade alias, commands. */
final class AiShieldServiceProvider extends BaseServiceProvider
{
    public const VERSION = '0.1.0';

    protected function configKey(): string
    {
        return 'hitechcloud-ai-shield';
    }

    protected function configPath(): string
    {
        return __DIR__ . '/../config/hitechcloud-ai-shield.php';
    }

    protected function clientClass(): string
    {
        return AiShieldClient::class;
    }

    protected function packageName(): string
    {
        return 'hitechcloud/ai-shield-laravel';
    }

    protected function packageVersion(): string
    {
        return self::VERSION;
    }

    protected function commandClasses(): array
    {
        return [Console\PingCommand::class, Console\EndpointsCommand::class];
    }

    protected function makeClient(Application $app, array $config): object
    {
        $options = ConfigRepository::clientOptions($config);
        $options['userAgent'] = 'laravel/' . $app->version();
        $sender = $this->optional($app, HttpSender::class);
        if ($sender instanceof HttpSender) {
            $options['sender'] = $sender;
        }

        return new AiShieldClient($options);
    }
}
