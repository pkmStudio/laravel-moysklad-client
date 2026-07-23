<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Http;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\Contracts\MoySkladPayloadSerializerInterface;

/**
 * Базовая сериализация DTO payload'ов перед отправкой в transport.
 */
class MoySkladPayloadSerializer implements MoySkladPayloadSerializerInterface
{
    /**
     * @return array<mixed>
     */
    public function serialize(MoySkladDtoInterface|MoySkladDtoCollection|null $payload): array
    {
        return $payload?->toArray() ?? [];
    }
}
