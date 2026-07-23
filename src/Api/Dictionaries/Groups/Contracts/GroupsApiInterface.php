<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Groups\Contracts;

use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Groups\DTOs\GroupDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Groups\DTOs\GroupListDto;

/**
 * Контракт SDK-style API для группы `dictionaries/groups`.
 */
interface GroupsApiInterface extends MoySkladApiInterface
{
    /**
     * Получает список отделов.
     */
    public function getGroups(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): GroupListDto;

    /**
     * Получает отдел по ID.
     */
    public function getGroupById(string $id, ?string $expand = null): GroupDto;

    /**
     * Создает отдел.
     */
    public function createGroup(GroupDto $group, ?string $expand = null): GroupDto;

    /**
     * Обновляет отдел по ID.
     */
    public function updateGroup(string $id, GroupDto $group, ?string $expand = null): GroupDto;

    /**
     * Удаляет отдел по ID.
     */
    public function deleteGroup(string $id): void;
}
