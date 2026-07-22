<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Http\NullMoySkladClient;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

beforeEach(function () {
    $this->client = new NullMoySkladClient;
});

it('returns an empty array for every read/write method without touching the network', function () {
    expect($this->client->get('entity/product'))->toBe([]);
    expect($this->client->post('entity/product', ['name' => 'x']))->toBe([]);
    expect($this->client->put('entity/product/1', ['name' => 'x']))->toBe([]);
    expect($this->client->patch('entity/product/1', ['name' => 'x']))->toBe([]);
});

it('does not throw on delete', function () {
    $this->client->delete('entity/product/1');
})->throwsNoExceptions();

it('returns an empty normalized response for universal send', function () {
    $response = $this->client->send(MoySkladRequest::get('entity/product'));

    expect($response->status)->toBe(204);
    expect($response->array())->toBe([]);
});
