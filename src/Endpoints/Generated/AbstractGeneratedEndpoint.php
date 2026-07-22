<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Api\RemapApi;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

abstract readonly class AbstractGeneratedEndpoint
{
    private RemapApi $remapApi;

    public function __construct(
        MoySkladClientInterface $client,
    ) {
        $this->remapApi = new RemapApi($client);
    }

    /**
     * @param  array<string, scalar|null>  $path
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>
     */
    protected function operation(
        string $operationId,
        array $path = [],
        array $query = [],
        array|MoySkladDtoInterface|MoySkladDtoCollection|null $payload = null,
    ): array {
        return $this->remapApi->operation(
            operationId: $operationId,
            path: $path,
            query: $this->query($query),
            payload: $payload,
        );
    }

    /**
     * @template TDto of MoySkladDtoInterface
     *
     * @param  class-string<TDto>  $dtoClass
     * @param  array<string, mixed>  $data
     * @return TDto
     */
    protected function dto(string $dtoClass, array $data): MoySkladDtoInterface
    {
        return $dtoClass::fromArray($data);
    }

    /**
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>
     */
    private function query(array $query): array
    {
        return array_filter(array_map(
            static fn (mixed $value): mixed => $value instanceof MoySkladFilter ? (string) $value : $value,
            $query,
        ), static fn (mixed $value): bool => $value !== null && $value !== '');
    }
}
