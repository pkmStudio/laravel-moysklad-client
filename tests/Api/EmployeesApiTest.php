<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Employees\Contracts\EmployeesApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Employees\DTOs\EmployeeDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Employees\DTOs\EmployeeListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Employees\DTOs\EmployeeRoleDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Employees\DTOs\EmployeeSecurityDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Employees\EmployeesApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Employees\Filters\EmployeeFilter;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new EmployeesApi($this->client);
});

it('gets employees using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/employee', [
        'rows' => [['id' => 'employee-1', 'name' => 'Иван Иванов', 'email' => 'ivan@example.test']],
    ]);

    $result = $this->api->getEmployees(
        filter: EmployeeFilter::make()->email('ivan@example.test')->archived(false),
    );

    expect($result)->toBeInstanceOf(EmployeeListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(EmployeeDto::class);
    expect($result->rows->all()[0]->email)->toBe('ivan@example.test');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/employee',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'email=ivan@example.test;archived=false'],
    ]);
});

it('hydrates the employee dto shape without losing unknown fields', function () {
    $employee = EmployeeDto::fromArray([
        'firstName' => 'Иван',
        'lastName' => 'Иванов',
        'salary' => ['value' => 1000.50],
        'image' => ['filename' => 'avatar.png'],
        'unknownField' => 'kept',
    ]);

    expect($employee->lastName)->toBe('Иванов');
    expect($employee->salary['value'])->toBe(1000.50);
    expect($employee->toArray()['unknownField'])->toBe('kept');
});

it('supports employee crud routes', function () {
    $this->client->willRespond('GET', 'entity/employee/employee-1', ['id' => 'employee-1', 'lastName' => 'Иванов']);
    $this->client->willRespond('POST', 'entity/employee', ['id' => 'employee-1', 'lastName' => 'Иванов']);
    $this->client->willRespond('PUT', 'entity/employee/employee-1', ['id' => 'employee-1', 'lastName' => 'Петров']);

    $found = $this->api->getEmployeeById('employee-1');
    $created = $this->api->createEmployee(new EmployeeDto(lastName: 'Иванов'));
    $updated = $this->api->updateEmployee('employee-1', new EmployeeDto(lastName: 'Петров'));
    $this->api->deleteEmployee('employee-1');

    expect($found)->toBeInstanceOf(EmployeeDto::class);
    expect($created->lastName)->toBe('Иванов');
    expect($updated->lastName)->toBe('Петров');
    expect($this->client->calls)->toBe([
        ['method' => 'GET', 'uri' => 'entity/employee/employee-1', 'payload' => []],
        ['method' => 'POST', 'uri' => 'entity/employee', 'payload' => ['lastName' => 'Иванов']],
        ['method' => 'PUT', 'uri' => 'entity/employee/employee-1', 'payload' => ['lastName' => 'Петров']],
        ['method' => 'DELETE', 'uri' => 'entity/employee/employee-1', 'payload' => []],
    ]);
});

it('supports employee batch routes', function () {
    $this->client->willRespond('POST', 'entity/employee/batch', [
        ['id' => 'employee-1', 'lastName' => 'Иванов'],
    ]);
    $this->client->willRespond('POST', 'entity/employee/delete', [
        ['meta' => ['href' => 'https://example.test/employee-1', 'type' => 'employee']],
    ]);

    $created = $this->api->createEmployeesBatch(new MoySkladDtoCollection([
        new EmployeeDto(lastName: 'Иванов'),
    ]));
    $deleted = $this->api->deleteEmployeesBatch(new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/employee-1', type: 'employee')),
    ]));

    expect($created->all()[0])->toBeInstanceOf(EmployeeDto::class);
    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
});

it('gets employee metadata', function () {
    $this->client->willRespond('GET', 'entity/employee/metadata', [
        'meta' => ['href' => 'https://api.moysklad.test/api/remap/1.2/entity/employee/metadata'],
        'attributes' => [['id' => 'attr-1', 'name' => 'Табельный номер']],
    ]);

    $metadata = $this->api->getEmployeeMetadata();

    expect($metadata)->toBeInstanceOf(MetadataDto::class);
    expect($metadata->attributes[0]['name'])->toBe('Табельный номер');
});

it('supports employee security routes', function () {
    $this->client->willRespond('GET', 'entity/employee/employee-1/security', [
        'isActive' => true,
        'login' => 'ivan',
        'role' => ['meta' => ['href' => 'https://example.test/role/worker', 'type' => 'role']],
    ]);
    $this->client->willRespond('PUT', 'entity/employee/employee-1/security', [
        'isActive' => true,
        'authorizedHosts' => ['127.0.0.1'],
    ]);

    $security = $this->api->getEmployeeSecurity('employee-1');
    $updated = $this->api->updateEmployeeSecurity('employee-1', new EmployeeSecurityDto(
        authorizedHosts: ['127.0.0.1'],
    ));

    expect($security)->toBeInstanceOf(EmployeeSecurityDto::class);
    expect($security->role)->toBeInstanceOf(EmployeeRoleDto::class);
    expect($updated->authorizedHosts)->toBe(['127.0.0.1']);
});

it('supports employee access routes', function () {
    $this->api->activateEmployee('employee-1', new MetaDto(href: 'https://example.test/role/worker', type: 'role'));
    $this->api->deactivateEmployee('employee-1');
    $this->api->resetEmployeePassword('employee-1');

    expect($this->client->calls)->toBe([
        [
            'method' => 'PUT',
            'uri' => 'entity/employee/employee-1/access/activate',
            'payload' => ['href' => 'https://example.test/role/worker', 'type' => 'role'],
        ],
        ['method' => 'PUT', 'uri' => 'entity/employee/employee-1/access/deactivate', 'payload' => []],
        ['method' => 'PUT', 'uri' => 'entity/employee/employee-1/access/resetpassword', 'payload' => []],
    ]);
});

it('supports employee role routes', function () {
    foreach (['admin', 'cashier', 'individual', 'owner', 'worker'] as $role) {
        $this->client->willRespond('GET', "entity/role/{$role}", [
            'meta' => ['href' => "https://example.test/role/{$role}", 'type' => 'role'],
            'permissions' => $role === 'individual' ? ['viewCompany' => true] : [],
        ]);
    }

    expect($this->api->getRoleAdmin())->toBeInstanceOf(EmployeeRoleDto::class);
    expect($this->api->getRoleCashier())->toBeInstanceOf(EmployeeRoleDto::class);
    expect($this->api->getRoleIndividual()->permissions['viewCompany'])->toBeTrue();
    expect($this->api->getRoleOwner())->toBeInstanceOf(EmployeeRoleDto::class);
    expect($this->api->getRoleWorker())->toBeInstanceOf(EmployeeRoleDto::class);
});

it('exposes employees api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->employeesApi())->toBeInstanceOf(EmployeesApi::class);
    expect($sdk->employeesApi())->toBeInstanceOf(EmployeesApiInterface::class);
});
