<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Contracts;

use PkmStudio\MoySkladClient\Common\DTOs\MoySkladDtoCollection;

/**
 * Контракт сериализации DTO payload'ов в JSON-ready массивы.
 */
interface MoySkladPayloadSerializerInterface
{
    /**
     * @return array<mixed>
     */
    public function serialize(MoySkladDtoInterface|MoySkladDtoCollection|null $payload): array;
}
