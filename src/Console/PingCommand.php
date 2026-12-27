<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\AiShield\Console;

use Illuminate\Console\Command;
use HiTechCloud\AiShield\AiShieldClient;
use HiTechCloud\AiShield\Exception\ApiError;

/** Checks connectivity and credentials by calling listModels (GET /models). */
final class PingCommand extends Command
{
    /** @var string */
    protected $signature = 'hitechcloud:ai-shield:ping';

    /** @var string */
    protected $description = 'Check the connection to HiTechCloud AI Shield';

    public function handle(AiShieldClient $client): int
    {
        $this->line('Base URL: ' . $client->transport->baseUrl);
        try {
            $result = $client->models->listModels();
        } catch (ApiError $error) {
            $this->error(sprintf('HTTP %d %s: %s', $error->status, $error->errorCode ?? '', $error->getMessage()));

            return self::FAILURE;
        }
        $this->info('OK: GET /models');
        $this->line((string) json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        return self::SUCCESS;
    }
}
