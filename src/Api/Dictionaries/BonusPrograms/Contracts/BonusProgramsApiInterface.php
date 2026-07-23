<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\BonusPrograms\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\BonusPrograms\DTOs\BonusProgramDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\BonusPrograms\DTOs\BonusProgramListDto;

/**
 * Контракт SDK-style API для группы `dictionaries/bonusprograms`.
 */
interface BonusProgramsApiInterface extends MoySkladApiInterface
{
    /**
     * Получает список бонусных программ.
     */
    public function getBonusPrograms(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): BonusProgramListDto;

    /**
     * Получает бонусную программу по ID.
     */
    public function getBonusProgramById(string $id, ?string $expand = null): BonusProgramDto;

    /**
     * Создает бонусную программу.
     */
    public function createBonusProgram(BonusProgramDto $bonusProgram, ?string $expand = null): BonusProgramDto;

    /**
     * Обновляет бонусную программу по ID.
     */
    public function updateBonusProgram(string $id, BonusProgramDto $bonusProgram, ?string $expand = null): BonusProgramDto;

    /**
     * Удаляет бонусную программу по ID.
     */
    public function deleteBonusProgram(string $id): void;

    /**
     * Удаляет бонусные программы пачкой по meta-ссылкам.
     *
     * @param MoySkladDtoCollection<BonusProgramDto> $bonusPrograms
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteBonusProgramsBatch(MoySkladDtoCollection $bonusPrograms): MoySkladDtoCollection;
}
