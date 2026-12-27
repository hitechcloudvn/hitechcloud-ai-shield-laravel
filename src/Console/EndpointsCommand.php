<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\AiShield\Console;

use Illuminate\Console\Command;

/** Lists the HiTechCloud AI Shield endpoints covered by the SDK. */
final class EndpointsCommand extends Command
{
    /** @var list<array{0: string, 1: string, 2: string, 3: string}> */
    public const ENDPOINTS = [
        ['POST', '/chat/completions', 'chat->createChatCompletion()', ''],
        ['POST', '/embeddings', 'embeddings->createEmbedding()', ''],
        ['GET', '/models', 'models->listModels()', ''],
    ];

    /** @var string */
    protected $signature = 'hitechcloud:ai-shield:endpoints';

    /** @var string */
    protected $description = 'List the HiTechCloud AI Shield API endpoints available through the SDK';

    public function handle(): int
    {
        $this->table(['Method', 'Path', 'SDK call', 'Notes'], self::ENDPOINTS);
        $this->line(\count(self::ENDPOINTS) . ' endpoints. Facade: HiTechCloudAiShield::client()->...');

        return self::SUCCESS;
    }
}
