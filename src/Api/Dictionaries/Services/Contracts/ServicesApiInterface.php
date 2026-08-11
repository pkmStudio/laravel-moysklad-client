<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Services\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Services\DTOs\ServiceDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Services\DTOs\ServiceListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

/**
 * Контракт SDK-style API для группы `dictionaries/services`.
 */
interface ServicesApiInterface extends MoySkladApiInterface
{
    /**
     * См. ServicesApi::getServices().
     */
    public function getServices(int $limit = 1000, int $offset = 0, ?string $search = null, \Stringable|string|null $filter = null, ?string $expand = null, ?string $order = null): ServiceListDto;

    /**
     * См. ServicesApi::getServiceById().
     */
    public function getServiceById(string $id, ?string $expand = null): ServiceDto;

    /**
     * См. ServicesApi::createService().
     */
    public function createService(ServiceDto $service, ?string $expand = null): ServiceDto;

    /**
     * См. ServicesApi::createServicesBatch().
     */
    public function createServicesBatch(MoySkladDtoCollection $services, ?string $expand = null): MoySkladDtoCollection;

    /**
     * См. ServicesApi::updateService().
     */
    public function updateService(string $id, ServiceDto $service, ?string $expand = null): ServiceDto;

    /**
     * См. ServicesApi::deleteService().
     */
    public function deleteService(string $id): void;

    /**
     * См. ServicesApi::deleteServicesBatch().
     */
    public function deleteServicesBatch(MoySkladDtoCollection $services): MoySkladDtoCollection;

    /**
     * См. ServicesApi::getServiceFiles().
     */
    public function getServiceFiles(string $id, int $limit = 1000, int $offset = 0): FileListDto;

    /**
     * См. ServicesApi::addServiceFiles().
     */
    public function addServiceFiles(string $id, MoySkladDtoCollection $files): MoySkladDtoCollection;

    /**
     * См. ServicesApi::deleteServiceFile().
     */
    public function deleteServiceFile(string $id, string $fileId): void;
}
