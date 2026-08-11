<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\BonusTransactions\BonusTransactionsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\BonusTransactions\Contracts\BonusTransactionsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\BonusTransactions\DTOs\BonusTransactionDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\BonusTransactions\DTOs\BonusTransactionListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\BonusTransactions\Filters\BonusTransactionFilter;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new BonusTransactionsApi($this->client);
});

it('gets bonus transactions using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/bonustransaction', [
        'rows' => [[
            'id' => 'transaction-1',
            'name' => 'd00001',
            'applicable' => true,
            'bonusValue' => 15,
        ]],
    ]);

    $result = $this->api->getBonusTransactions(
        limit: 100,
        filter: BonusTransactionFilter::make()
            ->agent('https://example.test/counterparty-1')
            ->bonusProgram('https://example.test/bonus-1')
            ->applicable(true)
            ->bonusValueGreaterThan(10),
        expand: 'agent,bonusProgram',
        order: 'moment,desc',
    );

    expect($result)->toBeInstanceOf(BonusTransactionListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(BonusTransactionDto::class);
    expect($result->rows->all()[0]->bonusValue)->toBe(15);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/bonustransaction',
        'payload' => [
            'limit' => 100,
            'offset' => 0,
            'filter' => 'agent=https://example.test/counterparty-1;bonusProgram=https://example.test/bonus-1;applicable=true;bonusValue>10',
            'expand' => 'agent,bonusProgram',
            'order' => 'moment,desc',
        ],
    ]);
});

it('hydrates the bonus transaction dto shape without losing unknown fields', function () {
    $bonusTransaction = BonusTransactionDto::fromArray([
        'meta' => ['href' => 'https://example.test/transaction-1', 'type' => 'bonustransaction'],
        'id' => 'transaction-1',
        'accountId' => 'account-1',
        'owner' => ['meta' => ['href' => 'https://example.test/employee-1', 'type' => 'employee']],
        'agent' => ['meta' => ['href' => 'https://example.test/counterparty-1', 'type' => 'counterparty']],
        'group' => ['meta' => ['href' => 'https://example.test/group-1', 'type' => 'group']],
        'organization' => ['meta' => ['href' => 'https://example.test/org-1', 'type' => 'organization']],
        'parentDocument' => ['meta' => ['href' => 'https://example.test/retaildemand-1', 'type' => 'retaildemand']],
        'applicable' => true,
        'bonusProgram' => ['meta' => ['href' => 'https://example.test/bonus-1', 'type' => 'bonusprogram']],
        'bonusValue' => 15,
        'transactionType' => 'EARNING',
        'transactionStatus' => 'COMPLETED',
        'categoryType' => 'REGULAR',
        'code' => 'BT-1',
        'name' => 'd00001',
        'externalCode' => 'external-1',
        'description' => 'Начисление',
        'moment' => '2026-07-23 12:00:00',
        'created' => '2026-07-23 12:00:01',
        'updated' => '2026-07-23 12:00:02',
        'executionDate' => '2026-07-24 12:00:00',
        'shared' => false,
        'updatedBy' => 'admin@admin',
        'unknownField' => 'kept',
    ]);

    expect($bonusTransaction->meta)->toBeInstanceOf(MetaDto::class);
    expect($bonusTransaction->agent['meta']['type'])->toBe('counterparty');
    expect($bonusTransaction->bonusProgram['meta']['type'])->toBe('bonusprogram');
    expect($bonusTransaction->transactionType)->toBe('EARNING');
    expect($bonusTransaction->toArray()['unknownField'])->toBe('kept');
});

it('supports bonus transaction crud routes', function () {
    $this->client->willRespond('GET', 'entity/bonustransaction/transaction-1', [
        'id' => 'transaction-1',
        'name' => 'd00001',
    ]);
    $this->client->willRespond('POST', 'entity/bonustransaction', [
        'id' => 'transaction-1',
        'name' => 'd00001',
        'transactionType' => 'EARNING',
    ]);
    $this->client->willRespond('PUT', 'entity/bonustransaction/transaction-1', [
        'id' => 'transaction-1',
        'bonusValue' => 20,
    ]);

    $found = $this->api->getBonusTransactionById('transaction-1', expand: 'agent');
    $created = $this->api->createBonusTransaction(new BonusTransactionDto(
        name: 'd00001',
        applicable: true,
        agent: ['meta' => ['href' => 'https://example.test/counterparty-1', 'type' => 'counterparty']],
        bonusProgram: ['meta' => ['href' => 'https://example.test/bonus-1', 'type' => 'bonusprogram']],
        transactionType: 'EARNING',
        bonusValue: 15,
    ));
    $updated = $this->api->updateBonusTransaction('transaction-1', new BonusTransactionDto(bonusValue: 20));
    $this->api->deleteBonusTransaction('transaction-1');

    expect($found)->toBeInstanceOf(BonusTransactionDto::class);
    expect($created)->toBeInstanceOf(BonusTransactionDto::class);
    expect($updated->bonusValue)->toBe(20);
    expect($this->client->calls)->toBe([
        ['method' => 'GET', 'uri' => 'entity/bonustransaction/transaction-1', 'payload' => ['expand' => 'agent']],
        ['method' => 'POST', 'uri' => 'entity/bonustransaction', 'payload' => [
            'agent' => ['meta' => ['href' => 'https://example.test/counterparty-1', 'type' => 'counterparty']],
            'applicable' => true,
            'bonusProgram' => ['meta' => ['href' => 'https://example.test/bonus-1', 'type' => 'bonusprogram']],
            'bonusValue' => 15,
            'transactionType' => 'EARNING',
            'name' => 'd00001',
        ]],
        ['method' => 'PUT', 'uri' => 'entity/bonustransaction/transaction-1', 'payload' => ['bonusValue' => 20]],
        ['method' => 'DELETE', 'uri' => 'entity/bonustransaction/transaction-1', 'payload' => []],
    ]);
});

it('supports bonus transaction batch create and batch delete', function () {
    $this->client->willRespond('POST', 'entity/bonustransaction', [
        ['id' => 'transaction-1', 'name' => 'd00001'],
    ]);
    $this->client->willRespond('POST', 'entity/bonustransaction/delete', [
        ['meta' => ['href' => 'https://example.test/transaction-1', 'type' => 'bonustransaction']],
    ]);

    $created = $this->api->createBonusTransaction(new MoySkladDtoCollection([
        new BonusTransactionDto(name: 'd00001', transactionType: 'EARNING'),
    ]));
    $deleted = $this->api->deleteBonusTransactionsBatch(new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/transaction-1', type: 'bonustransaction')),
    ]));

    expect($created)->toBeInstanceOf(MoySkladDtoCollection::class);
    expect($created->all()[0])->toBeInstanceOf(BonusTransactionDto::class);
    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
});

it('exposes bonus transactions api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->bonusTransactionsApi())->toBeInstanceOf(BonusTransactionsApi::class);
    expect($sdk->bonusTransactionsApi())->toBeInstanceOf(BonusTransactionsApiInterface::class);
});
