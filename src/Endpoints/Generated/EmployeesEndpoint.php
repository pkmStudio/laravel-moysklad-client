<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `Employees` из Remap 1.2.
 */
final readonly class EmployeesEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Активировать сотрудника.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/employee/{id}/access/activate`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/employee/{id}/access/activate` через Laravel transport.
     * 5. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Meta`.
     * @return array<string, mixed>
     */
    public function activateEmployee(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): array
    {
        $response = $this->operation(
            'activateEmployee',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $response;
    }

    /**
     * Создать сотрудника.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/employee`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/employee` через Laravel transport.
     * 5. Возвращает ответ как `EmployeeDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Employee`.
     * @param string|null $expand Query-параметр `expand`.
     * @return EmployeeDto
     */
    public function createEmployee(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\EmployeeDto
    {
        $response = $this->operation(
            'createEmployee',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\EmployeeDto::class, $response);
    }

    /**
     * Создать или изменить сотрудников.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/employee/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/employee/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Employee`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createEmployeesBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createEmployeesBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Деактивировать сотрудника.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/employee/{id}/access/deactivate`.
     * 2. не передает query-параметры.
     * 3. Выполняет `PUT entity/employee/{id}/access/deactivate` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deactivateEmployee(string $id): array
    {
        $response = $this->operation(
            'deactivateEmployee',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить сотрудника.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/employee/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/employee/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteEmployee(string $id): array
    {
        $response = $this->operation(
            'deleteEmployee',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить сотрудников.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/employee/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/employee/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Employee`.
     * @return DeleteRowResultDto
     */
    public function deleteEmployeesBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteEmployeesBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить сотрудника по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/employee/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/employee/{id}` через Laravel transport.
     * 4. Возвращает ответ как `EmployeeDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return EmployeeDto
     */
    public function getEmployeeById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\EmployeeDto
    {
        $response = $this->operation(
            'getEmployeeById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\EmployeeDto::class, $response);
    }

    /**
     * Получить метаданные товаров.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/employee/metadata`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/employee/metadata` через Laravel transport.
     * 4. Возвращает ответ как `MetadataDto`.
     *
     * @return MetadataDto
     */
    public function getEmployeeMetadata(): \PkmStudio\MoySkladClient\DTOs\Generated\MetadataDto
    {
        $response = $this->operation(
            'getEmployeeMetadata',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\MetadataDto::class, $response);
    }

    /**
     * Получить права сотрудника.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/employee/{id}/security`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/employee/{id}/security` через Laravel transport.
     * 4. Возвращает ответ как `EmployeeSecurityDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return EmployeeSecurityDto
     */
    public function getEmployeeSecurity(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\EmployeeSecurityDto
    {
        $response = $this->operation(
            'getEmployeeSecurity',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\EmployeeSecurityDto::class, $response);
    }

    /**
     * Получить список сотрудников.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/employee`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 3. Выполняет `GET entity/employee` через Laravel transport.
     * 4. Возвращает ответ как `EmployeeListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @return EmployeeListDto
     */
    public function getEmployees(int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\EmployeeListDto
    {
        $response = $this->operation(
            'getEmployees',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter, 'expand' => $expand, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\EmployeeListDto::class, $response);
    }

    /**
     * Получить роль администратора.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/role/admin`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/role/admin` через Laravel transport.
     * 4. Возвращает ответ как `EmployeeRoleDto`.
     *
     * @return EmployeeRoleDto
     */
    public function getRoleAdmin(): \PkmStudio\MoySkladClient\DTOs\Generated\EmployeeRoleDto
    {
        $response = $this->operation(
            'getRoleAdmin',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\EmployeeRoleDto::class, $response);
    }

    /**
     * Получить роль кассира.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/role/cashier`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/role/cashier` через Laravel transport.
     * 4. Возвращает ответ как `EmployeeRoleDto`.
     *
     * @return EmployeeRoleDto
     */
    public function getRoleCashier(): \PkmStudio\MoySkladClient\DTOs\Generated\EmployeeRoleDto
    {
        $response = $this->operation(
            'getRoleCashier',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\EmployeeRoleDto::class, $response);
    }

    /**
     * Получить индивидуальную роль.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/role/individual`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/role/individual` через Laravel transport.
     * 4. Возвращает ответ как `EmployeeRoleDto`.
     *
     * @return EmployeeRoleDto
     */
    public function getRoleIndividual(): \PkmStudio\MoySkladClient\DTOs\Generated\EmployeeRoleDto
    {
        $response = $this->operation(
            'getRoleIndividual',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\EmployeeRoleDto::class, $response);
    }

    /**
     * Получить роль владельца аккаунта.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/role/owner`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/role/owner` через Laravel transport.
     * 4. Возвращает ответ как `EmployeeRoleDto`.
     *
     * @return EmployeeRoleDto
     */
    public function getRoleOwner(): \PkmStudio\MoySkladClient\DTOs\Generated\EmployeeRoleDto
    {
        $response = $this->operation(
            'getRoleOwner',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\EmployeeRoleDto::class, $response);
    }

    /**
     * Получить роль сотрудника производства.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/role/worker`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/role/worker` через Laravel transport.
     * 4. Возвращает ответ как `EmployeeRoleDto`.
     *
     * @return EmployeeRoleDto
     */
    public function getRoleWorker(): \PkmStudio\MoySkladClient\DTOs\Generated\EmployeeRoleDto
    {
        $response = $this->operation(
            'getRoleWorker',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\EmployeeRoleDto::class, $response);
    }

    /**
     * Сбросить пароль сотрудника.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/employee/{id}/access/resetpassword`.
     * 2. не передает query-параметры.
     * 3. Выполняет `PUT entity/employee/{id}/access/resetpassword` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function resetEmployeePassword(string $id): array
    {
        $response = $this->operation(
            'resetEmployeePassword',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Обновить сотрудника.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/employee/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/employee/{id}` через Laravel transport.
     * 5. Возвращает ответ как `EmployeeDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Employee`.
     * @param string|null $expand Query-параметр `expand`.
     * @return EmployeeDto
     */
    public function updateEmployee(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\EmployeeDto
    {
        $response = $this->operation(
            'updateEmployee',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\EmployeeDto::class, $response);
    }

    /**
     * Изменить права сотрудника.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/employee/{id}/security`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/employee/{id}/security` через Laravel transport.
     * 5. Возвращает ответ как `EmployeeSecurityDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `EmployeeSecurity`.
     * @return EmployeeSecurityDto
     */
    public function updateEmployeeSecurity(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\EmployeeSecurityDto
    {
        $response = $this->operation(
            'updateEmployeeSecurity',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\EmployeeSecurityDto::class, $response);
    }

}
