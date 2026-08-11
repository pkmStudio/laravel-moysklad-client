<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\Prepayments\PrepaymentsApi;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new PrepaymentsApi($this->client);
});

it('supports prepayment metadata attribute route', function () {
    $this->client->willRespond('POST', 'entity/prepayment/metadata/attributes', [
        'id' => 'attr-1',
        'name' => 'Источник предоплаты',
    ]);

    $attribute = $this->api->createPrepaymentMetadataAttribute(new AttributeMetaInfoDto(name: 'Источник предоплаты'));

    expect($attribute)->toBeInstanceOf(AttributeMetaInfoDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'POST',
        'uri' => 'entity/prepayment/metadata/attributes',
        'payload' => ['name' => 'Источник предоплаты'],
    ]);
});

it('exposes prepayments api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->prepaymentsApi())->toBeInstanceOf(PrepaymentsApi::class);
});
