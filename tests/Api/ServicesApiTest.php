<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileUploadDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Services\DTOs\ServiceDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Services\DTOs\ServiceListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Services\Filters\ServiceFilter;
use PkmStudio\MoySkladClient\Api\Dictionaries\Services\ServicesApi;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new ServicesApi($this->client);
});

it('gets services using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/service', [
        'rows' => [['id' => 'service-1', 'name' => 'Доставка']],
    ]);

    $result = $this->api->getServices(
        filter: ServiceFilter::make()->name('Доставка')->archived(false),
    );

    expect($result)->toBeInstanceOf(ServiceListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(ServiceDto::class);
    expect($result->rows->all()[0]->name)->toBe('Доставка');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/service',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=Доставка;archived=false'],
    ]);
});

it('hydrates the service dto shape without losing unknown fields', function () {
    $service = ServiceDto::fromArray([
        'name' => 'Доставка',
        'code' => 'delivery',
        'vat' => 20,
        'vatEnabled' => true,
        'shared' => true,
        'buyPrice' => ['value' => 1000],
        'salePrices' => [['value' => 1500]],
        'files' => ['rows' => [['filename' => 'terms.pdf']]],
        'unknownField' => 'kept',
    ]);

    expect($service->name)->toBe('Доставка');
    expect($service->vat)->toBe(20);
    expect($service->files)->toBeInstanceOf(FileListDto::class);
    expect($service->files?->rows->all()[0])->toBeInstanceOf(FileDto::class);
    expect($service->toArray()['unknownField'])->toBe('kept');
});

it('supports service crud routes', function () {
    $this->client->willRespond('GET', 'entity/service/service-1', ['id' => 'service-1', 'name' => 'Доставка']);
    $this->client->willRespond('POST', 'entity/service', ['id' => 'service-1', 'name' => 'Доставка']);
    $this->client->willRespond('PUT', 'entity/service/service-1', ['id' => 'service-1', 'shared' => true]);

    $found = $this->api->getServiceById('service-1');
    $created = $this->api->createService(new ServiceDto(name: 'Доставка', code: 'delivery'));
    $updated = $this->api->updateService('service-1', new ServiceDto(shared: true));
    $this->api->deleteService('service-1');

    expect($found)->toBeInstanceOf(ServiceDto::class);
    expect($created->name)->toBe('Доставка');
    expect($updated->shared)->toBeTrue();
    expect($this->client->calls)->toBe([
        ['method' => 'GET', 'uri' => 'entity/service/service-1', 'payload' => []],
        ['method' => 'POST', 'uri' => 'entity/service', 'payload' => ['name' => 'Доставка', 'code' => 'delivery']],
        ['method' => 'PUT', 'uri' => 'entity/service/service-1', 'payload' => ['shared' => true]],
        ['method' => 'DELETE', 'uri' => 'entity/service/service-1', 'payload' => []],
    ]);
});

it('supports service batch routes', function () {
    $this->client->willRespond('POST', 'entity/service/batch', [
        ['id' => 'service-1', 'name' => 'Доставка'],
    ]);
    $this->client->willRespond('POST', 'entity/service/delete', [
        ['meta' => ['href' => 'https://example.test/service-1', 'type' => 'service']],
    ]);

    $created = $this->api->createServicesBatch(new MoySkladDtoCollection([
        new ServiceDto(name: 'Доставка', code: 'delivery'),
    ]));
    $deleted = $this->api->deleteServicesBatch(new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/service-1', type: 'service')),
    ]));

    expect($created->all()[0])->toBeInstanceOf(ServiceDto::class);
    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
});

it('supports service file routes', function () {
    $this->client->willRespond('GET', 'entity/service/service-1/files', [
        'rows' => [['filename' => 'terms.pdf']],
    ]);
    $this->client->willRespond('POST', 'entity/service/service-1/files', [
        ['filename' => 'terms.pdf'],
    ]);

    $files = $this->api->getServiceFiles('service-1');
    $uploaded = $this->api->addServiceFiles('service-1', new MoySkladDtoCollection([
        new FileUploadDto(filename: 'terms.pdf', content: 'SGVsbG8='),
    ]));
    $this->api->deleteServiceFile('service-1', 'file-1');

    expect($files)->toBeInstanceOf(FileListDto::class);
    expect($uploaded->all()[0])->toBeInstanceOf(FileDto::class);
    expect($this->client->calls)->toBe([
        ['method' => 'GET', 'uri' => 'entity/service/service-1/files', 'payload' => ['limit' => 1000, 'offset' => 0]],
        ['method' => 'POST', 'uri' => 'entity/service/service-1/files', 'payload' => [['filename' => 'terms.pdf', 'content' => 'SGVsbG8=']]],
        ['method' => 'DELETE', 'uri' => 'entity/service/service-1/files/file-1', 'payload' => []],
    ]);
});

it('exposes services api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->servicesApi())->toBeInstanceOf(ServicesApi::class);
});
