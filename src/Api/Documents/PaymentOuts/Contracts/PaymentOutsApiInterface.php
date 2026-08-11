<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\PaymentOuts\Contracts;

use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileUploadDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Documents\PaymentOuts\DTOs\PaymentOutDto;
use PkmStudio\MoySkladClient\Api\Documents\PaymentOuts\DTOs\PaymentOutListDto;

interface PaymentOutsApiInterface extends MoySkladApiInterface
{

    /**
     * Добавляет файлы для исходящий платеж через `addPaymentOutFiles`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentout/{id}/files` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FileDto`.
     */
    public function addPaymentOutFiles(
        string $id,
        MoySkladDtoCollection $files
    ): MoySkladDtoCollection;
    /**
     * Создает исходящий платеж через `createPaymentOut`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentout` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PaymentOutDto`.
     */
    public function createPaymentOut(
        PaymentOutDto $paymentOut,
        ?string $expand = null
    ): PaymentOutDto;
    /**
     * Создает исходящий платеж пачкой через `createPaymentOutBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentout/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<PaymentOutDto>
     */
    public function createPaymentOutBatch(
        MoySkladDtoCollection $paymentOuts,
        ?string $expand = null
    ): MoySkladDtoCollection;
    /**
     * Создает дополнительное поле metadata для исходящий платеж через `createPaymentOutMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentout/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createPaymentOutMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Создает статус metadata для исходящий платеж через `createPaymentOutMetadataState`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentout/metadata/states` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function createPaymentOutMetadataState(
        StateDto $state
    ): StateDto;
    /**
     * Создает статусы metadata для исходящий платеж пачкой через `createPaymentOutMetadataStatesBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentout/metadata/states/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<StateDto>
     */
    public function createPaymentOutMetadataStatesBatch(
        MoySkladDtoCollection $states
    ): MoySkladDtoCollection;
    /**
     * Удаляет исходящий платеж через `deletePaymentOut`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentout/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deletePaymentOut(
        string $id
    ): void;
    /**
     * Удаляет исходящий платеж пачкой через `deletePaymentOutBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentout/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deletePaymentOutBatch(
        MoySkladDtoCollection $paymentOuts
    ): MoySkladDtoCollection;
    /**
     * Удаляет исходящий платеж через `deletePaymentOutFile`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentout/{id}/files/{fileId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deletePaymentOutFile(
        string $id,
        string $fileId
    ): void;
    /**
     * Удаляет дополнительное поле metadata для исходящий платеж через `deletePaymentOutMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentout/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deletePaymentOutMetadataAttributeById(
        string $id
    ): void;
    /**
     * Удаляет статус metadata для исходящий платеж через `deletePaymentOutMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentout/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deletePaymentOutMetadataStateById(
        string $id
    ): void;
    /**
     * Получает исходящий платеж через `getPaymentOutById`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentout/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PaymentOutDto`.
     */
    public function getPaymentOutById(
        string $id,
        ?string $expand = null
    ): PaymentOutDto;
    /**
     * Получает исходящий платеж через `getPaymentOutFile`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentout/{id}/files/{fileId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FileDto`.
     */
    public function getPaymentOutFile(
        string $id,
        string $fileId
    ): FileDto;
    /**
     * Получает исходящий платеж через `getPaymentOutFiles`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentout/{id}/files` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает список файлов как `FileListDto`.
     */
    public function getPaymentOutFiles(
        string $id,
        int $limit = 1000,
        int $offset = 0
    ): FileListDto;
    /**
     * Получает исходящий платеж через `getPaymentOutList`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentout` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PaymentOutListDto`.
     */
    public function getPaymentOutList(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): PaymentOutListDto;
    /**
     * Получает исходящий платеж через `getPaymentOutMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentout/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getPaymentOutMetadata(
        
    ): MetadataDto;
    /**
     * Получает дополнительное поле metadata для исходящий платеж через `getPaymentOutMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentout/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getPaymentOutMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto;
    /**
     * Получает дополнительное поле metadata для исходящий платеж через `getPaymentOutMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentout/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getPaymentOutMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto;
    /**
     * Получает статус metadata для исходящий платеж через `getPaymentOutMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentout/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getPaymentOutMetadataStateById(
        string $id
    ): StateDto;
    /**
     * Получает шаблон для исходящий платеж через `getPaymentOutTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentout/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PaymentOutDto`.
     */
    public function getPaymentOutTemplate(
        
    ): PaymentOutDto;
    /**
     * Обновляет исходящий платеж через `updatePaymentOut`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentout/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PaymentOutDto`.
     */
    public function updatePaymentOut(
        string $id,
        PaymentOutDto $paymentOut,
        ?string $expand = null
    ): PaymentOutDto;
    /**
     * Обновляет дополнительное поле metadata для исходящий платеж через `updatePaymentOutMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentout/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updatePaymentOutMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Обновляет статус metadata для исходящий платеж через `updatePaymentOutMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentout/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updatePaymentOutMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto;
}
