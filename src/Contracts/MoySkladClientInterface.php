<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Contracts;

/**
 * Контракт HTTP-клиента для работы с API МойСклад.
 *
 * Все методы должны:
 * - Возвращать декодированный JSON-ответ как массив.
 * - Бросать доменные исключения при ошибках транспорта/валидации.
 * - Принимать относительный URI в формате API (`entity/...`).
 */
interface MoySkladClientInterface
{
    /**
     * Выполняет GET-запрос.
     *
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>
     */
    public function get(string $uri, array $query = []): array;

    /**
     * Выполняет POST-запрос.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function post(string $uri, array $data = []): array;

    /**
     * Выполняет PUT-запрос.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function put(string $uri, array $data = []): array;

    /**
     * Выполняет PATCH-запрос.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function patch(string $uri, array $data = []): array;

    /**
     * Выполняет DELETE-запрос.
     */
    public function delete(string $uri): void;
}
