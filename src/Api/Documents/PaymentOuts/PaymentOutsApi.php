<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\PaymentOuts;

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
use PkmStudio\MoySkladClient\Api\Documents\PaymentOuts\Contracts\PaymentOutsApiInterface;
use PkmStudio\MoySkladClient\Api\Documents\PaymentOuts\DTOs\PaymentOutDto;
use PkmStudio\MoySkladClient\Api\Documents\PaymentOuts\DTOs\PaymentOutListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;

final readonly class PaymentOutsApi extends AbstractDocumentsApi implements PaymentOutsApiInterface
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::PaymentOut->endpoint()."/${id}".'/files', $files, [], FileDto::class);
    }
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
    ): PaymentOutDto {
        return $this->postDto(EntityType::PaymentOut->endpoint(), $paymentOut, compact('expand'), PaymentOutDto::class);
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::PaymentOut->endpoint().'/batch', $paymentOuts, compact('expand'), PaymentOutDto::class);
    }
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
    ): AttributeMetaInfoDto {
        return $this->postDto(EntityType::PaymentOut->endpoint().'/metadata'.'/attributes', $attribute, [], AttributeMetaInfoDto::class);
    }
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
    ): StateDto {
        return $this->postDto(EntityType::PaymentOut->endpoint().'/metadata'.'/states', $state, [], StateDto::class);
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::PaymentOut->endpoint().'/metadata'.'/states'.'/batch', $states, [], StateDto::class);
    }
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
    ): void {
        $this->deleteVoid(EntityType::PaymentOut->endpoint()."/${id}", []);
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::PaymentOut->endpoint().'/delete', $paymentOuts, [], DeleteResultDto::class);
    }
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
    ): void {
        $this->deleteVoid(EntityType::PaymentOut->endpoint()."/${id}".'/files'."/${fileId}", []);
    }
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
    ): void {
        $this->deleteVoid(EntityType::PaymentOut->endpoint().'/metadata'.'/attributes'."/${id}", []);
    }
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
    ): void {
        $this->deleteVoid(EntityType::PaymentOut->endpoint().'/metadata'.'/states'."/${id}", []);
    }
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
    ): PaymentOutDto {
        return $this->getDto(EntityType::PaymentOut->endpoint()."/${id}", compact('expand'), PaymentOutDto::class);
    }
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
    ): FileDto {
        return $this->getDto(EntityType::PaymentOut->endpoint()."/${id}".'/files'."/${fileId}", [], FileDto::class);
    }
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
    ): FileListDto {
        return $this->getDto(EntityType::PaymentOut->endpoint()."/${id}".'/files', compact('limit', 'offset'), FileListDto::class);
    }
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
    ): PaymentOutListDto {
        return $this->getDto(EntityType::PaymentOut->endpoint(), compact('limit', 'offset', 'search', 'filter', 'expand', 'order', 'fields'), PaymentOutListDto::class);
    }
    /**
     * Получает исходящий платеж через `getPaymentOutMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentout/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getPaymentOutMetadata(
        
    ): MetadataDto {
        return $this->getDto(EntityType::PaymentOut->endpoint().'/metadata', [], MetadataDto::class);
    }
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
    ): AttributeMetaInfoListDto {
        return $this->getDto(EntityType::PaymentOut->endpoint().'/metadata'.'/attributes', compact('limit', 'offset'), AttributeMetaInfoListDto::class);
    }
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
    ): AttributeMetaInfoDto {
        return $this->getDto(EntityType::PaymentOut->endpoint().'/metadata'.'/attributes'."/${id}", [], AttributeMetaInfoDto::class);
    }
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
    ): StateDto {
        return $this->getDto(EntityType::PaymentOut->endpoint().'/metadata'.'/states'."/${id}", [], StateDto::class);
    }
    /**
     * Получает шаблон для исходящий платеж через `getPaymentOutTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/paymentout/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PaymentOutDto`.
     */
    public function getPaymentOutTemplate(
        
    ): PaymentOutDto {
        return $this->putDto(EntityType::PaymentOut->endpoint().'/new', null, [], PaymentOutDto::class);
    }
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
    ): PaymentOutDto {
        return $this->putDto(EntityType::PaymentOut->endpoint()."/${id}", $paymentOut, compact('expand'), PaymentOutDto::class);
    }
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
    ): AttributeMetaInfoDto {
        return $this->putDto(EntityType::PaymentOut->endpoint().'/metadata'.'/attributes'."/${id}", $attribute, [], AttributeMetaInfoDto::class);
    }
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
    ): StateDto {
        return $this->putDto(EntityType::PaymentOut->endpoint().'/metadata'.'/states'."/${id}", $state, [], StateDto::class);
    }
}
