<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Bundles\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Bundles\DTOs\BundleComponentDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Bundles\DTOs\BundleComponentListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Bundles\DTOs\BundleDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Bundles\DTOs\BundleListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

/**
 * Контракт SDK-style API для группы `dictionaries/bundles`.
 */
interface BundlesApiInterface extends MoySkladApiInterface
{
    /**
     * См. BundlesApi::getBundles().
     */
    public function getBundles(int $limit = 1000, int $offset = 0, ?string $search = null, \Stringable|string|null $filter = null, ?string $expand = null, ?string $order = null): BundleListDto;

    /**
     * См. BundlesApi::getBundleById().
     */
    public function getBundleById(string $id, ?string $expand = null): BundleDto;

    /**
     * См. BundlesApi::createBundle().
     */
    public function createBundle(BundleDto $bundle, ?string $expand = null): BundleDto;

    /**
     * См. BundlesApi::createBundlesBatch().
     */
    public function createBundlesBatch(MoySkladDtoCollection $bundles, ?string $expand = null): MoySkladDtoCollection;

    /**
     * См. BundlesApi::updateBundle().
     */
    public function updateBundle(string $id, BundleDto $bundle, ?string $expand = null): BundleDto;

    /**
     * См. BundlesApi::deleteBundle().
     */
    public function deleteBundle(string $id): void;

    /**
     * См. BundlesApi::deleteBundlesBatch().
     */
    public function deleteBundlesBatch(MoySkladDtoCollection $bundles): MoySkladDtoCollection;

    /**
     * См. BundlesApi::getBundleComponents().
     */
    public function getBundleComponents(string $bundleId, int $limit = 1000, int $offset = 0, ?string $search = null, \Stringable|string|null $filter = null, ?string $expand = null, ?string $order = null): BundleComponentListDto;

    /**
     * См. BundlesApi::createBundleComponent().
     */
    public function createBundleComponent(string $bundleId, BundleComponentDto $component, ?string $expand = null): MoySkladDtoCollection;

    /**
     * См. BundlesApi::createBundleComponents().
     */
    public function createBundleComponents(string $bundleId, MoySkladDtoCollection $components, ?string $expand = null): MoySkladDtoCollection;

    /**
     * См. BundlesApi::getBundleComponentById().
     */
    public function getBundleComponentById(string $bundleId, string $componentId, ?string $expand = null): BundleComponentDto;

    /**
     * См. BundlesApi::updateBundleComponent().
     */
    public function updateBundleComponent(string $bundleId, string $componentId, BundleComponentDto $component, ?string $expand = null): BundleComponentDto;

    /**
     * См. BundlesApi::deleteBundleComponent().
     */
    public function deleteBundleComponent(string $bundleId, string $componentId): void;

    /**
     * См. BundlesApi::deleteBundleComponentsBatch().
     */
    public function deleteBundleComponentsBatch(string $bundleId, MoySkladDtoCollection $components): void;
}
