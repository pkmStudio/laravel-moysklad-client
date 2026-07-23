<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Things\Contracts;

use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Things\DTOs\ThingDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Things\DTOs\ThingListDto;

/**
 * Контракт SDK-style API для группы `dictionaries/things`.
 */
interface ThingsApiInterface extends MoySkladApiInterface
{
    /**
     * Получает список серийных номеров.
     */
    public function getThings(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $order = null,
    ): ThingListDto;

    /**
     * Получает серийный номер по ID.
     */
    public function getThingById(string $id): ThingDto;
}
