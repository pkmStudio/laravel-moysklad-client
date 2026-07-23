<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Labels;

use InvalidArgumentException;
use PkmStudio\MoySkladClient\Api\Dictionaries\Labels\Contracts\LabelsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Labels\DTOs\LabelPrintRequestDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Labels\DTOs\PrintLabelsResultDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Enums\MoySkladResponseMode;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class LabelsApi implements LabelsApiInterface
{
    /** @var array<int, string> */
    private const PRINTABLE_TYPES = ['product', 'service', 'bundle', 'variant'];

    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Запрашивает печать этикеток и ценников.
     *
     * Шаги:
     * 1. Проверяет, что `$type` относится к товарам, услугам, комплектам или модификациям.
     * 2. Выполняет `POST entity/{type}/{id}/export` с `LabelPrintRequestDto`.
     * 3. Возвращает `PrintLabelsResultDto` со статусом ответа и ссылкой из заголовка `Location`.
     *
     * @return PrintLabelsResultDto
     */
    public function printLabels(string|EntityType $type, string $id, LabelPrintRequestDto $request): PrintLabelsResultDto
    {
        $type = $this->printableType($type);

        return PrintLabelsResultDto::fromResponse($this->client->send(MoySkladRequest::post(
            "entity/{$type}/{$id}/export",
            $request,
            responseMode: MoySkladResponseMode::Redirect,
        )));
    }

    private function printableType(string|EntityType $type): string
    {
        $value = $type instanceof EntityType ? $type->value : $type;

        if (! in_array($value, self::PRINTABLE_TYPES, true)) {
            throw new InvalidArgumentException(
                'Печать этикеток доступна только для product, service, bundle и variant.',
            );
        }

        return $value;
    }
}
