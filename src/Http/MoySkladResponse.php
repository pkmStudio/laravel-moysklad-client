<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Http;

use PkmStudio\MoySkladClient\Enums\MoySkladResponseMode;

/**
 * Нормализованный ответ транспорта МойСклад.
 */
final readonly class MoySkladResponse
{
    /**
     * @param  array<string, mixed>  $json
     * @param  array<string, array<int, string>>  $headers
     */
    public function __construct(
        public int $status,
        public array $headers = [],
        public array $json = [],
        public string $body = '',
        public MoySkladResponseMode $mode = MoySkladResponseMode::Json,
        public bool $fromCache = false,
    ) {}

    /**
     * Совместимый array-view для старых endpoint'ов и событий.
     *
     * @return array<string, mixed>
     */
    public function array(): array
    {
        return $this->json;
    }
}
