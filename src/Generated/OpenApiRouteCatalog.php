<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Generated;

/**
 * Сгенерированный каталог маршрутов Remap 1.2.
 *
 * Источник: moysklad/api-remap-1.2-openapi-specification.
 * Перегенерация: php scripts/generate_openapi_routes.php
 */
final class OpenApiRouteCatalog
{
    /**
     * @return array<string, array{
 *     operationId: string,
 *     method: string,
 *     tag: string|null,
 *     path: string,
 *     pathParameters: array<int, string>,
 *     queryParameters: array<int, string>,
 *     hasBody: bool,
 *     requestSchema: string|null,
 *     responseSchema: string|null,
 *     summary: string|null,
 *     source: string
 * }>
     */
    public static function operations(): array
    {
        return array (
  'activateEmployee' => 
  array (
    'operationId' => 'activateEmployee',
    'method' => 'PUT',
    'tag' => 'Employees',
    'path' => 'entity/employee/{id}/access/activate',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Meta',
    'responseSchema' => NULL,
    'summary' => 'Активировать сотрудника',
    'source' => 'paths/dictionaries/employees/employee-access-activate.yaml',
  ),
  'addCommissionReportOutFiles' => 
  array (
    'operationId' => 'addCommissionReportOutFiles',
    'method' => 'POST',
    'tag' => 'CommissionReportOuts',
    'path' => 'entity/commissionreportout/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'FileUpload',
    'responseSchema' => 'File',
    'summary' => 'Добавить файлы к Выданному отчету комиссионера',
    'source' => 'paths/documents/commissionreportouts/commissionreportout-files.yaml',
  ),
  'addCounterpartyFiles' => 
  array (
    'operationId' => 'addCounterpartyFiles',
    'method' => 'POST',
    'tag' => 'Counterparties',
    'path' => 'entity/counterparty/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'FileUpload',
    'responseSchema' => 'File',
    'summary' => 'Добавить файлы к контрагенту',
    'source' => 'paths/dictionaries/counterparties/counterparty-files.yaml',
  ),
  'addEnterFiles' => 
  array (
    'operationId' => 'addEnterFiles',
    'method' => 'POST',
    'tag' => 'Enters',
    'path' => 'entity/enter/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'FileUpload',
    'responseSchema' => 'File',
    'summary' => 'Добавить файлы к Оприходованию',
    'source' => 'paths/documents/enters/enter-files.yaml',
  ),
  'addInventoryFiles' => 
  array (
    'operationId' => 'addInventoryFiles',
    'method' => 'POST',
    'tag' => 'Inventories',
    'path' => 'entity/inventory/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'FileUpload',
    'responseSchema' => 'File',
    'summary' => 'Добавить файлы к Инвентаризации',
    'source' => 'paths/documents/inventories/inventory-files.yaml',
  ),
  'addInvoiceInFiles' => 
  array (
    'operationId' => 'addInvoiceInFiles',
    'method' => 'POST',
    'tag' => 'InvoiceIns',
    'path' => 'entity/invoicein/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'FileUpload',
    'responseSchema' => 'File',
    'summary' => 'Добавить файлы к Счету поставщику',
    'source' => 'paths/documents/invoiceins/invoicein-files.yaml',
  ),
  'addInvoiceOutFiles' => 
  array (
    'operationId' => 'addInvoiceOutFiles',
    'method' => 'POST',
    'tag' => 'InvoiceOuts',
    'path' => 'entity/invoiceout/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'FileUpload',
    'responseSchema' => 'File',
    'summary' => 'Добавить файлы к Счету покупателю',
    'source' => 'paths/documents/invoiceouts/invoiceout-files.yaml',
  ),
  'addMasterRetailStore' => 
  array (
    'operationId' => 'addMasterRetailStore',
    'method' => 'POST',
    'tag' => 'RetailStores',
    'path' => 'entity/retailstore/{retailStoreId}/masterRetailStores',
    'pathParameters' => 
    array (
      0 => 'retailStoreId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailStore',
    'responseSchema' => 'RetailStore',
    'summary' => 'Добавить мастер точку продаж',
    'source' => 'paths/dictionaries/retailstores/retailstore-master.yaml',
  ),
  'addMoveFiles' => 
  array (
    'operationId' => 'addMoveFiles',
    'method' => 'POST',
    'tag' => 'Moves',
    'path' => 'entity/move/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'FileUpload',
    'responseSchema' => 'File',
    'summary' => 'Добавить файлы к перемещению',
    'source' => 'paths/documents/moves/move-files.yaml',
  ),
  'addPaymentInFiles' => 
  array (
    'operationId' => 'addPaymentInFiles',
    'method' => 'POST',
    'tag' => 'PaymentIns',
    'path' => 'entity/paymentin/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'FileUpload',
    'responseSchema' => 'File',
    'summary' => 'Добавить файлы к входящему платежу',
    'source' => 'paths/documents/paymentins/paymentin-files.yaml',
  ),
  'addPaymentOutFiles' => 
  array (
    'operationId' => 'addPaymentOutFiles',
    'method' => 'POST',
    'tag' => 'PaymentOuts',
    'path' => 'entity/paymentout/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'FileUpload',
    'responseSchema' => 'File',
    'summary' => 'Добавить файлы',
    'source' => 'paths/documents/paymentouts/paymentout-files.yaml',
  ),
  'addProcessingFiles' => 
  array (
    'operationId' => 'addProcessingFiles',
    'method' => 'POST',
    'tag' => 'Processings',
    'path' => 'entity/processing/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'FileUpload',
    'responseSchema' => 'File',
    'summary' => 'Добавить файлы к техоперации',
    'source' => 'paths/documents/processings/processing-files.yaml',
  ),
  'addProcessingOrderFiles' => 
  array (
    'operationId' => 'addProcessingOrderFiles',
    'method' => 'POST',
    'tag' => 'ProcessingOrders',
    'path' => 'entity/processingorder/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'FileUpload',
    'responseSchema' => 'File',
    'summary' => 'Добавить файлы к Заказу на производство',
    'source' => 'paths/documents/processingorders/processingorder-files.yaml',
  ),
  'addProductFiles' => 
  array (
    'operationId' => 'addProductFiles',
    'method' => 'POST',
    'tag' => 'Products',
    'path' => 'entity/product/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'FileUpload',
    'responseSchema' => 'File',
    'summary' => 'Добавить файлы к товару',
    'source' => 'paths/dictionaries/products/product-files.yaml',
  ),
  'addProductImages' => 
  array (
    'operationId' => 'addProductImages',
    'method' => 'POST',
    'tag' => 'Products',
    'path' => 'entity/product/{id}/images',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'FileUpload',
    'responseSchema' => 'Image',
    'summary' => 'Добавить изображения к товару',
    'source' => 'paths/dictionaries/products/product-images.yaml',
  ),
  'addPurchaseReturnFiles' => 
  array (
    'operationId' => 'addPurchaseReturnFiles',
    'method' => 'POST',
    'tag' => 'PurchaseReturns',
    'path' => 'entity/purchasereturn/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'FileUpload',
    'responseSchema' => 'File',
    'summary' => 'Добавить файлы к возврату поставщику',
    'source' => 'paths/documents/purchasereturns/purchasereturn-files.yaml',
  ),
  'addRetailDrawerCashInFiles' => 
  array (
    'operationId' => 'addRetailDrawerCashInFiles',
    'method' => 'POST',
    'tag' => 'RetailDrawerCashIns',
    'path' => 'entity/retaildrawercashin/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'FileUpload',
    'responseSchema' => 'File',
    'summary' => 'Добавить файлы к внесению денег',
    'source' => 'paths/documents/retaildrawercashins/retaildrawercashin-files.yaml',
  ),
  'addRetailDrawerCashOutFiles' => 
  array (
    'operationId' => 'addRetailDrawerCashOutFiles',
    'method' => 'POST',
    'tag' => 'RetailDrawerCashOuts',
    'path' => 'entity/retaildrawercashout/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'FileUpload',
    'responseSchema' => 'File',
    'summary' => 'Добавить файлы к выплате денег',
    'source' => 'paths/documents/retaildrawercashouts/retaildrawercashout-files.yaml',
  ),
  'addServiceFiles' => 
  array (
    'operationId' => 'addServiceFiles',
    'method' => 'POST',
    'tag' => 'Services',
    'path' => 'entity/service/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'FileUpload',
    'responseSchema' => 'File',
    'summary' => 'Добавить файлы к услуге',
    'source' => 'paths/dictionaries/services/service-files.yaml',
  ),
  'addSupplyFiles' => 
  array (
    'operationId' => 'addSupplyFiles',
    'method' => 'POST',
    'tag' => 'Supplies',
    'path' => 'entity/supply/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'FileUpload',
    'responseSchema' => 'File',
    'summary' => 'Добавить файлы к Приемке',
    'source' => 'paths/documents/supplies/supply-files.yaml',
  ),
  'createAccumulationDiscount' => 
  array (
    'operationId' => 'createAccumulationDiscount',
    'method' => 'POST',
    'tag' => 'Discounts',
    'path' => 'entity/accumulationdiscount',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AccumulationDiscount',
    'responseSchema' => 'AccumulationDiscount',
    'summary' => 'Создать накопительную скидку',
    'source' => 'paths/dictionaries/discounts/accumulationdiscounts.yaml',
  ),
  'createBonusProgram' => 
  array (
    'operationId' => 'createBonusProgram',
    'method' => 'POST',
    'tag' => 'BonusPrograms',
    'path' => 'entity/bonusprogram',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'BonusProgram',
    'responseSchema' => 'BonusProgram',
    'summary' => 'Создать бонусную программу',
    'source' => 'paths/dictionaries/bonusprograms/bonusprograms.yaml',
  ),
  'createBonusTransaction' => 
  array (
    'operationId' => 'createBonusTransaction',
    'method' => 'POST',
    'tag' => 'BonusTransactions',
    'path' => 'entity/bonustransaction',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'BonusTransaction',
    'responseSchema' => 'BonusTransaction',
    'summary' => 'Создать бонусную операцию',
    'source' => 'paths/dictionaries/bonustransactions/bonustransactions.yaml',
  ),
  'createBundle' => 
  array (
    'operationId' => 'createBundle',
    'method' => 'POST',
    'tag' => 'Bundles',
    'path' => 'entity/bundle',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Bundle',
    'responseSchema' => 'Bundle',
    'summary' => 'Создать Комплект',
    'source' => 'paths/dictionaries/bundles/bundles.yaml',
  ),
  'createBundleComponents' => 
  array (
    'operationId' => 'createBundleComponents',
    'method' => 'POST',
    'tag' => 'Bundles',
    'path' => 'entity/bundle/{id}/components',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'BundleComponent',
    'responseSchema' => 'BundleComponent',
    'summary' => 'Добавить компонент Комплекта',
    'source' => 'paths/dictionaries/bundles/bundle-components.yaml',
  ),
  'createBundlesBatch' => 
  array (
    'operationId' => 'createBundlesBatch',
    'method' => 'POST',
    'tag' => 'Bundles',
    'path' => 'entity/bundle/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Bundle',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление Комплектов',
    'source' => 'paths/dictionaries/bundles/bundles-batch.yaml',
  ),
  'createCashIn' => 
  array (
    'operationId' => 'createCashIn',
    'method' => 'POST',
    'tag' => 'CashIns',
    'path' => 'entity/cashin',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'CashIn',
    'responseSchema' => 'CashIn',
    'summary' => 'Создать CashIn',
    'source' => 'paths/documents/cashins/cashins.yaml',
  ),
  'createCashInBatch' => 
  array (
    'operationId' => 'createCashInBatch',
    'method' => 'POST',
    'tag' => 'CashIns',
    'path' => 'entity/cashin/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'CashIn',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление CashIn',
    'source' => 'paths/documents/cashins/cashins-batch.yaml',
  ),
  'createCashInMetadataAttribute' => 
  array (
    'operationId' => 'createCashInMetadataAttribute',
    'method' => 'POST',
    'tag' => 'CashIns',
    'path' => 'entity/cashin/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать доп. поле CashIn',
    'source' => 'paths/documents/cashins/cashin-metadata-attribute.yaml',
  ),
  'createCashInMetadataState' => 
  array (
    'operationId' => 'createCashInMetadataState',
    'method' => 'POST',
    'tag' => 'CashIns',
    'path' => 'entity/cashin/metadata/states',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Создать статус CashIn',
    'source' => 'paths/documents/cashins/cashin-metadata-states.yaml',
  ),
  'createCashInMetadataStatesBatch' => 
  array (
    'operationId' => 'createCashInMetadataStatesBatch',
    'method' => 'POST',
    'tag' => 'CashIns',
    'path' => 'entity/cashin/metadata/states/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'StateRowResult',
    'summary' => 'Массовое создание и обновление статусов CashIn',
    'source' => 'paths/documents/cashins/cashin-metadata-states-batch.yaml',
  ),
  'createCashOut' => 
  array (
    'operationId' => 'createCashOut',
    'method' => 'POST',
    'tag' => 'CashOuts',
    'path' => 'entity/cashout',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'CashOut',
    'responseSchema' => 'CashOut',
    'summary' => 'Создать CashOut',
    'source' => 'paths/documents/cashouts/cashouts.yaml',
  ),
  'createCashOutBatch' => 
  array (
    'operationId' => 'createCashOutBatch',
    'method' => 'POST',
    'tag' => 'CashOuts',
    'path' => 'entity/cashout/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'CashOut',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление CashOut',
    'source' => 'paths/documents/cashouts/cashouts-batch.yaml',
  ),
  'createCashOutMetadataAttribute' => 
  array (
    'operationId' => 'createCashOutMetadataAttribute',
    'method' => 'POST',
    'tag' => 'CashOuts',
    'path' => 'entity/cashout/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать доп. поле CashOut',
    'source' => 'paths/documents/cashouts/cashout-metadata-attribute.yaml',
  ),
  'createCashOutMetadataState' => 
  array (
    'operationId' => 'createCashOutMetadataState',
    'method' => 'POST',
    'tag' => 'CashOuts',
    'path' => 'entity/cashout/metadata/states',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Создать статус CashOut',
    'source' => 'paths/documents/cashouts/cashout-metadata-states.yaml',
  ),
  'createCashOutMetadataStatesBatch' => 
  array (
    'operationId' => 'createCashOutMetadataStatesBatch',
    'method' => 'POST',
    'tag' => 'CashOuts',
    'path' => 'entity/cashout/metadata/states/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'StateRowResult',
    'summary' => 'Массовое создание и обновление статусов CashOut',
    'source' => 'paths/documents/cashouts/cashout-metadata-states-batch.yaml',
  ),
  'createCommissionReportIn' => 
  array (
    'operationId' => 'createCommissionReportIn',
    'method' => 'POST',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'CommissionReportIn',
    'responseSchema' => 'CommissionReportIn',
    'summary' => 'Создать CommissionReportIn',
    'source' => 'paths/documents/commissionreportins/commissionreportins.yaml',
  ),
  'createCommissionReportInBatch' => 
  array (
    'operationId' => 'createCommissionReportInBatch',
    'method' => 'POST',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'CommissionReportIn',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление CommissionReportIn',
    'source' => 'paths/documents/commissionreportins/commissionreportins-batch.yaml',
  ),
  'createCommissionReportInMetadataAttribute' => 
  array (
    'operationId' => 'createCommissionReportInMetadataAttribute',
    'method' => 'POST',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать доп. поле CommissionReportIn',
    'source' => 'paths/documents/commissionreportins/commissionreportin-metadata-attribute.yaml',
  ),
  'createCommissionReportInMetadataState' => 
  array (
    'operationId' => 'createCommissionReportInMetadataState',
    'method' => 'POST',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin/metadata/states',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Создать статус CommissionReportIn',
    'source' => 'paths/documents/commissionreportins/commissionreportin-metadata-states.yaml',
  ),
  'createCommissionReportInMetadataStatesBatch' => 
  array (
    'operationId' => 'createCommissionReportInMetadataStatesBatch',
    'method' => 'POST',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin/metadata/states/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'StateRowResult',
    'summary' => 'Массовое создание и обновление статусов CommissionReportIn',
    'source' => 'paths/documents/commissionreportins/commissionreportin-metadata-states-batch.yaml',
  ),
  'createCommissionReportInPosition' => 
  array (
    'operationId' => 'createCommissionReportInPosition',
    'method' => 'POST',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'CommissionReportInPosition',
    'responseSchema' => 'CommissionReportInPosition',
    'summary' => 'Создать и обновить позицию Полученного отчета комиссионера',
    'source' => 'paths/documents/commissionreportins/commissionreportin-positions.yaml',
  ),
  'createCommissionReportInPositions' => 
  array (
    'operationId' => 'createCommissionReportInPositions',
    'method' => 'POST',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin/{id}/positions/batch',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'CommissionReportInPosition',
    'responseSchema' => NULL,
    'summary' => 'Массовое создание и обновление позиций Полученного отчета комиссионера',
    'source' => 'paths/documents/commissionreportins/commissionreportin-positions-batch.yaml',
  ),
  'createCommissionReportInReturnedPositions' => 
  array (
    'operationId' => 'createCommissionReportInReturnedPositions',
    'method' => 'POST',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin/{id}/returntocommissionerpositions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'CommissionReportInReturnedPosition',
    'responseSchema' => NULL,
    'summary' => 'Создать позиции возврата на склад комиссионера',
    'source' => 'paths/documents/commissionreportins/commissionreportin-returntocommissionerpositions.yaml',
  ),
  'createCommissionReportOut' => 
  array (
    'operationId' => 'createCommissionReportOut',
    'method' => 'POST',
    'tag' => 'CommissionReportOuts',
    'path' => 'entity/commissionreportout',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'CommissionReportOut',
    'responseSchema' => 'CommissionReportOut',
    'summary' => 'Создать CommissionReportOut',
    'source' => 'paths/documents/commissionreportouts/commissionreportouts.yaml',
  ),
  'createCommissionReportOutBatch' => 
  array (
    'operationId' => 'createCommissionReportOutBatch',
    'method' => 'POST',
    'tag' => 'CommissionReportOuts',
    'path' => 'entity/commissionreportout/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'CommissionReportOut',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление CommissionReportOut',
    'source' => 'paths/documents/commissionreportouts/commissionreportouts-batch.yaml',
  ),
  'createCommissionReportOutMetadataAttribute' => 
  array (
    'operationId' => 'createCommissionReportOutMetadataAttribute',
    'method' => 'POST',
    'tag' => 'CommissionReportOuts',
    'path' => 'entity/commissionreportout/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать доп. поле CommissionReportOut',
    'source' => 'paths/documents/commissionreportouts/commissionreportout-metadata-attribute.yaml',
  ),
  'createCommissionReportOutMetadataState' => 
  array (
    'operationId' => 'createCommissionReportOutMetadataState',
    'method' => 'POST',
    'tag' => 'CommissionReportOuts',
    'path' => 'entity/commissionreportout/metadata/states',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Создать статус CommissionReportOut',
    'source' => 'paths/documents/commissionreportouts/commissionreportout-metadata-states.yaml',
  ),
  'createCommissionReportOutMetadataStatesBatch' => 
  array (
    'operationId' => 'createCommissionReportOutMetadataStatesBatch',
    'method' => 'POST',
    'tag' => 'CommissionReportOuts',
    'path' => 'entity/commissionreportout/metadata/states/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'StateRowResult',
    'summary' => 'Массовое создание и обновление статусов CommissionReportOut',
    'source' => 'paths/documents/commissionreportouts/commissionreportout-metadata-states-batch.yaml',
  ),
  'createCommissionReportOutPosition' => 
  array (
    'operationId' => 'createCommissionReportOutPosition',
    'method' => 'POST',
    'tag' => 'CommissionReportOuts',
    'path' => 'entity/commissionreportout/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'CommissionReportOutPosition',
    'responseSchema' => 'CommissionReportOutPosition',
    'summary' => 'Создать и обновить позицию Выданного отчета комиссионера',
    'source' => 'paths/documents/commissionreportouts/commissionreportout-positions.yaml',
  ),
  'createCommissionReportOutPositions' => 
  array (
    'operationId' => 'createCommissionReportOutPositions',
    'method' => 'POST',
    'tag' => 'CommissionReportOuts',
    'path' => 'entity/commissionreportout/{id}/positions/batch',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'CommissionReportOutPosition',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление позиций Выданного отчета комиссионера',
    'source' => 'paths/documents/commissionreportouts/commissionreportout-positions-batch.yaml',
  ),
  'createConsignment' => 
  array (
    'operationId' => 'createConsignment',
    'method' => 'POST',
    'tag' => 'Consignments',
    'path' => 'entity/consignment',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Consignment',
    'responseSchema' => 'Consignment',
    'summary' => 'Создать партию',
    'source' => 'paths/dictionaries/consignments/consignments.yaml',
  ),
  'createConsignmentMetadataAttribute' => 
  array (
    'operationId' => 'createConsignmentMetadataAttribute',
    'method' => 'POST',
    'tag' => 'Consignments',
    'path' => 'entity/consignment/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать доп. поле партии',
    'source' => 'paths/dictionaries/consignments/consignment-metadata-attribute.yaml',
  ),
  'createConsignmentsBatch' => 
  array (
    'operationId' => 'createConsignmentsBatch',
    'method' => 'POST',
    'tag' => 'Consignments',
    'path' => 'entity/consignment/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Consignment',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Создать или изменить партии',
    'source' => 'paths/dictionaries/consignments/consignments-batch.yaml',
  ),
  'createContract' => 
  array (
    'operationId' => 'createContract',
    'method' => 'POST',
    'tag' => 'Contracts',
    'path' => 'entity/contract',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Contract',
    'responseSchema' => 'Contract',
    'summary' => 'Создать договор',
    'source' => 'paths/dictionaries/contracts/contracts.yaml',
  ),
  'createContractMetadataAttribute' => 
  array (
    'operationId' => 'createContractMetadataAttribute',
    'method' => 'POST',
    'tag' => 'Contracts',
    'path' => 'entity/contract/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать доп. поле договора',
    'source' => 'paths/dictionaries/contracts/contract-metadata-attribute.yaml',
  ),
  'createContractsBatch' => 
  array (
    'operationId' => 'createContractsBatch',
    'method' => 'POST',
    'tag' => 'Contracts',
    'path' => 'entity/contract/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Contract',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Создать или изменить договоры',
    'source' => 'paths/dictionaries/contracts/contracts-batch.yaml',
  ),
  'createCounterpartiesBatch' => 
  array (
    'operationId' => 'createCounterpartiesBatch',
    'method' => 'POST',
    'tag' => 'Counterparties',
    'path' => 'entity/counterparty/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Counterparty',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Создать или изменить контрагентов',
    'source' => 'paths/dictionaries/counterparties/counterparties-batch.yaml',
  ),
  'createCounterparty' => 
  array (
    'operationId' => 'createCounterparty',
    'method' => 'POST',
    'tag' => 'Counterparties',
    'path' => 'entity/counterparty',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Counterparty',
    'responseSchema' => 'Counterparty',
    'summary' => 'Создать контрагента',
    'source' => 'paths/dictionaries/counterparties/counterparties.yaml',
  ),
  'createCounterpartyAccount' => 
  array (
    'operationId' => 'createCounterpartyAccount',
    'method' => 'POST',
    'tag' => 'Counterparties',
    'path' => 'entity/counterparty/{id}/accounts',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Account',
    'responseSchema' => 'Account',
    'summary' => 'Создать счёт контрагента',
    'source' => 'paths/dictionaries/counterparties/counterparty-accounts.yaml',
  ),
  'createCounterpartyContactPerson' => 
  array (
    'operationId' => 'createCounterpartyContactPerson',
    'method' => 'POST',
    'tag' => 'Counterparties',
    'path' => 'entity/counterparty/{id}/contactpersons',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'ContactPerson',
    'responseSchema' => 'ContactPerson',
    'summary' => 'Создать контактное лицо контрагента',
    'source' => 'paths/dictionaries/counterparties/counterparty-contactpersons.yaml',
  ),
  'createCounterpartyNote' => 
  array (
    'operationId' => 'createCounterpartyNote',
    'method' => 'POST',
    'tag' => 'Counterparties',
    'path' => 'entity/counterparty/{id}/notes',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Note',
    'responseSchema' => 'Note',
    'summary' => 'Создать событие контрагента',
    'source' => 'paths/dictionaries/counterparties/counterparty-notes.yaml',
  ),
  'createCountriesBatch' => 
  array (
    'operationId' => 'createCountriesBatch',
    'method' => 'POST',
    'tag' => 'Countries',
    'path' => 'entity/country/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Country',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Создать или изменить страны',
    'source' => 'paths/dictionaries/countries/countries-batch.yaml',
  ),
  'createCountry' => 
  array (
    'operationId' => 'createCountry',
    'method' => 'POST',
    'tag' => 'Countries',
    'path' => 'entity/country',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Country',
    'responseSchema' => 'Country',
    'summary' => 'Создать страну',
    'source' => 'paths/dictionaries/countries/countries.yaml',
  ),
  'createCurrenciesBatch' => 
  array (
    'operationId' => 'createCurrenciesBatch',
    'method' => 'POST',
    'tag' => 'Currencies',
    'path' => 'entity/currency/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Currency',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Создать или изменить валюту',
    'source' => 'paths/dictionaries/currencies/currencies-batch.yaml',
  ),
  'createCurrency' => 
  array (
    'operationId' => 'createCurrency',
    'method' => 'POST',
    'tag' => 'Currencies',
    'path' => 'entity/currency',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Currency',
    'responseSchema' => 'Currency',
    'summary' => 'Создать валюту',
    'source' => 'paths/dictionaries/currencies/currencies.yaml',
  ),
  'createCustomEntity' => 
  array (
    'operationId' => 'createCustomEntity',
    'method' => 'POST',
    'tag' => 'CustomEntities',
    'path' => 'entity/customentity',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'CustomEntity',
    'responseSchema' => 'CustomEntity',
    'summary' => 'Создать пользовательский справочник',
    'source' => 'paths/dictionaries/customentities/customentity.yaml',
  ),
  'createCustomEntityElement' => 
  array (
    'operationId' => 'createCustomEntityElement',
    'method' => 'POST',
    'tag' => 'CustomEntities',
    'path' => 'entity/customentity/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'CustomEntityElement',
    'responseSchema' => 'CustomEntityElement',
    'summary' => 'Создать элемент пользовательского справочника',
    'source' => 'paths/dictionaries/customentities/customentity-by-id.yaml',
  ),
  'createCustomerOrder' => 
  array (
    'operationId' => 'createCustomerOrder',
    'method' => 'POST',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'CustomerOrder',
    'responseSchema' => 'CustomerOrder',
    'summary' => 'Создать CustomerOrders',
    'source' => 'paths/documents/customerorders/customerorders.yaml',
  ),
  'createCustomerOrderBatch' => 
  array (
    'operationId' => 'createCustomerOrderBatch',
    'method' => 'POST',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'CustomerOrder',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление CustomerOrders',
    'source' => 'paths/documents/customerorders/customerorders-batch.yaml',
  ),
  'createCustomerOrderMetadataAttribute' => 
  array (
    'operationId' => 'createCustomerOrderMetadataAttribute',
    'method' => 'POST',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать Доп. поле CustomerOrder',
    'source' => 'paths/documents/customerorders/customerorder-metadata-attribute.yaml',
  ),
  'createCustomerOrderMetadataState' => 
  array (
    'operationId' => 'createCustomerOrderMetadataState',
    'method' => 'POST',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder/metadata/states',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Создать статус CustomerOrder',
    'source' => 'paths/documents/customerorders/customerorder-metadata-states.yaml',
  ),
  'createCustomerOrderMetadataStatesBatch' => 
  array (
    'operationId' => 'createCustomerOrderMetadataStatesBatch',
    'method' => 'POST',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder/metadata/states/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'StateRowResult',
    'summary' => 'Массовое создание и обновление статусов CustomerOrder',
    'source' => 'paths/documents/customerorders/customerorder-metadata-states-batch.yaml',
  ),
  'createCustomerOrderNote' => 
  array (
    'operationId' => 'createCustomerOrderNote',
    'method' => 'POST',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder/{id}/notes',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'EventNote',
    'responseSchema' => 'EventNote',
    'summary' => 'Добавить Событие Заказа покупателя',
    'source' => 'paths/documents/customerorders/customerorder-notes.yaml',
  ),
  'createCustomerOrderPosition' => 
  array (
    'operationId' => 'createCustomerOrderPosition',
    'method' => 'POST',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'CustomerOrderPosition',
    'responseSchema' => 'CustomerOrderPosition',
    'summary' => 'Создать и обновить позицию Заказа покупателя',
    'source' => 'paths/documents/customerorders/customerorder-positions.yaml',
  ),
  'createCustomerOrderPositions' => 
  array (
    'operationId' => 'createCustomerOrderPositions',
    'method' => 'POST',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder/{id}/positions/batch',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'CustomerOrderPosition',
    'responseSchema' => NULL,
    'summary' => 'Массовое создание и обновление позиций Заказа покупателя',
    'source' => 'paths/documents/customerorders/customerorder-positions-batch.yaml',
  ),
  'createDemand' => 
  array (
    'operationId' => 'createDemand',
    'method' => 'POST',
    'tag' => 'Demands',
    'path' => 'entity/demand',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Demand',
    'responseSchema' => 'Demand',
    'summary' => 'Создать Отгрузку',
    'source' => 'paths/documents/demands/demands.yaml',
  ),
  'createDemandBatch' => 
  array (
    'operationId' => 'createDemandBatch',
    'method' => 'POST',
    'tag' => 'Demands',
    'path' => 'entity/demand/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Demand',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление Отгрузок',
    'source' => 'paths/documents/demands/demands-batch.yaml',
  ),
  'createDemandMetadataAttribute' => 
  array (
    'operationId' => 'createDemandMetadataAttribute',
    'method' => 'POST',
    'tag' => 'Demands',
    'path' => 'entity/demand/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать доп. поле Отгрузки',
    'source' => 'paths/documents/demands/demand-metadata-attribute.yaml',
  ),
  'createDemandPosition' => 
  array (
    'operationId' => 'createDemandPosition',
    'method' => 'POST',
    'tag' => 'Demands',
    'path' => 'entity/demand/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'DemandPosition',
    'responseSchema' => 'DemandPosition',
    'summary' => 'Создать и обновить позицию Отгрузки',
    'source' => 'paths/documents/demands/demand-positions.yaml',
  ),
  'createDemandPositions' => 
  array (
    'operationId' => 'createDemandPositions',
    'method' => 'POST',
    'tag' => 'Demands',
    'path' => 'entity/demand/{id}/positions/batch',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'DemandPosition',
    'responseSchema' => NULL,
    'summary' => 'Массовое создание и обновление позиций Отгрузки',
    'source' => 'paths/documents/demands/demand-positions-batch.yaml',
  ),
  'createEmissionOrder' => 
  array (
    'operationId' => 'createEmissionOrder',
    'method' => 'POST',
    'tag' => 'EmissionOrders',
    'path' => 'entity/emissionorder',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'EmissionOrder',
    'responseSchema' => 'EmissionOrder',
    'summary' => 'Создать Заказ кодов маркировки',
    'source' => 'paths/documents/emissionorders/emissionorders.yaml',
  ),
  'createEmissionOrderBatch' => 
  array (
    'operationId' => 'createEmissionOrderBatch',
    'method' => 'POST',
    'tag' => 'EmissionOrders',
    'path' => 'entity/emissionorder/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'EmissionOrder',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление Заказов кодов маркировки',
    'source' => 'paths/documents/emissionorders/emissionorders-batch.yaml',
  ),
  'createEmissionOrderPosition' => 
  array (
    'operationId' => 'createEmissionOrderPosition',
    'method' => 'POST',
    'tag' => 'EmissionOrders',
    'path' => 'entity/emissionorder/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'EmissionOrderPosition',
    'responseSchema' => 'EmissionOrderPosition',
    'summary' => 'Создать и обновить позицию Заказа кодов маркировки',
    'source' => 'paths/documents/emissionorders/emissionorder-positions.yaml',
  ),
  'createEmissionOrderPositions' => 
  array (
    'operationId' => 'createEmissionOrderPositions',
    'method' => 'POST',
    'tag' => 'EmissionOrders',
    'path' => 'entity/emissionorder/{id}/positions/batch',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'EmissionOrderPosition',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление позиций Заказа кодов маркировки',
    'source' => 'paths/documents/emissionorders/emissionorder-positions-batch.yaml',
  ),
  'createEmployee' => 
  array (
    'operationId' => 'createEmployee',
    'method' => 'POST',
    'tag' => 'Employees',
    'path' => 'entity/employee',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Employee',
    'responseSchema' => 'Employee',
    'summary' => 'Создать сотрудника',
    'source' => 'paths/dictionaries/employees/employees.yaml',
  ),
  'createEmployeesBatch' => 
  array (
    'operationId' => 'createEmployeesBatch',
    'method' => 'POST',
    'tag' => 'Employees',
    'path' => 'entity/employee/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Employee',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Создать или изменить сотрудников',
    'source' => 'paths/dictionaries/employees/employees-batch.yaml',
  ),
  'createEnter' => 
  array (
    'operationId' => 'createEnter',
    'method' => 'POST',
    'tag' => 'Enters',
    'path' => 'entity/enter',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Enter',
    'responseSchema' => 'Enter',
    'summary' => 'Создать Оприходование',
    'source' => 'paths/documents/enters/enters.yaml',
  ),
  'createEnterBatch' => 
  array (
    'operationId' => 'createEnterBatch',
    'method' => 'POST',
    'tag' => 'Enters',
    'path' => 'entity/enter/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Enter',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление Оприходований',
    'source' => 'paths/documents/enters/enters-batch.yaml',
  ),
  'createEnterMetadataAttribute' => 
  array (
    'operationId' => 'createEnterMetadataAttribute',
    'method' => 'POST',
    'tag' => 'Enters',
    'path' => 'entity/enter/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать доп. поле Оприходований',
    'source' => 'paths/documents/enters/enter-metadata-attribute.yaml',
  ),
  'createEnterMetadataState' => 
  array (
    'operationId' => 'createEnterMetadataState',
    'method' => 'POST',
    'tag' => 'Enters',
    'path' => 'entity/enter/metadata/states',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Создать статус Оприходования',
    'source' => 'paths/documents/enters/enter-metadata-states.yaml',
  ),
  'createEnterMetadataStatesBatch' => 
  array (
    'operationId' => 'createEnterMetadataStatesBatch',
    'method' => 'POST',
    'tag' => 'Enters',
    'path' => 'entity/enter/metadata/states/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'StateRowResult',
    'summary' => 'Массовое создание и обновление статусов Оприходования',
    'source' => 'paths/documents/enters/enter-metadata-states-batch.yaml',
  ),
  'createEnterPosition' => 
  array (
    'operationId' => 'createEnterPosition',
    'method' => 'POST',
    'tag' => 'Enters',
    'path' => 'entity/enter/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'EnterPosition',
    'responseSchema' => 'EnterPosition',
    'summary' => 'Создать и обновить позицию Оприходования',
    'source' => 'paths/documents/enters/enter-positions.yaml',
  ),
  'createEnterPositions' => 
  array (
    'operationId' => 'createEnterPositions',
    'method' => 'POST',
    'tag' => 'Enters',
    'path' => 'entity/enter/{id}/positions/batch',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'EnterPosition',
    'responseSchema' => NULL,
    'summary' => 'Массовое создание и обновление позиций Оприходования',
    'source' => 'paths/documents/enters/enter-positions-batch.yaml',
  ),
  'createExpenseItem' => 
  array (
    'operationId' => 'createExpenseItem',
    'method' => 'POST',
    'tag' => 'ExpenseItems',
    'path' => 'entity/expenseitem',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ExpenseItem',
    'responseSchema' => 'ExpenseItem',
    'summary' => 'Создать статью расходов',
    'source' => 'paths/dictionaries/expenseitems/expenseitems.yaml',
  ),
  'createExpenseItemsBatch' => 
  array (
    'operationId' => 'createExpenseItemsBatch',
    'method' => 'POST',
    'tag' => 'ExpenseItems',
    'path' => 'entity/expenseitem/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ExpenseItem',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Создать или изменить статьи расходов',
    'source' => 'paths/dictionaries/expenseitems/expenseitems-batch.yaml',
  ),
  'createFactureIn' => 
  array (
    'operationId' => 'createFactureIn',
    'method' => 'POST',
    'tag' => 'FactureIns',
    'path' => 'entity/facturein',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'FactureIn',
    'responseSchema' => 'FactureIn',
    'summary' => 'Создать Счет-фактуру полученный',
    'source' => 'paths/documents/factureins/factureins.yaml',
  ),
  'createFactureInMetadataAttribute' => 
  array (
    'operationId' => 'createFactureInMetadataAttribute',
    'method' => 'POST',
    'tag' => 'FactureIns',
    'path' => 'entity/facturein/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать доп. поле Счета-фактуры полученного',
    'source' => 'paths/documents/factureins/facturein-metadata-attribute.yaml',
  ),
  'createFactureInMetadataState' => 
  array (
    'operationId' => 'createFactureInMetadataState',
    'method' => 'POST',
    'tag' => 'FactureIns',
    'path' => 'entity/facturein/metadata/states',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Создать статус Счета-фактуры полученного',
    'source' => 'paths/documents/factureins/facturein-metadata-states.yaml',
  ),
  'createFactureInMetadataStatesBatch' => 
  array (
    'operationId' => 'createFactureInMetadataStatesBatch',
    'method' => 'POST',
    'tag' => 'FactureIns',
    'path' => 'entity/facturein/metadata/states/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'StateRowResult',
    'summary' => 'Массовое создание и обновление статусов Счета-фактуры полученного',
    'source' => 'paths/documents/factureins/facturein-metadata-states-batch.yaml',
  ),
  'createFactureInsBatch' => 
  array (
    'operationId' => 'createFactureInsBatch',
    'method' => 'POST',
    'tag' => 'FactureIns',
    'path' => 'entity/facturein/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'FactureIn',
    'responseSchema' => NULL,
    'summary' => 'Массовое создание и обновление Счетов-фактур полученных',
    'source' => 'paths/documents/factureins/factureins-batch.yaml',
  ),
  'createFactureOut' => 
  array (
    'operationId' => 'createFactureOut',
    'method' => 'POST',
    'tag' => 'FactureOuts',
    'path' => 'entity/factureout',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'FactureOut',
    'responseSchema' => 'FactureOut',
    'summary' => 'Создать Счет-фактуру выданный',
    'source' => 'paths/documents/factureouts/factureouts.yaml',
  ),
  'createFactureOutMetadataAttribute' => 
  array (
    'operationId' => 'createFactureOutMetadataAttribute',
    'method' => 'POST',
    'tag' => 'FactureOuts',
    'path' => 'entity/factureout/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать доп. поле Счета-фактуры выданного',
    'source' => 'paths/documents/factureouts/factureout-metadata-attribute.yaml',
  ),
  'createFactureOutMetadataState' => 
  array (
    'operationId' => 'createFactureOutMetadataState',
    'method' => 'POST',
    'tag' => 'FactureOuts',
    'path' => 'entity/factureout/metadata/states',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Создать статус Счета-фактуры выданного',
    'source' => 'paths/documents/factureouts/factureout-metadata-states.yaml',
  ),
  'createFactureOutMetadataStatesBatch' => 
  array (
    'operationId' => 'createFactureOutMetadataStatesBatch',
    'method' => 'POST',
    'tag' => 'FactureOuts',
    'path' => 'entity/factureout/metadata/states/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'StateRowResult',
    'summary' => 'Массовое создание и обновление статусов Счета-фактуры выданного',
    'source' => 'paths/documents/factureouts/factureout-metadata-states-batch.yaml',
  ),
  'createFactureOutsBatch' => 
  array (
    'operationId' => 'createFactureOutsBatch',
    'method' => 'POST',
    'tag' => 'FactureOuts',
    'path' => 'entity/factureout/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'FactureOut',
    'responseSchema' => NULL,
    'summary' => 'Массовое создание и обновление Счетов-фактур выданных',
    'source' => 'paths/documents/factureouts/factureouts-batch.yaml',
  ),
  'createGroup' => 
  array (
    'operationId' => 'createGroup',
    'method' => 'POST',
    'tag' => 'Groups',
    'path' => 'entity/group',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Group',
    'responseSchema' => 'Group',
    'summary' => 'Создать группу',
    'source' => 'paths/dictionaries/groups/groups.yaml',
  ),
  'createInternalOrder' => 
  array (
    'operationId' => 'createInternalOrder',
    'method' => 'POST',
    'tag' => 'InternalOrders',
    'path' => 'entity/internalorder',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'InternalOrder',
    'responseSchema' => 'InternalOrder',
    'summary' => 'Создать InternalOrder',
    'source' => 'paths/documents/internalorders/internalorders.yaml',
  ),
  'createInternalOrderBatch' => 
  array (
    'operationId' => 'createInternalOrderBatch',
    'method' => 'POST',
    'tag' => 'InternalOrders',
    'path' => 'entity/internalorder/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'InternalOrder',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление InternalOrder',
    'source' => 'paths/documents/internalorders/internalorders-batch.yaml',
  ),
  'createInternalOrderMetadataAttribute' => 
  array (
    'operationId' => 'createInternalOrderMetadataAttribute',
    'method' => 'POST',
    'tag' => 'InternalOrders',
    'path' => 'entity/internalorder/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать Доп. поле InternalOrder',
    'source' => 'paths/documents/internalorders/internalorder-metadata-attribute.yaml',
  ),
  'createInternalOrderMetadataState' => 
  array (
    'operationId' => 'createInternalOrderMetadataState',
    'method' => 'POST',
    'tag' => 'InternalOrders',
    'path' => 'entity/internalorder/metadata/states',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Создать статус InternalOrder',
    'source' => 'paths/documents/internalorders/internalorder-metadata-states.yaml',
  ),
  'createInternalOrderMetadataStatesBatch' => 
  array (
    'operationId' => 'createInternalOrderMetadataStatesBatch',
    'method' => 'POST',
    'tag' => 'InternalOrders',
    'path' => 'entity/internalorder/metadata/states/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'StateRowResult',
    'summary' => 'Массовое создание и обновление статусов InternalOrder',
    'source' => 'paths/documents/internalorders/internalorder-metadata-states-batch.yaml',
  ),
  'createInternalOrderPosition' => 
  array (
    'operationId' => 'createInternalOrderPosition',
    'method' => 'POST',
    'tag' => 'InternalOrders',
    'path' => 'entity/internalorder/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'InternalOrderPosition',
    'responseSchema' => 'InternalOrderPosition',
    'summary' => 'Создать и обновить позицию Внутреннего заказа',
    'source' => 'paths/documents/internalorders/internalorder-positions.yaml',
  ),
  'createInternalOrderPositions' => 
  array (
    'operationId' => 'createInternalOrderPositions',
    'method' => 'POST',
    'tag' => 'InternalOrders',
    'path' => 'entity/internalorder/{id}/positions/batch',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'InternalOrderPosition',
    'responseSchema' => NULL,
    'summary' => 'Массовое создание и обновление позиций Внутреннего заказа',
    'source' => 'paths/documents/internalorders/internalorder-positions-batch.yaml',
  ),
  'createInventoriesBatch' => 
  array (
    'operationId' => 'createInventoriesBatch',
    'method' => 'POST',
    'tag' => 'Inventories',
    'path' => 'entity/inventory/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Inventory',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление Инвентаризации',
    'source' => 'paths/documents/inventories/inventories-batch.yaml',
  ),
  'createInventory' => 
  array (
    'operationId' => 'createInventory',
    'method' => 'POST',
    'tag' => 'Inventories',
    'path' => 'entity/inventory',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Inventory',
    'responseSchema' => 'Inventory',
    'summary' => 'Создать Инвентаризацию',
    'source' => 'paths/documents/inventories/inventories.yaml',
  ),
  'createInventoryMetadataAttribute' => 
  array (
    'operationId' => 'createInventoryMetadataAttribute',
    'method' => 'POST',
    'tag' => 'Inventories',
    'path' => 'entity/inventory/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать доп. поле Инвентаризаций',
    'source' => 'paths/documents/inventories/inventory-metadata-attribute.yaml',
  ),
  'createInventoryMetadataState' => 
  array (
    'operationId' => 'createInventoryMetadataState',
    'method' => 'POST',
    'tag' => 'Inventories',
    'path' => 'entity/inventory/metadata/states',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Создать статус Инвентаризации',
    'source' => 'paths/documents/inventories/inventory-metadata-states.yaml',
  ),
  'createInventoryMetadataStatesBatch' => 
  array (
    'operationId' => 'createInventoryMetadataStatesBatch',
    'method' => 'POST',
    'tag' => 'Inventories',
    'path' => 'entity/inventory/metadata/states/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'StateRowResult',
    'summary' => 'Массовое создание и обновление статусов Инвентаризации',
    'source' => 'paths/documents/inventories/inventory-metadata-states-batch.yaml',
  ),
  'createInventoryPosition' => 
  array (
    'operationId' => 'createInventoryPosition',
    'method' => 'POST',
    'tag' => 'Inventories',
    'path' => 'entity/inventory/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'InventoryPosition',
    'responseSchema' => 'InventoryPosition',
    'summary' => 'Создать и обновить позицию Инвентаризации',
    'source' => 'paths/documents/inventories/inventory-positions.yaml',
  ),
  'createInventoryPositions' => 
  array (
    'operationId' => 'createInventoryPositions',
    'method' => 'POST',
    'tag' => 'Inventories',
    'path' => 'entity/inventory/{id}/positions/batch',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'InventoryPosition',
    'responseSchema' => NULL,
    'summary' => 'Массовое создание и обновление позиций Инвентаризации',
    'source' => 'paths/documents/inventories/inventory-positions-batch.yaml',
  ),
  'createInvoiceIn' => 
  array (
    'operationId' => 'createInvoiceIn',
    'method' => 'POST',
    'tag' => 'InvoiceIns',
    'path' => 'entity/invoicein',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'InvoiceIn',
    'responseSchema' => 'InvoiceIn',
    'summary' => 'Создать Счет поставщику',
    'source' => 'paths/documents/invoiceins/invoiceins.yaml',
  ),
  'createInvoiceInBatch' => 
  array (
    'operationId' => 'createInvoiceInBatch',
    'method' => 'POST',
    'tag' => 'InvoiceIns',
    'path' => 'entity/invoicein/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'InvoiceIn',
    'responseSchema' => NULL,
    'summary' => 'Массовое создание и обновление Счетов поставщикам',
    'source' => 'paths/documents/invoiceins/invoiceins-batch.yaml',
  ),
  'createInvoiceInMetadataAttribute' => 
  array (
    'operationId' => 'createInvoiceInMetadataAttribute',
    'method' => 'POST',
    'tag' => 'InvoiceIns',
    'path' => 'entity/invoicein/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать Доп. поле InvoiceIn',
    'source' => 'paths/documents/invoiceins/invoicein-metadata-attribute.yaml',
  ),
  'createInvoiceInPositions' => 
  array (
    'operationId' => 'createInvoiceInPositions',
    'method' => 'POST',
    'tag' => 'InvoiceIns',
    'path' => 'entity/invoicein/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'InvoiceInPosition',
    'responseSchema' => 'InvoiceInPosition',
    'summary' => 'Создать позицию Счета поставщику',
    'source' => 'paths/documents/invoiceins/invoicein-positions.yaml',
  ),
  'createInvoiceInPositionsBatch' => 
  array (
    'operationId' => 'createInvoiceInPositionsBatch',
    'method' => 'POST',
    'tag' => 'InvoiceIns',
    'path' => 'entity/invoicein/{id}/positions/batch',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'InvoiceInPosition',
    'responseSchema' => NULL,
    'summary' => 'Создать позиции Счета поставщику',
    'source' => 'paths/documents/invoiceins/invoicein-positions-batch.yaml',
  ),
  'createInvoiceOut' => 
  array (
    'operationId' => 'createInvoiceOut',
    'method' => 'POST',
    'tag' => 'InvoiceOuts',
    'path' => 'entity/invoiceout',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'InvoiceOut',
    'responseSchema' => 'InvoiceOut',
    'summary' => 'Создать Счет покупателю',
    'source' => 'paths/documents/invoiceouts/invoiceouts.yaml',
  ),
  'createInvoiceOutBatch' => 
  array (
    'operationId' => 'createInvoiceOutBatch',
    'method' => 'POST',
    'tag' => 'InvoiceOuts',
    'path' => 'entity/invoiceout/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'InvoiceOut',
    'responseSchema' => NULL,
    'summary' => 'Массовое создание и обновление Счетов покупателям',
    'source' => 'paths/documents/invoiceouts/invoiceouts-batch.yaml',
  ),
  'createInvoiceOutMetadataAttribute' => 
  array (
    'operationId' => 'createInvoiceOutMetadataAttribute',
    'method' => 'POST',
    'tag' => 'InvoiceOuts',
    'path' => 'entity/invoiceout/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать Доп. поле InvoiceOut',
    'source' => 'paths/documents/invoiceouts/invoiceout-metadata-attribute.yaml',
  ),
  'createInvoiceOutPositions' => 
  array (
    'operationId' => 'createInvoiceOutPositions',
    'method' => 'POST',
    'tag' => 'InvoiceOuts',
    'path' => 'entity/invoiceout/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'InvoiceOutPosition',
    'responseSchema' => 'InvoiceOutPosition',
    'summary' => 'Создать позицию Счета покупателю',
    'source' => 'paths/documents/invoiceouts/invoiceout-positions.yaml',
  ),
  'createInvoiceOutPositionsBatch' => 
  array (
    'operationId' => 'createInvoiceOutPositionsBatch',
    'method' => 'POST',
    'tag' => 'InvoiceOuts',
    'path' => 'entity/invoiceout/{id}/positions/batch',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'InvoiceOutPosition',
    'responseSchema' => NULL,
    'summary' => 'Создать позиции Счета покупателю',
    'source' => 'paths/documents/invoiceouts/invoiceout-positions-batch.yaml',
  ),
  'createLoss' => 
  array (
    'operationId' => 'createLoss',
    'method' => 'POST',
    'tag' => 'Losses',
    'path' => 'entity/loss',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Loss',
    'responseSchema' => 'Loss',
    'summary' => 'Создать Списание',
    'source' => 'paths/documents/losses/losses.yaml',
  ),
  'createLossBatch' => 
  array (
    'operationId' => 'createLossBatch',
    'method' => 'POST',
    'tag' => 'Losses',
    'path' => 'entity/loss/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Loss',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление Списаний',
    'source' => 'paths/documents/losses/losses-batch.yaml',
  ),
  'createLossMetadataAttribute' => 
  array (
    'operationId' => 'createLossMetadataAttribute',
    'method' => 'POST',
    'tag' => 'Losses',
    'path' => 'entity/loss/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать доп. поле Списания',
    'source' => 'paths/documents/losses/loss-metadata-attribute.yaml',
  ),
  'createLossPosition' => 
  array (
    'operationId' => 'createLossPosition',
    'method' => 'POST',
    'tag' => 'Losses',
    'path' => 'entity/loss/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'LossPosition',
    'responseSchema' => 'LossPosition',
    'summary' => 'Создать и обновить позицию Списания',
    'source' => 'paths/documents/losses/loss-positions.yaml',
  ),
  'createLossPositions' => 
  array (
    'operationId' => 'createLossPositions',
    'method' => 'POST',
    'tag' => 'Losses',
    'path' => 'entity/loss/{id}/positions/batch',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'LossPosition',
    'responseSchema' => NULL,
    'summary' => 'Массовое создание и обновление позиций Списания',
    'source' => 'paths/documents/losses/loss-positions-batch.yaml',
  ),
  'createMove' => 
  array (
    'operationId' => 'createMove',
    'method' => 'POST',
    'tag' => 'Moves',
    'path' => 'entity/move',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Move',
    'responseSchema' => 'Move',
    'summary' => 'Создать Перемещение',
    'source' => 'paths/documents/moves/moves.yaml',
  ),
  'createMoveBatch' => 
  array (
    'operationId' => 'createMoveBatch',
    'method' => 'POST',
    'tag' => 'Moves',
    'path' => 'entity/move/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Move',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление Перемещений',
    'source' => 'paths/documents/moves/moves-batch.yaml',
  ),
  'createMoveMetadataAttribute' => 
  array (
    'operationId' => 'createMoveMetadataAttribute',
    'method' => 'POST',
    'tag' => 'Moves',
    'path' => 'entity/move/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать доп. поле Перемещения',
    'source' => 'paths/documents/moves/move-metadata-attribute.yaml',
  ),
  'createMovePosition' => 
  array (
    'operationId' => 'createMovePosition',
    'method' => 'POST',
    'tag' => 'Moves',
    'path' => 'entity/move/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'MovePosition',
    'responseSchema' => 'MovePosition',
    'summary' => 'Создать и обновить позицию Перемещения',
    'source' => 'paths/documents/moves/move-positions.yaml',
  ),
  'createMovePositions' => 
  array (
    'operationId' => 'createMovePositions',
    'method' => 'POST',
    'tag' => 'Moves',
    'path' => 'entity/move/{id}/positions/batch',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'MovePosition',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление позиций Перемещения',
    'source' => 'paths/documents/moves/move-positions-batch.yaml',
  ),
  'createOrUpdateWebhookStocksBatch' => 
  array (
    'operationId' => 'createOrUpdateWebhookStocksBatch',
    'method' => 'POST',
    'tag' => 'WebhookStocks',
    'path' => 'entity/webhookstock/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'WebhookStock',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массово создать/обновить вебхуки на изменение остатков',
    'source' => 'paths/dictionaries/webhookstocks/webhookstocks-batch.yaml',
  ),
  'createOrUpdateWebhooksBatch' => 
  array (
    'operationId' => 'createOrUpdateWebhooksBatch',
    'method' => 'POST',
    'tag' => 'Webhooks',
    'path' => 'entity/webhook/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Webhook',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление вебхуков',
    'source' => 'paths/dictionaries/webhooks/webhooks-batch.yaml',
  ),
  'createOrganization' => 
  array (
    'operationId' => 'createOrganization',
    'method' => 'POST',
    'tag' => 'Organizations',
    'path' => 'entity/organization',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Organization',
    'responseSchema' => 'Organization',
    'summary' => 'Создать юрлицо',
    'source' => 'paths/dictionaries/organizations/organizations.yaml',
  ),
  'createOrganizationMetadataAttribute' => 
  array (
    'operationId' => 'createOrganizationMetadataAttribute',
    'method' => 'POST',
    'tag' => 'Organizations',
    'path' => 'entity/organization/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать доп. поле юрлица',
    'source' => 'paths/dictionaries/organizations/organization-metadata-attribute.yaml',
  ),
  'createOrganizationsBatch' => 
  array (
    'operationId' => 'createOrganizationsBatch',
    'method' => 'POST',
    'tag' => 'Organizations',
    'path' => 'entity/organization/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Organization',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Создать или изменить юрлица',
    'source' => 'paths/dictionaries/organizations/organizations-batch.yaml',
  ),
  'createPaymentIn' => 
  array (
    'operationId' => 'createPaymentIn',
    'method' => 'POST',
    'tag' => 'PaymentIns',
    'path' => 'entity/paymentin',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'PaymentIn',
    'responseSchema' => 'PaymentIn',
    'summary' => 'Создать PaymentIn',
    'source' => 'paths/documents/paymentins/paymentins.yaml',
  ),
  'createPaymentInBatch' => 
  array (
    'operationId' => 'createPaymentInBatch',
    'method' => 'POST',
    'tag' => 'PaymentIns',
    'path' => 'entity/paymentin/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'PaymentIn',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление PaymentIn',
    'source' => 'paths/documents/paymentins/paymentins-batch.yaml',
  ),
  'createPaymentInMetadataAttribute' => 
  array (
    'operationId' => 'createPaymentInMetadataAttribute',
    'method' => 'POST',
    'tag' => 'PaymentIns',
    'path' => 'entity/paymentin/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать доп. поле PaymentIn',
    'source' => 'paths/documents/paymentins/paymentin-metadata-attribute.yaml',
  ),
  'createPaymentInMetadataState' => 
  array (
    'operationId' => 'createPaymentInMetadataState',
    'method' => 'POST',
    'tag' => 'PaymentIns',
    'path' => 'entity/paymentin/metadata/states',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Создать статус PaymentIn',
    'source' => 'paths/documents/paymentins/paymentin-metadata-states.yaml',
  ),
  'createPaymentInMetadataStatesBatch' => 
  array (
    'operationId' => 'createPaymentInMetadataStatesBatch',
    'method' => 'POST',
    'tag' => 'PaymentIns',
    'path' => 'entity/paymentin/metadata/states/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'StateRowResult',
    'summary' => 'Массовое создание и обновление статусов PaymentIn',
    'source' => 'paths/documents/paymentins/paymentin-metadata-states-batch.yaml',
  ),
  'createPaymentOut' => 
  array (
    'operationId' => 'createPaymentOut',
    'method' => 'POST',
    'tag' => 'PaymentOuts',
    'path' => 'entity/paymentout',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'PaymentOut',
    'responseSchema' => 'PaymentOut',
    'summary' => 'Создать PaymentOut',
    'source' => 'paths/documents/paymentouts/paymentouts.yaml',
  ),
  'createPaymentOutBatch' => 
  array (
    'operationId' => 'createPaymentOutBatch',
    'method' => 'POST',
    'tag' => 'PaymentOuts',
    'path' => 'entity/paymentout/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'PaymentOut',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление PaymentOut',
    'source' => 'paths/documents/paymentouts/paymentouts-batch.yaml',
  ),
  'createPaymentOutMetadataAttribute' => 
  array (
    'operationId' => 'createPaymentOutMetadataAttribute',
    'method' => 'POST',
    'tag' => 'PaymentOuts',
    'path' => 'entity/paymentout/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать доп. поле PaymentOut',
    'source' => 'paths/documents/paymentouts/paymentout-metadata-attribute.yaml',
  ),
  'createPaymentOutMetadataState' => 
  array (
    'operationId' => 'createPaymentOutMetadataState',
    'method' => 'POST',
    'tag' => 'PaymentOuts',
    'path' => 'entity/paymentout/metadata/states',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Создать статус PaymentOut',
    'source' => 'paths/documents/paymentouts/paymentout-metadata-states.yaml',
  ),
  'createPaymentOutMetadataStatesBatch' => 
  array (
    'operationId' => 'createPaymentOutMetadataStatesBatch',
    'method' => 'POST',
    'tag' => 'PaymentOuts',
    'path' => 'entity/paymentout/metadata/states/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'StateRowResult',
    'summary' => 'Массовое создание и обновление статусов PaymentOut',
    'source' => 'paths/documents/paymentouts/paymentout-metadata-states-batch.yaml',
  ),
  'createPersonalDiscount' => 
  array (
    'operationId' => 'createPersonalDiscount',
    'method' => 'POST',
    'tag' => 'Discounts',
    'path' => 'entity/personaldiscount',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'PersonalDiscount',
    'responseSchema' => 'PersonalDiscount',
    'summary' => 'Создать персональную скидку',
    'source' => 'paths/dictionaries/discounts/personaldiscounts.yaml',
  ),
  'createPrepaymentMetadataAttribute' => 
  array (
    'operationId' => 'createPrepaymentMetadataAttribute',
    'method' => 'POST',
    'tag' => 'Prepayments',
    'path' => 'entity/prepayment/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать доп. поле Предоплаты',
    'source' => 'paths/documents/prepayments/prepayment-metadata-attribute.yaml',
  ),
  'createPrepaymentReturnMetadataAttribute' => 
  array (
    'operationId' => 'createPrepaymentReturnMetadataAttribute',
    'method' => 'POST',
    'tag' => 'PrepaymentReturns',
    'path' => 'entity/prepaymentreturn/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать доп. поле Возврата предоплаты',
    'source' => 'paths/documents/prepaymentreturns/prepaymentreturn-metadata-attribute.yaml',
  ),
  'createPrepaymentReturnMetadataState' => 
  array (
    'operationId' => 'createPrepaymentReturnMetadataState',
    'method' => 'POST',
    'tag' => 'PrepaymentReturns',
    'path' => 'entity/prepaymentreturn/metadata/states',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Создать статус Возврата предоплаты',
    'source' => 'paths/documents/prepaymentreturns/prepaymentreturn-metadata-states.yaml',
  ),
  'createPrepaymentReturnMetadataStatesBatch' => 
  array (
    'operationId' => 'createPrepaymentReturnMetadataStatesBatch',
    'method' => 'POST',
    'tag' => 'PrepaymentReturns',
    'path' => 'entity/prepaymentreturn/metadata/states/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'StateRowResult',
    'summary' => 'Массовое создание и обновление статусов Возврата предоплаты',
    'source' => 'paths/documents/prepaymentreturns/prepaymentreturn-metadata-states-batch.yaml',
  ),
  'createPriceTypesBatch' => 
  array (
    'operationId' => 'createPriceTypesBatch',
    'method' => 'POST',
    'tag' => 'PriceTypes',
    'path' => 'context/companysettings/pricetype',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'PriceType',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Создать или изменить типы цен',
    'source' => 'paths/dictionaries/pricetypes/pricetypes.yaml',
  ),
  'createProcessing' => 
  array (
    'operationId' => 'createProcessing',
    'method' => 'POST',
    'tag' => 'Processings',
    'path' => 'entity/processing',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Processing',
    'responseSchema' => 'Processing',
    'summary' => 'Создать Processing',
    'source' => 'paths/documents/processings/processings.yaml',
  ),
  'createProcessingBatch' => 
  array (
    'operationId' => 'createProcessingBatch',
    'method' => 'POST',
    'tag' => 'Processings',
    'path' => 'entity/processing/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Processing',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление Processing',
    'source' => 'paths/documents/processings/processings-batch.yaml',
  ),
  'createProcessingMaterials' => 
  array (
    'operationId' => 'createProcessingMaterials',
    'method' => 'POST',
    'tag' => 'Processings',
    'path' => 'entity/processing/{id}/materials',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingMaterial',
    'responseSchema' => 'ProcessingMaterial',
    'summary' => 'Создать материалы Processing',
    'source' => 'paths/documents/processings/processing-materials.yaml',
  ),
  'createProcessingMetadataAttribute' => 
  array (
    'operationId' => 'createProcessingMetadataAttribute',
    'method' => 'POST',
    'tag' => 'Processings',
    'path' => 'entity/processing/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать Доп. поле Processing',
    'source' => 'paths/documents/processings/processing-metadata-attribute.yaml',
  ),
  'createProcessingMetadataState' => 
  array (
    'operationId' => 'createProcessingMetadataState',
    'method' => 'POST',
    'tag' => 'Processings',
    'path' => 'entity/processing/metadata/states',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Создать статус Processing',
    'source' => 'paths/documents/processings/processing-metadata-states.yaml',
  ),
  'createProcessingMetadataStatesBatch' => 
  array (
    'operationId' => 'createProcessingMetadataStatesBatch',
    'method' => 'POST',
    'tag' => 'Processings',
    'path' => 'entity/processing/metadata/states/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'StateRowResult',
    'summary' => 'Массовое создание и обновление статусов Processing',
    'source' => 'paths/documents/processings/processing-metadata-states-batch.yaml',
  ),
  'createProcessingOrder' => 
  array (
    'operationId' => 'createProcessingOrder',
    'method' => 'POST',
    'tag' => 'ProcessingOrders',
    'path' => 'entity/processingorder',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingOrder',
    'responseSchema' => 'ProcessingOrder',
    'summary' => 'Создать ProcessingOrder',
    'source' => 'paths/documents/processingorders/processingorders.yaml',
  ),
  'createProcessingOrderBatch' => 
  array (
    'operationId' => 'createProcessingOrderBatch',
    'method' => 'POST',
    'tag' => 'ProcessingOrders',
    'path' => 'entity/processingorder/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingOrder',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление ProcessingOrder',
    'source' => 'paths/documents/processingorders/processingorders-batch.yaml',
  ),
  'createProcessingOrderMetadataAttribute' => 
  array (
    'operationId' => 'createProcessingOrderMetadataAttribute',
    'method' => 'POST',
    'tag' => 'ProcessingOrders',
    'path' => 'entity/processingorder/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать Доп. поле ProcessingOrder',
    'source' => 'paths/documents/processingorders/processingorder-metadata-attribute.yaml',
  ),
  'createProcessingOrderMetadataState' => 
  array (
    'operationId' => 'createProcessingOrderMetadataState',
    'method' => 'POST',
    'tag' => 'ProcessingOrders',
    'path' => 'entity/processingorder/metadata/states',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Создать статус ProcessingOrder',
    'source' => 'paths/documents/processingorders/processingorder-metadata-states.yaml',
  ),
  'createProcessingOrderMetadataStatesBatch' => 
  array (
    'operationId' => 'createProcessingOrderMetadataStatesBatch',
    'method' => 'POST',
    'tag' => 'ProcessingOrders',
    'path' => 'entity/processingorder/metadata/states/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'StateRowResult',
    'summary' => 'Массовое создание и обновление статусов ProcessingOrder',
    'source' => 'paths/documents/processingorders/processingorder-metadata-states-batch.yaml',
  ),
  'createProcessingOrderPosition' => 
  array (
    'operationId' => 'createProcessingOrderPosition',
    'method' => 'POST',
    'tag' => 'ProcessingOrders',
    'path' => 'entity/processingorder/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingOrderPosition',
    'responseSchema' => 'ProcessingOrderPosition',
    'summary' => 'Обновить позицию ProcessingOrder',
    'source' => 'paths/documents/processingorders/processingorder-positions.yaml',
  ),
  'createProcessingOrderPositions' => 
  array (
    'operationId' => 'createProcessingOrderPositions',
    'method' => 'POST',
    'tag' => 'ProcessingOrders',
    'path' => 'entity/processingorder/{id}/positions/batch',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingOrderPosition',
    'responseSchema' => NULL,
    'summary' => 'Массовое изменение позиций Заказа на производство',
    'source' => 'paths/documents/processingorders/processingorder-positions-batch.yaml',
  ),
  'createProcessingPlan' => 
  array (
    'operationId' => 'createProcessingPlan',
    'method' => 'POST',
    'tag' => 'ProcessingPlans',
    'path' => 'entity/processingplan',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingPlan',
    'responseSchema' => 'ProcessingPlan',
    'summary' => 'Создать Техкарту',
    'source' => 'paths/dictionaries/processingplans/processingplans.yaml',
  ),
  'createProcessingPlanBatch' => 
  array (
    'operationId' => 'createProcessingPlanBatch',
    'method' => 'POST',
    'tag' => 'ProcessingPlans',
    'path' => 'entity/processingplan/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingPlan',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Создать или изменить Техкарты',
    'source' => 'paths/dictionaries/processingplans/processingplans-batch.yaml',
  ),
  'createProcessingPlanFolder' => 
  array (
    'operationId' => 'createProcessingPlanFolder',
    'method' => 'POST',
    'tag' => 'ProcessingPlanFolders',
    'path' => 'entity/processingplanfolder',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingPlanFolder',
    'responseSchema' => 'ProcessingPlanFolder',
    'summary' => 'Создать группу техкарт',
    'source' => 'paths/dictionaries/processingPlanFolders/processingplanfolders.yaml',
  ),
  'createProcessingPlanFoldersBatch' => 
  array (
    'operationId' => 'createProcessingPlanFoldersBatch',
    'method' => 'POST',
    'tag' => 'ProcessingPlanFolders',
    'path' => 'entity/processingplanfolder/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingPlanFolder',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление групп техкарт',
    'source' => 'paths/dictionaries/processingPlanFolders/processingplanfolders-batch.yaml',
  ),
  'createProcessingPlanMaterials' => 
  array (
    'operationId' => 'createProcessingPlanMaterials',
    'method' => 'POST',
    'tag' => 'ProcessingPlans',
    'path' => 'entity/processingplan/{id}/materials',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingPlanMaterial',
    'responseSchema' => 'ProcessingPlanMaterial',
    'summary' => 'Создать материал Техкарты',
    'source' => 'paths/dictionaries/processingplans/processingplan-materials.yaml',
  ),
  'createProcessingPlanMetadataAttribute' => 
  array (
    'operationId' => 'createProcessingPlanMetadataAttribute',
    'method' => 'POST',
    'tag' => 'ProcessingPlans',
    'path' => 'entity/processingplan/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать Доп. поле ProcessingPlan',
    'source' => 'paths/dictionaries/processingplans/processingplan-metadata-attribute.yaml',
  ),
  'createProcessingPlanProducts' => 
  array (
    'operationId' => 'createProcessingPlanProducts',
    'method' => 'POST',
    'tag' => 'ProcessingPlans',
    'path' => 'entity/processingplan/{id}/products',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingPlanProduct',
    'responseSchema' => 'ProcessingPlanProduct',
    'summary' => 'Создать продукт Техкарты',
    'source' => 'paths/dictionaries/processingplans/processingplan-products.yaml',
  ),
  'createProcessingProcess' => 
  array (
    'operationId' => 'createProcessingProcess',
    'method' => 'POST',
    'tag' => 'ProcessingProcesses',
    'path' => 'entity/processingprocess',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingProcess',
    'responseSchema' => 'ProcessingProcess',
    'summary' => 'Создать Техпроцесс',
    'source' => 'paths/dictionaries/processingprocesses/processingprocesses.yaml',
  ),
  'createProcessingProcessPosition' => 
  array (
    'operationId' => 'createProcessingProcessPosition',
    'method' => 'POST',
    'tag' => 'ProcessingProcesses',
    'path' => 'entity/processingprocess/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingProcessPosition',
    'responseSchema' => 'ProcessingProcessPosition',
    'summary' => 'Создать и обновить позицию Техпроцесса',
    'source' => 'paths/dictionaries/processingprocesses/processingprocess-positions.yaml',
  ),
  'createProcessingProcessPositions' => 
  array (
    'operationId' => 'createProcessingProcessPositions',
    'method' => 'POST',
    'tag' => 'ProcessingProcesses',
    'path' => 'entity/processingprocess/{id}/positions/batch',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingProcessPosition',
    'responseSchema' => NULL,
    'summary' => 'Массовое создание и обновление позиций Техпроцесса',
    'source' => 'paths/dictionaries/processingprocesses/processingprocess-positions-batch.yaml',
  ),
  'createProcessingProcessesBatch' => 
  array (
    'operationId' => 'createProcessingProcessesBatch',
    'method' => 'POST',
    'tag' => 'ProcessingProcesses',
    'path' => 'entity/processingprocess/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingProcess',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Создать или изменить Техпроцессы',
    'source' => 'paths/dictionaries/processingprocesses/processingprocesses-batch.yaml',
  ),
  'createProcessingProducts' => 
  array (
    'operationId' => 'createProcessingProducts',
    'method' => 'POST',
    'tag' => 'Processings',
    'path' => 'entity/processing/{id}/products',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingProduct',
    'responseSchema' => 'ProcessingProduct',
    'summary' => 'Создать продукты Processing',
    'source' => 'paths/documents/processings/processing-products.yaml',
  ),
  'createProcessingStage' => 
  array (
    'operationId' => 'createProcessingStage',
    'method' => 'POST',
    'tag' => 'ProcessingStages',
    'path' => 'entity/processingstage',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingStage',
    'responseSchema' => 'ProcessingStage',
    'summary' => 'Создать Этап производства',
    'source' => 'paths/dictionaries/processingstages/processingstages.yaml',
  ),
  'createProcessingStagesBatch' => 
  array (
    'operationId' => 'createProcessingStagesBatch',
    'method' => 'POST',
    'tag' => 'ProcessingStages',
    'path' => 'entity/processingstage/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingStage',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Создать или изменить Этапы производства',
    'source' => 'paths/dictionaries/processingstages/processingstages-batch.yaml',
  ),
  'createProduct' => 
  array (
    'operationId' => 'createProduct',
    'method' => 'POST',
    'tag' => 'Products',
    'path' => 'entity/product',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Product',
    'responseSchema' => 'Product',
    'summary' => 'Создать товар',
    'source' => 'paths/dictionaries/products/products.yaml',
  ),
  'createProductFolder' => 
  array (
    'operationId' => 'createProductFolder',
    'method' => 'POST',
    'tag' => 'ProductFolders',
    'path' => 'entity/productfolder',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ProductFolder',
    'responseSchema' => 'ProductFolder',
    'summary' => 'Создать группу товаров',
    'source' => 'paths/dictionaries/productFolders/productFolders.yaml',
  ),
  'createProductFoldersBatch' => 
  array (
    'operationId' => 'createProductFoldersBatch',
    'method' => 'POST',
    'tag' => 'ProductFolders',
    'path' => 'entity/productfolder/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ProductFolder',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Создать или изменить группы товаров',
    'source' => 'paths/dictionaries/productFolders/productFolders-batch.yaml',
  ),
  'createProductStoreBalance' => 
  array (
    'operationId' => 'createProductStoreBalance',
    'method' => 'POST',
    'tag' => 'Products',
    'path' => 'entity/product/{id}/storebalances',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'StoreBalance',
    'responseSchema' => 'StoreBalance',
    'summary' => 'Создать НСО товара для склада',
    'source' => 'paths/dictionaries/products/product-storebalances.yaml',
  ),
  'createProductionTaskMetadataAttribute' => 
  array (
    'operationId' => 'createProductionTaskMetadataAttribute',
    'method' => 'POST',
    'tag' => 'ProductionTasks',
    'path' => 'entity/productiontask/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать Доп. поле Производственных задач',
    'source' => 'paths/documents/productiontasks/productiontask-metadata-attribute.yaml',
  ),
  'createProductsBatch' => 
  array (
    'operationId' => 'createProductsBatch',
    'method' => 'POST',
    'tag' => 'Products',
    'path' => 'entity/product/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Product',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Создать или изменить товары',
    'source' => 'paths/dictionaries/products/products-batch.yaml',
  ),
  'createProject' => 
  array (
    'operationId' => 'createProject',
    'method' => 'POST',
    'tag' => 'Projects',
    'path' => 'entity/project',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Project',
    'responseSchema' => 'Project',
    'summary' => 'Создать проект',
    'source' => 'paths/dictionaries/projects/projects.yaml',
  ),
  'createProjectMetadataAttribute' => 
  array (
    'operationId' => 'createProjectMetadataAttribute',
    'method' => 'POST',
    'tag' => 'Projects',
    'path' => 'entity/project/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать доп. поле проекта',
    'source' => 'paths/dictionaries/projects/project-metadata-attribute.yaml',
  ),
  'createProjectsBatch' => 
  array (
    'operationId' => 'createProjectsBatch',
    'method' => 'POST',
    'tag' => 'Projects',
    'path' => 'entity/project/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Project',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Создать или изменить проекты',
    'source' => 'paths/dictionaries/projects/projects-batch.yaml',
  ),
  'createPurchaseOrder' => 
  array (
    'operationId' => 'createPurchaseOrder',
    'method' => 'POST',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'PurchaseOrder',
    'responseSchema' => 'PurchaseOrder',
    'summary' => 'Создать PurchaseOrder',
    'source' => 'paths/documents/purchaseorders/purchaseorders.yaml',
  ),
  'createPurchaseOrderBatch' => 
  array (
    'operationId' => 'createPurchaseOrderBatch',
    'method' => 'POST',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'PurchaseOrder',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление PurchaseOrder',
    'source' => 'paths/documents/purchaseorders/purchaseorders-batch.yaml',
  ),
  'createPurchaseOrderMetadataAttribute' => 
  array (
    'operationId' => 'createPurchaseOrderMetadataAttribute',
    'method' => 'POST',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать Доп. поле PurchaseOrder',
    'source' => 'paths/documents/purchaseorders/purchaseorder-metadata-attribute.yaml',
  ),
  'createPurchaseOrderMetadataState' => 
  array (
    'operationId' => 'createPurchaseOrderMetadataState',
    'method' => 'POST',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder/metadata/states',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Создать статус PurchaseOrder',
    'source' => 'paths/documents/purchaseorders/purchaseorder-metadata-states.yaml',
  ),
  'createPurchaseOrderMetadataStatesBatch' => 
  array (
    'operationId' => 'createPurchaseOrderMetadataStatesBatch',
    'method' => 'POST',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder/metadata/states/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'StateRowResult',
    'summary' => 'Массовое создание и обновление статусов PurchaseOrder',
    'source' => 'paths/documents/purchaseorders/purchaseorder-metadata-states-batch.yaml',
  ),
  'createPurchaseOrderNote' => 
  array (
    'operationId' => 'createPurchaseOrderNote',
    'method' => 'POST',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder/{id}/notes',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'EventNote',
    'responseSchema' => 'EventNote',
    'summary' => 'Добавить Событие Заказа поставщику',
    'source' => 'paths/documents/purchaseorders/purchaseorder-notes.yaml',
  ),
  'createPurchaseOrderPosition' => 
  array (
    'operationId' => 'createPurchaseOrderPosition',
    'method' => 'POST',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'PurchaseOrderPosition',
    'responseSchema' => 'PurchaseOrderPosition',
    'summary' => 'Создать и обновить позицию Заказа поставщику',
    'source' => 'paths/documents/purchaseorders/purchaseorder-positions.yaml',
  ),
  'createPurchaseOrderPositions' => 
  array (
    'operationId' => 'createPurchaseOrderPositions',
    'method' => 'POST',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder/{id}/positions/batch',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'PurchaseOrderPosition',
    'responseSchema' => NULL,
    'summary' => 'Массовое создание и обновление позиций Заказа поставщику',
    'source' => 'paths/documents/purchaseorders/purchaseorder-positions-batch.yaml',
  ),
  'createPurchaseReturn' => 
  array (
    'operationId' => 'createPurchaseReturn',
    'method' => 'POST',
    'tag' => 'PurchaseReturns',
    'path' => 'entity/purchasereturn',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'PurchaseReturn',
    'responseSchema' => 'PurchaseReturn',
    'summary' => 'Создать Возврат поставщику',
    'source' => 'paths/documents/purchasereturns/purchasereturns.yaml',
  ),
  'createPurchaseReturnBatch' => 
  array (
    'operationId' => 'createPurchaseReturnBatch',
    'method' => 'POST',
    'tag' => 'PurchaseReturns',
    'path' => 'entity/purchasereturn/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'PurchaseReturn',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление Возвратов поставщикам',
    'source' => 'paths/documents/purchasereturns/purchasereturns-batch.yaml',
  ),
  'createPurchaseReturnMetadataAttribute' => 
  array (
    'operationId' => 'createPurchaseReturnMetadataAttribute',
    'method' => 'POST',
    'tag' => 'PurchaseReturns',
    'path' => 'entity/purchasereturn/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать доп. поле Возврата поставщику',
    'source' => 'paths/documents/purchasereturns/purchasereturn-metadata-attribute.yaml',
  ),
  'createPurchaseReturnMetadataState' => 
  array (
    'operationId' => 'createPurchaseReturnMetadataState',
    'method' => 'POST',
    'tag' => 'PurchaseReturns',
    'path' => 'entity/purchasereturn/metadata/states',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Создать статус Возврата поставщику',
    'source' => 'paths/documents/purchasereturns/purchasereturn-metadata-states.yaml',
  ),
  'createPurchaseReturnMetadataStatesBatch' => 
  array (
    'operationId' => 'createPurchaseReturnMetadataStatesBatch',
    'method' => 'POST',
    'tag' => 'PurchaseReturns',
    'path' => 'entity/purchasereturn/metadata/states/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'StateRowResult',
    'summary' => 'Массовое создание и обновление статусов Возврата поставщику',
    'source' => 'paths/documents/purchasereturns/purchasereturn-metadata-states-batch.yaml',
  ),
  'createPurchaseReturnPosition' => 
  array (
    'operationId' => 'createPurchaseReturnPosition',
    'method' => 'POST',
    'tag' => 'PurchaseReturns',
    'path' => 'entity/purchasereturn/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'PurchaseReturnPosition',
    'responseSchema' => 'PurchaseReturnPosition',
    'summary' => 'Создать и обновить позицию Возврата поставщику',
    'source' => 'paths/documents/purchasereturns/purchasereturn-positions.yaml',
  ),
  'createPurchaseReturnPositions' => 
  array (
    'operationId' => 'createPurchaseReturnPositions',
    'method' => 'POST',
    'tag' => 'PurchaseReturns',
    'path' => 'entity/purchasereturn/{id}/positions/batch',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'PurchaseReturnPosition',
    'responseSchema' => NULL,
    'summary' => 'Массовое создание и обновление позиций Возврата поставщику',
    'source' => 'paths/documents/purchasereturns/purchasereturn-positions-batch.yaml',
  ),
  'createRetailDemand' => 
  array (
    'operationId' => 'createRetailDemand',
    'method' => 'POST',
    'tag' => 'RetailDemands',
    'path' => 'entity/retaildemand',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailDemand',
    'responseSchema' => 'RetailDemand',
    'summary' => 'Создать Розничную продажу',
    'source' => 'paths/documents/retaildemands/retaildemands.yaml',
  ),
  'createRetailDemandBatch' => 
  array (
    'operationId' => 'createRetailDemandBatch',
    'method' => 'POST',
    'tag' => 'RetailDemands',
    'path' => 'entity/retaildemand/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailDemand',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление Розничных продаж',
    'source' => 'paths/documents/retaildemands/retaildemands-batch.yaml',
  ),
  'createRetailDemandMetadataAttribute' => 
  array (
    'operationId' => 'createRetailDemandMetadataAttribute',
    'method' => 'POST',
    'tag' => 'RetailDemands',
    'path' => 'entity/retaildemand/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать доп. поле Розничной продажи',
    'source' => 'paths/documents/retaildemands/retaildemand-metadata-attribute.yaml',
  ),
  'createRetailDemandMetadataState' => 
  array (
    'operationId' => 'createRetailDemandMetadataState',
    'method' => 'POST',
    'tag' => 'RetailDemands',
    'path' => 'entity/retaildemand/metadata/states',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Создать статус Розничной продажи',
    'source' => 'paths/documents/retaildemands/retaildemand-metadata-states.yaml',
  ),
  'createRetailDemandPosition' => 
  array (
    'operationId' => 'createRetailDemandPosition',
    'method' => 'POST',
    'tag' => 'RetailDemands',
    'path' => 'entity/retaildemand/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailDemandPosition',
    'responseSchema' => 'RetailDemandPosition',
    'summary' => 'Создать и обновить позицию Розничной продажи',
    'source' => 'paths/documents/retaildemands/retaildemand-positions.yaml',
  ),
  'createRetailDemandPositions' => 
  array (
    'operationId' => 'createRetailDemandPositions',
    'method' => 'POST',
    'tag' => 'RetailDemands',
    'path' => 'entity/retaildemand/{id}/positions/batch',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailDemandPosition',
    'responseSchema' => NULL,
    'summary' => 'Массовое создание и обновление позиций Розничной продажи',
    'source' => 'paths/documents/retaildemands/retaildemand-positions-batch.yaml',
  ),
  'createRetailDrawerCashIn' => 
  array (
    'operationId' => 'createRetailDrawerCashIn',
    'method' => 'POST',
    'tag' => 'RetailDrawerCashIns',
    'path' => 'entity/retaildrawercashin',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailDrawerCashIn',
    'responseSchema' => 'RetailDrawerCashIn',
    'summary' => 'Создать Внесение денег',
    'source' => 'paths/documents/retaildrawercashins/retaildrawercashins.yaml',
  ),
  'createRetailDrawerCashInBatch' => 
  array (
    'operationId' => 'createRetailDrawerCashInBatch',
    'method' => 'POST',
    'tag' => 'RetailDrawerCashIns',
    'path' => 'entity/retaildrawercashin/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailDrawerCashIn',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление Внесений денег',
    'source' => 'paths/documents/retaildrawercashins/retaildrawercashins-batch.yaml',
  ),
  'createRetailDrawerCashInMetadataAttribute' => 
  array (
    'operationId' => 'createRetailDrawerCashInMetadataAttribute',
    'method' => 'POST',
    'tag' => 'RetailDrawerCashIns',
    'path' => 'entity/retaildrawercashin/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать доп. поле Внесений денег',
    'source' => 'paths/documents/retaildrawercashins/retaildrawercashin-metadata-attribute.yaml',
  ),
  'createRetailDrawerCashInMetadataState' => 
  array (
    'operationId' => 'createRetailDrawerCashInMetadataState',
    'method' => 'POST',
    'tag' => 'RetailDrawerCashIns',
    'path' => 'entity/retaildrawercashin/metadata/states',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Создать статус Внесений денег',
    'source' => 'paths/documents/retaildrawercashins/retaildrawercashin-metadata-states.yaml',
  ),
  'createRetailDrawerCashInMetadataStatesBatch' => 
  array (
    'operationId' => 'createRetailDrawerCashInMetadataStatesBatch',
    'method' => 'POST',
    'tag' => 'RetailDrawerCashIns',
    'path' => 'entity/retaildrawercashin/metadata/states/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'StateRowResult',
    'summary' => 'Массовое создание и обновление статусов Внесений денег',
    'source' => 'paths/documents/retaildrawercashins/retaildrawercashin-metadata-states-batch.yaml',
  ),
  'createRetailDrawerCashOut' => 
  array (
    'operationId' => 'createRetailDrawerCashOut',
    'method' => 'POST',
    'tag' => 'RetailDrawerCashOuts',
    'path' => 'entity/retaildrawercashout',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailDrawerCashOut',
    'responseSchema' => 'RetailDrawerCashOut',
    'summary' => 'Создать Выплату денег',
    'source' => 'paths/documents/retaildrawercashouts/retaildrawercashouts.yaml',
  ),
  'createRetailDrawerCashOutBatch' => 
  array (
    'operationId' => 'createRetailDrawerCashOutBatch',
    'method' => 'POST',
    'tag' => 'RetailDrawerCashOuts',
    'path' => 'entity/retaildrawercashout/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailDrawerCashOut',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление Выплат денег',
    'source' => 'paths/documents/retaildrawercashouts/retaildrawercashouts-batch.yaml',
  ),
  'createRetailDrawerCashOutMetadataAttribute' => 
  array (
    'operationId' => 'createRetailDrawerCashOutMetadataAttribute',
    'method' => 'POST',
    'tag' => 'RetailDrawerCashOuts',
    'path' => 'entity/retaildrawercashout/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать доп. поле Выплат денег',
    'source' => 'paths/documents/retaildrawercashouts/retaildrawercashout-metadata-attribute.yaml',
  ),
  'createRetailDrawerCashOutMetadataState' => 
  array (
    'operationId' => 'createRetailDrawerCashOutMetadataState',
    'method' => 'POST',
    'tag' => 'RetailDrawerCashOuts',
    'path' => 'entity/retaildrawercashout/metadata/states',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Создать статус Выплат денег',
    'source' => 'paths/documents/retaildrawercashouts/retaildrawercashout-metadata-states.yaml',
  ),
  'createRetailDrawerCashOutMetadataStatesBatch' => 
  array (
    'operationId' => 'createRetailDrawerCashOutMetadataStatesBatch',
    'method' => 'POST',
    'tag' => 'RetailDrawerCashOuts',
    'path' => 'entity/retaildrawercashout/metadata/states/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'StateRowResult',
    'summary' => 'Массовое создание и обновление статусов Выплат денег',
    'source' => 'paths/documents/retaildrawercashouts/retaildrawercashout-metadata-states-batch.yaml',
  ),
  'createRetailSalesReturn' => 
  array (
    'operationId' => 'createRetailSalesReturn',
    'method' => 'POST',
    'tag' => 'RetailSalesReturns',
    'path' => 'entity/retailsalesreturn',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailSalesReturn',
    'responseSchema' => 'RetailSalesReturn',
    'summary' => 'Создать Розничный возврат',
    'source' => 'paths/documents/retailsalesreturns/retailsalesreturns.yaml',
  ),
  'createRetailSalesReturnMetadataAttribute' => 
  array (
    'operationId' => 'createRetailSalesReturnMetadataAttribute',
    'method' => 'POST',
    'tag' => 'RetailSalesReturns',
    'path' => 'entity/retailsalesreturn/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать доп. поле Розничного возврата',
    'source' => 'paths/documents/retailsalesreturns/retailsalesreturn-metadata-attribute.yaml',
  ),
  'createRetailSalesReturnPosition' => 
  array (
    'operationId' => 'createRetailSalesReturnPosition',
    'method' => 'POST',
    'tag' => 'RetailSalesReturns',
    'path' => 'entity/retailsalesreturn/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailSalesReturnPosition',
    'responseSchema' => 'RetailSalesReturnPosition',
    'summary' => 'Создать и обновить позицию Розничного возврата',
    'source' => 'paths/documents/retailsalesreturns/retailsalesreturn-positions.yaml',
  ),
  'createRetailSalesReturnPositions' => 
  array (
    'operationId' => 'createRetailSalesReturnPositions',
    'method' => 'POST',
    'tag' => 'RetailSalesReturns',
    'path' => 'entity/retailsalesreturn/{id}/positions/batch',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailSalesReturnPosition',
    'responseSchema' => NULL,
    'summary' => 'Массовое создание и обновление позиций Розничного возврата',
    'source' => 'paths/documents/retailsalesreturns/retailsalesreturn-positions-batch.yaml',
  ),
  'createRetailSalesReturnsBatch' => 
  array (
    'operationId' => 'createRetailSalesReturnsBatch',
    'method' => 'POST',
    'tag' => 'RetailSalesReturns',
    'path' => 'entity/retailsalesreturn/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailSalesReturn',
    'responseSchema' => NULL,
    'summary' => 'Создать или изменить Розничные возвраты',
    'source' => 'paths/documents/retailsalesreturns/retailsalesreturns-batch.yaml',
  ),
  'createRetailShift' => 
  array (
    'operationId' => 'createRetailShift',
    'method' => 'POST',
    'tag' => 'RetailShifts',
    'path' => 'entity/retailshift',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailShift',
    'responseSchema' => 'RetailShift',
    'summary' => 'Создать Розничную смену',
    'source' => 'paths/documents/retailshifts/retailshifts.yaml',
  ),
  'createRetailShiftBatch' => 
  array (
    'operationId' => 'createRetailShiftBatch',
    'method' => 'POST',
    'tag' => 'RetailShifts',
    'path' => 'entity/retailshift/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailShift',
    'responseSchema' => NULL,
    'summary' => 'Массовое создание и обновление Розничных смен',
    'source' => 'paths/documents/retailshifts/retailshifts-batch.yaml',
  ),
  'createRetailShiftMetadataAttribute' => 
  array (
    'operationId' => 'createRetailShiftMetadataAttribute',
    'method' => 'POST',
    'tag' => 'RetailShifts',
    'path' => 'entity/retailshift/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать доп. поле Розничной смены',
    'source' => 'paths/documents/retailshifts/retailshift-metadata-attribute.yaml',
  ),
  'createRetailStore' => 
  array (
    'operationId' => 'createRetailStore',
    'method' => 'POST',
    'tag' => 'RetailStores',
    'path' => 'entity/retailstore',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailStore',
    'responseSchema' => 'RetailStore',
    'summary' => 'Создать точку продаж',
    'source' => 'paths/dictionaries/retailstores/retailstores.yaml',
  ),
  'createRetailStoresBatch' => 
  array (
    'operationId' => 'createRetailStoresBatch',
    'method' => 'POST',
    'tag' => 'RetailStores',
    'path' => 'entity/retailstore/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailStore',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление точек продаж',
    'source' => 'paths/dictionaries/retailstores/retailstores-batch.yaml',
  ),
  'createSalesChannel' => 
  array (
    'operationId' => 'createSalesChannel',
    'method' => 'POST',
    'tag' => 'SalesChannels',
    'path' => 'entity/saleschannel',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'SalesChannel',
    'responseSchema' => 'SalesChannel',
    'summary' => 'Создать Канал продаж',
    'source' => 'paths/dictionaries/saleschannels/saleschannels.yaml',
  ),
  'createSalesChannelsBatch' => 
  array (
    'operationId' => 'createSalesChannelsBatch',
    'method' => 'POST',
    'tag' => 'SalesChannels',
    'path' => 'entity/saleschannel/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'SalesChannel',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Создать или изменить Каналы продаж',
    'source' => 'paths/dictionaries/saleschannels/saleschannels-batch.yaml',
  ),
  'createSalesReturn' => 
  array (
    'operationId' => 'createSalesReturn',
    'method' => 'POST',
    'tag' => 'SalesReturns',
    'path' => 'entity/salesreturn',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'SalesReturn',
    'responseSchema' => 'SalesReturn',
    'summary' => 'Создать Возврат покупателя',
    'source' => 'paths/documents/salesreturns/salesreturns.yaml',
  ),
  'createSalesReturnBatch' => 
  array (
    'operationId' => 'createSalesReturnBatch',
    'method' => 'POST',
    'tag' => 'SalesReturns',
    'path' => 'entity/salesreturn/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'SalesReturn',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление Возвратов покупателей',
    'source' => 'paths/documents/salesreturns/salesreturns-batch.yaml',
  ),
  'createSalesReturnMetadataAttribute' => 
  array (
    'operationId' => 'createSalesReturnMetadataAttribute',
    'method' => 'POST',
    'tag' => 'SalesReturns',
    'path' => 'entity/salesreturn/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать доп. поле Возврата покупателя',
    'source' => 'paths/documents/salesreturns/salesreturn-metadata-attribute.yaml',
  ),
  'createSalesReturnPosition' => 
  array (
    'operationId' => 'createSalesReturnPosition',
    'method' => 'POST',
    'tag' => 'SalesReturns',
    'path' => 'entity/salesreturn/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'SalesReturnPosition',
    'responseSchema' => 'SalesReturnPosition',
    'summary' => 'Создать и обновить позицию Возврата покупателя',
    'source' => 'paths/documents/salesreturns/salesreturn-positions.yaml',
  ),
  'createSalesReturnPositions' => 
  array (
    'operationId' => 'createSalesReturnPositions',
    'method' => 'POST',
    'tag' => 'SalesReturns',
    'path' => 'entity/salesreturn/{id}/positions/batch',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'SalesReturnPosition',
    'responseSchema' => NULL,
    'summary' => 'Массовое создание и обновление позиций Возврата покупателя',
    'source' => 'paths/documents/salesreturns/salesreturn-positions-batch.yaml',
  ),
  'createService' => 
  array (
    'operationId' => 'createService',
    'method' => 'POST',
    'tag' => 'Services',
    'path' => 'entity/service',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Service',
    'responseSchema' => 'Service',
    'summary' => 'Создать услугу',
    'source' => 'paths/dictionaries/services/services.yaml',
  ),
  'createServicesBatch' => 
  array (
    'operationId' => 'createServicesBatch',
    'method' => 'POST',
    'tag' => 'Services',
    'path' => 'entity/service/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Service',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Создать или изменить услуги',
    'source' => 'paths/dictionaries/services/services-batch.yaml',
  ),
  'createSpecialPriceDiscount' => 
  array (
    'operationId' => 'createSpecialPriceDiscount',
    'method' => 'POST',
    'tag' => 'Discounts',
    'path' => 'entity/specialpricediscount',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'SpecialPriceDiscount',
    'responseSchema' => 'SpecialPriceDiscount',
    'summary' => 'Создать специальную цену (specialpricediscount)',
    'source' => 'paths/dictionaries/discounts/specialpricediscounts.yaml',
  ),
  'createStore' => 
  array (
    'operationId' => 'createStore',
    'method' => 'POST',
    'tag' => 'Stores',
    'path' => 'entity/store',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Store',
    'responseSchema' => 'Store',
    'summary' => 'Создать Склад',
    'source' => 'paths/dictionaries/stores/stores.yaml',
  ),
  'createStoreMetadataAttribute' => 
  array (
    'operationId' => 'createStoreMetadataAttribute',
    'method' => 'POST',
    'tag' => 'Stores',
    'path' => 'entity/store/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать Доп. поле Store',
    'source' => 'paths/dictionaries/stores/store-metadata-attribute.yaml',
  ),
  'createStoreSlots' => 
  array (
    'operationId' => 'createStoreSlots',
    'method' => 'POST',
    'tag' => 'Stores',
    'path' => 'entity/store/{storeId}/slots',
    'pathParameters' => 
    array (
      0 => 'storeId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'StoreSlot',
    'responseSchema' => 'StoreSlot',
    'summary' => 'Создать ячейку склада',
    'source' => 'paths/dictionaries/stores/store-slots.yaml',
  ),
  'createStoreZones' => 
  array (
    'operationId' => 'createStoreZones',
    'method' => 'POST',
    'tag' => 'Stores',
    'path' => 'entity/store/{storeId}/zones',
    'pathParameters' => 
    array (
      0 => 'storeId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'StoreZone',
    'responseSchema' => 'StoreZone',
    'summary' => 'Создать зону склада',
    'source' => 'paths/dictionaries/stores/store-zones.yaml',
  ),
  'createStoresBatch' => 
  array (
    'operationId' => 'createStoresBatch',
    'method' => 'POST',
    'tag' => 'Stores',
    'path' => 'entity/store/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Store',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление Складов',
    'source' => 'paths/dictionaries/stores/stores-batch.yaml',
  ),
  'createSupply' => 
  array (
    'operationId' => 'createSupply',
    'method' => 'POST',
    'tag' => 'Supplies',
    'path' => 'entity/supply',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Supply',
    'responseSchema' => 'Supply',
    'summary' => 'Создать Приемку',
    'source' => 'paths/documents/supplies/supplies.yaml',
  ),
  'createSupplyBatch' => 
  array (
    'operationId' => 'createSupplyBatch',
    'method' => 'POST',
    'tag' => 'Supplies',
    'path' => 'entity/supply/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Supply',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление Приемок',
    'source' => 'paths/documents/supplies/supplies-batch.yaml',
  ),
  'createSupplyMetadataAttribute' => 
  array (
    'operationId' => 'createSupplyMetadataAttribute',
    'method' => 'POST',
    'tag' => 'Supplies',
    'path' => 'entity/supply/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Создать доп. поле Приемки',
    'source' => 'paths/documents/supplies/supply-metadata-attribute.yaml',
  ),
  'createSupplyMetadataState' => 
  array (
    'operationId' => 'createSupplyMetadataState',
    'method' => 'POST',
    'tag' => 'Supplies',
    'path' => 'entity/supply/metadata/states',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Создать статус Приемки',
    'source' => 'paths/documents/supplies/supply-metadata-states.yaml',
  ),
  'createSupplyMetadataStatesBatch' => 
  array (
    'operationId' => 'createSupplyMetadataStatesBatch',
    'method' => 'POST',
    'tag' => 'Supplies',
    'path' => 'entity/supply/metadata/states/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'StateRowResult',
    'summary' => 'Массовое создание и обновление статусов Приемки',
    'source' => 'paths/documents/supplies/supply-metadata-states-batch.yaml',
  ),
  'createSupplyPosition' => 
  array (
    'operationId' => 'createSupplyPosition',
    'method' => 'POST',
    'tag' => 'Supplies',
    'path' => 'entity/supply/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'SupplyPosition',
    'responseSchema' => 'SupplyPosition',
    'summary' => 'Создать и обновить позицию Приемки',
    'source' => 'paths/documents/supplies/supply-positions.yaml',
  ),
  'createSupplyPositions' => 
  array (
    'operationId' => 'createSupplyPositions',
    'method' => 'POST',
    'tag' => 'Supplies',
    'path' => 'entity/supply/{id}/positions/batch',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'SupplyPosition',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление позиций Приемки',
    'source' => 'paths/documents/supplies/supply-positions-batch.yaml',
  ),
  'createTask' => 
  array (
    'operationId' => 'createTask',
    'method' => 'POST',
    'tag' => 'Tasks',
    'path' => 'entity/task',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Task',
    'responseSchema' => 'Task',
    'summary' => 'Создать задачу',
    'source' => 'paths/dictionaries/tasks/tasks.yaml',
  ),
  'createTaskMetadataStates' => 
  array (
    'operationId' => 'createTaskMetadataStates',
    'method' => 'POST',
    'tag' => 'Tasks',
    'path' => 'entity/task/metadata/states',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Создать или изменить типы задач',
    'source' => 'paths/dictionaries/tasks/task-metadata-states.yaml',
  ),
  'createTaskMetadataStatesBatch' => 
  array (
    'operationId' => 'createTaskMetadataStatesBatch',
    'method' => 'POST',
    'tag' => 'Tasks',
    'path' => 'entity/task/metadata/states/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'StateRowResult',
    'summary' => 'Массовое создание и обновление типов задач',
    'source' => 'paths/dictionaries/tasks/task-metadata-states-batch.yaml',
  ),
  'createTaskNote' => 
  array (
    'operationId' => 'createTaskNote',
    'method' => 'POST',
    'tag' => 'Tasks',
    'path' => 'entity/task/{id}/notes',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'TaskNote',
    'responseSchema' => 'TaskNote',
    'summary' => 'Создать комментарий Задачи',
    'source' => 'paths/dictionaries/tasks/task-notes.yaml',
  ),
  'createTaskNotesBatch' => 
  array (
    'operationId' => 'createTaskNotesBatch',
    'method' => 'POST',
    'tag' => 'Tasks',
    'path' => 'entity/task/{id}/notes/batch',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'TaskNote',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Создать комментарии Задачи',
    'source' => 'paths/dictionaries/tasks/task-notes-batch.yaml',
  ),
  'createTasksBatch' => 
  array (
    'operationId' => 'createTasksBatch',
    'method' => 'POST',
    'tag' => 'Tasks',
    'path' => 'entity/task/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Task',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Создать или изменить задачи',
    'source' => 'paths/dictionaries/tasks/tasks-batch.yaml',
  ),
  'createTaxRate' => 
  array (
    'operationId' => 'createTaxRate',
    'method' => 'POST',
    'tag' => 'TaxRates',
    'path' => 'entity/taxrate',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'TaxRate',
    'responseSchema' => 'TaxRate',
    'summary' => 'Создать ставку НДС',
    'source' => 'paths/dictionaries/taxrates/taxrates.yaml',
  ),
  'createTaxRatesBatch' => 
  array (
    'operationId' => 'createTaxRatesBatch',
    'method' => 'POST',
    'tag' => 'TaxRates',
    'path' => 'entity/taxrate/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'TaxRate',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Создать или изменить ставки НДС',
    'source' => 'paths/dictionaries/taxrates/taxrates-batch.yaml',
  ),
  'createUom' => 
  array (
    'operationId' => 'createUom',
    'method' => 'POST',
    'tag' => 'Uoms',
    'path' => 'entity/uom',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Uom',
    'responseSchema' => 'Uom',
    'summary' => 'Создать единицу измерения',
    'source' => 'paths/dictionaries/uoms/uoms.yaml',
  ),
  'createUomsBatch' => 
  array (
    'operationId' => 'createUomsBatch',
    'method' => 'POST',
    'tag' => 'Uoms',
    'path' => 'entity/uom/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Uom',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Создать или изменить единицу измерения',
    'source' => 'paths/dictionaries/uoms/uoms-batch.yaml',
  ),
  'createVariant' => 
  array (
    'operationId' => 'createVariant',
    'method' => 'POST',
    'tag' => 'Variants',
    'path' => 'entity/variant',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Variant',
    'responseSchema' => 'Variant',
    'summary' => 'Создать Модификацию',
    'source' => 'paths/dictionaries/variants/variants.yaml',
  ),
  'createVariantCharacteristic' => 
  array (
    'operationId' => 'createVariantCharacteristic',
    'method' => 'POST',
    'tag' => 'VariantCharacteristics',
    'path' => 'entity/variant/metadata/characteristics',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'VariantCharacteristic',
    'responseSchema' => 'VariantCharacteristic',
    'summary' => 'Создать Характеристику модификаций',
    'source' => 'paths/dictionaries/variants/variantcharacteristics.yaml',
  ),
  'createVariantsBatch' => 
  array (
    'operationId' => 'createVariantsBatch',
    'method' => 'POST',
    'tag' => 'Variants',
    'path' => 'entity/variant/batch',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Variant',
    'responseSchema' => 'BatchResponseEntity',
    'summary' => 'Массовое создание и обновление Модификаций',
    'source' => 'paths/dictionaries/variants/variants-batch.yaml',
  ),
  'createWebhook' => 
  array (
    'operationId' => 'createWebhook',
    'method' => 'POST',
    'tag' => 'Webhooks',
    'path' => 'entity/webhook',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Webhook',
    'responseSchema' => 'Webhook',
    'summary' => 'Создать вебхук',
    'source' => 'paths/dictionaries/webhooks/webhooks.yaml',
  ),
  'createWebhookStock' => 
  array (
    'operationId' => 'createWebhookStock',
    'method' => 'POST',
    'tag' => 'WebhookStocks',
    'path' => 'entity/webhookstock',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'WebhookStock',
    'responseSchema' => 'WebhookStock',
    'summary' => 'Создать вебхук на изменение остатков',
    'source' => 'paths/dictionaries/webhookstocks/webhookstocks.yaml',
  ),
  'deactivateEmployee' => 
  array (
    'operationId' => 'deactivateEmployee',
    'method' => 'PUT',
    'tag' => 'Employees',
    'path' => 'entity/employee/{id}/access/deactivate',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Деактивировать сотрудника',
    'source' => 'paths/dictionaries/employees/employee-access-deactivate.yaml',
  ),
  'deleteAccumulationDiscount' => 
  array (
    'operationId' => 'deleteAccumulationDiscount',
    'method' => 'DELETE',
    'tag' => 'Discounts',
    'path' => 'entity/accumulationdiscount/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить накопительную скидку',
    'source' => 'paths/dictionaries/discounts/accumulationdiscount-by-id.yaml',
  ),
  'deleteAssortmentPositionsBatch' => 
  array (
    'operationId' => 'deleteAssortmentPositionsBatch',
    'method' => 'POST',
    'tag' => 'Assortment',
    'path' => 'entity/assortment/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Assortment',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Удалить позиции ассортимента',
    'source' => 'paths/dictionaries/assortments/assortments-delete.yaml',
  ),
  'deleteBonusProgram' => 
  array (
    'operationId' => 'deleteBonusProgram',
    'method' => 'DELETE',
    'tag' => 'BonusPrograms',
    'path' => 'entity/bonusprogram/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить бонусную программу',
    'source' => 'paths/dictionaries/bonusprograms/bonusprogram-by-id.yaml',
  ),
  'deleteBonusProgramsBatch' => 
  array (
    'operationId' => 'deleteBonusProgramsBatch',
    'method' => 'POST',
    'tag' => 'BonusPrograms',
    'path' => 'entity/bonusprogram/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'BonusProgram',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Удалить бонусные программы',
    'source' => 'paths/dictionaries/bonusprograms/bonusprograms-delete.yaml',
  ),
  'deleteBonusTransaction' => 
  array (
    'operationId' => 'deleteBonusTransaction',
    'method' => 'DELETE',
    'tag' => 'BonusTransactions',
    'path' => 'entity/bonustransaction/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить бонусную операцию',
    'source' => 'paths/dictionaries/bonustransactions/bonustransaction-by-id.yaml',
  ),
  'deleteBonusTransactionsBatch' => 
  array (
    'operationId' => 'deleteBonusTransactionsBatch',
    'method' => 'POST',
    'tag' => 'BonusTransactions',
    'path' => 'entity/bonustransaction/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'BonusTransaction',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Удалить бонусные операции',
    'source' => 'paths/dictionaries/bonustransactions/bonustransactions-delete.yaml',
  ),
  'deleteBundle' => 
  array (
    'operationId' => 'deleteBundle',
    'method' => 'DELETE',
    'tag' => 'Bundles',
    'path' => 'entity/bundle/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить Комплект',
    'source' => 'paths/dictionaries/bundles/bundle-by-id.yaml',
  ),
  'deleteBundleComponent' => 
  array (
    'operationId' => 'deleteBundleComponent',
    'method' => 'DELETE',
    'tag' => 'Bundles',
    'path' => 'entity/bundle/{id}/components/{componentId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'componentId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить компонент',
    'source' => 'paths/dictionaries/bundles/bundle-component-by-id.yaml',
  ),
  'deleteBundleComponentsBatch' => 
  array (
    'operationId' => 'deleteBundleComponentsBatch',
    'method' => 'POST',
    'tag' => 'Bundles',
    'path' => 'entity/bundle/{id}/components/delete',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'BundleComponent',
    'responseSchema' => NULL,
    'summary' => 'Массовое удаление компонентов Комплекта',
    'source' => 'paths/dictionaries/bundles/bundle-components-delete.yaml',
  ),
  'deleteBundlesBatch' => 
  array (
    'operationId' => 'deleteBundlesBatch',
    'method' => 'POST',
    'tag' => 'Bundles',
    'path' => 'entity/bundle/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Bundle',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление Комплектов',
    'source' => 'paths/dictionaries/bundles/bundles-delete.yaml',
  ),
  'deleteCashIn' => 
  array (
    'operationId' => 'deleteCashIn',
    'method' => 'DELETE',
    'tag' => 'CashIns',
    'path' => 'entity/cashin/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить CashIn',
    'source' => 'paths/documents/cashins/cashin-by-id.yaml',
  ),
  'deleteCashInBatch' => 
  array (
    'operationId' => 'deleteCashInBatch',
    'method' => 'POST',
    'tag' => 'CashIns',
    'path' => 'entity/cashin/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'CashIn',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление CashIn',
    'source' => 'paths/documents/cashins/cashins-delete.yaml',
  ),
  'deleteCashInMetadataAttributeById' => 
  array (
    'operationId' => 'deleteCashInMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'CashIns',
    'path' => 'entity/cashin/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле CashIn',
    'source' => 'paths/documents/cashins/cashin-metadata-attribute-by-id.yaml',
  ),
  'deleteCashInMetadataStateById' => 
  array (
    'operationId' => 'deleteCashInMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'CashIns',
    'path' => 'entity/cashin/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельный статус CashIn',
    'source' => 'paths/documents/cashins/cashin-metadata-state-by-id.yaml',
  ),
  'deleteCashOut' => 
  array (
    'operationId' => 'deleteCashOut',
    'method' => 'DELETE',
    'tag' => 'CashOuts',
    'path' => 'entity/cashout/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить CashOut',
    'source' => 'paths/documents/cashouts/cashout-by-id.yaml',
  ),
  'deleteCashOutBatch' => 
  array (
    'operationId' => 'deleteCashOutBatch',
    'method' => 'POST',
    'tag' => 'CashOuts',
    'path' => 'entity/cashout/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'CashOut',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление CashOut',
    'source' => 'paths/documents/cashouts/cashouts-delete.yaml',
  ),
  'deleteCashOutMetadataAttributeById' => 
  array (
    'operationId' => 'deleteCashOutMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'CashOuts',
    'path' => 'entity/cashout/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле CashOut',
    'source' => 'paths/documents/cashouts/cashout-metadata-attribute-by-id.yaml',
  ),
  'deleteCashOutMetadataStateById' => 
  array (
    'operationId' => 'deleteCashOutMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'CashOuts',
    'path' => 'entity/cashout/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельный статус CashOut',
    'source' => 'paths/documents/cashouts/cashout-metadata-state-by-id.yaml',
  ),
  'deleteCommissionReportIn' => 
  array (
    'operationId' => 'deleteCommissionReportIn',
    'method' => 'DELETE',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить CommissionReportIn',
    'source' => 'paths/documents/commissionreportins/commissionreportin-by-id.yaml',
  ),
  'deleteCommissionReportInBatch' => 
  array (
    'operationId' => 'deleteCommissionReportInBatch',
    'method' => 'POST',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'CommissionReportIn',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление CommissionReportIn',
    'source' => 'paths/documents/commissionreportins/commissionreportins-delete.yaml',
  ),
  'deleteCommissionReportInMetadataAttributeById' => 
  array (
    'operationId' => 'deleteCommissionReportInMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле CommissionReportIn',
    'source' => 'paths/documents/commissionreportins/commissionreportin-metadata-attribute-by-id.yaml',
  ),
  'deleteCommissionReportInMetadataStateById' => 
  array (
    'operationId' => 'deleteCommissionReportInMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельный статус CommissionReportIn',
    'source' => 'paths/documents/commissionreportins/commissionreportin-metadata-state-by-id.yaml',
  ),
  'deleteCommissionReportInPosition' => 
  array (
    'operationId' => 'deleteCommissionReportInPosition',
    'method' => 'DELETE',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить позицию CommissionReportIn',
    'source' => 'paths/documents/commissionreportins/commissionreportin-position-by-id.yaml',
  ),
  'deleteCommissionReportInPositionsBatch' => 
  array (
    'operationId' => 'deleteCommissionReportInPositionsBatch',
    'method' => 'POST',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin/{id}/positions/delete',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'CommissionReportInPosition',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление позиций CommissionReportIn',
    'source' => 'paths/documents/commissionreportins/commissionreportin-positions-delete.yaml',
  ),
  'deleteCommissionReportInReturnedPosition' => 
  array (
    'operationId' => 'deleteCommissionReportInReturnedPosition',
    'method' => 'DELETE',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin/{id}/returntocommissionerpositions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить позицию возврата на склад комиссионера',
    'source' => 'paths/documents/commissionreportins/commissionreportin-returntocommissionerposition-by-id.yaml',
  ),
  'deleteCommissionReportInReturnedPositionsBatch' => 
  array (
    'operationId' => 'deleteCommissionReportInReturnedPositionsBatch',
    'method' => 'POST',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin/{id}/returntocommissionerpositions/delete',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'CommissionReportInReturnedPosition',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление позиций возврата на склад комиссионера',
    'source' => 'paths/documents/commissionreportins/commissionreportin-returntocommissionerpositions-delete.yaml',
  ),
  'deleteCommissionReportOut' => 
  array (
    'operationId' => 'deleteCommissionReportOut',
    'method' => 'DELETE',
    'tag' => 'CommissionReportOuts',
    'path' => 'entity/commissionreportout/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить CommissionReportOut',
    'source' => 'paths/documents/commissionreportouts/commissionreportout-by-id.yaml',
  ),
  'deleteCommissionReportOutBatch' => 
  array (
    'operationId' => 'deleteCommissionReportOutBatch',
    'method' => 'POST',
    'tag' => 'CommissionReportOuts',
    'path' => 'entity/commissionreportout/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'CommissionReportOut',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление CommissionReportOut',
    'source' => 'paths/documents/commissionreportouts/commissionreportouts-delete.yaml',
  ),
  'deleteCommissionReportOutFile' => 
  array (
    'operationId' => 'deleteCommissionReportOutFile',
    'method' => 'DELETE',
    'tag' => 'CommissionReportOuts',
    'path' => 'entity/commissionreportout/{id}/files/{fileId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить файл Выданного отчета комиссионера',
    'source' => 'paths/documents/commissionreportouts/commissionreportout-file-by-id.yaml',
  ),
  'deleteCommissionReportOutMetadataAttributeById' => 
  array (
    'operationId' => 'deleteCommissionReportOutMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'CommissionReportOuts',
    'path' => 'entity/commissionreportout/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле CommissionReportOut',
    'source' => 'paths/documents/commissionreportouts/commissionreportout-metadata-attribute-by-id.yaml',
  ),
  'deleteCommissionReportOutMetadataStateById' => 
  array (
    'operationId' => 'deleteCommissionReportOutMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'CommissionReportOuts',
    'path' => 'entity/commissionreportout/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельный статус CommissionReportOut',
    'source' => 'paths/documents/commissionreportouts/commissionreportout-metadata-state-by-id.yaml',
  ),
  'deleteCommissionReportOutPosition' => 
  array (
    'operationId' => 'deleteCommissionReportOutPosition',
    'method' => 'DELETE',
    'tag' => 'CommissionReportOuts',
    'path' => 'entity/commissionreportout/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить позицию CommissionReportOut',
    'source' => 'paths/documents/commissionreportouts/commissionreportout-position-by-id.yaml',
  ),
  'deleteCommissionReportOutPositionsBatch' => 
  array (
    'operationId' => 'deleteCommissionReportOutPositionsBatch',
    'method' => 'POST',
    'tag' => 'CommissionReportOuts',
    'path' => 'entity/commissionreportout/{id}/positions/delete',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'CommissionReportOutPosition',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление позиций CommissionReportOut',
    'source' => 'paths/documents/commissionreportouts/commissionreportout-positions-delete.yaml',
  ),
  'deleteConsignment' => 
  array (
    'operationId' => 'deleteConsignment',
    'method' => 'DELETE',
    'tag' => 'Consignments',
    'path' => 'entity/consignment/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить партию',
    'source' => 'paths/dictionaries/consignments/consignment-by-id.yaml',
  ),
  'deleteConsignmentMetadataAttribute' => 
  array (
    'operationId' => 'deleteConsignmentMetadataAttribute',
    'method' => 'DELETE',
    'tag' => 'Consignments',
    'path' => 'entity/consignment/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить доп. поле партии',
    'source' => 'paths/dictionaries/consignments/consignment-metadata-attribute-by-id.yaml',
  ),
  'deleteConsignmentsBatch' => 
  array (
    'operationId' => 'deleteConsignmentsBatch',
    'method' => 'POST',
    'tag' => 'Consignments',
    'path' => 'entity/consignment/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Consignment',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Удалить партии',
    'source' => 'paths/dictionaries/consignments/consignments-delete.yaml',
  ),
  'deleteContract' => 
  array (
    'operationId' => 'deleteContract',
    'method' => 'DELETE',
    'tag' => 'Contracts',
    'path' => 'entity/contract/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить договор',
    'source' => 'paths/dictionaries/contracts/contract-by-id.yaml',
  ),
  'deleteContractMetadataAttribute' => 
  array (
    'operationId' => 'deleteContractMetadataAttribute',
    'method' => 'DELETE',
    'tag' => 'Contracts',
    'path' => 'entity/contract/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить доп. поле договора',
    'source' => 'paths/dictionaries/contracts/contract-metadata-attribute-by-id.yaml',
  ),
  'deleteContractMetadataStateById' => 
  array (
    'operationId' => 'deleteContractMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'Contracts',
    'path' => 'entity/contract/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельный статус Contract',
    'source' => 'paths/dictionaries/contracts/contract-metadata-state-by-id.yaml',
  ),
  'deleteContractsBatch' => 
  array (
    'operationId' => 'deleteContractsBatch',
    'method' => 'POST',
    'tag' => 'Contracts',
    'path' => 'entity/contract/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Contract',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Удалить договоры',
    'source' => 'paths/dictionaries/contracts/contracts-delete.yaml',
  ),
  'deleteCounterpartiesBatch' => 
  array (
    'operationId' => 'deleteCounterpartiesBatch',
    'method' => 'POST',
    'tag' => 'Counterparties',
    'path' => 'entity/counterparty/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Counterparty',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Удалить контрагентов',
    'source' => 'paths/dictionaries/counterparties/counterparties-delete.yaml',
  ),
  'deleteCounterparty' => 
  array (
    'operationId' => 'deleteCounterparty',
    'method' => 'DELETE',
    'tag' => 'Counterparties',
    'path' => 'entity/counterparty/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить контрагента',
    'source' => 'paths/dictionaries/counterparties/counterparty-by-id.yaml',
  ),
  'deleteCounterpartyAccount' => 
  array (
    'operationId' => 'deleteCounterpartyAccount',
    'method' => 'DELETE',
    'tag' => 'Counterparties',
    'path' => 'entity/counterparty/{id}/accounts/{accountId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'accountId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить счёт контрагента',
    'source' => 'paths/dictionaries/counterparties/counterparty-account-by-id.yaml',
  ),
  'deleteCounterpartyContactPerson' => 
  array (
    'operationId' => 'deleteCounterpartyContactPerson',
    'method' => 'DELETE',
    'tag' => 'Counterparties',
    'path' => 'entity/counterparty/{id}/contactpersons/{contactPersonId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'contactPersonId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить контактное лицо контрагента',
    'source' => 'paths/dictionaries/counterparties/counterparty-contactperson-by-id.yaml',
  ),
  'deleteCounterpartyFile' => 
  array (
    'operationId' => 'deleteCounterpartyFile',
    'method' => 'DELETE',
    'tag' => 'Counterparties',
    'path' => 'entity/counterparty/{id}/files/{fileId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить файл контрагента',
    'source' => 'paths/dictionaries/counterparties/counterparty-file-by-id.yaml',
  ),
  'deleteCounterpartyNote' => 
  array (
    'operationId' => 'deleteCounterpartyNote',
    'method' => 'DELETE',
    'tag' => 'Counterparties',
    'path' => 'entity/counterparty/{id}/notes/{noteId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'noteId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить событие контрагента',
    'source' => 'paths/dictionaries/counterparties/counterparty-note-by-id.yaml',
  ),
  'deleteCountriesBatch' => 
  array (
    'operationId' => 'deleteCountriesBatch',
    'method' => 'POST',
    'tag' => 'Countries',
    'path' => 'entity/country/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Country',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Удалить страны',
    'source' => 'paths/dictionaries/countries/countries-delete.yaml',
  ),
  'deleteCountry' => 
  array (
    'operationId' => 'deleteCountry',
    'method' => 'DELETE',
    'tag' => 'Countries',
    'path' => 'entity/country/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить страну',
    'source' => 'paths/dictionaries/countries/country-by-id.yaml',
  ),
  'deleteCurrenciesBatch' => 
  array (
    'operationId' => 'deleteCurrenciesBatch',
    'method' => 'POST',
    'tag' => 'Currencies',
    'path' => 'entity/currency/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Currency',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Удалить валюту',
    'source' => 'paths/dictionaries/currencies/currencies-delete.yaml',
  ),
  'deleteCurrency' => 
  array (
    'operationId' => 'deleteCurrency',
    'method' => 'DELETE',
    'tag' => 'Currencies',
    'path' => 'entity/currency/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить валюту',
    'source' => 'paths/dictionaries/currencies/currency-by-id.yaml',
  ),
  'deleteCustomEntity' => 
  array (
    'operationId' => 'deleteCustomEntity',
    'method' => 'DELETE',
    'tag' => 'CustomEntities',
    'path' => 'entity/customentity/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить пользовательский справочник',
    'source' => 'paths/dictionaries/customentities/customentity-by-id.yaml',
  ),
  'deleteCustomEntityElement' => 
  array (
    'operationId' => 'deleteCustomEntityElement',
    'method' => 'DELETE',
    'tag' => 'CustomEntities',
    'path' => 'entity/customentity/{metadataId}/{id}',
    'pathParameters' => 
    array (
      0 => 'metadataId',
      1 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить элемент пользовательского справочника',
    'source' => 'paths/dictionaries/customentities/customentity-element-by-id.yaml',
  ),
  'deleteCustomerOrder' => 
  array (
    'operationId' => 'deleteCustomerOrder',
    'method' => 'DELETE',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить CustomerOrders',
    'source' => 'paths/documents/customerorders/customerorder-by-id.yaml',
  ),
  'deleteCustomerOrderBatch' => 
  array (
    'operationId' => 'deleteCustomerOrderBatch',
    'method' => 'POST',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'CustomerOrder',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление CustomerOrders',
    'source' => 'paths/documents/customerorders/customerorders-delete.yaml',
  ),
  'deleteCustomerOrderMetadataAttributeById' => 
  array (
    'operationId' => 'deleteCustomerOrderMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле CustomerOrder',
    'source' => 'paths/documents/customerorders/customerorder-metadata-attribute-by-id.yaml',
  ),
  'deleteCustomerOrderMetadataStateById' => 
  array (
    'operationId' => 'deleteCustomerOrderMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельный статус CustomerOrder',
    'source' => 'paths/documents/customerorders/customerorder-metadata-state-by-id.yaml',
  ),
  'deleteCustomerOrderNote' => 
  array (
    'operationId' => 'deleteCustomerOrderNote',
    'method' => 'DELETE',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder/{id}/notes/{noteId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'noteId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить Событие Заказа покупателя',
    'source' => 'paths/documents/customerorders/customerorder-note-by-id.yaml',
  ),
  'deleteCustomerOrderPosition' => 
  array (
    'operationId' => 'deleteCustomerOrderPosition',
    'method' => 'DELETE',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить позицию CustomerOrders',
    'source' => 'paths/documents/customerorders/customerorder-position-by-id.yaml',
  ),
  'deleteCustomerOrderPositionsBatch' => 
  array (
    'operationId' => 'deleteCustomerOrderPositionsBatch',
    'method' => 'POST',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder/{id}/positions/delete',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'CustomerOrderPosition',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление позиций CustomerOrders',
    'source' => 'paths/documents/customerorders/customerorder-positions-delete.yaml',
  ),
  'deleteDemand' => 
  array (
    'operationId' => 'deleteDemand',
    'method' => 'DELETE',
    'tag' => 'Demands',
    'path' => 'entity/demand/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить Отгрузку',
    'source' => 'paths/documents/demands/demand-by-id.yaml',
  ),
  'deleteDemandBatch' => 
  array (
    'operationId' => 'deleteDemandBatch',
    'method' => 'POST',
    'tag' => 'Demands',
    'path' => 'entity/demand/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Demand',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление Отгрузок',
    'source' => 'paths/documents/demands/demands-delete.yaml',
  ),
  'deleteDemandMetadataAttributeById' => 
  array (
    'operationId' => 'deleteDemandMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'Demands',
    'path' => 'entity/demand/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле Отгрузки',
    'source' => 'paths/documents/demands/demand-metadata-attribute-by-id.yaml',
  ),
  'deleteDemandMetadataStateById' => 
  array (
    'operationId' => 'deleteDemandMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'Demands',
    'path' => 'entity/demand/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельный статус Отгрузки',
    'source' => 'paths/documents/demands/demand-metadata-state-by-id.yaml',
  ),
  'deleteDemandPosition' => 
  array (
    'operationId' => 'deleteDemandPosition',
    'method' => 'DELETE',
    'tag' => 'Demands',
    'path' => 'entity/demand/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить позицию Отгрузки',
    'source' => 'paths/documents/demands/demand-position-by-id.yaml',
  ),
  'deleteDemandPositionsBatch' => 
  array (
    'operationId' => 'deleteDemandPositionsBatch',
    'method' => 'POST',
    'tag' => 'Demands',
    'path' => 'entity/demand/{id}/positions/delete',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'DemandPosition',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление позиций Отгрузки',
    'source' => 'paths/documents/demands/demand-positions-delete.yaml',
  ),
  'deleteEmissionOrderMetadataStateById' => 
  array (
    'operationId' => 'deleteEmissionOrderMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'EmissionOrders',
    'path' => 'entity/emissionorder/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельный статус Заказа кодов маркировки',
    'source' => 'paths/documents/emissionorders/emissionorder-metadata-state-by-id.yaml',
  ),
  'deleteEmployee' => 
  array (
    'operationId' => 'deleteEmployee',
    'method' => 'DELETE',
    'tag' => 'Employees',
    'path' => 'entity/employee/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить сотрудника',
    'source' => 'paths/dictionaries/employees/employee-by-id.yaml',
  ),
  'deleteEmployeesBatch' => 
  array (
    'operationId' => 'deleteEmployeesBatch',
    'method' => 'POST',
    'tag' => 'Employees',
    'path' => 'entity/employee/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Employee',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Удалить сотрудников',
    'source' => 'paths/dictionaries/employees/employees-delete.yaml',
  ),
  'deleteEnter' => 
  array (
    'operationId' => 'deleteEnter',
    'method' => 'DELETE',
    'tag' => 'Enters',
    'path' => 'entity/enter/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить Оприходование',
    'source' => 'paths/documents/enters/enter-by-id.yaml',
  ),
  'deleteEnterBatch' => 
  array (
    'operationId' => 'deleteEnterBatch',
    'method' => 'POST',
    'tag' => 'Enters',
    'path' => 'entity/enter/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Enter',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление Оприходований',
    'source' => 'paths/documents/enters/enters-delete.yaml',
  ),
  'deleteEnterFile' => 
  array (
    'operationId' => 'deleteEnterFile',
    'method' => 'DELETE',
    'tag' => 'Enters',
    'path' => 'entity/enter/{id}/files/{fileId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить файл Оприходования',
    'source' => 'paths/documents/enters/enter-file-by-id.yaml',
  ),
  'deleteEnterMetadataAttributeById' => 
  array (
    'operationId' => 'deleteEnterMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'Enters',
    'path' => 'entity/enter/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле Оприходований',
    'source' => 'paths/documents/enters/enter-metadata-attribute-by-id.yaml',
  ),
  'deleteEnterMetadataStateById' => 
  array (
    'operationId' => 'deleteEnterMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'Enters',
    'path' => 'entity/enter/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельный статус Оприходования',
    'source' => 'paths/documents/enters/enter-metadata-state-by-id.yaml',
  ),
  'deleteEnterPosition' => 
  array (
    'operationId' => 'deleteEnterPosition',
    'method' => 'DELETE',
    'tag' => 'Enters',
    'path' => 'entity/enter/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить позицию Оприходования',
    'source' => 'paths/documents/enters/enter-position-by-id.yaml',
  ),
  'deleteEnterPositions' => 
  array (
    'operationId' => 'deleteEnterPositions',
    'method' => 'POST',
    'tag' => 'Enters',
    'path' => 'entity/enter/{id}/positions/delete',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'EnterPosition',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление позиций Оприходования',
    'source' => 'paths/documents/enters/enter-positions-delete.yaml',
  ),
  'deleteExpenseItem' => 
  array (
    'operationId' => 'deleteExpenseItem',
    'method' => 'DELETE',
    'tag' => 'ExpenseItems',
    'path' => 'entity/expenseitem/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить статью расходов',
    'source' => 'paths/dictionaries/expenseitems/expenseitem-by-id.yaml',
  ),
  'deleteExpenseItemsBatch' => 
  array (
    'operationId' => 'deleteExpenseItemsBatch',
    'method' => 'POST',
    'tag' => 'ExpenseItems',
    'path' => 'entity/expenseitem/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'ExpenseItem',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Удалить статьи расходов',
    'source' => 'paths/dictionaries/expenseitems/expenseitems-delete.yaml',
  ),
  'deleteFactureIn' => 
  array (
    'operationId' => 'deleteFactureIn',
    'method' => 'DELETE',
    'tag' => 'FactureIns',
    'path' => 'entity/facturein/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить Счет-фактуру полученный',
    'source' => 'paths/documents/factureins/facturein-by-id.yaml',
  ),
  'deleteFactureInMetadataAttributeById' => 
  array (
    'operationId' => 'deleteFactureInMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'FactureIns',
    'path' => 'entity/facturein/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле Счета-фактуры полученного',
    'source' => 'paths/documents/factureins/facturein-metadata-attribute-by-id.yaml',
  ),
  'deleteFactureInMetadataStateById' => 
  array (
    'operationId' => 'deleteFactureInMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'FactureIns',
    'path' => 'entity/facturein/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельный статус Счета-фактуры полученного',
    'source' => 'paths/documents/factureins/facturein-metadata-state-by-id.yaml',
  ),
  'deleteFactureInsBatch' => 
  array (
    'operationId' => 'deleteFactureInsBatch',
    'method' => 'POST',
    'tag' => 'FactureIns',
    'path' => 'entity/facturein/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'FactureIn',
    'responseSchema' => NULL,
    'summary' => 'Массовое удаление Счетов-фактур полученных',
    'source' => 'paths/documents/factureins/factureins-delete.yaml',
  ),
  'deleteFactureOut' => 
  array (
    'operationId' => 'deleteFactureOut',
    'method' => 'DELETE',
    'tag' => 'FactureOuts',
    'path' => 'entity/factureout/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить Счет-фактуру выданный',
    'source' => 'paths/documents/factureouts/factureout-by-id.yaml',
  ),
  'deleteFactureOutMetadataAttributeById' => 
  array (
    'operationId' => 'deleteFactureOutMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'FactureOuts',
    'path' => 'entity/factureout/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле Счета-фактуры выданного',
    'source' => 'paths/documents/factureouts/factureout-metadata-attribute-by-id.yaml',
  ),
  'deleteFactureOutMetadataStateById' => 
  array (
    'operationId' => 'deleteFactureOutMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'FactureOuts',
    'path' => 'entity/factureout/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельный статус Счета-фактуры выданного',
    'source' => 'paths/documents/factureouts/factureout-metadata-state-by-id.yaml',
  ),
  'deleteFactureOutsBatch' => 
  array (
    'operationId' => 'deleteFactureOutsBatch',
    'method' => 'POST',
    'tag' => 'FactureOuts',
    'path' => 'entity/factureout/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'FactureOut',
    'responseSchema' => NULL,
    'summary' => 'Массовое удаление Счетов-фактур выданных',
    'source' => 'paths/documents/factureouts/factureouts-delete.yaml',
  ),
  'deleteGroup' => 
  array (
    'operationId' => 'deleteGroup',
    'method' => 'DELETE',
    'tag' => 'Groups',
    'path' => 'entity/group/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить группу',
    'source' => 'paths/dictionaries/groups/group-by-id.yaml',
  ),
  'deleteInternalOrder' => 
  array (
    'operationId' => 'deleteInternalOrder',
    'method' => 'DELETE',
    'tag' => 'InternalOrders',
    'path' => 'entity/internalorder/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить InternalOrder',
    'source' => 'paths/documents/internalorders/internalorder-by-id.yaml',
  ),
  'deleteInternalOrderBatch' => 
  array (
    'operationId' => 'deleteInternalOrderBatch',
    'method' => 'POST',
    'tag' => 'InternalOrders',
    'path' => 'entity/internalorder/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'InternalOrder',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление InternalOrder',
    'source' => 'paths/documents/internalorders/internalorders-delete.yaml',
  ),
  'deleteInternalOrderMetadataAttributeById' => 
  array (
    'operationId' => 'deleteInternalOrderMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'InternalOrders',
    'path' => 'entity/internalorder/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле InternalOrder',
    'source' => 'paths/documents/internalorders/internalorder-metadata-attribute-by-id.yaml',
  ),
  'deleteInternalOrderMetadataStateById' => 
  array (
    'operationId' => 'deleteInternalOrderMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'InternalOrders',
    'path' => 'entity/internalorder/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельный статус InternalOrder',
    'source' => 'paths/documents/internalorders/internalorder-metadata-state-by-id.yaml',
  ),
  'deleteInternalOrderPosition' => 
  array (
    'operationId' => 'deleteInternalOrderPosition',
    'method' => 'DELETE',
    'tag' => 'InternalOrders',
    'path' => 'entity/internalorder/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить позицию InternalOrder',
    'source' => 'paths/documents/internalorders/internalorder-position-by-id.yaml',
  ),
  'deleteInternalOrderPositionsBatch' => 
  array (
    'operationId' => 'deleteInternalOrderPositionsBatch',
    'method' => 'POST',
    'tag' => 'InternalOrders',
    'path' => 'entity/internalorder/{id}/positions/delete',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'InternalOrderPosition',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление позиций InternalOrder',
    'source' => 'paths/documents/internalorders/internalorder-positions-delete.yaml',
  ),
  'deleteInventoriesBatch' => 
  array (
    'operationId' => 'deleteInventoriesBatch',
    'method' => 'POST',
    'tag' => 'Inventories',
    'path' => 'entity/inventory/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Inventory',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление Инвентаризации',
    'source' => 'paths/documents/inventories/inventories-delete.yaml',
  ),
  'deleteInventory' => 
  array (
    'operationId' => 'deleteInventory',
    'method' => 'DELETE',
    'tag' => 'Inventories',
    'path' => 'entity/inventory/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить Инвентаризацию',
    'source' => 'paths/documents/inventories/inventory-by-id.yaml',
  ),
  'deleteInventoryFile' => 
  array (
    'operationId' => 'deleteInventoryFile',
    'method' => 'DELETE',
    'tag' => 'Inventories',
    'path' => 'entity/inventory/{id}/files/{fileId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить файл Инвентаризации',
    'source' => 'paths/documents/inventories/inventory-file-by-id.yaml',
  ),
  'deleteInventoryMetadataAttributeById' => 
  array (
    'operationId' => 'deleteInventoryMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'Inventories',
    'path' => 'entity/inventory/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле Инвентаризаций',
    'source' => 'paths/documents/inventories/inventory-metadata-attribute-by-id.yaml',
  ),
  'deleteInventoryMetadataStateById' => 
  array (
    'operationId' => 'deleteInventoryMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'Inventories',
    'path' => 'entity/inventory/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельный статус Инвентаризации',
    'source' => 'paths/documents/inventories/inventory-metadata-state-by-id.yaml',
  ),
  'deleteInventoryPosition' => 
  array (
    'operationId' => 'deleteInventoryPosition',
    'method' => 'DELETE',
    'tag' => 'Inventories',
    'path' => 'entity/inventory/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить позицию Инвентаризации',
    'source' => 'paths/documents/inventories/inventory-position-by-id.yaml',
  ),
  'deleteInventoryPositionsBatch' => 
  array (
    'operationId' => 'deleteInventoryPositionsBatch',
    'method' => 'POST',
    'tag' => 'Inventories',
    'path' => 'entity/inventory/{id}/positions/delete',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'InventoryPosition',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление позиций Инвентаризации',
    'source' => 'paths/documents/inventories/inventory-positions-delete.yaml',
  ),
  'deleteInvoiceIn' => 
  array (
    'operationId' => 'deleteInvoiceIn',
    'method' => 'DELETE',
    'tag' => 'InvoiceIns',
    'path' => 'entity/invoicein/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить Счет поставщику',
    'source' => 'paths/documents/invoiceins/invoicein-by-id.yaml',
  ),
  'deleteInvoiceInBatch' => 
  array (
    'operationId' => 'deleteInvoiceInBatch',
    'method' => 'POST',
    'tag' => 'InvoiceIns',
    'path' => 'entity/invoicein/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'InvoiceIn',
    'responseSchema' => NULL,
    'summary' => 'Массовое удаление Счетов поставщикам',
    'source' => 'paths/documents/invoiceins/invoiceins-delete.yaml',
  ),
  'deleteInvoiceInFile' => 
  array (
    'operationId' => 'deleteInvoiceInFile',
    'method' => 'DELETE',
    'tag' => 'InvoiceIns',
    'path' => 'entity/invoicein/{id}/files/{fileId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить файл Счета поставщику',
    'source' => 'paths/documents/invoiceins/invoicein-file-by-id.yaml',
  ),
  'deleteInvoiceInMetadataAttributeById' => 
  array (
    'operationId' => 'deleteInvoiceInMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'InvoiceIns',
    'path' => 'entity/invoicein/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле InvoiceIn',
    'source' => 'paths/documents/invoiceins/invoicein-metadata-attribute-by-id.yaml',
  ),
  'deleteInvoiceInMetadataStateById' => 
  array (
    'operationId' => 'deleteInvoiceInMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'InvoiceIns',
    'path' => 'entity/invoicein/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельный статус InvoiceIn',
    'source' => 'paths/documents/invoiceins/invoicein-metadata-state-by-id.yaml',
  ),
  'deleteInvoiceInPosition' => 
  array (
    'operationId' => 'deleteInvoiceInPosition',
    'method' => 'DELETE',
    'tag' => 'InvoiceIns',
    'path' => 'entity/invoicein/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить позицию Счета поставщику',
    'source' => 'paths/documents/invoiceins/invoicein-position-by-id.yaml',
  ),
  'deleteInvoiceInPositionsBatch' => 
  array (
    'operationId' => 'deleteInvoiceInPositionsBatch',
    'method' => 'POST',
    'tag' => 'InvoiceIns',
    'path' => 'entity/invoicein/{id}/positions/delete',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'InvoiceInPosition',
    'responseSchema' => NULL,
    'summary' => 'Массовое удаление позиций Счета поставщику',
    'source' => 'paths/documents/invoiceins/invoicein-positions-delete.yaml',
  ),
  'deleteInvoiceOut' => 
  array (
    'operationId' => 'deleteInvoiceOut',
    'method' => 'DELETE',
    'tag' => 'InvoiceOuts',
    'path' => 'entity/invoiceout/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить Счет покупателю',
    'source' => 'paths/documents/invoiceouts/invoiceout-by-id.yaml',
  ),
  'deleteInvoiceOutBatch' => 
  array (
    'operationId' => 'deleteInvoiceOutBatch',
    'method' => 'POST',
    'tag' => 'InvoiceOuts',
    'path' => 'entity/invoiceout/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'InvoiceOut',
    'responseSchema' => NULL,
    'summary' => 'Массовое удаление Счетов покупателям',
    'source' => 'paths/documents/invoiceouts/invoiceouts-delete.yaml',
  ),
  'deleteInvoiceOutFile' => 
  array (
    'operationId' => 'deleteInvoiceOutFile',
    'method' => 'DELETE',
    'tag' => 'InvoiceOuts',
    'path' => 'entity/invoiceout/{id}/files/{fileId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить файл Счета покупателю',
    'source' => 'paths/documents/invoiceouts/invoiceout-file-by-id.yaml',
  ),
  'deleteInvoiceOutMetadataAttributeById' => 
  array (
    'operationId' => 'deleteInvoiceOutMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'InvoiceOuts',
    'path' => 'entity/invoiceout/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле InvoiceOut',
    'source' => 'paths/documents/invoiceouts/invoiceout-metadata-attribute-by-id.yaml',
  ),
  'deleteInvoiceOutMetadataStateById' => 
  array (
    'operationId' => 'deleteInvoiceOutMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'InvoiceOuts',
    'path' => 'entity/invoiceout/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельный статус InvoiceOut',
    'source' => 'paths/documents/invoiceouts/invoiceout-metadata-state-by-id.yaml',
  ),
  'deleteInvoiceOutPosition' => 
  array (
    'operationId' => 'deleteInvoiceOutPosition',
    'method' => 'DELETE',
    'tag' => 'InvoiceOuts',
    'path' => 'entity/invoiceout/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить позицию Счета покупателю',
    'source' => 'paths/documents/invoiceouts/invoiceout-position-by-id.yaml',
  ),
  'deleteInvoiceOutPositionsBatch' => 
  array (
    'operationId' => 'deleteInvoiceOutPositionsBatch',
    'method' => 'POST',
    'tag' => 'InvoiceOuts',
    'path' => 'entity/invoiceout/{id}/positions/delete',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'InvoiceOutPosition',
    'responseSchema' => NULL,
    'summary' => 'Массовое удаление позиций Счета покупателю',
    'source' => 'paths/documents/invoiceouts/invoiceout-positions-delete.yaml',
  ),
  'deleteLoss' => 
  array (
    'operationId' => 'deleteLoss',
    'method' => 'DELETE',
    'tag' => 'Losses',
    'path' => 'entity/loss/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить Списание',
    'source' => 'paths/documents/losses/loss-by-id.yaml',
  ),
  'deleteLossBatch' => 
  array (
    'operationId' => 'deleteLossBatch',
    'method' => 'POST',
    'tag' => 'Losses',
    'path' => 'entity/loss/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Loss',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление Списаний',
    'source' => 'paths/documents/losses/losses-delete.yaml',
  ),
  'deleteLossMetadataAttributeById' => 
  array (
    'operationId' => 'deleteLossMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'Losses',
    'path' => 'entity/loss/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле Списания',
    'source' => 'paths/documents/losses/loss-metadata-attribute-by-id.yaml',
  ),
  'deleteLossMetadataStateById' => 
  array (
    'operationId' => 'deleteLossMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'Losses',
    'path' => 'entity/loss/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельный статус Списания',
    'source' => 'paths/documents/losses/loss-metadata-state-by-id.yaml',
  ),
  'deleteLossPosition' => 
  array (
    'operationId' => 'deleteLossPosition',
    'method' => 'DELETE',
    'tag' => 'Losses',
    'path' => 'entity/loss/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить позицию Списания',
    'source' => 'paths/documents/losses/loss-position-by-id.yaml',
  ),
  'deleteLossPositionsBatch' => 
  array (
    'operationId' => 'deleteLossPositionsBatch',
    'method' => 'POST',
    'tag' => 'Losses',
    'path' => 'entity/loss/{id}/positions/delete',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'LossPosition',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление позиций Списания',
    'source' => 'paths/documents/losses/loss-positions-delete.yaml',
  ),
  'deleteMove' => 
  array (
    'operationId' => 'deleteMove',
    'method' => 'DELETE',
    'tag' => 'Moves',
    'path' => 'entity/move/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить Перемещение',
    'source' => 'paths/documents/moves/move-by-id.yaml',
  ),
  'deleteMoveBatch' => 
  array (
    'operationId' => 'deleteMoveBatch',
    'method' => 'POST',
    'tag' => 'Moves',
    'path' => 'entity/move/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Move',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление Перемещений',
    'source' => 'paths/documents/moves/moves-delete.yaml',
  ),
  'deleteMoveFile' => 
  array (
    'operationId' => 'deleteMoveFile',
    'method' => 'DELETE',
    'tag' => 'Moves',
    'path' => 'entity/move/{id}/files/{fileId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить файл перемещения',
    'source' => 'paths/documents/moves/move-file-by-id.yaml',
  ),
  'deleteMoveMetadataAttributeById' => 
  array (
    'operationId' => 'deleteMoveMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'Moves',
    'path' => 'entity/move/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле Перемещения',
    'source' => 'paths/documents/moves/move-metadata-attribute-by-id.yaml',
  ),
  'deleteMoveMetadataStateById' => 
  array (
    'operationId' => 'deleteMoveMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'Moves',
    'path' => 'entity/move/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельный статус Перемещения',
    'source' => 'paths/documents/moves/move-metadata-state-by-id.yaml',
  ),
  'deleteMovePosition' => 
  array (
    'operationId' => 'deleteMovePosition',
    'method' => 'DELETE',
    'tag' => 'Moves',
    'path' => 'entity/move/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить позицию Перемещения',
    'source' => 'paths/documents/moves/move-position-by-id.yaml',
  ),
  'deleteMovePositionsBatch' => 
  array (
    'operationId' => 'deleteMovePositionsBatch',
    'method' => 'POST',
    'tag' => 'Moves',
    'path' => 'entity/move/{id}/positions/delete',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'MovePosition',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление позиций Перемещения',
    'source' => 'paths/documents/moves/move-positions-delete.yaml',
  ),
  'deleteOrganization' => 
  array (
    'operationId' => 'deleteOrganization',
    'method' => 'DELETE',
    'tag' => 'Organizations',
    'path' => 'entity/organization/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить юрлицо',
    'source' => 'paths/dictionaries/organizations/organization-by-id.yaml',
  ),
  'deleteOrganizationAccount' => 
  array (
    'operationId' => 'deleteOrganizationAccount',
    'method' => 'DELETE',
    'tag' => 'Organizations',
    'path' => 'entity/organization/{id}/accounts/{accountId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'accountId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить счёт юрлица',
    'source' => 'paths/dictionaries/organizations/organization-account-by-id.yaml',
  ),
  'deleteOrganizationAccountsBatch' => 
  array (
    'operationId' => 'deleteOrganizationAccountsBatch',
    'method' => 'POST',
    'tag' => 'Organizations',
    'path' => 'entity/organization/{id}/accounts/delete',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Account',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Удалить счета юрлица',
    'source' => 'paths/dictionaries/organizations/organization-accounts-delete.yaml',
  ),
  'deleteOrganizationMetadataAttributeById' => 
  array (
    'operationId' => 'deleteOrganizationMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'Organizations',
    'path' => 'entity/organization/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле юрлица',
    'source' => 'paths/dictionaries/organizations/organization-metadata-attribute-by-id.yaml',
  ),
  'deleteOrganizationsBatch' => 
  array (
    'operationId' => 'deleteOrganizationsBatch',
    'method' => 'POST',
    'tag' => 'Organizations',
    'path' => 'entity/organization/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Organization',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Удалить юрлица',
    'source' => 'paths/dictionaries/organizations/organizations-delete.yaml',
  ),
  'deletePaymentIn' => 
  array (
    'operationId' => 'deletePaymentIn',
    'method' => 'DELETE',
    'tag' => 'PaymentIns',
    'path' => 'entity/paymentin/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить PaymentIn',
    'source' => 'paths/documents/paymentins/paymentin-by-id.yaml',
  ),
  'deletePaymentInBatch' => 
  array (
    'operationId' => 'deletePaymentInBatch',
    'method' => 'POST',
    'tag' => 'PaymentIns',
    'path' => 'entity/paymentin/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'PaymentIn',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление PaymentIn',
    'source' => 'paths/documents/paymentins/paymentins-delete.yaml',
  ),
  'deletePaymentInFile' => 
  array (
    'operationId' => 'deletePaymentInFile',
    'method' => 'DELETE',
    'tag' => 'PaymentIns',
    'path' => 'entity/paymentin/{id}/files/{fileId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить файл входящего платежа',
    'source' => 'paths/documents/paymentins/paymentin-file-by-id.yaml',
  ),
  'deletePaymentInMetadataAttributeById' => 
  array (
    'operationId' => 'deletePaymentInMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'PaymentIns',
    'path' => 'entity/paymentin/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле PaymentIn',
    'source' => 'paths/documents/paymentins/paymentin-metadata-attribute-by-id.yaml',
  ),
  'deletePaymentInMetadataStateById' => 
  array (
    'operationId' => 'deletePaymentInMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'PaymentIns',
    'path' => 'entity/paymentin/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельный статус PaymentIn',
    'source' => 'paths/documents/paymentins/paymentin-metadata-state-by-id.yaml',
  ),
  'deletePaymentOut' => 
  array (
    'operationId' => 'deletePaymentOut',
    'method' => 'DELETE',
    'tag' => 'PaymentOuts',
    'path' => 'entity/paymentout/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить PaymentOut',
    'source' => 'paths/documents/paymentouts/paymentout-by-id.yaml',
  ),
  'deletePaymentOutBatch' => 
  array (
    'operationId' => 'deletePaymentOutBatch',
    'method' => 'POST',
    'tag' => 'PaymentOuts',
    'path' => 'entity/paymentout/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'PaymentOut',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление PaymentOut',
    'source' => 'paths/documents/paymentouts/paymentouts-delete.yaml',
  ),
  'deletePaymentOutFile' => 
  array (
    'operationId' => 'deletePaymentOutFile',
    'method' => 'DELETE',
    'tag' => 'PaymentOuts',
    'path' => 'entity/paymentout/{id}/files/{fileId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить файл',
    'source' => 'paths/documents/paymentouts/paymentout-file-by-id.yaml',
  ),
  'deletePaymentOutMetadataAttributeById' => 
  array (
    'operationId' => 'deletePaymentOutMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'PaymentOuts',
    'path' => 'entity/paymentout/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле PaymentOut',
    'source' => 'paths/documents/paymentouts/paymentout-metadata-attribute-by-id.yaml',
  ),
  'deletePaymentOutMetadataStateById' => 
  array (
    'operationId' => 'deletePaymentOutMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'PaymentOuts',
    'path' => 'entity/paymentout/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельный статус PaymentOut',
    'source' => 'paths/documents/paymentouts/paymentout-metadata-state-by-id.yaml',
  ),
  'deletePersonalDiscount' => 
  array (
    'operationId' => 'deletePersonalDiscount',
    'method' => 'DELETE',
    'tag' => 'Discounts',
    'path' => 'entity/personaldiscount/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить персональную скидку',
    'source' => 'paths/dictionaries/discounts/personaldiscount-by-id.yaml',
  ),
  'deletePrepaymentReturn' => 
  array (
    'operationId' => 'deletePrepaymentReturn',
    'method' => 'DELETE',
    'tag' => 'PrepaymentReturns',
    'path' => 'entity/prepaymentreturn/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить Возврат предоплаты',
    'source' => 'paths/documents/prepaymentreturns/prepaymentreturn-by-id.yaml',
  ),
  'deletePrepaymentReturnMetadataAttributeById' => 
  array (
    'operationId' => 'deletePrepaymentReturnMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'PrepaymentReturns',
    'path' => 'entity/prepaymentreturn/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле Возврата предоплаты',
    'source' => 'paths/documents/prepaymentreturns/prepaymentreturn-metadata-attribute-by-id.yaml',
  ),
  'deletePrepaymentReturnMetadataStateById' => 
  array (
    'operationId' => 'deletePrepaymentReturnMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'PrepaymentReturns',
    'path' => 'entity/prepaymentreturn/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельный статус Возврата предоплаты',
    'source' => 'paths/documents/prepaymentreturns/prepaymentreturn-metadata-state-by-id.yaml',
  ),
  'deleteProcessing' => 
  array (
    'operationId' => 'deleteProcessing',
    'method' => 'DELETE',
    'tag' => 'Processings',
    'path' => 'entity/processing/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить Processing',
    'source' => 'paths/documents/processings/processing-by-id.yaml',
  ),
  'deleteProcessingBatch' => 
  array (
    'operationId' => 'deleteProcessingBatch',
    'method' => 'POST',
    'tag' => 'Processings',
    'path' => 'entity/processing/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Processing',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление Processing',
    'source' => 'paths/documents/processings/processings-delete.yaml',
  ),
  'deleteProcessingFile' => 
  array (
    'operationId' => 'deleteProcessingFile',
    'method' => 'DELETE',
    'tag' => 'Processings',
    'path' => 'entity/processing/{id}/files/{fileId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить файл техоперации',
    'source' => 'paths/documents/processings/processing-file-by-id.yaml',
  ),
  'deleteProcessingMaterial' => 
  array (
    'operationId' => 'deleteProcessingMaterial',
    'method' => 'DELETE',
    'tag' => 'Processings',
    'path' => 'entity/processing/{id}/materials/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить материал Processing',
    'source' => 'paths/documents/processings/processing-material-by-id.yaml',
  ),
  'deleteProcessingMaterialsBatch' => 
  array (
    'operationId' => 'deleteProcessingMaterialsBatch',
    'method' => 'POST',
    'tag' => 'Processings',
    'path' => 'entity/processing/{id}/materials/delete',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingMaterial',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление материалов Processing',
    'source' => 'paths/documents/processings/processing-materials-delete.yaml',
  ),
  'deleteProcessingMetadataAttributeById' => 
  array (
    'operationId' => 'deleteProcessingMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'Processings',
    'path' => 'entity/processing/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле Processing',
    'source' => 'paths/documents/processings/processing-metadata-attribute-by-id.yaml',
  ),
  'deleteProcessingMetadataStateById' => 
  array (
    'operationId' => 'deleteProcessingMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'Processings',
    'path' => 'entity/processing/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельный статус Processing',
    'source' => 'paths/documents/processings/processing-metadata-state-by-id.yaml',
  ),
  'deleteProcessingOrder' => 
  array (
    'operationId' => 'deleteProcessingOrder',
    'method' => 'DELETE',
    'tag' => 'ProcessingOrders',
    'path' => 'entity/processingorder/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить ProcessingOrder',
    'source' => 'paths/documents/processingorders/processingorder-by-id.yaml',
  ),
  'deleteProcessingOrderBatch' => 
  array (
    'operationId' => 'deleteProcessingOrderBatch',
    'method' => 'POST',
    'tag' => 'ProcessingOrders',
    'path' => 'entity/processingorder/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingOrder',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление ProcessingOrder',
    'source' => 'paths/documents/processingorders/processingorders-delete.yaml',
  ),
  'deleteProcessingOrderFile' => 
  array (
    'operationId' => 'deleteProcessingOrderFile',
    'method' => 'DELETE',
    'tag' => 'ProcessingOrders',
    'path' => 'entity/processingorder/{id}/files/{fileId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить файл Заказа на производство',
    'source' => 'paths/documents/processingorders/processingorder-file-by-id.yaml',
  ),
  'deleteProcessingOrderMetadataAttributeById' => 
  array (
    'operationId' => 'deleteProcessingOrderMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'ProcessingOrders',
    'path' => 'entity/processingorder/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле ProcessingOrder',
    'source' => 'paths/documents/processingorders/processingorder-metadata-attribute-by-id.yaml',
  ),
  'deleteProcessingOrderMetadataStateById' => 
  array (
    'operationId' => 'deleteProcessingOrderMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'ProcessingOrders',
    'path' => 'entity/processingorder/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельный статус ProcessingOrder',
    'source' => 'paths/documents/processingorders/processingorder-metadata-state-by-id.yaml',
  ),
  'deleteProcessingOrderPosition' => 
  array (
    'operationId' => 'deleteProcessingOrderPosition',
    'method' => 'DELETE',
    'tag' => 'ProcessingOrders',
    'path' => 'entity/processingorder/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить позицию ProcessingOrder',
    'source' => 'paths/documents/processingorders/processingorder-position-by-id.yaml',
  ),
  'deleteProcessingOrderPositionsBatch' => 
  array (
    'operationId' => 'deleteProcessingOrderPositionsBatch',
    'method' => 'POST',
    'tag' => 'ProcessingOrders',
    'path' => 'entity/processingorder/{id}/positions/delete',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingOrderPosition',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление позиций ProcessingOrder',
    'source' => 'paths/documents/processingorders/processingorder-positions-delete.yaml',
  ),
  'deleteProcessingPlan' => 
  array (
    'operationId' => 'deleteProcessingPlan',
    'method' => 'DELETE',
    'tag' => 'ProcessingPlans',
    'path' => 'entity/processingplan/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить Техкарту',
    'source' => 'paths/dictionaries/processingplans/processingplan-by-id.yaml',
  ),
  'deleteProcessingPlanFolder' => 
  array (
    'operationId' => 'deleteProcessingPlanFolder',
    'method' => 'DELETE',
    'tag' => 'ProcessingPlanFolders',
    'path' => 'entity/processingplanfolder/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить группу техкарт',
    'source' => 'paths/dictionaries/processingPlanFolders/processingplanfolders-by-id.yaml',
  ),
  'deleteProcessingPlanFoldersBatch' => 
  array (
    'operationId' => 'deleteProcessingPlanFoldersBatch',
    'method' => 'POST',
    'tag' => 'ProcessingPlanFolders',
    'path' => 'entity/processingplanfolder/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingPlanFolder',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление групп техкарт',
    'source' => 'paths/dictionaries/processingPlanFolders/processingplanfolders-delete.yaml',
  ),
  'deleteProcessingPlanMaterial' => 
  array (
    'operationId' => 'deleteProcessingPlanMaterial',
    'method' => 'DELETE',
    'tag' => 'ProcessingPlans',
    'path' => 'entity/processingplan/{id}/materials/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить материал Техкарты',
    'source' => 'paths/dictionaries/processingplans/processingplan-material-by-id.yaml',
  ),
  'deleteProcessingPlanMaterialsBatch' => 
  array (
    'operationId' => 'deleteProcessingPlanMaterialsBatch',
    'method' => 'POST',
    'tag' => 'ProcessingPlans',
    'path' => 'entity/processingplan/{id}/materials/delete',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingPlanMaterial',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление материалов Техкарты',
    'source' => 'paths/dictionaries/processingplans/processingplan-materials-delete.yaml',
  ),
  'deleteProcessingPlanMetadataAttributeById' => 
  array (
    'operationId' => 'deleteProcessingPlanMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'ProcessingPlans',
    'path' => 'entity/processingplan/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле ProcessingPlan',
    'source' => 'paths/dictionaries/processingplans/processingplan-metadata-attribute-by-id.yaml',
  ),
  'deleteProcessingPlanProduct' => 
  array (
    'operationId' => 'deleteProcessingPlanProduct',
    'method' => 'DELETE',
    'tag' => 'ProcessingPlans',
    'path' => 'entity/processingplan/{id}/products/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить продукт Техкарты',
    'source' => 'paths/dictionaries/processingplans/processingplan-product-by-id.yaml',
  ),
  'deleteProcessingPlanProductsBatch' => 
  array (
    'operationId' => 'deleteProcessingPlanProductsBatch',
    'method' => 'POST',
    'tag' => 'ProcessingPlans',
    'path' => 'entity/processingplan/{id}/products/delete',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingPlanProduct',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление продуктов Техкарты',
    'source' => 'paths/dictionaries/processingplans/processingplan-products-delete.yaml',
  ),
  'deleteProcessingPlansBatch' => 
  array (
    'operationId' => 'deleteProcessingPlansBatch',
    'method' => 'POST',
    'tag' => 'ProcessingPlans',
    'path' => 'entity/processingplan/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingPlan',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление Техкарт',
    'source' => 'paths/dictionaries/processingplans/processingplans-delete.yaml',
  ),
  'deleteProcessingProcess' => 
  array (
    'operationId' => 'deleteProcessingProcess',
    'method' => 'DELETE',
    'tag' => 'ProcessingProcesses',
    'path' => 'entity/processingprocess/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить Техпроцесс',
    'source' => 'paths/dictionaries/processingprocesses/processingprocess-by-id.yaml',
  ),
  'deleteProcessingProcessPosition' => 
  array (
    'operationId' => 'deleteProcessingProcessPosition',
    'method' => 'DELETE',
    'tag' => 'ProcessingProcesses',
    'path' => 'entity/processingprocess/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить позицию Техпроцесса',
    'source' => 'paths/dictionaries/processingprocesses/processingprocess-position-by-id.yaml',
  ),
  'deleteProcessingProcessPositionsBatch' => 
  array (
    'operationId' => 'deleteProcessingProcessPositionsBatch',
    'method' => 'POST',
    'tag' => 'ProcessingProcesses',
    'path' => 'entity/processingprocess/{id}/positions/delete',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingProcessPosition',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление позиций Техпроцесса',
    'source' => 'paths/dictionaries/processingprocesses/processingprocess-positions-delete.yaml',
  ),
  'deleteProcessingProcessesBatch' => 
  array (
    'operationId' => 'deleteProcessingProcessesBatch',
    'method' => 'POST',
    'tag' => 'ProcessingProcesses',
    'path' => 'entity/processingprocess/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingProcess',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Удалить Техпроцессы',
    'source' => 'paths/dictionaries/processingprocesses/processingprocesses-delete.yaml',
  ),
  'deleteProcessingProduct' => 
  array (
    'operationId' => 'deleteProcessingProduct',
    'method' => 'DELETE',
    'tag' => 'Processings',
    'path' => 'entity/processing/{id}/products/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить продукт Processing',
    'source' => 'paths/documents/processings/processing-product-by-id.yaml',
  ),
  'deleteProcessingProductsBatch' => 
  array (
    'operationId' => 'deleteProcessingProductsBatch',
    'method' => 'POST',
    'tag' => 'Processings',
    'path' => 'entity/processing/{id}/products/delete',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingProduct',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление продуктов Processing',
    'source' => 'paths/documents/processings/processing-products-delete.yaml',
  ),
  'deleteProcessingStage' => 
  array (
    'operationId' => 'deleteProcessingStage',
    'method' => 'DELETE',
    'tag' => 'ProcessingStages',
    'path' => 'entity/processingstage/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить Этап производства',
    'source' => 'paths/dictionaries/processingstages/processingstage-by-id.yaml',
  ),
  'deleteProcessingStagesBatch' => 
  array (
    'operationId' => 'deleteProcessingStagesBatch',
    'method' => 'POST',
    'tag' => 'ProcessingStages',
    'path' => 'entity/processingstage/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingStage',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Удалить Этапы производства',
    'source' => 'paths/dictionaries/processingstages/processingstages-delete.yaml',
  ),
  'deleteProduct' => 
  array (
    'operationId' => 'deleteProduct',
    'method' => 'DELETE',
    'tag' => 'Products',
    'path' => 'entity/product/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить товар',
    'source' => 'paths/dictionaries/products/product-by-id.yaml',
  ),
  'deleteProductFile' => 
  array (
    'operationId' => 'deleteProductFile',
    'method' => 'DELETE',
    'tag' => 'Products',
    'path' => 'entity/product/{id}/files/{fileId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить файл товара',
    'source' => 'paths/dictionaries/products/product-file-by-id.yaml',
  ),
  'deleteProductFolder' => 
  array (
    'operationId' => 'deleteProductFolder',
    'method' => 'DELETE',
    'tag' => 'ProductFolders',
    'path' => 'entity/productfolder/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить группу товаров',
    'source' => 'paths/dictionaries/productFolders/productFolders-by-id.yaml',
  ),
  'deleteProductFoldersBatch' => 
  array (
    'operationId' => 'deleteProductFoldersBatch',
    'method' => 'POST',
    'tag' => 'ProductFolders',
    'path' => 'entity/productfolder/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'ProductFolder',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Удалить группы товаров',
    'source' => 'paths/dictionaries/productFolders/productFolders-delete.yaml',
  ),
  'deleteProductImage' => 
  array (
    'operationId' => 'deleteProductImage',
    'method' => 'DELETE',
    'tag' => 'Products',
    'path' => 'entity/product/{id}/images/{imageId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'imageId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить изображение товара',
    'source' => 'paths/dictionaries/products/product-image-by-id.yaml',
  ),
  'deleteProductImages' => 
  array (
    'operationId' => 'deleteProductImages',
    'method' => 'POST',
    'tag' => 'Products',
    'path' => 'entity/product/{id}/images/delete',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Meta',
    'responseSchema' => NULL,
    'summary' => 'Массовое удаление изображений товара',
    'source' => 'paths/dictionaries/products/product-images-delete.yaml',
  ),
  'deleteProductStoreBalance' => 
  array (
    'operationId' => 'deleteProductStoreBalance',
    'method' => 'DELETE',
    'tag' => 'Products',
    'path' => 'entity/product/{id}/storebalances/{storeBalanceId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'storeBalanceId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить НСО товара по складу',
    'source' => 'paths/dictionaries/products/product-storebalance-by-id.yaml',
  ),
  'deleteProductStoreBalances' => 
  array (
    'operationId' => 'deleteProductStoreBalances',
    'method' => 'POST',
    'tag' => 'Products',
    'path' => 'entity/product/{id}/storebalances/delete',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Meta',
    'responseSchema' => NULL,
    'summary' => 'Массовое удаление НСО товара по складам',
    'source' => 'paths/dictionaries/products/product-storebalances-delete.yaml',
  ),
  'deleteProductsBatch' => 
  array (
    'operationId' => 'deleteProductsBatch',
    'method' => 'POST',
    'tag' => 'Products',
    'path' => 'entity/product/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Product',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Удалить товары',
    'source' => 'paths/dictionaries/products/products-delete.yaml',
  ),
  'deleteProject' => 
  array (
    'operationId' => 'deleteProject',
    'method' => 'DELETE',
    'tag' => 'Projects',
    'path' => 'entity/project/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить проект',
    'source' => 'paths/dictionaries/projects/project-by-id.yaml',
  ),
  'deleteProjectMetadataAttribute' => 
  array (
    'operationId' => 'deleteProjectMetadataAttribute',
    'method' => 'DELETE',
    'tag' => 'Projects',
    'path' => 'entity/project/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить доп. поле проекта',
    'source' => 'paths/dictionaries/projects/project-metadata-attribute-by-id.yaml',
  ),
  'deleteProjectsBatch' => 
  array (
    'operationId' => 'deleteProjectsBatch',
    'method' => 'POST',
    'tag' => 'Projects',
    'path' => 'entity/project/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Project',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Удалить проекты',
    'source' => 'paths/dictionaries/projects/projects-delete.yaml',
  ),
  'deletePurchaseOrder' => 
  array (
    'operationId' => 'deletePurchaseOrder',
    'method' => 'DELETE',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить PurchaseOrder',
    'source' => 'paths/documents/purchaseorders/purchaseorder-by-id.yaml',
  ),
  'deletePurchaseOrderBatch' => 
  array (
    'operationId' => 'deletePurchaseOrderBatch',
    'method' => 'POST',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'PurchaseOrder',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление PurchaseOrder',
    'source' => 'paths/documents/purchaseorders/purchaseorders-delete.yaml',
  ),
  'deletePurchaseOrderMetadataAttributeById' => 
  array (
    'operationId' => 'deletePurchaseOrderMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле PurchaseOrder',
    'source' => 'paths/documents/purchaseorders/purchaseorder-metadata-attribute-by-id.yaml',
  ),
  'deletePurchaseOrderMetadataStateById' => 
  array (
    'operationId' => 'deletePurchaseOrderMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельный статус PurchaseOrder',
    'source' => 'paths/documents/purchaseorders/purchaseorder-metadata-state-by-id.yaml',
  ),
  'deletePurchaseOrderNote' => 
  array (
    'operationId' => 'deletePurchaseOrderNote',
    'method' => 'DELETE',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder/{id}/notes/{noteId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'noteId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить Событие Заказа поставщику',
    'source' => 'paths/documents/purchaseorders/purchaseorder-note-by-id.yaml',
  ),
  'deletePurchaseOrderPosition' => 
  array (
    'operationId' => 'deletePurchaseOrderPosition',
    'method' => 'DELETE',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить позицию PurchaseOrder',
    'source' => 'paths/documents/purchaseorders/purchaseorder-position-by-id.yaml',
  ),
  'deletePurchaseOrderPositionsBatch' => 
  array (
    'operationId' => 'deletePurchaseOrderPositionsBatch',
    'method' => 'POST',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder/{id}/positions/delete',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'PurchaseOrderPosition',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление позиций PurchaseOrder',
    'source' => 'paths/documents/purchaseorders/purchaseorder-positions-delete.yaml',
  ),
  'deletePurchaseReturn' => 
  array (
    'operationId' => 'deletePurchaseReturn',
    'method' => 'DELETE',
    'tag' => 'PurchaseReturns',
    'path' => 'entity/purchasereturn/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить Возврат поставщику',
    'source' => 'paths/documents/purchasereturns/purchasereturn-by-id.yaml',
  ),
  'deletePurchaseReturnBatch' => 
  array (
    'operationId' => 'deletePurchaseReturnBatch',
    'method' => 'POST',
    'tag' => 'PurchaseReturns',
    'path' => 'entity/purchasereturn/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'PurchaseReturn',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление Возвратов поставщикам',
    'source' => 'paths/documents/purchasereturns/purchasereturns-delete.yaml',
  ),
  'deletePurchaseReturnFile' => 
  array (
    'operationId' => 'deletePurchaseReturnFile',
    'method' => 'DELETE',
    'tag' => 'PurchaseReturns',
    'path' => 'entity/purchasereturn/{id}/files/{fileId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить файл возврата поставщику',
    'source' => 'paths/documents/purchasereturns/purchasereturn-file-by-id.yaml',
  ),
  'deletePurchaseReturnMetadataAttributeById' => 
  array (
    'operationId' => 'deletePurchaseReturnMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'PurchaseReturns',
    'path' => 'entity/purchasereturn/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле Возврата поставщику',
    'source' => 'paths/documents/purchasereturns/purchasereturn-metadata-attribute-by-id.yaml',
  ),
  'deletePurchaseReturnMetadataStateById' => 
  array (
    'operationId' => 'deletePurchaseReturnMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'PurchaseReturns',
    'path' => 'entity/purchasereturn/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельный статус Возврата поставщику',
    'source' => 'paths/documents/purchasereturns/purchasereturn-metadata-state-by-id.yaml',
  ),
  'deletePurchaseReturnPosition' => 
  array (
    'operationId' => 'deletePurchaseReturnPosition',
    'method' => 'DELETE',
    'tag' => 'PurchaseReturns',
    'path' => 'entity/purchasereturn/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить позицию Возврата поставщику',
    'source' => 'paths/documents/purchasereturns/purchasereturn-position-by-id.yaml',
  ),
  'deletePurchaseReturnPositions' => 
  array (
    'operationId' => 'deletePurchaseReturnPositions',
    'method' => 'POST',
    'tag' => 'PurchaseReturns',
    'path' => 'entity/purchasereturn/{id}/positions/delete',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'PurchaseReturnPosition',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление позиций Возврата поставщику',
    'source' => 'paths/documents/purchasereturns/purchasereturn-positions-delete.yaml',
  ),
  'deleteRetailDemand' => 
  array (
    'operationId' => 'deleteRetailDemand',
    'method' => 'DELETE',
    'tag' => 'RetailDemands',
    'path' => 'entity/retaildemand/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить Розничную продажу',
    'source' => 'paths/documents/retaildemands/retaildemand-by-id.yaml',
  ),
  'deleteRetailDemandBatch' => 
  array (
    'operationId' => 'deleteRetailDemandBatch',
    'method' => 'POST',
    'tag' => 'RetailDemands',
    'path' => 'entity/retaildemand/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailDemand',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление Розничных продаж',
    'source' => 'paths/documents/retaildemands/retaildemands-delete.yaml',
  ),
  'deleteRetailDemandMetadataAttributeById' => 
  array (
    'operationId' => 'deleteRetailDemandMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'RetailDemands',
    'path' => 'entity/retaildemand/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле Розничной продажи',
    'source' => 'paths/documents/retaildemands/retaildemand-metadata-attribute-by-id.yaml',
  ),
  'deleteRetailDemandMetadataStateById' => 
  array (
    'operationId' => 'deleteRetailDemandMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'RetailDemands',
    'path' => 'entity/retaildemand/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельный статус Розничной продажи',
    'source' => 'paths/documents/retaildemands/retaildemand-metadata-state-by-id.yaml',
  ),
  'deleteRetailDemandPosition' => 
  array (
    'operationId' => 'deleteRetailDemandPosition',
    'method' => 'DELETE',
    'tag' => 'RetailDemands',
    'path' => 'entity/retaildemand/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить позицию Розничной продажи',
    'source' => 'paths/documents/retaildemands/retaildemand-position-by-id.yaml',
  ),
  'deleteRetailDemandPositionsBatch' => 
  array (
    'operationId' => 'deleteRetailDemandPositionsBatch',
    'method' => 'POST',
    'tag' => 'RetailDemands',
    'path' => 'entity/retaildemand/{id}/positions/delete',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailDemandPosition',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление позиций Розничной продажи',
    'source' => 'paths/documents/retaildemands/retaildemand-positions-delete.yaml',
  ),
  'deleteRetailDrawerCashIn' => 
  array (
    'operationId' => 'deleteRetailDrawerCashIn',
    'method' => 'DELETE',
    'tag' => 'RetailDrawerCashIns',
    'path' => 'entity/retaildrawercashin/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить Внесение денег',
    'source' => 'paths/documents/retaildrawercashins/retaildrawercashin-by-id.yaml',
  ),
  'deleteRetailDrawerCashInBatch' => 
  array (
    'operationId' => 'deleteRetailDrawerCashInBatch',
    'method' => 'POST',
    'tag' => 'RetailDrawerCashIns',
    'path' => 'entity/retaildrawercashin/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailDrawerCashIn',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление Внесений денег',
    'source' => 'paths/documents/retaildrawercashins/retaildrawercashins-delete.yaml',
  ),
  'deleteRetailDrawerCashInFile' => 
  array (
    'operationId' => 'deleteRetailDrawerCashInFile',
    'method' => 'DELETE',
    'tag' => 'RetailDrawerCashIns',
    'path' => 'entity/retaildrawercashin/{id}/files/{fileId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить файл внесения денег',
    'source' => 'paths/documents/retaildrawercashins/retaildrawercashin-file-by-id.yaml',
  ),
  'deleteRetailDrawerCashInMetadataAttributeById' => 
  array (
    'operationId' => 'deleteRetailDrawerCashInMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'RetailDrawerCashIns',
    'path' => 'entity/retaildrawercashin/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле Внесений денег',
    'source' => 'paths/documents/retaildrawercashins/retaildrawercashin-metadata-attribute-by-id.yaml',
  ),
  'deleteRetailDrawerCashInMetadataStateById' => 
  array (
    'operationId' => 'deleteRetailDrawerCashInMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'RetailDrawerCashIns',
    'path' => 'entity/retaildrawercashin/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельный статус Внесений денег',
    'source' => 'paths/documents/retaildrawercashins/retaildrawercashin-metadata-state-by-id.yaml',
  ),
  'deleteRetailDrawerCashOut' => 
  array (
    'operationId' => 'deleteRetailDrawerCashOut',
    'method' => 'DELETE',
    'tag' => 'RetailDrawerCashOuts',
    'path' => 'entity/retaildrawercashout/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить Выплату денег',
    'source' => 'paths/documents/retaildrawercashouts/retaildrawercashout-by-id.yaml',
  ),
  'deleteRetailDrawerCashOutBatch' => 
  array (
    'operationId' => 'deleteRetailDrawerCashOutBatch',
    'method' => 'POST',
    'tag' => 'RetailDrawerCashOuts',
    'path' => 'entity/retaildrawercashout/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailDrawerCashOut',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление Выплат денег',
    'source' => 'paths/documents/retaildrawercashouts/retaildrawercashouts-delete.yaml',
  ),
  'deleteRetailDrawerCashOutFile' => 
  array (
    'operationId' => 'deleteRetailDrawerCashOutFile',
    'method' => 'DELETE',
    'tag' => 'RetailDrawerCashOuts',
    'path' => 'entity/retaildrawercashout/{id}/files/{fileId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить файл выплаты денег',
    'source' => 'paths/documents/retaildrawercashouts/retaildrawercashout-file-by-id.yaml',
  ),
  'deleteRetailDrawerCashOutMetadataAttributeById' => 
  array (
    'operationId' => 'deleteRetailDrawerCashOutMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'RetailDrawerCashOuts',
    'path' => 'entity/retaildrawercashout/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле Выплат денег',
    'source' => 'paths/documents/retaildrawercashouts/retaildrawercashout-metadata-attribute-by-id.yaml',
  ),
  'deleteRetailDrawerCashOutMetadataStateById' => 
  array (
    'operationId' => 'deleteRetailDrawerCashOutMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'RetailDrawerCashOuts',
    'path' => 'entity/retaildrawercashout/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельный статус Выплат денег',
    'source' => 'paths/documents/retaildrawercashouts/retaildrawercashout-metadata-state-by-id.yaml',
  ),
  'deleteRetailSalesReturn' => 
  array (
    'operationId' => 'deleteRetailSalesReturn',
    'method' => 'DELETE',
    'tag' => 'RetailSalesReturns',
    'path' => 'entity/retailsalesreturn/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить Розничный возврат',
    'source' => 'paths/documents/retailsalesreturns/retailsalesreturn-by-id.yaml',
  ),
  'deleteRetailSalesReturnMetadataAttributeById' => 
  array (
    'operationId' => 'deleteRetailSalesReturnMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'RetailSalesReturns',
    'path' => 'entity/retailsalesreturn/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле Розничного возврата',
    'source' => 'paths/documents/retailsalesreturns/retailsalesreturn-metadata-attribute-by-id.yaml',
  ),
  'deleteRetailSalesReturnMetadataStateById' => 
  array (
    'operationId' => 'deleteRetailSalesReturnMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'RetailSalesReturns',
    'path' => 'entity/retailsalesreturn/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельный статус Розничного возврата',
    'source' => 'paths/documents/retailsalesreturns/retailsalesreturn-metadata-state-by-id.yaml',
  ),
  'deleteRetailSalesReturnPosition' => 
  array (
    'operationId' => 'deleteRetailSalesReturnPosition',
    'method' => 'DELETE',
    'tag' => 'RetailSalesReturns',
    'path' => 'entity/retailsalesreturn/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить позицию Розничного возврата',
    'source' => 'paths/documents/retailsalesreturns/retailsalesreturn-position-by-id.yaml',
  ),
  'deleteRetailSalesReturnPositionsBatch' => 
  array (
    'operationId' => 'deleteRetailSalesReturnPositionsBatch',
    'method' => 'POST',
    'tag' => 'RetailSalesReturns',
    'path' => 'entity/retailsalesreturn/{id}/positions/delete',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailSalesReturnPosition',
    'responseSchema' => NULL,
    'summary' => 'Массовое удаление позиций Розничного возврата',
    'source' => 'paths/documents/retailsalesreturns/retailsalesreturn-positions-delete.yaml',
  ),
  'deleteRetailShift' => 
  array (
    'operationId' => 'deleteRetailShift',
    'method' => 'DELETE',
    'tag' => 'RetailShifts',
    'path' => 'entity/retailshift/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить Розничную смену',
    'source' => 'paths/documents/retailshifts/retailshift-by-id.yaml',
  ),
  'deleteRetailShiftBatch' => 
  array (
    'operationId' => 'deleteRetailShiftBatch',
    'method' => 'POST',
    'tag' => 'RetailShifts',
    'path' => 'entity/retailshift/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailShift',
    'responseSchema' => NULL,
    'summary' => 'Массовое удаление Розничных смен',
    'source' => 'paths/documents/retailshifts/retailshifts-delete.yaml',
  ),
  'deleteRetailShiftMetadataAttributeById' => 
  array (
    'operationId' => 'deleteRetailShiftMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'RetailShifts',
    'path' => 'entity/retailshift/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле Розничной смены',
    'source' => 'paths/documents/retailshifts/retailshift-metadata-attribute-by-id.yaml',
  ),
  'deleteRetailStore' => 
  array (
    'operationId' => 'deleteRetailStore',
    'method' => 'DELETE',
    'tag' => 'RetailStores',
    'path' => 'entity/retailstore/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить точку продаж',
    'source' => 'paths/dictionaries/retailstores/retailstore-by-id.yaml',
  ),
  'deleteRetailStoresBatch' => 
  array (
    'operationId' => 'deleteRetailStoresBatch',
    'method' => 'POST',
    'tag' => 'RetailStores',
    'path' => 'entity/retailstore/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailStore',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление точек продаж',
    'source' => 'paths/dictionaries/retailstores/retailstores-delete.yaml',
  ),
  'deleteSalesChannel' => 
  array (
    'operationId' => 'deleteSalesChannel',
    'method' => 'DELETE',
    'tag' => 'SalesChannels',
    'path' => 'entity/saleschannel/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить Канал продаж',
    'source' => 'paths/dictionaries/saleschannels/saleschannel-by-id.yaml',
  ),
  'deleteSalesChannelsBatch' => 
  array (
    'operationId' => 'deleteSalesChannelsBatch',
    'method' => 'POST',
    'tag' => 'SalesChannels',
    'path' => 'entity/saleschannel/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'SalesChannel',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Удалить Каналы продаж',
    'source' => 'paths/dictionaries/saleschannels/saleschannels-delete.yaml',
  ),
  'deleteSalesReturn' => 
  array (
    'operationId' => 'deleteSalesReturn',
    'method' => 'DELETE',
    'tag' => 'SalesReturns',
    'path' => 'entity/salesreturn/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить Возврат покупателя',
    'source' => 'paths/documents/salesreturns/salesreturn-by-id.yaml',
  ),
  'deleteSalesReturnBatch' => 
  array (
    'operationId' => 'deleteSalesReturnBatch',
    'method' => 'POST',
    'tag' => 'SalesReturns',
    'path' => 'entity/salesreturn/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'SalesReturn',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление Возвратов покупателей',
    'source' => 'paths/documents/salesreturns/salesreturns-delete.yaml',
  ),
  'deleteSalesReturnMetadataAttributeById' => 
  array (
    'operationId' => 'deleteSalesReturnMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'SalesReturns',
    'path' => 'entity/salesreturn/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле Возврата покупателя',
    'source' => 'paths/documents/salesreturns/salesreturn-metadata-attribute-by-id.yaml',
  ),
  'deleteSalesReturnMetadataStateById' => 
  array (
    'operationId' => 'deleteSalesReturnMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'SalesReturns',
    'path' => 'entity/salesreturn/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельный статус Возврата покупателя',
    'source' => 'paths/documents/salesreturns/salesreturn-metadata-state-by-id.yaml',
  ),
  'deleteSalesReturnPosition' => 
  array (
    'operationId' => 'deleteSalesReturnPosition',
    'method' => 'DELETE',
    'tag' => 'SalesReturns',
    'path' => 'entity/salesreturn/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить позицию Возврата покупателя',
    'source' => 'paths/documents/salesreturns/salesreturn-position-by-id.yaml',
  ),
  'deleteSalesReturnPositionsBatch' => 
  array (
    'operationId' => 'deleteSalesReturnPositionsBatch',
    'method' => 'POST',
    'tag' => 'SalesReturns',
    'path' => 'entity/salesreturn/{id}/positions/delete',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'SalesReturnPosition',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление позиций Возврата покупателя',
    'source' => 'paths/documents/salesreturns/salesreturn-positions-delete.yaml',
  ),
  'deleteService' => 
  array (
    'operationId' => 'deleteService',
    'method' => 'DELETE',
    'tag' => 'Services',
    'path' => 'entity/service/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить услугу',
    'source' => 'paths/dictionaries/services/service-by-id.yaml',
  ),
  'deleteServiceFile' => 
  array (
    'operationId' => 'deleteServiceFile',
    'method' => 'DELETE',
    'tag' => 'Services',
    'path' => 'entity/service/{id}/files/{fileId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить файл услуги',
    'source' => 'paths/dictionaries/services/service-file-by-id.yaml',
  ),
  'deleteServicesBatch' => 
  array (
    'operationId' => 'deleteServicesBatch',
    'method' => 'POST',
    'tag' => 'Services',
    'path' => 'entity/service/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Service',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Удалить услугу',
    'source' => 'paths/dictionaries/services/services-delete.yaml',
  ),
  'deleteSpecialPriceDiscount' => 
  array (
    'operationId' => 'deleteSpecialPriceDiscount',
    'method' => 'DELETE',
    'tag' => 'Discounts',
    'path' => 'entity/specialpricediscount/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить специальную цену',
    'source' => 'paths/dictionaries/discounts/specialpricediscount-by-id.yaml',
  ),
  'deleteStore' => 
  array (
    'operationId' => 'deleteStore',
    'method' => 'DELETE',
    'tag' => 'Stores',
    'path' => 'entity/store/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить Склад',
    'source' => 'paths/dictionaries/stores/store-by-id.yaml',
  ),
  'deleteStoreSlot' => 
  array (
    'operationId' => 'deleteStoreSlot',
    'method' => 'DELETE',
    'tag' => 'Stores',
    'path' => 'entity/store/{storeId}/slots/{id}',
    'pathParameters' => 
    array (
      0 => 'storeId',
      1 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить ячейку склада',
    'source' => 'paths/dictionaries/stores/store-slot-by-id.yaml',
  ),
  'deleteStoreSlotsBatch' => 
  array (
    'operationId' => 'deleteStoreSlotsBatch',
    'method' => 'POST',
    'tag' => 'Stores',
    'path' => 'entity/store/{storeId}/slots/delete',
    'pathParameters' => 
    array (
      0 => 'storeId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'StoreSlot',
    'responseSchema' => NULL,
    'summary' => 'Массовое удаление ячеек склада',
    'source' => 'paths/dictionaries/stores/store-slots-delete.yaml',
  ),
  'deleteStoreZone' => 
  array (
    'operationId' => 'deleteStoreZone',
    'method' => 'DELETE',
    'tag' => 'Stores',
    'path' => 'entity/store/{storeId}/zones/{id}',
    'pathParameters' => 
    array (
      0 => 'storeId',
      1 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить зону склада',
    'source' => 'paths/dictionaries/stores/store-zone-by-id.yaml',
  ),
  'deleteStoreZonesBatch' => 
  array (
    'operationId' => 'deleteStoreZonesBatch',
    'method' => 'POST',
    'tag' => 'Stores',
    'path' => 'entity/store/{storeId}/zones/delete',
    'pathParameters' => 
    array (
      0 => 'storeId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'StoreZone',
    'responseSchema' => NULL,
    'summary' => 'Массовое удаление зон склада',
    'source' => 'paths/dictionaries/stores/store-zones-delete.yaml',
  ),
  'deleteStoresBatch' => 
  array (
    'operationId' => 'deleteStoresBatch',
    'method' => 'POST',
    'tag' => 'Stores',
    'path' => 'entity/store/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Store',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление Складов',
    'source' => 'paths/dictionaries/stores/stores-delete.yaml',
  ),
  'deleteSupply' => 
  array (
    'operationId' => 'deleteSupply',
    'method' => 'DELETE',
    'tag' => 'Supplies',
    'path' => 'entity/supply/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить Приемку',
    'source' => 'paths/documents/supplies/supply-by-id.yaml',
  ),
  'deleteSupplyBatch' => 
  array (
    'operationId' => 'deleteSupplyBatch',
    'method' => 'POST',
    'tag' => 'Supplies',
    'path' => 'entity/supply/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Supply',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление Приемок',
    'source' => 'paths/documents/supplies/supplies-delete.yaml',
  ),
  'deleteSupplyFile' => 
  array (
    'operationId' => 'deleteSupplyFile',
    'method' => 'DELETE',
    'tag' => 'Supplies',
    'path' => 'entity/supply/{id}/files/{fileId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить файл Приемки',
    'source' => 'paths/documents/supplies/supply-file-by-id.yaml',
  ),
  'deleteSupplyMetadataAttributeById' => 
  array (
    'operationId' => 'deleteSupplyMetadataAttributeById',
    'method' => 'DELETE',
    'tag' => 'Supplies',
    'path' => 'entity/supply/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельное доп. поле Приемки',
    'source' => 'paths/documents/supplies/supply-metadata-attribute-by-id.yaml',
  ),
  'deleteSupplyMetadataStateById' => 
  array (
    'operationId' => 'deleteSupplyMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'Supplies',
    'path' => 'entity/supply/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить отдельный статус Приемки',
    'source' => 'paths/documents/supplies/supply-metadata-state-by-id.yaml',
  ),
  'deleteSupplyPosition' => 
  array (
    'operationId' => 'deleteSupplyPosition',
    'method' => 'DELETE',
    'tag' => 'Supplies',
    'path' => 'entity/supply/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить позицию Приемки',
    'source' => 'paths/documents/supplies/supply-position-by-id.yaml',
  ),
  'deleteSupplyPositions' => 
  array (
    'operationId' => 'deleteSupplyPositions',
    'method' => 'POST',
    'tag' => 'Supplies',
    'path' => 'entity/supply/{id}/positions/delete',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'SupplyPosition',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление позиций Приемки',
    'source' => 'paths/documents/supplies/supply-positions-delete.yaml',
  ),
  'deleteTask' => 
  array (
    'operationId' => 'deleteTask',
    'method' => 'DELETE',
    'tag' => 'Tasks',
    'path' => 'entity/task/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить задачу',
    'source' => 'paths/dictionaries/tasks/task-by-id.yaml',
  ),
  'deleteTaskMetadataStateById' => 
  array (
    'operationId' => 'deleteTaskMetadataStateById',
    'method' => 'DELETE',
    'tag' => 'Tasks',
    'path' => 'entity/task/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить тип задачи',
    'source' => 'paths/dictionaries/tasks/task-metadata-state-by-id.yaml',
  ),
  'deleteTaskNote' => 
  array (
    'operationId' => 'deleteTaskNote',
    'method' => 'DELETE',
    'tag' => 'Tasks',
    'path' => 'entity/task/{id}/notes/{noteId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'noteId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить комментарий к Задаче',
    'source' => 'paths/dictionaries/tasks/task-note-by-id.yaml',
  ),
  'deleteTaskNotesBatch' => 
  array (
    'operationId' => 'deleteTaskNotesBatch',
    'method' => 'POST',
    'tag' => 'Tasks',
    'path' => 'entity/task/{id}/notes/delete',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'TaskNote',
    'responseSchema' => NULL,
    'summary' => 'Удалить комментарии к Задаче',
    'source' => 'paths/dictionaries/tasks/task-notes-delete.yaml',
  ),
  'deleteTasksBatch' => 
  array (
    'operationId' => 'deleteTasksBatch',
    'method' => 'POST',
    'tag' => 'Tasks',
    'path' => 'entity/task/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Task',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Удалить задачи',
    'source' => 'paths/dictionaries/tasks/tasks-delete.yaml',
  ),
  'deleteTaxRate' => 
  array (
    'operationId' => 'deleteTaxRate',
    'method' => 'DELETE',
    'tag' => 'TaxRates',
    'path' => 'entity/taxrate/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить ставку НДС',
    'source' => 'paths/dictionaries/taxrates/taxrate-by-id.yaml',
  ),
  'deleteTaxRatesBatch' => 
  array (
    'operationId' => 'deleteTaxRatesBatch',
    'method' => 'POST',
    'tag' => 'TaxRates',
    'path' => 'entity/taxrate/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'TaxRate',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Удалить ставки НДС',
    'source' => 'paths/dictionaries/taxrates/taxrates-delete.yaml',
  ),
  'deleteUom' => 
  array (
    'operationId' => 'deleteUom',
    'method' => 'DELETE',
    'tag' => 'Uoms',
    'path' => 'entity/uom/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить единицу измерения',
    'source' => 'paths/dictionaries/uoms/uom-by-id.yaml',
  ),
  'deleteUomsBatch' => 
  array (
    'operationId' => 'deleteUomsBatch',
    'method' => 'POST',
    'tag' => 'Uoms',
    'path' => 'entity/uom/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Uom',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Удалить единицу измерения',
    'source' => 'paths/dictionaries/uoms/uoms-delete.yaml',
  ),
  'deleteVariant' => 
  array (
    'operationId' => 'deleteVariant',
    'method' => 'DELETE',
    'tag' => 'Variants',
    'path' => 'entity/variant/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить Модификацию',
    'source' => 'paths/dictionaries/variants/variant-by-id.yaml',
  ),
  'deleteVariantsBatch' => 
  array (
    'operationId' => 'deleteVariantsBatch',
    'method' => 'POST',
    'tag' => 'Variants',
    'path' => 'entity/variant/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Variant',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление Модификаций',
    'source' => 'paths/dictionaries/variants/variants-delete.yaml',
  ),
  'deleteWebhook' => 
  array (
    'operationId' => 'deleteWebhook',
    'method' => 'DELETE',
    'tag' => 'Webhooks',
    'path' => 'entity/webhook/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить вебхук',
    'source' => 'paths/dictionaries/webhooks/webhook-by-id.yaml',
  ),
  'deleteWebhookStock' => 
  array (
    'operationId' => 'deleteWebhookStock',
    'method' => 'DELETE',
    'tag' => 'WebhookStocks',
    'path' => 'entity/webhookstock/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Удалить вебхук на изменение остатков',
    'source' => 'paths/dictionaries/webhookstocks/webhookstock-by-id.yaml',
  ),
  'deleteWebhookStocksBatch' => 
  array (
    'operationId' => 'deleteWebhookStocksBatch',
    'method' => 'POST',
    'tag' => 'WebhookStocks',
    'path' => 'entity/webhookstock/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'WebhookStock',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление вебхуков на изменение остатков',
    'source' => 'paths/dictionaries/webhookstocks/webhookstocks-delete.yaml',
  ),
  'deleteWebhooksBatch' => 
  array (
    'operationId' => 'deleteWebhooksBatch',
    'method' => 'POST',
    'tag' => 'Webhooks',
    'path' => 'entity/webhook/delete',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Webhook',
    'responseSchema' => 'DeleteRowResult',
    'summary' => 'Массовое удаление вебхуков',
    'source' => 'paths/dictionaries/webhooks/webhooks-delete.yaml',
  ),
  'getAccumulationDiscountById' => 
  array (
    'operationId' => 'getAccumulationDiscountById',
    'method' => 'GET',
    'tag' => 'Discounts',
    'path' => 'entity/accumulationdiscount/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AccumulationDiscount',
    'summary' => 'Получить накопительную скидку по ID',
    'source' => 'paths/dictionaries/discounts/accumulationdiscount-by-id.yaml',
  ),
  'getAssortment' => 
  array (
    'operationId' => 'getAssortment',
    'method' => 'GET',
    'tag' => 'Assortment',
    'path' => 'entity/assortment',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AssortmentList',
    'summary' => 'Получить список ассортимента',
    'source' => 'paths/dictionaries/assortments/assortments.yaml',
  ),
  'getAssortmentSettings' => 
  array (
    'operationId' => 'getAssortmentSettings',
    'method' => 'GET',
    'tag' => 'Assortment',
    'path' => 'entity/assortment/settings',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AssortmentSettings',
    'summary' => 'Получить настройки ассортимента',
    'source' => 'paths/dictionaries/assortments/assortments-settings.yaml',
  ),
  'getBonusProgramById' => 
  array (
    'operationId' => 'getBonusProgramById',
    'method' => 'GET',
    'tag' => 'BonusPrograms',
    'path' => 'entity/bonusprogram/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'BonusProgram',
    'summary' => 'Получить бонусную программу по ID',
    'source' => 'paths/dictionaries/bonusprograms/bonusprogram-by-id.yaml',
  ),
  'getBonusPrograms' => 
  array (
    'operationId' => 'getBonusPrograms',
    'method' => 'GET',
    'tag' => 'BonusPrograms',
    'path' => 'entity/bonusprogram',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'BonusProgramList',
    'summary' => 'Получить список бонусных программ',
    'source' => 'paths/dictionaries/bonusprograms/bonusprograms.yaml',
  ),
  'getBonusTransactionById' => 
  array (
    'operationId' => 'getBonusTransactionById',
    'method' => 'GET',
    'tag' => 'BonusTransactions',
    'path' => 'entity/bonustransaction/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'BonusTransaction',
    'summary' => 'Получить бонусную операцию по ID',
    'source' => 'paths/dictionaries/bonustransactions/bonustransaction-by-id.yaml',
  ),
  'getBonusTransactions' => 
  array (
    'operationId' => 'getBonusTransactions',
    'method' => 'GET',
    'tag' => 'BonusTransactions',
    'path' => 'entity/bonustransaction',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'BonusTransaction',
    'summary' => 'Получить список бонусных операций',
    'source' => 'paths/dictionaries/bonustransactions/bonustransactions.yaml',
  ),
  'getBundleById' => 
  array (
    'operationId' => 'getBundleById',
    'method' => 'GET',
    'tag' => 'Bundles',
    'path' => 'entity/bundle/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Bundle',
    'summary' => 'Получить Комплект',
    'source' => 'paths/dictionaries/bundles/bundle-by-id.yaml',
  ),
  'getBundleComponentById' => 
  array (
    'operationId' => 'getBundleComponentById',
    'method' => 'GET',
    'tag' => 'Bundles',
    'path' => 'entity/bundle/{id}/components/{componentId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'componentId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'BundleComponent',
    'summary' => 'Получить компонент',
    'source' => 'paths/dictionaries/bundles/bundle-component-by-id.yaml',
  ),
  'getBundleComponents' => 
  array (
    'operationId' => 'getBundleComponents',
    'method' => 'GET',
    'tag' => 'Bundles',
    'path' => 'entity/bundle/{id}/components',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'BundleComponent',
    'summary' => 'Получить компоненты Комплекта',
    'source' => 'paths/dictionaries/bundles/bundle-components.yaml',
  ),
  'getBundles' => 
  array (
    'operationId' => 'getBundles',
    'method' => 'GET',
    'tag' => 'Bundles',
    'path' => 'entity/bundle',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'BundleList',
    'summary' => 'Получить список комплектов',
    'source' => 'paths/dictionaries/bundles/bundles.yaml',
  ),
  'getCashInById' => 
  array (
    'operationId' => 'getCashInById',
    'method' => 'GET',
    'tag' => 'CashIns',
    'path' => 'entity/cashin/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'CashIn',
    'summary' => 'Получить CashIn',
    'source' => 'paths/documents/cashins/cashin-by-id.yaml',
  ),
  'getCashInList' => 
  array (
    'operationId' => 'getCashInList',
    'method' => 'GET',
    'tag' => 'CashIns',
    'path' => 'entity/cashin',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'CashInList',
    'summary' => 'Получить список CashIn',
    'source' => 'paths/documents/cashins/cashins.yaml',
  ),
  'getCashInMetadata' => 
  array (
    'operationId' => 'getCashInMetadata',
    'method' => 'GET',
    'tag' => 'CashIns',
    'path' => 'entity/cashin/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Метаданные CashIn',
    'source' => 'paths/documents/cashins/cashin-metadata.yaml',
  ),
  'getCashInMetadataAttribute' => 
  array (
    'operationId' => 'getCashInMetadataAttribute',
    'method' => 'GET',
    'tag' => 'CashIns',
    'path' => 'entity/cashin/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля CashIn',
    'source' => 'paths/documents/cashins/cashin-metadata-attribute.yaml',
  ),
  'getCashInMetadataAttributeById' => 
  array (
    'operationId' => 'getCashInMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'CashIns',
    'path' => 'entity/cashin/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Отдельное доп. поле CashIn',
    'source' => 'paths/documents/cashins/cashin-metadata-attribute-by-id.yaml',
  ),
  'getCashInMetadataStateById' => 
  array (
    'operationId' => 'getCashInMetadataStateById',
    'method' => 'GET',
    'tag' => 'CashIns',
    'path' => 'entity/cashin/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'State',
    'summary' => 'Отдельный статус CashIn',
    'source' => 'paths/documents/cashins/cashin-metadata-state-by-id.yaml',
  ),
  'getCashInTemplate' => 
  array (
    'operationId' => 'getCashInTemplate',
    'method' => 'PUT',
    'tag' => 'CashIns',
    'path' => 'entity/cashin/new',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => NULL,
    'responseSchema' => 'CashIn',
    'summary' => 'Шаблон CashIns',
    'source' => 'paths/documents/cashins/cashin-new.yaml',
  ),
  'getCashOutById' => 
  array (
    'operationId' => 'getCashOutById',
    'method' => 'GET',
    'tag' => 'CashOuts',
    'path' => 'entity/cashout/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'CashOut',
    'summary' => 'Получить CashOut',
    'source' => 'paths/documents/cashouts/cashout-by-id.yaml',
  ),
  'getCashOutList' => 
  array (
    'operationId' => 'getCashOutList',
    'method' => 'GET',
    'tag' => 'CashOuts',
    'path' => 'entity/cashout',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'CashOutList',
    'summary' => 'Получить список CashOut',
    'source' => 'paths/documents/cashouts/cashouts.yaml',
  ),
  'getCashOutMetadata' => 
  array (
    'operationId' => 'getCashOutMetadata',
    'method' => 'GET',
    'tag' => 'CashOuts',
    'path' => 'entity/cashout/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Метаданные CashOut',
    'source' => 'paths/documents/cashouts/cashout-metadata.yaml',
  ),
  'getCashOutMetadataAttribute' => 
  array (
    'operationId' => 'getCashOutMetadataAttribute',
    'method' => 'GET',
    'tag' => 'CashOuts',
    'path' => 'entity/cashout/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля CashOut',
    'source' => 'paths/documents/cashouts/cashout-metadata-attribute.yaml',
  ),
  'getCashOutMetadataAttributeById' => 
  array (
    'operationId' => 'getCashOutMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'CashOuts',
    'path' => 'entity/cashout/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Отдельное доп. поле CashOut',
    'source' => 'paths/documents/cashouts/cashout-metadata-attribute-by-id.yaml',
  ),
  'getCashOutMetadataStateById' => 
  array (
    'operationId' => 'getCashOutMetadataStateById',
    'method' => 'GET',
    'tag' => 'CashOuts',
    'path' => 'entity/cashout/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'State',
    'summary' => 'Отдельный статус CashOut',
    'source' => 'paths/documents/cashouts/cashout-metadata-state-by-id.yaml',
  ),
  'getCashOutTemplate' => 
  array (
    'operationId' => 'getCashOutTemplate',
    'method' => 'PUT',
    'tag' => 'CashOuts',
    'path' => 'entity/cashout/new',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => NULL,
    'responseSchema' => 'CashOut',
    'summary' => 'Шаблон CashOut',
    'source' => 'paths/documents/cashouts/cashout-new.yaml',
  ),
  'getCashierById' => 
  array (
    'operationId' => 'getCashierById',
    'method' => 'GET',
    'tag' => 'Cashiers',
    'path' => 'entity/retailstore/{retailStoreId}/cashiers/{id}',
    'pathParameters' => 
    array (
      0 => 'retailStoreId',
      1 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Cashier',
    'summary' => 'Получить Кассира',
    'source' => 'paths/dictionaries/cashiers/cashier-by-id.yaml',
  ),
  'getCashiers' => 
  array (
    'operationId' => 'getCashiers',
    'method' => 'GET',
    'tag' => 'Cashiers',
    'path' => 'entity/retailstore/{retailStoreId}/cashiers',
    'pathParameters' => 
    array (
      0 => 'retailStoreId',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'CashierList',
    'summary' => 'Получить Кассиров',
    'source' => 'paths/dictionaries/cashiers/cashiers.yaml',
  ),
  'getCommissionReportInById' => 
  array (
    'operationId' => 'getCommissionReportInById',
    'method' => 'GET',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'CommissionReportIn',
    'summary' => 'Получить CommissionReportIn по ID',
    'source' => 'paths/documents/commissionreportins/commissionreportin-by-id.yaml',
  ),
  'getCommissionReportInList' => 
  array (
    'operationId' => 'getCommissionReportInList',
    'method' => 'GET',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'CommissionReportInList',
    'summary' => 'Получить список CommissionReportIn',
    'source' => 'paths/documents/commissionreportins/commissionreportins.yaml',
  ),
  'getCommissionReportInMetadata' => 
  array (
    'operationId' => 'getCommissionReportInMetadata',
    'method' => 'GET',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Метаданные CommissionReportIn',
    'source' => 'paths/documents/commissionreportins/commissionreportin-metadata.yaml',
  ),
  'getCommissionReportInMetadataAttribute' => 
  array (
    'operationId' => 'getCommissionReportInMetadataAttribute',
    'method' => 'GET',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля CommissionReportIn',
    'source' => 'paths/documents/commissionreportins/commissionreportin-metadata-attribute.yaml',
  ),
  'getCommissionReportInMetadataAttributeById' => 
  array (
    'operationId' => 'getCommissionReportInMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Отдельное доп. поле CommissionReportIn',
    'source' => 'paths/documents/commissionreportins/commissionreportin-metadata-attribute-by-id.yaml',
  ),
  'getCommissionReportInMetadataStateById' => 
  array (
    'operationId' => 'getCommissionReportInMetadataStateById',
    'method' => 'GET',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'State',
    'summary' => 'Отдельный статус CommissionReportIn',
    'source' => 'paths/documents/commissionreportins/commissionreportin-metadata-state-by-id.yaml',
  ),
  'getCommissionReportInPositionById' => 
  array (
    'operationId' => 'getCommissionReportInPositionById',
    'method' => 'GET',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'CommissionReportInPosition',
    'summary' => 'Получить позицию CommissionReportIn',
    'source' => 'paths/documents/commissionreportins/commissionreportin-position-by-id.yaml',
  ),
  'getCommissionReportInPositions' => 
  array (
    'operationId' => 'getCommissionReportInPositions',
    'method' => 'GET',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'CommissionReportInPositionList',
    'summary' => 'Получить позиции CommissionReportIn',
    'source' => 'paths/documents/commissionreportins/commissionreportin-positions.yaml',
  ),
  'getCommissionReportInReturnedPositionById' => 
  array (
    'operationId' => 'getCommissionReportInReturnedPositionById',
    'method' => 'GET',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin/{id}/returntocommissionerpositions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'CommissionReportInReturnedPosition',
    'summary' => 'Получить позицию возврата на склад комиссионера',
    'source' => 'paths/documents/commissionreportins/commissionreportin-returntocommissionerposition-by-id.yaml',
  ),
  'getCommissionReportInReturnedPositions' => 
  array (
    'operationId' => 'getCommissionReportInReturnedPositions',
    'method' => 'GET',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin/{id}/returntocommissionerpositions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'CommissionReportInReturnedPosition',
    'summary' => 'Получить позиции возврата на склад комиссионера',
    'source' => 'paths/documents/commissionreportins/commissionreportin-returntocommissionerpositions.yaml',
  ),
  'getCommissionReportOutById' => 
  array (
    'operationId' => 'getCommissionReportOutById',
    'method' => 'GET',
    'tag' => 'CommissionReportOuts',
    'path' => 'entity/commissionreportout/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'CommissionReportOut',
    'summary' => 'Получить CommissionReportOut по ID',
    'source' => 'paths/documents/commissionreportouts/commissionreportout-by-id.yaml',
  ),
  'getCommissionReportOutFiles' => 
  array (
    'operationId' => 'getCommissionReportOutFiles',
    'method' => 'GET',
    'tag' => 'CommissionReportOuts',
    'path' => 'entity/commissionreportout/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'MetaList',
    'summary' => 'Получить файлы Выданного отчета комиссионера',
    'source' => 'paths/documents/commissionreportouts/commissionreportout-files.yaml',
  ),
  'getCommissionReportOutList' => 
  array (
    'operationId' => 'getCommissionReportOutList',
    'method' => 'GET',
    'tag' => 'CommissionReportOuts',
    'path' => 'entity/commissionreportout',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'CommissionReportOutList',
    'summary' => 'Получить список CommissionReportOut',
    'source' => 'paths/documents/commissionreportouts/commissionreportouts.yaml',
  ),
  'getCommissionReportOutMetadata' => 
  array (
    'operationId' => 'getCommissionReportOutMetadata',
    'method' => 'GET',
    'tag' => 'CommissionReportOuts',
    'path' => 'entity/commissionreportout/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Метаданные CommissionReportOut',
    'source' => 'paths/documents/commissionreportouts/commissionreportout-metadata.yaml',
  ),
  'getCommissionReportOutMetadataAttribute' => 
  array (
    'operationId' => 'getCommissionReportOutMetadataAttribute',
    'method' => 'GET',
    'tag' => 'CommissionReportOuts',
    'path' => 'entity/commissionreportout/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля CommissionReportOut',
    'source' => 'paths/documents/commissionreportouts/commissionreportout-metadata-attribute.yaml',
  ),
  'getCommissionReportOutMetadataAttributeById' => 
  array (
    'operationId' => 'getCommissionReportOutMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'CommissionReportOuts',
    'path' => 'entity/commissionreportout/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Отдельное доп. поле CommissionReportOut',
    'source' => 'paths/documents/commissionreportouts/commissionreportout-metadata-attribute-by-id.yaml',
  ),
  'getCommissionReportOutMetadataStateById' => 
  array (
    'operationId' => 'getCommissionReportOutMetadataStateById',
    'method' => 'GET',
    'tag' => 'CommissionReportOuts',
    'path' => 'entity/commissionreportout/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'State',
    'summary' => 'Отдельный статус CommissionReportOut',
    'source' => 'paths/documents/commissionreportouts/commissionreportout-metadata-state-by-id.yaml',
  ),
  'getCommissionReportOutPositionById' => 
  array (
    'operationId' => 'getCommissionReportOutPositionById',
    'method' => 'GET',
    'tag' => 'CommissionReportOuts',
    'path' => 'entity/commissionreportout/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'CommissionReportOutPosition',
    'summary' => 'Получить позицию CommissionReportOut',
    'source' => 'paths/documents/commissionreportouts/commissionreportout-position-by-id.yaml',
  ),
  'getCommissionReportOutPositions' => 
  array (
    'operationId' => 'getCommissionReportOutPositions',
    'method' => 'GET',
    'tag' => 'CommissionReportOuts',
    'path' => 'entity/commissionreportout/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'CommissionReportOutPosition',
    'summary' => 'Получить позиции CommissionReportOut',
    'source' => 'paths/documents/commissionreportouts/commissionreportout-positions.yaml',
  ),
  'getCompanySettings' => 
  array (
    'operationId' => 'getCompanySettings',
    'method' => 'GET',
    'tag' => 'CompanySettings',
    'path' => 'context/companysettings',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'CompanySettings',
    'summary' => 'Получить настройки компании',
    'source' => 'paths/dictionaries/companysettings/companysettings.yaml',
  ),
  'getCompanySettingsMetadata' => 
  array (
    'operationId' => 'getCompanySettingsMetadata',
    'method' => 'GET',
    'tag' => 'CompanySettings',
    'path' => 'context/companysettings/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'CompanySettingsMetadata',
    'summary' => 'Получить метаданные настроек компании',
    'source' => 'paths/dictionaries/companysettings/companysettings-metadata.yaml',
  ),
  'getConsignmentById' => 
  array (
    'operationId' => 'getConsignmentById',
    'method' => 'GET',
    'tag' => 'Consignments',
    'path' => 'entity/consignment/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Consignment',
    'summary' => 'Получить партию по ID',
    'source' => 'paths/dictionaries/consignments/consignment-by-id.yaml',
  ),
  'getConsignmentMetadata' => 
  array (
    'operationId' => 'getConsignmentMetadata',
    'method' => 'GET',
    'tag' => 'Consignments',
    'path' => 'entity/consignment/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Metadata',
    'summary' => 'Получить метаданные партий',
    'source' => 'paths/dictionaries/consignments/consignment-metadata.yaml',
  ),
  'getConsignmentMetadataAttributeById' => 
  array (
    'operationId' => 'getConsignmentMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'Consignments',
    'path' => 'entity/consignment/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Получить доп. поле партии по ID',
    'source' => 'paths/dictionaries/consignments/consignment-metadata-attribute-by-id.yaml',
  ),
  'getConsignmentMetadataAttributes' => 
  array (
    'operationId' => 'getConsignmentMetadataAttributes',
    'method' => 'GET',
    'tag' => 'Consignments',
    'path' => 'entity/consignment/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Получить доп. поля партий',
    'source' => 'paths/dictionaries/consignments/consignment-metadata-attribute.yaml',
  ),
  'getConsignments' => 
  array (
    'operationId' => 'getConsignments',
    'method' => 'GET',
    'tag' => 'Consignments',
    'path' => 'entity/consignment',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ConsignmentList',
    'summary' => 'Получить список партий',
    'source' => 'paths/dictionaries/consignments/consignments.yaml',
  ),
  'getContractById' => 
  array (
    'operationId' => 'getContractById',
    'method' => 'GET',
    'tag' => 'Contracts',
    'path' => 'entity/contract/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Contract',
    'summary' => 'Получить договор по ID',
    'source' => 'paths/dictionaries/contracts/contract-by-id.yaml',
  ),
  'getContractMetadata' => 
  array (
    'operationId' => 'getContractMetadata',
    'method' => 'GET',
    'tag' => 'Contracts',
    'path' => 'entity/contract/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Получить метаданные договоров',
    'source' => 'paths/dictionaries/contracts/contract-metadata.yaml',
  ),
  'getContractMetadataAttributeById' => 
  array (
    'operationId' => 'getContractMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'Contracts',
    'path' => 'entity/contract/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Получить доп. поле договора по ID',
    'source' => 'paths/dictionaries/contracts/contract-metadata-attribute-by-id.yaml',
  ),
  'getContractMetadataAttributes' => 
  array (
    'operationId' => 'getContractMetadataAttributes',
    'method' => 'GET',
    'tag' => 'Contracts',
    'path' => 'entity/contract/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Получить доп. поля договоров',
    'source' => 'paths/dictionaries/contracts/contract-metadata-attribute.yaml',
  ),
  'getContractMetadataStateById' => 
  array (
    'operationId' => 'getContractMetadataStateById',
    'method' => 'GET',
    'tag' => 'Contracts',
    'path' => 'entity/contract/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Отдельный статус Contracts',
    'source' => 'paths/dictionaries/contracts/contract-metadata-state-by-id.yaml',
  ),
  'getContracts' => 
  array (
    'operationId' => 'getContracts',
    'method' => 'GET',
    'tag' => 'Contracts',
    'path' => 'entity/contract',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ContractList',
    'summary' => 'Получить список договоров',
    'source' => 'paths/dictionaries/contracts/contracts.yaml',
  ),
  'getCounterparties' => 
  array (
    'operationId' => 'getCounterparties',
    'method' => 'GET',
    'tag' => 'Counterparties',
    'path' => 'entity/counterparty',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'CounterpartyList',
    'summary' => 'Получить список контрагентов',
    'source' => 'paths/dictionaries/counterparties/counterparties.yaml',
  ),
  'getCounterpartyAccountById' => 
  array (
    'operationId' => 'getCounterpartyAccountById',
    'method' => 'GET',
    'tag' => 'Counterparties',
    'path' => 'entity/counterparty/{id}/accounts/{accountId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'accountId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Account',
    'summary' => 'Получить счёт контрагента по ID',
    'source' => 'paths/dictionaries/counterparties/counterparty-account-by-id.yaml',
  ),
  'getCounterpartyAccounts' => 
  array (
    'operationId' => 'getCounterpartyAccounts',
    'method' => 'GET',
    'tag' => 'Counterparties',
    'path' => 'entity/counterparty/{id}/accounts',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'MetaList',
    'summary' => 'Получить счета контрагента',
    'source' => 'paths/dictionaries/counterparties/counterparty-accounts.yaml',
  ),
  'getCounterpartyById' => 
  array (
    'operationId' => 'getCounterpartyById',
    'method' => 'GET',
    'tag' => 'Counterparties',
    'path' => 'entity/counterparty/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Counterparty',
    'summary' => 'Получить контрагента по ID',
    'source' => 'paths/dictionaries/counterparties/counterparty-by-id.yaml',
  ),
  'getCounterpartyContactPersonById' => 
  array (
    'operationId' => 'getCounterpartyContactPersonById',
    'method' => 'GET',
    'tag' => 'Counterparties',
    'path' => 'entity/counterparty/{id}/contactpersons/{contactPersonId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'contactPersonId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ContactPerson',
    'summary' => 'Получить контактное лицо контрагента по ID',
    'source' => 'paths/dictionaries/counterparties/counterparty-contactperson-by-id.yaml',
  ),
  'getCounterpartyContactPersons' => 
  array (
    'operationId' => 'getCounterpartyContactPersons',
    'method' => 'GET',
    'tag' => 'Counterparties',
    'path' => 'entity/counterparty/{id}/contactpersons',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'MetaList',
    'summary' => 'Получить контактные лица контрагента',
    'source' => 'paths/dictionaries/counterparties/counterparty-contactpersons.yaml',
  ),
  'getCounterpartyFiles' => 
  array (
    'operationId' => 'getCounterpartyFiles',
    'method' => 'GET',
    'tag' => 'Counterparties',
    'path' => 'entity/counterparty/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'MetaList',
    'summary' => 'Получить файлы контрагента',
    'source' => 'paths/dictionaries/counterparties/counterparty-files.yaml',
  ),
  'getCounterpartyMetadata' => 
  array (
    'operationId' => 'getCounterpartyMetadata',
    'method' => 'GET',
    'tag' => 'Counterparties',
    'path' => 'entity/counterparty/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'CounterpartyMetadata',
    'summary' => 'Получить метаданные контрагентов',
    'source' => 'paths/dictionaries/counterparties/counterparty-metadata.yaml',
  ),
  'getCounterpartyNoteById' => 
  array (
    'operationId' => 'getCounterpartyNoteById',
    'method' => 'GET',
    'tag' => 'Counterparties',
    'path' => 'entity/counterparty/{id}/notes/{noteId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'noteId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Note',
    'summary' => 'Получить событие контрагента по ID',
    'source' => 'paths/dictionaries/counterparties/counterparty-note-by-id.yaml',
  ),
  'getCounterpartyNotes' => 
  array (
    'operationId' => 'getCounterpartyNotes',
    'method' => 'GET',
    'tag' => 'Counterparties',
    'path' => 'entity/counterparty/{id}/notes',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'MetaList',
    'summary' => 'Получить события контрагента',
    'source' => 'paths/dictionaries/counterparties/counterparty-notes.yaml',
  ),
  'getCountries' => 
  array (
    'operationId' => 'getCountries',
    'method' => 'GET',
    'tag' => 'Countries',
    'path' => 'entity/country',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'CountryList',
    'summary' => 'Получить список стран',
    'source' => 'paths/dictionaries/countries/countries.yaml',
  ),
  'getCountryById' => 
  array (
    'operationId' => 'getCountryById',
    'method' => 'GET',
    'tag' => 'Countries',
    'path' => 'entity/country/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Country',
    'summary' => 'Получить страну по id',
    'source' => 'paths/dictionaries/countries/country-by-id.yaml',
  ),
  'getCurrencies' => 
  array (
    'operationId' => 'getCurrencies',
    'method' => 'GET',
    'tag' => 'Currencies',
    'path' => 'entity/currency',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'CurrencyList',
    'summary' => 'Получить список валют',
    'source' => 'paths/dictionaries/currencies/currencies.yaml',
  ),
  'getCurrencyById' => 
  array (
    'operationId' => 'getCurrencyById',
    'method' => 'GET',
    'tag' => 'Currencies',
    'path' => 'entity/currency/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Currency',
    'summary' => 'Получить валюту по ID',
    'source' => 'paths/dictionaries/currencies/currency-by-id.yaml',
  ),
  'getCustomEntityElementById' => 
  array (
    'operationId' => 'getCustomEntityElementById',
    'method' => 'GET',
    'tag' => 'CustomEntities',
    'path' => 'entity/customentity/{metadataId}/{id}',
    'pathParameters' => 
    array (
      0 => 'metadataId',
      1 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'CustomEntityElement',
    'summary' => 'Получить элемент пользовательского справочника',
    'source' => 'paths/dictionaries/customentities/customentity-element-by-id.yaml',
  ),
  'getCustomEntityElements' => 
  array (
    'operationId' => 'getCustomEntityElements',
    'method' => 'GET',
    'tag' => 'CustomEntities',
    'path' => 'entity/customentity/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'CustomEntityElementList',
    'summary' => 'Получить элементы пользовательского справочника',
    'source' => 'paths/dictionaries/customentities/customentity-by-id.yaml',
  ),
  'getCustomEntityMetadata' => 
  array (
    'operationId' => 'getCustomEntityMetadata',
    'method' => 'GET',
    'tag' => 'CustomEntities',
    'path' => 'entity/customentity/{id}/metadata',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'CustomEntityMetadata',
    'summary' => 'Метаданные пользовательского справочника',
    'source' => 'paths/dictionaries/customentities/customentity-metadata.yaml',
  ),
  'getCustomerOrderById' => 
  array (
    'operationId' => 'getCustomerOrderById',
    'method' => 'GET',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'CustomerOrder',
    'summary' => 'Получить CustomerOrders',
    'source' => 'paths/documents/customerorders/customerorder-by-id.yaml',
  ),
  'getCustomerOrderList' => 
  array (
    'operationId' => 'getCustomerOrderList',
    'method' => 'GET',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'expand',
      4 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'CustomerOrderList',
    'summary' => 'Получить список CustomerOrders',
    'source' => 'paths/documents/customerorders/customerorders.yaml',
  ),
  'getCustomerOrderMetadata' => 
  array (
    'operationId' => 'getCustomerOrderMetadata',
    'method' => 'GET',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Метаданные CustomerOrders',
    'source' => 'paths/documents/customerorders/customerorder-metadata.yaml',
  ),
  'getCustomerOrderMetadataAttribute' => 
  array (
    'operationId' => 'getCustomerOrderMetadataAttribute',
    'method' => 'GET',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля CustomerOrder',
    'source' => 'paths/documents/customerorders/customerorder-metadata-attribute.yaml',
  ),
  'getCustomerOrderMetadataAttributeById' => 
  array (
    'operationId' => 'getCustomerOrderMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Отдельное доп. поле CustomerOrder',
    'source' => 'paths/documents/customerorders/customerorder-metadata-attribute-by-id.yaml',
  ),
  'getCustomerOrderMetadataStateById' => 
  array (
    'operationId' => 'getCustomerOrderMetadataStateById',
    'method' => 'GET',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'State',
    'summary' => 'Отдельный статус CustomerOrder',
    'source' => 'paths/documents/customerorders/customerorder-metadata-state-by-id.yaml',
  ),
  'getCustomerOrderNoteById' => 
  array (
    'operationId' => 'getCustomerOrderNoteById',
    'method' => 'GET',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder/{id}/notes/{noteId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'noteId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'EventNote',
    'summary' => 'Получить Событие Заказа покупателя по ID',
    'source' => 'paths/documents/customerorders/customerorder-note-by-id.yaml',
  ),
  'getCustomerOrderNotes' => 
  array (
    'operationId' => 'getCustomerOrderNotes',
    'method' => 'GET',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder/{id}/notes',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'EventNoteList',
    'summary' => 'Получить список Событий Заказа покупателя',
    'source' => 'paths/documents/customerorders/customerorder-notes.yaml',
  ),
  'getCustomerOrderPositionById' => 
  array (
    'operationId' => 'getCustomerOrderPositionById',
    'method' => 'GET',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'CustomerOrderPosition',
    'summary' => 'Получить позицию CustomerOrders',
    'source' => 'paths/documents/customerorders/customerorder-position-by-id.yaml',
  ),
  'getCustomerOrderPositions' => 
  array (
    'operationId' => 'getCustomerOrderPositions',
    'method' => 'GET',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
      3 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'CustomerOrderPositionList',
    'summary' => 'Получить позиции CustomerOrders',
    'source' => 'paths/documents/customerorders/customerorder-positions.yaml',
  ),
  'getCustomerOrderTemplate' => 
  array (
    'operationId' => 'getCustomerOrderTemplate',
    'method' => 'PUT',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder/new',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => NULL,
    'responseSchema' => 'CustomerOrder',
    'summary' => 'Шаблон CustomerOrders',
    'source' => 'paths/documents/customerorders/customerorder-new.yaml',
  ),
  'getDefaultPriceType' => 
  array (
    'operationId' => 'getDefaultPriceType',
    'method' => 'GET',
    'tag' => 'PriceTypes',
    'path' => 'context/companysettings/pricetype/default',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'PriceType',
    'summary' => 'Получить тип цены по умолчанию',
    'source' => 'paths/dictionaries/pricetypes/pricetype-default.yaml',
  ),
  'getDemandById' => 
  array (
    'operationId' => 'getDemandById',
    'method' => 'GET',
    'tag' => 'Demands',
    'path' => 'entity/demand/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Demand',
    'summary' => 'Получить Отгрузку',
    'source' => 'paths/documents/demands/demand-by-id.yaml',
  ),
  'getDemandList' => 
  array (
    'operationId' => 'getDemandList',
    'method' => 'GET',
    'tag' => 'Demands',
    'path' => 'entity/demand',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'expand',
      4 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DemandList',
    'summary' => 'Получить список Отгрузок',
    'source' => 'paths/documents/demands/demands.yaml',
  ),
  'getDemandMetadata' => 
  array (
    'operationId' => 'getDemandMetadata',
    'method' => 'GET',
    'tag' => 'Demands',
    'path' => 'entity/demand/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Метаданные Отгрузок',
    'source' => 'paths/documents/demands/demand-metadata.yaml',
  ),
  'getDemandMetadataAttribute' => 
  array (
    'operationId' => 'getDemandMetadataAttribute',
    'method' => 'GET',
    'tag' => 'Demands',
    'path' => 'entity/demand/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля Отгрузки',
    'source' => 'paths/documents/demands/demand-metadata-attribute.yaml',
  ),
  'getDemandMetadataAttributeById' => 
  array (
    'operationId' => 'getDemandMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'Demands',
    'path' => 'entity/demand/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Отдельное доп. поле Отгрузки',
    'source' => 'paths/documents/demands/demand-metadata-attribute-by-id.yaml',
  ),
  'getDemandMetadataStateById' => 
  array (
    'operationId' => 'getDemandMetadataStateById',
    'method' => 'GET',
    'tag' => 'Demands',
    'path' => 'entity/demand/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'State',
    'summary' => 'Отдельный статус Отгрузки',
    'source' => 'paths/documents/demands/demand-metadata-state-by-id.yaml',
  ),
  'getDemandPositionById' => 
  array (
    'operationId' => 'getDemandPositionById',
    'method' => 'GET',
    'tag' => 'Demands',
    'path' => 'entity/demand/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DemandPosition',
    'summary' => 'Получить позицию Отгрузки',
    'source' => 'paths/documents/demands/demand-position-by-id.yaml',
  ),
  'getDemandPositions' => 
  array (
    'operationId' => 'getDemandPositions',
    'method' => 'GET',
    'tag' => 'Demands',
    'path' => 'entity/demand/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
      3 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DemandPositionList',
    'summary' => 'Получить позиции Отгрузки',
    'source' => 'paths/documents/demands/demand-positions.yaml',
  ),
  'getDemandTemplate' => 
  array (
    'operationId' => 'getDemandTemplate',
    'method' => 'PUT',
    'tag' => 'Demands',
    'path' => 'entity/demand/new',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => NULL,
    'responseSchema' => 'Demand',
    'summary' => 'Шаблон Отгрузки',
    'source' => 'paths/documents/demands/demand-new.yaml',
  ),
  'getDiscounts' => 
  array (
    'operationId' => 'getDiscounts',
    'method' => 'GET',
    'tag' => 'Discounts',
    'path' => 'entity/discount',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DiscountList',
    'summary' => 'Получить список скидок',
    'source' => 'paths/dictionaries/discounts/discounts.yaml',
  ),
  'getEmissionOrderById' => 
  array (
    'operationId' => 'getEmissionOrderById',
    'method' => 'GET',
    'tag' => 'EmissionOrders',
    'path' => 'entity/emissionorder/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'EmissionOrder',
    'summary' => 'Получить Заказ кодов маркировки',
    'source' => 'paths/documents/emissionorders/emissionorder-by-id.yaml',
  ),
  'getEmissionOrderList' => 
  array (
    'operationId' => 'getEmissionOrderList',
    'method' => 'GET',
    'tag' => 'EmissionOrders',
    'path' => 'entity/emissionorder',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
      3 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'EmissionOrderList',
    'summary' => 'Получить список Заказов кодов маркировки',
    'source' => 'paths/documents/emissionorders/emissionorders.yaml',
  ),
  'getEmissionOrderMetadata' => 
  array (
    'operationId' => 'getEmissionOrderMetadata',
    'method' => 'GET',
    'tag' => 'EmissionOrders',
    'path' => 'entity/emissionorder/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Метаданные Заказов кодов маркировки',
    'source' => 'paths/documents/emissionorders/emissionorder-metadata.yaml',
  ),
  'getEmissionOrderMetadataStateById' => 
  array (
    'operationId' => 'getEmissionOrderMetadataStateById',
    'method' => 'GET',
    'tag' => 'EmissionOrders',
    'path' => 'entity/emissionorder/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'State',
    'summary' => 'Отдельный статус Заказа кодов маркировки',
    'source' => 'paths/documents/emissionorders/emissionorder-metadata-state-by-id.yaml',
  ),
  'getEmissionOrderPositionById' => 
  array (
    'operationId' => 'getEmissionOrderPositionById',
    'method' => 'GET',
    'tag' => 'EmissionOrders',
    'path' => 'entity/emissionorder/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'EmissionOrderPosition',
    'summary' => 'Получить позицию Заказа кодов маркировки',
    'source' => 'paths/documents/emissionorders/emissionorder-position-by-id.yaml',
  ),
  'getEmissionOrderPositions' => 
  array (
    'operationId' => 'getEmissionOrderPositions',
    'method' => 'GET',
    'tag' => 'EmissionOrders',
    'path' => 'entity/emissionorder/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
      3 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'EmissionOrderPositionList',
    'summary' => 'Получить позиции Заказа кодов маркировки',
    'source' => 'paths/documents/emissionorders/emissionorder-positions.yaml',
  ),
  'getEmployeeById' => 
  array (
    'operationId' => 'getEmployeeById',
    'method' => 'GET',
    'tag' => 'Employees',
    'path' => 'entity/employee/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Employee',
    'summary' => 'Получить сотрудника по ID',
    'source' => 'paths/dictionaries/employees/employee-by-id.yaml',
  ),
  'getEmployeeMetadata' => 
  array (
    'operationId' => 'getEmployeeMetadata',
    'method' => 'GET',
    'tag' => 'Employees',
    'path' => 'entity/employee/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Metadata',
    'summary' => 'Получить метаданные товаров',
    'source' => 'paths/common/metadata/metadata-employee.yaml',
  ),
  'getEmployeeSecurity' => 
  array (
    'operationId' => 'getEmployeeSecurity',
    'method' => 'GET',
    'tag' => 'Employees',
    'path' => 'entity/employee/{id}/security',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'EmployeeSecurity',
    'summary' => 'Получить права сотрудника',
    'source' => 'paths/dictionaries/employees/employee-security.yaml',
  ),
  'getEmployees' => 
  array (
    'operationId' => 'getEmployees',
    'method' => 'GET',
    'tag' => 'Employees',
    'path' => 'entity/employee',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'EmployeeList',
    'summary' => 'Получить список сотрудников',
    'source' => 'paths/dictionaries/employees/employees.yaml',
  ),
  'getEnterById' => 
  array (
    'operationId' => 'getEnterById',
    'method' => 'GET',
    'tag' => 'Enters',
    'path' => 'entity/enter/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Enter',
    'summary' => 'Получить Оприходование',
    'source' => 'paths/documents/enters/enter-by-id.yaml',
  ),
  'getEnterFiles' => 
  array (
    'operationId' => 'getEnterFiles',
    'method' => 'GET',
    'tag' => 'Enters',
    'path' => 'entity/enter/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'MetaList',
    'summary' => 'Получить файлы Оприходования',
    'source' => 'paths/documents/enters/enter-files.yaml',
  ),
  'getEnterList' => 
  array (
    'operationId' => 'getEnterList',
    'method' => 'GET',
    'tag' => 'Enters',
    'path' => 'entity/enter',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'EnterList',
    'summary' => 'Получить список Оприходований',
    'source' => 'paths/documents/enters/enters.yaml',
  ),
  'getEnterMetadata' => 
  array (
    'operationId' => 'getEnterMetadata',
    'method' => 'GET',
    'tag' => 'Enters',
    'path' => 'entity/enter/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Метаданные Оприходований',
    'source' => 'paths/documents/enters/enter-metadata.yaml',
  ),
  'getEnterMetadataAttribute' => 
  array (
    'operationId' => 'getEnterMetadataAttribute',
    'method' => 'GET',
    'tag' => 'Enters',
    'path' => 'entity/enter/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля Оприходований',
    'source' => 'paths/documents/enters/enter-metadata-attribute.yaml',
  ),
  'getEnterMetadataAttributeById' => 
  array (
    'operationId' => 'getEnterMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'Enters',
    'path' => 'entity/enter/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Отдельное доп. поле Оприходований',
    'source' => 'paths/documents/enters/enter-metadata-attribute-by-id.yaml',
  ),
  'getEnterMetadataStateById' => 
  array (
    'operationId' => 'getEnterMetadataStateById',
    'method' => 'GET',
    'tag' => 'Enters',
    'path' => 'entity/enter/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'State',
    'summary' => 'Отдельный статус Оприходования',
    'source' => 'paths/documents/enters/enter-metadata-state-by-id.yaml',
  ),
  'getEnterPositionById' => 
  array (
    'operationId' => 'getEnterPositionById',
    'method' => 'GET',
    'tag' => 'Enters',
    'path' => 'entity/enter/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'EnterPosition',
    'summary' => 'Получить позицию Оприходования',
    'source' => 'paths/documents/enters/enter-position-by-id.yaml',
  ),
  'getEnterPositions' => 
  array (
    'operationId' => 'getEnterPositions',
    'method' => 'GET',
    'tag' => 'Enters',
    'path' => 'entity/enter/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'EnterPositionList',
    'summary' => 'Получить позиции Оприходования',
    'source' => 'paths/documents/enters/enter-positions.yaml',
  ),
  'getEnterTemplate' => 
  array (
    'operationId' => 'getEnterTemplate',
    'method' => 'PUT',
    'tag' => 'Enters',
    'path' => 'entity/enter/new',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => NULL,
    'responseSchema' => 'Enter',
    'summary' => 'Шаблон Оприходования',
    'source' => 'paths/documents/enters/enter-new.yaml',
  ),
  'getExpenseItemById' => 
  array (
    'operationId' => 'getExpenseItemById',
    'method' => 'GET',
    'tag' => 'ExpenseItems',
    'path' => 'entity/expenseitem/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ExpenseItem',
    'summary' => 'Получить статью расходов по ID',
    'source' => 'paths/dictionaries/expenseitems/expenseitem-by-id.yaml',
  ),
  'getExpenseItems' => 
  array (
    'operationId' => 'getExpenseItems',
    'method' => 'GET',
    'tag' => 'ExpenseItems',
    'path' => 'entity/expenseitem',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ExpenseItemList',
    'summary' => 'Получить список статей расходов',
    'source' => 'paths/dictionaries/expenseitems/expenseitems.yaml',
  ),
  'getFactureInById' => 
  array (
    'operationId' => 'getFactureInById',
    'method' => 'GET',
    'tag' => 'FactureIns',
    'path' => 'entity/facturein/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'FactureIn',
    'summary' => 'Получить Счет-фактуру полученный',
    'source' => 'paths/documents/factureins/facturein-by-id.yaml',
  ),
  'getFactureInMetadata' => 
  array (
    'operationId' => 'getFactureInMetadata',
    'method' => 'GET',
    'tag' => 'FactureIns',
    'path' => 'entity/facturein/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Метаданные Счетов-фактур полученных',
    'source' => 'paths/documents/factureins/facturein-metadata.yaml',
  ),
  'getFactureInMetadataAttributeById' => 
  array (
    'operationId' => 'getFactureInMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'FactureIns',
    'path' => 'entity/facturein/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Отдельное доп. поле Счета-фактуры полученного',
    'source' => 'paths/documents/factureins/facturein-metadata-attribute-by-id.yaml',
  ),
  'getFactureInMetadataAttributes' => 
  array (
    'operationId' => 'getFactureInMetadataAttributes',
    'method' => 'GET',
    'tag' => 'FactureIns',
    'path' => 'entity/facturein/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля Счетов-фактур полученных',
    'source' => 'paths/documents/factureins/facturein-metadata-attribute.yaml',
  ),
  'getFactureInMetadataStateById' => 
  array (
    'operationId' => 'getFactureInMetadataStateById',
    'method' => 'GET',
    'tag' => 'FactureIns',
    'path' => 'entity/facturein/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'State',
    'summary' => 'Отдельный статус Счета-фактуры полученного',
    'source' => 'paths/documents/factureins/facturein-metadata-state-by-id.yaml',
  ),
  'getFactureInTemplate' => 
  array (
    'operationId' => 'getFactureInTemplate',
    'method' => 'PUT',
    'tag' => 'FactureIns',
    'path' => 'entity/facturein/new',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => NULL,
    'responseSchema' => 'FactureIn',
    'summary' => 'Шаблон Счета-фактуры полученного',
    'source' => 'paths/documents/factureins/facturein-new.yaml',
  ),
  'getFactureIns' => 
  array (
    'operationId' => 'getFactureIns',
    'method' => 'GET',
    'tag' => 'FactureIns',
    'path' => 'entity/facturein',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'FactureInList',
    'summary' => 'Получить список Счетов-фактур полученных',
    'source' => 'paths/documents/factureins/factureins.yaml',
  ),
  'getFactureOutById' => 
  array (
    'operationId' => 'getFactureOutById',
    'method' => 'GET',
    'tag' => 'FactureOuts',
    'path' => 'entity/factureout/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'FactureOut',
    'summary' => 'Получить Счет-фактуру выданный',
    'source' => 'paths/documents/factureouts/factureout-by-id.yaml',
  ),
  'getFactureOutMetadata' => 
  array (
    'operationId' => 'getFactureOutMetadata',
    'method' => 'GET',
    'tag' => 'FactureOuts',
    'path' => 'entity/factureout/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Метаданные Счетов-фактур выданных',
    'source' => 'paths/documents/factureouts/factureout-metadata.yaml',
  ),
  'getFactureOutMetadataAttributeById' => 
  array (
    'operationId' => 'getFactureOutMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'FactureOuts',
    'path' => 'entity/factureout/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Отдельное доп. поле Счета-фактуры выданного',
    'source' => 'paths/documents/factureouts/factureout-metadata-attribute-by-id.yaml',
  ),
  'getFactureOutMetadataAttributes' => 
  array (
    'operationId' => 'getFactureOutMetadataAttributes',
    'method' => 'GET',
    'tag' => 'FactureOuts',
    'path' => 'entity/factureout/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля Счетов-фактур выданных',
    'source' => 'paths/documents/factureouts/factureout-metadata-attribute.yaml',
  ),
  'getFactureOutMetadataStateById' => 
  array (
    'operationId' => 'getFactureOutMetadataStateById',
    'method' => 'GET',
    'tag' => 'FactureOuts',
    'path' => 'entity/factureout/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'State',
    'summary' => 'Отдельный статус Счета-фактуры выданного',
    'source' => 'paths/documents/factureouts/factureout-metadata-state-by-id.yaml',
  ),
  'getFactureOutTemplate' => 
  array (
    'operationId' => 'getFactureOutTemplate',
    'method' => 'PUT',
    'tag' => 'FactureOuts',
    'path' => 'entity/factureout/new',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => NULL,
    'responseSchema' => 'FactureOut',
    'summary' => 'Шаблон Счета-фактуры выданного',
    'source' => 'paths/documents/factureouts/factureout-new.yaml',
  ),
  'getFactureOuts' => 
  array (
    'operationId' => 'getFactureOuts',
    'method' => 'GET',
    'tag' => 'FactureOuts',
    'path' => 'entity/factureout',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'FactureOutList',
    'summary' => 'Получить список Счетов-фактур выданных',
    'source' => 'paths/documents/factureouts/factureouts.yaml',
  ),
  'getGroupById' => 
  array (
    'operationId' => 'getGroupById',
    'method' => 'GET',
    'tag' => 'Groups',
    'path' => 'entity/group/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Group',
    'summary' => 'Получить группу по ID',
    'source' => 'paths/dictionaries/groups/group-by-id.yaml',
  ),
  'getGroups' => 
  array (
    'operationId' => 'getGroups',
    'method' => 'GET',
    'tag' => 'Groups',
    'path' => 'entity/group',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'GroupList',
    'summary' => 'Получить список групп',
    'source' => 'paths/dictionaries/groups/groups.yaml',
  ),
  'getInternalOrderById' => 
  array (
    'operationId' => 'getInternalOrderById',
    'method' => 'GET',
    'tag' => 'InternalOrders',
    'path' => 'entity/internalorder/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'InternalOrder',
    'summary' => 'Получить InternalOrder',
    'source' => 'paths/documents/internalorders/internalorder-by-id.yaml',
  ),
  'getInternalOrderList' => 
  array (
    'operationId' => 'getInternalOrderList',
    'method' => 'GET',
    'tag' => 'InternalOrders',
    'path' => 'entity/internalorder',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'InternalOrderList',
    'summary' => 'Получить список InternalOrder',
    'source' => 'paths/documents/internalorders/internalorders.yaml',
  ),
  'getInternalOrderMetadata' => 
  array (
    'operationId' => 'getInternalOrderMetadata',
    'method' => 'GET',
    'tag' => 'InternalOrders',
    'path' => 'entity/internalorder/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Метаданные InternalOrder',
    'source' => 'paths/documents/internalorders/internalorder-metadata.yaml',
  ),
  'getInternalOrderMetadataAttribute' => 
  array (
    'operationId' => 'getInternalOrderMetadataAttribute',
    'method' => 'GET',
    'tag' => 'InternalOrders',
    'path' => 'entity/internalorder/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля InternalOrder',
    'source' => 'paths/documents/internalorders/internalorder-metadata-attribute.yaml',
  ),
  'getInternalOrderMetadataAttributeById' => 
  array (
    'operationId' => 'getInternalOrderMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'InternalOrders',
    'path' => 'entity/internalorder/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Отдельное доп. поле InternalOrder',
    'source' => 'paths/documents/internalorders/internalorder-metadata-attribute-by-id.yaml',
  ),
  'getInternalOrderMetadataStateById' => 
  array (
    'operationId' => 'getInternalOrderMetadataStateById',
    'method' => 'GET',
    'tag' => 'InternalOrders',
    'path' => 'entity/internalorder/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'State',
    'summary' => 'Отдельный статус InternalOrder',
    'source' => 'paths/documents/internalorders/internalorder-metadata-state-by-id.yaml',
  ),
  'getInternalOrderPositionById' => 
  array (
    'operationId' => 'getInternalOrderPositionById',
    'method' => 'GET',
    'tag' => 'InternalOrders',
    'path' => 'entity/internalorder/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'InternalOrderPosition',
    'summary' => 'Получить позицию InternalOrder',
    'source' => 'paths/documents/internalorders/internalorder-position-by-id.yaml',
  ),
  'getInternalOrderPositions' => 
  array (
    'operationId' => 'getInternalOrderPositions',
    'method' => 'GET',
    'tag' => 'InternalOrders',
    'path' => 'entity/internalorder/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'InternalOrderPositionList',
    'summary' => 'Получить позиции InternalOrder',
    'source' => 'paths/documents/internalorders/internalorder-positions.yaml',
  ),
  'getInternalOrderTemplate' => 
  array (
    'operationId' => 'getInternalOrderTemplate',
    'method' => 'PUT',
    'tag' => 'InternalOrders',
    'path' => 'entity/internalorder/new',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => NULL,
    'responseSchema' => 'InternalOrder',
    'summary' => 'Шаблон InternalOrder',
    'source' => 'paths/documents/internalorders/internalorder-new.yaml',
  ),
  'getInventoryById' => 
  array (
    'operationId' => 'getInventoryById',
    'method' => 'GET',
    'tag' => 'Inventories',
    'path' => 'entity/inventory/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Inventory',
    'summary' => 'Получить Инвентаризацию с указанным id',
    'source' => 'paths/documents/inventories/inventory-by-id.yaml',
  ),
  'getInventoryFiles' => 
  array (
    'operationId' => 'getInventoryFiles',
    'method' => 'GET',
    'tag' => 'Inventories',
    'path' => 'entity/inventory/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'MetaList',
    'summary' => 'Получить файлы Инвентаризации',
    'source' => 'paths/documents/inventories/inventory-files.yaml',
  ),
  'getInventoryList' => 
  array (
    'operationId' => 'getInventoryList',
    'method' => 'GET',
    'tag' => 'Inventories',
    'path' => 'entity/inventory',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'InventoryList',
    'summary' => 'Получить список Инвентаризаций',
    'source' => 'paths/documents/inventories/inventories.yaml',
  ),
  'getInventoryMetadata' => 
  array (
    'operationId' => 'getInventoryMetadata',
    'method' => 'GET',
    'tag' => 'Inventories',
    'path' => 'entity/inventory/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Метаданные Инвентаризаций',
    'source' => 'paths/documents/inventories/inventory-metadata.yaml',
  ),
  'getInventoryMetadataAttribute' => 
  array (
    'operationId' => 'getInventoryMetadataAttribute',
    'method' => 'GET',
    'tag' => 'Inventories',
    'path' => 'entity/inventory/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля Инвентаризаций',
    'source' => 'paths/documents/inventories/inventory-metadata-attribute.yaml',
  ),
  'getInventoryMetadataAttributeById' => 
  array (
    'operationId' => 'getInventoryMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'Inventories',
    'path' => 'entity/inventory/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Отдельное доп. поле Инвентаризаций',
    'source' => 'paths/documents/inventories/inventory-metadata-attribute-by-id.yaml',
  ),
  'getInventoryMetadataStateById' => 
  array (
    'operationId' => 'getInventoryMetadataStateById',
    'method' => 'GET',
    'tag' => 'Inventories',
    'path' => 'entity/inventory/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'State',
    'summary' => 'Отдельный статус Инвентаризации',
    'source' => 'paths/documents/inventories/inventory-metadata-state-by-id.yaml',
  ),
  'getInventoryPositionById' => 
  array (
    'operationId' => 'getInventoryPositionById',
    'method' => 'GET',
    'tag' => 'Inventories',
    'path' => 'entity/inventory/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'InventoryPosition',
    'summary' => 'Получить позицию Инвентаризации',
    'source' => 'paths/documents/inventories/inventory-position-by-id.yaml',
  ),
  'getInventoryPositions' => 
  array (
    'operationId' => 'getInventoryPositions',
    'method' => 'GET',
    'tag' => 'Inventories',
    'path' => 'entity/inventory/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'InventoryPositionList',
    'summary' => 'Получить позиции Инвентаризации',
    'source' => 'paths/documents/inventories/inventory-positions.yaml',
  ),
  'getInventoryTemplate' => 
  array (
    'operationId' => 'getInventoryTemplate',
    'method' => 'PUT',
    'tag' => 'Inventories',
    'path' => 'entity/inventory/new',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => NULL,
    'responseSchema' => 'Inventory',
    'summary' => 'Шаблон Инвентаризации',
    'source' => 'paths/documents/inventories/inventory-new.yaml',
  ),
  'getInvoiceInById' => 
  array (
    'operationId' => 'getInvoiceInById',
    'method' => 'GET',
    'tag' => 'InvoiceIns',
    'path' => 'entity/invoicein/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'InvoiceIn',
    'summary' => 'Получить Счет поставщику',
    'source' => 'paths/documents/invoiceins/invoicein-by-id.yaml',
  ),
  'getInvoiceInFile' => 
  array (
    'operationId' => 'getInvoiceInFile',
    'method' => 'GET',
    'tag' => 'InvoiceIns',
    'path' => 'entity/invoicein/{id}/files/{fileId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'File',
    'summary' => 'Получить файл Счета поставщику',
    'source' => 'paths/documents/invoiceins/invoicein-file-by-id.yaml',
  ),
  'getInvoiceInFiles' => 
  array (
    'operationId' => 'getInvoiceInFiles',
    'method' => 'GET',
    'tag' => 'InvoiceIns',
    'path' => 'entity/invoicein/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'MetaList',
    'summary' => 'Получить файлы Счета поставщику',
    'source' => 'paths/documents/invoiceins/invoicein-files.yaml',
  ),
  'getInvoiceInList' => 
  array (
    'operationId' => 'getInvoiceInList',
    'method' => 'GET',
    'tag' => 'InvoiceIns',
    'path' => 'entity/invoicein',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'expand',
      4 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'InvoiceInList',
    'summary' => 'Получить список Счетов поставщикам',
    'source' => 'paths/documents/invoiceins/invoiceins.yaml',
  ),
  'getInvoiceInMetadata' => 
  array (
    'operationId' => 'getInvoiceInMetadata',
    'method' => 'GET',
    'tag' => 'InvoiceIns',
    'path' => 'entity/invoicein/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Метаданные Счетов поставщикам',
    'source' => 'paths/documents/invoiceins/invoicein-metadata.yaml',
  ),
  'getInvoiceInMetadataAttribute' => 
  array (
    'operationId' => 'getInvoiceInMetadataAttribute',
    'method' => 'GET',
    'tag' => 'InvoiceIns',
    'path' => 'entity/invoicein/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля InvoiceIn',
    'source' => 'paths/documents/invoiceins/invoicein-metadata-attribute.yaml',
  ),
  'getInvoiceInMetadataAttributeById' => 
  array (
    'operationId' => 'getInvoiceInMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'InvoiceIns',
    'path' => 'entity/invoicein/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Отдельное доп. поле InvoiceIn',
    'source' => 'paths/documents/invoiceins/invoicein-metadata-attribute-by-id.yaml',
  ),
  'getInvoiceInMetadataStateById' => 
  array (
    'operationId' => 'getInvoiceInMetadataStateById',
    'method' => 'GET',
    'tag' => 'InvoiceIns',
    'path' => 'entity/invoicein/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'State',
    'summary' => 'Отдельный статус InvoiceIn',
    'source' => 'paths/documents/invoiceins/invoicein-metadata-state-by-id.yaml',
  ),
  'getInvoiceInPositionById' => 
  array (
    'operationId' => 'getInvoiceInPositionById',
    'method' => 'GET',
    'tag' => 'InvoiceIns',
    'path' => 'entity/invoicein/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'InvoiceInPosition',
    'summary' => 'Получить позицию Счета поставщику',
    'source' => 'paths/documents/invoiceins/invoicein-position-by-id.yaml',
  ),
  'getInvoiceInPositions' => 
  array (
    'operationId' => 'getInvoiceInPositions',
    'method' => 'GET',
    'tag' => 'InvoiceIns',
    'path' => 'entity/invoicein/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
      3 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'InvoiceInPositionList',
    'summary' => 'Получить позиции Счета поставщику',
    'source' => 'paths/documents/invoiceins/invoicein-positions.yaml',
  ),
  'getInvoiceInTemplate' => 
  array (
    'operationId' => 'getInvoiceInTemplate',
    'method' => 'PUT',
    'tag' => 'InvoiceIns',
    'path' => 'entity/invoicein/new',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => NULL,
    'responseSchema' => 'InvoiceIn',
    'summary' => 'Шаблон Счета поставщику',
    'source' => 'paths/documents/invoiceins/invoicein-new.yaml',
  ),
  'getInvoiceOutById' => 
  array (
    'operationId' => 'getInvoiceOutById',
    'method' => 'GET',
    'tag' => 'InvoiceOuts',
    'path' => 'entity/invoiceout/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'InvoiceOut',
    'summary' => 'Получить Счет покупателю',
    'source' => 'paths/documents/invoiceouts/invoiceout-by-id.yaml',
  ),
  'getInvoiceOutFile' => 
  array (
    'operationId' => 'getInvoiceOutFile',
    'method' => 'GET',
    'tag' => 'InvoiceOuts',
    'path' => 'entity/invoiceout/{id}/files/{fileId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'File',
    'summary' => 'Получить файл Счета покупателю',
    'source' => 'paths/documents/invoiceouts/invoiceout-file-by-id.yaml',
  ),
  'getInvoiceOutFiles' => 
  array (
    'operationId' => 'getInvoiceOutFiles',
    'method' => 'GET',
    'tag' => 'InvoiceOuts',
    'path' => 'entity/invoiceout/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'MetaList',
    'summary' => 'Получить файлы Счета покупателю',
    'source' => 'paths/documents/invoiceouts/invoiceout-files.yaml',
  ),
  'getInvoiceOutList' => 
  array (
    'operationId' => 'getInvoiceOutList',
    'method' => 'GET',
    'tag' => 'InvoiceOuts',
    'path' => 'entity/invoiceout',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'expand',
      4 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'InvoiceOutList',
    'summary' => 'Получить список Счетов покупателям',
    'source' => 'paths/documents/invoiceouts/invoiceouts.yaml',
  ),
  'getInvoiceOutMetadata' => 
  array (
    'operationId' => 'getInvoiceOutMetadata',
    'method' => 'GET',
    'tag' => 'InvoiceOuts',
    'path' => 'entity/invoiceout/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Метаданные Счетов покупателям',
    'source' => 'paths/documents/invoiceouts/invoiceout-metadata.yaml',
  ),
  'getInvoiceOutMetadataAttribute' => 
  array (
    'operationId' => 'getInvoiceOutMetadataAttribute',
    'method' => 'GET',
    'tag' => 'InvoiceOuts',
    'path' => 'entity/invoiceout/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля InvoiceOut',
    'source' => 'paths/documents/invoiceouts/invoiceout-metadata-attribute.yaml',
  ),
  'getInvoiceOutMetadataAttributeById' => 
  array (
    'operationId' => 'getInvoiceOutMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'InvoiceOuts',
    'path' => 'entity/invoiceout/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Отдельное доп. поле InvoiceOut',
    'source' => 'paths/documents/invoiceouts/invoiceout-metadata-attribute-by-id.yaml',
  ),
  'getInvoiceOutMetadataStateById' => 
  array (
    'operationId' => 'getInvoiceOutMetadataStateById',
    'method' => 'GET',
    'tag' => 'InvoiceOuts',
    'path' => 'entity/invoiceout/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'State',
    'summary' => 'Отдельный статус InvoiceOut',
    'source' => 'paths/documents/invoiceouts/invoiceout-metadata-state-by-id.yaml',
  ),
  'getInvoiceOutPositionById' => 
  array (
    'operationId' => 'getInvoiceOutPositionById',
    'method' => 'GET',
    'tag' => 'InvoiceOuts',
    'path' => 'entity/invoiceout/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'InvoiceOutPosition',
    'summary' => 'Получить позицию Счета покупателю',
    'source' => 'paths/documents/invoiceouts/invoiceout-position-by-id.yaml',
  ),
  'getInvoiceOutPositions' => 
  array (
    'operationId' => 'getInvoiceOutPositions',
    'method' => 'GET',
    'tag' => 'InvoiceOuts',
    'path' => 'entity/invoiceout/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
      3 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'InvoiceOutPositionList',
    'summary' => 'Получить позиции Счета покупателю',
    'source' => 'paths/documents/invoiceouts/invoiceout-positions.yaml',
  ),
  'getInvoiceOutTemplate' => 
  array (
    'operationId' => 'getInvoiceOutTemplate',
    'method' => 'PUT',
    'tag' => 'InvoiceOuts',
    'path' => 'entity/invoiceout/new',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => NULL,
    'responseSchema' => 'InvoiceOut',
    'summary' => 'Шаблон Счета покупателю',
    'source' => 'paths/documents/invoiceouts/invoiceout-new.yaml',
  ),
  'getLossById' => 
  array (
    'operationId' => 'getLossById',
    'method' => 'GET',
    'tag' => 'Losses',
    'path' => 'entity/loss/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Loss',
    'summary' => 'Получить Списание',
    'source' => 'paths/documents/losses/loss-by-id.yaml',
  ),
  'getLossList' => 
  array (
    'operationId' => 'getLossList',
    'method' => 'GET',
    'tag' => 'Losses',
    'path' => 'entity/loss',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'expand',
      4 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'LossList',
    'summary' => 'Получить список Списаний',
    'source' => 'paths/documents/losses/losses.yaml',
  ),
  'getLossMetadata' => 
  array (
    'operationId' => 'getLossMetadata',
    'method' => 'GET',
    'tag' => 'Losses',
    'path' => 'entity/loss/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Метаданные Списаний',
    'source' => 'paths/documents/losses/loss-metadata.yaml',
  ),
  'getLossMetadataAttribute' => 
  array (
    'operationId' => 'getLossMetadataAttribute',
    'method' => 'GET',
    'tag' => 'Losses',
    'path' => 'entity/loss/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля Списания',
    'source' => 'paths/documents/losses/loss-metadata-attribute.yaml',
  ),
  'getLossMetadataAttributeById' => 
  array (
    'operationId' => 'getLossMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'Losses',
    'path' => 'entity/loss/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Отдельное доп. поле Списания',
    'source' => 'paths/documents/losses/loss-metadata-attribute-by-id.yaml',
  ),
  'getLossMetadataStateById' => 
  array (
    'operationId' => 'getLossMetadataStateById',
    'method' => 'GET',
    'tag' => 'Losses',
    'path' => 'entity/loss/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'State',
    'summary' => 'Отдельный статус Списания',
    'source' => 'paths/documents/losses/loss-metadata-state-by-id.yaml',
  ),
  'getLossPositionById' => 
  array (
    'operationId' => 'getLossPositionById',
    'method' => 'GET',
    'tag' => 'Losses',
    'path' => 'entity/loss/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'LossPosition',
    'summary' => 'Получить позицию Списания',
    'source' => 'paths/documents/losses/loss-position-by-id.yaml',
  ),
  'getLossPositions' => 
  array (
    'operationId' => 'getLossPositions',
    'method' => 'GET',
    'tag' => 'Losses',
    'path' => 'entity/loss/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
      3 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'LossPositionList',
    'summary' => 'Получить позиции Списания',
    'source' => 'paths/documents/losses/loss-positions.yaml',
  ),
  'getLossTemplate' => 
  array (
    'operationId' => 'getLossTemplate',
    'method' => 'PUT',
    'tag' => 'Losses',
    'path' => 'entity/loss/new',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => NULL,
    'responseSchema' => 'Loss',
    'summary' => 'Шаблон Списания',
    'source' => 'paths/documents/losses/loss-new.yaml',
  ),
  'getMasterRetailStores' => 
  array (
    'operationId' => 'getMasterRetailStores',
    'method' => 'GET',
    'tag' => 'RetailStores',
    'path' => 'entity/retailstore/{retailStoreId}/masterRetailStores',
    'pathParameters' => 
    array (
      0 => 'retailStoreId',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'RetailStoreList',
    'summary' => 'Получить мастер точки продаж',
    'source' => 'paths/dictionaries/retailstores/retailstore-master.yaml',
  ),
  'getMetadata' => 
  array (
    'operationId' => 'getMetadata',
    'method' => 'GET',
    'tag' => 'Products',
    'path' => 'entity/product/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Metadata',
    'summary' => 'Получить метаданные товаров',
    'source' => 'paths/common/metadata/metadata.yaml',
  ),
  'getMoveById' => 
  array (
    'operationId' => 'getMoveById',
    'method' => 'GET',
    'tag' => 'Moves',
    'path' => 'entity/move/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Move',
    'summary' => 'Получить Перемещение',
    'source' => 'paths/documents/moves/move-by-id.yaml',
  ),
  'getMoveFiles' => 
  array (
    'operationId' => 'getMoveFiles',
    'method' => 'GET',
    'tag' => 'Moves',
    'path' => 'entity/move/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'MetaList',
    'summary' => 'Получить файлы перемещения',
    'source' => 'paths/documents/moves/move-files.yaml',
  ),
  'getMoveList' => 
  array (
    'operationId' => 'getMoveList',
    'method' => 'GET',
    'tag' => 'Moves',
    'path' => 'entity/move',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'expand',
      4 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'MoveList',
    'summary' => 'Получить список Перемещений',
    'source' => 'paths/documents/moves/moves.yaml',
  ),
  'getMoveMetadata' => 
  array (
    'operationId' => 'getMoveMetadata',
    'method' => 'GET',
    'tag' => 'Moves',
    'path' => 'entity/move/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Метаданные Перемещений',
    'source' => 'paths/documents/moves/move-metadata.yaml',
  ),
  'getMoveMetadataAttribute' => 
  array (
    'operationId' => 'getMoveMetadataAttribute',
    'method' => 'GET',
    'tag' => 'Moves',
    'path' => 'entity/move/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля Перемещения',
    'source' => 'paths/documents/moves/move-metadata-attribute.yaml',
  ),
  'getMoveMetadataAttributeById' => 
  array (
    'operationId' => 'getMoveMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'Moves',
    'path' => 'entity/move/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Отдельное доп. поле Перемещения',
    'source' => 'paths/documents/moves/move-metadata-attribute-by-id.yaml',
  ),
  'getMoveMetadataStateById' => 
  array (
    'operationId' => 'getMoveMetadataStateById',
    'method' => 'GET',
    'tag' => 'Moves',
    'path' => 'entity/move/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'State',
    'summary' => 'Отдельный статус Перемещения',
    'source' => 'paths/documents/moves/move-metadata-state-by-id.yaml',
  ),
  'getMovePositionById' => 
  array (
    'operationId' => 'getMovePositionById',
    'method' => 'GET',
    'tag' => 'Moves',
    'path' => 'entity/move/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'MovePosition',
    'summary' => 'Получить позицию Перемещения',
    'source' => 'paths/documents/moves/move-position-by-id.yaml',
  ),
  'getMovePositions' => 
  array (
    'operationId' => 'getMovePositions',
    'method' => 'GET',
    'tag' => 'Moves',
    'path' => 'entity/move/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'expand',
      4 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'MovePositionList',
    'summary' => 'Получить позиции Перемещения',
    'source' => 'paths/documents/moves/move-positions.yaml',
  ),
  'getMoveTemplate' => 
  array (
    'operationId' => 'getMoveTemplate',
    'method' => 'PUT',
    'tag' => 'Moves',
    'path' => 'entity/move/new',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => NULL,
    'responseSchema' => 'Move',
    'summary' => 'Шаблон Перемещения',
    'source' => 'paths/documents/moves/move-new.yaml',
  ),
  'getNotificationSettings' => 
  array (
    'operationId' => 'getNotificationSettings',
    'method' => 'GET',
    'tag' => 'Notifications',
    'path' => 'notification/settings',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'NotificationSettings',
    'summary' => 'Получить настройки уведомлений',
    'source' => 'paths/dictionaries/notifications/notification-settings.yaml',
  ),
  'getOrganizationAccountById' => 
  array (
    'operationId' => 'getOrganizationAccountById',
    'method' => 'GET',
    'tag' => 'Organizations',
    'path' => 'entity/organization/{id}/accounts/{accountId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'accountId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Account',
    'summary' => 'Получить счёт юрлица по ID',
    'source' => 'paths/dictionaries/organizations/organization-account-by-id.yaml',
  ),
  'getOrganizationAccounts' => 
  array (
    'operationId' => 'getOrganizationAccounts',
    'method' => 'GET',
    'tag' => 'Organizations',
    'path' => 'entity/organization/{id}/accounts',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Context',
    'summary' => 'Получить счета юрлица',
    'source' => 'paths/dictionaries/organizations/organization-accounts.yaml',
  ),
  'getOrganizationById' => 
  array (
    'operationId' => 'getOrganizationById',
    'method' => 'GET',
    'tag' => 'Organizations',
    'path' => 'entity/organization/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Organization',
    'summary' => 'Получить юрлицо по ID',
    'source' => 'paths/dictionaries/organizations/organization-by-id.yaml',
  ),
  'getOrganizationMetadata' => 
  array (
    'operationId' => 'getOrganizationMetadata',
    'method' => 'GET',
    'tag' => 'Organizations',
    'path' => 'entity/organization/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Metadata',
    'summary' => 'Получить метаданные юрлиц',
    'source' => 'paths/dictionaries/organizations/organization-metadata.yaml',
  ),
  'getOrganizationMetadataAttributeById' => 
  array (
    'operationId' => 'getOrganizationMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'Organizations',
    'path' => 'entity/organization/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Получить доп. поле юрлица по ID',
    'source' => 'paths/dictionaries/organizations/organization-metadata-attribute-by-id.yaml',
  ),
  'getOrganizationMetadataAttributes' => 
  array (
    'operationId' => 'getOrganizationMetadataAttributes',
    'method' => 'GET',
    'tag' => 'Organizations',
    'path' => 'entity/organization/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Получить доп. поля юрлиц',
    'source' => 'paths/dictionaries/organizations/organization-metadata-attribute.yaml',
  ),
  'getOrganizations' => 
  array (
    'operationId' => 'getOrganizations',
    'method' => 'GET',
    'tag' => 'Organizations',
    'path' => 'entity/organization',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'OrganizationList',
    'summary' => 'Получить список юрлиц',
    'source' => 'paths/dictionaries/organizations/organizations.yaml',
  ),
  'getPaymentInById' => 
  array (
    'operationId' => 'getPaymentInById',
    'method' => 'GET',
    'tag' => 'PaymentIns',
    'path' => 'entity/paymentin/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'PaymentIn',
    'summary' => 'Получить PaymentIn',
    'source' => 'paths/documents/paymentins/paymentin-by-id.yaml',
  ),
  'getPaymentInFile' => 
  array (
    'operationId' => 'getPaymentInFile',
    'method' => 'GET',
    'tag' => 'PaymentIns',
    'path' => 'entity/paymentin/{id}/files/{fileId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'File',
    'summary' => 'Получить файл Входящего платежа',
    'source' => 'paths/documents/paymentins/paymentin-file-by-id.yaml',
  ),
  'getPaymentInFiles' => 
  array (
    'operationId' => 'getPaymentInFiles',
    'method' => 'GET',
    'tag' => 'PaymentIns',
    'path' => 'entity/paymentin/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'MetaList',
    'summary' => 'Получить файлы входящего платежа',
    'source' => 'paths/documents/paymentins/paymentin-files.yaml',
  ),
  'getPaymentInList' => 
  array (
    'operationId' => 'getPaymentInList',
    'method' => 'GET',
    'tag' => 'PaymentIns',
    'path' => 'entity/paymentin',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'PaymentInList',
    'summary' => 'Получить список PaymentIn',
    'source' => 'paths/documents/paymentins/paymentins.yaml',
  ),
  'getPaymentInMetadata' => 
  array (
    'operationId' => 'getPaymentInMetadata',
    'method' => 'GET',
    'tag' => 'PaymentIns',
    'path' => 'entity/paymentin/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Метаданные PaymentIn',
    'source' => 'paths/documents/paymentins/paymentin-metadata.yaml',
  ),
  'getPaymentInMetadataAttribute' => 
  array (
    'operationId' => 'getPaymentInMetadataAttribute',
    'method' => 'GET',
    'tag' => 'PaymentIns',
    'path' => 'entity/paymentin/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля PaymentIn',
    'source' => 'paths/documents/paymentins/paymentin-metadata-attribute.yaml',
  ),
  'getPaymentInMetadataAttributeById' => 
  array (
    'operationId' => 'getPaymentInMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'PaymentIns',
    'path' => 'entity/paymentin/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Отдельное доп. поле PaymentIn',
    'source' => 'paths/documents/paymentins/paymentin-metadata-attribute-by-id.yaml',
  ),
  'getPaymentInMetadataStateById' => 
  array (
    'operationId' => 'getPaymentInMetadataStateById',
    'method' => 'GET',
    'tag' => 'PaymentIns',
    'path' => 'entity/paymentin/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'State',
    'summary' => 'Отдельный статус PaymentIn',
    'source' => 'paths/documents/paymentins/paymentin-metadata-state-by-id.yaml',
  ),
  'getPaymentInTemplate' => 
  array (
    'operationId' => 'getPaymentInTemplate',
    'method' => 'PUT',
    'tag' => 'PaymentIns',
    'path' => 'entity/paymentin/new',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => NULL,
    'responseSchema' => 'PaymentIn',
    'summary' => 'Шаблон PaymentIns',
    'source' => 'paths/documents/paymentins/paymentin-new.yaml',
  ),
  'getPaymentOutById' => 
  array (
    'operationId' => 'getPaymentOutById',
    'method' => 'GET',
    'tag' => 'PaymentOuts',
    'path' => 'entity/paymentout/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'PaymentOut',
    'summary' => 'Получить PaymentOut',
    'source' => 'paths/documents/paymentouts/paymentout-by-id.yaml',
  ),
  'getPaymentOutFile' => 
  array (
    'operationId' => 'getPaymentOutFile',
    'method' => 'GET',
    'tag' => 'PaymentOuts',
    'path' => 'entity/paymentout/{id}/files/{fileId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'File',
    'summary' => 'Получить файл',
    'source' => 'paths/documents/paymentouts/paymentout-file-by-id.yaml',
  ),
  'getPaymentOutFiles' => 
  array (
    'operationId' => 'getPaymentOutFiles',
    'method' => 'GET',
    'tag' => 'PaymentOuts',
    'path' => 'entity/paymentout/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'MetaList',
    'summary' => 'Получить файлы',
    'source' => 'paths/documents/paymentouts/paymentout-files.yaml',
  ),
  'getPaymentOutList' => 
  array (
    'operationId' => 'getPaymentOutList',
    'method' => 'GET',
    'tag' => 'PaymentOuts',
    'path' => 'entity/paymentout',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'PaymentOutList',
    'summary' => 'Получить список PaymentOut',
    'source' => 'paths/documents/paymentouts/paymentouts.yaml',
  ),
  'getPaymentOutMetadata' => 
  array (
    'operationId' => 'getPaymentOutMetadata',
    'method' => 'GET',
    'tag' => 'PaymentOuts',
    'path' => 'entity/paymentout/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Метаданные PaymentOut',
    'source' => 'paths/documents/paymentouts/paymentout-metadata.yaml',
  ),
  'getPaymentOutMetadataAttribute' => 
  array (
    'operationId' => 'getPaymentOutMetadataAttribute',
    'method' => 'GET',
    'tag' => 'PaymentOuts',
    'path' => 'entity/paymentout/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля PaymentOut',
    'source' => 'paths/documents/paymentouts/paymentout-metadata-attribute.yaml',
  ),
  'getPaymentOutMetadataAttributeById' => 
  array (
    'operationId' => 'getPaymentOutMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'PaymentOuts',
    'path' => 'entity/paymentout/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Отдельное доп. поле PaymentOut',
    'source' => 'paths/documents/paymentouts/paymentout-metadata-attribute-by-id.yaml',
  ),
  'getPaymentOutMetadataStateById' => 
  array (
    'operationId' => 'getPaymentOutMetadataStateById',
    'method' => 'GET',
    'tag' => 'PaymentOuts',
    'path' => 'entity/paymentout/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'State',
    'summary' => 'Отдельный статус PaymentOut',
    'source' => 'paths/documents/paymentouts/paymentout-metadata-state-by-id.yaml',
  ),
  'getPaymentOutTemplate' => 
  array (
    'operationId' => 'getPaymentOutTemplate',
    'method' => 'PUT',
    'tag' => 'PaymentOuts',
    'path' => 'entity/paymentout/new',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => NULL,
    'responseSchema' => 'PaymentOut',
    'summary' => 'Шаблон PaymentOut',
    'source' => 'paths/documents/paymentouts/paymentout-new.yaml',
  ),
  'getPersonalDiscountById' => 
  array (
    'operationId' => 'getPersonalDiscountById',
    'method' => 'GET',
    'tag' => 'Discounts',
    'path' => 'entity/personaldiscount/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'PersonalDiscount',
    'summary' => 'Получить персональную скидку по ID',
    'source' => 'paths/dictionaries/discounts/personaldiscount-by-id.yaml',
  ),
  'getPrepaymentReturnById' => 
  array (
    'operationId' => 'getPrepaymentReturnById',
    'method' => 'GET',
    'tag' => 'PrepaymentReturns',
    'path' => 'entity/prepaymentreturn/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'PrepaymentReturn',
    'summary' => 'Получить Возврат предоплаты',
    'source' => 'paths/documents/prepaymentreturns/prepaymentreturn-by-id.yaml',
  ),
  'getPrepaymentReturnList' => 
  array (
    'operationId' => 'getPrepaymentReturnList',
    'method' => 'GET',
    'tag' => 'PrepaymentReturns',
    'path' => 'entity/prepaymentreturn',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'expand',
      4 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'PrepaymentReturnList',
    'summary' => 'Получить список Возвратов предоплаты',
    'source' => 'paths/documents/prepaymentreturns/prepaymentreturns.yaml',
  ),
  'getPrepaymentReturnMetadata' => 
  array (
    'operationId' => 'getPrepaymentReturnMetadata',
    'method' => 'GET',
    'tag' => 'PrepaymentReturns',
    'path' => 'entity/prepaymentreturn/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Метаданные Возвратов предоплаты',
    'source' => 'paths/documents/prepaymentreturns/prepaymentreturn-metadata.yaml',
  ),
  'getPrepaymentReturnMetadataAttribute' => 
  array (
    'operationId' => 'getPrepaymentReturnMetadataAttribute',
    'method' => 'GET',
    'tag' => 'PrepaymentReturns',
    'path' => 'entity/prepaymentreturn/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля Возврата предоплаты',
    'source' => 'paths/documents/prepaymentreturns/prepaymentreturn-metadata-attribute.yaml',
  ),
  'getPrepaymentReturnMetadataAttributeById' => 
  array (
    'operationId' => 'getPrepaymentReturnMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'PrepaymentReturns',
    'path' => 'entity/prepaymentreturn/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Отдельное доп. поле Возврата предоплаты',
    'source' => 'paths/documents/prepaymentreturns/prepaymentreturn-metadata-attribute-by-id.yaml',
  ),
  'getPrepaymentReturnMetadataStateById' => 
  array (
    'operationId' => 'getPrepaymentReturnMetadataStateById',
    'method' => 'GET',
    'tag' => 'PrepaymentReturns',
    'path' => 'entity/prepaymentreturn/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'State',
    'summary' => 'Отдельный статус Возврата предоплаты',
    'source' => 'paths/documents/prepaymentreturns/prepaymentreturn-metadata-state-by-id.yaml',
  ),
  'getPrepaymentReturnPositionById' => 
  array (
    'operationId' => 'getPrepaymentReturnPositionById',
    'method' => 'GET',
    'tag' => 'PrepaymentReturns',
    'path' => 'entity/prepaymentreturn/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'PrepaymentReturnPosition',
    'summary' => 'Получить позицию Возврата предоплаты',
    'source' => 'paths/documents/prepaymentreturns/prepaymentreturn-position-by-id.yaml',
  ),
  'getPrepaymentReturnPositions' => 
  array (
    'operationId' => 'getPrepaymentReturnPositions',
    'method' => 'GET',
    'tag' => 'PrepaymentReturns',
    'path' => 'entity/prepaymentreturn/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
      3 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'PrepaymentReturnPositionList',
    'summary' => 'Получить позиции Возврата предоплаты',
    'source' => 'paths/documents/prepaymentreturns/prepaymentreturn-positions.yaml',
  ),
  'getPriceTypeById' => 
  array (
    'operationId' => 'getPriceTypeById',
    'method' => 'GET',
    'tag' => 'PriceTypes',
    'path' => 'context/companysettings/pricetype/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'PriceType',
    'summary' => 'Получить тип цены по ID',
    'source' => 'paths/dictionaries/pricetypes/pricetype-by-id.yaml',
  ),
  'getPriceTypes' => 
  array (
    'operationId' => 'getPriceTypes',
    'method' => 'GET',
    'tag' => 'PriceTypes',
    'path' => 'context/companysettings/pricetype',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'PriceType',
    'summary' => 'Получить список типов цен',
    'source' => 'paths/dictionaries/pricetypes/pricetypes.yaml',
  ),
  'getProcessingById' => 
  array (
    'operationId' => 'getProcessingById',
    'method' => 'GET',
    'tag' => 'Processings',
    'path' => 'entity/processing/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Processing',
    'summary' => 'Получить Processing',
    'source' => 'paths/documents/processings/processing-by-id.yaml',
  ),
  'getProcessingFile' => 
  array (
    'operationId' => 'getProcessingFile',
    'method' => 'GET',
    'tag' => 'Processings',
    'path' => 'entity/processing/{id}/files/{fileId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'File',
    'summary' => 'Получить файл техоперации',
    'source' => 'paths/documents/processings/processing-file-by-id.yaml',
  ),
  'getProcessingFiles' => 
  array (
    'operationId' => 'getProcessingFiles',
    'method' => 'GET',
    'tag' => 'Processings',
    'path' => 'entity/processing/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'MetaList',
    'summary' => 'Получить файлы техоперации',
    'source' => 'paths/documents/processings/processing-files.yaml',
  ),
  'getProcessingMaterialById' => 
  array (
    'operationId' => 'getProcessingMaterialById',
    'method' => 'GET',
    'tag' => 'Processings',
    'path' => 'entity/processing/{id}/materials/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ProcessingMaterial',
    'summary' => 'Получить материал Processing',
    'source' => 'paths/documents/processings/processing-material-by-id.yaml',
  ),
  'getProcessingMaterials' => 
  array (
    'operationId' => 'getProcessingMaterials',
    'method' => 'GET',
    'tag' => 'Processings',
    'path' => 'entity/processing/{id}/materials',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ProcessingMaterialList',
    'summary' => 'Получить материалы Processing',
    'source' => 'paths/documents/processings/processing-materials.yaml',
  ),
  'getProcessingMetadata' => 
  array (
    'operationId' => 'getProcessingMetadata',
    'method' => 'GET',
    'tag' => 'Processings',
    'path' => 'entity/processing/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Метаданные Processing',
    'source' => 'paths/documents/processings/processing-metadata.yaml',
  ),
  'getProcessingMetadataAttribute' => 
  array (
    'operationId' => 'getProcessingMetadataAttribute',
    'method' => 'GET',
    'tag' => 'Processings',
    'path' => 'entity/processing/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля Processing',
    'source' => 'paths/documents/processings/processing-metadata-attribute.yaml',
  ),
  'getProcessingMetadataAttributeById' => 
  array (
    'operationId' => 'getProcessingMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'Processings',
    'path' => 'entity/processing/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Отдельное доп. поле Processing',
    'source' => 'paths/documents/processings/processing-metadata-attribute-by-id.yaml',
  ),
  'getProcessingMetadataStateById' => 
  array (
    'operationId' => 'getProcessingMetadataStateById',
    'method' => 'GET',
    'tag' => 'Processings',
    'path' => 'entity/processing/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'State',
    'summary' => 'Отдельный статус Processing',
    'source' => 'paths/documents/processings/processing-metadata-state-by-id.yaml',
  ),
  'getProcessingOrderById' => 
  array (
    'operationId' => 'getProcessingOrderById',
    'method' => 'GET',
    'tag' => 'ProcessingOrders',
    'path' => 'entity/processingorder/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ProcessingOrder',
    'summary' => 'Получить ProcessingOrder',
    'source' => 'paths/documents/processingorders/processingorder-by-id.yaml',
  ),
  'getProcessingOrderFile' => 
  array (
    'operationId' => 'getProcessingOrderFile',
    'method' => 'GET',
    'tag' => 'ProcessingOrders',
    'path' => 'entity/processingorder/{id}/files/{fileId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'File',
    'summary' => 'Получить файл Заказа на производство',
    'source' => 'paths/documents/processingorders/processingorder-file-by-id.yaml',
  ),
  'getProcessingOrderFiles' => 
  array (
    'operationId' => 'getProcessingOrderFiles',
    'method' => 'GET',
    'tag' => 'ProcessingOrders',
    'path' => 'entity/processingorder/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'MetaList',
    'summary' => 'Получить файлы Заказа на производство',
    'source' => 'paths/documents/processingorders/processingorder-files.yaml',
  ),
  'getProcessingOrderList' => 
  array (
    'operationId' => 'getProcessingOrderList',
    'method' => 'GET',
    'tag' => 'ProcessingOrders',
    'path' => 'entity/processingorder',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ProcessingOrderList',
    'summary' => 'Получить список ProcessingOrder',
    'source' => 'paths/documents/processingorders/processingorders.yaml',
  ),
  'getProcessingOrderMetadata' => 
  array (
    'operationId' => 'getProcessingOrderMetadata',
    'method' => 'GET',
    'tag' => 'ProcessingOrders',
    'path' => 'entity/processingorder/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Метаданные ProcessingOrder',
    'source' => 'paths/documents/processingorders/processingorder-metadata.yaml',
  ),
  'getProcessingOrderMetadataAttribute' => 
  array (
    'operationId' => 'getProcessingOrderMetadataAttribute',
    'method' => 'GET',
    'tag' => 'ProcessingOrders',
    'path' => 'entity/processingorder/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля ProcessingOrder',
    'source' => 'paths/documents/processingorders/processingorder-metadata-attribute.yaml',
  ),
  'getProcessingOrderMetadataAttributeById' => 
  array (
    'operationId' => 'getProcessingOrderMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'ProcessingOrders',
    'path' => 'entity/processingorder/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Отдельное доп. поле ProcessingOrder',
    'source' => 'paths/documents/processingorders/processingorder-metadata-attribute-by-id.yaml',
  ),
  'getProcessingOrderMetadataStateById' => 
  array (
    'operationId' => 'getProcessingOrderMetadataStateById',
    'method' => 'GET',
    'tag' => 'ProcessingOrders',
    'path' => 'entity/processingorder/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'State',
    'summary' => 'Отдельный статус ProcessingOrder',
    'source' => 'paths/documents/processingorders/processingorder-metadata-state-by-id.yaml',
  ),
  'getProcessingOrderPositionById' => 
  array (
    'operationId' => 'getProcessingOrderPositionById',
    'method' => 'GET',
    'tag' => 'ProcessingOrders',
    'path' => 'entity/processingorder/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ProcessingOrderPosition',
    'summary' => 'Получить позицию ProcessingOrder',
    'source' => 'paths/documents/processingorders/processingorder-position-by-id.yaml',
  ),
  'getProcessingOrderPositions' => 
  array (
    'operationId' => 'getProcessingOrderPositions',
    'method' => 'GET',
    'tag' => 'ProcessingOrders',
    'path' => 'entity/processingorder/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ProcessingOrderPosition',
    'summary' => 'Получить позиции ProcessingOrder',
    'source' => 'paths/documents/processingorders/processingorder-positions.yaml',
  ),
  'getProcessingOrderTemplate' => 
  array (
    'operationId' => 'getProcessingOrderTemplate',
    'method' => 'PUT',
    'tag' => 'ProcessingOrders',
    'path' => 'entity/processingorder/new',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => NULL,
    'responseSchema' => 'ProcessingOrder',
    'summary' => 'Шаблон ProcessingOrder',
    'source' => 'paths/documents/processingorders/processingorder-new.yaml',
  ),
  'getProcessingPlanById' => 
  array (
    'operationId' => 'getProcessingPlanById',
    'method' => 'GET',
    'tag' => 'ProcessingPlans',
    'path' => 'entity/processingplan/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ProcessingPlan',
    'summary' => 'Получить Техкарту',
    'source' => 'paths/dictionaries/processingplans/processingplan-by-id.yaml',
  ),
  'getProcessingPlanFolderById' => 
  array (
    'operationId' => 'getProcessingPlanFolderById',
    'method' => 'GET',
    'tag' => 'ProcessingPlanFolders',
    'path' => 'entity/processingplanfolder/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ProcessingPlanFolder',
    'summary' => 'Получить группу техкарт',
    'source' => 'paths/dictionaries/processingPlanFolders/processingplanfolders-by-id.yaml',
  ),
  'getProcessingPlanFolderMetadata' => 
  array (
    'operationId' => 'getProcessingPlanFolderMetadata',
    'method' => 'GET',
    'tag' => 'ProcessingPlanFolders',
    'path' => 'entity/processingplanfolder/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Metadata',
    'summary' => 'Метаданные групп техкарт',
    'source' => 'paths/dictionaries/processingPlanFolders/processingplanfolder-metadata.yaml',
  ),
  'getProcessingPlanFolders' => 
  array (
    'operationId' => 'getProcessingPlanFolders',
    'method' => 'GET',
    'tag' => 'ProcessingPlanFolders',
    'path' => 'entity/processingplanfolder',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ProcessingPlanFolderList',
    'summary' => 'Получить список групп техкарт',
    'source' => 'paths/dictionaries/processingPlanFolders/processingplanfolders.yaml',
  ),
  'getProcessingPlanMaterialById' => 
  array (
    'operationId' => 'getProcessingPlanMaterialById',
    'method' => 'GET',
    'tag' => 'ProcessingPlans',
    'path' => 'entity/processingplan/{id}/materials/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ProcessingPlanMaterial',
    'summary' => 'Получить материал Техкарты',
    'source' => 'paths/dictionaries/processingplans/processingplan-material-by-id.yaml',
  ),
  'getProcessingPlanMaterials' => 
  array (
    'operationId' => 'getProcessingPlanMaterials',
    'method' => 'GET',
    'tag' => 'ProcessingPlans',
    'path' => 'entity/processingplan/{id}/materials',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ProcessingPlanMaterialList',
    'summary' => 'Получить материалы Техкарты',
    'source' => 'paths/dictionaries/processingplans/processingplan-materials.yaml',
  ),
  'getProcessingPlanMetadata' => 
  array (
    'operationId' => 'getProcessingPlanMetadata',
    'method' => 'GET',
    'tag' => 'ProcessingPlans',
    'path' => 'entity/processingplan/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Metadata',
    'summary' => 'Метаданные Складов',
    'source' => 'paths/dictionaries/processingplans/processingplan-metadata.yaml',
  ),
  'getProcessingPlanMetadataAttribute' => 
  array (
    'operationId' => 'getProcessingPlanMetadataAttribute',
    'method' => 'GET',
    'tag' => 'ProcessingPlans',
    'path' => 'entity/processingplan/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля ProcessingPlan',
    'source' => 'paths/dictionaries/processingplans/processingplan-metadata-attribute.yaml',
  ),
  'getProcessingPlanMetadataAttributeById' => 
  array (
    'operationId' => 'getProcessingPlanMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'ProcessingPlans',
    'path' => 'entity/processingplan/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Отдельное доп. поле Техкарты',
    'source' => 'paths/dictionaries/processingplans/processingplan-metadata-attribute-by-id.yaml',
  ),
  'getProcessingPlanProductById' => 
  array (
    'operationId' => 'getProcessingPlanProductById',
    'method' => 'GET',
    'tag' => 'ProcessingPlans',
    'path' => 'entity/processingplan/{id}/products/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ProcessingPlanProduct',
    'summary' => 'Получить продукт Техкарты',
    'source' => 'paths/dictionaries/processingplans/processingplan-product-by-id.yaml',
  ),
  'getProcessingPlanProducts' => 
  array (
    'operationId' => 'getProcessingPlanProducts',
    'method' => 'GET',
    'tag' => 'ProcessingPlans',
    'path' => 'entity/processingplan/{id}/products',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ProcessingPlanProductList',
    'summary' => 'Получить продукты Техкарты',
    'source' => 'paths/dictionaries/processingplans/processingplan-products.yaml',
  ),
  'getProcessingPlanStageById' => 
  array (
    'operationId' => 'getProcessingPlanStageById',
    'method' => 'GET',
    'tag' => 'ProcessingPlans',
    'path' => 'entity/processingplan/{id}/stages/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ProcessingPlanStage',
    'summary' => 'Получить отдельный этап Техкарты',
    'source' => 'paths/dictionaries/processingplans/processingplan-stage-by-id.yaml',
  ),
  'getProcessingPlanStages' => 
  array (
    'operationId' => 'getProcessingPlanStages',
    'method' => 'GET',
    'tag' => 'ProcessingPlans',
    'path' => 'entity/processingplan/{id}/stages',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ProcessingPlanStageList',
    'summary' => 'Получить этапы Техкарты',
    'source' => 'paths/dictionaries/processingplans/processingplan-stages.yaml',
  ),
  'getProcessingPlans' => 
  array (
    'operationId' => 'getProcessingPlans',
    'method' => 'GET',
    'tag' => 'ProcessingPlans',
    'path' => 'entity/processingplan',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ProcessingPlanList',
    'summary' => 'Получить список Техкарт',
    'source' => 'paths/dictionaries/processingplans/processingplans.yaml',
  ),
  'getProcessingProcessById' => 
  array (
    'operationId' => 'getProcessingProcessById',
    'method' => 'GET',
    'tag' => 'ProcessingProcesses',
    'path' => 'entity/processingprocess/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ProcessingProcess',
    'summary' => 'Получить Техпроцесс по ID',
    'source' => 'paths/dictionaries/processingprocesses/processingprocess-by-id.yaml',
  ),
  'getProcessingProcessPositionById' => 
  array (
    'operationId' => 'getProcessingProcessPositionById',
    'method' => 'GET',
    'tag' => 'ProcessingProcesses',
    'path' => 'entity/processingprocess/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ProcessingProcessPosition',
    'summary' => 'Получить позицию Техпроцесса',
    'source' => 'paths/dictionaries/processingprocesses/processingprocess-position-by-id.yaml',
  ),
  'getProcessingProcessPositions' => 
  array (
    'operationId' => 'getProcessingProcessPositions',
    'method' => 'GET',
    'tag' => 'ProcessingProcesses',
    'path' => 'entity/processingprocess/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ProcessingProcessPositionList',
    'summary' => 'Получить позиции Техпроцесса',
    'source' => 'paths/dictionaries/processingprocesses/processingprocess-positions.yaml',
  ),
  'getProcessingProcesses' => 
  array (
    'operationId' => 'getProcessingProcesses',
    'method' => 'GET',
    'tag' => 'ProcessingProcesses',
    'path' => 'entity/processingprocess',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'filter',
      3 => 'expand',
      4 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ProcessingProcessList',
    'summary' => 'Получить список Техпроцессов',
    'source' => 'paths/dictionaries/processingprocesses/processingprocesses.yaml',
  ),
  'getProcessingProductById' => 
  array (
    'operationId' => 'getProcessingProductById',
    'method' => 'GET',
    'tag' => 'Processings',
    'path' => 'entity/processing/{id}/products/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ProcessingProduct',
    'summary' => 'Получить продукт Processing',
    'source' => 'paths/documents/processings/processing-product-by-id.yaml',
  ),
  'getProcessingProducts' => 
  array (
    'operationId' => 'getProcessingProducts',
    'method' => 'GET',
    'tag' => 'Processings',
    'path' => 'entity/processing/{id}/products',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ProcessingProductList',
    'summary' => 'Получить продукты Processing',
    'source' => 'paths/documents/processings/processing-products.yaml',
  ),
  'getProcessingStageById' => 
  array (
    'operationId' => 'getProcessingStageById',
    'method' => 'GET',
    'tag' => 'ProcessingStages',
    'path' => 'entity/processingstage/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ProcessingStage',
    'summary' => 'Получить Этап производства по ID',
    'source' => 'paths/dictionaries/processingstages/processingstage-by-id.yaml',
  ),
  'getProcessingStages' => 
  array (
    'operationId' => 'getProcessingStages',
    'method' => 'GET',
    'tag' => 'ProcessingStages',
    'path' => 'entity/processingstage',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'filter',
      3 => 'expand',
      4 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ProcessingStageList',
    'summary' => 'Получить список Этапов производства',
    'source' => 'paths/dictionaries/processingstages/processingstages.yaml',
  ),
  'getProcessingTemplate' => 
  array (
    'operationId' => 'getProcessingTemplate',
    'method' => 'PUT',
    'tag' => 'Processings',
    'path' => 'entity/processing/new',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => NULL,
    'responseSchema' => 'Processing',
    'summary' => 'Шаблон Processing',
    'source' => 'paths/documents/processings/processing-new.yaml',
  ),
  'getProcessings' => 
  array (
    'operationId' => 'getProcessings',
    'method' => 'GET',
    'tag' => 'Processings',
    'path' => 'entity/processing',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ProcessingList',
    'summary' => 'Получить список Processing',
    'source' => 'paths/documents/processings/processings.yaml',
  ),
  'getProductById' => 
  array (
    'operationId' => 'getProductById',
    'method' => 'GET',
    'tag' => 'Products',
    'path' => 'entity/product/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Product',
    'summary' => 'Получить товар по ID',
    'source' => 'paths/dictionaries/products/product-by-id.yaml',
  ),
  'getProductFiles' => 
  array (
    'operationId' => 'getProductFiles',
    'method' => 'GET',
    'tag' => 'Products',
    'path' => 'entity/product/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'MetaList',
    'summary' => 'Получить файлы товара',
    'source' => 'paths/dictionaries/products/product-files.yaml',
  ),
  'getProductFolderById' => 
  array (
    'operationId' => 'getProductFolderById',
    'method' => 'GET',
    'tag' => 'ProductFolders',
    'path' => 'entity/productfolder/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ProductFolder',
    'summary' => 'Получить группу товаров по ID',
    'source' => 'paths/dictionaries/productFolders/productFolders-by-id.yaml',
  ),
  'getProductFolders' => 
  array (
    'operationId' => 'getProductFolders',
    'method' => 'GET',
    'tag' => 'ProductFolders',
    'path' => 'entity/productfolder',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ProductFolderList',
    'summary' => 'Получить список групп товаров',
    'source' => 'paths/dictionaries/productFolders/productFolders.yaml',
  ),
  'getProductImages' => 
  array (
    'operationId' => 'getProductImages',
    'method' => 'GET',
    'tag' => 'Products',
    'path' => 'entity/product/{id}/images',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'MetaList',
    'summary' => 'Получить изображения товара',
    'source' => 'paths/dictionaries/products/product-images.yaml',
  ),
  'getProductStoreBalanceById' => 
  array (
    'operationId' => 'getProductStoreBalanceById',
    'method' => 'GET',
    'tag' => 'Products',
    'path' => 'entity/product/{id}/storebalances/{storeBalanceId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'storeBalanceId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'StoreBalance',
    'summary' => 'Получить НСО товара по складу',
    'source' => 'paths/dictionaries/products/product-storebalance-by-id.yaml',
  ),
  'getProductStoreBalances' => 
  array (
    'operationId' => 'getProductStoreBalances',
    'method' => 'GET',
    'tag' => 'Products',
    'path' => 'entity/product/{id}/storebalances',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'StoreBalanceList',
    'summary' => 'Получить НСО товара по складам',
    'source' => 'paths/dictionaries/products/product-storebalances.yaml',
  ),
  'getProductionTaskMetadataAttribute' => 
  array (
    'operationId' => 'getProductionTaskMetadataAttribute',
    'method' => 'GET',
    'tag' => 'ProductionTasks',
    'path' => 'entity/productiontask/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля ProductionTask',
    'source' => 'paths/documents/productiontasks/productiontask-metadata-attribute.yaml',
  ),
  'getProducts' => 
  array (
    'operationId' => 'getProducts',
    'method' => 'GET',
    'tag' => 'Products',
    'path' => 'entity/product',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
      6 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ProductList',
    'summary' => 'Получить список товаров',
    'source' => 'paths/dictionaries/products/products.yaml',
  ),
  'getProjectById' => 
  array (
    'operationId' => 'getProjectById',
    'method' => 'GET',
    'tag' => 'Projects',
    'path' => 'entity/project/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Project',
    'summary' => 'Получить проект по ID',
    'source' => 'paths/dictionaries/projects/project-by-id.yaml',
  ),
  'getProjectMetadata' => 
  array (
    'operationId' => 'getProjectMetadata',
    'method' => 'GET',
    'tag' => 'Projects',
    'path' => 'entity/project/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Metadata',
    'summary' => 'Получить метаданные проектов',
    'source' => 'paths/dictionaries/projects/project-metadata.yaml',
  ),
  'getProjectMetadataAttributeById' => 
  array (
    'operationId' => 'getProjectMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'Projects',
    'path' => 'entity/project/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Получить доп. поле проекта по ID',
    'source' => 'paths/dictionaries/projects/project-metadata-attribute-by-id.yaml',
  ),
  'getProjectMetadataAttributes' => 
  array (
    'operationId' => 'getProjectMetadataAttributes',
    'method' => 'GET',
    'tag' => 'Projects',
    'path' => 'entity/project/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Получить доп. поля проектов',
    'source' => 'paths/dictionaries/projects/project-metadata-attribute.yaml',
  ),
  'getProjects' => 
  array (
    'operationId' => 'getProjects',
    'method' => 'GET',
    'tag' => 'Projects',
    'path' => 'entity/project',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ProjectList',
    'summary' => 'Получить список проектов',
    'source' => 'paths/dictionaries/projects/projects.yaml',
  ),
  'getPurchaseOrderById' => 
  array (
    'operationId' => 'getPurchaseOrderById',
    'method' => 'GET',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'PurchaseOrder',
    'summary' => 'Получить PurchaseOrder',
    'source' => 'paths/documents/purchaseorders/purchaseorder-by-id.yaml',
  ),
  'getPurchaseOrderList' => 
  array (
    'operationId' => 'getPurchaseOrderList',
    'method' => 'GET',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'expand',
      4 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'PurchaseOrderList',
    'summary' => 'Получить список PurchaseOrder',
    'source' => 'paths/documents/purchaseorders/purchaseorders.yaml',
  ),
  'getPurchaseOrderMetadata' => 
  array (
    'operationId' => 'getPurchaseOrderMetadata',
    'method' => 'GET',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Метаданные PurchaseOrder',
    'source' => 'paths/documents/purchaseorders/purchaseorder-metadata.yaml',
  ),
  'getPurchaseOrderMetadataAttribute' => 
  array (
    'operationId' => 'getPurchaseOrderMetadataAttribute',
    'method' => 'GET',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля PurchaseOrder',
    'source' => 'paths/documents/purchaseorders/purchaseorder-metadata-attribute.yaml',
  ),
  'getPurchaseOrderMetadataAttributeById' => 
  array (
    'operationId' => 'getPurchaseOrderMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Отдельное доп. поле PurchaseOrder',
    'source' => 'paths/documents/purchaseorders/purchaseorder-metadata-attribute-by-id.yaml',
  ),
  'getPurchaseOrderMetadataStateById' => 
  array (
    'operationId' => 'getPurchaseOrderMetadataStateById',
    'method' => 'GET',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'State',
    'summary' => 'Отдельный статус PurchaseOrder',
    'source' => 'paths/documents/purchaseorders/purchaseorder-metadata-state-by-id.yaml',
  ),
  'getPurchaseOrderNoteById' => 
  array (
    'operationId' => 'getPurchaseOrderNoteById',
    'method' => 'GET',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder/{id}/notes/{noteId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'noteId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'EventNote',
    'summary' => 'Получить Событие Заказа поставщику по ID',
    'source' => 'paths/documents/purchaseorders/purchaseorder-note-by-id.yaml',
  ),
  'getPurchaseOrderNotes' => 
  array (
    'operationId' => 'getPurchaseOrderNotes',
    'method' => 'GET',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder/{id}/notes',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'EventNoteList',
    'summary' => 'Получить список Событий Заказа поставщику',
    'source' => 'paths/documents/purchaseorders/purchaseorder-notes.yaml',
  ),
  'getPurchaseOrderPositionById' => 
  array (
    'operationId' => 'getPurchaseOrderPositionById',
    'method' => 'GET',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'PurchaseOrderPosition',
    'summary' => 'Получить позицию PurchaseOrder',
    'source' => 'paths/documents/purchaseorders/purchaseorder-position-by-id.yaml',
  ),
  'getPurchaseOrderPositions' => 
  array (
    'operationId' => 'getPurchaseOrderPositions',
    'method' => 'GET',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
      3 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'PurchaseOrderPositionList',
    'summary' => 'Получить позиции PurchaseOrder',
    'source' => 'paths/documents/purchaseorders/purchaseorder-positions.yaml',
  ),
  'getPurchaseOrderTemplate' => 
  array (
    'operationId' => 'getPurchaseOrderTemplate',
    'method' => 'PUT',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder/new',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => NULL,
    'responseSchema' => 'PurchaseOrder',
    'summary' => 'Шаблон PurchaseOrder',
    'source' => 'paths/documents/purchaseorders/purchaseorder-new.yaml',
  ),
  'getPurchaseReturnById' => 
  array (
    'operationId' => 'getPurchaseReturnById',
    'method' => 'GET',
    'tag' => 'PurchaseReturns',
    'path' => 'entity/purchasereturn/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'PurchaseReturn',
    'summary' => 'Получить Возврат поставщику',
    'source' => 'paths/documents/purchasereturns/purchasereturn-by-id.yaml',
  ),
  'getPurchaseReturnFiles' => 
  array (
    'operationId' => 'getPurchaseReturnFiles',
    'method' => 'GET',
    'tag' => 'PurchaseReturns',
    'path' => 'entity/purchasereturn/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'MetaList',
    'summary' => 'Получить файлы возврата поставщику',
    'source' => 'paths/documents/purchasereturns/purchasereturn-files.yaml',
  ),
  'getPurchaseReturnList' => 
  array (
    'operationId' => 'getPurchaseReturnList',
    'method' => 'GET',
    'tag' => 'PurchaseReturns',
    'path' => 'entity/purchasereturn',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'expand',
      4 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'PurchaseReturnList',
    'summary' => 'Получить список Возвратов поставщикам',
    'source' => 'paths/documents/purchasereturns/purchasereturns.yaml',
  ),
  'getPurchaseReturnMetadata' => 
  array (
    'operationId' => 'getPurchaseReturnMetadata',
    'method' => 'GET',
    'tag' => 'PurchaseReturns',
    'path' => 'entity/purchasereturn/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Метаданные Возвратов поставщикам',
    'source' => 'paths/documents/purchasereturns/purchasereturn-metadata.yaml',
  ),
  'getPurchaseReturnMetadataAttribute' => 
  array (
    'operationId' => 'getPurchaseReturnMetadataAttribute',
    'method' => 'GET',
    'tag' => 'PurchaseReturns',
    'path' => 'entity/purchasereturn/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля Возврата поставщику',
    'source' => 'paths/documents/purchasereturns/purchasereturn-metadata-attribute.yaml',
  ),
  'getPurchaseReturnMetadataAttributeById' => 
  array (
    'operationId' => 'getPurchaseReturnMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'PurchaseReturns',
    'path' => 'entity/purchasereturn/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Отдельное доп. поле Возврата поставщику',
    'source' => 'paths/documents/purchasereturns/purchasereturn-metadata-attribute-by-id.yaml',
  ),
  'getPurchaseReturnMetadataStateById' => 
  array (
    'operationId' => 'getPurchaseReturnMetadataStateById',
    'method' => 'GET',
    'tag' => 'PurchaseReturns',
    'path' => 'entity/purchasereturn/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'State',
    'summary' => 'Отдельный статус Возврата поставщику',
    'source' => 'paths/documents/purchasereturns/purchasereturn-metadata-state-by-id.yaml',
  ),
  'getPurchaseReturnPositionById' => 
  array (
    'operationId' => 'getPurchaseReturnPositionById',
    'method' => 'GET',
    'tag' => 'PurchaseReturns',
    'path' => 'entity/purchasereturn/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'PurchaseReturnPosition',
    'summary' => 'Получить позицию Возврата поставщику',
    'source' => 'paths/documents/purchasereturns/purchasereturn-position-by-id.yaml',
  ),
  'getPurchaseReturnPositions' => 
  array (
    'operationId' => 'getPurchaseReturnPositions',
    'method' => 'GET',
    'tag' => 'PurchaseReturns',
    'path' => 'entity/purchasereturn/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
      3 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'PurchaseReturnPositionList',
    'summary' => 'Получить позиции Возврата поставщику',
    'source' => 'paths/documents/purchasereturns/purchasereturn-positions.yaml',
  ),
  'getPurchaseReturnTemplate' => 
  array (
    'operationId' => 'getPurchaseReturnTemplate',
    'method' => 'PUT',
    'tag' => 'PurchaseReturns',
    'path' => 'entity/purchasereturn/new',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => NULL,
    'responseSchema' => 'PurchaseReturn',
    'summary' => 'Шаблон Возврата поставщику',
    'source' => 'paths/documents/purchasereturns/purchasereturn-new.yaml',
  ),
  'getRegionById' => 
  array (
    'operationId' => 'getRegionById',
    'method' => 'GET',
    'tag' => 'Regions',
    'path' => 'entity/region/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Region',
    'summary' => 'Получить регион по ID',
    'source' => 'paths/dictionaries/regions/region-by-id.yaml',
  ),
  'getRegions' => 
  array (
    'operationId' => 'getRegions',
    'method' => 'GET',
    'tag' => 'Regions',
    'path' => 'entity/region',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'RegionList',
    'summary' => 'Получить список регионов',
    'source' => 'paths/dictionaries/regions/regions.yaml',
  ),
  'getRetailDemandById' => 
  array (
    'operationId' => 'getRetailDemandById',
    'method' => 'GET',
    'tag' => 'RetailDemands',
    'path' => 'entity/retaildemand/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'RetailDemand',
    'summary' => 'Получить Розничную продажу',
    'source' => 'paths/documents/retaildemands/retaildemand-by-id.yaml',
  ),
  'getRetailDemandList' => 
  array (
    'operationId' => 'getRetailDemandList',
    'method' => 'GET',
    'tag' => 'RetailDemands',
    'path' => 'entity/retaildemand',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'expand',
      4 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'RetailDemandList',
    'summary' => 'Получить список Розничных продаж',
    'source' => 'paths/documents/retaildemands/retaildemands.yaml',
  ),
  'getRetailDemandMetadata' => 
  array (
    'operationId' => 'getRetailDemandMetadata',
    'method' => 'GET',
    'tag' => 'RetailDemands',
    'path' => 'entity/retaildemand/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Метаданные Розничных продаж',
    'source' => 'paths/documents/retaildemands/retaildemand-metadata.yaml',
  ),
  'getRetailDemandMetadataAttribute' => 
  array (
    'operationId' => 'getRetailDemandMetadataAttribute',
    'method' => 'GET',
    'tag' => 'RetailDemands',
    'path' => 'entity/retaildemand/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля Розничной продажи',
    'source' => 'paths/documents/retaildemands/retaildemand-metadata-attribute.yaml',
  ),
  'getRetailDemandMetadataAttributeById' => 
  array (
    'operationId' => 'getRetailDemandMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'RetailDemands',
    'path' => 'entity/retaildemand/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Отдельное доп. поле Розничной продажи',
    'source' => 'paths/documents/retaildemands/retaildemand-metadata-attribute-by-id.yaml',
  ),
  'getRetailDemandMetadataStateById' => 
  array (
    'operationId' => 'getRetailDemandMetadataStateById',
    'method' => 'GET',
    'tag' => 'RetailDemands',
    'path' => 'entity/retaildemand/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'State',
    'summary' => 'Отдельный статус Розничной продажи',
    'source' => 'paths/documents/retaildemands/retaildemand-metadata-state-by-id.yaml',
  ),
  'getRetailDemandPositionById' => 
  array (
    'operationId' => 'getRetailDemandPositionById',
    'method' => 'GET',
    'tag' => 'RetailDemands',
    'path' => 'entity/retaildemand/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'RetailDemandPosition',
    'summary' => 'Получить позицию Розничной продажи',
    'source' => 'paths/documents/retaildemands/retaildemand-position-by-id.yaml',
  ),
  'getRetailDemandPositions' => 
  array (
    'operationId' => 'getRetailDemandPositions',
    'method' => 'GET',
    'tag' => 'RetailDemands',
    'path' => 'entity/retaildemand/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
      3 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'RetailDemandPositionList',
    'summary' => 'Получить позиции Розничной продажи',
    'source' => 'paths/documents/retaildemands/retaildemand-positions.yaml',
  ),
  'getRetailDemandTemplate' => 
  array (
    'operationId' => 'getRetailDemandTemplate',
    'method' => 'PUT',
    'tag' => 'RetailDemands',
    'path' => 'entity/retaildemand/new',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => NULL,
    'responseSchema' => 'RetailDemand',
    'summary' => 'Шаблон Розничной продажи',
    'source' => 'paths/documents/retaildemands/retaildemand-new.yaml',
  ),
  'getRetailDrawerCashInById' => 
  array (
    'operationId' => 'getRetailDrawerCashInById',
    'method' => 'GET',
    'tag' => 'RetailDrawerCashIns',
    'path' => 'entity/retaildrawercashin/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'RetailDrawerCashIn',
    'summary' => 'Получить Внесение денег',
    'source' => 'paths/documents/retaildrawercashins/retaildrawercashin-by-id.yaml',
  ),
  'getRetailDrawerCashInFiles' => 
  array (
    'operationId' => 'getRetailDrawerCashInFiles',
    'method' => 'GET',
    'tag' => 'RetailDrawerCashIns',
    'path' => 'entity/retaildrawercashin/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'MetaList',
    'summary' => 'Получить файлы внесения денег',
    'source' => 'paths/documents/retaildrawercashins/retaildrawercashin-files.yaml',
  ),
  'getRetailDrawerCashInList' => 
  array (
    'operationId' => 'getRetailDrawerCashInList',
    'method' => 'GET',
    'tag' => 'RetailDrawerCashIns',
    'path' => 'entity/retaildrawercashin',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'RetailDrawerCashInList',
    'summary' => 'Получить список Внесений денег',
    'source' => 'paths/documents/retaildrawercashins/retaildrawercashins.yaml',
  ),
  'getRetailDrawerCashInMetadata' => 
  array (
    'operationId' => 'getRetailDrawerCashInMetadata',
    'method' => 'GET',
    'tag' => 'RetailDrawerCashIns',
    'path' => 'entity/retaildrawercashin/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Метаданные Внесений денег',
    'source' => 'paths/documents/retaildrawercashins/retaildrawercashin-metadata.yaml',
  ),
  'getRetailDrawerCashInMetadataAttribute' => 
  array (
    'operationId' => 'getRetailDrawerCashInMetadataAttribute',
    'method' => 'GET',
    'tag' => 'RetailDrawerCashIns',
    'path' => 'entity/retaildrawercashin/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля Внесений денег',
    'source' => 'paths/documents/retaildrawercashins/retaildrawercashin-metadata-attribute.yaml',
  ),
  'getRetailDrawerCashInMetadataAttributeById' => 
  array (
    'operationId' => 'getRetailDrawerCashInMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'RetailDrawerCashIns',
    'path' => 'entity/retaildrawercashin/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Отдельное доп. поле Внесений денег',
    'source' => 'paths/documents/retaildrawercashins/retaildrawercashin-metadata-attribute-by-id.yaml',
  ),
  'getRetailDrawerCashInMetadataStateById' => 
  array (
    'operationId' => 'getRetailDrawerCashInMetadataStateById',
    'method' => 'GET',
    'tag' => 'RetailDrawerCashIns',
    'path' => 'entity/retaildrawercashin/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'State',
    'summary' => 'Отдельный статус Внесений денег',
    'source' => 'paths/documents/retaildrawercashins/retaildrawercashin-metadata-state-by-id.yaml',
  ),
  'getRetailDrawerCashInTemplate' => 
  array (
    'operationId' => 'getRetailDrawerCashInTemplate',
    'method' => 'PUT',
    'tag' => 'RetailDrawerCashIns',
    'path' => 'entity/retaildrawercashin/new',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => NULL,
    'responseSchema' => 'RetailDrawerCashIn',
    'summary' => 'Шаблон Внесения денег',
    'source' => 'paths/documents/retaildrawercashins/retaildrawercashin-new.yaml',
  ),
  'getRetailDrawerCashOutById' => 
  array (
    'operationId' => 'getRetailDrawerCashOutById',
    'method' => 'GET',
    'tag' => 'RetailDrawerCashOuts',
    'path' => 'entity/retaildrawercashout/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'RetailDrawerCashOut',
    'summary' => 'Получить Выплату денег',
    'source' => 'paths/documents/retaildrawercashouts/retaildrawercashout-by-id.yaml',
  ),
  'getRetailDrawerCashOutFile' => 
  array (
    'operationId' => 'getRetailDrawerCashOutFile',
    'method' => 'GET',
    'tag' => 'RetailDrawerCashOuts',
    'path' => 'entity/retaildrawercashout/{id}/files/{fileId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'File',
    'summary' => 'Получить файл выплаты денег',
    'source' => 'paths/documents/retaildrawercashouts/retaildrawercashout-file-by-id.yaml',
  ),
  'getRetailDrawerCashOutFiles' => 
  array (
    'operationId' => 'getRetailDrawerCashOutFiles',
    'method' => 'GET',
    'tag' => 'RetailDrawerCashOuts',
    'path' => 'entity/retaildrawercashout/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'MetaList',
    'summary' => 'Получить файлы выплаты денег',
    'source' => 'paths/documents/retaildrawercashouts/retaildrawercashout-files.yaml',
  ),
  'getRetailDrawerCashOutList' => 
  array (
    'operationId' => 'getRetailDrawerCashOutList',
    'method' => 'GET',
    'tag' => 'RetailDrawerCashOuts',
    'path' => 'entity/retaildrawercashout',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'RetailDrawerCashOutList',
    'summary' => 'Получить список Выплат денег',
    'source' => 'paths/documents/retaildrawercashouts/retaildrawercashouts.yaml',
  ),
  'getRetailDrawerCashOutMetadata' => 
  array (
    'operationId' => 'getRetailDrawerCashOutMetadata',
    'method' => 'GET',
    'tag' => 'RetailDrawerCashOuts',
    'path' => 'entity/retaildrawercashout/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Метаданные Выплат денег',
    'source' => 'paths/documents/retaildrawercashouts/retaildrawercashout-metadata.yaml',
  ),
  'getRetailDrawerCashOutMetadataAttribute' => 
  array (
    'operationId' => 'getRetailDrawerCashOutMetadataAttribute',
    'method' => 'GET',
    'tag' => 'RetailDrawerCashOuts',
    'path' => 'entity/retaildrawercashout/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля Выплат денег',
    'source' => 'paths/documents/retaildrawercashouts/retaildrawercashout-metadata-attribute.yaml',
  ),
  'getRetailDrawerCashOutMetadataAttributeById' => 
  array (
    'operationId' => 'getRetailDrawerCashOutMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'RetailDrawerCashOuts',
    'path' => 'entity/retaildrawercashout/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Отдельное доп. поле Выплат денег',
    'source' => 'paths/documents/retaildrawercashouts/retaildrawercashout-metadata-attribute-by-id.yaml',
  ),
  'getRetailDrawerCashOutMetadataStateById' => 
  array (
    'operationId' => 'getRetailDrawerCashOutMetadataStateById',
    'method' => 'GET',
    'tag' => 'RetailDrawerCashOuts',
    'path' => 'entity/retaildrawercashout/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'State',
    'summary' => 'Отдельный статус Выплат денег',
    'source' => 'paths/documents/retaildrawercashouts/retaildrawercashout-metadata-state-by-id.yaml',
  ),
  'getRetailDrawerCashOutTemplate' => 
  array (
    'operationId' => 'getRetailDrawerCashOutTemplate',
    'method' => 'PUT',
    'tag' => 'RetailDrawerCashOuts',
    'path' => 'entity/retaildrawercashout/new',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => NULL,
    'responseSchema' => 'RetailDrawerCashOut',
    'summary' => 'Шаблон Выплаты денег',
    'source' => 'paths/documents/retaildrawercashouts/retaildrawercashout-new.yaml',
  ),
  'getRetailSalesReturnById' => 
  array (
    'operationId' => 'getRetailSalesReturnById',
    'method' => 'GET',
    'tag' => 'RetailSalesReturns',
    'path' => 'entity/retailsalesreturn/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'RetailSalesReturn',
    'summary' => 'Получить Розничный возврат',
    'source' => 'paths/documents/retailsalesreturns/retailsalesreturn-by-id.yaml',
  ),
  'getRetailSalesReturnMetadata' => 
  array (
    'operationId' => 'getRetailSalesReturnMetadata',
    'method' => 'GET',
    'tag' => 'RetailSalesReturns',
    'path' => 'entity/retailsalesreturn/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Метаданные Розничных возвратов',
    'source' => 'paths/documents/retailsalesreturns/retailsalesreturn-metadata.yaml',
  ),
  'getRetailSalesReturnMetadataAttribute' => 
  array (
    'operationId' => 'getRetailSalesReturnMetadataAttribute',
    'method' => 'GET',
    'tag' => 'RetailSalesReturns',
    'path' => 'entity/retailsalesreturn/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля Розничного возврата',
    'source' => 'paths/documents/retailsalesreturns/retailsalesreturn-metadata-attribute.yaml',
  ),
  'getRetailSalesReturnMetadataAttributeById' => 
  array (
    'operationId' => 'getRetailSalesReturnMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'RetailSalesReturns',
    'path' => 'entity/retailsalesreturn/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Отдельное доп. поле Розничного возврата',
    'source' => 'paths/documents/retailsalesreturns/retailsalesreturn-metadata-attribute-by-id.yaml',
  ),
  'getRetailSalesReturnMetadataStateById' => 
  array (
    'operationId' => 'getRetailSalesReturnMetadataStateById',
    'method' => 'GET',
    'tag' => 'RetailSalesReturns',
    'path' => 'entity/retailsalesreturn/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'State',
    'summary' => 'Отдельный статус Розничного возврата',
    'source' => 'paths/documents/retailsalesreturns/retailsalesreturn-metadata-state-by-id.yaml',
  ),
  'getRetailSalesReturnPositionById' => 
  array (
    'operationId' => 'getRetailSalesReturnPositionById',
    'method' => 'GET',
    'tag' => 'RetailSalesReturns',
    'path' => 'entity/retailsalesreturn/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'RetailSalesReturnPosition',
    'summary' => 'Получить позицию Розничного возврата',
    'source' => 'paths/documents/retailsalesreturns/retailsalesreturn-position-by-id.yaml',
  ),
  'getRetailSalesReturnPositions' => 
  array (
    'operationId' => 'getRetailSalesReturnPositions',
    'method' => 'GET',
    'tag' => 'RetailSalesReturns',
    'path' => 'entity/retailsalesreturn/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
      3 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'RetailSalesReturnPositionList',
    'summary' => 'Получить позиции Розничного возврата',
    'source' => 'paths/documents/retailsalesreturns/retailsalesreturn-positions.yaml',
  ),
  'getRetailSalesReturnTemplate' => 
  array (
    'operationId' => 'getRetailSalesReturnTemplate',
    'method' => 'PUT',
    'tag' => 'RetailSalesReturns',
    'path' => 'entity/retailsalesreturn/new',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => NULL,
    'responseSchema' => 'RetailSalesReturn',
    'summary' => 'Шаблон Розничного возврата',
    'source' => 'paths/documents/retailsalesreturns/retailsalesreturn-new.yaml',
  ),
  'getRetailSalesReturns' => 
  array (
    'operationId' => 'getRetailSalesReturns',
    'method' => 'GET',
    'tag' => 'RetailSalesReturns',
    'path' => 'entity/retailsalesreturn',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'expand',
      4 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'RetailSalesReturnList',
    'summary' => 'Получить список Розничных возвратов',
    'source' => 'paths/documents/retailsalesreturns/retailsalesreturns.yaml',
  ),
  'getRetailShiftById' => 
  array (
    'operationId' => 'getRetailShiftById',
    'method' => 'GET',
    'tag' => 'RetailShifts',
    'path' => 'entity/retailshift/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'RetailShift',
    'summary' => 'Получить Розничную смену',
    'source' => 'paths/documents/retailshifts/retailshift-by-id.yaml',
  ),
  'getRetailShiftMetadata' => 
  array (
    'operationId' => 'getRetailShiftMetadata',
    'method' => 'GET',
    'tag' => 'RetailShifts',
    'path' => 'entity/retailshift/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Метаданные Розничных смен',
    'source' => 'paths/documents/retailshifts/retailshift-metadata.yaml',
  ),
  'getRetailShiftMetadataAttribute' => 
  array (
    'operationId' => 'getRetailShiftMetadataAttribute',
    'method' => 'GET',
    'tag' => 'RetailShifts',
    'path' => 'entity/retailshift/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля Розничной смены',
    'source' => 'paths/documents/retailshifts/retailshift-metadata-attribute.yaml',
  ),
  'getRetailShiftMetadataAttributeById' => 
  array (
    'operationId' => 'getRetailShiftMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'RetailShifts',
    'path' => 'entity/retailshift/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Отдельное доп. поле Розничной смены',
    'source' => 'paths/documents/retailshifts/retailshift-metadata-attribute-by-id.yaml',
  ),
  'getRetailShifts' => 
  array (
    'operationId' => 'getRetailShifts',
    'method' => 'GET',
    'tag' => 'RetailShifts',
    'path' => 'entity/retailshift',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'RetailShiftList',
    'summary' => 'Получить список Розничных смен',
    'source' => 'paths/documents/retailshifts/retailshifts.yaml',
  ),
  'getRetailStoreById' => 
  array (
    'operationId' => 'getRetailStoreById',
    'method' => 'GET',
    'tag' => 'RetailStores',
    'path' => 'entity/retailstore/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'RetailStore',
    'summary' => 'Получить точку продаж',
    'source' => 'paths/dictionaries/retailstores/retailstore-by-id.yaml',
  ),
  'getRetailStores' => 
  array (
    'operationId' => 'getRetailStores',
    'method' => 'GET',
    'tag' => 'RetailStores',
    'path' => 'entity/retailstore',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'RetailStoreList',
    'summary' => 'Получить точки продаж',
    'source' => 'paths/dictionaries/retailstores/retailstores.yaml',
  ),
  'getRoleAdmin' => 
  array (
    'operationId' => 'getRoleAdmin',
    'method' => 'GET',
    'tag' => 'Employees',
    'path' => 'entity/role/admin',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'EmployeeRole',
    'summary' => 'Получить роль администратора',
    'source' => 'paths/dictionaries/employees/role-admin.yaml',
  ),
  'getRoleCashier' => 
  array (
    'operationId' => 'getRoleCashier',
    'method' => 'GET',
    'tag' => 'Employees',
    'path' => 'entity/role/cashier',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'EmployeeRole',
    'summary' => 'Получить роль кассира',
    'source' => 'paths/dictionaries/employees/role-cashier.yaml',
  ),
  'getRoleIndividual' => 
  array (
    'operationId' => 'getRoleIndividual',
    'method' => 'GET',
    'tag' => 'Employees',
    'path' => 'entity/role/individual',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'EmployeeRole',
    'summary' => 'Получить индивидуальную роль',
    'source' => 'paths/dictionaries/employees/role-individual.yaml',
  ),
  'getRoleOwner' => 
  array (
    'operationId' => 'getRoleOwner',
    'method' => 'GET',
    'tag' => 'Employees',
    'path' => 'entity/role/owner',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'EmployeeRole',
    'summary' => 'Получить роль владельца аккаунта',
    'source' => 'paths/dictionaries/employees/role-owner.yaml',
  ),
  'getRoleWorker' => 
  array (
    'operationId' => 'getRoleWorker',
    'method' => 'GET',
    'tag' => 'Employees',
    'path' => 'entity/role/worker',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'EmployeeRole',
    'summary' => 'Получить роль сотрудника производства',
    'source' => 'paths/dictionaries/employees/role-worker.yaml',
  ),
  'getSalePlatformById' => 
  array (
    'operationId' => 'getSalePlatformById',
    'method' => 'GET',
    'tag' => 'SalePlatforms',
    'path' => 'entity/saleplatform/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'SalePlatform',
    'summary' => 'Получить Площадку для продаж по ID',
    'source' => 'paths/dictionaries/saleplatforms/saleplatform-by-id.yaml',
  ),
  'getSalePlatforms' => 
  array (
    'operationId' => 'getSalePlatforms',
    'method' => 'GET',
    'tag' => 'SalePlatforms',
    'path' => 'entity/saleplatform',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'SalePlatformList',
    'summary' => 'Получить список площадок для продаж',
    'source' => 'paths/dictionaries/saleplatforms/saleplatforms.yaml',
  ),
  'getSalesChannelById' => 
  array (
    'operationId' => 'getSalesChannelById',
    'method' => 'GET',
    'tag' => 'SalesChannels',
    'path' => 'entity/saleschannel/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'SalesChannel',
    'summary' => 'Получить Канал продаж по ID',
    'source' => 'paths/dictionaries/saleschannels/saleschannel-by-id.yaml',
  ),
  'getSalesChannels' => 
  array (
    'operationId' => 'getSalesChannels',
    'method' => 'GET',
    'tag' => 'SalesChannels',
    'path' => 'entity/saleschannel',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'SalesChannelList',
    'summary' => 'Получить Каналы продаж',
    'source' => 'paths/dictionaries/saleschannels/saleschannels.yaml',
  ),
  'getSalesReturnById' => 
  array (
    'operationId' => 'getSalesReturnById',
    'method' => 'GET',
    'tag' => 'SalesReturns',
    'path' => 'entity/salesreturn/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'SalesReturn',
    'summary' => 'Получить Возврат покупателя',
    'source' => 'paths/documents/salesreturns/salesreturn-by-id.yaml',
  ),
  'getSalesReturnList' => 
  array (
    'operationId' => 'getSalesReturnList',
    'method' => 'GET',
    'tag' => 'SalesReturns',
    'path' => 'entity/salesreturn',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'expand',
      4 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'SalesReturnList',
    'summary' => 'Получить список Возвратов покупателей',
    'source' => 'paths/documents/salesreturns/salesreturns.yaml',
  ),
  'getSalesReturnMetadata' => 
  array (
    'operationId' => 'getSalesReturnMetadata',
    'method' => 'GET',
    'tag' => 'SalesReturns',
    'path' => 'entity/salesreturn/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Метаданные Возвратов покупателей',
    'source' => 'paths/documents/salesreturns/salesreturn-metadata.yaml',
  ),
  'getSalesReturnMetadataAttribute' => 
  array (
    'operationId' => 'getSalesReturnMetadataAttribute',
    'method' => 'GET',
    'tag' => 'SalesReturns',
    'path' => 'entity/salesreturn/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля Возврата покупателя',
    'source' => 'paths/documents/salesreturns/salesreturn-metadata-attribute.yaml',
  ),
  'getSalesReturnMetadataAttributeById' => 
  array (
    'operationId' => 'getSalesReturnMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'SalesReturns',
    'path' => 'entity/salesreturn/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Отдельное доп. поле Возврата покупателя',
    'source' => 'paths/documents/salesreturns/salesreturn-metadata-attribute-by-id.yaml',
  ),
  'getSalesReturnMetadataStateById' => 
  array (
    'operationId' => 'getSalesReturnMetadataStateById',
    'method' => 'GET',
    'tag' => 'SalesReturns',
    'path' => 'entity/salesreturn/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'State',
    'summary' => 'Отдельный статус Возврата покупателя',
    'source' => 'paths/documents/salesreturns/salesreturn-metadata-state-by-id.yaml',
  ),
  'getSalesReturnPositionById' => 
  array (
    'operationId' => 'getSalesReturnPositionById',
    'method' => 'GET',
    'tag' => 'SalesReturns',
    'path' => 'entity/salesreturn/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'SalesReturnPosition',
    'summary' => 'Получить позицию Возврата покупателя',
    'source' => 'paths/documents/salesreturns/salesreturn-position-by-id.yaml',
  ),
  'getSalesReturnPositions' => 
  array (
    'operationId' => 'getSalesReturnPositions',
    'method' => 'GET',
    'tag' => 'SalesReturns',
    'path' => 'entity/salesreturn/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
      3 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'SalesReturnPositionList',
    'summary' => 'Получить позиции Возврата покупателя',
    'source' => 'paths/documents/salesreturns/salesreturn-positions.yaml',
  ),
  'getSalesReturnTemplate' => 
  array (
    'operationId' => 'getSalesReturnTemplate',
    'method' => 'PUT',
    'tag' => 'SalesReturns',
    'path' => 'entity/salesreturn/new',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => NULL,
    'responseSchema' => 'SalesReturn',
    'summary' => 'Шаблон Возврата покупателя',
    'source' => 'paths/documents/salesreturns/salesreturn-new.yaml',
  ),
  'getServiceById' => 
  array (
    'operationId' => 'getServiceById',
    'method' => 'GET',
    'tag' => 'Services',
    'path' => 'entity/service/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Service',
    'summary' => 'Получить услугу по ID',
    'source' => 'paths/dictionaries/services/service-by-id.yaml',
  ),
  'getServiceFiles' => 
  array (
    'operationId' => 'getServiceFiles',
    'method' => 'GET',
    'tag' => 'Services',
    'path' => 'entity/service/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'MetaList',
    'summary' => 'Получить файлы услуги',
    'source' => 'paths/dictionaries/services/service-files.yaml',
  ),
  'getServices' => 
  array (
    'operationId' => 'getServices',
    'method' => 'GET',
    'tag' => 'Services',
    'path' => 'entity/service',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ServiceList',
    'summary' => 'Получить список товаров',
    'source' => 'paths/dictionaries/services/services.yaml',
  ),
  'getSpecialPriceDiscountById' => 
  array (
    'operationId' => 'getSpecialPriceDiscountById',
    'method' => 'GET',
    'tag' => 'Discounts',
    'path' => 'entity/specialpricediscount/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'SpecialPriceDiscount',
    'summary' => 'Получить специальную цену по ID',
    'source' => 'paths/dictionaries/discounts/specialpricediscount-by-id.yaml',
  ),
  'getStoreById' => 
  array (
    'operationId' => 'getStoreById',
    'method' => 'GET',
    'tag' => 'Stores',
    'path' => 'entity/store/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Store',
    'summary' => 'Получить Склад',
    'source' => 'paths/dictionaries/stores/store-by-id.yaml',
  ),
  'getStoreMetadata' => 
  array (
    'operationId' => 'getStoreMetadata',
    'method' => 'GET',
    'tag' => 'Stores',
    'path' => 'entity/store/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'StoreMetadata',
    'summary' => 'Метаданные Складов',
    'source' => 'paths/dictionaries/stores/store-metadata.yaml',
  ),
  'getStoreMetadataAttribute' => 
  array (
    'operationId' => 'getStoreMetadataAttribute',
    'method' => 'GET',
    'tag' => 'Stores',
    'path' => 'entity/store/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля Store',
    'source' => 'paths/dictionaries/stores/store-metadata-attribute.yaml',
  ),
  'getStoreMetadataAttributeById' => 
  array (
    'operationId' => 'getStoreMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'Stores',
    'path' => 'entity/store/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Отдельное доп. поле Склада',
    'source' => 'paths/dictionaries/stores/store-metadata-attribute-by-id.yaml',
  ),
  'getStoreSlotById' => 
  array (
    'operationId' => 'getStoreSlotById',
    'method' => 'GET',
    'tag' => 'Stores',
    'path' => 'entity/store/{storeId}/slots/{id}',
    'pathParameters' => 
    array (
      0 => 'storeId',
      1 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'StoreSlot',
    'summary' => 'Получить ячейку склада',
    'source' => 'paths/dictionaries/stores/store-slot-by-id.yaml',
  ),
  'getStoreSlots' => 
  array (
    'operationId' => 'getStoreSlots',
    'method' => 'GET',
    'tag' => 'Stores',
    'path' => 'entity/store/{storeId}/slots',
    'pathParameters' => 
    array (
      0 => 'storeId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'StoreSlotList',
    'summary' => 'Получить ячейки склада',
    'source' => 'paths/dictionaries/stores/store-slots.yaml',
  ),
  'getStoreZoneById' => 
  array (
    'operationId' => 'getStoreZoneById',
    'method' => 'GET',
    'tag' => 'Stores',
    'path' => 'entity/store/{storeId}/zones/{id}',
    'pathParameters' => 
    array (
      0 => 'storeId',
      1 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'StoreZone',
    'summary' => 'Получить зону склада',
    'source' => 'paths/dictionaries/stores/store-zone-by-id.yaml',
  ),
  'getStoreZones' => 
  array (
    'operationId' => 'getStoreZones',
    'method' => 'GET',
    'tag' => 'Stores',
    'path' => 'entity/store/{storeId}/zones',
    'pathParameters' => 
    array (
      0 => 'storeId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'StoreZoneList',
    'summary' => 'Получить зоны склада',
    'source' => 'paths/dictionaries/stores/store-zones.yaml',
  ),
  'getStores' => 
  array (
    'operationId' => 'getStores',
    'method' => 'GET',
    'tag' => 'Stores',
    'path' => 'entity/store',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'StoreList',
    'summary' => 'Получить Склады',
    'source' => 'paths/dictionaries/stores/stores.yaml',
  ),
  'getSubscription' => 
  array (
    'operationId' => 'getSubscription',
    'method' => 'GET',
    'tag' => 'Subscriptions',
    'path' => 'accountSettings/subscription',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Subscription',
    'summary' => 'Получить Подписку компании',
    'source' => 'paths/dictionaries/companysettings/companysubscription.yaml',
  ),
  'getSupplyById' => 
  array (
    'operationId' => 'getSupplyById',
    'method' => 'GET',
    'tag' => 'Supplies',
    'path' => 'entity/supply/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Supply',
    'summary' => 'Получить Приемку',
    'source' => 'paths/documents/supplies/supply-by-id.yaml',
  ),
  'getSupplyFiles' => 
  array (
    'operationId' => 'getSupplyFiles',
    'method' => 'GET',
    'tag' => 'Supplies',
    'path' => 'entity/supply/{id}/files',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'MetaList',
    'summary' => 'Получить файлы Приемки',
    'source' => 'paths/documents/supplies/supply-files.yaml',
  ),
  'getSupplyList' => 
  array (
    'operationId' => 'getSupplyList',
    'method' => 'GET',
    'tag' => 'Supplies',
    'path' => 'entity/supply',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'expand',
      4 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'SupplyList',
    'summary' => 'Получить список Приемок',
    'source' => 'paths/documents/supplies/supplies.yaml',
  ),
  'getSupplyMetadata' => 
  array (
    'operationId' => 'getSupplyMetadata',
    'method' => 'GET',
    'tag' => 'Supplies',
    'path' => 'entity/supply/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Метаданные Приемок',
    'source' => 'paths/documents/supplies/supply-metadata.yaml',
  ),
  'getSupplyMetadataAttribute' => 
  array (
    'operationId' => 'getSupplyMetadataAttribute',
    'method' => 'GET',
    'tag' => 'Supplies',
    'path' => 'entity/supply/metadata/attributes',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'offset',
      1 => 'limit',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfoList',
    'summary' => 'Доп. поля Приемки',
    'source' => 'paths/documents/supplies/supply-metadata-attribute.yaml',
  ),
  'getSupplyMetadataAttributeById' => 
  array (
    'operationId' => 'getSupplyMetadataAttributeById',
    'method' => 'GET',
    'tag' => 'Supplies',
    'path' => 'entity/supply/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Отдельное доп. поле Приемки',
    'source' => 'paths/documents/supplies/supply-metadata-attribute-by-id.yaml',
  ),
  'getSupplyMetadataStateById' => 
  array (
    'operationId' => 'getSupplyMetadataStateById',
    'method' => 'GET',
    'tag' => 'Supplies',
    'path' => 'entity/supply/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'State',
    'summary' => 'Отдельный статус Приемки',
    'source' => 'paths/documents/supplies/supply-metadata-state-by-id.yaml',
  ),
  'getSupplyPositionById' => 
  array (
    'operationId' => 'getSupplyPositionById',
    'method' => 'GET',
    'tag' => 'Supplies',
    'path' => 'entity/supply/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'SupplyPosition',
    'summary' => 'Получить позицию Приемки',
    'source' => 'paths/documents/supplies/supply-position-by-id.yaml',
  ),
  'getSupplyPositions' => 
  array (
    'operationId' => 'getSupplyPositions',
    'method' => 'GET',
    'tag' => 'Supplies',
    'path' => 'entity/supply/{id}/positions',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'expand',
      3 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'SupplyPositionList',
    'summary' => 'Получить позиции Приемки',
    'source' => 'paths/documents/supplies/supply-positions.yaml',
  ),
  'getSupplyTemplate' => 
  array (
    'operationId' => 'getSupplyTemplate',
    'method' => 'PUT',
    'tag' => 'Supplies',
    'path' => 'entity/supply/new',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => NULL,
    'responseSchema' => 'Supply',
    'summary' => 'Шаблон Приемки',
    'source' => 'paths/documents/supplies/supply-new.yaml',
  ),
  'getTaskById' => 
  array (
    'operationId' => 'getTaskById',
    'method' => 'GET',
    'tag' => 'Tasks',
    'path' => 'entity/task/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Task',
    'summary' => 'Получить задачу по ID',
    'source' => 'paths/dictionaries/tasks/task-by-id.yaml',
  ),
  'getTaskMetadata' => 
  array (
    'operationId' => 'getTaskMetadata',
    'method' => 'GET',
    'tag' => 'Tasks',
    'path' => 'entity/task/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'DocumentMetadata',
    'summary' => 'Получить метаданные задач',
    'source' => 'paths/dictionaries/tasks/task-metadata.yaml',
  ),
  'getTaskNoteById' => 
  array (
    'operationId' => 'getTaskNoteById',
    'method' => 'GET',
    'tag' => 'Tasks',
    'path' => 'entity/task/{id}/notes/{noteId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'noteId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'TaskNote',
    'summary' => 'Получить комментарий к Задаче по ID',
    'source' => 'paths/dictionaries/tasks/task-note-by-id.yaml',
  ),
  'getTaskNotes' => 
  array (
    'operationId' => 'getTaskNotes',
    'method' => 'GET',
    'tag' => 'Tasks',
    'path' => 'entity/task/{id}/notes',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'TaskNoteList',
    'summary' => 'Получить комментарии Задачи',
    'source' => 'paths/dictionaries/tasks/task-notes.yaml',
  ),
  'getTasks' => 
  array (
    'operationId' => 'getTasks',
    'method' => 'GET',
    'tag' => 'Tasks',
    'path' => 'entity/task',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'filter',
      3 => 'expand',
      4 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'TaskList',
    'summary' => 'Получить список задач',
    'source' => 'paths/dictionaries/tasks/tasks.yaml',
  ),
  'getTaxRateById' => 
  array (
    'operationId' => 'getTaxRateById',
    'method' => 'GET',
    'tag' => 'TaxRates',
    'path' => 'entity/taxrate/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'TaxRate',
    'summary' => 'Получить ставку НДС по ID',
    'source' => 'paths/dictionaries/taxrates/taxrate-by-id.yaml',
  ),
  'getTaxRates' => 
  array (
    'operationId' => 'getTaxRates',
    'method' => 'GET',
    'tag' => 'TaxRates',
    'path' => 'entity/taxrate',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'TaxRateList',
    'summary' => 'Получить список ставок НДС',
    'source' => 'paths/dictionaries/taxrates/taxrates.yaml',
  ),
  'getThingById' => 
  array (
    'operationId' => 'getThingById',
    'method' => 'GET',
    'tag' => 'Things',
    'path' => 'entity/thing/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Thing',
    'summary' => 'Получить Серийный номер',
    'source' => 'paths/dictionaries/things/thing-by-id.yaml',
  ),
  'getThings' => 
  array (
    'operationId' => 'getThings',
    'method' => 'GET',
    'tag' => 'Things',
    'path' => 'entity/thing',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'ThingList',
    'summary' => 'Получить Серийные номера',
    'source' => 'paths/dictionaries/things/things.yaml',
  ),
  'getUomById' => 
  array (
    'operationId' => 'getUomById',
    'method' => 'GET',
    'tag' => 'Uoms',
    'path' => 'entity/uom/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Uom',
    'summary' => 'Получить единицу измерения по ID',
    'source' => 'paths/dictionaries/uoms/uom-by-id.yaml',
  ),
  'getUoms' => 
  array (
    'operationId' => 'getUoms',
    'method' => 'GET',
    'tag' => 'Uoms',
    'path' => 'entity/uom',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'UomList',
    'summary' => 'Получить список единиц измерения',
    'source' => 'paths/dictionaries/uoms/uoms.yaml',
  ),
  'getUserSettings' => 
  array (
    'operationId' => 'getUserSettings',
    'method' => 'GET',
    'tag' => 'UserSettings',
    'path' => 'context/usersettings',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'UserSettings',
    'summary' => 'Получить настройки пользователя',
    'source' => 'paths/dictionaries/usersettings/usersettings.yaml',
  ),
  'getVariantById' => 
  array (
    'operationId' => 'getVariantById',
    'method' => 'GET',
    'tag' => 'Variants',
    'path' => 'entity/variant/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Variant',
    'summary' => 'Получить Модификацию',
    'source' => 'paths/dictionaries/variants/variant-by-id.yaml',
  ),
  'getVariantCharacteristicById' => 
  array (
    'operationId' => 'getVariantCharacteristicById',
    'method' => 'GET',
    'tag' => 'VariantCharacteristics',
    'path' => 'entity/variant/metadata/characteristics/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'VariantCharacteristic',
    'summary' => 'Получить Характеристику модификаций',
    'source' => 'paths/dictionaries/variants/variantcharacteristics-by-id.yaml',
  ),
  'getVariantCharacteristics' => 
  array (
    'operationId' => 'getVariantCharacteristics',
    'method' => 'GET',
    'tag' => 'VariantCharacteristics',
    'path' => 'entity/variant/metadata/characteristics',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Meta',
    'summary' => 'Получить список Характеристики модификаций',
    'source' => 'paths/dictionaries/variants/variantcharacteristics.yaml',
  ),
  'getVariantMetadata' => 
  array (
    'operationId' => 'getVariantMetadata',
    'method' => 'GET',
    'tag' => 'Variants',
    'path' => 'entity/variant/metadata',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'VariantMetadata',
    'summary' => 'Метаданные Модификаций',
    'source' => 'paths/dictionaries/variants/variants-metadata.yaml',
  ),
  'getVariants' => 
  array (
    'operationId' => 'getVariants',
    'method' => 'GET',
    'tag' => 'Variants',
    'path' => 'entity/variant',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'fields',
      6 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'VariantList',
    'summary' => 'Получить список Модификаций',
    'source' => 'paths/dictionaries/variants/variants.yaml',
  ),
  'getWebhookById' => 
  array (
    'operationId' => 'getWebhookById',
    'method' => 'GET',
    'tag' => 'Webhooks',
    'path' => 'entity/webhook/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'Webhook',
    'summary' => 'Получить вебхук по ID',
    'source' => 'paths/dictionaries/webhooks/webhook-by-id.yaml',
  ),
  'getWebhookStockById' => 
  array (
    'operationId' => 'getWebhookStockById',
    'method' => 'GET',
    'tag' => 'WebhookStocks',
    'path' => 'entity/webhookstock/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'WebhookStock',
    'summary' => 'Получить вебхук на изменение остатков по ID',
    'source' => 'paths/dictionaries/webhookstocks/webhookstock-by-id.yaml',
  ),
  'getWebhookStocks' => 
  array (
    'operationId' => 'getWebhookStocks',
    'method' => 'GET',
    'tag' => 'WebhookStocks',
    'path' => 'entity/webhookstock',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'WebhookStockList',
    'summary' => 'Получить список вебхуков на изменение остатков',
    'source' => 'paths/dictionaries/webhookstocks/webhookstocks.yaml',
  ),
  'getWebhooks' => 
  array (
    'operationId' => 'getWebhooks',
    'method' => 'GET',
    'tag' => 'Webhooks',
    'path' => 'entity/webhook',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'search',
      3 => 'filter',
      4 => 'expand',
      5 => 'order',
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'WebhookList',
    'summary' => 'Получить список вебхуков',
    'source' => 'paths/dictionaries/webhooks/webhooks.yaml',
  ),
  'printLabels' => 
  array (
    'operationId' => 'printLabels',
    'method' => 'POST',
    'tag' => 'Labels',
    'path' => 'entity/{type}/{id}/export',
    'pathParameters' => 
    array (
      0 => 'type',
      1 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'LabelPrintRequest',
    'responseSchema' => NULL,
    'summary' => 'Запрос на печать этикеток и ценников',
    'source' => 'paths/dictionaries/labels/labels-print.yaml',
  ),
  'recalculateInventoryCalculatedQuantity' => 
  array (
    'operationId' => 'recalculateInventoryCalculatedQuantity',
    'method' => 'PUT',
    'tag' => 'Inventories',
    'path' => 'rpc/inventory/{id}/recalcCalculatedQuantity',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Пересчитать расчетный остаток в Инвентаризации',
    'source' => 'paths/documents/inventories/inventory-recalc-calculated-quantity.yaml',
  ),
  'resetEmployeePassword' => 
  array (
    'operationId' => 'resetEmployeePassword',
    'method' => 'PUT',
    'tag' => 'Employees',
    'path' => 'entity/employee/{id}/access/resetpassword',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => NULL,
    'summary' => 'Сбросить пароль сотрудника',
    'source' => 'paths/dictionaries/employees/employee-access-resetpassword.yaml',
  ),
  'updateAccumulationDiscount' => 
  array (
    'operationId' => 'updateAccumulationDiscount',
    'method' => 'PUT',
    'tag' => 'Discounts',
    'path' => 'entity/accumulationdiscount/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AccumulationDiscount',
    'responseSchema' => 'AccumulationDiscount',
    'summary' => 'Изменить накопительную скидку',
    'source' => 'paths/dictionaries/discounts/accumulationdiscount-by-id.yaml',
  ),
  'updateAssortmentSettings' => 
  array (
    'operationId' => 'updateAssortmentSettings',
    'method' => 'PUT',
    'tag' => 'Assortment',
    'path' => 'entity/assortment/settings',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AssortmentSettings',
    'responseSchema' => 'AssortmentSettings',
    'summary' => 'Изменить настройки ассортимента',
    'source' => 'paths/dictionaries/assortments/assortments-settings.yaml',
  ),
  'updateBonusProgram' => 
  array (
    'operationId' => 'updateBonusProgram',
    'method' => 'PUT',
    'tag' => 'BonusPrograms',
    'path' => 'entity/bonusprogram/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'BonusProgram',
    'responseSchema' => 'BonusProgram',
    'summary' => 'Изменить бонусную программу',
    'source' => 'paths/dictionaries/bonusprograms/bonusprogram-by-id.yaml',
  ),
  'updateBonusTransaction' => 
  array (
    'operationId' => 'updateBonusTransaction',
    'method' => 'PUT',
    'tag' => 'BonusTransactions',
    'path' => 'entity/bonustransaction/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'BonusTransaction',
    'responseSchema' => 'BonusTransaction',
    'summary' => 'Изменить бонусную операцию',
    'source' => 'paths/dictionaries/bonustransactions/bonustransaction-by-id.yaml',
  ),
  'updateBundle' => 
  array (
    'operationId' => 'updateBundle',
    'method' => 'PUT',
    'tag' => 'Bundles',
    'path' => 'entity/bundle/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Bundle',
    'responseSchema' => 'Bundle',
    'summary' => 'Изменить Комплект',
    'source' => 'paths/dictionaries/bundles/bundle-by-id.yaml',
  ),
  'updateBundleComponent' => 
  array (
    'operationId' => 'updateBundleComponent',
    'method' => 'PUT',
    'tag' => 'Bundles',
    'path' => 'entity/bundle/{id}/components/{componentId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'componentId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'BundleComponent',
    'responseSchema' => 'BundleComponent',
    'summary' => 'Изменить компонент',
    'source' => 'paths/dictionaries/bundles/bundle-component-by-id.yaml',
  ),
  'updateCashIn' => 
  array (
    'operationId' => 'updateCashIn',
    'method' => 'PUT',
    'tag' => 'CashIns',
    'path' => 'entity/cashin/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'CashIn',
    'responseSchema' => 'CashIn',
    'summary' => 'Изменить CashIn',
    'source' => 'paths/documents/cashins/cashin-by-id.yaml',
  ),
  'updateCashInMetadataAttributeById' => 
  array (
    'operationId' => 'updateCashInMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'CashIns',
    'path' => 'entity/cashin/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле CashIn',
    'source' => 'paths/documents/cashins/cashin-metadata-attribute-by-id.yaml',
  ),
  'updateCashInMetadataStateById' => 
  array (
    'operationId' => 'updateCashInMetadataStateById',
    'method' => 'PUT',
    'tag' => 'CashIns',
    'path' => 'entity/cashin/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Обновить отдельный статус CashIn',
    'source' => 'paths/documents/cashins/cashin-metadata-state-by-id.yaml',
  ),
  'updateCashOut' => 
  array (
    'operationId' => 'updateCashOut',
    'method' => 'PUT',
    'tag' => 'CashOuts',
    'path' => 'entity/cashout/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'CashOut',
    'responseSchema' => 'CashOut',
    'summary' => 'Изменить CashOut',
    'source' => 'paths/documents/cashouts/cashout-by-id.yaml',
  ),
  'updateCashOutMetadataAttributeById' => 
  array (
    'operationId' => 'updateCashOutMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'CashOuts',
    'path' => 'entity/cashout/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле CashOut',
    'source' => 'paths/documents/cashouts/cashout-metadata-attribute-by-id.yaml',
  ),
  'updateCashOutMetadataStateById' => 
  array (
    'operationId' => 'updateCashOutMetadataStateById',
    'method' => 'PUT',
    'tag' => 'CashOuts',
    'path' => 'entity/cashout/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Обновить отдельный статус CashOut',
    'source' => 'paths/documents/cashouts/cashout-metadata-state-by-id.yaml',
  ),
  'updateCommissionReportIn' => 
  array (
    'operationId' => 'updateCommissionReportIn',
    'method' => 'PUT',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'CommissionReportIn',
    'responseSchema' => 'CommissionReportIn',
    'summary' => 'Изменить CommissionReportIn',
    'source' => 'paths/documents/commissionreportins/commissionreportin-by-id.yaml',
  ),
  'updateCommissionReportInMetadataAttributeById' => 
  array (
    'operationId' => 'updateCommissionReportInMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле CommissionReportIn',
    'source' => 'paths/documents/commissionreportins/commissionreportin-metadata-attribute-by-id.yaml',
  ),
  'updateCommissionReportInMetadataStateById' => 
  array (
    'operationId' => 'updateCommissionReportInMetadataStateById',
    'method' => 'PUT',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Обновить отдельный статус CommissionReportIn',
    'source' => 'paths/documents/commissionreportins/commissionreportin-metadata-state-by-id.yaml',
  ),
  'updateCommissionReportInPosition' => 
  array (
    'operationId' => 'updateCommissionReportInPosition',
    'method' => 'PUT',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'CommissionReportInPosition',
    'responseSchema' => 'CommissionReportInPosition',
    'summary' => 'Изменить позицию CommissionReportIn',
    'source' => 'paths/documents/commissionreportins/commissionreportin-position-by-id.yaml',
  ),
  'updateCommissionReportInReturnedPosition' => 
  array (
    'operationId' => 'updateCommissionReportInReturnedPosition',
    'method' => 'PUT',
    'tag' => 'CommissionReportIns',
    'path' => 'entity/commissionreportin/{id}/returntocommissionerpositions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'CommissionReportInReturnedPosition',
    'responseSchema' => 'CommissionReportInReturnedPosition',
    'summary' => 'Изменить позицию возврата на склад комиссионера',
    'source' => 'paths/documents/commissionreportins/commissionreportin-returntocommissionerposition-by-id.yaml',
  ),
  'updateCommissionReportOut' => 
  array (
    'operationId' => 'updateCommissionReportOut',
    'method' => 'PUT',
    'tag' => 'CommissionReportOuts',
    'path' => 'entity/commissionreportout/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'CommissionReportOut',
    'responseSchema' => 'CommissionReportOut',
    'summary' => 'Изменить CommissionReportOut',
    'source' => 'paths/documents/commissionreportouts/commissionreportout-by-id.yaml',
  ),
  'updateCommissionReportOutMetadataAttributeById' => 
  array (
    'operationId' => 'updateCommissionReportOutMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'CommissionReportOuts',
    'path' => 'entity/commissionreportout/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле CommissionReportOut',
    'source' => 'paths/documents/commissionreportouts/commissionreportout-metadata-attribute-by-id.yaml',
  ),
  'updateCommissionReportOutMetadataStateById' => 
  array (
    'operationId' => 'updateCommissionReportOutMetadataStateById',
    'method' => 'PUT',
    'tag' => 'CommissionReportOuts',
    'path' => 'entity/commissionreportout/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Обновить отдельный статус CommissionReportOut',
    'source' => 'paths/documents/commissionreportouts/commissionreportout-metadata-state-by-id.yaml',
  ),
  'updateCommissionReportOutPosition' => 
  array (
    'operationId' => 'updateCommissionReportOutPosition',
    'method' => 'PUT',
    'tag' => 'CommissionReportOuts',
    'path' => 'entity/commissionreportout/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'CommissionReportOutPosition',
    'responseSchema' => 'CommissionReportOutPosition',
    'summary' => 'Изменить позицию CommissionReportOut',
    'source' => 'paths/documents/commissionreportouts/commissionreportout-position-by-id.yaml',
  ),
  'updateCompanySettings' => 
  array (
    'operationId' => 'updateCompanySettings',
    'method' => 'PUT',
    'tag' => 'CompanySettings',
    'path' => 'context/companysettings',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'CompanySettings',
    'responseSchema' => 'CompanySettings',
    'summary' => 'Изменить настройки компании',
    'source' => 'paths/dictionaries/companysettings/companysettings.yaml',
  ),
  'updateConsignment' => 
  array (
    'operationId' => 'updateConsignment',
    'method' => 'PUT',
    'tag' => 'Consignments',
    'path' => 'entity/consignment/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Consignment',
    'responseSchema' => 'Consignment',
    'summary' => 'Обновить партию',
    'source' => 'paths/dictionaries/consignments/consignment-by-id.yaml',
  ),
  'updateConsignmentMetadataAttribute' => 
  array (
    'operationId' => 'updateConsignmentMetadataAttribute',
    'method' => 'PUT',
    'tag' => 'Consignments',
    'path' => 'entity/consignment/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить доп. поле партии',
    'source' => 'paths/dictionaries/consignments/consignment-metadata-attribute-by-id.yaml',
  ),
  'updateContract' => 
  array (
    'operationId' => 'updateContract',
    'method' => 'PUT',
    'tag' => 'Contracts',
    'path' => 'entity/contract/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Contract',
    'responseSchema' => 'Contract',
    'summary' => 'Обновить договор',
    'source' => 'paths/dictionaries/contracts/contract-by-id.yaml',
  ),
  'updateContractMetadataAttribute' => 
  array (
    'operationId' => 'updateContractMetadataAttribute',
    'method' => 'PUT',
    'tag' => 'Contracts',
    'path' => 'entity/contract/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить доп. поле договора',
    'source' => 'paths/dictionaries/contracts/contract-metadata-attribute-by-id.yaml',
  ),
  'updateContractMetadataStateById' => 
  array (
    'operationId' => 'updateContractMetadataStateById',
    'method' => 'PUT',
    'tag' => 'Contracts',
    'path' => 'entity/contract/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => false,
    'requestSchema' => NULL,
    'responseSchema' => 'State',
    'summary' => 'Обновить отдельный статус Contract',
    'source' => 'paths/dictionaries/contracts/contract-metadata-state-by-id.yaml',
  ),
  'updateCounterparty' => 
  array (
    'operationId' => 'updateCounterparty',
    'method' => 'PUT',
    'tag' => 'Counterparties',
    'path' => 'entity/counterparty/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Counterparty',
    'responseSchema' => 'Counterparty',
    'summary' => 'Обновить контрагента',
    'source' => 'paths/dictionaries/counterparties/counterparty-by-id.yaml',
  ),
  'updateCounterpartyAccount' => 
  array (
    'operationId' => 'updateCounterpartyAccount',
    'method' => 'PUT',
    'tag' => 'Counterparties',
    'path' => 'entity/counterparty/{id}/accounts/{accountId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'accountId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Account',
    'responseSchema' => 'Account',
    'summary' => 'Обновить счёт контрагента',
    'source' => 'paths/dictionaries/counterparties/counterparty-account-by-id.yaml',
  ),
  'updateCounterpartyContactPerson' => 
  array (
    'operationId' => 'updateCounterpartyContactPerson',
    'method' => 'PUT',
    'tag' => 'Counterparties',
    'path' => 'entity/counterparty/{id}/contactpersons/{contactPersonId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'contactPersonId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'ContactPerson',
    'responseSchema' => 'ContactPerson',
    'summary' => 'Обновить контактное лицо контрагента',
    'source' => 'paths/dictionaries/counterparties/counterparty-contactperson-by-id.yaml',
  ),
  'updateCounterpartyNote' => 
  array (
    'operationId' => 'updateCounterpartyNote',
    'method' => 'PUT',
    'tag' => 'Counterparties',
    'path' => 'entity/counterparty/{id}/notes/{noteId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'noteId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Note',
    'responseSchema' => 'Note',
    'summary' => 'Обновить событие контрагента',
    'source' => 'paths/dictionaries/counterparties/counterparty-note-by-id.yaml',
  ),
  'updateCountry' => 
  array (
    'operationId' => 'updateCountry',
    'method' => 'PUT',
    'tag' => 'Countries',
    'path' => 'entity/country/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Country',
    'responseSchema' => 'Country',
    'summary' => 'Обновить страну',
    'source' => 'paths/dictionaries/countries/country-by-id.yaml',
  ),
  'updateCurrency' => 
  array (
    'operationId' => 'updateCurrency',
    'method' => 'PUT',
    'tag' => 'Currencies',
    'path' => 'entity/currency/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Currency',
    'responseSchema' => 'Currency',
    'summary' => 'Обновить валюту',
    'source' => 'paths/dictionaries/currencies/currency-by-id.yaml',
  ),
  'updateCustomEntity' => 
  array (
    'operationId' => 'updateCustomEntity',
    'method' => 'PUT',
    'tag' => 'CustomEntities',
    'path' => 'entity/customentity/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'CustomEntity',
    'responseSchema' => 'CustomEntity',
    'summary' => 'Изменить пользовательский справочник',
    'source' => 'paths/dictionaries/customentities/customentity-by-id.yaml',
  ),
  'updateCustomEntityElement' => 
  array (
    'operationId' => 'updateCustomEntityElement',
    'method' => 'PUT',
    'tag' => 'CustomEntities',
    'path' => 'entity/customentity/{metadataId}/{id}',
    'pathParameters' => 
    array (
      0 => 'metadataId',
      1 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'CustomEntityElement',
    'responseSchema' => 'CustomEntityElement',
    'summary' => 'Изменить элемент пользовательского справочника',
    'source' => 'paths/dictionaries/customentities/customentity-element-by-id.yaml',
  ),
  'updateCustomerOrder' => 
  array (
    'operationId' => 'updateCustomerOrder',
    'method' => 'PUT',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => true,
    'requestSchema' => 'CustomerOrder',
    'responseSchema' => 'CustomerOrder',
    'summary' => 'Изменить CustomerOrders',
    'source' => 'paths/documents/customerorders/customerorder-by-id.yaml',
  ),
  'updateCustomerOrderMetadataAttributeById' => 
  array (
    'operationId' => 'updateCustomerOrderMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле CustomerOrder',
    'source' => 'paths/documents/customerorders/customerorder-metadata-attribute-by-id.yaml',
  ),
  'updateCustomerOrderMetadataStateById' => 
  array (
    'operationId' => 'updateCustomerOrderMetadataStateById',
    'method' => 'PUT',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Обновить отдельный статус CustomerOrder',
    'source' => 'paths/documents/customerorders/customerorder-metadata-state-by-id.yaml',
  ),
  'updateCustomerOrderNote' => 
  array (
    'operationId' => 'updateCustomerOrderNote',
    'method' => 'PUT',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder/{id}/notes/{noteId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'noteId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'EventNote',
    'responseSchema' => 'EventNote',
    'summary' => 'Обновить Событие Заказа покупателя',
    'source' => 'paths/documents/customerorders/customerorder-note-by-id.yaml',
  ),
  'updateCustomerOrderPosition' => 
  array (
    'operationId' => 'updateCustomerOrderPosition',
    'method' => 'PUT',
    'tag' => 'CustomerOrders',
    'path' => 'entity/customerorder/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => true,
    'requestSchema' => 'CustomerOrderPosition',
    'responseSchema' => 'CustomerOrderPosition',
    'summary' => 'Изменить позицию CustomerOrders',
    'source' => 'paths/documents/customerorders/customerorder-position-by-id.yaml',
  ),
  'updateDemand' => 
  array (
    'operationId' => 'updateDemand',
    'method' => 'PUT',
    'tag' => 'Demands',
    'path' => 'entity/demand/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => true,
    'requestSchema' => 'Demand',
    'responseSchema' => 'Demand',
    'summary' => 'Изменить Отгрузку',
    'source' => 'paths/documents/demands/demand-by-id.yaml',
  ),
  'updateDemandMetadataAttributeById' => 
  array (
    'operationId' => 'updateDemandMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'Demands',
    'path' => 'entity/demand/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле Отгрузки',
    'source' => 'paths/documents/demands/demand-metadata-attribute-by-id.yaml',
  ),
  'updateDemandMetadataStateById' => 
  array (
    'operationId' => 'updateDemandMetadataStateById',
    'method' => 'PUT',
    'tag' => 'Demands',
    'path' => 'entity/demand/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Обновить отдельный статус Отгрузки',
    'source' => 'paths/documents/demands/demand-metadata-state-by-id.yaml',
  ),
  'updateDemandPosition' => 
  array (
    'operationId' => 'updateDemandPosition',
    'method' => 'PUT',
    'tag' => 'Demands',
    'path' => 'entity/demand/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => true,
    'requestSchema' => 'DemandPosition',
    'responseSchema' => 'DemandPosition',
    'summary' => 'Изменить позицию Отгрузки',
    'source' => 'paths/documents/demands/demand-position-by-id.yaml',
  ),
  'updateDiscountRoundingById' => 
  array (
    'operationId' => 'updateDiscountRoundingById',
    'method' => 'PUT',
    'tag' => 'Discounts',
    'path' => 'entity/discount/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Discount',
    'responseSchema' => 'Discount',
    'summary' => 'Изменить округление копеек',
    'source' => 'paths/dictionaries/discounts/discount-by-id.yaml',
  ),
  'updateEmissionOrder' => 
  array (
    'operationId' => 'updateEmissionOrder',
    'method' => 'PUT',
    'tag' => 'EmissionOrders',
    'path' => 'entity/emissionorder/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => true,
    'requestSchema' => 'EmissionOrder',
    'responseSchema' => 'EmissionOrder',
    'summary' => 'Изменить Заказ кодов маркировки',
    'source' => 'paths/documents/emissionorders/emissionorder-by-id.yaml',
  ),
  'updateEmissionOrderMetadataStateById' => 
  array (
    'operationId' => 'updateEmissionOrderMetadataStateById',
    'method' => 'PUT',
    'tag' => 'EmissionOrders',
    'path' => 'entity/emissionorder/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Обновить отдельный статус Заказа кодов маркировки',
    'source' => 'paths/documents/emissionorders/emissionorder-metadata-state-by-id.yaml',
  ),
  'updateEmissionOrderPosition' => 
  array (
    'operationId' => 'updateEmissionOrderPosition',
    'method' => 'PUT',
    'tag' => 'EmissionOrders',
    'path' => 'entity/emissionorder/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => true,
    'requestSchema' => 'EmissionOrderPosition',
    'responseSchema' => 'EmissionOrderPosition',
    'summary' => 'Изменить позицию Заказа кодов маркировки',
    'source' => 'paths/documents/emissionorders/emissionorder-position-by-id.yaml',
  ),
  'updateEmployee' => 
  array (
    'operationId' => 'updateEmployee',
    'method' => 'PUT',
    'tag' => 'Employees',
    'path' => 'entity/employee/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Employee',
    'responseSchema' => 'Employee',
    'summary' => 'Обновить сотрудника',
    'source' => 'paths/dictionaries/employees/employee-by-id.yaml',
  ),
  'updateEmployeeSecurity' => 
  array (
    'operationId' => 'updateEmployeeSecurity',
    'method' => 'PUT',
    'tag' => 'Employees',
    'path' => 'entity/employee/{id}/security',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'EmployeeSecurity',
    'responseSchema' => 'EmployeeSecurity',
    'summary' => 'Изменить права сотрудника',
    'source' => 'paths/dictionaries/employees/employee-security.yaml',
  ),
  'updateEnter' => 
  array (
    'operationId' => 'updateEnter',
    'method' => 'PUT',
    'tag' => 'Enters',
    'path' => 'entity/enter/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Enter',
    'responseSchema' => 'Enter',
    'summary' => 'Изменить Оприходование',
    'source' => 'paths/documents/enters/enter-by-id.yaml',
  ),
  'updateEnterMetadataAttributeById' => 
  array (
    'operationId' => 'updateEnterMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'Enters',
    'path' => 'entity/enter/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле Оприходований',
    'source' => 'paths/documents/enters/enter-metadata-attribute-by-id.yaml',
  ),
  'updateEnterMetadataStateById' => 
  array (
    'operationId' => 'updateEnterMetadataStateById',
    'method' => 'PUT',
    'tag' => 'Enters',
    'path' => 'entity/enter/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Обновить отдельный статус Оприходования',
    'source' => 'paths/documents/enters/enter-metadata-state-by-id.yaml',
  ),
  'updateEnterPosition' => 
  array (
    'operationId' => 'updateEnterPosition',
    'method' => 'PUT',
    'tag' => 'Enters',
    'path' => 'entity/enter/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'EnterPosition',
    'responseSchema' => 'EnterPosition',
    'summary' => 'Изменить позицию Оприходования',
    'source' => 'paths/documents/enters/enter-position-by-id.yaml',
  ),
  'updateExpenseItem' => 
  array (
    'operationId' => 'updateExpenseItem',
    'method' => 'PUT',
    'tag' => 'ExpenseItems',
    'path' => 'entity/expenseitem/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ExpenseItem',
    'responseSchema' => 'ExpenseItem',
    'summary' => 'Обновить статью расходов',
    'source' => 'paths/dictionaries/expenseitems/expenseitem-by-id.yaml',
  ),
  'updateFactureIn' => 
  array (
    'operationId' => 'updateFactureIn',
    'method' => 'PUT',
    'tag' => 'FactureIns',
    'path' => 'entity/facturein/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'FactureIn',
    'responseSchema' => 'FactureIn',
    'summary' => 'Изменить Счет-фактуру полученный',
    'source' => 'paths/documents/factureins/facturein-by-id.yaml',
  ),
  'updateFactureInMetadataAttributeById' => 
  array (
    'operationId' => 'updateFactureInMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'FactureIns',
    'path' => 'entity/facturein/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле Счета-фактуры полученного',
    'source' => 'paths/documents/factureins/facturein-metadata-attribute-by-id.yaml',
  ),
  'updateFactureInMetadataStateById' => 
  array (
    'operationId' => 'updateFactureInMetadataStateById',
    'method' => 'PUT',
    'tag' => 'FactureIns',
    'path' => 'entity/facturein/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Обновить отдельный статус Счета-фактуры полученного',
    'source' => 'paths/documents/factureins/facturein-metadata-state-by-id.yaml',
  ),
  'updateFactureOut' => 
  array (
    'operationId' => 'updateFactureOut',
    'method' => 'PUT',
    'tag' => 'FactureOuts',
    'path' => 'entity/factureout/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'FactureOut',
    'responseSchema' => 'FactureOut',
    'summary' => 'Изменить Счет-фактуру выданный',
    'source' => 'paths/documents/factureouts/factureout-by-id.yaml',
  ),
  'updateFactureOutMetadataAttributeById' => 
  array (
    'operationId' => 'updateFactureOutMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'FactureOuts',
    'path' => 'entity/factureout/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле Счета-фактуры выданного',
    'source' => 'paths/documents/factureouts/factureout-metadata-attribute-by-id.yaml',
  ),
  'updateFactureOutMetadataStateById' => 
  array (
    'operationId' => 'updateFactureOutMetadataStateById',
    'method' => 'PUT',
    'tag' => 'FactureOuts',
    'path' => 'entity/factureout/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Обновить отдельный статус Счета-фактуры выданного',
    'source' => 'paths/documents/factureouts/factureout-metadata-state-by-id.yaml',
  ),
  'updateGroup' => 
  array (
    'operationId' => 'updateGroup',
    'method' => 'PUT',
    'tag' => 'Groups',
    'path' => 'entity/group/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Group',
    'responseSchema' => 'Group',
    'summary' => 'Обновить группу',
    'source' => 'paths/dictionaries/groups/group-by-id.yaml',
  ),
  'updateInternalOrder' => 
  array (
    'operationId' => 'updateInternalOrder',
    'method' => 'PUT',
    'tag' => 'InternalOrders',
    'path' => 'entity/internalorder/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'InternalOrder',
    'responseSchema' => 'InternalOrder',
    'summary' => 'Изменить InternalOrder',
    'source' => 'paths/documents/internalorders/internalorder-by-id.yaml',
  ),
  'updateInternalOrderMetadataAttributeById' => 
  array (
    'operationId' => 'updateInternalOrderMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'InternalOrders',
    'path' => 'entity/internalorder/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле InternalOrder',
    'source' => 'paths/documents/internalorders/internalorder-metadata-attribute-by-id.yaml',
  ),
  'updateInternalOrderMetadataStateById' => 
  array (
    'operationId' => 'updateInternalOrderMetadataStateById',
    'method' => 'PUT',
    'tag' => 'InternalOrders',
    'path' => 'entity/internalorder/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Обновить отдельный статус InternalOrder',
    'source' => 'paths/documents/internalorders/internalorder-metadata-state-by-id.yaml',
  ),
  'updateInternalOrderPosition' => 
  array (
    'operationId' => 'updateInternalOrderPosition',
    'method' => 'PUT',
    'tag' => 'InternalOrders',
    'path' => 'entity/internalorder/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'InternalOrderPosition',
    'responseSchema' => 'InternalOrderPosition',
    'summary' => 'Изменить позицию InternalOrder',
    'source' => 'paths/documents/internalorders/internalorder-position-by-id.yaml',
  ),
  'updateInventory' => 
  array (
    'operationId' => 'updateInventory',
    'method' => 'PUT',
    'tag' => 'Inventories',
    'path' => 'entity/inventory/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Inventory',
    'responseSchema' => 'Inventory',
    'summary' => 'Изменить Инвентаризацию',
    'source' => 'paths/documents/inventories/inventory-by-id.yaml',
  ),
  'updateInventoryMetadataAttributeById' => 
  array (
    'operationId' => 'updateInventoryMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'Inventories',
    'path' => 'entity/inventory/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле Инвентаризаций',
    'source' => 'paths/documents/inventories/inventory-metadata-attribute-by-id.yaml',
  ),
  'updateInventoryMetadataStateById' => 
  array (
    'operationId' => 'updateInventoryMetadataStateById',
    'method' => 'PUT',
    'tag' => 'Inventories',
    'path' => 'entity/inventory/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Обновить отдельный статус Инвентаризации',
    'source' => 'paths/documents/inventories/inventory-metadata-state-by-id.yaml',
  ),
  'updateInventoryPosition' => 
  array (
    'operationId' => 'updateInventoryPosition',
    'method' => 'PUT',
    'tag' => 'Inventories',
    'path' => 'entity/inventory/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'InventoryPosition',
    'responseSchema' => 'InventoryPosition',
    'summary' => 'Изменить позицию Инвентаризации',
    'source' => 'paths/documents/inventories/inventory-position-by-id.yaml',
  ),
  'updateInvoiceIn' => 
  array (
    'operationId' => 'updateInvoiceIn',
    'method' => 'PUT',
    'tag' => 'InvoiceIns',
    'path' => 'entity/invoicein/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => true,
    'requestSchema' => 'InvoiceIn',
    'responseSchema' => 'InvoiceIn',
    'summary' => 'Изменить Счет поставщику',
    'source' => 'paths/documents/invoiceins/invoicein-by-id.yaml',
  ),
  'updateInvoiceInMetadataAttributeById' => 
  array (
    'operationId' => 'updateInvoiceInMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'InvoiceIns',
    'path' => 'entity/invoicein/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле InvoiceIn',
    'source' => 'paths/documents/invoiceins/invoicein-metadata-attribute-by-id.yaml',
  ),
  'updateInvoiceInMetadataStateById' => 
  array (
    'operationId' => 'updateInvoiceInMetadataStateById',
    'method' => 'PUT',
    'tag' => 'InvoiceIns',
    'path' => 'entity/invoicein/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Обновить отдельный статус InvoiceIn',
    'source' => 'paths/documents/invoiceins/invoicein-metadata-state-by-id.yaml',
  ),
  'updateInvoiceInPosition' => 
  array (
    'operationId' => 'updateInvoiceInPosition',
    'method' => 'PUT',
    'tag' => 'InvoiceIns',
    'path' => 'entity/invoicein/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => true,
    'requestSchema' => 'InvoiceInPosition',
    'responseSchema' => 'InvoiceInPosition',
    'summary' => 'Изменить позицию Счета поставщику',
    'source' => 'paths/documents/invoiceins/invoicein-position-by-id.yaml',
  ),
  'updateInvoiceOut' => 
  array (
    'operationId' => 'updateInvoiceOut',
    'method' => 'PUT',
    'tag' => 'InvoiceOuts',
    'path' => 'entity/invoiceout/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => true,
    'requestSchema' => 'InvoiceOut',
    'responseSchema' => 'InvoiceOut',
    'summary' => 'Изменить Счет покупателю',
    'source' => 'paths/documents/invoiceouts/invoiceout-by-id.yaml',
  ),
  'updateInvoiceOutMetadataAttributeById' => 
  array (
    'operationId' => 'updateInvoiceOutMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'InvoiceOuts',
    'path' => 'entity/invoiceout/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле InvoiceOut',
    'source' => 'paths/documents/invoiceouts/invoiceout-metadata-attribute-by-id.yaml',
  ),
  'updateInvoiceOutMetadataStateById' => 
  array (
    'operationId' => 'updateInvoiceOutMetadataStateById',
    'method' => 'PUT',
    'tag' => 'InvoiceOuts',
    'path' => 'entity/invoiceout/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Обновить отдельный статус InvoiceOut',
    'source' => 'paths/documents/invoiceouts/invoiceout-metadata-state-by-id.yaml',
  ),
  'updateInvoiceOutPosition' => 
  array (
    'operationId' => 'updateInvoiceOutPosition',
    'method' => 'PUT',
    'tag' => 'InvoiceOuts',
    'path' => 'entity/invoiceout/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => true,
    'requestSchema' => 'InvoiceOutPosition',
    'responseSchema' => 'InvoiceOutPosition',
    'summary' => 'Изменить позицию Счета покупателю',
    'source' => 'paths/documents/invoiceouts/invoiceout-position-by-id.yaml',
  ),
  'updateLoss' => 
  array (
    'operationId' => 'updateLoss',
    'method' => 'PUT',
    'tag' => 'Losses',
    'path' => 'entity/loss/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => true,
    'requestSchema' => 'Loss',
    'responseSchema' => 'Loss',
    'summary' => 'Изменить Списание',
    'source' => 'paths/documents/losses/loss-by-id.yaml',
  ),
  'updateLossMetadataAttributeById' => 
  array (
    'operationId' => 'updateLossMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'Losses',
    'path' => 'entity/loss/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле Списания',
    'source' => 'paths/documents/losses/loss-metadata-attribute-by-id.yaml',
  ),
  'updateLossMetadataStateById' => 
  array (
    'operationId' => 'updateLossMetadataStateById',
    'method' => 'PUT',
    'tag' => 'Losses',
    'path' => 'entity/loss/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Обновить отдельный статус Списания',
    'source' => 'paths/documents/losses/loss-metadata-state-by-id.yaml',
  ),
  'updateLossPosition' => 
  array (
    'operationId' => 'updateLossPosition',
    'method' => 'PUT',
    'tag' => 'Losses',
    'path' => 'entity/loss/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => true,
    'requestSchema' => 'LossPosition',
    'responseSchema' => 'LossPosition',
    'summary' => 'Изменить позицию Списания',
    'source' => 'paths/documents/losses/loss-position-by-id.yaml',
  ),
  'updateMove' => 
  array (
    'operationId' => 'updateMove',
    'method' => 'PUT',
    'tag' => 'Moves',
    'path' => 'entity/move/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => true,
    'requestSchema' => 'Move',
    'responseSchema' => 'Move',
    'summary' => 'Изменить Перемещение',
    'source' => 'paths/documents/moves/move-by-id.yaml',
  ),
  'updateMoveMetadataAttributeById' => 
  array (
    'operationId' => 'updateMoveMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'Moves',
    'path' => 'entity/move/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле Перемещения',
    'source' => 'paths/documents/moves/move-metadata-attribute-by-id.yaml',
  ),
  'updateMoveMetadataStateById' => 
  array (
    'operationId' => 'updateMoveMetadataStateById',
    'method' => 'PUT',
    'tag' => 'Moves',
    'path' => 'entity/move/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Обновить отдельный статус Перемещения',
    'source' => 'paths/documents/moves/move-metadata-state-by-id.yaml',
  ),
  'updateMovePosition' => 
  array (
    'operationId' => 'updateMovePosition',
    'method' => 'PUT',
    'tag' => 'Moves',
    'path' => 'entity/move/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => true,
    'requestSchema' => 'MovePosition',
    'responseSchema' => 'MovePosition',
    'summary' => 'Изменить позицию Перемещения',
    'source' => 'paths/documents/moves/move-position-by-id.yaml',
  ),
  'updateNotificationSettings' => 
  array (
    'operationId' => 'updateNotificationSettings',
    'method' => 'PUT',
    'tag' => 'Notifications',
    'path' => 'notification/settings',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'NotificationSettings',
    'responseSchema' => 'NotificationSettings',
    'summary' => 'Изменить настройки уведомлений',
    'source' => 'paths/dictionaries/notifications/notification-settings.yaml',
  ),
  'updateOrganization' => 
  array (
    'operationId' => 'updateOrganization',
    'method' => 'PUT',
    'tag' => 'Organizations',
    'path' => 'entity/organization/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Organization',
    'responseSchema' => 'Organization',
    'summary' => 'Обновить юрлицо',
    'source' => 'paths/dictionaries/organizations/organization-by-id.yaml',
  ),
  'updateOrganizationAccount' => 
  array (
    'operationId' => 'updateOrganizationAccount',
    'method' => 'PUT',
    'tag' => 'Organizations',
    'path' => 'entity/organization/{id}/accounts/{accountId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'accountId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Account',
    'responseSchema' => 'Account',
    'summary' => 'Обновить счёт юрлица',
    'source' => 'paths/dictionaries/organizations/organization-account-by-id.yaml',
  ),
  'updateOrganizationAccounts' => 
  array (
    'operationId' => 'updateOrganizationAccounts',
    'method' => 'POST',
    'tag' => 'Organizations',
    'path' => 'entity/organization/{id}/accounts',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'Account',
    'responseSchema' => 'Account',
    'summary' => 'Изменить счета юрлица',
    'source' => 'paths/dictionaries/organizations/organization-accounts.yaml',
  ),
  'updateOrganizationMetadataAttributeById' => 
  array (
    'operationId' => 'updateOrganizationMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'Organizations',
    'path' => 'entity/organization/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле юрлица',
    'source' => 'paths/dictionaries/organizations/organization-metadata-attribute-by-id.yaml',
  ),
  'updatePaymentIn' => 
  array (
    'operationId' => 'updatePaymentIn',
    'method' => 'PUT',
    'tag' => 'PaymentIns',
    'path' => 'entity/paymentin/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'PaymentIn',
    'responseSchema' => 'PaymentIn',
    'summary' => 'Изменить PaymentIn',
    'source' => 'paths/documents/paymentins/paymentin-by-id.yaml',
  ),
  'updatePaymentInMetadataAttributeById' => 
  array (
    'operationId' => 'updatePaymentInMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'PaymentIns',
    'path' => 'entity/paymentin/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле PaymentIn',
    'source' => 'paths/documents/paymentins/paymentin-metadata-attribute-by-id.yaml',
  ),
  'updatePaymentInMetadataStateById' => 
  array (
    'operationId' => 'updatePaymentInMetadataStateById',
    'method' => 'PUT',
    'tag' => 'PaymentIns',
    'path' => 'entity/paymentin/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Обновить отдельный статус PaymentIn',
    'source' => 'paths/documents/paymentins/paymentin-metadata-state-by-id.yaml',
  ),
  'updatePaymentOut' => 
  array (
    'operationId' => 'updatePaymentOut',
    'method' => 'PUT',
    'tag' => 'PaymentOuts',
    'path' => 'entity/paymentout/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'PaymentOut',
    'responseSchema' => 'PaymentOut',
    'summary' => 'Изменить PaymentOut',
    'source' => 'paths/documents/paymentouts/paymentout-by-id.yaml',
  ),
  'updatePaymentOutMetadataAttributeById' => 
  array (
    'operationId' => 'updatePaymentOutMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'PaymentOuts',
    'path' => 'entity/paymentout/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле PaymentOut',
    'source' => 'paths/documents/paymentouts/paymentout-metadata-attribute-by-id.yaml',
  ),
  'updatePaymentOutMetadataStateById' => 
  array (
    'operationId' => 'updatePaymentOutMetadataStateById',
    'method' => 'PUT',
    'tag' => 'PaymentOuts',
    'path' => 'entity/paymentout/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Обновить отдельный статус PaymentOut',
    'source' => 'paths/documents/paymentouts/paymentout-metadata-state-by-id.yaml',
  ),
  'updatePersonalDiscount' => 
  array (
    'operationId' => 'updatePersonalDiscount',
    'method' => 'PUT',
    'tag' => 'Discounts',
    'path' => 'entity/personaldiscount/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'PersonalDiscount',
    'responseSchema' => 'PersonalDiscount',
    'summary' => 'Изменить персональную скидку',
    'source' => 'paths/dictionaries/discounts/personaldiscount-by-id.yaml',
  ),
  'updatePrepaymentReturnMetadataAttributeById' => 
  array (
    'operationId' => 'updatePrepaymentReturnMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'PrepaymentReturns',
    'path' => 'entity/prepaymentreturn/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле Возврата предоплаты',
    'source' => 'paths/documents/prepaymentreturns/prepaymentreturn-metadata-attribute-by-id.yaml',
  ),
  'updatePrepaymentReturnMetadataStateById' => 
  array (
    'operationId' => 'updatePrepaymentReturnMetadataStateById',
    'method' => 'PUT',
    'tag' => 'PrepaymentReturns',
    'path' => 'entity/prepaymentreturn/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Обновить отдельный статус Возврата предоплаты',
    'source' => 'paths/documents/prepaymentreturns/prepaymentreturn-metadata-state-by-id.yaml',
  ),
  'updateProcessing' => 
  array (
    'operationId' => 'updateProcessing',
    'method' => 'PUT',
    'tag' => 'Processings',
    'path' => 'entity/processing/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Processing',
    'responseSchema' => 'Processing',
    'summary' => 'Изменить Processing',
    'source' => 'paths/documents/processings/processing-by-id.yaml',
  ),
  'updateProcessingMaterial' => 
  array (
    'operationId' => 'updateProcessingMaterial',
    'method' => 'PUT',
    'tag' => 'Processings',
    'path' => 'entity/processing/{id}/materials/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingMaterial',
    'responseSchema' => 'ProcessingMaterial',
    'summary' => 'Изменить материал Processing',
    'source' => 'paths/documents/processings/processing-material-by-id.yaml',
  ),
  'updateProcessingMetadataAttributeById' => 
  array (
    'operationId' => 'updateProcessingMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'Processings',
    'path' => 'entity/processing/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле Processing',
    'source' => 'paths/documents/processings/processing-metadata-attribute-by-id.yaml',
  ),
  'updateProcessingMetadataStateById' => 
  array (
    'operationId' => 'updateProcessingMetadataStateById',
    'method' => 'PUT',
    'tag' => 'Processings',
    'path' => 'entity/processing/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Обновить отдельный статус Processing',
    'source' => 'paths/documents/processings/processing-metadata-state-by-id.yaml',
  ),
  'updateProcessingOrder' => 
  array (
    'operationId' => 'updateProcessingOrder',
    'method' => 'PUT',
    'tag' => 'ProcessingOrders',
    'path' => 'entity/processingorder/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingOrder',
    'responseSchema' => 'ProcessingOrder',
    'summary' => 'Изменить ProcessingOrder',
    'source' => 'paths/documents/processingorders/processingorder-by-id.yaml',
  ),
  'updateProcessingOrderMetadataAttributeById' => 
  array (
    'operationId' => 'updateProcessingOrderMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'ProcessingOrders',
    'path' => 'entity/processingorder/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле ProcessingOrder',
    'source' => 'paths/documents/processingorders/processingorder-metadata-attribute-by-id.yaml',
  ),
  'updateProcessingOrderMetadataStateById' => 
  array (
    'operationId' => 'updateProcessingOrderMetadataStateById',
    'method' => 'PUT',
    'tag' => 'ProcessingOrders',
    'path' => 'entity/processingorder/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Обновить отдельный статус ProcessingOrder',
    'source' => 'paths/documents/processingorders/processingorder-metadata-state-by-id.yaml',
  ),
  'updateProcessingOrderPosition' => 
  array (
    'operationId' => 'updateProcessingOrderPosition',
    'method' => 'PUT',
    'tag' => 'ProcessingOrders',
    'path' => 'entity/processingorder/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingOrderPosition',
    'responseSchema' => 'ProcessingOrderPosition',
    'summary' => 'Изменить позицию ProcessingOrder',
    'source' => 'paths/documents/processingorders/processingorder-position-by-id.yaml',
  ),
  'updateProcessingPlan' => 
  array (
    'operationId' => 'updateProcessingPlan',
    'method' => 'PUT',
    'tag' => 'ProcessingPlans',
    'path' => 'entity/processingplan/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingPlan',
    'responseSchema' => 'ProcessingPlan',
    'summary' => 'Изменить Техкарту',
    'source' => 'paths/dictionaries/processingplans/processingplan-by-id.yaml',
  ),
  'updateProcessingPlanFolder' => 
  array (
    'operationId' => 'updateProcessingPlanFolder',
    'method' => 'PUT',
    'tag' => 'ProcessingPlanFolders',
    'path' => 'entity/processingplanfolder/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingPlanFolder',
    'responseSchema' => 'ProcessingPlanFolder',
    'summary' => 'Изменить группу техкарт',
    'source' => 'paths/dictionaries/processingPlanFolders/processingplanfolders-by-id.yaml',
  ),
  'updateProcessingPlanMaterial' => 
  array (
    'operationId' => 'updateProcessingPlanMaterial',
    'method' => 'PUT',
    'tag' => 'ProcessingPlans',
    'path' => 'entity/processingplan/{id}/materials/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingPlanMaterial',
    'responseSchema' => 'ProcessingPlanMaterial',
    'summary' => 'Изменить материал Техкарты',
    'source' => 'paths/dictionaries/processingplans/processingplan-material-by-id.yaml',
  ),
  'updateProcessingPlanMetadataAttributeById' => 
  array (
    'operationId' => 'updateProcessingPlanMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'ProcessingPlans',
    'path' => 'entity/processingplan/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле ProcessingPlan',
    'source' => 'paths/dictionaries/processingplans/processingplan-metadata-attribute-by-id.yaml',
  ),
  'updateProcessingPlanProduct' => 
  array (
    'operationId' => 'updateProcessingPlanProduct',
    'method' => 'PUT',
    'tag' => 'ProcessingPlans',
    'path' => 'entity/processingplan/{id}/products/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingPlanProduct',
    'responseSchema' => 'ProcessingPlanProduct',
    'summary' => 'Изменить продукт Техкарты',
    'source' => 'paths/dictionaries/processingplans/processingplan-product-by-id.yaml',
  ),
  'updateProcessingPlanStage' => 
  array (
    'operationId' => 'updateProcessingPlanStage',
    'method' => 'PUT',
    'tag' => 'ProcessingPlans',
    'path' => 'entity/processingplan/{id}/stages/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingPlanStage',
    'responseSchema' => 'ProcessingPlanStage',
    'summary' => 'Изменить отдельный этап Техкарты',
    'source' => 'paths/dictionaries/processingplans/processingplan-stage-by-id.yaml',
  ),
  'updateProcessingProcess' => 
  array (
    'operationId' => 'updateProcessingProcess',
    'method' => 'PUT',
    'tag' => 'ProcessingProcesses',
    'path' => 'entity/processingprocess/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingProcess',
    'responseSchema' => 'ProcessingProcess',
    'summary' => 'Обновить Техпроцесс',
    'source' => 'paths/dictionaries/processingprocesses/processingprocess-by-id.yaml',
  ),
  'updateProcessingProcessPosition' => 
  array (
    'operationId' => 'updateProcessingProcessPosition',
    'method' => 'PUT',
    'tag' => 'ProcessingProcesses',
    'path' => 'entity/processingprocess/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingProcessPosition',
    'responseSchema' => 'ProcessingProcessPosition',
    'summary' => 'Изменить позицию Техпроцесса',
    'source' => 'paths/dictionaries/processingprocesses/processingprocess-position-by-id.yaml',
  ),
  'updateProcessingProduct' => 
  array (
    'operationId' => 'updateProcessingProduct',
    'method' => 'PUT',
    'tag' => 'Processings',
    'path' => 'entity/processing/{id}/products/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingProduct',
    'responseSchema' => 'ProcessingProduct',
    'summary' => 'Изменить продукт Processing',
    'source' => 'paths/documents/processings/processing-product-by-id.yaml',
  ),
  'updateProcessingStage' => 
  array (
    'operationId' => 'updateProcessingStage',
    'method' => 'PUT',
    'tag' => 'ProcessingStages',
    'path' => 'entity/processingstage/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ProcessingStage',
    'responseSchema' => 'ProcessingStage',
    'summary' => 'Обновить Этап производства',
    'source' => 'paths/dictionaries/processingstages/processingstage-by-id.yaml',
  ),
  'updateProduct' => 
  array (
    'operationId' => 'updateProduct',
    'method' => 'PUT',
    'tag' => 'Products',
    'path' => 'entity/product/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Product',
    'responseSchema' => 'Product',
    'summary' => 'Обновить товар',
    'source' => 'paths/dictionaries/products/product-by-id.yaml',
  ),
  'updateProductFolder' => 
  array (
    'operationId' => 'updateProductFolder',
    'method' => 'PUT',
    'tag' => 'ProductFolders',
    'path' => 'entity/productfolder/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'ProductFolder',
    'responseSchema' => 'ProductFolder',
    'summary' => 'Обновить группу товаров',
    'source' => 'paths/dictionaries/productFolders/productFolders-by-id.yaml',
  ),
  'updateProductStoreBalance' => 
  array (
    'operationId' => 'updateProductStoreBalance',
    'method' => 'PUT',
    'tag' => 'Products',
    'path' => 'entity/product/{id}/storebalances/{storeBalanceId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'storeBalanceId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'StoreBalance',
    'responseSchema' => 'StoreBalance',
    'summary' => 'Изменить НСО товара по складу',
    'source' => 'paths/dictionaries/products/product-storebalance-by-id.yaml',
  ),
  'updateProject' => 
  array (
    'operationId' => 'updateProject',
    'method' => 'PUT',
    'tag' => 'Projects',
    'path' => 'entity/project/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Project',
    'responseSchema' => 'Project',
    'summary' => 'Обновить проект',
    'source' => 'paths/dictionaries/projects/project-by-id.yaml',
  ),
  'updateProjectMetadataAttribute' => 
  array (
    'operationId' => 'updateProjectMetadataAttribute',
    'method' => 'PUT',
    'tag' => 'Projects',
    'path' => 'entity/project/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить доп. поле проекта',
    'source' => 'paths/dictionaries/projects/project-metadata-attribute-by-id.yaml',
  ),
  'updatePurchaseOrder' => 
  array (
    'operationId' => 'updatePurchaseOrder',
    'method' => 'PUT',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => true,
    'requestSchema' => 'PurchaseOrder',
    'responseSchema' => 'PurchaseOrder',
    'summary' => 'Изменить PurchaseOrder',
    'source' => 'paths/documents/purchaseorders/purchaseorder-by-id.yaml',
  ),
  'updatePurchaseOrderMetadataAttributeById' => 
  array (
    'operationId' => 'updatePurchaseOrderMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле PurchaseOrder',
    'source' => 'paths/documents/purchaseorders/purchaseorder-metadata-attribute-by-id.yaml',
  ),
  'updatePurchaseOrderMetadataStateById' => 
  array (
    'operationId' => 'updatePurchaseOrderMetadataStateById',
    'method' => 'PUT',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Обновить отдельный статус PurchaseOrder',
    'source' => 'paths/documents/purchaseorders/purchaseorder-metadata-state-by-id.yaml',
  ),
  'updatePurchaseOrderNote' => 
  array (
    'operationId' => 'updatePurchaseOrderNote',
    'method' => 'PUT',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder/{id}/notes/{noteId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'noteId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'EventNote',
    'responseSchema' => 'EventNote',
    'summary' => 'Обновить Событие Заказа поставщику',
    'source' => 'paths/documents/purchaseorders/purchaseorder-note-by-id.yaml',
  ),
  'updatePurchaseOrderPosition' => 
  array (
    'operationId' => 'updatePurchaseOrderPosition',
    'method' => 'PUT',
    'tag' => 'PurchaseOrders',
    'path' => 'entity/purchaseorder/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => true,
    'requestSchema' => 'PurchaseOrderPosition',
    'responseSchema' => 'PurchaseOrderPosition',
    'summary' => 'Изменить позицию PurchaseOrder',
    'source' => 'paths/documents/purchaseorders/purchaseorder-position-by-id.yaml',
  ),
  'updatePurchaseReturn' => 
  array (
    'operationId' => 'updatePurchaseReturn',
    'method' => 'PUT',
    'tag' => 'PurchaseReturns',
    'path' => 'entity/purchasereturn/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => true,
    'requestSchema' => 'PurchaseReturn',
    'responseSchema' => 'PurchaseReturn',
    'summary' => 'Изменить Возврат поставщику',
    'source' => 'paths/documents/purchasereturns/purchasereturn-by-id.yaml',
  ),
  'updatePurchaseReturnMetadataAttributeById' => 
  array (
    'operationId' => 'updatePurchaseReturnMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'PurchaseReturns',
    'path' => 'entity/purchasereturn/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле Возврата поставщику',
    'source' => 'paths/documents/purchasereturns/purchasereturn-metadata-attribute-by-id.yaml',
  ),
  'updatePurchaseReturnMetadataStateById' => 
  array (
    'operationId' => 'updatePurchaseReturnMetadataStateById',
    'method' => 'PUT',
    'tag' => 'PurchaseReturns',
    'path' => 'entity/purchasereturn/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Обновить отдельный статус Возврата поставщику',
    'source' => 'paths/documents/purchasereturns/purchasereturn-metadata-state-by-id.yaml',
  ),
  'updatePurchaseReturnPosition' => 
  array (
    'operationId' => 'updatePurchaseReturnPosition',
    'method' => 'PUT',
    'tag' => 'PurchaseReturns',
    'path' => 'entity/purchasereturn/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => true,
    'requestSchema' => 'PurchaseReturnPosition',
    'responseSchema' => 'PurchaseReturnPosition',
    'summary' => 'Изменить позицию Возврата поставщику',
    'source' => 'paths/documents/purchasereturns/purchasereturn-position-by-id.yaml',
  ),
  'updateRetailDemand' => 
  array (
    'operationId' => 'updateRetailDemand',
    'method' => 'PUT',
    'tag' => 'RetailDemands',
    'path' => 'entity/retaildemand/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailDemand',
    'responseSchema' => 'RetailDemand',
    'summary' => 'Изменить Розничную продажу',
    'source' => 'paths/documents/retaildemands/retaildemand-by-id.yaml',
  ),
  'updateRetailDemandMetadataAttributeById' => 
  array (
    'operationId' => 'updateRetailDemandMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'RetailDemands',
    'path' => 'entity/retaildemand/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле Розничной продажи',
    'source' => 'paths/documents/retaildemands/retaildemand-metadata-attribute-by-id.yaml',
  ),
  'updateRetailDemandMetadataStateById' => 
  array (
    'operationId' => 'updateRetailDemandMetadataStateById',
    'method' => 'PUT',
    'tag' => 'RetailDemands',
    'path' => 'entity/retaildemand/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Обновить отдельный статус Розничной продажи',
    'source' => 'paths/documents/retaildemands/retaildemand-metadata-state-by-id.yaml',
  ),
  'updateRetailDemandPosition' => 
  array (
    'operationId' => 'updateRetailDemandPosition',
    'method' => 'PUT',
    'tag' => 'RetailDemands',
    'path' => 'entity/retaildemand/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailDemandPosition',
    'responseSchema' => 'RetailDemandPosition',
    'summary' => 'Изменить позицию Розничной продажи',
    'source' => 'paths/documents/retaildemands/retaildemand-position-by-id.yaml',
  ),
  'updateRetailDrawerCashIn' => 
  array (
    'operationId' => 'updateRetailDrawerCashIn',
    'method' => 'PUT',
    'tag' => 'RetailDrawerCashIns',
    'path' => 'entity/retaildrawercashin/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailDrawerCashIn',
    'responseSchema' => 'RetailDrawerCashIn',
    'summary' => 'Изменить Внесение денег',
    'source' => 'paths/documents/retaildrawercashins/retaildrawercashin-by-id.yaml',
  ),
  'updateRetailDrawerCashInMetadataAttributeById' => 
  array (
    'operationId' => 'updateRetailDrawerCashInMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'RetailDrawerCashIns',
    'path' => 'entity/retaildrawercashin/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле Внесений денег',
    'source' => 'paths/documents/retaildrawercashins/retaildrawercashin-metadata-attribute-by-id.yaml',
  ),
  'updateRetailDrawerCashInMetadataStateById' => 
  array (
    'operationId' => 'updateRetailDrawerCashInMetadataStateById',
    'method' => 'PUT',
    'tag' => 'RetailDrawerCashIns',
    'path' => 'entity/retaildrawercashin/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Обновить отдельный статус Внесений денег',
    'source' => 'paths/documents/retaildrawercashins/retaildrawercashin-metadata-state-by-id.yaml',
  ),
  'updateRetailDrawerCashOut' => 
  array (
    'operationId' => 'updateRetailDrawerCashOut',
    'method' => 'PUT',
    'tag' => 'RetailDrawerCashOuts',
    'path' => 'entity/retaildrawercashout/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailDrawerCashOut',
    'responseSchema' => 'RetailDrawerCashOut',
    'summary' => 'Изменить Выплату денег',
    'source' => 'paths/documents/retaildrawercashouts/retaildrawercashout-by-id.yaml',
  ),
  'updateRetailDrawerCashOutMetadataAttributeById' => 
  array (
    'operationId' => 'updateRetailDrawerCashOutMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'RetailDrawerCashOuts',
    'path' => 'entity/retaildrawercashout/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле Выплат денег',
    'source' => 'paths/documents/retaildrawercashouts/retaildrawercashout-metadata-attribute-by-id.yaml',
  ),
  'updateRetailDrawerCashOutMetadataStateById' => 
  array (
    'operationId' => 'updateRetailDrawerCashOutMetadataStateById',
    'method' => 'PUT',
    'tag' => 'RetailDrawerCashOuts',
    'path' => 'entity/retaildrawercashout/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Обновить отдельный статус Выплат денег',
    'source' => 'paths/documents/retaildrawercashouts/retaildrawercashout-metadata-state-by-id.yaml',
  ),
  'updateRetailSalesReturn' => 
  array (
    'operationId' => 'updateRetailSalesReturn',
    'method' => 'PUT',
    'tag' => 'RetailSalesReturns',
    'path' => 'entity/retailsalesreturn/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailSalesReturn',
    'responseSchema' => 'RetailSalesReturn',
    'summary' => 'Изменить Розничный возврат',
    'source' => 'paths/documents/retailsalesreturns/retailsalesreturn-by-id.yaml',
  ),
  'updateRetailSalesReturnMetadataAttributeById' => 
  array (
    'operationId' => 'updateRetailSalesReturnMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'RetailSalesReturns',
    'path' => 'entity/retailsalesreturn/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле Розничного возврата',
    'source' => 'paths/documents/retailsalesreturns/retailsalesreturn-metadata-attribute-by-id.yaml',
  ),
  'updateRetailSalesReturnMetadataStateById' => 
  array (
    'operationId' => 'updateRetailSalesReturnMetadataStateById',
    'method' => 'PUT',
    'tag' => 'RetailSalesReturns',
    'path' => 'entity/retailsalesreturn/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Обновить отдельный статус Розничного возврата',
    'source' => 'paths/documents/retailsalesreturns/retailsalesreturn-metadata-state-by-id.yaml',
  ),
  'updateRetailSalesReturnPosition' => 
  array (
    'operationId' => 'updateRetailSalesReturnPosition',
    'method' => 'PUT',
    'tag' => 'RetailSalesReturns',
    'path' => 'entity/retailsalesreturn/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailSalesReturnPosition',
    'responseSchema' => 'RetailSalesReturnPosition',
    'summary' => 'Изменить позицию Розничного возврата',
    'source' => 'paths/documents/retailsalesreturns/retailsalesreturn-position-by-id.yaml',
  ),
  'updateRetailShift' => 
  array (
    'operationId' => 'updateRetailShift',
    'method' => 'PUT',
    'tag' => 'RetailShifts',
    'path' => 'entity/retailshift/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailShift',
    'responseSchema' => 'RetailShift',
    'summary' => 'Изменить Розничную смену',
    'source' => 'paths/documents/retailshifts/retailshift-by-id.yaml',
  ),
  'updateRetailShiftMetadataAttributeById' => 
  array (
    'operationId' => 'updateRetailShiftMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'RetailShifts',
    'path' => 'entity/retailshift/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле Розничной смены',
    'source' => 'paths/documents/retailshifts/retailshift-metadata-attribute-by-id.yaml',
  ),
  'updateRetailStore' => 
  array (
    'operationId' => 'updateRetailStore',
    'method' => 'PUT',
    'tag' => 'RetailStores',
    'path' => 'entity/retailstore/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'RetailStore',
    'responseSchema' => 'RetailStore',
    'summary' => 'Изменить точку продаж',
    'source' => 'paths/dictionaries/retailstores/retailstore-by-id.yaml',
  ),
  'updateSalesChannel' => 
  array (
    'operationId' => 'updateSalesChannel',
    'method' => 'PUT',
    'tag' => 'SalesChannels',
    'path' => 'entity/saleschannel/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'SalesChannel',
    'responseSchema' => 'SalesChannel',
    'summary' => 'Обновить Канал продаж',
    'source' => 'paths/dictionaries/saleschannels/saleschannel-by-id.yaml',
  ),
  'updateSalesReturn' => 
  array (
    'operationId' => 'updateSalesReturn',
    'method' => 'PUT',
    'tag' => 'SalesReturns',
    'path' => 'entity/salesreturn/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => true,
    'requestSchema' => 'SalesReturn',
    'responseSchema' => 'SalesReturn',
    'summary' => 'Изменить Возврат покупателя',
    'source' => 'paths/documents/salesreturns/salesreturn-by-id.yaml',
  ),
  'updateSalesReturnMetadataAttributeById' => 
  array (
    'operationId' => 'updateSalesReturnMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'SalesReturns',
    'path' => 'entity/salesreturn/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле Возврата покупателя',
    'source' => 'paths/documents/salesreturns/salesreturn-metadata-attribute-by-id.yaml',
  ),
  'updateSalesReturnMetadataStateById' => 
  array (
    'operationId' => 'updateSalesReturnMetadataStateById',
    'method' => 'PUT',
    'tag' => 'SalesReturns',
    'path' => 'entity/salesreturn/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Обновить отдельный статус Возврата покупателя',
    'source' => 'paths/documents/salesreturns/salesreturn-metadata-state-by-id.yaml',
  ),
  'updateSalesReturnPosition' => 
  array (
    'operationId' => 'updateSalesReturnPosition',
    'method' => 'PUT',
    'tag' => 'SalesReturns',
    'path' => 'entity/salesreturn/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => true,
    'requestSchema' => 'SalesReturnPosition',
    'responseSchema' => 'SalesReturnPosition',
    'summary' => 'Изменить позицию Возврата покупателя',
    'source' => 'paths/documents/salesreturns/salesreturn-position-by-id.yaml',
  ),
  'updateService' => 
  array (
    'operationId' => 'updateService',
    'method' => 'PUT',
    'tag' => 'Services',
    'path' => 'entity/service/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Service',
    'responseSchema' => 'Service',
    'summary' => 'Обновить услугу',
    'source' => 'paths/dictionaries/services/service-by-id.yaml',
  ),
  'updateSpecialPriceDiscount' => 
  array (
    'operationId' => 'updateSpecialPriceDiscount',
    'method' => 'PUT',
    'tag' => 'Discounts',
    'path' => 'entity/specialpricediscount/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'SpecialPriceDiscount',
    'responseSchema' => 'SpecialPriceDiscount',
    'summary' => 'Изменить специальную цену',
    'source' => 'paths/dictionaries/discounts/specialpricediscount-by-id.yaml',
  ),
  'updateStore' => 
  array (
    'operationId' => 'updateStore',
    'method' => 'PUT',
    'tag' => 'Stores',
    'path' => 'entity/store/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Store',
    'responseSchema' => 'Store',
    'summary' => 'Изменить Склад',
    'source' => 'paths/dictionaries/stores/store-by-id.yaml',
  ),
  'updateStoreSlot' => 
  array (
    'operationId' => 'updateStoreSlot',
    'method' => 'PUT',
    'tag' => 'Stores',
    'path' => 'entity/store/{storeId}/slots/{id}',
    'pathParameters' => 
    array (
      0 => 'storeId',
      1 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'StoreSlot',
    'responseSchema' => 'StoreSlot',
    'summary' => 'Изменить ячейку склада',
    'source' => 'paths/dictionaries/stores/store-slot-by-id.yaml',
  ),
  'updateStoreZone' => 
  array (
    'operationId' => 'updateStoreZone',
    'method' => 'PUT',
    'tag' => 'Stores',
    'path' => 'entity/store/{storeId}/zones/{id}',
    'pathParameters' => 
    array (
      0 => 'storeId',
      1 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'StoreZone',
    'responseSchema' => 'StoreZone',
    'summary' => 'Изменить зону склада',
    'source' => 'paths/dictionaries/stores/store-zone-by-id.yaml',
  ),
  'updateSupply' => 
  array (
    'operationId' => 'updateSupply',
    'method' => 'PUT',
    'tag' => 'Supplies',
    'path' => 'entity/supply/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => true,
    'requestSchema' => 'Supply',
    'responseSchema' => 'Supply',
    'summary' => 'Изменить Приемку',
    'source' => 'paths/documents/supplies/supply-by-id.yaml',
  ),
  'updateSupplyMetadataAttributeById' => 
  array (
    'operationId' => 'updateSupplyMetadataAttributeById',
    'method' => 'PUT',
    'tag' => 'Supplies',
    'path' => 'entity/supply/metadata/attributes/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'AttributeMetaInfo',
    'responseSchema' => 'AttributeMetaInfo',
    'summary' => 'Обновить отдельное доп. поле Приемки',
    'source' => 'paths/documents/supplies/supply-metadata-attribute-by-id.yaml',
  ),
  'updateSupplyMetadataStateById' => 
  array (
    'operationId' => 'updateSupplyMetadataStateById',
    'method' => 'PUT',
    'tag' => 'Supplies',
    'path' => 'entity/supply/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Обновить отдельный статус Приемки',
    'source' => 'paths/documents/supplies/supply-metadata-state-by-id.yaml',
  ),
  'updateSupplyPosition' => 
  array (
    'operationId' => 'updateSupplyPosition',
    'method' => 'PUT',
    'tag' => 'Supplies',
    'path' => 'entity/supply/{id}/positions/{positionId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'hasBody' => true,
    'requestSchema' => 'SupplyPosition',
    'responseSchema' => 'SupplyPosition',
    'summary' => 'Изменить позицию Приемки',
    'source' => 'paths/documents/supplies/supply-position-by-id.yaml',
  ),
  'updateTask' => 
  array (
    'operationId' => 'updateTask',
    'method' => 'PUT',
    'tag' => 'Tasks',
    'path' => 'entity/task/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Task',
    'responseSchema' => 'Task',
    'summary' => 'Обновить задачу',
    'source' => 'paths/dictionaries/tasks/task-by-id.yaml',
  ),
  'updateTaskMetadataStateById' => 
  array (
    'operationId' => 'updateTaskMetadataStateById',
    'method' => 'PUT',
    'tag' => 'Tasks',
    'path' => 'entity/task/metadata/states/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'State',
    'responseSchema' => 'State',
    'summary' => 'Обновить тип задачи',
    'source' => 'paths/dictionaries/tasks/task-metadata-state-by-id.yaml',
  ),
  'updateTaskNote' => 
  array (
    'operationId' => 'updateTaskNote',
    'method' => 'PUT',
    'tag' => 'Tasks',
    'path' => 'entity/task/{id}/notes/{noteId}',
    'pathParameters' => 
    array (
      0 => 'id',
      1 => 'noteId',
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'TaskNote',
    'responseSchema' => 'TaskNote',
    'summary' => 'Обновить комментарий к Задаче',
    'source' => 'paths/dictionaries/tasks/task-note-by-id.yaml',
  ),
  'updateTaxRate' => 
  array (
    'operationId' => 'updateTaxRate',
    'method' => 'PUT',
    'tag' => 'TaxRates',
    'path' => 'entity/taxrate/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'TaxRate',
    'responseSchema' => 'TaxRate',
    'summary' => 'Обновить ставку НДС',
    'source' => 'paths/dictionaries/taxrates/taxrate-by-id.yaml',
  ),
  'updateUom' => 
  array (
    'operationId' => 'updateUom',
    'method' => 'PUT',
    'tag' => 'Uoms',
    'path' => 'entity/uom/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Uom',
    'responseSchema' => 'Uom',
    'summary' => 'Обновить единицы измерения',
    'source' => 'paths/dictionaries/uoms/uom-by-id.yaml',
  ),
  'updateUserSettings' => 
  array (
    'operationId' => 'updateUserSettings',
    'method' => 'PUT',
    'tag' => 'UserSettings',
    'path' => 'context/usersettings',
    'pathParameters' => 
    array (
    ),
    'queryParameters' => 
    array (
    ),
    'hasBody' => true,
    'requestSchema' => 'UserSettings',
    'responseSchema' => 'UserSettings',
    'summary' => 'Изменить настройки пользователя',
    'source' => 'paths/dictionaries/usersettings/usersettings.yaml',
  ),
  'updateVariant' => 
  array (
    'operationId' => 'updateVariant',
    'method' => 'PUT',
    'tag' => 'Variants',
    'path' => 'entity/variant/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Variant',
    'responseSchema' => 'Variant',
    'summary' => 'Изменить Модификацию',
    'source' => 'paths/dictionaries/variants/variant-by-id.yaml',
  ),
  'updateWebhook' => 
  array (
    'operationId' => 'updateWebhook',
    'method' => 'PUT',
    'tag' => 'Webhooks',
    'path' => 'entity/webhook/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'Webhook',
    'responseSchema' => 'Webhook',
    'summary' => 'Изменить вебхук',
    'source' => 'paths/dictionaries/webhooks/webhook-by-id.yaml',
  ),
  'updateWebhookStock' => 
  array (
    'operationId' => 'updateWebhookStock',
    'method' => 'PUT',
    'tag' => 'WebhookStocks',
    'path' => 'entity/webhookstock/{id}',
    'pathParameters' => 
    array (
      0 => 'id',
    ),
    'queryParameters' => 
    array (
      0 => 'expand',
    ),
    'hasBody' => true,
    'requestSchema' => 'WebhookStock',
    'responseSchema' => 'WebhookStock',
    'summary' => 'Изменить вебхук на изменение остатков',
    'source' => 'paths/dictionaries/webhookstocks/webhookstock-by-id.yaml',
  ),
);
    }

    /**
     * @return array<string, string>
     */
    public static function pathIndex(): array
    {
        return array (
  'DELETE entity/accumulationdiscount/{id}' => 'deleteAccumulationDiscount',
  'DELETE entity/bonusprogram/{id}' => 'deleteBonusProgram',
  'DELETE entity/bonustransaction/{id}' => 'deleteBonusTransaction',
  'DELETE entity/bundle/{id}' => 'deleteBundle',
  'DELETE entity/bundle/{id}/components/{componentId}' => 'deleteBundleComponent',
  'DELETE entity/cashin/metadata/attributes/{id}' => 'deleteCashInMetadataAttributeById',
  'DELETE entity/cashin/metadata/states/{id}' => 'deleteCashInMetadataStateById',
  'DELETE entity/cashin/{id}' => 'deleteCashIn',
  'DELETE entity/cashout/metadata/attributes/{id}' => 'deleteCashOutMetadataAttributeById',
  'DELETE entity/cashout/metadata/states/{id}' => 'deleteCashOutMetadataStateById',
  'DELETE entity/cashout/{id}' => 'deleteCashOut',
  'DELETE entity/commissionreportin/metadata/attributes/{id}' => 'deleteCommissionReportInMetadataAttributeById',
  'DELETE entity/commissionreportin/metadata/states/{id}' => 'deleteCommissionReportInMetadataStateById',
  'DELETE entity/commissionreportin/{id}' => 'deleteCommissionReportIn',
  'DELETE entity/commissionreportin/{id}/positions/{positionId}' => 'deleteCommissionReportInPosition',
  'DELETE entity/commissionreportin/{id}/returntocommissionerpositions/{positionId}' => 'deleteCommissionReportInReturnedPosition',
  'DELETE entity/commissionreportout/metadata/attributes/{id}' => 'deleteCommissionReportOutMetadataAttributeById',
  'DELETE entity/commissionreportout/metadata/states/{id}' => 'deleteCommissionReportOutMetadataStateById',
  'DELETE entity/commissionreportout/{id}' => 'deleteCommissionReportOut',
  'DELETE entity/commissionreportout/{id}/files/{fileId}' => 'deleteCommissionReportOutFile',
  'DELETE entity/commissionreportout/{id}/positions/{positionId}' => 'deleteCommissionReportOutPosition',
  'DELETE entity/consignment/metadata/attributes/{id}' => 'deleteConsignmentMetadataAttribute',
  'DELETE entity/consignment/{id}' => 'deleteConsignment',
  'DELETE entity/contract/metadata/attributes/{id}' => 'deleteContractMetadataAttribute',
  'DELETE entity/contract/metadata/states/{id}' => 'deleteContractMetadataStateById',
  'DELETE entity/contract/{id}' => 'deleteContract',
  'DELETE entity/counterparty/{id}' => 'deleteCounterparty',
  'DELETE entity/counterparty/{id}/accounts/{accountId}' => 'deleteCounterpartyAccount',
  'DELETE entity/counterparty/{id}/contactpersons/{contactPersonId}' => 'deleteCounterpartyContactPerson',
  'DELETE entity/counterparty/{id}/files/{fileId}' => 'deleteCounterpartyFile',
  'DELETE entity/counterparty/{id}/notes/{noteId}' => 'deleteCounterpartyNote',
  'DELETE entity/country/{id}' => 'deleteCountry',
  'DELETE entity/currency/{id}' => 'deleteCurrency',
  'DELETE entity/customentity/{id}' => 'deleteCustomEntity',
  'DELETE entity/customentity/{metadataId}/{id}' => 'deleteCustomEntityElement',
  'DELETE entity/customerorder/metadata/attributes/{id}' => 'deleteCustomerOrderMetadataAttributeById',
  'DELETE entity/customerorder/metadata/states/{id}' => 'deleteCustomerOrderMetadataStateById',
  'DELETE entity/customerorder/{id}' => 'deleteCustomerOrder',
  'DELETE entity/customerorder/{id}/notes/{noteId}' => 'deleteCustomerOrderNote',
  'DELETE entity/customerorder/{id}/positions/{positionId}' => 'deleteCustomerOrderPosition',
  'DELETE entity/demand/metadata/attributes/{id}' => 'deleteDemandMetadataAttributeById',
  'DELETE entity/demand/metadata/states/{id}' => 'deleteDemandMetadataStateById',
  'DELETE entity/demand/{id}' => 'deleteDemand',
  'DELETE entity/demand/{id}/positions/{positionId}' => 'deleteDemandPosition',
  'DELETE entity/emissionorder/metadata/states/{id}' => 'deleteEmissionOrderMetadataStateById',
  'DELETE entity/employee/{id}' => 'deleteEmployee',
  'DELETE entity/enter/metadata/attributes/{id}' => 'deleteEnterMetadataAttributeById',
  'DELETE entity/enter/metadata/states/{id}' => 'deleteEnterMetadataStateById',
  'DELETE entity/enter/{id}' => 'deleteEnter',
  'DELETE entity/enter/{id}/files/{fileId}' => 'deleteEnterFile',
  'DELETE entity/enter/{id}/positions/{positionId}' => 'deleteEnterPosition',
  'DELETE entity/expenseitem/{id}' => 'deleteExpenseItem',
  'DELETE entity/facturein/metadata/attributes/{id}' => 'deleteFactureInMetadataAttributeById',
  'DELETE entity/facturein/metadata/states/{id}' => 'deleteFactureInMetadataStateById',
  'DELETE entity/facturein/{id}' => 'deleteFactureIn',
  'DELETE entity/factureout/metadata/attributes/{id}' => 'deleteFactureOutMetadataAttributeById',
  'DELETE entity/factureout/metadata/states/{id}' => 'deleteFactureOutMetadataStateById',
  'DELETE entity/factureout/{id}' => 'deleteFactureOut',
  'DELETE entity/group/{id}' => 'deleteGroup',
  'DELETE entity/internalorder/metadata/attributes/{id}' => 'deleteInternalOrderMetadataAttributeById',
  'DELETE entity/internalorder/metadata/states/{id}' => 'deleteInternalOrderMetadataStateById',
  'DELETE entity/internalorder/{id}' => 'deleteInternalOrder',
  'DELETE entity/internalorder/{id}/positions/{positionId}' => 'deleteInternalOrderPosition',
  'DELETE entity/inventory/metadata/attributes/{id}' => 'deleteInventoryMetadataAttributeById',
  'DELETE entity/inventory/metadata/states/{id}' => 'deleteInventoryMetadataStateById',
  'DELETE entity/inventory/{id}' => 'deleteInventory',
  'DELETE entity/inventory/{id}/files/{fileId}' => 'deleteInventoryFile',
  'DELETE entity/inventory/{id}/positions/{positionId}' => 'deleteInventoryPosition',
  'DELETE entity/invoicein/metadata/attributes/{id}' => 'deleteInvoiceInMetadataAttributeById',
  'DELETE entity/invoicein/metadata/states/{id}' => 'deleteInvoiceInMetadataStateById',
  'DELETE entity/invoicein/{id}' => 'deleteInvoiceIn',
  'DELETE entity/invoicein/{id}/files/{fileId}' => 'deleteInvoiceInFile',
  'DELETE entity/invoicein/{id}/positions/{positionId}' => 'deleteInvoiceInPosition',
  'DELETE entity/invoiceout/metadata/attributes/{id}' => 'deleteInvoiceOutMetadataAttributeById',
  'DELETE entity/invoiceout/metadata/states/{id}' => 'deleteInvoiceOutMetadataStateById',
  'DELETE entity/invoiceout/{id}' => 'deleteInvoiceOut',
  'DELETE entity/invoiceout/{id}/files/{fileId}' => 'deleteInvoiceOutFile',
  'DELETE entity/invoiceout/{id}/positions/{positionId}' => 'deleteInvoiceOutPosition',
  'DELETE entity/loss/metadata/attributes/{id}' => 'deleteLossMetadataAttributeById',
  'DELETE entity/loss/metadata/states/{id}' => 'deleteLossMetadataStateById',
  'DELETE entity/loss/{id}' => 'deleteLoss',
  'DELETE entity/loss/{id}/positions/{positionId}' => 'deleteLossPosition',
  'DELETE entity/move/metadata/attributes/{id}' => 'deleteMoveMetadataAttributeById',
  'DELETE entity/move/metadata/states/{id}' => 'deleteMoveMetadataStateById',
  'DELETE entity/move/{id}' => 'deleteMove',
  'DELETE entity/move/{id}/files/{fileId}' => 'deleteMoveFile',
  'DELETE entity/move/{id}/positions/{positionId}' => 'deleteMovePosition',
  'DELETE entity/organization/metadata/attributes/{id}' => 'deleteOrganizationMetadataAttributeById',
  'DELETE entity/organization/{id}' => 'deleteOrganization',
  'DELETE entity/organization/{id}/accounts/{accountId}' => 'deleteOrganizationAccount',
  'DELETE entity/paymentin/metadata/attributes/{id}' => 'deletePaymentInMetadataAttributeById',
  'DELETE entity/paymentin/metadata/states/{id}' => 'deletePaymentInMetadataStateById',
  'DELETE entity/paymentin/{id}' => 'deletePaymentIn',
  'DELETE entity/paymentin/{id}/files/{fileId}' => 'deletePaymentInFile',
  'DELETE entity/paymentout/metadata/attributes/{id}' => 'deletePaymentOutMetadataAttributeById',
  'DELETE entity/paymentout/metadata/states/{id}' => 'deletePaymentOutMetadataStateById',
  'DELETE entity/paymentout/{id}' => 'deletePaymentOut',
  'DELETE entity/paymentout/{id}/files/{fileId}' => 'deletePaymentOutFile',
  'DELETE entity/personaldiscount/{id}' => 'deletePersonalDiscount',
  'DELETE entity/prepaymentreturn/metadata/attributes/{id}' => 'deletePrepaymentReturnMetadataAttributeById',
  'DELETE entity/prepaymentreturn/metadata/states/{id}' => 'deletePrepaymentReturnMetadataStateById',
  'DELETE entity/prepaymentreturn/{id}' => 'deletePrepaymentReturn',
  'DELETE entity/processing/metadata/attributes/{id}' => 'deleteProcessingMetadataAttributeById',
  'DELETE entity/processing/metadata/states/{id}' => 'deleteProcessingMetadataStateById',
  'DELETE entity/processing/{id}' => 'deleteProcessing',
  'DELETE entity/processing/{id}/files/{fileId}' => 'deleteProcessingFile',
  'DELETE entity/processing/{id}/materials/{positionId}' => 'deleteProcessingMaterial',
  'DELETE entity/processing/{id}/products/{positionId}' => 'deleteProcessingProduct',
  'DELETE entity/processingorder/metadata/attributes/{id}' => 'deleteProcessingOrderMetadataAttributeById',
  'DELETE entity/processingorder/metadata/states/{id}' => 'deleteProcessingOrderMetadataStateById',
  'DELETE entity/processingorder/{id}' => 'deleteProcessingOrder',
  'DELETE entity/processingorder/{id}/files/{fileId}' => 'deleteProcessingOrderFile',
  'DELETE entity/processingorder/{id}/positions/{positionId}' => 'deleteProcessingOrderPosition',
  'DELETE entity/processingplan/metadata/attributes/{id}' => 'deleteProcessingPlanMetadataAttributeById',
  'DELETE entity/processingplan/{id}' => 'deleteProcessingPlan',
  'DELETE entity/processingplan/{id}/materials/{positionId}' => 'deleteProcessingPlanMaterial',
  'DELETE entity/processingplan/{id}/products/{positionId}' => 'deleteProcessingPlanProduct',
  'DELETE entity/processingplanfolder/{id}' => 'deleteProcessingPlanFolder',
  'DELETE entity/processingprocess/{id}' => 'deleteProcessingProcess',
  'DELETE entity/processingprocess/{id}/positions/{positionId}' => 'deleteProcessingProcessPosition',
  'DELETE entity/processingstage/{id}' => 'deleteProcessingStage',
  'DELETE entity/product/{id}' => 'deleteProduct',
  'DELETE entity/product/{id}/files/{fileId}' => 'deleteProductFile',
  'DELETE entity/product/{id}/images/{imageId}' => 'deleteProductImage',
  'DELETE entity/product/{id}/storebalances/{storeBalanceId}' => 'deleteProductStoreBalance',
  'DELETE entity/productfolder/{id}' => 'deleteProductFolder',
  'DELETE entity/project/metadata/attributes/{id}' => 'deleteProjectMetadataAttribute',
  'DELETE entity/project/{id}' => 'deleteProject',
  'DELETE entity/purchaseorder/metadata/attributes/{id}' => 'deletePurchaseOrderMetadataAttributeById',
  'DELETE entity/purchaseorder/metadata/states/{id}' => 'deletePurchaseOrderMetadataStateById',
  'DELETE entity/purchaseorder/{id}' => 'deletePurchaseOrder',
  'DELETE entity/purchaseorder/{id}/notes/{noteId}' => 'deletePurchaseOrderNote',
  'DELETE entity/purchaseorder/{id}/positions/{positionId}' => 'deletePurchaseOrderPosition',
  'DELETE entity/purchasereturn/metadata/attributes/{id}' => 'deletePurchaseReturnMetadataAttributeById',
  'DELETE entity/purchasereturn/metadata/states/{id}' => 'deletePurchaseReturnMetadataStateById',
  'DELETE entity/purchasereturn/{id}' => 'deletePurchaseReturn',
  'DELETE entity/purchasereturn/{id}/files/{fileId}' => 'deletePurchaseReturnFile',
  'DELETE entity/purchasereturn/{id}/positions/{positionId}' => 'deletePurchaseReturnPosition',
  'DELETE entity/retaildemand/metadata/attributes/{id}' => 'deleteRetailDemandMetadataAttributeById',
  'DELETE entity/retaildemand/metadata/states/{id}' => 'deleteRetailDemandMetadataStateById',
  'DELETE entity/retaildemand/{id}' => 'deleteRetailDemand',
  'DELETE entity/retaildemand/{id}/positions/{positionId}' => 'deleteRetailDemandPosition',
  'DELETE entity/retaildrawercashin/metadata/attributes/{id}' => 'deleteRetailDrawerCashInMetadataAttributeById',
  'DELETE entity/retaildrawercashin/metadata/states/{id}' => 'deleteRetailDrawerCashInMetadataStateById',
  'DELETE entity/retaildrawercashin/{id}' => 'deleteRetailDrawerCashIn',
  'DELETE entity/retaildrawercashin/{id}/files/{fileId}' => 'deleteRetailDrawerCashInFile',
  'DELETE entity/retaildrawercashout/metadata/attributes/{id}' => 'deleteRetailDrawerCashOutMetadataAttributeById',
  'DELETE entity/retaildrawercashout/metadata/states/{id}' => 'deleteRetailDrawerCashOutMetadataStateById',
  'DELETE entity/retaildrawercashout/{id}' => 'deleteRetailDrawerCashOut',
  'DELETE entity/retaildrawercashout/{id}/files/{fileId}' => 'deleteRetailDrawerCashOutFile',
  'DELETE entity/retailsalesreturn/metadata/attributes/{id}' => 'deleteRetailSalesReturnMetadataAttributeById',
  'DELETE entity/retailsalesreturn/metadata/states/{id}' => 'deleteRetailSalesReturnMetadataStateById',
  'DELETE entity/retailsalesreturn/{id}' => 'deleteRetailSalesReturn',
  'DELETE entity/retailsalesreturn/{id}/positions/{positionId}' => 'deleteRetailSalesReturnPosition',
  'DELETE entity/retailshift/metadata/attributes/{id}' => 'deleteRetailShiftMetadataAttributeById',
  'DELETE entity/retailshift/{id}' => 'deleteRetailShift',
  'DELETE entity/retailstore/{id}' => 'deleteRetailStore',
  'DELETE entity/saleschannel/{id}' => 'deleteSalesChannel',
  'DELETE entity/salesreturn/metadata/attributes/{id}' => 'deleteSalesReturnMetadataAttributeById',
  'DELETE entity/salesreturn/metadata/states/{id}' => 'deleteSalesReturnMetadataStateById',
  'DELETE entity/salesreturn/{id}' => 'deleteSalesReturn',
  'DELETE entity/salesreturn/{id}/positions/{positionId}' => 'deleteSalesReturnPosition',
  'DELETE entity/service/{id}' => 'deleteService',
  'DELETE entity/service/{id}/files/{fileId}' => 'deleteServiceFile',
  'DELETE entity/specialpricediscount/{id}' => 'deleteSpecialPriceDiscount',
  'DELETE entity/store/{id}' => 'deleteStore',
  'DELETE entity/store/{storeId}/slots/{id}' => 'deleteStoreSlot',
  'DELETE entity/store/{storeId}/zones/{id}' => 'deleteStoreZone',
  'DELETE entity/supply/metadata/attributes/{id}' => 'deleteSupplyMetadataAttributeById',
  'DELETE entity/supply/metadata/states/{id}' => 'deleteSupplyMetadataStateById',
  'DELETE entity/supply/{id}' => 'deleteSupply',
  'DELETE entity/supply/{id}/files/{fileId}' => 'deleteSupplyFile',
  'DELETE entity/supply/{id}/positions/{positionId}' => 'deleteSupplyPosition',
  'DELETE entity/task/metadata/states/{id}' => 'deleteTaskMetadataStateById',
  'DELETE entity/task/{id}' => 'deleteTask',
  'DELETE entity/task/{id}/notes/{noteId}' => 'deleteTaskNote',
  'DELETE entity/taxrate/{id}' => 'deleteTaxRate',
  'DELETE entity/uom/{id}' => 'deleteUom',
  'DELETE entity/variant/{id}' => 'deleteVariant',
  'DELETE entity/webhook/{id}' => 'deleteWebhook',
  'DELETE entity/webhookstock/{id}' => 'deleteWebhookStock',
  'GET accountSettings/subscription' => 'getSubscription',
  'GET context/companysettings' => 'getCompanySettings',
  'GET context/companysettings/metadata' => 'getCompanySettingsMetadata',
  'GET context/companysettings/pricetype' => 'getPriceTypes',
  'GET context/companysettings/pricetype/default' => 'getDefaultPriceType',
  'GET context/companysettings/pricetype/{id}' => 'getPriceTypeById',
  'GET context/usersettings' => 'getUserSettings',
  'GET entity/accumulationdiscount/{id}' => 'getAccumulationDiscountById',
  'GET entity/assortment' => 'getAssortment',
  'GET entity/assortment/settings' => 'getAssortmentSettings',
  'GET entity/bonusprogram' => 'getBonusPrograms',
  'GET entity/bonusprogram/{id}' => 'getBonusProgramById',
  'GET entity/bonustransaction' => 'getBonusTransactions',
  'GET entity/bonustransaction/{id}' => 'getBonusTransactionById',
  'GET entity/bundle' => 'getBundles',
  'GET entity/bundle/{id}' => 'getBundleById',
  'GET entity/bundle/{id}/components' => 'getBundleComponents',
  'GET entity/bundle/{id}/components/{componentId}' => 'getBundleComponentById',
  'GET entity/cashin' => 'getCashInList',
  'GET entity/cashin/metadata' => 'getCashInMetadata',
  'GET entity/cashin/metadata/attributes' => 'getCashInMetadataAttribute',
  'GET entity/cashin/metadata/attributes/{id}' => 'getCashInMetadataAttributeById',
  'GET entity/cashin/metadata/states/{id}' => 'getCashInMetadataStateById',
  'GET entity/cashin/{id}' => 'getCashInById',
  'GET entity/cashout' => 'getCashOutList',
  'GET entity/cashout/metadata' => 'getCashOutMetadata',
  'GET entity/cashout/metadata/attributes' => 'getCashOutMetadataAttribute',
  'GET entity/cashout/metadata/attributes/{id}' => 'getCashOutMetadataAttributeById',
  'GET entity/cashout/metadata/states/{id}' => 'getCashOutMetadataStateById',
  'GET entity/cashout/{id}' => 'getCashOutById',
  'GET entity/commissionreportin' => 'getCommissionReportInList',
  'GET entity/commissionreportin/metadata' => 'getCommissionReportInMetadata',
  'GET entity/commissionreportin/metadata/attributes' => 'getCommissionReportInMetadataAttribute',
  'GET entity/commissionreportin/metadata/attributes/{id}' => 'getCommissionReportInMetadataAttributeById',
  'GET entity/commissionreportin/metadata/states/{id}' => 'getCommissionReportInMetadataStateById',
  'GET entity/commissionreportin/{id}' => 'getCommissionReportInById',
  'GET entity/commissionreportin/{id}/positions' => 'getCommissionReportInPositions',
  'GET entity/commissionreportin/{id}/positions/{positionId}' => 'getCommissionReportInPositionById',
  'GET entity/commissionreportin/{id}/returntocommissionerpositions' => 'getCommissionReportInReturnedPositions',
  'GET entity/commissionreportin/{id}/returntocommissionerpositions/{positionId}' => 'getCommissionReportInReturnedPositionById',
  'GET entity/commissionreportout' => 'getCommissionReportOutList',
  'GET entity/commissionreportout/metadata' => 'getCommissionReportOutMetadata',
  'GET entity/commissionreportout/metadata/attributes' => 'getCommissionReportOutMetadataAttribute',
  'GET entity/commissionreportout/metadata/attributes/{id}' => 'getCommissionReportOutMetadataAttributeById',
  'GET entity/commissionreportout/metadata/states/{id}' => 'getCommissionReportOutMetadataStateById',
  'GET entity/commissionreportout/{id}' => 'getCommissionReportOutById',
  'GET entity/commissionreportout/{id}/files' => 'getCommissionReportOutFiles',
  'GET entity/commissionreportout/{id}/positions' => 'getCommissionReportOutPositions',
  'GET entity/commissionreportout/{id}/positions/{positionId}' => 'getCommissionReportOutPositionById',
  'GET entity/consignment' => 'getConsignments',
  'GET entity/consignment/metadata' => 'getConsignmentMetadata',
  'GET entity/consignment/metadata/attributes' => 'getConsignmentMetadataAttributes',
  'GET entity/consignment/metadata/attributes/{id}' => 'getConsignmentMetadataAttributeById',
  'GET entity/consignment/{id}' => 'getConsignmentById',
  'GET entity/contract' => 'getContracts',
  'GET entity/contract/metadata' => 'getContractMetadata',
  'GET entity/contract/metadata/attributes' => 'getContractMetadataAttributes',
  'GET entity/contract/metadata/attributes/{id}' => 'getContractMetadataAttributeById',
  'GET entity/contract/metadata/states/{id}' => 'getContractMetadataStateById',
  'GET entity/contract/{id}' => 'getContractById',
  'GET entity/counterparty' => 'getCounterparties',
  'GET entity/counterparty/metadata' => 'getCounterpartyMetadata',
  'GET entity/counterparty/{id}' => 'getCounterpartyById',
  'GET entity/counterparty/{id}/accounts' => 'getCounterpartyAccounts',
  'GET entity/counterparty/{id}/accounts/{accountId}' => 'getCounterpartyAccountById',
  'GET entity/counterparty/{id}/contactpersons' => 'getCounterpartyContactPersons',
  'GET entity/counterparty/{id}/contactpersons/{contactPersonId}' => 'getCounterpartyContactPersonById',
  'GET entity/counterparty/{id}/files' => 'getCounterpartyFiles',
  'GET entity/counterparty/{id}/notes' => 'getCounterpartyNotes',
  'GET entity/counterparty/{id}/notes/{noteId}' => 'getCounterpartyNoteById',
  'GET entity/country' => 'getCountries',
  'GET entity/country/{id}' => 'getCountryById',
  'GET entity/currency' => 'getCurrencies',
  'GET entity/currency/{id}' => 'getCurrencyById',
  'GET entity/customentity/{id}' => 'getCustomEntityElements',
  'GET entity/customentity/{id}/metadata' => 'getCustomEntityMetadata',
  'GET entity/customentity/{metadataId}/{id}' => 'getCustomEntityElementById',
  'GET entity/customerorder' => 'getCustomerOrderList',
  'GET entity/customerorder/metadata' => 'getCustomerOrderMetadata',
  'GET entity/customerorder/metadata/attributes' => 'getCustomerOrderMetadataAttribute',
  'GET entity/customerorder/metadata/attributes/{id}' => 'getCustomerOrderMetadataAttributeById',
  'GET entity/customerorder/metadata/states/{id}' => 'getCustomerOrderMetadataStateById',
  'GET entity/customerorder/{id}' => 'getCustomerOrderById',
  'GET entity/customerorder/{id}/notes' => 'getCustomerOrderNotes',
  'GET entity/customerorder/{id}/notes/{noteId}' => 'getCustomerOrderNoteById',
  'GET entity/customerorder/{id}/positions' => 'getCustomerOrderPositions',
  'GET entity/customerorder/{id}/positions/{positionId}' => 'getCustomerOrderPositionById',
  'GET entity/demand' => 'getDemandList',
  'GET entity/demand/metadata' => 'getDemandMetadata',
  'GET entity/demand/metadata/attributes' => 'getDemandMetadataAttribute',
  'GET entity/demand/metadata/attributes/{id}' => 'getDemandMetadataAttributeById',
  'GET entity/demand/metadata/states/{id}' => 'getDemandMetadataStateById',
  'GET entity/demand/{id}' => 'getDemandById',
  'GET entity/demand/{id}/positions' => 'getDemandPositions',
  'GET entity/demand/{id}/positions/{positionId}' => 'getDemandPositionById',
  'GET entity/discount' => 'getDiscounts',
  'GET entity/emissionorder' => 'getEmissionOrderList',
  'GET entity/emissionorder/metadata' => 'getEmissionOrderMetadata',
  'GET entity/emissionorder/metadata/states/{id}' => 'getEmissionOrderMetadataStateById',
  'GET entity/emissionorder/{id}' => 'getEmissionOrderById',
  'GET entity/emissionorder/{id}/positions' => 'getEmissionOrderPositions',
  'GET entity/emissionorder/{id}/positions/{positionId}' => 'getEmissionOrderPositionById',
  'GET entity/employee' => 'getEmployees',
  'GET entity/employee/metadata' => 'getEmployeeMetadata',
  'GET entity/employee/{id}' => 'getEmployeeById',
  'GET entity/employee/{id}/security' => 'getEmployeeSecurity',
  'GET entity/enter' => 'getEnterList',
  'GET entity/enter/metadata' => 'getEnterMetadata',
  'GET entity/enter/metadata/attributes' => 'getEnterMetadataAttribute',
  'GET entity/enter/metadata/attributes/{id}' => 'getEnterMetadataAttributeById',
  'GET entity/enter/metadata/states/{id}' => 'getEnterMetadataStateById',
  'GET entity/enter/{id}' => 'getEnterById',
  'GET entity/enter/{id}/files' => 'getEnterFiles',
  'GET entity/enter/{id}/positions' => 'getEnterPositions',
  'GET entity/enter/{id}/positions/{positionId}' => 'getEnterPositionById',
  'GET entity/expenseitem' => 'getExpenseItems',
  'GET entity/expenseitem/{id}' => 'getExpenseItemById',
  'GET entity/facturein' => 'getFactureIns',
  'GET entity/facturein/metadata' => 'getFactureInMetadata',
  'GET entity/facturein/metadata/attributes' => 'getFactureInMetadataAttributes',
  'GET entity/facturein/metadata/attributes/{id}' => 'getFactureInMetadataAttributeById',
  'GET entity/facturein/metadata/states/{id}' => 'getFactureInMetadataStateById',
  'GET entity/facturein/{id}' => 'getFactureInById',
  'GET entity/factureout' => 'getFactureOuts',
  'GET entity/factureout/metadata' => 'getFactureOutMetadata',
  'GET entity/factureout/metadata/attributes' => 'getFactureOutMetadataAttributes',
  'GET entity/factureout/metadata/attributes/{id}' => 'getFactureOutMetadataAttributeById',
  'GET entity/factureout/metadata/states/{id}' => 'getFactureOutMetadataStateById',
  'GET entity/factureout/{id}' => 'getFactureOutById',
  'GET entity/group' => 'getGroups',
  'GET entity/group/{id}' => 'getGroupById',
  'GET entity/internalorder' => 'getInternalOrderList',
  'GET entity/internalorder/metadata' => 'getInternalOrderMetadata',
  'GET entity/internalorder/metadata/attributes' => 'getInternalOrderMetadataAttribute',
  'GET entity/internalorder/metadata/attributes/{id}' => 'getInternalOrderMetadataAttributeById',
  'GET entity/internalorder/metadata/states/{id}' => 'getInternalOrderMetadataStateById',
  'GET entity/internalorder/{id}' => 'getInternalOrderById',
  'GET entity/internalorder/{id}/positions' => 'getInternalOrderPositions',
  'GET entity/internalorder/{id}/positions/{positionId}' => 'getInternalOrderPositionById',
  'GET entity/inventory' => 'getInventoryList',
  'GET entity/inventory/metadata' => 'getInventoryMetadata',
  'GET entity/inventory/metadata/attributes' => 'getInventoryMetadataAttribute',
  'GET entity/inventory/metadata/attributes/{id}' => 'getInventoryMetadataAttributeById',
  'GET entity/inventory/metadata/states/{id}' => 'getInventoryMetadataStateById',
  'GET entity/inventory/{id}' => 'getInventoryById',
  'GET entity/inventory/{id}/files' => 'getInventoryFiles',
  'GET entity/inventory/{id}/positions' => 'getInventoryPositions',
  'GET entity/inventory/{id}/positions/{positionId}' => 'getInventoryPositionById',
  'GET entity/invoicein' => 'getInvoiceInList',
  'GET entity/invoicein/metadata' => 'getInvoiceInMetadata',
  'GET entity/invoicein/metadata/attributes' => 'getInvoiceInMetadataAttribute',
  'GET entity/invoicein/metadata/attributes/{id}' => 'getInvoiceInMetadataAttributeById',
  'GET entity/invoicein/metadata/states/{id}' => 'getInvoiceInMetadataStateById',
  'GET entity/invoicein/{id}' => 'getInvoiceInById',
  'GET entity/invoicein/{id}/files' => 'getInvoiceInFiles',
  'GET entity/invoicein/{id}/files/{fileId}' => 'getInvoiceInFile',
  'GET entity/invoicein/{id}/positions' => 'getInvoiceInPositions',
  'GET entity/invoicein/{id}/positions/{positionId}' => 'getInvoiceInPositionById',
  'GET entity/invoiceout' => 'getInvoiceOutList',
  'GET entity/invoiceout/metadata' => 'getInvoiceOutMetadata',
  'GET entity/invoiceout/metadata/attributes' => 'getInvoiceOutMetadataAttribute',
  'GET entity/invoiceout/metadata/attributes/{id}' => 'getInvoiceOutMetadataAttributeById',
  'GET entity/invoiceout/metadata/states/{id}' => 'getInvoiceOutMetadataStateById',
  'GET entity/invoiceout/{id}' => 'getInvoiceOutById',
  'GET entity/invoiceout/{id}/files' => 'getInvoiceOutFiles',
  'GET entity/invoiceout/{id}/files/{fileId}' => 'getInvoiceOutFile',
  'GET entity/invoiceout/{id}/positions' => 'getInvoiceOutPositions',
  'GET entity/invoiceout/{id}/positions/{positionId}' => 'getInvoiceOutPositionById',
  'GET entity/loss' => 'getLossList',
  'GET entity/loss/metadata' => 'getLossMetadata',
  'GET entity/loss/metadata/attributes' => 'getLossMetadataAttribute',
  'GET entity/loss/metadata/attributes/{id}' => 'getLossMetadataAttributeById',
  'GET entity/loss/metadata/states/{id}' => 'getLossMetadataStateById',
  'GET entity/loss/{id}' => 'getLossById',
  'GET entity/loss/{id}/positions' => 'getLossPositions',
  'GET entity/loss/{id}/positions/{positionId}' => 'getLossPositionById',
  'GET entity/move' => 'getMoveList',
  'GET entity/move/metadata' => 'getMoveMetadata',
  'GET entity/move/metadata/attributes' => 'getMoveMetadataAttribute',
  'GET entity/move/metadata/attributes/{id}' => 'getMoveMetadataAttributeById',
  'GET entity/move/metadata/states/{id}' => 'getMoveMetadataStateById',
  'GET entity/move/{id}' => 'getMoveById',
  'GET entity/move/{id}/files' => 'getMoveFiles',
  'GET entity/move/{id}/positions' => 'getMovePositions',
  'GET entity/move/{id}/positions/{positionId}' => 'getMovePositionById',
  'GET entity/organization' => 'getOrganizations',
  'GET entity/organization/metadata' => 'getOrganizationMetadata',
  'GET entity/organization/metadata/attributes' => 'getOrganizationMetadataAttributes',
  'GET entity/organization/metadata/attributes/{id}' => 'getOrganizationMetadataAttributeById',
  'GET entity/organization/{id}' => 'getOrganizationById',
  'GET entity/organization/{id}/accounts' => 'getOrganizationAccounts',
  'GET entity/organization/{id}/accounts/{accountId}' => 'getOrganizationAccountById',
  'GET entity/paymentin' => 'getPaymentInList',
  'GET entity/paymentin/metadata' => 'getPaymentInMetadata',
  'GET entity/paymentin/metadata/attributes' => 'getPaymentInMetadataAttribute',
  'GET entity/paymentin/metadata/attributes/{id}' => 'getPaymentInMetadataAttributeById',
  'GET entity/paymentin/metadata/states/{id}' => 'getPaymentInMetadataStateById',
  'GET entity/paymentin/{id}' => 'getPaymentInById',
  'GET entity/paymentin/{id}/files' => 'getPaymentInFiles',
  'GET entity/paymentin/{id}/files/{fileId}' => 'getPaymentInFile',
  'GET entity/paymentout' => 'getPaymentOutList',
  'GET entity/paymentout/metadata' => 'getPaymentOutMetadata',
  'GET entity/paymentout/metadata/attributes' => 'getPaymentOutMetadataAttribute',
  'GET entity/paymentout/metadata/attributes/{id}' => 'getPaymentOutMetadataAttributeById',
  'GET entity/paymentout/metadata/states/{id}' => 'getPaymentOutMetadataStateById',
  'GET entity/paymentout/{id}' => 'getPaymentOutById',
  'GET entity/paymentout/{id}/files' => 'getPaymentOutFiles',
  'GET entity/paymentout/{id}/files/{fileId}' => 'getPaymentOutFile',
  'GET entity/personaldiscount/{id}' => 'getPersonalDiscountById',
  'GET entity/prepaymentreturn' => 'getPrepaymentReturnList',
  'GET entity/prepaymentreturn/metadata' => 'getPrepaymentReturnMetadata',
  'GET entity/prepaymentreturn/metadata/attributes' => 'getPrepaymentReturnMetadataAttribute',
  'GET entity/prepaymentreturn/metadata/attributes/{id}' => 'getPrepaymentReturnMetadataAttributeById',
  'GET entity/prepaymentreturn/metadata/states/{id}' => 'getPrepaymentReturnMetadataStateById',
  'GET entity/prepaymentreturn/{id}' => 'getPrepaymentReturnById',
  'GET entity/prepaymentreturn/{id}/positions' => 'getPrepaymentReturnPositions',
  'GET entity/prepaymentreturn/{id}/positions/{positionId}' => 'getPrepaymentReturnPositionById',
  'GET entity/processing' => 'getProcessings',
  'GET entity/processing/metadata' => 'getProcessingMetadata',
  'GET entity/processing/metadata/attributes' => 'getProcessingMetadataAttribute',
  'GET entity/processing/metadata/attributes/{id}' => 'getProcessingMetadataAttributeById',
  'GET entity/processing/metadata/states/{id}' => 'getProcessingMetadataStateById',
  'GET entity/processing/{id}' => 'getProcessingById',
  'GET entity/processing/{id}/files' => 'getProcessingFiles',
  'GET entity/processing/{id}/files/{fileId}' => 'getProcessingFile',
  'GET entity/processing/{id}/materials' => 'getProcessingMaterials',
  'GET entity/processing/{id}/materials/{positionId}' => 'getProcessingMaterialById',
  'GET entity/processing/{id}/products' => 'getProcessingProducts',
  'GET entity/processing/{id}/products/{positionId}' => 'getProcessingProductById',
  'GET entity/processingorder' => 'getProcessingOrderList',
  'GET entity/processingorder/metadata' => 'getProcessingOrderMetadata',
  'GET entity/processingorder/metadata/attributes' => 'getProcessingOrderMetadataAttribute',
  'GET entity/processingorder/metadata/attributes/{id}' => 'getProcessingOrderMetadataAttributeById',
  'GET entity/processingorder/metadata/states/{id}' => 'getProcessingOrderMetadataStateById',
  'GET entity/processingorder/{id}' => 'getProcessingOrderById',
  'GET entity/processingorder/{id}/files' => 'getProcessingOrderFiles',
  'GET entity/processingorder/{id}/files/{fileId}' => 'getProcessingOrderFile',
  'GET entity/processingorder/{id}/positions' => 'getProcessingOrderPositions',
  'GET entity/processingorder/{id}/positions/{positionId}' => 'getProcessingOrderPositionById',
  'GET entity/processingplan' => 'getProcessingPlans',
  'GET entity/processingplan/metadata' => 'getProcessingPlanMetadata',
  'GET entity/processingplan/metadata/attributes' => 'getProcessingPlanMetadataAttribute',
  'GET entity/processingplan/metadata/attributes/{id}' => 'getProcessingPlanMetadataAttributeById',
  'GET entity/processingplan/{id}' => 'getProcessingPlanById',
  'GET entity/processingplan/{id}/materials' => 'getProcessingPlanMaterials',
  'GET entity/processingplan/{id}/materials/{positionId}' => 'getProcessingPlanMaterialById',
  'GET entity/processingplan/{id}/products' => 'getProcessingPlanProducts',
  'GET entity/processingplan/{id}/products/{positionId}' => 'getProcessingPlanProductById',
  'GET entity/processingplan/{id}/stages' => 'getProcessingPlanStages',
  'GET entity/processingplan/{id}/stages/{positionId}' => 'getProcessingPlanStageById',
  'GET entity/processingplanfolder' => 'getProcessingPlanFolders',
  'GET entity/processingplanfolder/metadata' => 'getProcessingPlanFolderMetadata',
  'GET entity/processingplanfolder/{id}' => 'getProcessingPlanFolderById',
  'GET entity/processingprocess' => 'getProcessingProcesses',
  'GET entity/processingprocess/{id}' => 'getProcessingProcessById',
  'GET entity/processingprocess/{id}/positions' => 'getProcessingProcessPositions',
  'GET entity/processingprocess/{id}/positions/{positionId}' => 'getProcessingProcessPositionById',
  'GET entity/processingstage' => 'getProcessingStages',
  'GET entity/processingstage/{id}' => 'getProcessingStageById',
  'GET entity/product' => 'getProducts',
  'GET entity/product/metadata' => 'getMetadata',
  'GET entity/product/{id}' => 'getProductById',
  'GET entity/product/{id}/files' => 'getProductFiles',
  'GET entity/product/{id}/images' => 'getProductImages',
  'GET entity/product/{id}/storebalances' => 'getProductStoreBalances',
  'GET entity/product/{id}/storebalances/{storeBalanceId}' => 'getProductStoreBalanceById',
  'GET entity/productfolder' => 'getProductFolders',
  'GET entity/productfolder/{id}' => 'getProductFolderById',
  'GET entity/productiontask/metadata/attributes' => 'getProductionTaskMetadataAttribute',
  'GET entity/project' => 'getProjects',
  'GET entity/project/metadata' => 'getProjectMetadata',
  'GET entity/project/metadata/attributes' => 'getProjectMetadataAttributes',
  'GET entity/project/metadata/attributes/{id}' => 'getProjectMetadataAttributeById',
  'GET entity/project/{id}' => 'getProjectById',
  'GET entity/purchaseorder' => 'getPurchaseOrderList',
  'GET entity/purchaseorder/metadata' => 'getPurchaseOrderMetadata',
  'GET entity/purchaseorder/metadata/attributes' => 'getPurchaseOrderMetadataAttribute',
  'GET entity/purchaseorder/metadata/attributes/{id}' => 'getPurchaseOrderMetadataAttributeById',
  'GET entity/purchaseorder/metadata/states/{id}' => 'getPurchaseOrderMetadataStateById',
  'GET entity/purchaseorder/{id}' => 'getPurchaseOrderById',
  'GET entity/purchaseorder/{id}/notes' => 'getPurchaseOrderNotes',
  'GET entity/purchaseorder/{id}/notes/{noteId}' => 'getPurchaseOrderNoteById',
  'GET entity/purchaseorder/{id}/positions' => 'getPurchaseOrderPositions',
  'GET entity/purchaseorder/{id}/positions/{positionId}' => 'getPurchaseOrderPositionById',
  'GET entity/purchasereturn' => 'getPurchaseReturnList',
  'GET entity/purchasereturn/metadata' => 'getPurchaseReturnMetadata',
  'GET entity/purchasereturn/metadata/attributes' => 'getPurchaseReturnMetadataAttribute',
  'GET entity/purchasereturn/metadata/attributes/{id}' => 'getPurchaseReturnMetadataAttributeById',
  'GET entity/purchasereturn/metadata/states/{id}' => 'getPurchaseReturnMetadataStateById',
  'GET entity/purchasereturn/{id}' => 'getPurchaseReturnById',
  'GET entity/purchasereturn/{id}/files' => 'getPurchaseReturnFiles',
  'GET entity/purchasereturn/{id}/positions' => 'getPurchaseReturnPositions',
  'GET entity/purchasereturn/{id}/positions/{positionId}' => 'getPurchaseReturnPositionById',
  'GET entity/region' => 'getRegions',
  'GET entity/region/{id}' => 'getRegionById',
  'GET entity/retaildemand' => 'getRetailDemandList',
  'GET entity/retaildemand/metadata' => 'getRetailDemandMetadata',
  'GET entity/retaildemand/metadata/attributes' => 'getRetailDemandMetadataAttribute',
  'GET entity/retaildemand/metadata/attributes/{id}' => 'getRetailDemandMetadataAttributeById',
  'GET entity/retaildemand/metadata/states/{id}' => 'getRetailDemandMetadataStateById',
  'GET entity/retaildemand/{id}' => 'getRetailDemandById',
  'GET entity/retaildemand/{id}/positions' => 'getRetailDemandPositions',
  'GET entity/retaildemand/{id}/positions/{positionId}' => 'getRetailDemandPositionById',
  'GET entity/retaildrawercashin' => 'getRetailDrawerCashInList',
  'GET entity/retaildrawercashin/metadata' => 'getRetailDrawerCashInMetadata',
  'GET entity/retaildrawercashin/metadata/attributes' => 'getRetailDrawerCashInMetadataAttribute',
  'GET entity/retaildrawercashin/metadata/attributes/{id}' => 'getRetailDrawerCashInMetadataAttributeById',
  'GET entity/retaildrawercashin/metadata/states/{id}' => 'getRetailDrawerCashInMetadataStateById',
  'GET entity/retaildrawercashin/{id}' => 'getRetailDrawerCashInById',
  'GET entity/retaildrawercashin/{id}/files' => 'getRetailDrawerCashInFiles',
  'GET entity/retaildrawercashout' => 'getRetailDrawerCashOutList',
  'GET entity/retaildrawercashout/metadata' => 'getRetailDrawerCashOutMetadata',
  'GET entity/retaildrawercashout/metadata/attributes' => 'getRetailDrawerCashOutMetadataAttribute',
  'GET entity/retaildrawercashout/metadata/attributes/{id}' => 'getRetailDrawerCashOutMetadataAttributeById',
  'GET entity/retaildrawercashout/metadata/states/{id}' => 'getRetailDrawerCashOutMetadataStateById',
  'GET entity/retaildrawercashout/{id}' => 'getRetailDrawerCashOutById',
  'GET entity/retaildrawercashout/{id}/files' => 'getRetailDrawerCashOutFiles',
  'GET entity/retaildrawercashout/{id}/files/{fileId}' => 'getRetailDrawerCashOutFile',
  'GET entity/retailsalesreturn' => 'getRetailSalesReturns',
  'GET entity/retailsalesreturn/metadata' => 'getRetailSalesReturnMetadata',
  'GET entity/retailsalesreturn/metadata/attributes' => 'getRetailSalesReturnMetadataAttribute',
  'GET entity/retailsalesreturn/metadata/attributes/{id}' => 'getRetailSalesReturnMetadataAttributeById',
  'GET entity/retailsalesreturn/metadata/states/{id}' => 'getRetailSalesReturnMetadataStateById',
  'GET entity/retailsalesreturn/{id}' => 'getRetailSalesReturnById',
  'GET entity/retailsalesreturn/{id}/positions' => 'getRetailSalesReturnPositions',
  'GET entity/retailsalesreturn/{id}/positions/{positionId}' => 'getRetailSalesReturnPositionById',
  'GET entity/retailshift' => 'getRetailShifts',
  'GET entity/retailshift/metadata' => 'getRetailShiftMetadata',
  'GET entity/retailshift/metadata/attributes' => 'getRetailShiftMetadataAttribute',
  'GET entity/retailshift/metadata/attributes/{id}' => 'getRetailShiftMetadataAttributeById',
  'GET entity/retailshift/{id}' => 'getRetailShiftById',
  'GET entity/retailstore' => 'getRetailStores',
  'GET entity/retailstore/{id}' => 'getRetailStoreById',
  'GET entity/retailstore/{retailStoreId}/cashiers' => 'getCashiers',
  'GET entity/retailstore/{retailStoreId}/cashiers/{id}' => 'getCashierById',
  'GET entity/retailstore/{retailStoreId}/masterRetailStores' => 'getMasterRetailStores',
  'GET entity/role/admin' => 'getRoleAdmin',
  'GET entity/role/cashier' => 'getRoleCashier',
  'GET entity/role/individual' => 'getRoleIndividual',
  'GET entity/role/owner' => 'getRoleOwner',
  'GET entity/role/worker' => 'getRoleWorker',
  'GET entity/saleplatform' => 'getSalePlatforms',
  'GET entity/saleplatform/{id}' => 'getSalePlatformById',
  'GET entity/saleschannel' => 'getSalesChannels',
  'GET entity/saleschannel/{id}' => 'getSalesChannelById',
  'GET entity/salesreturn' => 'getSalesReturnList',
  'GET entity/salesreturn/metadata' => 'getSalesReturnMetadata',
  'GET entity/salesreturn/metadata/attributes' => 'getSalesReturnMetadataAttribute',
  'GET entity/salesreturn/metadata/attributes/{id}' => 'getSalesReturnMetadataAttributeById',
  'GET entity/salesreturn/metadata/states/{id}' => 'getSalesReturnMetadataStateById',
  'GET entity/salesreturn/{id}' => 'getSalesReturnById',
  'GET entity/salesreturn/{id}/positions' => 'getSalesReturnPositions',
  'GET entity/salesreturn/{id}/positions/{positionId}' => 'getSalesReturnPositionById',
  'GET entity/service' => 'getServices',
  'GET entity/service/{id}' => 'getServiceById',
  'GET entity/service/{id}/files' => 'getServiceFiles',
  'GET entity/specialpricediscount/{id}' => 'getSpecialPriceDiscountById',
  'GET entity/store' => 'getStores',
  'GET entity/store/metadata' => 'getStoreMetadata',
  'GET entity/store/metadata/attributes' => 'getStoreMetadataAttribute',
  'GET entity/store/metadata/attributes/{id}' => 'getStoreMetadataAttributeById',
  'GET entity/store/{id}' => 'getStoreById',
  'GET entity/store/{storeId}/slots' => 'getStoreSlots',
  'GET entity/store/{storeId}/slots/{id}' => 'getStoreSlotById',
  'GET entity/store/{storeId}/zones' => 'getStoreZones',
  'GET entity/store/{storeId}/zones/{id}' => 'getStoreZoneById',
  'GET entity/supply' => 'getSupplyList',
  'GET entity/supply/metadata' => 'getSupplyMetadata',
  'GET entity/supply/metadata/attributes' => 'getSupplyMetadataAttribute',
  'GET entity/supply/metadata/attributes/{id}' => 'getSupplyMetadataAttributeById',
  'GET entity/supply/metadata/states/{id}' => 'getSupplyMetadataStateById',
  'GET entity/supply/{id}' => 'getSupplyById',
  'GET entity/supply/{id}/files' => 'getSupplyFiles',
  'GET entity/supply/{id}/positions' => 'getSupplyPositions',
  'GET entity/supply/{id}/positions/{positionId}' => 'getSupplyPositionById',
  'GET entity/task' => 'getTasks',
  'GET entity/task/metadata' => 'getTaskMetadata',
  'GET entity/task/{id}' => 'getTaskById',
  'GET entity/task/{id}/notes' => 'getTaskNotes',
  'GET entity/task/{id}/notes/{noteId}' => 'getTaskNoteById',
  'GET entity/taxrate' => 'getTaxRates',
  'GET entity/taxrate/{id}' => 'getTaxRateById',
  'GET entity/thing' => 'getThings',
  'GET entity/thing/{id}' => 'getThingById',
  'GET entity/uom' => 'getUoms',
  'GET entity/uom/{id}' => 'getUomById',
  'GET entity/variant' => 'getVariants',
  'GET entity/variant/metadata' => 'getVariantMetadata',
  'GET entity/variant/metadata/characteristics' => 'getVariantCharacteristics',
  'GET entity/variant/metadata/characteristics/{id}' => 'getVariantCharacteristicById',
  'GET entity/variant/{id}' => 'getVariantById',
  'GET entity/webhook' => 'getWebhooks',
  'GET entity/webhook/{id}' => 'getWebhookById',
  'GET entity/webhookstock' => 'getWebhookStocks',
  'GET entity/webhookstock/{id}' => 'getWebhookStockById',
  'GET notification/settings' => 'getNotificationSettings',
  'POST context/companysettings/pricetype' => 'createPriceTypesBatch',
  'POST entity/accumulationdiscount' => 'createAccumulationDiscount',
  'POST entity/assortment/delete' => 'deleteAssortmentPositionsBatch',
  'POST entity/bonusprogram' => 'createBonusProgram',
  'POST entity/bonusprogram/delete' => 'deleteBonusProgramsBatch',
  'POST entity/bonustransaction' => 'createBonusTransaction',
  'POST entity/bonustransaction/delete' => 'deleteBonusTransactionsBatch',
  'POST entity/bundle' => 'createBundle',
  'POST entity/bundle/batch' => 'createBundlesBatch',
  'POST entity/bundle/delete' => 'deleteBundlesBatch',
  'POST entity/bundle/{id}/components' => 'createBundleComponents',
  'POST entity/bundle/{id}/components/delete' => 'deleteBundleComponentsBatch',
  'POST entity/cashin' => 'createCashIn',
  'POST entity/cashin/batch' => 'createCashInBatch',
  'POST entity/cashin/delete' => 'deleteCashInBatch',
  'POST entity/cashin/metadata/attributes' => 'createCashInMetadataAttribute',
  'POST entity/cashin/metadata/states' => 'createCashInMetadataState',
  'POST entity/cashin/metadata/states/batch' => 'createCashInMetadataStatesBatch',
  'POST entity/cashout' => 'createCashOut',
  'POST entity/cashout/batch' => 'createCashOutBatch',
  'POST entity/cashout/delete' => 'deleteCashOutBatch',
  'POST entity/cashout/metadata/attributes' => 'createCashOutMetadataAttribute',
  'POST entity/cashout/metadata/states' => 'createCashOutMetadataState',
  'POST entity/cashout/metadata/states/batch' => 'createCashOutMetadataStatesBatch',
  'POST entity/commissionreportin' => 'createCommissionReportIn',
  'POST entity/commissionreportin/batch' => 'createCommissionReportInBatch',
  'POST entity/commissionreportin/delete' => 'deleteCommissionReportInBatch',
  'POST entity/commissionreportin/metadata/attributes' => 'createCommissionReportInMetadataAttribute',
  'POST entity/commissionreportin/metadata/states' => 'createCommissionReportInMetadataState',
  'POST entity/commissionreportin/metadata/states/batch' => 'createCommissionReportInMetadataStatesBatch',
  'POST entity/commissionreportin/{id}/positions' => 'createCommissionReportInPosition',
  'POST entity/commissionreportin/{id}/positions/batch' => 'createCommissionReportInPositions',
  'POST entity/commissionreportin/{id}/positions/delete' => 'deleteCommissionReportInPositionsBatch',
  'POST entity/commissionreportin/{id}/returntocommissionerpositions' => 'createCommissionReportInReturnedPositions',
  'POST entity/commissionreportin/{id}/returntocommissionerpositions/delete' => 'deleteCommissionReportInReturnedPositionsBatch',
  'POST entity/commissionreportout' => 'createCommissionReportOut',
  'POST entity/commissionreportout/batch' => 'createCommissionReportOutBatch',
  'POST entity/commissionreportout/delete' => 'deleteCommissionReportOutBatch',
  'POST entity/commissionreportout/metadata/attributes' => 'createCommissionReportOutMetadataAttribute',
  'POST entity/commissionreportout/metadata/states' => 'createCommissionReportOutMetadataState',
  'POST entity/commissionreportout/metadata/states/batch' => 'createCommissionReportOutMetadataStatesBatch',
  'POST entity/commissionreportout/{id}/files' => 'addCommissionReportOutFiles',
  'POST entity/commissionreportout/{id}/positions' => 'createCommissionReportOutPosition',
  'POST entity/commissionreportout/{id}/positions/batch' => 'createCommissionReportOutPositions',
  'POST entity/commissionreportout/{id}/positions/delete' => 'deleteCommissionReportOutPositionsBatch',
  'POST entity/consignment' => 'createConsignment',
  'POST entity/consignment/batch' => 'createConsignmentsBatch',
  'POST entity/consignment/delete' => 'deleteConsignmentsBatch',
  'POST entity/consignment/metadata/attributes' => 'createConsignmentMetadataAttribute',
  'POST entity/contract' => 'createContract',
  'POST entity/contract/batch' => 'createContractsBatch',
  'POST entity/contract/delete' => 'deleteContractsBatch',
  'POST entity/contract/metadata/attributes' => 'createContractMetadataAttribute',
  'POST entity/counterparty' => 'createCounterparty',
  'POST entity/counterparty/batch' => 'createCounterpartiesBatch',
  'POST entity/counterparty/delete' => 'deleteCounterpartiesBatch',
  'POST entity/counterparty/{id}/accounts' => 'createCounterpartyAccount',
  'POST entity/counterparty/{id}/contactpersons' => 'createCounterpartyContactPerson',
  'POST entity/counterparty/{id}/files' => 'addCounterpartyFiles',
  'POST entity/counterparty/{id}/notes' => 'createCounterpartyNote',
  'POST entity/country' => 'createCountry',
  'POST entity/country/batch' => 'createCountriesBatch',
  'POST entity/country/delete' => 'deleteCountriesBatch',
  'POST entity/currency' => 'createCurrency',
  'POST entity/currency/batch' => 'createCurrenciesBatch',
  'POST entity/currency/delete' => 'deleteCurrenciesBatch',
  'POST entity/customentity' => 'createCustomEntity',
  'POST entity/customentity/{id}' => 'createCustomEntityElement',
  'POST entity/customerorder' => 'createCustomerOrder',
  'POST entity/customerorder/batch' => 'createCustomerOrderBatch',
  'POST entity/customerorder/delete' => 'deleteCustomerOrderBatch',
  'POST entity/customerorder/metadata/attributes' => 'createCustomerOrderMetadataAttribute',
  'POST entity/customerorder/metadata/states' => 'createCustomerOrderMetadataState',
  'POST entity/customerorder/metadata/states/batch' => 'createCustomerOrderMetadataStatesBatch',
  'POST entity/customerorder/{id}/notes' => 'createCustomerOrderNote',
  'POST entity/customerorder/{id}/positions' => 'createCustomerOrderPosition',
  'POST entity/customerorder/{id}/positions/batch' => 'createCustomerOrderPositions',
  'POST entity/customerorder/{id}/positions/delete' => 'deleteCustomerOrderPositionsBatch',
  'POST entity/demand' => 'createDemand',
  'POST entity/demand/batch' => 'createDemandBatch',
  'POST entity/demand/delete' => 'deleteDemandBatch',
  'POST entity/demand/metadata/attributes' => 'createDemandMetadataAttribute',
  'POST entity/demand/{id}/positions' => 'createDemandPosition',
  'POST entity/demand/{id}/positions/batch' => 'createDemandPositions',
  'POST entity/demand/{id}/positions/delete' => 'deleteDemandPositionsBatch',
  'POST entity/emissionorder' => 'createEmissionOrder',
  'POST entity/emissionorder/batch' => 'createEmissionOrderBatch',
  'POST entity/emissionorder/{id}/positions' => 'createEmissionOrderPosition',
  'POST entity/emissionorder/{id}/positions/batch' => 'createEmissionOrderPositions',
  'POST entity/employee' => 'createEmployee',
  'POST entity/employee/batch' => 'createEmployeesBatch',
  'POST entity/employee/delete' => 'deleteEmployeesBatch',
  'POST entity/enter' => 'createEnter',
  'POST entity/enter/batch' => 'createEnterBatch',
  'POST entity/enter/delete' => 'deleteEnterBatch',
  'POST entity/enter/metadata/attributes' => 'createEnterMetadataAttribute',
  'POST entity/enter/metadata/states' => 'createEnterMetadataState',
  'POST entity/enter/metadata/states/batch' => 'createEnterMetadataStatesBatch',
  'POST entity/enter/{id}/files' => 'addEnterFiles',
  'POST entity/enter/{id}/positions' => 'createEnterPosition',
  'POST entity/enter/{id}/positions/batch' => 'createEnterPositions',
  'POST entity/enter/{id}/positions/delete' => 'deleteEnterPositions',
  'POST entity/expenseitem' => 'createExpenseItem',
  'POST entity/expenseitem/batch' => 'createExpenseItemsBatch',
  'POST entity/expenseitem/delete' => 'deleteExpenseItemsBatch',
  'POST entity/facturein' => 'createFactureIn',
  'POST entity/facturein/batch' => 'createFactureInsBatch',
  'POST entity/facturein/delete' => 'deleteFactureInsBatch',
  'POST entity/facturein/metadata/attributes' => 'createFactureInMetadataAttribute',
  'POST entity/facturein/metadata/states' => 'createFactureInMetadataState',
  'POST entity/facturein/metadata/states/batch' => 'createFactureInMetadataStatesBatch',
  'POST entity/factureout' => 'createFactureOut',
  'POST entity/factureout/batch' => 'createFactureOutsBatch',
  'POST entity/factureout/delete' => 'deleteFactureOutsBatch',
  'POST entity/factureout/metadata/attributes' => 'createFactureOutMetadataAttribute',
  'POST entity/factureout/metadata/states' => 'createFactureOutMetadataState',
  'POST entity/factureout/metadata/states/batch' => 'createFactureOutMetadataStatesBatch',
  'POST entity/group' => 'createGroup',
  'POST entity/internalorder' => 'createInternalOrder',
  'POST entity/internalorder/batch' => 'createInternalOrderBatch',
  'POST entity/internalorder/delete' => 'deleteInternalOrderBatch',
  'POST entity/internalorder/metadata/attributes' => 'createInternalOrderMetadataAttribute',
  'POST entity/internalorder/metadata/states' => 'createInternalOrderMetadataState',
  'POST entity/internalorder/metadata/states/batch' => 'createInternalOrderMetadataStatesBatch',
  'POST entity/internalorder/{id}/positions' => 'createInternalOrderPosition',
  'POST entity/internalorder/{id}/positions/batch' => 'createInternalOrderPositions',
  'POST entity/internalorder/{id}/positions/delete' => 'deleteInternalOrderPositionsBatch',
  'POST entity/inventory' => 'createInventory',
  'POST entity/inventory/batch' => 'createInventoriesBatch',
  'POST entity/inventory/delete' => 'deleteInventoriesBatch',
  'POST entity/inventory/metadata/attributes' => 'createInventoryMetadataAttribute',
  'POST entity/inventory/metadata/states' => 'createInventoryMetadataState',
  'POST entity/inventory/metadata/states/batch' => 'createInventoryMetadataStatesBatch',
  'POST entity/inventory/{id}/files' => 'addInventoryFiles',
  'POST entity/inventory/{id}/positions' => 'createInventoryPosition',
  'POST entity/inventory/{id}/positions/batch' => 'createInventoryPositions',
  'POST entity/inventory/{id}/positions/delete' => 'deleteInventoryPositionsBatch',
  'POST entity/invoicein' => 'createInvoiceIn',
  'POST entity/invoicein/batch' => 'createInvoiceInBatch',
  'POST entity/invoicein/delete' => 'deleteInvoiceInBatch',
  'POST entity/invoicein/metadata/attributes' => 'createInvoiceInMetadataAttribute',
  'POST entity/invoicein/{id}/files' => 'addInvoiceInFiles',
  'POST entity/invoicein/{id}/positions' => 'createInvoiceInPositions',
  'POST entity/invoicein/{id}/positions/batch' => 'createInvoiceInPositionsBatch',
  'POST entity/invoicein/{id}/positions/delete' => 'deleteInvoiceInPositionsBatch',
  'POST entity/invoiceout' => 'createInvoiceOut',
  'POST entity/invoiceout/batch' => 'createInvoiceOutBatch',
  'POST entity/invoiceout/delete' => 'deleteInvoiceOutBatch',
  'POST entity/invoiceout/metadata/attributes' => 'createInvoiceOutMetadataAttribute',
  'POST entity/invoiceout/{id}/files' => 'addInvoiceOutFiles',
  'POST entity/invoiceout/{id}/positions' => 'createInvoiceOutPositions',
  'POST entity/invoiceout/{id}/positions/batch' => 'createInvoiceOutPositionsBatch',
  'POST entity/invoiceout/{id}/positions/delete' => 'deleteInvoiceOutPositionsBatch',
  'POST entity/loss' => 'createLoss',
  'POST entity/loss/batch' => 'createLossBatch',
  'POST entity/loss/delete' => 'deleteLossBatch',
  'POST entity/loss/metadata/attributes' => 'createLossMetadataAttribute',
  'POST entity/loss/{id}/positions' => 'createLossPosition',
  'POST entity/loss/{id}/positions/batch' => 'createLossPositions',
  'POST entity/loss/{id}/positions/delete' => 'deleteLossPositionsBatch',
  'POST entity/move' => 'createMove',
  'POST entity/move/batch' => 'createMoveBatch',
  'POST entity/move/delete' => 'deleteMoveBatch',
  'POST entity/move/metadata/attributes' => 'createMoveMetadataAttribute',
  'POST entity/move/{id}/files' => 'addMoveFiles',
  'POST entity/move/{id}/positions' => 'createMovePosition',
  'POST entity/move/{id}/positions/batch' => 'createMovePositions',
  'POST entity/move/{id}/positions/delete' => 'deleteMovePositionsBatch',
  'POST entity/organization' => 'createOrganization',
  'POST entity/organization/batch' => 'createOrganizationsBatch',
  'POST entity/organization/delete' => 'deleteOrganizationsBatch',
  'POST entity/organization/metadata/attributes' => 'createOrganizationMetadataAttribute',
  'POST entity/organization/{id}/accounts' => 'updateOrganizationAccounts',
  'POST entity/organization/{id}/accounts/delete' => 'deleteOrganizationAccountsBatch',
  'POST entity/paymentin' => 'createPaymentIn',
  'POST entity/paymentin/batch' => 'createPaymentInBatch',
  'POST entity/paymentin/delete' => 'deletePaymentInBatch',
  'POST entity/paymentin/metadata/attributes' => 'createPaymentInMetadataAttribute',
  'POST entity/paymentin/metadata/states' => 'createPaymentInMetadataState',
  'POST entity/paymentin/metadata/states/batch' => 'createPaymentInMetadataStatesBatch',
  'POST entity/paymentin/{id}/files' => 'addPaymentInFiles',
  'POST entity/paymentout' => 'createPaymentOut',
  'POST entity/paymentout/batch' => 'createPaymentOutBatch',
  'POST entity/paymentout/delete' => 'deletePaymentOutBatch',
  'POST entity/paymentout/metadata/attributes' => 'createPaymentOutMetadataAttribute',
  'POST entity/paymentout/metadata/states' => 'createPaymentOutMetadataState',
  'POST entity/paymentout/metadata/states/batch' => 'createPaymentOutMetadataStatesBatch',
  'POST entity/paymentout/{id}/files' => 'addPaymentOutFiles',
  'POST entity/personaldiscount' => 'createPersonalDiscount',
  'POST entity/prepayment/metadata/attributes' => 'createPrepaymentMetadataAttribute',
  'POST entity/prepaymentreturn/metadata/attributes' => 'createPrepaymentReturnMetadataAttribute',
  'POST entity/prepaymentreturn/metadata/states' => 'createPrepaymentReturnMetadataState',
  'POST entity/prepaymentreturn/metadata/states/batch' => 'createPrepaymentReturnMetadataStatesBatch',
  'POST entity/processing' => 'createProcessing',
  'POST entity/processing/batch' => 'createProcessingBatch',
  'POST entity/processing/delete' => 'deleteProcessingBatch',
  'POST entity/processing/metadata/attributes' => 'createProcessingMetadataAttribute',
  'POST entity/processing/metadata/states' => 'createProcessingMetadataState',
  'POST entity/processing/metadata/states/batch' => 'createProcessingMetadataStatesBatch',
  'POST entity/processing/{id}/files' => 'addProcessingFiles',
  'POST entity/processing/{id}/materials' => 'createProcessingMaterials',
  'POST entity/processing/{id}/materials/delete' => 'deleteProcessingMaterialsBatch',
  'POST entity/processing/{id}/products' => 'createProcessingProducts',
  'POST entity/processing/{id}/products/delete' => 'deleteProcessingProductsBatch',
  'POST entity/processingorder' => 'createProcessingOrder',
  'POST entity/processingorder/batch' => 'createProcessingOrderBatch',
  'POST entity/processingorder/delete' => 'deleteProcessingOrderBatch',
  'POST entity/processingorder/metadata/attributes' => 'createProcessingOrderMetadataAttribute',
  'POST entity/processingorder/metadata/states' => 'createProcessingOrderMetadataState',
  'POST entity/processingorder/metadata/states/batch' => 'createProcessingOrderMetadataStatesBatch',
  'POST entity/processingorder/{id}/files' => 'addProcessingOrderFiles',
  'POST entity/processingorder/{id}/positions' => 'createProcessingOrderPosition',
  'POST entity/processingorder/{id}/positions/batch' => 'createProcessingOrderPositions',
  'POST entity/processingorder/{id}/positions/delete' => 'deleteProcessingOrderPositionsBatch',
  'POST entity/processingplan' => 'createProcessingPlan',
  'POST entity/processingplan/batch' => 'createProcessingPlanBatch',
  'POST entity/processingplan/delete' => 'deleteProcessingPlansBatch',
  'POST entity/processingplan/metadata/attributes' => 'createProcessingPlanMetadataAttribute',
  'POST entity/processingplan/{id}/materials' => 'createProcessingPlanMaterials',
  'POST entity/processingplan/{id}/materials/delete' => 'deleteProcessingPlanMaterialsBatch',
  'POST entity/processingplan/{id}/products' => 'createProcessingPlanProducts',
  'POST entity/processingplan/{id}/products/delete' => 'deleteProcessingPlanProductsBatch',
  'POST entity/processingplanfolder' => 'createProcessingPlanFolder',
  'POST entity/processingplanfolder/batch' => 'createProcessingPlanFoldersBatch',
  'POST entity/processingplanfolder/delete' => 'deleteProcessingPlanFoldersBatch',
  'POST entity/processingprocess' => 'createProcessingProcess',
  'POST entity/processingprocess/batch' => 'createProcessingProcessesBatch',
  'POST entity/processingprocess/delete' => 'deleteProcessingProcessesBatch',
  'POST entity/processingprocess/{id}/positions' => 'createProcessingProcessPosition',
  'POST entity/processingprocess/{id}/positions/batch' => 'createProcessingProcessPositions',
  'POST entity/processingprocess/{id}/positions/delete' => 'deleteProcessingProcessPositionsBatch',
  'POST entity/processingstage' => 'createProcessingStage',
  'POST entity/processingstage/batch' => 'createProcessingStagesBatch',
  'POST entity/processingstage/delete' => 'deleteProcessingStagesBatch',
  'POST entity/product' => 'createProduct',
  'POST entity/product/batch' => 'createProductsBatch',
  'POST entity/product/delete' => 'deleteProductsBatch',
  'POST entity/product/{id}/files' => 'addProductFiles',
  'POST entity/product/{id}/images' => 'addProductImages',
  'POST entity/product/{id}/images/delete' => 'deleteProductImages',
  'POST entity/product/{id}/storebalances' => 'createProductStoreBalance',
  'POST entity/product/{id}/storebalances/delete' => 'deleteProductStoreBalances',
  'POST entity/productfolder' => 'createProductFolder',
  'POST entity/productfolder/batch' => 'createProductFoldersBatch',
  'POST entity/productfolder/delete' => 'deleteProductFoldersBatch',
  'POST entity/productiontask/metadata/attributes' => 'createProductionTaskMetadataAttribute',
  'POST entity/project' => 'createProject',
  'POST entity/project/batch' => 'createProjectsBatch',
  'POST entity/project/delete' => 'deleteProjectsBatch',
  'POST entity/project/metadata/attributes' => 'createProjectMetadataAttribute',
  'POST entity/purchaseorder' => 'createPurchaseOrder',
  'POST entity/purchaseorder/batch' => 'createPurchaseOrderBatch',
  'POST entity/purchaseorder/delete' => 'deletePurchaseOrderBatch',
  'POST entity/purchaseorder/metadata/attributes' => 'createPurchaseOrderMetadataAttribute',
  'POST entity/purchaseorder/metadata/states' => 'createPurchaseOrderMetadataState',
  'POST entity/purchaseorder/metadata/states/batch' => 'createPurchaseOrderMetadataStatesBatch',
  'POST entity/purchaseorder/{id}/notes' => 'createPurchaseOrderNote',
  'POST entity/purchaseorder/{id}/positions' => 'createPurchaseOrderPosition',
  'POST entity/purchaseorder/{id}/positions/batch' => 'createPurchaseOrderPositions',
  'POST entity/purchaseorder/{id}/positions/delete' => 'deletePurchaseOrderPositionsBatch',
  'POST entity/purchasereturn' => 'createPurchaseReturn',
  'POST entity/purchasereturn/batch' => 'createPurchaseReturnBatch',
  'POST entity/purchasereturn/delete' => 'deletePurchaseReturnBatch',
  'POST entity/purchasereturn/metadata/attributes' => 'createPurchaseReturnMetadataAttribute',
  'POST entity/purchasereturn/metadata/states' => 'createPurchaseReturnMetadataState',
  'POST entity/purchasereturn/metadata/states/batch' => 'createPurchaseReturnMetadataStatesBatch',
  'POST entity/purchasereturn/{id}/files' => 'addPurchaseReturnFiles',
  'POST entity/purchasereturn/{id}/positions' => 'createPurchaseReturnPosition',
  'POST entity/purchasereturn/{id}/positions/batch' => 'createPurchaseReturnPositions',
  'POST entity/purchasereturn/{id}/positions/delete' => 'deletePurchaseReturnPositions',
  'POST entity/retaildemand' => 'createRetailDemand',
  'POST entity/retaildemand/batch' => 'createRetailDemandBatch',
  'POST entity/retaildemand/delete' => 'deleteRetailDemandBatch',
  'POST entity/retaildemand/metadata/attributes' => 'createRetailDemandMetadataAttribute',
  'POST entity/retaildemand/metadata/states' => 'createRetailDemandMetadataState',
  'POST entity/retaildemand/{id}/positions' => 'createRetailDemandPosition',
  'POST entity/retaildemand/{id}/positions/batch' => 'createRetailDemandPositions',
  'POST entity/retaildemand/{id}/positions/delete' => 'deleteRetailDemandPositionsBatch',
  'POST entity/retaildrawercashin' => 'createRetailDrawerCashIn',
  'POST entity/retaildrawercashin/batch' => 'createRetailDrawerCashInBatch',
  'POST entity/retaildrawercashin/delete' => 'deleteRetailDrawerCashInBatch',
  'POST entity/retaildrawercashin/metadata/attributes' => 'createRetailDrawerCashInMetadataAttribute',
  'POST entity/retaildrawercashin/metadata/states' => 'createRetailDrawerCashInMetadataState',
  'POST entity/retaildrawercashin/metadata/states/batch' => 'createRetailDrawerCashInMetadataStatesBatch',
  'POST entity/retaildrawercashin/{id}/files' => 'addRetailDrawerCashInFiles',
  'POST entity/retaildrawercashout' => 'createRetailDrawerCashOut',
  'POST entity/retaildrawercashout/batch' => 'createRetailDrawerCashOutBatch',
  'POST entity/retaildrawercashout/delete' => 'deleteRetailDrawerCashOutBatch',
  'POST entity/retaildrawercashout/metadata/attributes' => 'createRetailDrawerCashOutMetadataAttribute',
  'POST entity/retaildrawercashout/metadata/states' => 'createRetailDrawerCashOutMetadataState',
  'POST entity/retaildrawercashout/metadata/states/batch' => 'createRetailDrawerCashOutMetadataStatesBatch',
  'POST entity/retaildrawercashout/{id}/files' => 'addRetailDrawerCashOutFiles',
  'POST entity/retailsalesreturn' => 'createRetailSalesReturn',
  'POST entity/retailsalesreturn/batch' => 'createRetailSalesReturnsBatch',
  'POST entity/retailsalesreturn/metadata/attributes' => 'createRetailSalesReturnMetadataAttribute',
  'POST entity/retailsalesreturn/{id}/positions' => 'createRetailSalesReturnPosition',
  'POST entity/retailsalesreturn/{id}/positions/batch' => 'createRetailSalesReturnPositions',
  'POST entity/retailsalesreturn/{id}/positions/delete' => 'deleteRetailSalesReturnPositionsBatch',
  'POST entity/retailshift' => 'createRetailShift',
  'POST entity/retailshift/batch' => 'createRetailShiftBatch',
  'POST entity/retailshift/delete' => 'deleteRetailShiftBatch',
  'POST entity/retailshift/metadata/attributes' => 'createRetailShiftMetadataAttribute',
  'POST entity/retailstore' => 'createRetailStore',
  'POST entity/retailstore/batch' => 'createRetailStoresBatch',
  'POST entity/retailstore/delete' => 'deleteRetailStoresBatch',
  'POST entity/retailstore/{retailStoreId}/masterRetailStores' => 'addMasterRetailStore',
  'POST entity/saleschannel' => 'createSalesChannel',
  'POST entity/saleschannel/batch' => 'createSalesChannelsBatch',
  'POST entity/saleschannel/delete' => 'deleteSalesChannelsBatch',
  'POST entity/salesreturn' => 'createSalesReturn',
  'POST entity/salesreturn/batch' => 'createSalesReturnBatch',
  'POST entity/salesreturn/delete' => 'deleteSalesReturnBatch',
  'POST entity/salesreturn/metadata/attributes' => 'createSalesReturnMetadataAttribute',
  'POST entity/salesreturn/{id}/positions' => 'createSalesReturnPosition',
  'POST entity/salesreturn/{id}/positions/batch' => 'createSalesReturnPositions',
  'POST entity/salesreturn/{id}/positions/delete' => 'deleteSalesReturnPositionsBatch',
  'POST entity/service' => 'createService',
  'POST entity/service/batch' => 'createServicesBatch',
  'POST entity/service/delete' => 'deleteServicesBatch',
  'POST entity/service/{id}/files' => 'addServiceFiles',
  'POST entity/specialpricediscount' => 'createSpecialPriceDiscount',
  'POST entity/store' => 'createStore',
  'POST entity/store/batch' => 'createStoresBatch',
  'POST entity/store/delete' => 'deleteStoresBatch',
  'POST entity/store/metadata/attributes' => 'createStoreMetadataAttribute',
  'POST entity/store/{storeId}/slots' => 'createStoreSlots',
  'POST entity/store/{storeId}/slots/delete' => 'deleteStoreSlotsBatch',
  'POST entity/store/{storeId}/zones' => 'createStoreZones',
  'POST entity/store/{storeId}/zones/delete' => 'deleteStoreZonesBatch',
  'POST entity/supply' => 'createSupply',
  'POST entity/supply/batch' => 'createSupplyBatch',
  'POST entity/supply/delete' => 'deleteSupplyBatch',
  'POST entity/supply/metadata/attributes' => 'createSupplyMetadataAttribute',
  'POST entity/supply/metadata/states' => 'createSupplyMetadataState',
  'POST entity/supply/metadata/states/batch' => 'createSupplyMetadataStatesBatch',
  'POST entity/supply/{id}/files' => 'addSupplyFiles',
  'POST entity/supply/{id}/positions' => 'createSupplyPosition',
  'POST entity/supply/{id}/positions/batch' => 'createSupplyPositions',
  'POST entity/supply/{id}/positions/delete' => 'deleteSupplyPositions',
  'POST entity/task' => 'createTask',
  'POST entity/task/batch' => 'createTasksBatch',
  'POST entity/task/delete' => 'deleteTasksBatch',
  'POST entity/task/metadata/states' => 'createTaskMetadataStates',
  'POST entity/task/metadata/states/batch' => 'createTaskMetadataStatesBatch',
  'POST entity/task/{id}/notes' => 'createTaskNote',
  'POST entity/task/{id}/notes/batch' => 'createTaskNotesBatch',
  'POST entity/task/{id}/notes/delete' => 'deleteTaskNotesBatch',
  'POST entity/taxrate' => 'createTaxRate',
  'POST entity/taxrate/batch' => 'createTaxRatesBatch',
  'POST entity/taxrate/delete' => 'deleteTaxRatesBatch',
  'POST entity/uom' => 'createUom',
  'POST entity/uom/batch' => 'createUomsBatch',
  'POST entity/uom/delete' => 'deleteUomsBatch',
  'POST entity/variant' => 'createVariant',
  'POST entity/variant/batch' => 'createVariantsBatch',
  'POST entity/variant/delete' => 'deleteVariantsBatch',
  'POST entity/variant/metadata/characteristics' => 'createVariantCharacteristic',
  'POST entity/webhook' => 'createWebhook',
  'POST entity/webhook/batch' => 'createOrUpdateWebhooksBatch',
  'POST entity/webhook/delete' => 'deleteWebhooksBatch',
  'POST entity/webhookstock' => 'createWebhookStock',
  'POST entity/webhookstock/batch' => 'createOrUpdateWebhookStocksBatch',
  'POST entity/webhookstock/delete' => 'deleteWebhookStocksBatch',
  'POST entity/{type}/{id}/export' => 'printLabels',
  'PUT context/companysettings' => 'updateCompanySettings',
  'PUT context/usersettings' => 'updateUserSettings',
  'PUT entity/accumulationdiscount/{id}' => 'updateAccumulationDiscount',
  'PUT entity/assortment/settings' => 'updateAssortmentSettings',
  'PUT entity/bonusprogram/{id}' => 'updateBonusProgram',
  'PUT entity/bonustransaction/{id}' => 'updateBonusTransaction',
  'PUT entity/bundle/{id}' => 'updateBundle',
  'PUT entity/bundle/{id}/components/{componentId}' => 'updateBundleComponent',
  'PUT entity/cashin/metadata/attributes/{id}' => 'updateCashInMetadataAttributeById',
  'PUT entity/cashin/metadata/states/{id}' => 'updateCashInMetadataStateById',
  'PUT entity/cashin/new' => 'getCashInTemplate',
  'PUT entity/cashin/{id}' => 'updateCashIn',
  'PUT entity/cashout/metadata/attributes/{id}' => 'updateCashOutMetadataAttributeById',
  'PUT entity/cashout/metadata/states/{id}' => 'updateCashOutMetadataStateById',
  'PUT entity/cashout/new' => 'getCashOutTemplate',
  'PUT entity/cashout/{id}' => 'updateCashOut',
  'PUT entity/commissionreportin/metadata/attributes/{id}' => 'updateCommissionReportInMetadataAttributeById',
  'PUT entity/commissionreportin/metadata/states/{id}' => 'updateCommissionReportInMetadataStateById',
  'PUT entity/commissionreportin/{id}' => 'updateCommissionReportIn',
  'PUT entity/commissionreportin/{id}/positions/{positionId}' => 'updateCommissionReportInPosition',
  'PUT entity/commissionreportin/{id}/returntocommissionerpositions/{positionId}' => 'updateCommissionReportInReturnedPosition',
  'PUT entity/commissionreportout/metadata/attributes/{id}' => 'updateCommissionReportOutMetadataAttributeById',
  'PUT entity/commissionreportout/metadata/states/{id}' => 'updateCommissionReportOutMetadataStateById',
  'PUT entity/commissionreportout/{id}' => 'updateCommissionReportOut',
  'PUT entity/commissionreportout/{id}/positions/{positionId}' => 'updateCommissionReportOutPosition',
  'PUT entity/consignment/metadata/attributes/{id}' => 'updateConsignmentMetadataAttribute',
  'PUT entity/consignment/{id}' => 'updateConsignment',
  'PUT entity/contract/metadata/attributes/{id}' => 'updateContractMetadataAttribute',
  'PUT entity/contract/metadata/states/{id}' => 'updateContractMetadataStateById',
  'PUT entity/contract/{id}' => 'updateContract',
  'PUT entity/counterparty/{id}' => 'updateCounterparty',
  'PUT entity/counterparty/{id}/accounts/{accountId}' => 'updateCounterpartyAccount',
  'PUT entity/counterparty/{id}/contactpersons/{contactPersonId}' => 'updateCounterpartyContactPerson',
  'PUT entity/counterparty/{id}/notes/{noteId}' => 'updateCounterpartyNote',
  'PUT entity/country/{id}' => 'updateCountry',
  'PUT entity/currency/{id}' => 'updateCurrency',
  'PUT entity/customentity/{id}' => 'updateCustomEntity',
  'PUT entity/customentity/{metadataId}/{id}' => 'updateCustomEntityElement',
  'PUT entity/customerorder/metadata/attributes/{id}' => 'updateCustomerOrderMetadataAttributeById',
  'PUT entity/customerorder/metadata/states/{id}' => 'updateCustomerOrderMetadataStateById',
  'PUT entity/customerorder/new' => 'getCustomerOrderTemplate',
  'PUT entity/customerorder/{id}' => 'updateCustomerOrder',
  'PUT entity/customerorder/{id}/notes/{noteId}' => 'updateCustomerOrderNote',
  'PUT entity/customerorder/{id}/positions/{positionId}' => 'updateCustomerOrderPosition',
  'PUT entity/demand/metadata/attributes/{id}' => 'updateDemandMetadataAttributeById',
  'PUT entity/demand/metadata/states/{id}' => 'updateDemandMetadataStateById',
  'PUT entity/demand/new' => 'getDemandTemplate',
  'PUT entity/demand/{id}' => 'updateDemand',
  'PUT entity/demand/{id}/positions/{positionId}' => 'updateDemandPosition',
  'PUT entity/discount/{id}' => 'updateDiscountRoundingById',
  'PUT entity/emissionorder/metadata/states/{id}' => 'updateEmissionOrderMetadataStateById',
  'PUT entity/emissionorder/{id}' => 'updateEmissionOrder',
  'PUT entity/emissionorder/{id}/positions/{positionId}' => 'updateEmissionOrderPosition',
  'PUT entity/employee/{id}' => 'updateEmployee',
  'PUT entity/employee/{id}/access/activate' => 'activateEmployee',
  'PUT entity/employee/{id}/access/deactivate' => 'deactivateEmployee',
  'PUT entity/employee/{id}/access/resetpassword' => 'resetEmployeePassword',
  'PUT entity/employee/{id}/security' => 'updateEmployeeSecurity',
  'PUT entity/enter/metadata/attributes/{id}' => 'updateEnterMetadataAttributeById',
  'PUT entity/enter/metadata/states/{id}' => 'updateEnterMetadataStateById',
  'PUT entity/enter/new' => 'getEnterTemplate',
  'PUT entity/enter/{id}' => 'updateEnter',
  'PUT entity/enter/{id}/positions/{positionId}' => 'updateEnterPosition',
  'PUT entity/expenseitem/{id}' => 'updateExpenseItem',
  'PUT entity/facturein/metadata/attributes/{id}' => 'updateFactureInMetadataAttributeById',
  'PUT entity/facturein/metadata/states/{id}' => 'updateFactureInMetadataStateById',
  'PUT entity/facturein/new' => 'getFactureInTemplate',
  'PUT entity/facturein/{id}' => 'updateFactureIn',
  'PUT entity/factureout/metadata/attributes/{id}' => 'updateFactureOutMetadataAttributeById',
  'PUT entity/factureout/metadata/states/{id}' => 'updateFactureOutMetadataStateById',
  'PUT entity/factureout/new' => 'getFactureOutTemplate',
  'PUT entity/factureout/{id}' => 'updateFactureOut',
  'PUT entity/group/{id}' => 'updateGroup',
  'PUT entity/internalorder/metadata/attributes/{id}' => 'updateInternalOrderMetadataAttributeById',
  'PUT entity/internalorder/metadata/states/{id}' => 'updateInternalOrderMetadataStateById',
  'PUT entity/internalorder/new' => 'getInternalOrderTemplate',
  'PUT entity/internalorder/{id}' => 'updateInternalOrder',
  'PUT entity/internalorder/{id}/positions/{positionId}' => 'updateInternalOrderPosition',
  'PUT entity/inventory/metadata/attributes/{id}' => 'updateInventoryMetadataAttributeById',
  'PUT entity/inventory/metadata/states/{id}' => 'updateInventoryMetadataStateById',
  'PUT entity/inventory/new' => 'getInventoryTemplate',
  'PUT entity/inventory/{id}' => 'updateInventory',
  'PUT entity/inventory/{id}/positions/{positionId}' => 'updateInventoryPosition',
  'PUT entity/invoicein/metadata/attributes/{id}' => 'updateInvoiceInMetadataAttributeById',
  'PUT entity/invoicein/metadata/states/{id}' => 'updateInvoiceInMetadataStateById',
  'PUT entity/invoicein/new' => 'getInvoiceInTemplate',
  'PUT entity/invoicein/{id}' => 'updateInvoiceIn',
  'PUT entity/invoicein/{id}/positions/{positionId}' => 'updateInvoiceInPosition',
  'PUT entity/invoiceout/metadata/attributes/{id}' => 'updateInvoiceOutMetadataAttributeById',
  'PUT entity/invoiceout/metadata/states/{id}' => 'updateInvoiceOutMetadataStateById',
  'PUT entity/invoiceout/new' => 'getInvoiceOutTemplate',
  'PUT entity/invoiceout/{id}' => 'updateInvoiceOut',
  'PUT entity/invoiceout/{id}/positions/{positionId}' => 'updateInvoiceOutPosition',
  'PUT entity/loss/metadata/attributes/{id}' => 'updateLossMetadataAttributeById',
  'PUT entity/loss/metadata/states/{id}' => 'updateLossMetadataStateById',
  'PUT entity/loss/new' => 'getLossTemplate',
  'PUT entity/loss/{id}' => 'updateLoss',
  'PUT entity/loss/{id}/positions/{positionId}' => 'updateLossPosition',
  'PUT entity/move/metadata/attributes/{id}' => 'updateMoveMetadataAttributeById',
  'PUT entity/move/metadata/states/{id}' => 'updateMoveMetadataStateById',
  'PUT entity/move/new' => 'getMoveTemplate',
  'PUT entity/move/{id}' => 'updateMove',
  'PUT entity/move/{id}/positions/{positionId}' => 'updateMovePosition',
  'PUT entity/organization/metadata/attributes/{id}' => 'updateOrganizationMetadataAttributeById',
  'PUT entity/organization/{id}' => 'updateOrganization',
  'PUT entity/organization/{id}/accounts/{accountId}' => 'updateOrganizationAccount',
  'PUT entity/paymentin/metadata/attributes/{id}' => 'updatePaymentInMetadataAttributeById',
  'PUT entity/paymentin/metadata/states/{id}' => 'updatePaymentInMetadataStateById',
  'PUT entity/paymentin/new' => 'getPaymentInTemplate',
  'PUT entity/paymentin/{id}' => 'updatePaymentIn',
  'PUT entity/paymentout/metadata/attributes/{id}' => 'updatePaymentOutMetadataAttributeById',
  'PUT entity/paymentout/metadata/states/{id}' => 'updatePaymentOutMetadataStateById',
  'PUT entity/paymentout/new' => 'getPaymentOutTemplate',
  'PUT entity/paymentout/{id}' => 'updatePaymentOut',
  'PUT entity/personaldiscount/{id}' => 'updatePersonalDiscount',
  'PUT entity/prepaymentreturn/metadata/attributes/{id}' => 'updatePrepaymentReturnMetadataAttributeById',
  'PUT entity/prepaymentreturn/metadata/states/{id}' => 'updatePrepaymentReturnMetadataStateById',
  'PUT entity/processing/metadata/attributes/{id}' => 'updateProcessingMetadataAttributeById',
  'PUT entity/processing/metadata/states/{id}' => 'updateProcessingMetadataStateById',
  'PUT entity/processing/new' => 'getProcessingTemplate',
  'PUT entity/processing/{id}' => 'updateProcessing',
  'PUT entity/processing/{id}/materials/{positionId}' => 'updateProcessingMaterial',
  'PUT entity/processing/{id}/products/{positionId}' => 'updateProcessingProduct',
  'PUT entity/processingorder/metadata/attributes/{id}' => 'updateProcessingOrderMetadataAttributeById',
  'PUT entity/processingorder/metadata/states/{id}' => 'updateProcessingOrderMetadataStateById',
  'PUT entity/processingorder/new' => 'getProcessingOrderTemplate',
  'PUT entity/processingorder/{id}' => 'updateProcessingOrder',
  'PUT entity/processingorder/{id}/positions/{positionId}' => 'updateProcessingOrderPosition',
  'PUT entity/processingplan/metadata/attributes/{id}' => 'updateProcessingPlanMetadataAttributeById',
  'PUT entity/processingplan/{id}' => 'updateProcessingPlan',
  'PUT entity/processingplan/{id}/materials/{positionId}' => 'updateProcessingPlanMaterial',
  'PUT entity/processingplan/{id}/products/{positionId}' => 'updateProcessingPlanProduct',
  'PUT entity/processingplan/{id}/stages/{positionId}' => 'updateProcessingPlanStage',
  'PUT entity/processingplanfolder/{id}' => 'updateProcessingPlanFolder',
  'PUT entity/processingprocess/{id}' => 'updateProcessingProcess',
  'PUT entity/processingprocess/{id}/positions/{positionId}' => 'updateProcessingProcessPosition',
  'PUT entity/processingstage/{id}' => 'updateProcessingStage',
  'PUT entity/product/{id}' => 'updateProduct',
  'PUT entity/product/{id}/storebalances/{storeBalanceId}' => 'updateProductStoreBalance',
  'PUT entity/productfolder/{id}' => 'updateProductFolder',
  'PUT entity/project/metadata/attributes/{id}' => 'updateProjectMetadataAttribute',
  'PUT entity/project/{id}' => 'updateProject',
  'PUT entity/purchaseorder/metadata/attributes/{id}' => 'updatePurchaseOrderMetadataAttributeById',
  'PUT entity/purchaseorder/metadata/states/{id}' => 'updatePurchaseOrderMetadataStateById',
  'PUT entity/purchaseorder/new' => 'getPurchaseOrderTemplate',
  'PUT entity/purchaseorder/{id}' => 'updatePurchaseOrder',
  'PUT entity/purchaseorder/{id}/notes/{noteId}' => 'updatePurchaseOrderNote',
  'PUT entity/purchaseorder/{id}/positions/{positionId}' => 'updatePurchaseOrderPosition',
  'PUT entity/purchasereturn/metadata/attributes/{id}' => 'updatePurchaseReturnMetadataAttributeById',
  'PUT entity/purchasereturn/metadata/states/{id}' => 'updatePurchaseReturnMetadataStateById',
  'PUT entity/purchasereturn/new' => 'getPurchaseReturnTemplate',
  'PUT entity/purchasereturn/{id}' => 'updatePurchaseReturn',
  'PUT entity/purchasereturn/{id}/positions/{positionId}' => 'updatePurchaseReturnPosition',
  'PUT entity/retaildemand/metadata/attributes/{id}' => 'updateRetailDemandMetadataAttributeById',
  'PUT entity/retaildemand/metadata/states/{id}' => 'updateRetailDemandMetadataStateById',
  'PUT entity/retaildemand/new' => 'getRetailDemandTemplate',
  'PUT entity/retaildemand/{id}' => 'updateRetailDemand',
  'PUT entity/retaildemand/{id}/positions/{positionId}' => 'updateRetailDemandPosition',
  'PUT entity/retaildrawercashin/metadata/attributes/{id}' => 'updateRetailDrawerCashInMetadataAttributeById',
  'PUT entity/retaildrawercashin/metadata/states/{id}' => 'updateRetailDrawerCashInMetadataStateById',
  'PUT entity/retaildrawercashin/new' => 'getRetailDrawerCashInTemplate',
  'PUT entity/retaildrawercashin/{id}' => 'updateRetailDrawerCashIn',
  'PUT entity/retaildrawercashout/metadata/attributes/{id}' => 'updateRetailDrawerCashOutMetadataAttributeById',
  'PUT entity/retaildrawercashout/metadata/states/{id}' => 'updateRetailDrawerCashOutMetadataStateById',
  'PUT entity/retaildrawercashout/new' => 'getRetailDrawerCashOutTemplate',
  'PUT entity/retaildrawercashout/{id}' => 'updateRetailDrawerCashOut',
  'PUT entity/retailsalesreturn/metadata/attributes/{id}' => 'updateRetailSalesReturnMetadataAttributeById',
  'PUT entity/retailsalesreturn/metadata/states/{id}' => 'updateRetailSalesReturnMetadataStateById',
  'PUT entity/retailsalesreturn/new' => 'getRetailSalesReturnTemplate',
  'PUT entity/retailsalesreturn/{id}' => 'updateRetailSalesReturn',
  'PUT entity/retailsalesreturn/{id}/positions/{positionId}' => 'updateRetailSalesReturnPosition',
  'PUT entity/retailshift/metadata/attributes/{id}' => 'updateRetailShiftMetadataAttributeById',
  'PUT entity/retailshift/{id}' => 'updateRetailShift',
  'PUT entity/retailstore/{id}' => 'updateRetailStore',
  'PUT entity/saleschannel/{id}' => 'updateSalesChannel',
  'PUT entity/salesreturn/metadata/attributes/{id}' => 'updateSalesReturnMetadataAttributeById',
  'PUT entity/salesreturn/metadata/states/{id}' => 'updateSalesReturnMetadataStateById',
  'PUT entity/salesreturn/new' => 'getSalesReturnTemplate',
  'PUT entity/salesreturn/{id}' => 'updateSalesReturn',
  'PUT entity/salesreturn/{id}/positions/{positionId}' => 'updateSalesReturnPosition',
  'PUT entity/service/{id}' => 'updateService',
  'PUT entity/specialpricediscount/{id}' => 'updateSpecialPriceDiscount',
  'PUT entity/store/{id}' => 'updateStore',
  'PUT entity/store/{storeId}/slots/{id}' => 'updateStoreSlot',
  'PUT entity/store/{storeId}/zones/{id}' => 'updateStoreZone',
  'PUT entity/supply/metadata/attributes/{id}' => 'updateSupplyMetadataAttributeById',
  'PUT entity/supply/metadata/states/{id}' => 'updateSupplyMetadataStateById',
  'PUT entity/supply/new' => 'getSupplyTemplate',
  'PUT entity/supply/{id}' => 'updateSupply',
  'PUT entity/supply/{id}/positions/{positionId}' => 'updateSupplyPosition',
  'PUT entity/task/metadata/states/{id}' => 'updateTaskMetadataStateById',
  'PUT entity/task/{id}' => 'updateTask',
  'PUT entity/task/{id}/notes/{noteId}' => 'updateTaskNote',
  'PUT entity/taxrate/{id}' => 'updateTaxRate',
  'PUT entity/uom/{id}' => 'updateUom',
  'PUT entity/variant/{id}' => 'updateVariant',
  'PUT entity/webhook/{id}' => 'updateWebhook',
  'PUT entity/webhookstock/{id}' => 'updateWebhookStock',
  'PUT notification/settings' => 'updateNotificationSettings',
  'PUT rpc/inventory/{id}/recalcCalculatedQuantity' => 'recalculateInventoryCalculatedQuantity',
);
    }
}