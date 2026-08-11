<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Employees;

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Employees\Contracts\EmployeesApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Employees\DTOs\EmployeeDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Employees\DTOs\EmployeeListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Employees\DTOs\EmployeeRoleDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Employees\DTOs\EmployeeSecurityDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class EmployeesApi implements EmployeesApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список сотрудников.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 2. Выполняет `GET entity/employee` через Laravel transport.
     * 3. Возвращает ответ как `EmployeeListDto` с коллекцией `EmployeeDto` в `rows`.
     *
     * @return EmployeeListDto
     */
    public function getEmployees(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): EmployeeListDto {
        return EmployeeListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Employee->endpoint(),
            $this->query(compact('limit', 'offset', 'search', 'filter', 'expand', 'order')),
        ))->array());
    }

    /**
     * Создает сотрудника.
     *
     * Шаги:
     * 1. Принимает `EmployeeDto` с фамилией и прочими полями сотрудника.
     * 2. Выполняет `POST entity/employee`.
     * 3. Возвращает созданного сотрудника как `EmployeeDto`.
     *
     * @return EmployeeDto
     */
    public function createEmployee(EmployeeDto $employee, ?string $expand = null): EmployeeDto
    {
        return EmployeeDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::Employee->endpoint(),
            $employee,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Создает или обновляет сотрудников пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию `EmployeeDto`.
     * 2. Выполняет `POST entity/employee/batch`.
     * 3. Возвращает результат как коллекцию `EmployeeDto`.
     *
     * @param MoySkladDtoCollection<EmployeeDto> $employees
     * @return MoySkladDtoCollection<EmployeeDto>
     */
    public function createEmployeesBatch(MoySkladDtoCollection $employees, ?string $expand = null): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromBatchRows(EmployeeDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::Employee->endpoint().'/batch',
            $employees,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Получает сотрудника по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/employee/{id}`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает ответ как `EmployeeDto`.
     *
     * @return EmployeeDto
     */
    public function getEmployeeById(string $id, ?string $expand = null): EmployeeDto
    {
        return EmployeeDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Employee->endpoint()."/{$id}",
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Обновляет сотрудника по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/employee/{id}`.
     * 2. Сериализует `EmployeeDto` в JSON payload.
     * 3. Выполняет PUT-запрос и возвращает `EmployeeDto`.
     *
     * @return EmployeeDto
     */
    public function updateEmployee(string $id, EmployeeDto $employee, ?string $expand = null): EmployeeDto
    {
        return EmployeeDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::Employee->endpoint()."/{$id}",
            $employee,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Удаляет сотрудника по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/employee/{id}`.
     * 2. Выполняет DELETE-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deleteEmployee(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::Employee->endpoint()."/{$id}"));
    }

    /**
     * Удаляет сотрудников пачкой по meta-ссылкам.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых сотрудников.
     * 2. Выполняет `POST entity/employee/delete`.
     * 3. Возвращает результат удаления по каждой строке как `DeleteResultDto`.
     *
     * @param MoySkladDtoCollection<EmployeeDto> $employees
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteEmployeesBatch(MoySkladDtoCollection $employees): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromRows(DeleteResultDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::Employee->endpoint().'/delete',
            $employees,
        ))->array());
    }

    /**
     * Получает metadata сотрудников.
     *
     * Шаги:
     * 1. Выполняет `GET entity/employee/metadata`.
     * 2. Гидратирует metadata сотрудника и доп. поля.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getEmployeeMetadata(): MetadataDto
    {
        return MetadataDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Employee->endpoint().'/metadata',
        ))->array());
    }

    /**
     * Получает права доступа сотрудника.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/employee/{id}/security`.
     * 2. Выполняет GET-запрос.
     * 3. Возвращает настройки безопасности как `EmployeeSecurityDto`.
     */
    public function getEmployeeSecurity(string $id): EmployeeSecurityDto
    {
        return EmployeeSecurityDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Employee->endpoint()."/{$id}/security",
        ))->array());
    }

    /**
     * Обновляет права доступа сотрудника.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/employee/{id}/security`.
     * 2. Сериализует `EmployeeSecurityDto` в JSON payload.
     * 3. Возвращает обновленные права как `EmployeeSecurityDto`.
     */
    public function updateEmployeeSecurity(string $id, EmployeeSecurityDto $security): EmployeeSecurityDto
    {
        return EmployeeSecurityDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::Employee->endpoint()."/{$id}/security",
            $security,
        ))->array());
    }

    /**
     * Активирует доступ сотрудника.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/employee/{id}/access/activate`.
     * 2. Передает meta роли сотрудника.
     * 3. Выполняет PUT-запрос без тела ответа.
     */
    public function activateEmployee(string $id, MetaDto $role): void
    {
        $this->client->send(MoySkladRequest::put(
            EntityType::Employee->endpoint()."/{$id}/access/activate",
            $role,
        ));
    }

    /**
     * Деактивирует доступ сотрудника.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/employee/{id}/access/deactivate`.
     * 2. Выполняет PUT-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deactivateEmployee(string $id): void
    {
        $this->client->send(MoySkladRequest::put(
            EntityType::Employee->endpoint()."/{$id}/access/deactivate",
        ));
    }

    /**
     * Сбрасывает пароль сотрудника.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/employee/{id}/access/resetpassword`.
     * 2. Выполняет PUT-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function resetEmployeePassword(string $id): void
    {
        $this->client->send(MoySkladRequest::put(
            EntityType::Employee->endpoint()."/{$id}/access/resetpassword",
        ));
    }

    /**
     * Получает роль администратора.
     *
     * Шаги:
     * 1. Выполняет `GET entity/role/admin`.
     * 2. Гидратирует metadata роли.
     * 3. Возвращает `EmployeeRoleDto`.
     */
    public function getRoleAdmin(): EmployeeRoleDto
    {
        return $this->role('admin');
    }

    /**
     * Получает роль кассира.
     *
     * Шаги:
     * 1. Выполняет `GET entity/role/cashier`.
     * 2. Гидратирует metadata роли.
     * 3. Возвращает `EmployeeRoleDto`.
     */
    public function getRoleCashier(): EmployeeRoleDto
    {
        return $this->role('cashier');
    }

    /**
     * Получает индивидуальную роль.
     *
     * Шаги:
     * 1. Выполняет `GET entity/role/individual`.
     * 2. Гидратирует metadata роли и permissions.
     * 3. Возвращает `EmployeeRoleDto`.
     */
    public function getRoleIndividual(): EmployeeRoleDto
    {
        return $this->role('individual');
    }

    /**
     * Получает роль владельца.
     *
     * Шаги:
     * 1. Выполняет `GET entity/role/owner`.
     * 2. Гидратирует metadata роли.
     * 3. Возвращает `EmployeeRoleDto`.
     */
    public function getRoleOwner(): EmployeeRoleDto
    {
        return $this->role('owner');
    }

    /**
     * Получает роль работника.
     *
     * Шаги:
     * 1. Выполняет `GET entity/role/worker`.
     * 2. Гидратирует metadata роли.
     * 3. Возвращает `EmployeeRoleDto`.
     */
    public function getRoleWorker(): EmployeeRoleDto
    {
        return $this->role('worker');
    }

    private function role(string $role): EmployeeRoleDto
    {
        return EmployeeRoleDto::fromArray($this->client->send(MoySkladRequest::get("entity/role/{$role}"))->array());
    }

    /**
     * @param array<string, mixed> $query
     * @return array<string, mixed>
     */
    private function query(array $query): array
    {
        return array_filter(array_map(
            static fn (mixed $value): mixed => $value instanceof \Stringable ? (string) $value : $value,
            $query,
        ), static fn (mixed $value): bool => $value !== null && $value !== '');
    }
}
