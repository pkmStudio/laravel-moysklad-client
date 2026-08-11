<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Common;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\Enums\MoySkladResponseMode;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

/**
 * Базовый executor для document API-классов.
 *
 * Хранит общую отправку запросов Remap 1.2, нормализацию query-параметров
 * и гидратацию DTO/коллекций.
 */
abstract readonly class AbstractDocumentsApi
{
    public function __construct(
        protected MoySkladClientInterface $client,
    ) {}

    /**
     * @template T of MoySkladDtoInterface
     *
     * @param class-string<T> $dtoClass
     * @return T
     */
    protected function getDto(string $uri, array $query, string $dtoClass): MoySkladDtoInterface
    {
        return $dtoClass::fromArray($this->client->send(MoySkladRequest::get(
            $uri,
            $this->query($query),
        ))->array());
    }

    /**
     * @template T of MoySkladDtoInterface
     *
     * @param class-string<T> $dtoClass
     * @return T
     */
    protected function postDto(string $uri, ?MoySkladDtoInterface $payload, array $query, string $dtoClass): MoySkladDtoInterface
    {
        return $dtoClass::fromArray($this->client->send(MoySkladRequest::post(
            $uri,
            $payload,
            $this->query($query),
        ))->array());
    }

    /**
     * @template T of MoySkladDtoInterface
     *
     * @param class-string<T> $dtoClass
     * @return T
     */
    protected function putDto(string $uri, ?MoySkladDtoInterface $payload, array $query, string $dtoClass): MoySkladDtoInterface
    {
        return $dtoClass::fromArray($this->client->send(MoySkladRequest::put(
            $uri,
            $payload,
            $this->query($query),
        ))->array());
    }

    /**
     * @template T of MoySkladDtoInterface
     *
     * @param class-string<T> $dtoClass
     * @return MoySkladDtoCollection<T>
     */
    protected function postCollection(
        string $uri,
        MoySkladDtoCollection $payload,
        array $query,
        string $dtoClass,
    ): MoySkladDtoCollection {
        return MoySkladDtoCollection::fromBatchRows($dtoClass, $this->client->send(MoySkladRequest::post(
            $uri,
            $payload,
            $this->query($query),
        ))->array());
    }

    protected function deleteVoid(string $uri, array $query = []): void
    {
        $this->client->send(MoySkladRequest::delete(
            $uri,
            $this->query($query),
            responseMode: MoySkladResponseMode::Empty,
        ));
    }

    /**
     * @param array<string, mixed> $query
     * @return array<string, mixed>
     */
    protected function query(array $query): array
    {
        return array_filter(
            array_map(
                static fn (mixed $value): mixed => $value instanceof \Stringable ? (string) $value : $value,
                $query,
            ),
            static fn (mixed $value): bool => $value !== null && $value !== '',
        );
    }
}
