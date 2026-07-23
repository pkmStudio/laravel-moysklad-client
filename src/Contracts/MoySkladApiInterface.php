<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Contracts;

/**
 * Общий marker contract для DTO-first API-групп МойСклад.
 *
 * Нужен для будущих registry/factory/decorator сценариев, где пользователь пакета
 * сможет заменить конкретную API-группу своей реализацией.
 */
interface MoySkladApiInterface
{
}
