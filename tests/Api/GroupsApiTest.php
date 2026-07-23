<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Dictionaries\Groups\Contracts\GroupsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Groups\DTOs\GroupDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Groups\DTOs\GroupListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Groups\Filters\GroupFilter;
use PkmStudio\MoySkladClient\Api\Dictionaries\Groups\GroupsApi;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new GroupsApi($this->client);
});

it('gets groups using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/group', [
        'rows' => [['id' => 'group-1', 'name' => 'Основной', 'index' => 0]],
    ]);

    $result = $this->api->getGroups(
        search: 'Осн',
        filter: GroupFilter::make()->name('Основной')->index(0),
        order: 'name,asc',
    );

    expect($result)->toBeInstanceOf(GroupListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(GroupDto::class);
    expect($result->rows->all()[0]->name)->toBe('Основной');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/group',
        'payload' => [
            'limit' => 1000,
            'offset' => 0,
            'search' => 'Осн',
            'filter' => 'name=Основной;index=0',
            'order' => 'name,asc',
        ],
    ]);
});

it('hydrates the group dto shape without losing unknown fields', function () {
    $group = GroupDto::fromArray([
        'id' => 'group-1',
        'accountId' => 'account-1',
        'name' => 'Основной',
        'index' => 1,
        'unknownField' => 'kept',
    ]);

    expect($group->id)->toBe('group-1');
    expect($group->accountId)->toBe('account-1');
    expect($group->index)->toBe(1);
    expect($group->toArray()['unknownField'])->toBe('kept');
});

it('supports group crud routes', function () {
    $this->client->willRespond('GET', 'entity/group/group-1', ['id' => 'group-1', 'name' => 'Основной']);
    $this->client->willRespond('POST', 'entity/group', ['id' => 'group-2', 'name' => 'Новый отдел']);
    $this->client->willRespond('PUT', 'entity/group/group-2', ['id' => 'group-2', 'name' => 'Новое имя отдела']);

    $found = $this->api->getGroupById('group-1');
    $created = $this->api->createGroup(new GroupDto(name: 'Новый отдел'));
    $updated = $this->api->updateGroup('group-2', new GroupDto(name: 'Новое имя отдела'));
    $this->api->deleteGroup('group-2');

    expect($found)->toBeInstanceOf(GroupDto::class);
    expect($created->name)->toBe('Новый отдел');
    expect($updated->name)->toBe('Новое имя отдела');
    expect($this->client->calls)->toBe([
        ['method' => 'GET', 'uri' => 'entity/group/group-1', 'payload' => []],
        ['method' => 'POST', 'uri' => 'entity/group', 'payload' => ['name' => 'Новый отдел']],
        ['method' => 'PUT', 'uri' => 'entity/group/group-2', 'payload' => ['name' => 'Новое имя отдела']],
        ['method' => 'DELETE', 'uri' => 'entity/group/group-2', 'payload' => []],
    ]);
});

it('exposes groups api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->groupsApi())->toBeInstanceOf(GroupsApi::class);
    expect($sdk->groupsApi())->toBeInstanceOf(GroupsApiInterface::class);
});
