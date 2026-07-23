<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Labels\Contracts;

use PkmStudio\MoySkladClient\Api\Dictionaries\Labels\DTOs\LabelPrintRequestDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Labels\DTOs\PrintLabelsResultDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;
use PkmStudio\MoySkladClient\Enums\EntityType;

/**
 * Контракт SDK-style API для группы `dictionaries/labels`.
 */
interface LabelsApiInterface extends MoySkladApiInterface
{
    /**
     * Запрашивает печать этикеток и ценников.
     */
    public function printLabels(string|EntityType $type, string $id, LabelPrintRequestDto $request): PrintLabelsResultDto;
}
