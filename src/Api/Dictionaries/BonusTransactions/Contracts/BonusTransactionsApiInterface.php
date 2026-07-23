<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\BonusTransactions\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\BonusTransactions\DTOs\BonusTransactionDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\BonusTransactions\DTOs\BonusTransactionListDto;

/**
 * Контракт SDK-style API для группы `dictionaries/bonustransactions`.
 */
interface BonusTransactionsApiInterface extends MoySkladApiInterface
{
    /**
     * Получает список бонусных операций.
     */
    public function getBonusTransactions(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): BonusTransactionListDto;

    /**
     * Получает бонусную операцию по ID.
     */
    public function getBonusTransactionById(string $id, ?string $expand = null): BonusTransactionDto;

    /**
     * Создает одну бонусную операцию или создает/обновляет операции пачкой.
     *
     * @param BonusTransactionDto|MoySkladDtoCollection<BonusTransactionDto> $bonusTransaction
     * @return BonusTransactionDto|MoySkladDtoCollection<BonusTransactionDto>
     */
    public function createBonusTransaction(
        BonusTransactionDto|MoySkladDtoCollection $bonusTransaction,
        ?string $expand = null,
    ): BonusTransactionDto|MoySkladDtoCollection;

    /**
     * Обновляет бонусную операцию по ID.
     */
    public function updateBonusTransaction(
        string $id,
        BonusTransactionDto $bonusTransaction,
        ?string $expand = null,
    ): BonusTransactionDto;

    /**
     * Удаляет бонусную операцию по ID.
     */
    public function deleteBonusTransaction(string $id): void;

    /**
     * Удаляет бонусные операции пачкой по meta-ссылкам.
     *
     * @param MoySkladDtoCollection<BonusTransactionDto> $bonusTransactions
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteBonusTransactionsBatch(MoySkladDtoCollection $bonusTransactions): MoySkladDtoCollection;
}
