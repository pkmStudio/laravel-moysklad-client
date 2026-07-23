<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Labels\Contracts\LabelsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Labels\DTOs\LabelPrintRequestDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Labels\DTOs\PrintLabelsResultDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Labels\DTOs\SalePriceDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Labels\LabelsApi;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Enums\MoySkladResponseMode;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new LabelsApi($this->client);
});

it('prints labels and returns redirect location', function () {
    $this->client->willRespondWith(
        'POST',
        'entity/product/product-1/export',
        status: 303,
        headers: ['Location' => ['https://example.test/labels.pdf'], 'Content-Type' => ['application/json']],
    );

    $result = $this->api->printLabels(EntityType::Product, 'product-1', labelPrintRequest());

    expect($result)->toBeInstanceOf(PrintLabelsResultDto::class);
    expect($result->status)->toBe(303);
    expect($result->location)->toBe('https://example.test/labels.pdf');
    expect($this->client->calls[0])->toBe([
        'method' => 'POST',
        'uri' => 'entity/product/product-1/export',
        'payload' => [
            'organization' => ['meta' => ['href' => 'https://example.test/organization', 'type' => 'organization']],
            'count' => 10,
            'salePrice' => ['priceType' => ['meta' => ['href' => 'https://example.test/pricetype', 'type' => 'pricetype']]],
            'template' => ['meta' => ['href' => 'https://example.test/template', 'type' => 'embeddedtemplate']],
        ],
    ]);
    expect($this->client->responseModes[0])->toBe(MoySkladResponseMode::Redirect);
});

it('hydrates the label print request dto shape without losing unknown fields', function () {
    $request = LabelPrintRequestDto::fromArray([
        'organization' => ['meta' => ['href' => 'https://example.test/organization']],
        'count' => 5,
        'salePrice' => ['priceType' => ['meta' => ['href' => 'https://example.test/pricetype']]],
        'template' => ['meta' => ['href' => 'https://example.test/template']],
        'unknownField' => 'kept',
    ]);

    expect($request->count)->toBe(5);
    expect($request->salePrice)->toBeInstanceOf(SalePriceDto::class);
    expect($request->toArray()['unknownField'])->toBe('kept');
});

it('rejects unsupported printable entity types', function () {
    expect(fn () => $this->api->printLabels(EntityType::Counterparty, 'counterparty-1', labelPrintRequest()))
        ->toThrow(InvalidArgumentException::class, 'Печать этикеток доступна только');
});

it('exposes labels api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->labelsApi())->toBeInstanceOf(LabelsApi::class);
    expect($sdk->labelsApi())->toBeInstanceOf(LabelsApiInterface::class);
});

function labelPrintRequest(): LabelPrintRequestDto
{
    return new LabelPrintRequestDto(
        organization: new MetaReferenceDto(new MetaDto(
            href: 'https://example.test/organization',
            type: 'organization',
        )),
        count: 10,
        salePrice: new SalePriceDto(new MetaReferenceDto(new MetaDto(
            href: 'https://example.test/pricetype',
            type: 'pricetype',
        ))),
        template: new MetaReferenceDto(new MetaDto(
            href: 'https://example.test/template',
            type: 'embeddedtemplate',
        )),
    );
}
