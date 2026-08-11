<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\PaymentIns;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileUploadDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\AbstractDocumentsApi;
use PkmStudio\MoySkladClient\Api\Documents\PaymentIns\Contracts\PaymentInsApiInterface;
use PkmStudio\MoySkladClient\Api\Documents\PaymentIns\DTOs\PaymentInDto;
use PkmStudio\MoySkladClient\Api\Documents\PaymentIns\DTOs\PaymentInListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;

final readonly class PaymentInsApi extends AbstractDocumentsApi implements PaymentInsApiInterface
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::PaymentIn->endpoint()."/${id}".'/files', $files, [], FileDto::class);
    }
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
    ): PaymentInDto {
        return $this->postDto(EntityType::PaymentIn->endpoint(), $paymentIn, compact('expand'), PaymentInDto::class);
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::PaymentIn->endpoint().'/batch', $paymentIns, compact('expand'), PaymentInDto::class);
    }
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
    ): AttributeMetaInfoDto {
        return $this->postDto(EntityType::PaymentIn->endpoint().'/metadata'.'/attributes', $attribute, [], AttributeMetaInfoDto::class);
    }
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
    ): StateDto {
        return $this->postDto(EntityType::PaymentIn->endpoint().'/metadata'.'/states', $state, [], StateDto::class);
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::PaymentIn->endpoint().'/metadata'.'/states'.'/batch', $states, [], StateDto::class);
    }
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
    ): void {
        $this->deleteVoid(EntityType::PaymentIn->endpoint()."/${id}", []);
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::PaymentIn->endpoint().'/delete', $paymentIns, [], DeleteResultDto::class);
    }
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
    ): void {
        $this->deleteVoid(EntityType::PaymentIn->endpoint()."/${id}".'/files'."/${fileId}", []);
    }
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
    ): void {
        $this->deleteVoid(EntityType::PaymentIn->endpoint().'/metadata'.'/attributes'."/${id}", []);
    }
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
    ): void {
        $this->deleteVoid(EntityType::PaymentIn->endpoint().'/metadata'.'/states'."/${id}", []);
    }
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
    ): PaymentInDto {
        return $this->getDto(EntityType::PaymentIn->endpoint()."/${id}", compact('expand'), PaymentInDto::class);
    }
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
    ): FileDto {
        return $this->getDto(EntityType::PaymentIn->endpoint()."/${id}".'/files'."/${fileId}", [], FileDto::class);
    }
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
    ): FileListDto {
        return $this->getDto(EntityType::PaymentIn->endpoint()."/${id}".'/files', compact('limit', 'offset'), FileListDto::class);
    }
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
    ): PaymentInListDto {
        return $this->getDto(EntityType::PaymentIn->endpoint(), compact('limit', 'offset', 'search', 'filter', 'expand', 'order', 'fields'), PaymentInListDto::class);
    }
    /**
     * Получает входящий платеж через `getPaymentInMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentin/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getPaymentInMetadata(
        
    ): MetadataDto {
        return $this->getDto(EntityType::PaymentIn->endpoint().'/metadata', [], MetadataDto::class);
    }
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
    ): AttributeMetaInfoListDto {
        return $this->getDto(EntityType::PaymentIn->endpoint().'/metadata'.'/attributes', compact('limit', 'offset'), AttributeMetaInfoListDto::class);
    }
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
    ): AttributeMetaInfoDto {
        return $this->getDto(EntityType::PaymentIn->endpoint().'/metadata'.'/attributes'."/${id}", [], AttributeMetaInfoDto::class);
    }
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
    ): StateDto {
        return $this->getDto(EntityType::PaymentIn->endpoint().'/metadata'.'/states'."/${id}", [], StateDto::class);
    }
    /**
     * Получает шаблон для входящий платеж через `getPaymentInTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentin/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PaymentInDto`.
     */
    public function getPaymentInTemplate(
        
    ): PaymentInDto {
        return $this->putDto(EntityType::PaymentIn->endpoint().'/new', null, [], PaymentInDto::class);
    }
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
    ): PaymentInDto {
        return $this->putDto(EntityType::PaymentIn->endpoint()."/${id}", $paymentIn, compact('expand'), PaymentInDto::class);
    }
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
    ): AttributeMetaInfoDto {
        return $this->putDto(EntityType::PaymentIn->endpoint().'/metadata'.'/attributes'."/${id}", $attribute, [], AttributeMetaInfoDto::class);
    }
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
    ): StateDto {
        return $this->putDto(EntityType::PaymentIn->endpoint().'/metadata'.'/states'."/${id}", $state, [], StateDto::class);
    }
}
