<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Contracts;

/**
 * Контракт DTO сущностей МойСклад.
 *
 * DTO отвечают только за форму данных API: сериализацию payload'ов и гидратацию ответов. Транспорт
 * по-прежнему отправляет JSON, поэтому на самой нижней границе DTO превращаются в массивы.
 */
interface MoySkladDtoInterface
{
    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): static;

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array;
}
