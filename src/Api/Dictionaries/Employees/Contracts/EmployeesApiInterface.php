<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Employees\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Employees\DTOs\EmployeeDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Employees\DTOs\EmployeeListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Employees\DTOs\EmployeeRoleDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Employees\DTOs\EmployeeSecurityDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

/**
 * Контракт SDK-style API для группы `dictionaries/employees`.
 */
interface EmployeesApiInterface extends MoySkladApiInterface
{
    public function getEmployees(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): EmployeeListDto;

    public function createEmployee(EmployeeDto $employee, ?string $expand = null): EmployeeDto;

    /**
     * @param MoySkladDtoCollection<EmployeeDto> $employees
     * @return MoySkladDtoCollection<EmployeeDto>
     */
    public function createEmployeesBatch(MoySkladDtoCollection $employees, ?string $expand = null): MoySkladDtoCollection;

    public function getEmployeeById(string $id, ?string $expand = null): EmployeeDto;

    public function updateEmployee(string $id, EmployeeDto $employee, ?string $expand = null): EmployeeDto;

    public function deleteEmployee(string $id): void;

    /**
     * @param MoySkladDtoCollection<EmployeeDto> $employees
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteEmployeesBatch(MoySkladDtoCollection $employees): MoySkladDtoCollection;

    public function getEmployeeMetadata(): MetadataDto;

    public function getEmployeeSecurity(string $id): EmployeeSecurityDto;

    public function updateEmployeeSecurity(string $id, EmployeeSecurityDto $security): EmployeeSecurityDto;

    public function activateEmployee(string $id, MetaDto $role): void;

    public function deactivateEmployee(string $id): void;

    public function resetEmployeePassword(string $id): void;

    public function getRoleAdmin(): EmployeeRoleDto;

    public function getRoleCashier(): EmployeeRoleDto;

    public function getRoleIndividual(): EmployeeRoleDto;

    public function getRoleOwner(): EmployeeRoleDto;

    public function getRoleWorker(): EmployeeRoleDto;
}
