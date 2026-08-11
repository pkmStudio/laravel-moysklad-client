<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\PaymentIns\Contracts;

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
use PkmStudio\MoySkladClient\Api\Documents\PaymentIns\DTOs\PaymentInDto;
use PkmStudio\MoySkladClient\Api\Documents\PaymentIns\DTOs\PaymentInListDto;

interface PaymentInsApiInterface extends MoySkladApiInterface
{

    /**
     * Добавляет файлы для входящий платеж через `addPaymentInFiles`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentin/{id}/files` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FileDto`.
     */
    public function addPaymentInFiles(
        string $id,
        MoySkladDtoCollection $files
    ): MoySkladDtoCollection;
    /**
     * Создает входящий платеж через `createPaymentIn`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentin` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PaymentInDto`.
     */
    public function createPaymentIn(
        PaymentInDto $paymentIn,
        ?string $expand = null
    ): PaymentInDto;
    /**
     * Создает входящий платеж пачкой через `createPaymentInBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentin/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<PaymentInDto>
     */
    public function createPaymentInBatch(
        MoySkladDtoCollection $paymentIns,
        ?string $expand = null
    ): MoySkladDtoCollection;
    /**
     * Создает дополнительное поле metadata для входящий платеж через `createPaymentInMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentin/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createPaymentInMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Создает статус metadata для входящий платеж через `createPaymentInMetadataState`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentin/metadata/states` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function createPaymentInMetadataState(
        StateDto $state
    ): StateDto;
    /**
     * Создает статусы metadata для входящий платеж пачкой через `createPaymentInMetadataStatesBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentin/metadata/states/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<StateDto>
     */
    public function createPaymentInMetadataStatesBatch(
        MoySkladDtoCollection $states
    ): MoySkladDtoCollection;
    /**
     * Удаляет входящий платеж через `deletePaymentIn`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentin/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deletePaymentIn(
        string $id
    ): void;
    /**
     * Удаляет входящий платеж пачкой через `deletePaymentInBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentin/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deletePaymentInBatch(
        MoySkladDtoCollection $paymentIns
    ): MoySkladDtoCollection;
    /**
     * Удаляет входящий платеж через `deletePaymentInFile`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentin/{id}/files/{fileId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deletePaymentInFile(
        string $id,
        string $fileId
    ): void;
    /**
     * Удаляет дополнительное поле metadata для входящий платеж через `deletePaymentInMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentin/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deletePaymentInMetadataAttributeById(
        string $id
    ): void;
    /**
     * Удаляет статус metadata для входящий платеж через `deletePaymentInMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentin/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deletePaymentInMetadataStateById(
        string $id
    ): void;
    /**
     * Получает входящий платеж через `getPaymentInById`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentin/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PaymentInDto`.
     */
    public function getPaymentInById(
        string $id,
        ?string $expand = null
    ): PaymentInDto;
    /**
     * Получает входящий платеж через `getPaymentInFile`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentin/{id}/files/{fileId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FileDto`.
     */
    public function getPaymentInFile(
        string $id,
        string $fileId
    ): FileDto;
    /**
     * Получает входящий платеж через `getPaymentInFiles`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentin/{id}/files` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает список файлов как `FileListDto`.
     */
    public function getPaymentInFiles(
        string $id,
        int $limit = 1000,
        int $offset = 0
    ): FileListDto;
    /**
     * Получает входящий платеж через `getPaymentInList`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentin` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PaymentInListDto`.
     */
    public function getPaymentInList(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): PaymentInListDto;
    /**
     * Получает входящий платеж через `getPaymentInMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentin/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getPaymentInMetadata(
        
    ): MetadataDto;
    /**
     * Получает дополнительное поле metadata для входящий платеж через `getPaymentInMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentin/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getPaymentInMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto;
    /**
     * Получает дополнительное поле metadata для входящий платеж через `getPaymentInMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentin/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getPaymentInMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto;
    /**
     * Получает статус metadata для входящий платеж через `getPaymentInMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentin/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getPaymentInMetadataStateById(
        string $id
    ): StateDto;
    /**
     * Получает шаблон для входящий платеж через `getPaymentInTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentin/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PaymentInDto`.
     */
    public function getPaymentInTemplate(
        
    ): PaymentInDto;
    /**
     * Обновляет входящий платеж через `updatePaymentIn`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentin/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PaymentInDto`.
     */
    public function updatePaymentIn(
        string $id,
        PaymentInDto $paymentIn,
        ?string $expand = null
    ): PaymentInDto;
    /**
     * Обновляет дополнительное поле metadata для входящий платеж через `updatePaymentInMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentin/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updatePaymentInMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Обновляет статус metadata для входящий платеж через `updatePaymentInMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentin/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updatePaymentInMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto;
}
