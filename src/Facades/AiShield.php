<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\AiShield\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Facade for HiTechCloud\AiShield\AiShieldClient.
 *
 * @property-read \HiTechCloud\AiShield\Resources\ChatResource $chat
 * @property-read \HiTechCloud\AiShield\Resources\EmbeddingsResource $embeddings
 * @property-read \HiTechCloud\AiShield\Resources\ModelsResource $models
 * @method static mixed request(string $method, string $path, array $options = [])
 *
 * @see \HiTechCloud\AiShield\AiShieldClient
 */
final class AiShield extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'hitechcloud-ai-shield';
    }

    /** The underlying client, for resource access: AiShield::client()->chat->... */
    public static function client(): \HiTechCloud\AiShield\AiShieldClient
    {
        /** @var \HiTechCloud\AiShield\AiShieldClient */
        return static::getFacadeRoot();
    }
}
