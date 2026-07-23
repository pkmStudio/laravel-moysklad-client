<?php

declare(strict_types=1);

/**
 * Route manifest Remap 1.2, построенный из локальной OpenAPI-спецификации.
 *
 * Пересборка: php bin/build-remap-route-manifest.php [path-to-api-remap-1.2-openapi-specification]
 */
return array (
  'activateEmployee' => 
  array (
    'operationId' => 'activateEmployee',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Meta',
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/employee/{id}/access/activate',
    'group' => 'dictionaries/employees',
    'file' => 'paths/dictionaries/employees/employee-access-activate.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'addCommissionReportOutFiles' => 
  array (
    'operationId' => 'addCommissionReportOutFiles',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'FileUpload',
    'response_schema' => 'File',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportout/{id}/files',
    'group' => 'documents/commissionreportouts',
    'file' => 'paths/documents/commissionreportouts/commissionreportout-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'addCounterpartyFiles' => 
  array (
    'operationId' => 'addCounterpartyFiles',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'FileUpload',
    'response_schema' => 'File',
    'response_mode' => 'json',
    'path' => '/entity/counterparty/{id}/files',
    'group' => 'dictionaries/counterparties',
    'file' => 'paths/dictionaries/counterparties/counterparty-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'addEnterFiles' => 
  array (
    'operationId' => 'addEnterFiles',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'FileUpload',
    'response_schema' => 'File',
    'response_mode' => 'json',
    'path' => '/entity/enter/{id}/files',
    'group' => 'documents/enters',
    'file' => 'paths/documents/enters/enter-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'addInventoryFiles' => 
  array (
    'operationId' => 'addInventoryFiles',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'FileUpload',
    'response_schema' => 'File',
    'response_mode' => 'json',
    'path' => '/entity/inventory/{id}/files',
    'group' => 'documents/inventories',
    'file' => 'paths/documents/inventories/inventory-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'addInvoiceInFiles' => 
  array (
    'operationId' => 'addInvoiceInFiles',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'FileUpload',
    'response_schema' => 'File',
    'response_mode' => 'json',
    'path' => '/entity/invoicein/{id}/files',
    'group' => 'documents/invoiceins',
    'file' => 'paths/documents/invoiceins/invoicein-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'addInvoiceOutFiles' => 
  array (
    'operationId' => 'addInvoiceOutFiles',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'FileUpload',
    'response_schema' => 'File',
    'response_mode' => 'json',
    'path' => '/entity/invoiceout/{id}/files',
    'group' => 'documents/invoiceouts',
    'file' => 'paths/documents/invoiceouts/invoiceout-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'addMasterRetailStore' => 
  array (
    'operationId' => 'addMasterRetailStore',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'RetailStore',
    'response_schema' => 'RetailStore',
    'response_mode' => 'json',
    'path' => '/entity/retailstore/{retailStoreId}/masterRetailStores',
    'group' => 'dictionaries/retailstores',
    'file' => 'paths/dictionaries/retailstores/retailstore-master.yaml',
    'path_params' => 
    array (
      0 => 'retailStoreId',
    ),
  ),
  'addMoveFiles' => 
  array (
    'operationId' => 'addMoveFiles',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'FileUpload',
    'response_schema' => 'File',
    'response_mode' => 'json',
    'path' => '/entity/move/{id}/files',
    'group' => 'documents/moves',
    'file' => 'paths/documents/moves/move-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'addPaymentInFiles' => 
  array (
    'operationId' => 'addPaymentInFiles',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'FileUpload',
    'response_schema' => 'File',
    'response_mode' => 'json',
    'path' => '/entity/paymentin/{id}/files',
    'group' => 'documents/paymentins',
    'file' => 'paths/documents/paymentins/paymentin-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'addPaymentOutFiles' => 
  array (
    'operationId' => 'addPaymentOutFiles',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'FileUpload',
    'response_schema' => 'File',
    'response_mode' => 'json',
    'path' => '/entity/paymentout/{id}/files',
    'group' => 'documents/paymentouts',
    'file' => 'paths/documents/paymentouts/paymentout-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'addProcessingFiles' => 
  array (
    'operationId' => 'addProcessingFiles',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'FileUpload',
    'response_schema' => 'File',
    'response_mode' => 'json',
    'path' => '/entity/processing/{id}/files',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'addProcessingOrderFiles' => 
  array (
    'operationId' => 'addProcessingOrderFiles',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'FileUpload',
    'response_schema' => 'File',
    'response_mode' => 'json',
    'path' => '/entity/processingorder/{id}/files',
    'group' => 'documents/processingorders',
    'file' => 'paths/documents/processingorders/processingorder-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'addProductFiles' => 
  array (
    'operationId' => 'addProductFiles',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'FileUpload',
    'response_schema' => 'File',
    'response_mode' => 'json',
    'path' => '/entity/product/{id}/files',
    'group' => 'dictionaries/products',
    'file' => 'paths/dictionaries/products/product-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'addProductImages' => 
  array (
    'operationId' => 'addProductImages',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'FileUpload',
    'response_schema' => 'Image',
    'response_mode' => 'json',
    'path' => '/entity/product/{id}/images',
    'group' => 'dictionaries/products',
    'file' => 'paths/dictionaries/products/product-images.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'addPurchaseReturnFiles' => 
  array (
    'operationId' => 'addPurchaseReturnFiles',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'FileUpload',
    'response_schema' => 'File',
    'response_mode' => 'json',
    'path' => '/entity/purchasereturn/{id}/files',
    'group' => 'documents/purchasereturns',
    'file' => 'paths/documents/purchasereturns/purchasereturn-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'addRetailDrawerCashInFiles' => 
  array (
    'operationId' => 'addRetailDrawerCashInFiles',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'FileUpload',
    'response_schema' => 'File',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashin/{id}/files',
    'group' => 'documents/retaildrawercashins',
    'file' => 'paths/documents/retaildrawercashins/retaildrawercashin-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'addRetailDrawerCashOutFiles' => 
  array (
    'operationId' => 'addRetailDrawerCashOutFiles',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'FileUpload',
    'response_schema' => 'File',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashout/{id}/files',
    'group' => 'documents/retaildrawercashouts',
    'file' => 'paths/documents/retaildrawercashouts/retaildrawercashout-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'addServiceFiles' => 
  array (
    'operationId' => 'addServiceFiles',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'FileUpload',
    'response_schema' => 'File',
    'response_mode' => 'json',
    'path' => '/entity/service/{id}/files',
    'group' => 'dictionaries/services',
    'file' => 'paths/dictionaries/services/service-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'addSupplyFiles' => 
  array (
    'operationId' => 'addSupplyFiles',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'FileUpload',
    'response_schema' => 'File',
    'response_mode' => 'json',
    'path' => '/entity/supply/{id}/files',
    'group' => 'documents/supplies',
    'file' => 'paths/documents/supplies/supply-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createAccumulationDiscount' => 
  array (
    'operationId' => 'createAccumulationDiscount',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AccumulationDiscount',
    'response_schema' => 'AccumulationDiscount',
    'response_mode' => 'json',
    'path' => '/entity/accumulationdiscount',
    'group' => 'dictionaries/discounts',
    'file' => 'paths/dictionaries/discounts/accumulationdiscounts.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createBonusProgram' => 
  array (
    'operationId' => 'createBonusProgram',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'BonusProgram',
    'response_schema' => 'BonusProgram',
    'response_mode' => 'json',
    'path' => '/entity/bonusprogram',
    'group' => 'dictionaries/bonusprograms',
    'file' => 'paths/dictionaries/bonusprograms/bonusprograms.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createBonusTransaction' => 
  array (
    'operationId' => 'createBonusTransaction',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'BonusTransaction',
    'response_schema' => 'BonusTransaction',
    'response_mode' => 'json',
    'path' => '/entity/bonustransaction',
    'group' => 'dictionaries/bonustransactions',
    'file' => 'paths/dictionaries/bonustransactions/bonustransactions.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createBundle' => 
  array (
    'operationId' => 'createBundle',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Bundle',
    'response_schema' => 'Bundle',
    'response_mode' => 'json',
    'path' => '/entity/bundle',
    'group' => 'dictionaries/bundles',
    'file' => 'paths/dictionaries/bundles/bundles.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createBundleComponents' => 
  array (
    'operationId' => 'createBundleComponents',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'BundleComponent',
    'response_schema' => 'BundleComponent',
    'response_mode' => 'json',
    'path' => '/entity/bundle/{id}/components',
    'group' => 'dictionaries/bundles',
    'file' => 'paths/dictionaries/bundles/bundle-components.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createBundlesBatch' => 
  array (
    'operationId' => 'createBundlesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Bundle',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/bundle/batch',
    'group' => 'dictionaries/bundles',
    'file' => 'paths/dictionaries/bundles/bundles-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCashIn' => 
  array (
    'operationId' => 'createCashIn',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'CashIn',
    'response_schema' => 'CashIn',
    'response_mode' => 'json',
    'path' => '/entity/cashin',
    'group' => 'documents/cashins',
    'file' => 'paths/documents/cashins/cashins.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCashInBatch' => 
  array (
    'operationId' => 'createCashInBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'CashIn',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/cashin/batch',
    'group' => 'documents/cashins',
    'file' => 'paths/documents/cashins/cashins-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCashInMetadataAttribute' => 
  array (
    'operationId' => 'createCashInMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/cashin/metadata/attributes',
    'group' => 'documents/cashins',
    'file' => 'paths/documents/cashins/cashin-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCashInMetadataState' => 
  array (
    'operationId' => 'createCashInMetadataState',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/cashin/metadata/states',
    'group' => 'documents/cashins',
    'file' => 'paths/documents/cashins/cashin-metadata-states.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCashInMetadataStatesBatch' => 
  array (
    'operationId' => 'createCashInMetadataStatesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'StateRowResult',
    'response_mode' => 'json',
    'path' => '/entity/cashin/metadata/states/batch',
    'group' => 'documents/cashins',
    'file' => 'paths/documents/cashins/cashin-metadata-states-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCashOut' => 
  array (
    'operationId' => 'createCashOut',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'CashOut',
    'response_schema' => 'CashOut',
    'response_mode' => 'json',
    'path' => '/entity/cashout',
    'group' => 'documents/cashouts',
    'file' => 'paths/documents/cashouts/cashouts.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCashOutBatch' => 
  array (
    'operationId' => 'createCashOutBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'CashOut',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/cashout/batch',
    'group' => 'documents/cashouts',
    'file' => 'paths/documents/cashouts/cashouts-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCashOutMetadataAttribute' => 
  array (
    'operationId' => 'createCashOutMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/cashout/metadata/attributes',
    'group' => 'documents/cashouts',
    'file' => 'paths/documents/cashouts/cashout-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCashOutMetadataState' => 
  array (
    'operationId' => 'createCashOutMetadataState',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/cashout/metadata/states',
    'group' => 'documents/cashouts',
    'file' => 'paths/documents/cashouts/cashout-metadata-states.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCashOutMetadataStatesBatch' => 
  array (
    'operationId' => 'createCashOutMetadataStatesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'StateRowResult',
    'response_mode' => 'json',
    'path' => '/entity/cashout/metadata/states/batch',
    'group' => 'documents/cashouts',
    'file' => 'paths/documents/cashouts/cashout-metadata-states-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCommissionReportIn' => 
  array (
    'operationId' => 'createCommissionReportIn',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'CommissionReportIn',
    'response_schema' => 'CommissionReportIn',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportin',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportins.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCommissionReportInBatch' => 
  array (
    'operationId' => 'createCommissionReportInBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'CommissionReportIn',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportin/batch',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportins-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCommissionReportInMetadataAttribute' => 
  array (
    'operationId' => 'createCommissionReportInMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportin/metadata/attributes',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportin-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCommissionReportInMetadataState' => 
  array (
    'operationId' => 'createCommissionReportInMetadataState',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportin/metadata/states',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportin-metadata-states.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCommissionReportInMetadataStatesBatch' => 
  array (
    'operationId' => 'createCommissionReportInMetadataStatesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'StateRowResult',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportin/metadata/states/batch',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportin-metadata-states-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCommissionReportInPosition' => 
  array (
    'operationId' => 'createCommissionReportInPosition',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'CommissionReportInPosition',
    'response_schema' => 'CommissionReportInPosition',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportin/{id}/positions',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportin-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createCommissionReportInPositions' => 
  array (
    'operationId' => 'createCommissionReportInPositions',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'CommissionReportInPosition',
    'response_schema' => 'CommissionReportInPosition',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportin/{id}/positions/batch',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportin-positions-batch.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createCommissionReportInReturnedPositions' => 
  array (
    'operationId' => 'createCommissionReportInReturnedPositions',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'CommissionReportInReturnedPosition',
    'response_schema' => 'CommissionReportInReturnedPosition',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportin/{id}/returntocommissionerpositions',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportin-returntocommissionerpositions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createCommissionReportOut' => 
  array (
    'operationId' => 'createCommissionReportOut',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'CommissionReportOut',
    'response_schema' => 'CommissionReportOut',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportout',
    'group' => 'documents/commissionreportouts',
    'file' => 'paths/documents/commissionreportouts/commissionreportouts.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCommissionReportOutBatch' => 
  array (
    'operationId' => 'createCommissionReportOutBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'CommissionReportOut',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportout/batch',
    'group' => 'documents/commissionreportouts',
    'file' => 'paths/documents/commissionreportouts/commissionreportouts-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCommissionReportOutMetadataAttribute' => 
  array (
    'operationId' => 'createCommissionReportOutMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportout/metadata/attributes',
    'group' => 'documents/commissionreportouts',
    'file' => 'paths/documents/commissionreportouts/commissionreportout-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCommissionReportOutMetadataState' => 
  array (
    'operationId' => 'createCommissionReportOutMetadataState',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportout/metadata/states',
    'group' => 'documents/commissionreportouts',
    'file' => 'paths/documents/commissionreportouts/commissionreportout-metadata-states.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCommissionReportOutMetadataStatesBatch' => 
  array (
    'operationId' => 'createCommissionReportOutMetadataStatesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'StateRowResult',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportout/metadata/states/batch',
    'group' => 'documents/commissionreportouts',
    'file' => 'paths/documents/commissionreportouts/commissionreportout-metadata-states-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCommissionReportOutPosition' => 
  array (
    'operationId' => 'createCommissionReportOutPosition',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'CommissionReportOutPosition',
    'response_schema' => 'CommissionReportOutPosition',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportout/{id}/positions',
    'group' => 'documents/commissionreportouts',
    'file' => 'paths/documents/commissionreportouts/commissionreportout-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createCommissionReportOutPositions' => 
  array (
    'operationId' => 'createCommissionReportOutPositions',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'CommissionReportOutPosition',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportout/{id}/positions/batch',
    'group' => 'documents/commissionreportouts',
    'file' => 'paths/documents/commissionreportouts/commissionreportout-positions-batch.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createConsignment' => 
  array (
    'operationId' => 'createConsignment',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Consignment',
    'response_schema' => 'Consignment',
    'response_mode' => 'json',
    'path' => '/entity/consignment',
    'group' => 'dictionaries/consignments',
    'file' => 'paths/dictionaries/consignments/consignments.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createConsignmentMetadataAttribute' => 
  array (
    'operationId' => 'createConsignmentMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/consignment/metadata/attributes',
    'group' => 'dictionaries/consignments',
    'file' => 'paths/dictionaries/consignments/consignment-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createConsignmentsBatch' => 
  array (
    'operationId' => 'createConsignmentsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Consignment',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/consignment/batch',
    'group' => 'dictionaries/consignments',
    'file' => 'paths/dictionaries/consignments/consignments-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createContract' => 
  array (
    'operationId' => 'createContract',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Contract',
    'response_schema' => 'Contract',
    'response_mode' => 'json',
    'path' => '/entity/contract',
    'group' => 'dictionaries/contracts',
    'file' => 'paths/dictionaries/contracts/contracts.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createContractMetadataAttribute' => 
  array (
    'operationId' => 'createContractMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/contract/metadata/attributes',
    'group' => 'dictionaries/contracts',
    'file' => 'paths/dictionaries/contracts/contract-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createContractsBatch' => 
  array (
    'operationId' => 'createContractsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Contract',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/contract/batch',
    'group' => 'dictionaries/contracts',
    'file' => 'paths/dictionaries/contracts/contracts-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCounterpartiesBatch' => 
  array (
    'operationId' => 'createCounterpartiesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Counterparty',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/counterparty/batch',
    'group' => 'dictionaries/counterparties',
    'file' => 'paths/dictionaries/counterparties/counterparties-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCounterparty' => 
  array (
    'operationId' => 'createCounterparty',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Counterparty',
    'response_schema' => 'Counterparty',
    'response_mode' => 'json',
    'path' => '/entity/counterparty',
    'group' => 'dictionaries/counterparties',
    'file' => 'paths/dictionaries/counterparties/counterparties.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCounterpartyAccount' => 
  array (
    'operationId' => 'createCounterpartyAccount',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Account',
    'response_schema' => 'Account',
    'response_mode' => 'json',
    'path' => '/entity/counterparty/{id}/accounts',
    'group' => 'dictionaries/counterparties',
    'file' => 'paths/dictionaries/counterparties/counterparty-accounts.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createCounterpartyContactPerson' => 
  array (
    'operationId' => 'createCounterpartyContactPerson',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'ContactPerson',
    'response_schema' => 'ContactPerson',
    'response_mode' => 'json',
    'path' => '/entity/counterparty/{id}/contactpersons',
    'group' => 'dictionaries/counterparties',
    'file' => 'paths/dictionaries/counterparties/counterparty-contactpersons.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createCounterpartyNote' => 
  array (
    'operationId' => 'createCounterpartyNote',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Note',
    'response_schema' => 'Note',
    'response_mode' => 'json',
    'path' => '/entity/counterparty/{id}/notes',
    'group' => 'dictionaries/counterparties',
    'file' => 'paths/dictionaries/counterparties/counterparty-notes.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createCountriesBatch' => 
  array (
    'operationId' => 'createCountriesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Country',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/country/batch',
    'group' => 'dictionaries/countries',
    'file' => 'paths/dictionaries/countries/countries-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCountry' => 
  array (
    'operationId' => 'createCountry',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Country',
    'response_schema' => 'Country',
    'response_mode' => 'json',
    'path' => '/entity/country',
    'group' => 'dictionaries/countries',
    'file' => 'paths/dictionaries/countries/countries.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCurrenciesBatch' => 
  array (
    'operationId' => 'createCurrenciesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Currency',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/currency/batch',
    'group' => 'dictionaries/currencies',
    'file' => 'paths/dictionaries/currencies/currencies-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCurrency' => 
  array (
    'operationId' => 'createCurrency',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Currency',
    'response_schema' => 'Currency',
    'response_mode' => 'json',
    'path' => '/entity/currency',
    'group' => 'dictionaries/currencies',
    'file' => 'paths/dictionaries/currencies/currencies.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCustomEntity' => 
  array (
    'operationId' => 'createCustomEntity',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'CustomEntity',
    'response_schema' => 'CustomEntity',
    'response_mode' => 'json',
    'path' => '/entity/customentity',
    'group' => 'dictionaries/customentities',
    'file' => 'paths/dictionaries/customentities/customentity.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCustomEntityElement' => 
  array (
    'operationId' => 'createCustomEntityElement',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'CustomEntityElement',
    'response_schema' => 'CustomEntityElement',
    'response_mode' => 'json',
    'path' => '/entity/customentity/{id}',
    'group' => 'dictionaries/customentities',
    'file' => 'paths/dictionaries/customentities/customentity-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createCustomerOrder' => 
  array (
    'operationId' => 'createCustomerOrder',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'CustomerOrder',
    'response_schema' => 'CustomerOrder',
    'response_mode' => 'json',
    'path' => '/entity/customerorder',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorders.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCustomerOrderBatch' => 
  array (
    'operationId' => 'createCustomerOrderBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'CustomerOrder',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/customerorder/batch',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorders-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCustomerOrderMetadataAttribute' => 
  array (
    'operationId' => 'createCustomerOrderMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/customerorder/metadata/attributes',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorder-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCustomerOrderMetadataState' => 
  array (
    'operationId' => 'createCustomerOrderMetadataState',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/customerorder/metadata/states',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorder-metadata-states.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCustomerOrderMetadataStatesBatch' => 
  array (
    'operationId' => 'createCustomerOrderMetadataStatesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'StateRowResult',
    'response_mode' => 'json',
    'path' => '/entity/customerorder/metadata/states/batch',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorder-metadata-states-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createCustomerOrderNote' => 
  array (
    'operationId' => 'createCustomerOrderNote',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'EventNote',
    'response_schema' => 'EventNote',
    'response_mode' => 'json',
    'path' => '/entity/customerorder/{id}/notes',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorder-notes.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createCustomerOrderPosition' => 
  array (
    'operationId' => 'createCustomerOrderPosition',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'CustomerOrderPosition',
    'response_schema' => 'CustomerOrderPosition',
    'response_mode' => 'json',
    'path' => '/entity/customerorder/{id}/positions',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorder-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createCustomerOrderPositions' => 
  array (
    'operationId' => 'createCustomerOrderPositions',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'CustomerOrderPosition',
    'response_schema' => 'CustomerOrderPosition',
    'response_mode' => 'json',
    'path' => '/entity/customerorder/{id}/positions/batch',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorder-positions-batch.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createDemand' => 
  array (
    'operationId' => 'createDemand',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Demand',
    'response_schema' => 'Demand',
    'response_mode' => 'json',
    'path' => '/entity/demand',
    'group' => 'documents/demands',
    'file' => 'paths/documents/demands/demands.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createDemandBatch' => 
  array (
    'operationId' => 'createDemandBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Demand',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/demand/batch',
    'group' => 'documents/demands',
    'file' => 'paths/documents/demands/demands-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createDemandMetadataAttribute' => 
  array (
    'operationId' => 'createDemandMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/demand/metadata/attributes',
    'group' => 'documents/demands',
    'file' => 'paths/documents/demands/demand-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createDemandPosition' => 
  array (
    'operationId' => 'createDemandPosition',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'DemandPosition',
    'response_schema' => 'DemandPosition',
    'response_mode' => 'json',
    'path' => '/entity/demand/{id}/positions',
    'group' => 'documents/demands',
    'file' => 'paths/documents/demands/demand-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createDemandPositions' => 
  array (
    'operationId' => 'createDemandPositions',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'DemandPosition',
    'response_schema' => 'DemandPosition',
    'response_mode' => 'json',
    'path' => '/entity/demand/{id}/positions/batch',
    'group' => 'documents/demands',
    'file' => 'paths/documents/demands/demand-positions-batch.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createEmissionOrder' => 
  array (
    'operationId' => 'createEmissionOrder',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'EmissionOrder',
    'response_schema' => 'EmissionOrder',
    'response_mode' => 'json',
    'path' => '/entity/emissionorder',
    'group' => 'documents/emissionorders',
    'file' => 'paths/documents/emissionorders/emissionorders.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createEmissionOrderBatch' => 
  array (
    'operationId' => 'createEmissionOrderBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'EmissionOrder',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/emissionorder/batch',
    'group' => 'documents/emissionorders',
    'file' => 'paths/documents/emissionorders/emissionorders-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createEmissionOrderPosition' => 
  array (
    'operationId' => 'createEmissionOrderPosition',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'EmissionOrderPosition',
    'response_schema' => 'EmissionOrderPosition',
    'response_mode' => 'json',
    'path' => '/entity/emissionorder/{id}/positions',
    'group' => 'documents/emissionorders',
    'file' => 'paths/documents/emissionorders/emissionorder-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createEmissionOrderPositions' => 
  array (
    'operationId' => 'createEmissionOrderPositions',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'EmissionOrderPosition',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/emissionorder/{id}/positions/batch',
    'group' => 'documents/emissionorders',
    'file' => 'paths/documents/emissionorders/emissionorder-positions-batch.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createEmployee' => 
  array (
    'operationId' => 'createEmployee',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Employee',
    'response_schema' => 'Employee',
    'response_mode' => 'json',
    'path' => '/entity/employee',
    'group' => 'dictionaries/employees',
    'file' => 'paths/dictionaries/employees/employees.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createEmployeesBatch' => 
  array (
    'operationId' => 'createEmployeesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Employee',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/employee/batch',
    'group' => 'dictionaries/employees',
    'file' => 'paths/dictionaries/employees/employees-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createEnter' => 
  array (
    'operationId' => 'createEnter',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Enter',
    'response_schema' => 'Enter',
    'response_mode' => 'json',
    'path' => '/entity/enter',
    'group' => 'documents/enters',
    'file' => 'paths/documents/enters/enters.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createEnterBatch' => 
  array (
    'operationId' => 'createEnterBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Enter',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/enter/batch',
    'group' => 'documents/enters',
    'file' => 'paths/documents/enters/enters-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createEnterMetadataAttribute' => 
  array (
    'operationId' => 'createEnterMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/enter/metadata/attributes',
    'group' => 'documents/enters',
    'file' => 'paths/documents/enters/enter-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createEnterMetadataState' => 
  array (
    'operationId' => 'createEnterMetadataState',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/enter/metadata/states',
    'group' => 'documents/enters',
    'file' => 'paths/documents/enters/enter-metadata-states.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createEnterMetadataStatesBatch' => 
  array (
    'operationId' => 'createEnterMetadataStatesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'StateRowResult',
    'response_mode' => 'json',
    'path' => '/entity/enter/metadata/states/batch',
    'group' => 'documents/enters',
    'file' => 'paths/documents/enters/enter-metadata-states-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createEnterPosition' => 
  array (
    'operationId' => 'createEnterPosition',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'EnterPosition',
    'response_schema' => 'EnterPosition',
    'response_mode' => 'json',
    'path' => '/entity/enter/{id}/positions',
    'group' => 'documents/enters',
    'file' => 'paths/documents/enters/enter-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createEnterPositions' => 
  array (
    'operationId' => 'createEnterPositions',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'EnterPosition',
    'response_schema' => 'EnterPosition',
    'response_mode' => 'json',
    'path' => '/entity/enter/{id}/positions/batch',
    'group' => 'documents/enters',
    'file' => 'paths/documents/enters/enter-positions-batch.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createExpenseItem' => 
  array (
    'operationId' => 'createExpenseItem',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ExpenseItem',
    'response_schema' => 'ExpenseItem',
    'response_mode' => 'json',
    'path' => '/entity/expenseitem',
    'group' => 'dictionaries/expenseitems',
    'file' => 'paths/dictionaries/expenseitems/expenseitems.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createExpenseItemsBatch' => 
  array (
    'operationId' => 'createExpenseItemsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ExpenseItem',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/expenseitem/batch',
    'group' => 'dictionaries/expenseitems',
    'file' => 'paths/dictionaries/expenseitems/expenseitems-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createFactureIn' => 
  array (
    'operationId' => 'createFactureIn',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'FactureIn',
    'response_schema' => 'FactureIn',
    'response_mode' => 'json',
    'path' => '/entity/facturein',
    'group' => 'documents/factureins',
    'file' => 'paths/documents/factureins/factureins.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createFactureInMetadataAttribute' => 
  array (
    'operationId' => 'createFactureInMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/facturein/metadata/attributes',
    'group' => 'documents/factureins',
    'file' => 'paths/documents/factureins/facturein-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createFactureInMetadataState' => 
  array (
    'operationId' => 'createFactureInMetadataState',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/facturein/metadata/states',
    'group' => 'documents/factureins',
    'file' => 'paths/documents/factureins/facturein-metadata-states.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createFactureInMetadataStatesBatch' => 
  array (
    'operationId' => 'createFactureInMetadataStatesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'StateRowResult',
    'response_mode' => 'json',
    'path' => '/entity/facturein/metadata/states/batch',
    'group' => 'documents/factureins',
    'file' => 'paths/documents/factureins/facturein-metadata-states-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createFactureInsBatch' => 
  array (
    'operationId' => 'createFactureInsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'FactureIn',
    'response_schema' => 'FactureIn',
    'response_mode' => 'json',
    'path' => '/entity/facturein/batch',
    'group' => 'documents/factureins',
    'file' => 'paths/documents/factureins/factureins-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createFactureOut' => 
  array (
    'operationId' => 'createFactureOut',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'FactureOut',
    'response_schema' => 'FactureOut',
    'response_mode' => 'json',
    'path' => '/entity/factureout',
    'group' => 'documents/factureouts',
    'file' => 'paths/documents/factureouts/factureouts.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createFactureOutMetadataAttribute' => 
  array (
    'operationId' => 'createFactureOutMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/factureout/metadata/attributes',
    'group' => 'documents/factureouts',
    'file' => 'paths/documents/factureouts/factureout-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createFactureOutMetadataState' => 
  array (
    'operationId' => 'createFactureOutMetadataState',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/factureout/metadata/states',
    'group' => 'documents/factureouts',
    'file' => 'paths/documents/factureouts/factureout-metadata-states.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createFactureOutMetadataStatesBatch' => 
  array (
    'operationId' => 'createFactureOutMetadataStatesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'StateRowResult',
    'response_mode' => 'json',
    'path' => '/entity/factureout/metadata/states/batch',
    'group' => 'documents/factureouts',
    'file' => 'paths/documents/factureouts/factureout-metadata-states-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createFactureOutsBatch' => 
  array (
    'operationId' => 'createFactureOutsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'FactureOut',
    'response_schema' => 'FactureOut',
    'response_mode' => 'json',
    'path' => '/entity/factureout/batch',
    'group' => 'documents/factureouts',
    'file' => 'paths/documents/factureouts/factureouts-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createGroup' => 
  array (
    'operationId' => 'createGroup',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Group',
    'response_schema' => 'Group',
    'response_mode' => 'json',
    'path' => '/entity/group',
    'group' => 'dictionaries/groups',
    'file' => 'paths/dictionaries/groups/groups.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createInternalOrder' => 
  array (
    'operationId' => 'createInternalOrder',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'InternalOrder',
    'response_schema' => 'InternalOrder',
    'response_mode' => 'json',
    'path' => '/entity/internalorder',
    'group' => 'documents/internalorders',
    'file' => 'paths/documents/internalorders/internalorders.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createInternalOrderBatch' => 
  array (
    'operationId' => 'createInternalOrderBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'InternalOrder',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/internalorder/batch',
    'group' => 'documents/internalorders',
    'file' => 'paths/documents/internalorders/internalorders-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createInternalOrderMetadataAttribute' => 
  array (
    'operationId' => 'createInternalOrderMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/internalorder/metadata/attributes',
    'group' => 'documents/internalorders',
    'file' => 'paths/documents/internalorders/internalorder-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createInternalOrderMetadataState' => 
  array (
    'operationId' => 'createInternalOrderMetadataState',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/internalorder/metadata/states',
    'group' => 'documents/internalorders',
    'file' => 'paths/documents/internalorders/internalorder-metadata-states.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createInternalOrderMetadataStatesBatch' => 
  array (
    'operationId' => 'createInternalOrderMetadataStatesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'StateRowResult',
    'response_mode' => 'json',
    'path' => '/entity/internalorder/metadata/states/batch',
    'group' => 'documents/internalorders',
    'file' => 'paths/documents/internalorders/internalorder-metadata-states-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createInternalOrderPosition' => 
  array (
    'operationId' => 'createInternalOrderPosition',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'InternalOrderPosition',
    'response_schema' => 'InternalOrderPosition',
    'response_mode' => 'json',
    'path' => '/entity/internalorder/{id}/positions',
    'group' => 'documents/internalorders',
    'file' => 'paths/documents/internalorders/internalorder-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createInternalOrderPositions' => 
  array (
    'operationId' => 'createInternalOrderPositions',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'InternalOrderPosition',
    'response_schema' => 'InternalOrderPosition',
    'response_mode' => 'json',
    'path' => '/entity/internalorder/{id}/positions/batch',
    'group' => 'documents/internalorders',
    'file' => 'paths/documents/internalorders/internalorder-positions-batch.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createInventoriesBatch' => 
  array (
    'operationId' => 'createInventoriesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Inventory',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/inventory/batch',
    'group' => 'documents/inventories',
    'file' => 'paths/documents/inventories/inventories-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createInventory' => 
  array (
    'operationId' => 'createInventory',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Inventory',
    'response_schema' => 'Inventory',
    'response_mode' => 'json',
    'path' => '/entity/inventory',
    'group' => 'documents/inventories',
    'file' => 'paths/documents/inventories/inventories.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createInventoryMetadataAttribute' => 
  array (
    'operationId' => 'createInventoryMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/inventory/metadata/attributes',
    'group' => 'documents/inventories',
    'file' => 'paths/documents/inventories/inventory-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createInventoryMetadataState' => 
  array (
    'operationId' => 'createInventoryMetadataState',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/inventory/metadata/states',
    'group' => 'documents/inventories',
    'file' => 'paths/documents/inventories/inventory-metadata-states.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createInventoryMetadataStatesBatch' => 
  array (
    'operationId' => 'createInventoryMetadataStatesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'StateRowResult',
    'response_mode' => 'json',
    'path' => '/entity/inventory/metadata/states/batch',
    'group' => 'documents/inventories',
    'file' => 'paths/documents/inventories/inventory-metadata-states-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createInventoryPosition' => 
  array (
    'operationId' => 'createInventoryPosition',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'InventoryPosition',
    'response_schema' => 'InventoryPosition',
    'response_mode' => 'json',
    'path' => '/entity/inventory/{id}/positions',
    'group' => 'documents/inventories',
    'file' => 'paths/documents/inventories/inventory-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createInventoryPositions' => 
  array (
    'operationId' => 'createInventoryPositions',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'InventoryPosition',
    'response_schema' => 'InventoryPosition',
    'response_mode' => 'json',
    'path' => '/entity/inventory/{id}/positions/batch',
    'group' => 'documents/inventories',
    'file' => 'paths/documents/inventories/inventory-positions-batch.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createInvoiceIn' => 
  array (
    'operationId' => 'createInvoiceIn',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'InvoiceIn',
    'response_schema' => 'InvoiceIn',
    'response_mode' => 'json',
    'path' => '/entity/invoicein',
    'group' => 'documents/invoiceins',
    'file' => 'paths/documents/invoiceins/invoiceins.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createInvoiceInBatch' => 
  array (
    'operationId' => 'createInvoiceInBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'InvoiceIn',
    'response_schema' => 'InvoiceIn',
    'response_mode' => 'json',
    'path' => '/entity/invoicein/batch',
    'group' => 'documents/invoiceins',
    'file' => 'paths/documents/invoiceins/invoiceins-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createInvoiceInMetadataAttribute' => 
  array (
    'operationId' => 'createInvoiceInMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/invoicein/metadata/attributes',
    'group' => 'documents/invoiceins',
    'file' => 'paths/documents/invoiceins/invoicein-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createInvoiceInPositions' => 
  array (
    'operationId' => 'createInvoiceInPositions',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'InvoiceInPosition',
    'response_schema' => 'InvoiceInPosition',
    'response_mode' => 'json',
    'path' => '/entity/invoicein/{id}/positions',
    'group' => 'documents/invoiceins',
    'file' => 'paths/documents/invoiceins/invoicein-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createInvoiceInPositionsBatch' => 
  array (
    'operationId' => 'createInvoiceInPositionsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'InvoiceInPosition',
    'response_schema' => 'InvoiceInPosition',
    'response_mode' => 'json',
    'path' => '/entity/invoicein/{id}/positions/batch',
    'group' => 'documents/invoiceins',
    'file' => 'paths/documents/invoiceins/invoicein-positions-batch.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createInvoiceOut' => 
  array (
    'operationId' => 'createInvoiceOut',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'InvoiceOut',
    'response_schema' => 'InvoiceOut',
    'response_mode' => 'json',
    'path' => '/entity/invoiceout',
    'group' => 'documents/invoiceouts',
    'file' => 'paths/documents/invoiceouts/invoiceouts.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createInvoiceOutBatch' => 
  array (
    'operationId' => 'createInvoiceOutBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'InvoiceOut',
    'response_schema' => 'InvoiceOut',
    'response_mode' => 'json',
    'path' => '/entity/invoiceout/batch',
    'group' => 'documents/invoiceouts',
    'file' => 'paths/documents/invoiceouts/invoiceouts-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createInvoiceOutMetadataAttribute' => 
  array (
    'operationId' => 'createInvoiceOutMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/invoiceout/metadata/attributes',
    'group' => 'documents/invoiceouts',
    'file' => 'paths/documents/invoiceouts/invoiceout-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createInvoiceOutPositions' => 
  array (
    'operationId' => 'createInvoiceOutPositions',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'InvoiceOutPosition',
    'response_schema' => 'InvoiceOutPosition',
    'response_mode' => 'json',
    'path' => '/entity/invoiceout/{id}/positions',
    'group' => 'documents/invoiceouts',
    'file' => 'paths/documents/invoiceouts/invoiceout-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createInvoiceOutPositionsBatch' => 
  array (
    'operationId' => 'createInvoiceOutPositionsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'InvoiceOutPosition',
    'response_schema' => 'InvoiceOutPosition',
    'response_mode' => 'json',
    'path' => '/entity/invoiceout/{id}/positions/batch',
    'group' => 'documents/invoiceouts',
    'file' => 'paths/documents/invoiceouts/invoiceout-positions-batch.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createLoss' => 
  array (
    'operationId' => 'createLoss',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Loss',
    'response_schema' => 'Loss',
    'response_mode' => 'json',
    'path' => '/entity/loss',
    'group' => 'documents/losses',
    'file' => 'paths/documents/losses/losses.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createLossBatch' => 
  array (
    'operationId' => 'createLossBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Loss',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/loss/batch',
    'group' => 'documents/losses',
    'file' => 'paths/documents/losses/losses-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createLossMetadataAttribute' => 
  array (
    'operationId' => 'createLossMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/loss/metadata/attributes',
    'group' => 'documents/losses',
    'file' => 'paths/documents/losses/loss-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createLossPosition' => 
  array (
    'operationId' => 'createLossPosition',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'LossPosition',
    'response_schema' => 'LossPosition',
    'response_mode' => 'json',
    'path' => '/entity/loss/{id}/positions',
    'group' => 'documents/losses',
    'file' => 'paths/documents/losses/loss-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createLossPositions' => 
  array (
    'operationId' => 'createLossPositions',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'LossPosition',
    'response_schema' => 'LossPosition',
    'response_mode' => 'json',
    'path' => '/entity/loss/{id}/positions/batch',
    'group' => 'documents/losses',
    'file' => 'paths/documents/losses/loss-positions-batch.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createMove' => 
  array (
    'operationId' => 'createMove',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Move',
    'response_schema' => 'Move',
    'response_mode' => 'json',
    'path' => '/entity/move',
    'group' => 'documents/moves',
    'file' => 'paths/documents/moves/moves.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createMoveBatch' => 
  array (
    'operationId' => 'createMoveBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Move',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/move/batch',
    'group' => 'documents/moves',
    'file' => 'paths/documents/moves/moves-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createMoveMetadataAttribute' => 
  array (
    'operationId' => 'createMoveMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/move/metadata/attributes',
    'group' => 'documents/moves',
    'file' => 'paths/documents/moves/move-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createMovePosition' => 
  array (
    'operationId' => 'createMovePosition',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'MovePosition',
    'response_schema' => 'MovePosition',
    'response_mode' => 'json',
    'path' => '/entity/move/{id}/positions',
    'group' => 'documents/moves',
    'file' => 'paths/documents/moves/move-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createMovePositions' => 
  array (
    'operationId' => 'createMovePositions',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'MovePosition',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/move/{id}/positions/batch',
    'group' => 'documents/moves',
    'file' => 'paths/documents/moves/move-positions-batch.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createOrUpdateWebhookStocksBatch' => 
  array (
    'operationId' => 'createOrUpdateWebhookStocksBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'WebhookStock',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/webhookstock/batch',
    'group' => 'dictionaries/webhookstocks',
    'file' => 'paths/dictionaries/webhookstocks/webhookstocks-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createOrUpdateWebhooksBatch' => 
  array (
    'operationId' => 'createOrUpdateWebhooksBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Webhook',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/webhook/batch',
    'group' => 'dictionaries/webhooks',
    'file' => 'paths/dictionaries/webhooks/webhooks-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createOrganization' => 
  array (
    'operationId' => 'createOrganization',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Organization',
    'response_schema' => 'Organization',
    'response_mode' => 'json',
    'path' => '/entity/organization',
    'group' => 'dictionaries/organizations',
    'file' => 'paths/dictionaries/organizations/organizations.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createOrganizationMetadataAttribute' => 
  array (
    'operationId' => 'createOrganizationMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/organization/metadata/attributes',
    'group' => 'dictionaries/organizations',
    'file' => 'paths/dictionaries/organizations/organization-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createOrganizationsBatch' => 
  array (
    'operationId' => 'createOrganizationsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Organization',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/organization/batch',
    'group' => 'dictionaries/organizations',
    'file' => 'paths/dictionaries/organizations/organizations-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createPaymentIn' => 
  array (
    'operationId' => 'createPaymentIn',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'PaymentIn',
    'response_schema' => 'PaymentIn',
    'response_mode' => 'json',
    'path' => '/entity/paymentin',
    'group' => 'documents/paymentins',
    'file' => 'paths/documents/paymentins/paymentins.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createPaymentInBatch' => 
  array (
    'operationId' => 'createPaymentInBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'PaymentIn',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/paymentin/batch',
    'group' => 'documents/paymentins',
    'file' => 'paths/documents/paymentins/paymentins-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createPaymentInMetadataAttribute' => 
  array (
    'operationId' => 'createPaymentInMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/paymentin/metadata/attributes',
    'group' => 'documents/paymentins',
    'file' => 'paths/documents/paymentins/paymentin-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createPaymentInMetadataState' => 
  array (
    'operationId' => 'createPaymentInMetadataState',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/paymentin/metadata/states',
    'group' => 'documents/paymentins',
    'file' => 'paths/documents/paymentins/paymentin-metadata-states.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createPaymentInMetadataStatesBatch' => 
  array (
    'operationId' => 'createPaymentInMetadataStatesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'StateRowResult',
    'response_mode' => 'json',
    'path' => '/entity/paymentin/metadata/states/batch',
    'group' => 'documents/paymentins',
    'file' => 'paths/documents/paymentins/paymentin-metadata-states-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createPaymentOut' => 
  array (
    'operationId' => 'createPaymentOut',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'PaymentOut',
    'response_schema' => 'PaymentOut',
    'response_mode' => 'json',
    'path' => '/entity/paymentout',
    'group' => 'documents/paymentouts',
    'file' => 'paths/documents/paymentouts/paymentouts.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createPaymentOutBatch' => 
  array (
    'operationId' => 'createPaymentOutBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'PaymentOut',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/paymentout/batch',
    'group' => 'documents/paymentouts',
    'file' => 'paths/documents/paymentouts/paymentouts-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createPaymentOutMetadataAttribute' => 
  array (
    'operationId' => 'createPaymentOutMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/paymentout/metadata/attributes',
    'group' => 'documents/paymentouts',
    'file' => 'paths/documents/paymentouts/paymentout-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createPaymentOutMetadataState' => 
  array (
    'operationId' => 'createPaymentOutMetadataState',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/paymentout/metadata/states',
    'group' => 'documents/paymentouts',
    'file' => 'paths/documents/paymentouts/paymentout-metadata-states.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createPaymentOutMetadataStatesBatch' => 
  array (
    'operationId' => 'createPaymentOutMetadataStatesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'StateRowResult',
    'response_mode' => 'json',
    'path' => '/entity/paymentout/metadata/states/batch',
    'group' => 'documents/paymentouts',
    'file' => 'paths/documents/paymentouts/paymentout-metadata-states-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createPersonalDiscount' => 
  array (
    'operationId' => 'createPersonalDiscount',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'PersonalDiscount',
    'response_schema' => 'PersonalDiscount',
    'response_mode' => 'json',
    'path' => '/entity/personaldiscount',
    'group' => 'dictionaries/discounts',
    'file' => 'paths/dictionaries/discounts/personaldiscounts.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createPrepaymentMetadataAttribute' => 
  array (
    'operationId' => 'createPrepaymentMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/prepayment/metadata/attributes',
    'group' => 'documents/prepayments',
    'file' => 'paths/documents/prepayments/prepayment-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createPrepaymentReturnMetadataAttribute' => 
  array (
    'operationId' => 'createPrepaymentReturnMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/prepaymentreturn/metadata/attributes',
    'group' => 'documents/prepaymentreturns',
    'file' => 'paths/documents/prepaymentreturns/prepaymentreturn-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createPrepaymentReturnMetadataState' => 
  array (
    'operationId' => 'createPrepaymentReturnMetadataState',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/prepaymentreturn/metadata/states',
    'group' => 'documents/prepaymentreturns',
    'file' => 'paths/documents/prepaymentreturns/prepaymentreturn-metadata-states.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createPrepaymentReturnMetadataStatesBatch' => 
  array (
    'operationId' => 'createPrepaymentReturnMetadataStatesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'StateRowResult',
    'response_mode' => 'json',
    'path' => '/entity/prepaymentreturn/metadata/states/batch',
    'group' => 'documents/prepaymentreturns',
    'file' => 'paths/documents/prepaymentreturns/prepaymentreturn-metadata-states-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createPriceTypesBatch' => 
  array (
    'operationId' => 'createPriceTypesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'PriceType',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/context/companysettings/pricetype',
    'group' => 'dictionaries/pricetypes',
    'file' => 'paths/dictionaries/pricetypes/pricetypes.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createProcessing' => 
  array (
    'operationId' => 'createProcessing',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Processing',
    'response_schema' => 'Processing',
    'response_mode' => 'json',
    'path' => '/entity/processing',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processings.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createProcessingBatch' => 
  array (
    'operationId' => 'createProcessingBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Processing',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/processing/batch',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processings-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createProcessingMaterials' => 
  array (
    'operationId' => 'createProcessingMaterials',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ProcessingMaterial',
    'response_schema' => 'ProcessingMaterial',
    'response_mode' => 'json',
    'path' => '/entity/processing/{id}/materials',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-materials.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createProcessingMetadataAttribute' => 
  array (
    'operationId' => 'createProcessingMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/processing/metadata/attributes',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createProcessingMetadataState' => 
  array (
    'operationId' => 'createProcessingMetadataState',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/processing/metadata/states',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-metadata-states.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createProcessingMetadataStatesBatch' => 
  array (
    'operationId' => 'createProcessingMetadataStatesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'StateRowResult',
    'response_mode' => 'json',
    'path' => '/entity/processing/metadata/states/batch',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-metadata-states-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createProcessingOrder' => 
  array (
    'operationId' => 'createProcessingOrder',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ProcessingOrder',
    'response_schema' => 'ProcessingOrder',
    'response_mode' => 'json',
    'path' => '/entity/processingorder',
    'group' => 'documents/processingorders',
    'file' => 'paths/documents/processingorders/processingorders.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createProcessingOrderBatch' => 
  array (
    'operationId' => 'createProcessingOrderBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ProcessingOrder',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/processingorder/batch',
    'group' => 'documents/processingorders',
    'file' => 'paths/documents/processingorders/processingorders-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createProcessingOrderMetadataAttribute' => 
  array (
    'operationId' => 'createProcessingOrderMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/processingorder/metadata/attributes',
    'group' => 'documents/processingorders',
    'file' => 'paths/documents/processingorders/processingorder-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createProcessingOrderMetadataState' => 
  array (
    'operationId' => 'createProcessingOrderMetadataState',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/processingorder/metadata/states',
    'group' => 'documents/processingorders',
    'file' => 'paths/documents/processingorders/processingorder-metadata-states.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createProcessingOrderMetadataStatesBatch' => 
  array (
    'operationId' => 'createProcessingOrderMetadataStatesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'StateRowResult',
    'response_mode' => 'json',
    'path' => '/entity/processingorder/metadata/states/batch',
    'group' => 'documents/processingorders',
    'file' => 'paths/documents/processingorders/processingorder-metadata-states-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createProcessingOrderPosition' => 
  array (
    'operationId' => 'createProcessingOrderPosition',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ProcessingOrderPosition',
    'response_schema' => 'ProcessingOrderPosition',
    'response_mode' => 'json',
    'path' => '/entity/processingorder/{id}/positions',
    'group' => 'documents/processingorders',
    'file' => 'paths/documents/processingorders/processingorder-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createProcessingOrderPositions' => 
  array (
    'operationId' => 'createProcessingOrderPositions',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ProcessingOrderPosition',
    'response_schema' => 'ProcessingOrderPosition',
    'response_mode' => 'json',
    'path' => '/entity/processingorder/{id}/positions/batch',
    'group' => 'documents/processingorders',
    'file' => 'paths/documents/processingorders/processingorder-positions-batch.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createProcessingPlan' => 
  array (
    'operationId' => 'createProcessingPlan',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ProcessingPlan',
    'response_schema' => 'ProcessingPlan',
    'response_mode' => 'json',
    'path' => '/entity/processingplan',
    'group' => 'dictionaries/processingplans',
    'file' => 'paths/dictionaries/processingplans/processingplans.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createProcessingPlanBatch' => 
  array (
    'operationId' => 'createProcessingPlanBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ProcessingPlan',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/processingplan/batch',
    'group' => 'dictionaries/processingplans',
    'file' => 'paths/dictionaries/processingplans/processingplans-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createProcessingPlanFolder' => 
  array (
    'operationId' => 'createProcessingPlanFolder',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'ProcessingPlanFolder',
    'response_schema' => 'ProcessingPlanFolder',
    'response_mode' => 'json',
    'path' => '/entity/processingplanfolder',
    'group' => 'dictionaries/processingPlanFolders',
    'file' => 'paths/dictionaries/processingPlanFolders/processingplanfolders.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createProcessingPlanFoldersBatch' => 
  array (
    'operationId' => 'createProcessingPlanFoldersBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'ProcessingPlanFolder',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/processingplanfolder/batch',
    'group' => 'dictionaries/processingPlanFolders',
    'file' => 'paths/dictionaries/processingPlanFolders/processingplanfolders-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createProcessingPlanMaterials' => 
  array (
    'operationId' => 'createProcessingPlanMaterials',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ProcessingPlanMaterial',
    'response_schema' => 'ProcessingPlanMaterial',
    'response_mode' => 'json',
    'path' => '/entity/processingplan/{id}/materials',
    'group' => 'dictionaries/processingplans',
    'file' => 'paths/dictionaries/processingplans/processingplan-materials.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createProcessingPlanMetadataAttribute' => 
  array (
    'operationId' => 'createProcessingPlanMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/processingplan/metadata/attributes',
    'group' => 'dictionaries/processingplans',
    'file' => 'paths/dictionaries/processingplans/processingplan-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createProcessingPlanProducts' => 
  array (
    'operationId' => 'createProcessingPlanProducts',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ProcessingPlanProduct',
    'response_schema' => 'ProcessingPlanProduct',
    'response_mode' => 'json',
    'path' => '/entity/processingplan/{id}/products',
    'group' => 'dictionaries/processingplans',
    'file' => 'paths/dictionaries/processingplans/processingplan-products.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createProcessingProcess' => 
  array (
    'operationId' => 'createProcessingProcess',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ProcessingProcess',
    'response_schema' => 'ProcessingProcess',
    'response_mode' => 'json',
    'path' => '/entity/processingprocess',
    'group' => 'dictionaries/processingprocesses',
    'file' => 'paths/dictionaries/processingprocesses/processingprocesses.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createProcessingProcessPosition' => 
  array (
    'operationId' => 'createProcessingProcessPosition',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ProcessingProcessPosition',
    'response_schema' => 'ProcessingProcessPosition',
    'response_mode' => 'json',
    'path' => '/entity/processingprocess/{id}/positions',
    'group' => 'dictionaries/processingprocesses',
    'file' => 'paths/dictionaries/processingprocesses/processingprocess-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createProcessingProcessPositions' => 
  array (
    'operationId' => 'createProcessingProcessPositions',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ProcessingProcessPosition',
    'response_schema' => 'ProcessingProcessPosition',
    'response_mode' => 'json',
    'path' => '/entity/processingprocess/{id}/positions/batch',
    'group' => 'dictionaries/processingprocesses',
    'file' => 'paths/dictionaries/processingprocesses/processingprocess-positions-batch.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createProcessingProcessesBatch' => 
  array (
    'operationId' => 'createProcessingProcessesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ProcessingProcess',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/processingprocess/batch',
    'group' => 'dictionaries/processingprocesses',
    'file' => 'paths/dictionaries/processingprocesses/processingprocesses-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createProcessingProducts' => 
  array (
    'operationId' => 'createProcessingProducts',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ProcessingProduct',
    'response_schema' => 'ProcessingProduct',
    'response_mode' => 'json',
    'path' => '/entity/processing/{id}/products',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-products.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createProcessingStage' => 
  array (
    'operationId' => 'createProcessingStage',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ProcessingStage',
    'response_schema' => 'ProcessingStage',
    'response_mode' => 'json',
    'path' => '/entity/processingstage',
    'group' => 'dictionaries/processingstages',
    'file' => 'paths/dictionaries/processingstages/processingstages.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createProcessingStagesBatch' => 
  array (
    'operationId' => 'createProcessingStagesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ProcessingStage',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/processingstage/batch',
    'group' => 'dictionaries/processingstages',
    'file' => 'paths/dictionaries/processingstages/processingstages-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createProduct' => 
  array (
    'operationId' => 'createProduct',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Product',
    'response_schema' => 'Product',
    'response_mode' => 'json',
    'path' => '/entity/product',
    'group' => 'dictionaries/products',
    'file' => 'paths/dictionaries/products/products.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createProductFolder' => 
  array (
    'operationId' => 'createProductFolder',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ProductFolder',
    'response_schema' => 'ProductFolder',
    'response_mode' => 'json',
    'path' => '/entity/productfolder',
    'group' => 'dictionaries/productFolders',
    'file' => 'paths/dictionaries/productFolders/productFolders.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createProductFoldersBatch' => 
  array (
    'operationId' => 'createProductFoldersBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ProductFolder',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/productfolder/batch',
    'group' => 'dictionaries/productFolders',
    'file' => 'paths/dictionaries/productFolders/productFolders-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createProductStoreBalance' => 
  array (
    'operationId' => 'createProductStoreBalance',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'StoreBalance',
    'response_schema' => 'StoreBalance',
    'response_mode' => 'json',
    'path' => '/entity/product/{id}/storebalances',
    'group' => 'dictionaries/products',
    'file' => 'paths/dictionaries/products/product-storebalances.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createProductionTaskMetadataAttribute' => 
  array (
    'operationId' => 'createProductionTaskMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/productiontask/metadata/attributes',
    'group' => 'documents/productiontasks',
    'file' => 'paths/documents/productiontasks/productiontask-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createProductsBatch' => 
  array (
    'operationId' => 'createProductsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Product',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/product/batch',
    'group' => 'dictionaries/products',
    'file' => 'paths/dictionaries/products/products-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createProject' => 
  array (
    'operationId' => 'createProject',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Project',
    'response_schema' => 'Project',
    'response_mode' => 'json',
    'path' => '/entity/project',
    'group' => 'dictionaries/projects',
    'file' => 'paths/dictionaries/projects/projects.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createProjectMetadataAttribute' => 
  array (
    'operationId' => 'createProjectMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/project/metadata/attributes',
    'group' => 'dictionaries/projects',
    'file' => 'paths/dictionaries/projects/project-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createProjectsBatch' => 
  array (
    'operationId' => 'createProjectsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Project',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/project/batch',
    'group' => 'dictionaries/projects',
    'file' => 'paths/dictionaries/projects/projects-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createPurchaseOrder' => 
  array (
    'operationId' => 'createPurchaseOrder',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'PurchaseOrder',
    'response_schema' => 'PurchaseOrder',
    'response_mode' => 'json',
    'path' => '/entity/purchaseorder',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorders.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createPurchaseOrderBatch' => 
  array (
    'operationId' => 'createPurchaseOrderBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'PurchaseOrder',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/purchaseorder/batch',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorders-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createPurchaseOrderMetadataAttribute' => 
  array (
    'operationId' => 'createPurchaseOrderMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/purchaseorder/metadata/attributes',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorder-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createPurchaseOrderMetadataState' => 
  array (
    'operationId' => 'createPurchaseOrderMetadataState',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/purchaseorder/metadata/states',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorder-metadata-states.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createPurchaseOrderMetadataStatesBatch' => 
  array (
    'operationId' => 'createPurchaseOrderMetadataStatesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'StateRowResult',
    'response_mode' => 'json',
    'path' => '/entity/purchaseorder/metadata/states/batch',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorder-metadata-states-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createPurchaseOrderNote' => 
  array (
    'operationId' => 'createPurchaseOrderNote',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'EventNote',
    'response_schema' => 'EventNote',
    'response_mode' => 'json',
    'path' => '/entity/purchaseorder/{id}/notes',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorder-notes.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createPurchaseOrderPosition' => 
  array (
    'operationId' => 'createPurchaseOrderPosition',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'PurchaseOrderPosition',
    'response_schema' => 'PurchaseOrderPosition',
    'response_mode' => 'json',
    'path' => '/entity/purchaseorder/{id}/positions',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorder-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createPurchaseOrderPositions' => 
  array (
    'operationId' => 'createPurchaseOrderPositions',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'PurchaseOrderPosition',
    'response_schema' => 'PurchaseOrderPosition',
    'response_mode' => 'json',
    'path' => '/entity/purchaseorder/{id}/positions/batch',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorder-positions-batch.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createPurchaseReturn' => 
  array (
    'operationId' => 'createPurchaseReturn',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'PurchaseReturn',
    'response_schema' => 'PurchaseReturn',
    'response_mode' => 'json',
    'path' => '/entity/purchasereturn',
    'group' => 'documents/purchasereturns',
    'file' => 'paths/documents/purchasereturns/purchasereturns.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createPurchaseReturnBatch' => 
  array (
    'operationId' => 'createPurchaseReturnBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'PurchaseReturn',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/purchasereturn/batch',
    'group' => 'documents/purchasereturns',
    'file' => 'paths/documents/purchasereturns/purchasereturns-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createPurchaseReturnMetadataAttribute' => 
  array (
    'operationId' => 'createPurchaseReturnMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/purchasereturn/metadata/attributes',
    'group' => 'documents/purchasereturns',
    'file' => 'paths/documents/purchasereturns/purchasereturn-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createPurchaseReturnMetadataState' => 
  array (
    'operationId' => 'createPurchaseReturnMetadataState',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/purchasereturn/metadata/states',
    'group' => 'documents/purchasereturns',
    'file' => 'paths/documents/purchasereturns/purchasereturn-metadata-states.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createPurchaseReturnMetadataStatesBatch' => 
  array (
    'operationId' => 'createPurchaseReturnMetadataStatesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'StateRowResult',
    'response_mode' => 'json',
    'path' => '/entity/purchasereturn/metadata/states/batch',
    'group' => 'documents/purchasereturns',
    'file' => 'paths/documents/purchasereturns/purchasereturn-metadata-states-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createPurchaseReturnPosition' => 
  array (
    'operationId' => 'createPurchaseReturnPosition',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'PurchaseReturnPosition',
    'response_schema' => 'PurchaseReturnPosition',
    'response_mode' => 'json',
    'path' => '/entity/purchasereturn/{id}/positions',
    'group' => 'documents/purchasereturns',
    'file' => 'paths/documents/purchasereturns/purchasereturn-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createPurchaseReturnPositions' => 
  array (
    'operationId' => 'createPurchaseReturnPositions',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'PurchaseReturnPosition',
    'response_schema' => 'PurchaseReturnPosition',
    'response_mode' => 'json',
    'path' => '/entity/purchasereturn/{id}/positions/batch',
    'group' => 'documents/purchasereturns',
    'file' => 'paths/documents/purchasereturns/purchasereturn-positions-batch.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createRetailDemand' => 
  array (
    'operationId' => 'createRetailDemand',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'RetailDemand',
    'response_schema' => 'RetailDemand',
    'response_mode' => 'json',
    'path' => '/entity/retaildemand',
    'group' => 'documents/retaildemands',
    'file' => 'paths/documents/retaildemands/retaildemands.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createRetailDemandBatch' => 
  array (
    'operationId' => 'createRetailDemandBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'RetailDemand',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/retaildemand/batch',
    'group' => 'documents/retaildemands',
    'file' => 'paths/documents/retaildemands/retaildemands-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createRetailDemandMetadataAttribute' => 
  array (
    'operationId' => 'createRetailDemandMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/retaildemand/metadata/attributes',
    'group' => 'documents/retaildemands',
    'file' => 'paths/documents/retaildemands/retaildemand-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createRetailDemandMetadataState' => 
  array (
    'operationId' => 'createRetailDemandMetadataState',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/retaildemand/metadata/states',
    'group' => 'documents/retaildemands',
    'file' => 'paths/documents/retaildemands/retaildemand-metadata-states.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createRetailDemandPosition' => 
  array (
    'operationId' => 'createRetailDemandPosition',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'RetailDemandPosition',
    'response_schema' => 'RetailDemandPosition',
    'response_mode' => 'json',
    'path' => '/entity/retaildemand/{id}/positions',
    'group' => 'documents/retaildemands',
    'file' => 'paths/documents/retaildemands/retaildemand-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createRetailDemandPositions' => 
  array (
    'operationId' => 'createRetailDemandPositions',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'RetailDemandPosition',
    'response_schema' => 'RetailDemandPosition',
    'response_mode' => 'json',
    'path' => '/entity/retaildemand/{id}/positions/batch',
    'group' => 'documents/retaildemands',
    'file' => 'paths/documents/retaildemands/retaildemand-positions-batch.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createRetailDrawerCashIn' => 
  array (
    'operationId' => 'createRetailDrawerCashIn',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'RetailDrawerCashIn',
    'response_schema' => 'RetailDrawerCashIn',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashin',
    'group' => 'documents/retaildrawercashins',
    'file' => 'paths/documents/retaildrawercashins/retaildrawercashins.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createRetailDrawerCashInBatch' => 
  array (
    'operationId' => 'createRetailDrawerCashInBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'RetailDrawerCashIn',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashin/batch',
    'group' => 'documents/retaildrawercashins',
    'file' => 'paths/documents/retaildrawercashins/retaildrawercashins-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createRetailDrawerCashInMetadataAttribute' => 
  array (
    'operationId' => 'createRetailDrawerCashInMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashin/metadata/attributes',
    'group' => 'documents/retaildrawercashins',
    'file' => 'paths/documents/retaildrawercashins/retaildrawercashin-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createRetailDrawerCashInMetadataState' => 
  array (
    'operationId' => 'createRetailDrawerCashInMetadataState',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashin/metadata/states',
    'group' => 'documents/retaildrawercashins',
    'file' => 'paths/documents/retaildrawercashins/retaildrawercashin-metadata-states.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createRetailDrawerCashInMetadataStatesBatch' => 
  array (
    'operationId' => 'createRetailDrawerCashInMetadataStatesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'StateRowResult',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashin/metadata/states/batch',
    'group' => 'documents/retaildrawercashins',
    'file' => 'paths/documents/retaildrawercashins/retaildrawercashin-metadata-states-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createRetailDrawerCashOut' => 
  array (
    'operationId' => 'createRetailDrawerCashOut',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'RetailDrawerCashOut',
    'response_schema' => 'RetailDrawerCashOut',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashout',
    'group' => 'documents/retaildrawercashouts',
    'file' => 'paths/documents/retaildrawercashouts/retaildrawercashouts.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createRetailDrawerCashOutBatch' => 
  array (
    'operationId' => 'createRetailDrawerCashOutBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'RetailDrawerCashOut',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashout/batch',
    'group' => 'documents/retaildrawercashouts',
    'file' => 'paths/documents/retaildrawercashouts/retaildrawercashouts-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createRetailDrawerCashOutMetadataAttribute' => 
  array (
    'operationId' => 'createRetailDrawerCashOutMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashout/metadata/attributes',
    'group' => 'documents/retaildrawercashouts',
    'file' => 'paths/documents/retaildrawercashouts/retaildrawercashout-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createRetailDrawerCashOutMetadataState' => 
  array (
    'operationId' => 'createRetailDrawerCashOutMetadataState',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashout/metadata/states',
    'group' => 'documents/retaildrawercashouts',
    'file' => 'paths/documents/retaildrawercashouts/retaildrawercashout-metadata-states.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createRetailDrawerCashOutMetadataStatesBatch' => 
  array (
    'operationId' => 'createRetailDrawerCashOutMetadataStatesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'StateRowResult',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashout/metadata/states/batch',
    'group' => 'documents/retaildrawercashouts',
    'file' => 'paths/documents/retaildrawercashouts/retaildrawercashout-metadata-states-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createRetailSalesReturn' => 
  array (
    'operationId' => 'createRetailSalesReturn',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'RetailSalesReturn',
    'response_schema' => 'RetailSalesReturn',
    'response_mode' => 'json',
    'path' => '/entity/retailsalesreturn',
    'group' => 'documents/retailsalesreturns',
    'file' => 'paths/documents/retailsalesreturns/retailsalesreturns.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createRetailSalesReturnMetadataAttribute' => 
  array (
    'operationId' => 'createRetailSalesReturnMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/retailsalesreturn/metadata/attributes',
    'group' => 'documents/retailsalesreturns',
    'file' => 'paths/documents/retailsalesreturns/retailsalesreturn-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createRetailSalesReturnPosition' => 
  array (
    'operationId' => 'createRetailSalesReturnPosition',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'RetailSalesReturnPosition',
    'response_schema' => 'RetailSalesReturnPosition',
    'response_mode' => 'json',
    'path' => '/entity/retailsalesreturn/{id}/positions',
    'group' => 'documents/retailsalesreturns',
    'file' => 'paths/documents/retailsalesreturns/retailsalesreturn-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createRetailSalesReturnPositions' => 
  array (
    'operationId' => 'createRetailSalesReturnPositions',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'RetailSalesReturnPosition',
    'response_schema' => 'RetailSalesReturnPosition',
    'response_mode' => 'json',
    'path' => '/entity/retailsalesreturn/{id}/positions/batch',
    'group' => 'documents/retailsalesreturns',
    'file' => 'paths/documents/retailsalesreturns/retailsalesreturn-positions-batch.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createRetailSalesReturnsBatch' => 
  array (
    'operationId' => 'createRetailSalesReturnsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'RetailSalesReturn',
    'response_schema' => 'RetailSalesReturn',
    'response_mode' => 'json',
    'path' => '/entity/retailsalesreturn/batch',
    'group' => 'documents/retailsalesreturns',
    'file' => 'paths/documents/retailsalesreturns/retailsalesreturns-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createRetailShift' => 
  array (
    'operationId' => 'createRetailShift',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'RetailShift',
    'response_schema' => 'RetailShift',
    'response_mode' => 'json',
    'path' => '/entity/retailshift',
    'group' => 'documents/retailshifts',
    'file' => 'paths/documents/retailshifts/retailshifts.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createRetailShiftBatch' => 
  array (
    'operationId' => 'createRetailShiftBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'RetailShift',
    'response_schema' => 'RetailShift',
    'response_mode' => 'json',
    'path' => '/entity/retailshift/batch',
    'group' => 'documents/retailshifts',
    'file' => 'paths/documents/retailshifts/retailshifts-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createRetailShiftMetadataAttribute' => 
  array (
    'operationId' => 'createRetailShiftMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/retailshift/metadata/attributes',
    'group' => 'documents/retailshifts',
    'file' => 'paths/documents/retailshifts/retailshift-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createRetailStore' => 
  array (
    'operationId' => 'createRetailStore',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'RetailStore',
    'response_schema' => 'RetailStore',
    'response_mode' => 'json',
    'path' => '/entity/retailstore',
    'group' => 'dictionaries/retailstores',
    'file' => 'paths/dictionaries/retailstores/retailstores.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createRetailStoresBatch' => 
  array (
    'operationId' => 'createRetailStoresBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'RetailStore',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/retailstore/batch',
    'group' => 'dictionaries/retailstores',
    'file' => 'paths/dictionaries/retailstores/retailstores-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createSalesChannel' => 
  array (
    'operationId' => 'createSalesChannel',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'SalesChannel',
    'response_schema' => 'SalesChannel',
    'response_mode' => 'json',
    'path' => '/entity/saleschannel',
    'group' => 'dictionaries/saleschannels',
    'file' => 'paths/dictionaries/saleschannels/saleschannels.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createSalesChannelsBatch' => 
  array (
    'operationId' => 'createSalesChannelsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'SalesChannel',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/saleschannel/batch',
    'group' => 'dictionaries/saleschannels',
    'file' => 'paths/dictionaries/saleschannels/saleschannels-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createSalesReturn' => 
  array (
    'operationId' => 'createSalesReturn',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'SalesReturn',
    'response_schema' => 'SalesReturn',
    'response_mode' => 'json',
    'path' => '/entity/salesreturn',
    'group' => 'documents/salesreturns',
    'file' => 'paths/documents/salesreturns/salesreturns.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createSalesReturnBatch' => 
  array (
    'operationId' => 'createSalesReturnBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'SalesReturn',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/salesreturn/batch',
    'group' => 'documents/salesreturns',
    'file' => 'paths/documents/salesreturns/salesreturns-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createSalesReturnMetadataAttribute' => 
  array (
    'operationId' => 'createSalesReturnMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/salesreturn/metadata/attributes',
    'group' => 'documents/salesreturns',
    'file' => 'paths/documents/salesreturns/salesreturn-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createSalesReturnPosition' => 
  array (
    'operationId' => 'createSalesReturnPosition',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'SalesReturnPosition',
    'response_schema' => 'SalesReturnPosition',
    'response_mode' => 'json',
    'path' => '/entity/salesreturn/{id}/positions',
    'group' => 'documents/salesreturns',
    'file' => 'paths/documents/salesreturns/salesreturn-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createSalesReturnPositions' => 
  array (
    'operationId' => 'createSalesReturnPositions',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'SalesReturnPosition',
    'response_schema' => 'SalesReturnPosition',
    'response_mode' => 'json',
    'path' => '/entity/salesreturn/{id}/positions/batch',
    'group' => 'documents/salesreturns',
    'file' => 'paths/documents/salesreturns/salesreturn-positions-batch.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createService' => 
  array (
    'operationId' => 'createService',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Service',
    'response_schema' => 'Service',
    'response_mode' => 'json',
    'path' => '/entity/service',
    'group' => 'dictionaries/services',
    'file' => 'paths/dictionaries/services/services.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createServicesBatch' => 
  array (
    'operationId' => 'createServicesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Service',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/service/batch',
    'group' => 'dictionaries/services',
    'file' => 'paths/dictionaries/services/services-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createSpecialPriceDiscount' => 
  array (
    'operationId' => 'createSpecialPriceDiscount',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'SpecialPriceDiscount',
    'response_schema' => 'SpecialPriceDiscount',
    'response_mode' => 'json',
    'path' => '/entity/specialpricediscount',
    'group' => 'dictionaries/discounts',
    'file' => 'paths/dictionaries/discounts/specialpricediscounts.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createStore' => 
  array (
    'operationId' => 'createStore',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Store',
    'response_schema' => 'Store',
    'response_mode' => 'json',
    'path' => '/entity/store',
    'group' => 'dictionaries/stores',
    'file' => 'paths/dictionaries/stores/stores.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createStoreMetadataAttribute' => 
  array (
    'operationId' => 'createStoreMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/store/metadata/attributes',
    'group' => 'dictionaries/stores',
    'file' => 'paths/dictionaries/stores/store-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createStoreSlots' => 
  array (
    'operationId' => 'createStoreSlots',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'StoreSlot',
    'response_schema' => 'StoreSlot',
    'response_mode' => 'json',
    'path' => '/entity/store/{storeId}/slots',
    'group' => 'dictionaries/stores',
    'file' => 'paths/dictionaries/stores/store-slots.yaml',
    'path_params' => 
    array (
      0 => 'storeId',
    ),
  ),
  'createStoreZones' => 
  array (
    'operationId' => 'createStoreZones',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'StoreZone',
    'response_schema' => 'StoreZone',
    'response_mode' => 'json',
    'path' => '/entity/store/{storeId}/zones',
    'group' => 'dictionaries/stores',
    'file' => 'paths/dictionaries/stores/store-zones.yaml',
    'path_params' => 
    array (
      0 => 'storeId',
    ),
  ),
  'createStoresBatch' => 
  array (
    'operationId' => 'createStoresBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Store',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/store/batch',
    'group' => 'dictionaries/stores',
    'file' => 'paths/dictionaries/stores/stores-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createSupply' => 
  array (
    'operationId' => 'createSupply',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Supply',
    'response_schema' => 'Supply',
    'response_mode' => 'json',
    'path' => '/entity/supply',
    'group' => 'documents/supplies',
    'file' => 'paths/documents/supplies/supplies.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createSupplyBatch' => 
  array (
    'operationId' => 'createSupplyBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Supply',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/supply/batch',
    'group' => 'documents/supplies',
    'file' => 'paths/documents/supplies/supplies-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createSupplyMetadataAttribute' => 
  array (
    'operationId' => 'createSupplyMetadataAttribute',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/supply/metadata/attributes',
    'group' => 'documents/supplies',
    'file' => 'paths/documents/supplies/supply-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createSupplyMetadataState' => 
  array (
    'operationId' => 'createSupplyMetadataState',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/supply/metadata/states',
    'group' => 'documents/supplies',
    'file' => 'paths/documents/supplies/supply-metadata-states.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createSupplyMetadataStatesBatch' => 
  array (
    'operationId' => 'createSupplyMetadataStatesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'StateRowResult',
    'response_mode' => 'json',
    'path' => '/entity/supply/metadata/states/batch',
    'group' => 'documents/supplies',
    'file' => 'paths/documents/supplies/supply-metadata-states-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createSupplyPosition' => 
  array (
    'operationId' => 'createSupplyPosition',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'SupplyPosition',
    'response_schema' => 'SupplyPosition',
    'response_mode' => 'json',
    'path' => '/entity/supply/{id}/positions',
    'group' => 'documents/supplies',
    'file' => 'paths/documents/supplies/supply-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createSupplyPositions' => 
  array (
    'operationId' => 'createSupplyPositions',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'SupplyPosition',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/supply/{id}/positions/batch',
    'group' => 'documents/supplies',
    'file' => 'paths/documents/supplies/supply-positions-batch.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createTask' => 
  array (
    'operationId' => 'createTask',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Task',
    'response_schema' => 'Task',
    'response_mode' => 'json',
    'path' => '/entity/task',
    'group' => 'dictionaries/tasks',
    'file' => 'paths/dictionaries/tasks/tasks.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createTaskMetadataStates' => 
  array (
    'operationId' => 'createTaskMetadataStates',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/task/metadata/states',
    'group' => 'dictionaries/tasks',
    'file' => 'paths/dictionaries/tasks/task-metadata-states.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createTaskMetadataStatesBatch' => 
  array (
    'operationId' => 'createTaskMetadataStatesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'StateRowResult',
    'response_mode' => 'json',
    'path' => '/entity/task/metadata/states/batch',
    'group' => 'dictionaries/tasks',
    'file' => 'paths/dictionaries/tasks/task-metadata-states-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createTaskNote' => 
  array (
    'operationId' => 'createTaskNote',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'TaskNote',
    'response_schema' => 'TaskNote',
    'response_mode' => 'json',
    'path' => '/entity/task/{id}/notes',
    'group' => 'dictionaries/tasks',
    'file' => 'paths/dictionaries/tasks/task-notes.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createTaskNotesBatch' => 
  array (
    'operationId' => 'createTaskNotesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'TaskNote',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/task/{id}/notes/batch',
    'group' => 'dictionaries/tasks',
    'file' => 'paths/dictionaries/tasks/task-notes-batch.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'createTasksBatch' => 
  array (
    'operationId' => 'createTasksBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Task',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/task/batch',
    'group' => 'dictionaries/tasks',
    'file' => 'paths/dictionaries/tasks/tasks-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createTaxRate' => 
  array (
    'operationId' => 'createTaxRate',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'TaxRate',
    'response_schema' => 'TaxRate',
    'response_mode' => 'json',
    'path' => '/entity/taxrate',
    'group' => 'dictionaries/taxrates',
    'file' => 'paths/dictionaries/taxrates/taxrates.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createTaxRatesBatch' => 
  array (
    'operationId' => 'createTaxRatesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'TaxRate',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/taxrate/batch',
    'group' => 'dictionaries/taxrates',
    'file' => 'paths/dictionaries/taxrates/taxrates-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createUom' => 
  array (
    'operationId' => 'createUom',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Uom',
    'response_schema' => 'Uom',
    'response_mode' => 'json',
    'path' => '/entity/uom',
    'group' => 'dictionaries/uoms',
    'file' => 'paths/dictionaries/uoms/uoms.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createUomsBatch' => 
  array (
    'operationId' => 'createUomsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Uom',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/uom/batch',
    'group' => 'dictionaries/uoms',
    'file' => 'paths/dictionaries/uoms/uoms-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createVariant' => 
  array (
    'operationId' => 'createVariant',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Variant',
    'response_schema' => 'Variant',
    'response_mode' => 'json',
    'path' => '/entity/variant',
    'group' => 'dictionaries/variants',
    'file' => 'paths/dictionaries/variants/variants.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createVariantCharacteristic' => 
  array (
    'operationId' => 'createVariantCharacteristic',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'VariantCharacteristic',
    'response_schema' => 'VariantCharacteristic',
    'response_mode' => 'json',
    'path' => '/entity/variant/metadata/characteristics',
    'group' => 'dictionaries/variants',
    'file' => 'paths/dictionaries/variants/variantcharacteristics.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createVariantsBatch' => 
  array (
    'operationId' => 'createVariantsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Variant',
    'response_schema' => 'BatchResponseEntity',
    'response_mode' => 'json',
    'path' => '/entity/variant/batch',
    'group' => 'dictionaries/variants',
    'file' => 'paths/dictionaries/variants/variants-batch.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createWebhook' => 
  array (
    'operationId' => 'createWebhook',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Webhook',
    'response_schema' => 'Webhook',
    'response_mode' => 'json',
    'path' => '/entity/webhook',
    'group' => 'dictionaries/webhooks',
    'file' => 'paths/dictionaries/webhooks/webhooks.yaml',
    'path_params' => 
    array (
    ),
  ),
  'createWebhookStock' => 
  array (
    'operationId' => 'createWebhookStock',
    'method' => 'POST',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'WebhookStock',
    'response_schema' => 'WebhookStock',
    'response_mode' => 'json',
    'path' => '/entity/webhookstock',
    'group' => 'dictionaries/webhookstocks',
    'file' => 'paths/dictionaries/webhookstocks/webhookstocks.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deactivateEmployee' => 
  array (
    'operationId' => 'deactivateEmployee',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/employee/{id}/access/deactivate',
    'group' => 'dictionaries/employees',
    'file' => 'paths/dictionaries/employees/employee-access-deactivate.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteAccumulationDiscount' => 
  array (
    'operationId' => 'deleteAccumulationDiscount',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/accumulationdiscount/{id}',
    'group' => 'dictionaries/discounts',
    'file' => 'paths/dictionaries/discounts/accumulationdiscount-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteAssortmentPositionsBatch' => 
  array (
    'operationId' => 'deleteAssortmentPositionsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Assortment',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/assortment/delete',
    'group' => 'dictionaries/assortments',
    'file' => 'paths/dictionaries/assortments/assortments-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteBonusProgram' => 
  array (
    'operationId' => 'deleteBonusProgram',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/bonusprogram/{id}',
    'group' => 'dictionaries/bonusprograms',
    'file' => 'paths/dictionaries/bonusprograms/bonusprogram-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteBonusProgramsBatch' => 
  array (
    'operationId' => 'deleteBonusProgramsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'BonusProgram',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/bonusprogram/delete',
    'group' => 'dictionaries/bonusprograms',
    'file' => 'paths/dictionaries/bonusprograms/bonusprograms-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteBonusTransaction' => 
  array (
    'operationId' => 'deleteBonusTransaction',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/bonustransaction/{id}',
    'group' => 'dictionaries/bonustransactions',
    'file' => 'paths/dictionaries/bonustransactions/bonustransaction-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteBonusTransactionsBatch' => 
  array (
    'operationId' => 'deleteBonusTransactionsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'BonusTransaction',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/bonustransaction/delete',
    'group' => 'dictionaries/bonustransactions',
    'file' => 'paths/dictionaries/bonustransactions/bonustransactions-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteBundle' => 
  array (
    'operationId' => 'deleteBundle',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/bundle/{id}',
    'group' => 'dictionaries/bundles',
    'file' => 'paths/dictionaries/bundles/bundle-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteBundleComponent' => 
  array (
    'operationId' => 'deleteBundleComponent',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/bundle/{id}/components/{componentId}',
    'group' => 'dictionaries/bundles',
    'file' => 'paths/dictionaries/bundles/bundle-component-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'componentId',
    ),
  ),
  'deleteBundleComponentsBatch' => 
  array (
    'operationId' => 'deleteBundleComponentsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'BundleComponent',
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/bundle/{id}/components/delete',
    'group' => 'dictionaries/bundles',
    'file' => 'paths/dictionaries/bundles/bundle-components-delete.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteBundlesBatch' => 
  array (
    'operationId' => 'deleteBundlesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Bundle',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/bundle/delete',
    'group' => 'dictionaries/bundles',
    'file' => 'paths/dictionaries/bundles/bundles-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteCashIn' => 
  array (
    'operationId' => 'deleteCashIn',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/cashin/{id}',
    'group' => 'documents/cashins',
    'file' => 'paths/documents/cashins/cashin-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteCashInBatch' => 
  array (
    'operationId' => 'deleteCashInBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'CashIn',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/cashin/delete',
    'group' => 'documents/cashins',
    'file' => 'paths/documents/cashins/cashins-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteCashInMetadataAttributeById' => 
  array (
    'operationId' => 'deleteCashInMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/cashin/metadata/attributes/{id}',
    'group' => 'documents/cashins',
    'file' => 'paths/documents/cashins/cashin-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteCashInMetadataStateById' => 
  array (
    'operationId' => 'deleteCashInMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/cashin/metadata/states/{id}',
    'group' => 'documents/cashins',
    'file' => 'paths/documents/cashins/cashin-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteCashOut' => 
  array (
    'operationId' => 'deleteCashOut',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/cashout/{id}',
    'group' => 'documents/cashouts',
    'file' => 'paths/documents/cashouts/cashout-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteCashOutBatch' => 
  array (
    'operationId' => 'deleteCashOutBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'CashOut',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/cashout/delete',
    'group' => 'documents/cashouts',
    'file' => 'paths/documents/cashouts/cashouts-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteCashOutMetadataAttributeById' => 
  array (
    'operationId' => 'deleteCashOutMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/cashout/metadata/attributes/{id}',
    'group' => 'documents/cashouts',
    'file' => 'paths/documents/cashouts/cashout-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteCashOutMetadataStateById' => 
  array (
    'operationId' => 'deleteCashOutMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/cashout/metadata/states/{id}',
    'group' => 'documents/cashouts',
    'file' => 'paths/documents/cashouts/cashout-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteCommissionReportIn' => 
  array (
    'operationId' => 'deleteCommissionReportIn',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/commissionreportin/{id}',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportin-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteCommissionReportInBatch' => 
  array (
    'operationId' => 'deleteCommissionReportInBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'CommissionReportIn',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportin/delete',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportins-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteCommissionReportInMetadataAttributeById' => 
  array (
    'operationId' => 'deleteCommissionReportInMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/commissionreportin/metadata/attributes/{id}',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportin-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteCommissionReportInMetadataStateById' => 
  array (
    'operationId' => 'deleteCommissionReportInMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/commissionreportin/metadata/states/{id}',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportin-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteCommissionReportInPosition' => 
  array (
    'operationId' => 'deleteCommissionReportInPosition',
    'method' => 'DELETE',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/commissionreportin/{id}/positions/{positionId}',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportin-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'deleteCommissionReportInPositionsBatch' => 
  array (
    'operationId' => 'deleteCommissionReportInPositionsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'CommissionReportInPosition',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportin/{id}/positions/delete',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportin-positions-delete.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteCommissionReportInReturnedPosition' => 
  array (
    'operationId' => 'deleteCommissionReportInReturnedPosition',
    'method' => 'DELETE',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/commissionreportin/{id}/returntocommissionerpositions/{positionId}',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportin-returntocommissionerposition-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'deleteCommissionReportInReturnedPositionsBatch' => 
  array (
    'operationId' => 'deleteCommissionReportInReturnedPositionsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'CommissionReportInReturnedPosition',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportin/{id}/returntocommissionerpositions/delete',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportin-returntocommissionerpositions-delete.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteCommissionReportOut' => 
  array (
    'operationId' => 'deleteCommissionReportOut',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/commissionreportout/{id}',
    'group' => 'documents/commissionreportouts',
    'file' => 'paths/documents/commissionreportouts/commissionreportout-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteCommissionReportOutBatch' => 
  array (
    'operationId' => 'deleteCommissionReportOutBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'CommissionReportOut',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportout/delete',
    'group' => 'documents/commissionreportouts',
    'file' => 'paths/documents/commissionreportouts/commissionreportouts-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteCommissionReportOutFile' => 
  array (
    'operationId' => 'deleteCommissionReportOutFile',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/commissionreportout/{id}/files/{fileId}',
    'group' => 'documents/commissionreportouts',
    'file' => 'paths/documents/commissionreportouts/commissionreportout-file-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
  ),
  'deleteCommissionReportOutMetadataAttributeById' => 
  array (
    'operationId' => 'deleteCommissionReportOutMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/commissionreportout/metadata/attributes/{id}',
    'group' => 'documents/commissionreportouts',
    'file' => 'paths/documents/commissionreportouts/commissionreportout-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteCommissionReportOutMetadataStateById' => 
  array (
    'operationId' => 'deleteCommissionReportOutMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/commissionreportout/metadata/states/{id}',
    'group' => 'documents/commissionreportouts',
    'file' => 'paths/documents/commissionreportouts/commissionreportout-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteCommissionReportOutPosition' => 
  array (
    'operationId' => 'deleteCommissionReportOutPosition',
    'method' => 'DELETE',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/commissionreportout/{id}/positions/{positionId}',
    'group' => 'documents/commissionreportouts',
    'file' => 'paths/documents/commissionreportouts/commissionreportout-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'deleteCommissionReportOutPositionsBatch' => 
  array (
    'operationId' => 'deleteCommissionReportOutPositionsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'CommissionReportOutPosition',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportout/{id}/positions/delete',
    'group' => 'documents/commissionreportouts',
    'file' => 'paths/documents/commissionreportouts/commissionreportout-positions-delete.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteConsignment' => 
  array (
    'operationId' => 'deleteConsignment',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/consignment/{id}',
    'group' => 'dictionaries/consignments',
    'file' => 'paths/dictionaries/consignments/consignment-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteConsignmentMetadataAttribute' => 
  array (
    'operationId' => 'deleteConsignmentMetadataAttribute',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/consignment/metadata/attributes/{id}',
    'group' => 'dictionaries/consignments',
    'file' => 'paths/dictionaries/consignments/consignment-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteConsignmentsBatch' => 
  array (
    'operationId' => 'deleteConsignmentsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Consignment',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/consignment/delete',
    'group' => 'dictionaries/consignments',
    'file' => 'paths/dictionaries/consignments/consignments-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteContract' => 
  array (
    'operationId' => 'deleteContract',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/contract/{id}',
    'group' => 'dictionaries/contracts',
    'file' => 'paths/dictionaries/contracts/contract-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteContractMetadataAttribute' => 
  array (
    'operationId' => 'deleteContractMetadataAttribute',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/contract/metadata/attributes/{id}',
    'group' => 'dictionaries/contracts',
    'file' => 'paths/dictionaries/contracts/contract-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteContractMetadataStateById' => 
  array (
    'operationId' => 'deleteContractMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/contract/metadata/states/{id}',
    'group' => 'dictionaries/contracts',
    'file' => 'paths/dictionaries/contracts/contract-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteContractsBatch' => 
  array (
    'operationId' => 'deleteContractsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Contract',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/contract/delete',
    'group' => 'dictionaries/contracts',
    'file' => 'paths/dictionaries/contracts/contracts-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteCounterpartiesBatch' => 
  array (
    'operationId' => 'deleteCounterpartiesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Counterparty',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/counterparty/delete',
    'group' => 'dictionaries/counterparties',
    'file' => 'paths/dictionaries/counterparties/counterparties-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteCounterparty' => 
  array (
    'operationId' => 'deleteCounterparty',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/counterparty/{id}',
    'group' => 'dictionaries/counterparties',
    'file' => 'paths/dictionaries/counterparties/counterparty-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteCounterpartyAccount' => 
  array (
    'operationId' => 'deleteCounterpartyAccount',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/counterparty/{id}/accounts/{accountId}',
    'group' => 'dictionaries/counterparties',
    'file' => 'paths/dictionaries/counterparties/counterparty-account-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'accountId',
    ),
  ),
  'deleteCounterpartyContactPerson' => 
  array (
    'operationId' => 'deleteCounterpartyContactPerson',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/counterparty/{id}/contactpersons/{contactPersonId}',
    'group' => 'dictionaries/counterparties',
    'file' => 'paths/dictionaries/counterparties/counterparty-contactperson-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'contactPersonId',
    ),
  ),
  'deleteCounterpartyFile' => 
  array (
    'operationId' => 'deleteCounterpartyFile',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/counterparty/{id}/files/{fileId}',
    'group' => 'dictionaries/counterparties',
    'file' => 'paths/dictionaries/counterparties/counterparty-file-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
  ),
  'deleteCounterpartyNote' => 
  array (
    'operationId' => 'deleteCounterpartyNote',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/counterparty/{id}/notes/{noteId}',
    'group' => 'dictionaries/counterparties',
    'file' => 'paths/dictionaries/counterparties/counterparty-note-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'noteId',
    ),
  ),
  'deleteCountriesBatch' => 
  array (
    'operationId' => 'deleteCountriesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Country',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/country/delete',
    'group' => 'dictionaries/countries',
    'file' => 'paths/dictionaries/countries/countries-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteCountry' => 
  array (
    'operationId' => 'deleteCountry',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/country/{id}',
    'group' => 'dictionaries/countries',
    'file' => 'paths/dictionaries/countries/country-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteCurrenciesBatch' => 
  array (
    'operationId' => 'deleteCurrenciesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Currency',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/currency/delete',
    'group' => 'dictionaries/currencies',
    'file' => 'paths/dictionaries/currencies/currencies-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteCurrency' => 
  array (
    'operationId' => 'deleteCurrency',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/currency/{id}',
    'group' => 'dictionaries/currencies',
    'file' => 'paths/dictionaries/currencies/currency-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteCustomEntity' => 
  array (
    'operationId' => 'deleteCustomEntity',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/customentity/{id}',
    'group' => 'dictionaries/customentities',
    'file' => 'paths/dictionaries/customentities/customentity-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteCustomEntityElement' => 
  array (
    'operationId' => 'deleteCustomEntityElement',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/customentity/{metadataId}/{id}',
    'group' => 'dictionaries/customentities',
    'file' => 'paths/dictionaries/customentities/customentity-element-by-id.yaml',
    'path_params' => 
    array (
      0 => 'metadataId',
      1 => 'id',
    ),
  ),
  'deleteCustomerOrder' => 
  array (
    'operationId' => 'deleteCustomerOrder',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/customerorder/{id}',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorder-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteCustomerOrderBatch' => 
  array (
    'operationId' => 'deleteCustomerOrderBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'CustomerOrder',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/customerorder/delete',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorders-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteCustomerOrderMetadataAttributeById' => 
  array (
    'operationId' => 'deleteCustomerOrderMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/customerorder/metadata/attributes/{id}',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorder-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteCustomerOrderMetadataStateById' => 
  array (
    'operationId' => 'deleteCustomerOrderMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/customerorder/metadata/states/{id}',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorder-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteCustomerOrderNote' => 
  array (
    'operationId' => 'deleteCustomerOrderNote',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/customerorder/{id}/notes/{noteId}',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorder-note-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'noteId',
    ),
  ),
  'deleteCustomerOrderPosition' => 
  array (
    'operationId' => 'deleteCustomerOrderPosition',
    'method' => 'DELETE',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/customerorder/{id}/positions/{positionId}',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorder-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'deleteCustomerOrderPositionsBatch' => 
  array (
    'operationId' => 'deleteCustomerOrderPositionsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'CustomerOrderPosition',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/customerorder/{id}/positions/delete',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorder-positions-delete.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteDemand' => 
  array (
    'operationId' => 'deleteDemand',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/demand/{id}',
    'group' => 'documents/demands',
    'file' => 'paths/documents/demands/demand-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteDemandBatch' => 
  array (
    'operationId' => 'deleteDemandBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Demand',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/demand/delete',
    'group' => 'documents/demands',
    'file' => 'paths/documents/demands/demands-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteDemandMetadataAttributeById' => 
  array (
    'operationId' => 'deleteDemandMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/demand/metadata/attributes/{id}',
    'group' => 'documents/demands',
    'file' => 'paths/documents/demands/demand-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteDemandMetadataStateById' => 
  array (
    'operationId' => 'deleteDemandMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/demand/metadata/states/{id}',
    'group' => 'documents/demands',
    'file' => 'paths/documents/demands/demand-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteDemandPosition' => 
  array (
    'operationId' => 'deleteDemandPosition',
    'method' => 'DELETE',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/demand/{id}/positions/{positionId}',
    'group' => 'documents/demands',
    'file' => 'paths/documents/demands/demand-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'deleteDemandPositionsBatch' => 
  array (
    'operationId' => 'deleteDemandPositionsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'DemandPosition',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/demand/{id}/positions/delete',
    'group' => 'documents/demands',
    'file' => 'paths/documents/demands/demand-positions-delete.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteEmissionOrderMetadataStateById' => 
  array (
    'operationId' => 'deleteEmissionOrderMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/emissionorder/metadata/states/{id}',
    'group' => 'documents/emissionorders',
    'file' => 'paths/documents/emissionorders/emissionorder-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteEmployee' => 
  array (
    'operationId' => 'deleteEmployee',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/employee/{id}',
    'group' => 'dictionaries/employees',
    'file' => 'paths/dictionaries/employees/employee-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteEmployeesBatch' => 
  array (
    'operationId' => 'deleteEmployeesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Employee',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/employee/delete',
    'group' => 'dictionaries/employees',
    'file' => 'paths/dictionaries/employees/employees-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteEnter' => 
  array (
    'operationId' => 'deleteEnter',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/enter/{id}',
    'group' => 'documents/enters',
    'file' => 'paths/documents/enters/enter-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteEnterBatch' => 
  array (
    'operationId' => 'deleteEnterBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Enter',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/enter/delete',
    'group' => 'documents/enters',
    'file' => 'paths/documents/enters/enters-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteEnterFile' => 
  array (
    'operationId' => 'deleteEnterFile',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/enter/{id}/files/{fileId}',
    'group' => 'documents/enters',
    'file' => 'paths/documents/enters/enter-file-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
  ),
  'deleteEnterMetadataAttributeById' => 
  array (
    'operationId' => 'deleteEnterMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/enter/metadata/attributes/{id}',
    'group' => 'documents/enters',
    'file' => 'paths/documents/enters/enter-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteEnterMetadataStateById' => 
  array (
    'operationId' => 'deleteEnterMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/enter/metadata/states/{id}',
    'group' => 'documents/enters',
    'file' => 'paths/documents/enters/enter-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteEnterPosition' => 
  array (
    'operationId' => 'deleteEnterPosition',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/enter/{id}/positions/{positionId}',
    'group' => 'documents/enters',
    'file' => 'paths/documents/enters/enter-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'deleteEnterPositions' => 
  array (
    'operationId' => 'deleteEnterPositions',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'EnterPosition',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/enter/{id}/positions/delete',
    'group' => 'documents/enters',
    'file' => 'paths/documents/enters/enter-positions-delete.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteExpenseItem' => 
  array (
    'operationId' => 'deleteExpenseItem',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/expenseitem/{id}',
    'group' => 'dictionaries/expenseitems',
    'file' => 'paths/dictionaries/expenseitems/expenseitem-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteExpenseItemsBatch' => 
  array (
    'operationId' => 'deleteExpenseItemsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'ExpenseItem',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/expenseitem/delete',
    'group' => 'dictionaries/expenseitems',
    'file' => 'paths/dictionaries/expenseitems/expenseitems-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteFactureIn' => 
  array (
    'operationId' => 'deleteFactureIn',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/facturein/{id}',
    'group' => 'documents/factureins',
    'file' => 'paths/documents/factureins/facturein-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteFactureInMetadataAttributeById' => 
  array (
    'operationId' => 'deleteFactureInMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/facturein/metadata/attributes/{id}',
    'group' => 'documents/factureins',
    'file' => 'paths/documents/factureins/facturein-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteFactureInMetadataStateById' => 
  array (
    'operationId' => 'deleteFactureInMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/facturein/metadata/states/{id}',
    'group' => 'documents/factureins',
    'file' => 'paths/documents/factureins/facturein-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteFactureInsBatch' => 
  array (
    'operationId' => 'deleteFactureInsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'FactureIn',
    'response_schema' => 'DeleteInfo',
    'response_mode' => 'json',
    'path' => '/entity/facturein/delete',
    'group' => 'documents/factureins',
    'file' => 'paths/documents/factureins/factureins-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteFactureOut' => 
  array (
    'operationId' => 'deleteFactureOut',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/factureout/{id}',
    'group' => 'documents/factureouts',
    'file' => 'paths/documents/factureouts/factureout-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteFactureOutMetadataAttributeById' => 
  array (
    'operationId' => 'deleteFactureOutMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/factureout/metadata/attributes/{id}',
    'group' => 'documents/factureouts',
    'file' => 'paths/documents/factureouts/factureout-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteFactureOutMetadataStateById' => 
  array (
    'operationId' => 'deleteFactureOutMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/factureout/metadata/states/{id}',
    'group' => 'documents/factureouts',
    'file' => 'paths/documents/factureouts/factureout-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteFactureOutsBatch' => 
  array (
    'operationId' => 'deleteFactureOutsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'FactureOut',
    'response_schema' => 'DeleteInfo',
    'response_mode' => 'json',
    'path' => '/entity/factureout/delete',
    'group' => 'documents/factureouts',
    'file' => 'paths/documents/factureouts/factureouts-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteGroup' => 
  array (
    'operationId' => 'deleteGroup',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/group/{id}',
    'group' => 'dictionaries/groups',
    'file' => 'paths/dictionaries/groups/group-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteInternalOrder' => 
  array (
    'operationId' => 'deleteInternalOrder',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/internalorder/{id}',
    'group' => 'documents/internalorders',
    'file' => 'paths/documents/internalorders/internalorder-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteInternalOrderBatch' => 
  array (
    'operationId' => 'deleteInternalOrderBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'InternalOrder',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/internalorder/delete',
    'group' => 'documents/internalorders',
    'file' => 'paths/documents/internalorders/internalorders-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteInternalOrderMetadataAttributeById' => 
  array (
    'operationId' => 'deleteInternalOrderMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/internalorder/metadata/attributes/{id}',
    'group' => 'documents/internalorders',
    'file' => 'paths/documents/internalorders/internalorder-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteInternalOrderMetadataStateById' => 
  array (
    'operationId' => 'deleteInternalOrderMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/internalorder/metadata/states/{id}',
    'group' => 'documents/internalorders',
    'file' => 'paths/documents/internalorders/internalorder-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteInternalOrderPosition' => 
  array (
    'operationId' => 'deleteInternalOrderPosition',
    'method' => 'DELETE',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/internalorder/{id}/positions/{positionId}',
    'group' => 'documents/internalorders',
    'file' => 'paths/documents/internalorders/internalorder-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'deleteInternalOrderPositionsBatch' => 
  array (
    'operationId' => 'deleteInternalOrderPositionsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'InternalOrderPosition',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/internalorder/{id}/positions/delete',
    'group' => 'documents/internalorders',
    'file' => 'paths/documents/internalorders/internalorder-positions-delete.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteInventoriesBatch' => 
  array (
    'operationId' => 'deleteInventoriesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Inventory',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/inventory/delete',
    'group' => 'documents/inventories',
    'file' => 'paths/documents/inventories/inventories-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteInventory' => 
  array (
    'operationId' => 'deleteInventory',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/inventory/{id}',
    'group' => 'documents/inventories',
    'file' => 'paths/documents/inventories/inventory-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteInventoryFile' => 
  array (
    'operationId' => 'deleteInventoryFile',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/inventory/{id}/files/{fileId}',
    'group' => 'documents/inventories',
    'file' => 'paths/documents/inventories/inventory-file-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
  ),
  'deleteInventoryMetadataAttributeById' => 
  array (
    'operationId' => 'deleteInventoryMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/inventory/metadata/attributes/{id}',
    'group' => 'documents/inventories',
    'file' => 'paths/documents/inventories/inventory-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteInventoryMetadataStateById' => 
  array (
    'operationId' => 'deleteInventoryMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/inventory/metadata/states/{id}',
    'group' => 'documents/inventories',
    'file' => 'paths/documents/inventories/inventory-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteInventoryPosition' => 
  array (
    'operationId' => 'deleteInventoryPosition',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/inventory/{id}/positions/{positionId}',
    'group' => 'documents/inventories',
    'file' => 'paths/documents/inventories/inventory-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'deleteInventoryPositionsBatch' => 
  array (
    'operationId' => 'deleteInventoryPositionsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'InventoryPosition',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/inventory/{id}/positions/delete',
    'group' => 'documents/inventories',
    'file' => 'paths/documents/inventories/inventory-positions-delete.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteInvoiceIn' => 
  array (
    'operationId' => 'deleteInvoiceIn',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/invoicein/{id}',
    'group' => 'documents/invoiceins',
    'file' => 'paths/documents/invoiceins/invoicein-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteInvoiceInBatch' => 
  array (
    'operationId' => 'deleteInvoiceInBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'InvoiceIn',
    'response_schema' => 'DeleteInfo',
    'response_mode' => 'json',
    'path' => '/entity/invoicein/delete',
    'group' => 'documents/invoiceins',
    'file' => 'paths/documents/invoiceins/invoiceins-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteInvoiceInFile' => 
  array (
    'operationId' => 'deleteInvoiceInFile',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/invoicein/{id}/files/{fileId}',
    'group' => 'documents/invoiceins',
    'file' => 'paths/documents/invoiceins/invoicein-file-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
  ),
  'deleteInvoiceInMetadataAttributeById' => 
  array (
    'operationId' => 'deleteInvoiceInMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/invoicein/metadata/attributes/{id}',
    'group' => 'documents/invoiceins',
    'file' => 'paths/documents/invoiceins/invoicein-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteInvoiceInMetadataStateById' => 
  array (
    'operationId' => 'deleteInvoiceInMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/invoicein/metadata/states/{id}',
    'group' => 'documents/invoiceins',
    'file' => 'paths/documents/invoiceins/invoicein-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteInvoiceInPosition' => 
  array (
    'operationId' => 'deleteInvoiceInPosition',
    'method' => 'DELETE',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/invoicein/{id}/positions/{positionId}',
    'group' => 'documents/invoiceins',
    'file' => 'paths/documents/invoiceins/invoicein-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'deleteInvoiceInPositionsBatch' => 
  array (
    'operationId' => 'deleteInvoiceInPositionsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'InvoiceInPosition',
    'response_schema' => 'DeleteInfo',
    'response_mode' => 'json',
    'path' => '/entity/invoicein/{id}/positions/delete',
    'group' => 'documents/invoiceins',
    'file' => 'paths/documents/invoiceins/invoicein-positions-delete.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteInvoiceOut' => 
  array (
    'operationId' => 'deleteInvoiceOut',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/invoiceout/{id}',
    'group' => 'documents/invoiceouts',
    'file' => 'paths/documents/invoiceouts/invoiceout-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteInvoiceOutBatch' => 
  array (
    'operationId' => 'deleteInvoiceOutBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'InvoiceOut',
    'response_schema' => 'DeleteInfo',
    'response_mode' => 'json',
    'path' => '/entity/invoiceout/delete',
    'group' => 'documents/invoiceouts',
    'file' => 'paths/documents/invoiceouts/invoiceouts-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteInvoiceOutFile' => 
  array (
    'operationId' => 'deleteInvoiceOutFile',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/invoiceout/{id}/files/{fileId}',
    'group' => 'documents/invoiceouts',
    'file' => 'paths/documents/invoiceouts/invoiceout-file-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
  ),
  'deleteInvoiceOutMetadataAttributeById' => 
  array (
    'operationId' => 'deleteInvoiceOutMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/invoiceout/metadata/attributes/{id}',
    'group' => 'documents/invoiceouts',
    'file' => 'paths/documents/invoiceouts/invoiceout-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteInvoiceOutMetadataStateById' => 
  array (
    'operationId' => 'deleteInvoiceOutMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/invoiceout/metadata/states/{id}',
    'group' => 'documents/invoiceouts',
    'file' => 'paths/documents/invoiceouts/invoiceout-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteInvoiceOutPosition' => 
  array (
    'operationId' => 'deleteInvoiceOutPosition',
    'method' => 'DELETE',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/invoiceout/{id}/positions/{positionId}',
    'group' => 'documents/invoiceouts',
    'file' => 'paths/documents/invoiceouts/invoiceout-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'deleteInvoiceOutPositionsBatch' => 
  array (
    'operationId' => 'deleteInvoiceOutPositionsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'InvoiceOutPosition',
    'response_schema' => 'DeleteInfo',
    'response_mode' => 'json',
    'path' => '/entity/invoiceout/{id}/positions/delete',
    'group' => 'documents/invoiceouts',
    'file' => 'paths/documents/invoiceouts/invoiceout-positions-delete.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteLoss' => 
  array (
    'operationId' => 'deleteLoss',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/loss/{id}',
    'group' => 'documents/losses',
    'file' => 'paths/documents/losses/loss-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteLossBatch' => 
  array (
    'operationId' => 'deleteLossBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Loss',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/loss/delete',
    'group' => 'documents/losses',
    'file' => 'paths/documents/losses/losses-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteLossMetadataAttributeById' => 
  array (
    'operationId' => 'deleteLossMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/loss/metadata/attributes/{id}',
    'group' => 'documents/losses',
    'file' => 'paths/documents/losses/loss-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteLossMetadataStateById' => 
  array (
    'operationId' => 'deleteLossMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/loss/metadata/states/{id}',
    'group' => 'documents/losses',
    'file' => 'paths/documents/losses/loss-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteLossPosition' => 
  array (
    'operationId' => 'deleteLossPosition',
    'method' => 'DELETE',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/loss/{id}/positions/{positionId}',
    'group' => 'documents/losses',
    'file' => 'paths/documents/losses/loss-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'deleteLossPositionsBatch' => 
  array (
    'operationId' => 'deleteLossPositionsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'LossPosition',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/loss/{id}/positions/delete',
    'group' => 'documents/losses',
    'file' => 'paths/documents/losses/loss-positions-delete.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteMove' => 
  array (
    'operationId' => 'deleteMove',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/move/{id}',
    'group' => 'documents/moves',
    'file' => 'paths/documents/moves/move-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteMoveBatch' => 
  array (
    'operationId' => 'deleteMoveBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Move',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/move/delete',
    'group' => 'documents/moves',
    'file' => 'paths/documents/moves/moves-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteMoveFile' => 
  array (
    'operationId' => 'deleteMoveFile',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/move/{id}/files/{fileId}',
    'group' => 'documents/moves',
    'file' => 'paths/documents/moves/move-file-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
  ),
  'deleteMoveMetadataAttributeById' => 
  array (
    'operationId' => 'deleteMoveMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/move/metadata/attributes/{id}',
    'group' => 'documents/moves',
    'file' => 'paths/documents/moves/move-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteMoveMetadataStateById' => 
  array (
    'operationId' => 'deleteMoveMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/move/metadata/states/{id}',
    'group' => 'documents/moves',
    'file' => 'paths/documents/moves/move-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteMovePosition' => 
  array (
    'operationId' => 'deleteMovePosition',
    'method' => 'DELETE',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/move/{id}/positions/{positionId}',
    'group' => 'documents/moves',
    'file' => 'paths/documents/moves/move-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'deleteMovePositionsBatch' => 
  array (
    'operationId' => 'deleteMovePositionsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'MovePosition',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/move/{id}/positions/delete',
    'group' => 'documents/moves',
    'file' => 'paths/documents/moves/move-positions-delete.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteOrganization' => 
  array (
    'operationId' => 'deleteOrganization',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/organization/{id}',
    'group' => 'dictionaries/organizations',
    'file' => 'paths/dictionaries/organizations/organization-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteOrganizationAccount' => 
  array (
    'operationId' => 'deleteOrganizationAccount',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/organization/{id}/accounts/{accountId}',
    'group' => 'dictionaries/organizations',
    'file' => 'paths/dictionaries/organizations/organization-account-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'accountId',
    ),
  ),
  'deleteOrganizationAccountsBatch' => 
  array (
    'operationId' => 'deleteOrganizationAccountsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Account',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/organization/{id}/accounts/delete',
    'group' => 'dictionaries/organizations',
    'file' => 'paths/dictionaries/organizations/organization-accounts-delete.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteOrganizationMetadataAttributeById' => 
  array (
    'operationId' => 'deleteOrganizationMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/organization/metadata/attributes/{id}',
    'group' => 'dictionaries/organizations',
    'file' => 'paths/dictionaries/organizations/organization-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteOrganizationsBatch' => 
  array (
    'operationId' => 'deleteOrganizationsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Organization',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/organization/delete',
    'group' => 'dictionaries/organizations',
    'file' => 'paths/dictionaries/organizations/organizations-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deletePaymentIn' => 
  array (
    'operationId' => 'deletePaymentIn',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/paymentin/{id}',
    'group' => 'documents/paymentins',
    'file' => 'paths/documents/paymentins/paymentin-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deletePaymentInBatch' => 
  array (
    'operationId' => 'deletePaymentInBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'PaymentIn',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/paymentin/delete',
    'group' => 'documents/paymentins',
    'file' => 'paths/documents/paymentins/paymentins-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deletePaymentInFile' => 
  array (
    'operationId' => 'deletePaymentInFile',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/paymentin/{id}/files/{fileId}',
    'group' => 'documents/paymentins',
    'file' => 'paths/documents/paymentins/paymentin-file-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
  ),
  'deletePaymentInMetadataAttributeById' => 
  array (
    'operationId' => 'deletePaymentInMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/paymentin/metadata/attributes/{id}',
    'group' => 'documents/paymentins',
    'file' => 'paths/documents/paymentins/paymentin-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deletePaymentInMetadataStateById' => 
  array (
    'operationId' => 'deletePaymentInMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/paymentin/metadata/states/{id}',
    'group' => 'documents/paymentins',
    'file' => 'paths/documents/paymentins/paymentin-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deletePaymentOut' => 
  array (
    'operationId' => 'deletePaymentOut',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/paymentout/{id}',
    'group' => 'documents/paymentouts',
    'file' => 'paths/documents/paymentouts/paymentout-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deletePaymentOutBatch' => 
  array (
    'operationId' => 'deletePaymentOutBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'PaymentOut',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/paymentout/delete',
    'group' => 'documents/paymentouts',
    'file' => 'paths/documents/paymentouts/paymentouts-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deletePaymentOutFile' => 
  array (
    'operationId' => 'deletePaymentOutFile',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/paymentout/{id}/files/{fileId}',
    'group' => 'documents/paymentouts',
    'file' => 'paths/documents/paymentouts/paymentout-file-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
  ),
  'deletePaymentOutMetadataAttributeById' => 
  array (
    'operationId' => 'deletePaymentOutMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/paymentout/metadata/attributes/{id}',
    'group' => 'documents/paymentouts',
    'file' => 'paths/documents/paymentouts/paymentout-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deletePaymentOutMetadataStateById' => 
  array (
    'operationId' => 'deletePaymentOutMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/paymentout/metadata/states/{id}',
    'group' => 'documents/paymentouts',
    'file' => 'paths/documents/paymentouts/paymentout-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deletePersonalDiscount' => 
  array (
    'operationId' => 'deletePersonalDiscount',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/personaldiscount/{id}',
    'group' => 'dictionaries/discounts',
    'file' => 'paths/dictionaries/discounts/personaldiscount-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deletePrepaymentReturn' => 
  array (
    'operationId' => 'deletePrepaymentReturn',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/prepaymentreturn/{id}',
    'group' => 'documents/prepaymentreturns',
    'file' => 'paths/documents/prepaymentreturns/prepaymentreturn-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deletePrepaymentReturnMetadataAttributeById' => 
  array (
    'operationId' => 'deletePrepaymentReturnMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/prepaymentreturn/metadata/attributes/{id}',
    'group' => 'documents/prepaymentreturns',
    'file' => 'paths/documents/prepaymentreturns/prepaymentreturn-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deletePrepaymentReturnMetadataStateById' => 
  array (
    'operationId' => 'deletePrepaymentReturnMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/prepaymentreturn/metadata/states/{id}',
    'group' => 'documents/prepaymentreturns',
    'file' => 'paths/documents/prepaymentreturns/prepaymentreturn-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteProcessing' => 
  array (
    'operationId' => 'deleteProcessing',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/processing/{id}',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteProcessingBatch' => 
  array (
    'operationId' => 'deleteProcessingBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Processing',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/processing/delete',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processings-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteProcessingFile' => 
  array (
    'operationId' => 'deleteProcessingFile',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/processing/{id}/files/{fileId}',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-file-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
  ),
  'deleteProcessingMaterial' => 
  array (
    'operationId' => 'deleteProcessingMaterial',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/processing/{id}/materials/{positionId}',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-material-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'deleteProcessingMaterialsBatch' => 
  array (
    'operationId' => 'deleteProcessingMaterialsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'ProcessingMaterial',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/processing/{id}/materials/delete',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-materials-delete.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteProcessingMetadataAttributeById' => 
  array (
    'operationId' => 'deleteProcessingMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/processing/metadata/attributes/{id}',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteProcessingMetadataStateById' => 
  array (
    'operationId' => 'deleteProcessingMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/processing/metadata/states/{id}',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteProcessingOrder' => 
  array (
    'operationId' => 'deleteProcessingOrder',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/processingorder/{id}',
    'group' => 'documents/processingorders',
    'file' => 'paths/documents/processingorders/processingorder-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteProcessingOrderBatch' => 
  array (
    'operationId' => 'deleteProcessingOrderBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'ProcessingOrder',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/processingorder/delete',
    'group' => 'documents/processingorders',
    'file' => 'paths/documents/processingorders/processingorders-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteProcessingOrderFile' => 
  array (
    'operationId' => 'deleteProcessingOrderFile',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/processingorder/{id}/files/{fileId}',
    'group' => 'documents/processingorders',
    'file' => 'paths/documents/processingorders/processingorder-file-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
  ),
  'deleteProcessingOrderMetadataAttributeById' => 
  array (
    'operationId' => 'deleteProcessingOrderMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/processingorder/metadata/attributes/{id}',
    'group' => 'documents/processingorders',
    'file' => 'paths/documents/processingorders/processingorder-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteProcessingOrderMetadataStateById' => 
  array (
    'operationId' => 'deleteProcessingOrderMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/processingorder/metadata/states/{id}',
    'group' => 'documents/processingorders',
    'file' => 'paths/documents/processingorders/processingorder-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteProcessingOrderPosition' => 
  array (
    'operationId' => 'deleteProcessingOrderPosition',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/processingorder/{id}/positions/{positionId}',
    'group' => 'documents/processingorders',
    'file' => 'paths/documents/processingorders/processingorder-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'deleteProcessingOrderPositionsBatch' => 
  array (
    'operationId' => 'deleteProcessingOrderPositionsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'ProcessingOrderPosition',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/processingorder/{id}/positions/delete',
    'group' => 'documents/processingorders',
    'file' => 'paths/documents/processingorders/processingorder-positions-delete.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteProcessingPlan' => 
  array (
    'operationId' => 'deleteProcessingPlan',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/processingplan/{id}',
    'group' => 'dictionaries/processingplans',
    'file' => 'paths/dictionaries/processingplans/processingplan-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteProcessingPlanFolder' => 
  array (
    'operationId' => 'deleteProcessingPlanFolder',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/processingplanfolder/{id}',
    'group' => 'dictionaries/processingPlanFolders',
    'file' => 'paths/dictionaries/processingPlanFolders/processingplanfolders-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteProcessingPlanFoldersBatch' => 
  array (
    'operationId' => 'deleteProcessingPlanFoldersBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'ProcessingPlanFolder',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/processingplanfolder/delete',
    'group' => 'dictionaries/processingPlanFolders',
    'file' => 'paths/dictionaries/processingPlanFolders/processingplanfolders-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteProcessingPlanMaterial' => 
  array (
    'operationId' => 'deleteProcessingPlanMaterial',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/processingplan/{id}/materials/{positionId}',
    'group' => 'dictionaries/processingplans',
    'file' => 'paths/dictionaries/processingplans/processingplan-material-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'deleteProcessingPlanMaterialsBatch' => 
  array (
    'operationId' => 'deleteProcessingPlanMaterialsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'ProcessingPlanMaterial',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/processingplan/{id}/materials/delete',
    'group' => 'dictionaries/processingplans',
    'file' => 'paths/dictionaries/processingplans/processingplan-materials-delete.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteProcessingPlanMetadataAttributeById' => 
  array (
    'operationId' => 'deleteProcessingPlanMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/processingplan/metadata/attributes/{id}',
    'group' => 'dictionaries/processingplans',
    'file' => 'paths/dictionaries/processingplans/processingplan-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteProcessingPlanProduct' => 
  array (
    'operationId' => 'deleteProcessingPlanProduct',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/processingplan/{id}/products/{positionId}',
    'group' => 'dictionaries/processingplans',
    'file' => 'paths/dictionaries/processingplans/processingplan-product-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'deleteProcessingPlanProductsBatch' => 
  array (
    'operationId' => 'deleteProcessingPlanProductsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'ProcessingPlanProduct',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/processingplan/{id}/products/delete',
    'group' => 'dictionaries/processingplans',
    'file' => 'paths/dictionaries/processingplans/processingplan-products-delete.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteProcessingPlansBatch' => 
  array (
    'operationId' => 'deleteProcessingPlansBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'ProcessingPlan',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/processingplan/delete',
    'group' => 'dictionaries/processingplans',
    'file' => 'paths/dictionaries/processingplans/processingplans-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteProcessingProcess' => 
  array (
    'operationId' => 'deleteProcessingProcess',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/processingprocess/{id}',
    'group' => 'dictionaries/processingprocesses',
    'file' => 'paths/dictionaries/processingprocesses/processingprocess-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteProcessingProcessPosition' => 
  array (
    'operationId' => 'deleteProcessingProcessPosition',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/processingprocess/{id}/positions/{positionId}',
    'group' => 'dictionaries/processingprocesses',
    'file' => 'paths/dictionaries/processingprocesses/processingprocess-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'deleteProcessingProcessPositionsBatch' => 
  array (
    'operationId' => 'deleteProcessingProcessPositionsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'ProcessingProcessPosition',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/processingprocess/{id}/positions/delete',
    'group' => 'dictionaries/processingprocesses',
    'file' => 'paths/dictionaries/processingprocesses/processingprocess-positions-delete.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteProcessingProcessesBatch' => 
  array (
    'operationId' => 'deleteProcessingProcessesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'ProcessingProcess',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/processingprocess/delete',
    'group' => 'dictionaries/processingprocesses',
    'file' => 'paths/dictionaries/processingprocesses/processingprocesses-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteProcessingProduct' => 
  array (
    'operationId' => 'deleteProcessingProduct',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/processing/{id}/products/{positionId}',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-product-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'deleteProcessingProductsBatch' => 
  array (
    'operationId' => 'deleteProcessingProductsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'ProcessingProduct',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/processing/{id}/products/delete',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-products-delete.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteProcessingStage' => 
  array (
    'operationId' => 'deleteProcessingStage',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/processingstage/{id}',
    'group' => 'dictionaries/processingstages',
    'file' => 'paths/dictionaries/processingstages/processingstage-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteProcessingStagesBatch' => 
  array (
    'operationId' => 'deleteProcessingStagesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'ProcessingStage',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/processingstage/delete',
    'group' => 'dictionaries/processingstages',
    'file' => 'paths/dictionaries/processingstages/processingstages-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteProduct' => 
  array (
    'operationId' => 'deleteProduct',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/product/{id}',
    'group' => 'dictionaries/products',
    'file' => 'paths/dictionaries/products/product-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteProductFile' => 
  array (
    'operationId' => 'deleteProductFile',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/product/{id}/files/{fileId}',
    'group' => 'dictionaries/products',
    'file' => 'paths/dictionaries/products/product-file-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
  ),
  'deleteProductFolder' => 
  array (
    'operationId' => 'deleteProductFolder',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/productfolder/{id}',
    'group' => 'dictionaries/productFolders',
    'file' => 'paths/dictionaries/productFolders/productFolders-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteProductFoldersBatch' => 
  array (
    'operationId' => 'deleteProductFoldersBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'ProductFolder',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/productfolder/delete',
    'group' => 'dictionaries/productFolders',
    'file' => 'paths/dictionaries/productFolders/productFolders-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteProductImage' => 
  array (
    'operationId' => 'deleteProductImage',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/product/{id}/images/{imageId}',
    'group' => 'dictionaries/products',
    'file' => 'paths/dictionaries/products/product-image-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'imageId',
    ),
  ),
  'deleteProductImages' => 
  array (
    'operationId' => 'deleteProductImages',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Meta',
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/product/{id}/images/delete',
    'group' => 'dictionaries/products',
    'file' => 'paths/dictionaries/products/product-images-delete.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteProductStoreBalance' => 
  array (
    'operationId' => 'deleteProductStoreBalance',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/product/{id}/storebalances/{storeBalanceId}',
    'group' => 'dictionaries/products',
    'file' => 'paths/dictionaries/products/product-storebalance-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'storeBalanceId',
    ),
  ),
  'deleteProductStoreBalances' => 
  array (
    'operationId' => 'deleteProductStoreBalances',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Meta',
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/product/{id}/storebalances/delete',
    'group' => 'dictionaries/products',
    'file' => 'paths/dictionaries/products/product-storebalances-delete.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteProductsBatch' => 
  array (
    'operationId' => 'deleteProductsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Product',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/product/delete',
    'group' => 'dictionaries/products',
    'file' => 'paths/dictionaries/products/products-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteProject' => 
  array (
    'operationId' => 'deleteProject',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/project/{id}',
    'group' => 'dictionaries/projects',
    'file' => 'paths/dictionaries/projects/project-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteProjectMetadataAttribute' => 
  array (
    'operationId' => 'deleteProjectMetadataAttribute',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/project/metadata/attributes/{id}',
    'group' => 'dictionaries/projects',
    'file' => 'paths/dictionaries/projects/project-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteProjectsBatch' => 
  array (
    'operationId' => 'deleteProjectsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Project',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/project/delete',
    'group' => 'dictionaries/projects',
    'file' => 'paths/dictionaries/projects/projects-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deletePurchaseOrder' => 
  array (
    'operationId' => 'deletePurchaseOrder',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/purchaseorder/{id}',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorder-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deletePurchaseOrderBatch' => 
  array (
    'operationId' => 'deletePurchaseOrderBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'PurchaseOrder',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/purchaseorder/delete',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorders-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deletePurchaseOrderMetadataAttributeById' => 
  array (
    'operationId' => 'deletePurchaseOrderMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/purchaseorder/metadata/attributes/{id}',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorder-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deletePurchaseOrderMetadataStateById' => 
  array (
    'operationId' => 'deletePurchaseOrderMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/purchaseorder/metadata/states/{id}',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorder-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deletePurchaseOrderNote' => 
  array (
    'operationId' => 'deletePurchaseOrderNote',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/purchaseorder/{id}/notes/{noteId}',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorder-note-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'noteId',
    ),
  ),
  'deletePurchaseOrderPosition' => 
  array (
    'operationId' => 'deletePurchaseOrderPosition',
    'method' => 'DELETE',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/purchaseorder/{id}/positions/{positionId}',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorder-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'deletePurchaseOrderPositionsBatch' => 
  array (
    'operationId' => 'deletePurchaseOrderPositionsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'PurchaseOrderPosition',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/purchaseorder/{id}/positions/delete',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorder-positions-delete.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deletePurchaseReturn' => 
  array (
    'operationId' => 'deletePurchaseReturn',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/purchasereturn/{id}',
    'group' => 'documents/purchasereturns',
    'file' => 'paths/documents/purchasereturns/purchasereturn-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deletePurchaseReturnBatch' => 
  array (
    'operationId' => 'deletePurchaseReturnBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'PurchaseReturn',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/purchasereturn/delete',
    'group' => 'documents/purchasereturns',
    'file' => 'paths/documents/purchasereturns/purchasereturns-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deletePurchaseReturnFile' => 
  array (
    'operationId' => 'deletePurchaseReturnFile',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/purchasereturn/{id}/files/{fileId}',
    'group' => 'documents/purchasereturns',
    'file' => 'paths/documents/purchasereturns/purchasereturn-file-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
  ),
  'deletePurchaseReturnMetadataAttributeById' => 
  array (
    'operationId' => 'deletePurchaseReturnMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/purchasereturn/metadata/attributes/{id}',
    'group' => 'documents/purchasereturns',
    'file' => 'paths/documents/purchasereturns/purchasereturn-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deletePurchaseReturnMetadataStateById' => 
  array (
    'operationId' => 'deletePurchaseReturnMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/purchasereturn/metadata/states/{id}',
    'group' => 'documents/purchasereturns',
    'file' => 'paths/documents/purchasereturns/purchasereturn-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deletePurchaseReturnPosition' => 
  array (
    'operationId' => 'deletePurchaseReturnPosition',
    'method' => 'DELETE',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/purchasereturn/{id}/positions/{positionId}',
    'group' => 'documents/purchasereturns',
    'file' => 'paths/documents/purchasereturns/purchasereturn-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'deletePurchaseReturnPositions' => 
  array (
    'operationId' => 'deletePurchaseReturnPositions',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'PurchaseReturnPosition',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/purchasereturn/{id}/positions/delete',
    'group' => 'documents/purchasereturns',
    'file' => 'paths/documents/purchasereturns/purchasereturn-positions-delete.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteRetailDemand' => 
  array (
    'operationId' => 'deleteRetailDemand',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/retaildemand/{id}',
    'group' => 'documents/retaildemands',
    'file' => 'paths/documents/retaildemands/retaildemand-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteRetailDemandBatch' => 
  array (
    'operationId' => 'deleteRetailDemandBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'RetailDemand',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/retaildemand/delete',
    'group' => 'documents/retaildemands',
    'file' => 'paths/documents/retaildemands/retaildemands-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteRetailDemandMetadataAttributeById' => 
  array (
    'operationId' => 'deleteRetailDemandMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/retaildemand/metadata/attributes/{id}',
    'group' => 'documents/retaildemands',
    'file' => 'paths/documents/retaildemands/retaildemand-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteRetailDemandMetadataStateById' => 
  array (
    'operationId' => 'deleteRetailDemandMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/retaildemand/metadata/states/{id}',
    'group' => 'documents/retaildemands',
    'file' => 'paths/documents/retaildemands/retaildemand-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteRetailDemandPosition' => 
  array (
    'operationId' => 'deleteRetailDemandPosition',
    'method' => 'DELETE',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/retaildemand/{id}/positions/{positionId}',
    'group' => 'documents/retaildemands',
    'file' => 'paths/documents/retaildemands/retaildemand-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'deleteRetailDemandPositionsBatch' => 
  array (
    'operationId' => 'deleteRetailDemandPositionsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'RetailDemandPosition',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/retaildemand/{id}/positions/delete',
    'group' => 'documents/retaildemands',
    'file' => 'paths/documents/retaildemands/retaildemand-positions-delete.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteRetailDrawerCashIn' => 
  array (
    'operationId' => 'deleteRetailDrawerCashIn',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/retaildrawercashin/{id}',
    'group' => 'documents/retaildrawercashins',
    'file' => 'paths/documents/retaildrawercashins/retaildrawercashin-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteRetailDrawerCashInBatch' => 
  array (
    'operationId' => 'deleteRetailDrawerCashInBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'RetailDrawerCashIn',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashin/delete',
    'group' => 'documents/retaildrawercashins',
    'file' => 'paths/documents/retaildrawercashins/retaildrawercashins-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteRetailDrawerCashInFile' => 
  array (
    'operationId' => 'deleteRetailDrawerCashInFile',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/retaildrawercashin/{id}/files/{fileId}',
    'group' => 'documents/retaildrawercashins',
    'file' => 'paths/documents/retaildrawercashins/retaildrawercashin-file-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
  ),
  'deleteRetailDrawerCashInMetadataAttributeById' => 
  array (
    'operationId' => 'deleteRetailDrawerCashInMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/retaildrawercashin/metadata/attributes/{id}',
    'group' => 'documents/retaildrawercashins',
    'file' => 'paths/documents/retaildrawercashins/retaildrawercashin-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteRetailDrawerCashInMetadataStateById' => 
  array (
    'operationId' => 'deleteRetailDrawerCashInMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/retaildrawercashin/metadata/states/{id}',
    'group' => 'documents/retaildrawercashins',
    'file' => 'paths/documents/retaildrawercashins/retaildrawercashin-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteRetailDrawerCashOut' => 
  array (
    'operationId' => 'deleteRetailDrawerCashOut',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/retaildrawercashout/{id}',
    'group' => 'documents/retaildrawercashouts',
    'file' => 'paths/documents/retaildrawercashouts/retaildrawercashout-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteRetailDrawerCashOutBatch' => 
  array (
    'operationId' => 'deleteRetailDrawerCashOutBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'RetailDrawerCashOut',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashout/delete',
    'group' => 'documents/retaildrawercashouts',
    'file' => 'paths/documents/retaildrawercashouts/retaildrawercashouts-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteRetailDrawerCashOutFile' => 
  array (
    'operationId' => 'deleteRetailDrawerCashOutFile',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/retaildrawercashout/{id}/files/{fileId}',
    'group' => 'documents/retaildrawercashouts',
    'file' => 'paths/documents/retaildrawercashouts/retaildrawercashout-file-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
  ),
  'deleteRetailDrawerCashOutMetadataAttributeById' => 
  array (
    'operationId' => 'deleteRetailDrawerCashOutMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/retaildrawercashout/metadata/attributes/{id}',
    'group' => 'documents/retaildrawercashouts',
    'file' => 'paths/documents/retaildrawercashouts/retaildrawercashout-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteRetailDrawerCashOutMetadataStateById' => 
  array (
    'operationId' => 'deleteRetailDrawerCashOutMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/retaildrawercashout/metadata/states/{id}',
    'group' => 'documents/retaildrawercashouts',
    'file' => 'paths/documents/retaildrawercashouts/retaildrawercashout-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteRetailSalesReturn' => 
  array (
    'operationId' => 'deleteRetailSalesReturn',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/retailsalesreturn/{id}',
    'group' => 'documents/retailsalesreturns',
    'file' => 'paths/documents/retailsalesreturns/retailsalesreturn-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteRetailSalesReturnMetadataAttributeById' => 
  array (
    'operationId' => 'deleteRetailSalesReturnMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/retailsalesreturn/metadata/attributes/{id}',
    'group' => 'documents/retailsalesreturns',
    'file' => 'paths/documents/retailsalesreturns/retailsalesreturn-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteRetailSalesReturnMetadataStateById' => 
  array (
    'operationId' => 'deleteRetailSalesReturnMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/retailsalesreturn/metadata/states/{id}',
    'group' => 'documents/retailsalesreturns',
    'file' => 'paths/documents/retailsalesreturns/retailsalesreturn-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteRetailSalesReturnPosition' => 
  array (
    'operationId' => 'deleteRetailSalesReturnPosition',
    'method' => 'DELETE',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/retailsalesreturn/{id}/positions/{positionId}',
    'group' => 'documents/retailsalesreturns',
    'file' => 'paths/documents/retailsalesreturns/retailsalesreturn-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'deleteRetailSalesReturnPositionsBatch' => 
  array (
    'operationId' => 'deleteRetailSalesReturnPositionsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'RetailSalesReturnPosition',
    'response_schema' => 'DeleteInfo',
    'response_mode' => 'json',
    'path' => '/entity/retailsalesreturn/{id}/positions/delete',
    'group' => 'documents/retailsalesreturns',
    'file' => 'paths/documents/retailsalesreturns/retailsalesreturn-positions-delete.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteRetailShift' => 
  array (
    'operationId' => 'deleteRetailShift',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/retailshift/{id}',
    'group' => 'documents/retailshifts',
    'file' => 'paths/documents/retailshifts/retailshift-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteRetailShiftBatch' => 
  array (
    'operationId' => 'deleteRetailShiftBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'RetailShift',
    'response_schema' => 'DeleteInfo',
    'response_mode' => 'json',
    'path' => '/entity/retailshift/delete',
    'group' => 'documents/retailshifts',
    'file' => 'paths/documents/retailshifts/retailshifts-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteRetailShiftMetadataAttributeById' => 
  array (
    'operationId' => 'deleteRetailShiftMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/retailshift/metadata/attributes/{id}',
    'group' => 'documents/retailshifts',
    'file' => 'paths/documents/retailshifts/retailshift-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteRetailStore' => 
  array (
    'operationId' => 'deleteRetailStore',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/retailstore/{id}',
    'group' => 'dictionaries/retailstores',
    'file' => 'paths/dictionaries/retailstores/retailstore-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteRetailStoresBatch' => 
  array (
    'operationId' => 'deleteRetailStoresBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'RetailStore',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/retailstore/delete',
    'group' => 'dictionaries/retailstores',
    'file' => 'paths/dictionaries/retailstores/retailstores-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteSalesChannel' => 
  array (
    'operationId' => 'deleteSalesChannel',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/saleschannel/{id}',
    'group' => 'dictionaries/saleschannels',
    'file' => 'paths/dictionaries/saleschannels/saleschannel-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteSalesChannelsBatch' => 
  array (
    'operationId' => 'deleteSalesChannelsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'SalesChannel',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/saleschannel/delete',
    'group' => 'dictionaries/saleschannels',
    'file' => 'paths/dictionaries/saleschannels/saleschannels-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteSalesReturn' => 
  array (
    'operationId' => 'deleteSalesReturn',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/salesreturn/{id}',
    'group' => 'documents/salesreturns',
    'file' => 'paths/documents/salesreturns/salesreturn-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteSalesReturnBatch' => 
  array (
    'operationId' => 'deleteSalesReturnBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'SalesReturn',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/salesreturn/delete',
    'group' => 'documents/salesreturns',
    'file' => 'paths/documents/salesreturns/salesreturns-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteSalesReturnMetadataAttributeById' => 
  array (
    'operationId' => 'deleteSalesReturnMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/salesreturn/metadata/attributes/{id}',
    'group' => 'documents/salesreturns',
    'file' => 'paths/documents/salesreturns/salesreturn-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteSalesReturnMetadataStateById' => 
  array (
    'operationId' => 'deleteSalesReturnMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/salesreturn/metadata/states/{id}',
    'group' => 'documents/salesreturns',
    'file' => 'paths/documents/salesreturns/salesreturn-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteSalesReturnPosition' => 
  array (
    'operationId' => 'deleteSalesReturnPosition',
    'method' => 'DELETE',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/salesreturn/{id}/positions/{positionId}',
    'group' => 'documents/salesreturns',
    'file' => 'paths/documents/salesreturns/salesreturn-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'deleteSalesReturnPositionsBatch' => 
  array (
    'operationId' => 'deleteSalesReturnPositionsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'SalesReturnPosition',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/salesreturn/{id}/positions/delete',
    'group' => 'documents/salesreturns',
    'file' => 'paths/documents/salesreturns/salesreturn-positions-delete.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteService' => 
  array (
    'operationId' => 'deleteService',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/service/{id}',
    'group' => 'dictionaries/services',
    'file' => 'paths/dictionaries/services/service-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteServiceFile' => 
  array (
    'operationId' => 'deleteServiceFile',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/service/{id}/files/{fileId}',
    'group' => 'dictionaries/services',
    'file' => 'paths/dictionaries/services/service-file-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
  ),
  'deleteServicesBatch' => 
  array (
    'operationId' => 'deleteServicesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Service',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/service/delete',
    'group' => 'dictionaries/services',
    'file' => 'paths/dictionaries/services/services-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteSpecialPriceDiscount' => 
  array (
    'operationId' => 'deleteSpecialPriceDiscount',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/specialpricediscount/{id}',
    'group' => 'dictionaries/discounts',
    'file' => 'paths/dictionaries/discounts/specialpricediscount-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteStore' => 
  array (
    'operationId' => 'deleteStore',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/store/{id}',
    'group' => 'dictionaries/stores',
    'file' => 'paths/dictionaries/stores/store-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteStoreSlot' => 
  array (
    'operationId' => 'deleteStoreSlot',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/store/{storeId}/slots/{id}',
    'group' => 'dictionaries/stores',
    'file' => 'paths/dictionaries/stores/store-slot-by-id.yaml',
    'path_params' => 
    array (
      0 => 'storeId',
      1 => 'id',
    ),
  ),
  'deleteStoreSlotsBatch' => 
  array (
    'operationId' => 'deleteStoreSlotsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'StoreSlot',
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/store/{storeId}/slots/delete',
    'group' => 'dictionaries/stores',
    'file' => 'paths/dictionaries/stores/store-slots-delete.yaml',
    'path_params' => 
    array (
      0 => 'storeId',
    ),
  ),
  'deleteStoreZone' => 
  array (
    'operationId' => 'deleteStoreZone',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/store/{storeId}/zones/{id}',
    'group' => 'dictionaries/stores',
    'file' => 'paths/dictionaries/stores/store-zone-by-id.yaml',
    'path_params' => 
    array (
      0 => 'storeId',
      1 => 'id',
    ),
  ),
  'deleteStoreZonesBatch' => 
  array (
    'operationId' => 'deleteStoreZonesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'StoreZone',
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/store/{storeId}/zones/delete',
    'group' => 'dictionaries/stores',
    'file' => 'paths/dictionaries/stores/store-zones-delete.yaml',
    'path_params' => 
    array (
      0 => 'storeId',
    ),
  ),
  'deleteStoresBatch' => 
  array (
    'operationId' => 'deleteStoresBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Store',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/store/delete',
    'group' => 'dictionaries/stores',
    'file' => 'paths/dictionaries/stores/stores-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteSupply' => 
  array (
    'operationId' => 'deleteSupply',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/supply/{id}',
    'group' => 'documents/supplies',
    'file' => 'paths/documents/supplies/supply-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteSupplyBatch' => 
  array (
    'operationId' => 'deleteSupplyBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Supply',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/supply/delete',
    'group' => 'documents/supplies',
    'file' => 'paths/documents/supplies/supplies-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteSupplyFile' => 
  array (
    'operationId' => 'deleteSupplyFile',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/supply/{id}/files/{fileId}',
    'group' => 'documents/supplies',
    'file' => 'paths/documents/supplies/supply-file-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
  ),
  'deleteSupplyMetadataAttributeById' => 
  array (
    'operationId' => 'deleteSupplyMetadataAttributeById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/supply/metadata/attributes/{id}',
    'group' => 'documents/supplies',
    'file' => 'paths/documents/supplies/supply-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteSupplyMetadataStateById' => 
  array (
    'operationId' => 'deleteSupplyMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/supply/metadata/states/{id}',
    'group' => 'documents/supplies',
    'file' => 'paths/documents/supplies/supply-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteSupplyPosition' => 
  array (
    'operationId' => 'deleteSupplyPosition',
    'method' => 'DELETE',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/supply/{id}/positions/{positionId}',
    'group' => 'documents/supplies',
    'file' => 'paths/documents/supplies/supply-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'deleteSupplyPositions' => 
  array (
    'operationId' => 'deleteSupplyPositions',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'SupplyPosition',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/supply/{id}/positions/delete',
    'group' => 'documents/supplies',
    'file' => 'paths/documents/supplies/supply-positions-delete.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteTask' => 
  array (
    'operationId' => 'deleteTask',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/task/{id}',
    'group' => 'dictionaries/tasks',
    'file' => 'paths/dictionaries/tasks/task-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteTaskMetadataStateById' => 
  array (
    'operationId' => 'deleteTaskMetadataStateById',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/task/metadata/states/{id}',
    'group' => 'dictionaries/tasks',
    'file' => 'paths/dictionaries/tasks/task-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteTaskNote' => 
  array (
    'operationId' => 'deleteTaskNote',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/task/{id}/notes/{noteId}',
    'group' => 'dictionaries/tasks',
    'file' => 'paths/dictionaries/tasks/task-note-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'noteId',
    ),
  ),
  'deleteTaskNotesBatch' => 
  array (
    'operationId' => 'deleteTaskNotesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'TaskNote',
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/task/{id}/notes/delete',
    'group' => 'dictionaries/tasks',
    'file' => 'paths/dictionaries/tasks/task-notes-delete.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteTasksBatch' => 
  array (
    'operationId' => 'deleteTasksBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Task',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/task/delete',
    'group' => 'dictionaries/tasks',
    'file' => 'paths/dictionaries/tasks/tasks-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteTaxRate' => 
  array (
    'operationId' => 'deleteTaxRate',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/taxrate/{id}',
    'group' => 'dictionaries/taxrates',
    'file' => 'paths/dictionaries/taxrates/taxrate-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteTaxRatesBatch' => 
  array (
    'operationId' => 'deleteTaxRatesBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'TaxRate',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/taxrate/delete',
    'group' => 'dictionaries/taxrates',
    'file' => 'paths/dictionaries/taxrates/taxrates-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteUom' => 
  array (
    'operationId' => 'deleteUom',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/uom/{id}',
    'group' => 'dictionaries/uoms',
    'file' => 'paths/dictionaries/uoms/uom-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteUomsBatch' => 
  array (
    'operationId' => 'deleteUomsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Uom',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/uom/delete',
    'group' => 'dictionaries/uoms',
    'file' => 'paths/dictionaries/uoms/uoms-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteVariant' => 
  array (
    'operationId' => 'deleteVariant',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/variant/{id}',
    'group' => 'dictionaries/variants',
    'file' => 'paths/dictionaries/variants/variant-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteVariantsBatch' => 
  array (
    'operationId' => 'deleteVariantsBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Variant',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/variant/delete',
    'group' => 'dictionaries/variants',
    'file' => 'paths/dictionaries/variants/variants-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteWebhook' => 
  array (
    'operationId' => 'deleteWebhook',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/webhook/{id}',
    'group' => 'dictionaries/webhooks',
    'file' => 'paths/dictionaries/webhooks/webhook-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteWebhookStock' => 
  array (
    'operationId' => 'deleteWebhookStock',
    'method' => 'DELETE',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/webhookstock/{id}',
    'group' => 'dictionaries/webhookstocks',
    'file' => 'paths/dictionaries/webhookstocks/webhookstock-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'deleteWebhookStocksBatch' => 
  array (
    'operationId' => 'deleteWebhookStocksBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'WebhookStock',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/webhookstock/delete',
    'group' => 'dictionaries/webhookstocks',
    'file' => 'paths/dictionaries/webhookstocks/webhookstocks-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'deleteWebhooksBatch' => 
  array (
    'operationId' => 'deleteWebhooksBatch',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Webhook',
    'response_schema' => 'DeleteRowResult',
    'response_mode' => 'json',
    'path' => '/entity/webhook/delete',
    'group' => 'dictionaries/webhooks',
    'file' => 'paths/dictionaries/webhooks/webhooks-delete.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getAccumulationDiscountById' => 
  array (
    'operationId' => 'getAccumulationDiscountById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AccumulationDiscount',
    'response_mode' => 'json',
    'path' => '/entity/accumulationdiscount/{id}',
    'group' => 'dictionaries/discounts',
    'file' => 'paths/dictionaries/discounts/accumulationdiscount-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getAssortment' => 
  array (
    'operationId' => 'getAssortment',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'groupBy',
      3 => 'limit',
      4 => 'offset',
      5 => 'order',
      6 => 'quantityMode',
      7 => 'search',
      8 => 'stockMode',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AssortmentList',
    'response_mode' => 'json',
    'path' => '/entity/assortment',
    'group' => 'dictionaries/assortments',
    'file' => 'paths/dictionaries/assortments/assortments.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getAssortmentSettings' => 
  array (
    'operationId' => 'getAssortmentSettings',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AssortmentSettings',
    'response_mode' => 'json',
    'path' => '/entity/assortment/settings',
    'group' => 'dictionaries/assortments',
    'file' => 'paths/dictionaries/assortments/assortments-settings.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getBonusProgramById' => 
  array (
    'operationId' => 'getBonusProgramById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'BonusProgram',
    'response_mode' => 'json',
    'path' => '/entity/bonusprogram/{id}',
    'group' => 'dictionaries/bonusprograms',
    'file' => 'paths/dictionaries/bonusprograms/bonusprogram-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getBonusPrograms' => 
  array (
    'operationId' => 'getBonusPrograms',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
      5 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'BonusProgramList',
    'response_mode' => 'json',
    'path' => '/entity/bonusprogram',
    'group' => 'dictionaries/bonusprograms',
    'file' => 'paths/dictionaries/bonusprograms/bonusprograms.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getBonusTransactionById' => 
  array (
    'operationId' => 'getBonusTransactionById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'BonusTransaction',
    'response_mode' => 'json',
    'path' => '/entity/bonustransaction/{id}',
    'group' => 'dictionaries/bonustransactions',
    'file' => 'paths/dictionaries/bonustransactions/bonustransaction-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getBonusTransactions' => 
  array (
    'operationId' => 'getBonusTransactions',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
      5 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'BonusTransaction',
    'response_mode' => 'json',
    'path' => '/entity/bonustransaction',
    'group' => 'dictionaries/bonustransactions',
    'file' => 'paths/dictionaries/bonustransactions/bonustransactions.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getBundleById' => 
  array (
    'operationId' => 'getBundleById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'Bundle',
    'response_mode' => 'json',
    'path' => '/entity/bundle/{id}',
    'group' => 'dictionaries/bundles',
    'file' => 'paths/dictionaries/bundles/bundle-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getBundleComponentById' => 
  array (
    'operationId' => 'getBundleComponentById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'BundleComponent',
    'response_mode' => 'json',
    'path' => '/entity/bundle/{id}/components/{componentId}',
    'group' => 'dictionaries/bundles',
    'file' => 'paths/dictionaries/bundles/bundle-component-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'componentId',
    ),
  ),
  'getBundleComponents' => 
  array (
    'operationId' => 'getBundleComponents',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
      5 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'BundleComponent',
    'response_mode' => 'json',
    'path' => '/entity/bundle/{id}/components',
    'group' => 'dictionaries/bundles',
    'file' => 'paths/dictionaries/bundles/bundle-components.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getBundles' => 
  array (
    'operationId' => 'getBundles',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
      5 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'BundleList',
    'response_mode' => 'json',
    'path' => '/entity/bundle',
    'group' => 'dictionaries/bundles',
    'file' => 'paths/dictionaries/bundles/bundles.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getCashInById' => 
  array (
    'operationId' => 'getCashInById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'CashIn',
    'response_mode' => 'json',
    'path' => '/entity/cashin/{id}',
    'group' => 'documents/cashins',
    'file' => 'paths/documents/cashins/cashin-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getCashInList' => 
  array (
    'operationId' => 'getCashInList',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'limit',
      2 => 'offset',
      3 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'CashInList',
    'response_mode' => 'json',
    'path' => '/entity/cashin',
    'group' => 'documents/cashins',
    'file' => 'paths/documents/cashins/cashins.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getCashInMetadata' => 
  array (
    'operationId' => 'getCashInMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/cashin/metadata',
    'group' => 'documents/cashins',
    'file' => 'paths/documents/cashins/cashin-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getCashInMetadataAttribute' => 
  array (
    'operationId' => 'getCashInMetadataAttribute',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/cashin/metadata/attributes',
    'group' => 'documents/cashins',
    'file' => 'paths/documents/cashins/cashin-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getCashInMetadataAttributeById' => 
  array (
    'operationId' => 'getCashInMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/cashin/metadata/attributes/{id}',
    'group' => 'documents/cashins',
    'file' => 'paths/documents/cashins/cashin-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getCashInMetadataStateById' => 
  array (
    'operationId' => 'getCashInMetadataStateById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/cashin/metadata/states/{id}',
    'group' => 'documents/cashins',
    'file' => 'paths/documents/cashins/cashin-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getCashInTemplate' => 
  array (
    'operationId' => 'getCashInTemplate',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'CashIn',
    'response_mode' => 'json',
    'path' => '/entity/cashin/new',
    'group' => 'documents/cashins',
    'file' => 'paths/documents/cashins/cashin-new.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getCashOutById' => 
  array (
    'operationId' => 'getCashOutById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'CashOut',
    'response_mode' => 'json',
    'path' => '/entity/cashout/{id}',
    'group' => 'documents/cashouts',
    'file' => 'paths/documents/cashouts/cashout-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getCashOutList' => 
  array (
    'operationId' => 'getCashOutList',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'limit',
      2 => 'offset',
      3 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'CashOutList',
    'response_mode' => 'json',
    'path' => '/entity/cashout',
    'group' => 'documents/cashouts',
    'file' => 'paths/documents/cashouts/cashouts.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getCashOutMetadata' => 
  array (
    'operationId' => 'getCashOutMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/cashout/metadata',
    'group' => 'documents/cashouts',
    'file' => 'paths/documents/cashouts/cashout-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getCashOutMetadataAttribute' => 
  array (
    'operationId' => 'getCashOutMetadataAttribute',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/cashout/metadata/attributes',
    'group' => 'documents/cashouts',
    'file' => 'paths/documents/cashouts/cashout-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getCashOutMetadataAttributeById' => 
  array (
    'operationId' => 'getCashOutMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/cashout/metadata/attributes/{id}',
    'group' => 'documents/cashouts',
    'file' => 'paths/documents/cashouts/cashout-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getCashOutMetadataStateById' => 
  array (
    'operationId' => 'getCashOutMetadataStateById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/cashout/metadata/states/{id}',
    'group' => 'documents/cashouts',
    'file' => 'paths/documents/cashouts/cashout-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getCashOutTemplate' => 
  array (
    'operationId' => 'getCashOutTemplate',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'CashOut',
    'response_mode' => 'json',
    'path' => '/entity/cashout/new',
    'group' => 'documents/cashouts',
    'file' => 'paths/documents/cashouts/cashout-new.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getCashierById' => 
  array (
    'operationId' => 'getCashierById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'Cashier',
    'response_mode' => 'json',
    'path' => '/entity/retailstore/{retailStoreId}/cashiers/{id}',
    'group' => 'dictionaries/cashiers',
    'file' => 'paths/dictionaries/cashiers/cashier-by-id.yaml',
    'path_params' => 
    array (
      0 => 'retailStoreId',
      1 => 'id',
    ),
  ),
  'getCashiers' => 
  array (
    'operationId' => 'getCashiers',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
      5 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'CashierList',
    'response_mode' => 'json',
    'path' => '/entity/retailstore/{retailStoreId}/cashiers',
    'group' => 'dictionaries/cashiers',
    'file' => 'paths/dictionaries/cashiers/cashiers.yaml',
    'path_params' => 
    array (
      0 => 'retailStoreId',
    ),
  ),
  'getCommissionReportInById' => 
  array (
    'operationId' => 'getCommissionReportInById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'CommissionReportIn',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportin/{id}',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportin-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getCommissionReportInList' => 
  array (
    'operationId' => 'getCommissionReportInList',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'limit',
      2 => 'offset',
      3 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'CommissionReportInList',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportin',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportins.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getCommissionReportInMetadata' => 
  array (
    'operationId' => 'getCommissionReportInMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportin/metadata',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportin-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getCommissionReportInMetadataAttribute' => 
  array (
    'operationId' => 'getCommissionReportInMetadataAttribute',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportin/metadata/attributes',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportin-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getCommissionReportInMetadataAttributeById' => 
  array (
    'operationId' => 'getCommissionReportInMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportin/metadata/attributes/{id}',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportin-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getCommissionReportInMetadataStateById' => 
  array (
    'operationId' => 'getCommissionReportInMetadataStateById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportin/metadata/states/{id}',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportin-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getCommissionReportInPositionById' => 
  array (
    'operationId' => 'getCommissionReportInPositionById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'CommissionReportInPosition',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportin/{id}/positions/{positionId}',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportin-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'getCommissionReportInPositions' => 
  array (
    'operationId' => 'getCommissionReportInPositions',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'limit',
      2 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'CommissionReportInPositionList',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportin/{id}/positions',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportin-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getCommissionReportInReturnedPositionById' => 
  array (
    'operationId' => 'getCommissionReportInReturnedPositionById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'CommissionReportInReturnedPosition',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportin/{id}/returntocommissionerpositions/{positionId}',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportin-returntocommissionerposition-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'getCommissionReportInReturnedPositions' => 
  array (
    'operationId' => 'getCommissionReportInReturnedPositions',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'limit',
      2 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'CommissionReportInReturnedPosition',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportin/{id}/returntocommissionerpositions',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportin-returntocommissionerpositions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getCommissionReportOutById' => 
  array (
    'operationId' => 'getCommissionReportOutById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'CommissionReportOut',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportout/{id}',
    'group' => 'documents/commissionreportouts',
    'file' => 'paths/documents/commissionreportouts/commissionreportout-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getCommissionReportOutFiles' => 
  array (
    'operationId' => 'getCommissionReportOutFiles',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'MetaList',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportout/{id}/files',
    'group' => 'documents/commissionreportouts',
    'file' => 'paths/documents/commissionreportouts/commissionreportout-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getCommissionReportOutList' => 
  array (
    'operationId' => 'getCommissionReportOutList',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'limit',
      2 => 'offset',
      3 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'CommissionReportOutList',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportout',
    'group' => 'documents/commissionreportouts',
    'file' => 'paths/documents/commissionreportouts/commissionreportouts.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getCommissionReportOutMetadata' => 
  array (
    'operationId' => 'getCommissionReportOutMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportout/metadata',
    'group' => 'documents/commissionreportouts',
    'file' => 'paths/documents/commissionreportouts/commissionreportout-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getCommissionReportOutMetadataAttribute' => 
  array (
    'operationId' => 'getCommissionReportOutMetadataAttribute',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportout/metadata/attributes',
    'group' => 'documents/commissionreportouts',
    'file' => 'paths/documents/commissionreportouts/commissionreportout-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getCommissionReportOutMetadataAttributeById' => 
  array (
    'operationId' => 'getCommissionReportOutMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportout/metadata/attributes/{id}',
    'group' => 'documents/commissionreportouts',
    'file' => 'paths/documents/commissionreportouts/commissionreportout-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getCommissionReportOutMetadataStateById' => 
  array (
    'operationId' => 'getCommissionReportOutMetadataStateById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportout/metadata/states/{id}',
    'group' => 'documents/commissionreportouts',
    'file' => 'paths/documents/commissionreportouts/commissionreportout-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getCommissionReportOutPositionById' => 
  array (
    'operationId' => 'getCommissionReportOutPositionById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'CommissionReportOutPosition',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportout/{id}/positions/{positionId}',
    'group' => 'documents/commissionreportouts',
    'file' => 'paths/documents/commissionreportouts/commissionreportout-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'getCommissionReportOutPositions' => 
  array (
    'operationId' => 'getCommissionReportOutPositions',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'limit',
      2 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'CommissionReportOutPosition',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportout/{id}/positions',
    'group' => 'documents/commissionreportouts',
    'file' => 'paths/documents/commissionreportouts/commissionreportout-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getCompanySettings' => 
  array (
    'operationId' => 'getCompanySettings',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'CompanySettings',
    'response_mode' => 'json',
    'path' => '/context/companysettings',
    'group' => 'dictionaries/companysettings',
    'file' => 'paths/dictionaries/companysettings/companysettings.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getCompanySettingsMetadata' => 
  array (
    'operationId' => 'getCompanySettingsMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'CompanySettingsMetadata',
    'response_mode' => 'json',
    'path' => '/context/companysettings/metadata',
    'group' => 'dictionaries/companysettings',
    'file' => 'paths/dictionaries/companysettings/companysettings-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getConsignmentById' => 
  array (
    'operationId' => 'getConsignmentById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'Consignment',
    'response_mode' => 'json',
    'path' => '/entity/consignment/{id}',
    'group' => 'dictionaries/consignments',
    'file' => 'paths/dictionaries/consignments/consignment-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getConsignmentMetadata' => 
  array (
    'operationId' => 'getConsignmentMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'Metadata',
    'response_mode' => 'json',
    'path' => '/entity/consignment/metadata',
    'group' => 'dictionaries/consignments',
    'file' => 'paths/dictionaries/consignments/consignment-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getConsignmentMetadataAttributeById' => 
  array (
    'operationId' => 'getConsignmentMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/consignment/metadata/attributes/{id}',
    'group' => 'dictionaries/consignments',
    'file' => 'paths/dictionaries/consignments/consignment-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getConsignmentMetadataAttributes' => 
  array (
    'operationId' => 'getConsignmentMetadataAttributes',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/consignment/metadata/attributes',
    'group' => 'dictionaries/consignments',
    'file' => 'paths/dictionaries/consignments/consignment-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getConsignments' => 
  array (
    'operationId' => 'getConsignments',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
      5 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ConsignmentList',
    'response_mode' => 'json',
    'path' => '/entity/consignment',
    'group' => 'dictionaries/consignments',
    'file' => 'paths/dictionaries/consignments/consignments.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getContractById' => 
  array (
    'operationId' => 'getContractById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'Contract',
    'response_mode' => 'json',
    'path' => '/entity/contract/{id}',
    'group' => 'dictionaries/contracts',
    'file' => 'paths/dictionaries/contracts/contract-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getContractMetadata' => 
  array (
    'operationId' => 'getContractMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/contract/metadata',
    'group' => 'dictionaries/contracts',
    'file' => 'paths/dictionaries/contracts/contract-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getContractMetadataAttributeById' => 
  array (
    'operationId' => 'getContractMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/contract/metadata/attributes/{id}',
    'group' => 'dictionaries/contracts',
    'file' => 'paths/dictionaries/contracts/contract-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getContractMetadataAttributes' => 
  array (
    'operationId' => 'getContractMetadataAttributes',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/contract/metadata/attributes',
    'group' => 'dictionaries/contracts',
    'file' => 'paths/dictionaries/contracts/contract-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getContractMetadataStateById' => 
  array (
    'operationId' => 'getContractMetadataStateById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/contract/metadata/states/{id}',
    'group' => 'dictionaries/contracts',
    'file' => 'paths/dictionaries/contracts/contract-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getContracts' => 
  array (
    'operationId' => 'getContracts',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
      5 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ContractList',
    'response_mode' => 'json',
    'path' => '/entity/contract',
    'group' => 'dictionaries/contracts',
    'file' => 'paths/dictionaries/contracts/contracts.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getCounterparties' => 
  array (
    'operationId' => 'getCounterparties',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
      5 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'CounterpartyList',
    'response_mode' => 'json',
    'path' => '/entity/counterparty',
    'group' => 'dictionaries/counterparties',
    'file' => 'paths/dictionaries/counterparties/counterparties.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getCounterpartyAccountById' => 
  array (
    'operationId' => 'getCounterpartyAccountById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'Account',
    'response_mode' => 'json',
    'path' => '/entity/counterparty/{id}/accounts/{accountId}',
    'group' => 'dictionaries/counterparties',
    'file' => 'paths/dictionaries/counterparties/counterparty-account-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'accountId',
    ),
  ),
  'getCounterpartyAccounts' => 
  array (
    'operationId' => 'getCounterpartyAccounts',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'MetaList',
    'response_mode' => 'json',
    'path' => '/entity/counterparty/{id}/accounts',
    'group' => 'dictionaries/counterparties',
    'file' => 'paths/dictionaries/counterparties/counterparty-accounts.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getCounterpartyById' => 
  array (
    'operationId' => 'getCounterpartyById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'Counterparty',
    'response_mode' => 'json',
    'path' => '/entity/counterparty/{id}',
    'group' => 'dictionaries/counterparties',
    'file' => 'paths/dictionaries/counterparties/counterparty-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getCounterpartyContactPersonById' => 
  array (
    'operationId' => 'getCounterpartyContactPersonById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'ContactPerson',
    'response_mode' => 'json',
    'path' => '/entity/counterparty/{id}/contactpersons/{contactPersonId}',
    'group' => 'dictionaries/counterparties',
    'file' => 'paths/dictionaries/counterparties/counterparty-contactperson-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'contactPersonId',
    ),
  ),
  'getCounterpartyContactPersons' => 
  array (
    'operationId' => 'getCounterpartyContactPersons',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'MetaList',
    'response_mode' => 'json',
    'path' => '/entity/counterparty/{id}/contactpersons',
    'group' => 'dictionaries/counterparties',
    'file' => 'paths/dictionaries/counterparties/counterparty-contactpersons.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getCounterpartyFiles' => 
  array (
    'operationId' => 'getCounterpartyFiles',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'MetaList',
    'response_mode' => 'json',
    'path' => '/entity/counterparty/{id}/files',
    'group' => 'dictionaries/counterparties',
    'file' => 'paths/dictionaries/counterparties/counterparty-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getCounterpartyMetadata' => 
  array (
    'operationId' => 'getCounterpartyMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'CounterpartyMetadata',
    'response_mode' => 'json',
    'path' => '/entity/counterparty/metadata',
    'group' => 'dictionaries/counterparties',
    'file' => 'paths/dictionaries/counterparties/counterparty-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getCounterpartyNoteById' => 
  array (
    'operationId' => 'getCounterpartyNoteById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'Note',
    'response_mode' => 'json',
    'path' => '/entity/counterparty/{id}/notes/{noteId}',
    'group' => 'dictionaries/counterparties',
    'file' => 'paths/dictionaries/counterparties/counterparty-note-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'noteId',
    ),
  ),
  'getCounterpartyNotes' => 
  array (
    'operationId' => 'getCounterpartyNotes',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'MetaList',
    'response_mode' => 'json',
    'path' => '/entity/counterparty/{id}/notes',
    'group' => 'dictionaries/counterparties',
    'file' => 'paths/dictionaries/counterparties/counterparty-notes.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getCountries' => 
  array (
    'operationId' => 'getCountries',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
      5 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'CountryList',
    'response_mode' => 'json',
    'path' => '/entity/country',
    'group' => 'dictionaries/countries',
    'file' => 'paths/dictionaries/countries/countries.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getCountryById' => 
  array (
    'operationId' => 'getCountryById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'Country',
    'response_mode' => 'json',
    'path' => '/entity/country/{id}',
    'group' => 'dictionaries/countries',
    'file' => 'paths/dictionaries/countries/country-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getCurrencies' => 
  array (
    'operationId' => 'getCurrencies',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
      5 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'CurrencyList',
    'response_mode' => 'json',
    'path' => '/entity/currency',
    'group' => 'dictionaries/currencies',
    'file' => 'paths/dictionaries/currencies/currencies.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getCurrencyById' => 
  array (
    'operationId' => 'getCurrencyById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'Currency',
    'response_mode' => 'json',
    'path' => '/entity/currency/{id}',
    'group' => 'dictionaries/currencies',
    'file' => 'paths/dictionaries/currencies/currency-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getCustomEntityElementById' => 
  array (
    'operationId' => 'getCustomEntityElementById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'CustomEntityElement',
    'response_mode' => 'json',
    'path' => '/entity/customentity/{metadataId}/{id}',
    'group' => 'dictionaries/customentities',
    'file' => 'paths/dictionaries/customentities/customentity-element-by-id.yaml',
    'path_params' => 
    array (
      0 => 'metadataId',
      1 => 'id',
    ),
  ),
  'getCustomEntityElements' => 
  array (
    'operationId' => 'getCustomEntityElements',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'CustomEntityElementList',
    'response_mode' => 'json',
    'path' => '/entity/customentity/{id}',
    'group' => 'dictionaries/customentities',
    'file' => 'paths/dictionaries/customentities/customentity-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getCustomEntityMetadata' => 
  array (
    'operationId' => 'getCustomEntityMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'CustomEntityMetadata',
    'response_mode' => 'json',
    'path' => '/entity/customentity/{id}/metadata',
    'group' => 'dictionaries/customentities',
    'file' => 'paths/dictionaries/customentities/customentity-metadata.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getCustomerOrderById' => 
  array (
    'operationId' => 'getCustomerOrderById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => NULL,
    'response_schema' => 'CustomerOrder',
    'response_mode' => 'json',
    'path' => '/entity/customerorder/{id}',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorder-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getCustomerOrderList' => 
  array (
    'operationId' => 'getCustomerOrderList',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
      2 => 'limit',
      3 => 'offset',
      4 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'CustomerOrderList',
    'response_mode' => 'json',
    'path' => '/entity/customerorder',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorders.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getCustomerOrderMetadata' => 
  array (
    'operationId' => 'getCustomerOrderMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/customerorder/metadata',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorder-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getCustomerOrderMetadataAttribute' => 
  array (
    'operationId' => 'getCustomerOrderMetadataAttribute',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/customerorder/metadata/attributes',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorder-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getCustomerOrderMetadataAttributeById' => 
  array (
    'operationId' => 'getCustomerOrderMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/customerorder/metadata/attributes/{id}',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorder-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getCustomerOrderMetadataStateById' => 
  array (
    'operationId' => 'getCustomerOrderMetadataStateById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/customerorder/metadata/states/{id}',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorder-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getCustomerOrderNoteById' => 
  array (
    'operationId' => 'getCustomerOrderNoteById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'EventNote',
    'response_mode' => 'json',
    'path' => '/entity/customerorder/{id}/notes/{noteId}',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorder-note-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'noteId',
    ),
  ),
  'getCustomerOrderNotes' => 
  array (
    'operationId' => 'getCustomerOrderNotes',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'limit',
      2 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'EventNoteList',
    'response_mode' => 'json',
    'path' => '/entity/customerorder/{id}/notes',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorder-notes.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getCustomerOrderPositionById' => 
  array (
    'operationId' => 'getCustomerOrderPositionById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => NULL,
    'response_schema' => 'CustomerOrderPosition',
    'response_mode' => 'json',
    'path' => '/entity/customerorder/{id}/positions/{positionId}',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorder-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'getCustomerOrderPositions' => 
  array (
    'operationId' => 'getCustomerOrderPositions',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
      2 => 'limit',
      3 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'CustomerOrderPositionList',
    'response_mode' => 'json',
    'path' => '/entity/customerorder/{id}/positions',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorder-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getCustomerOrderTemplate' => 
  array (
    'operationId' => 'getCustomerOrderTemplate',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'CustomerOrder',
    'response_mode' => 'json',
    'path' => '/entity/customerorder/new',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorder-new.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getDefaultPriceType' => 
  array (
    'operationId' => 'getDefaultPriceType',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'PriceType',
    'response_mode' => 'json',
    'path' => '/context/companysettings/pricetype/default',
    'group' => 'dictionaries/pricetypes',
    'file' => 'paths/dictionaries/pricetypes/pricetype-default.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getDemandById' => 
  array (
    'operationId' => 'getDemandById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => NULL,
    'response_schema' => 'Demand',
    'response_mode' => 'json',
    'path' => '/entity/demand/{id}',
    'group' => 'documents/demands',
    'file' => 'paths/documents/demands/demand-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getDemandList' => 
  array (
    'operationId' => 'getDemandList',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
      2 => 'limit',
      3 => 'offset',
      4 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'DemandList',
    'response_mode' => 'json',
    'path' => '/entity/demand',
    'group' => 'documents/demands',
    'file' => 'paths/documents/demands/demands.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getDemandMetadata' => 
  array (
    'operationId' => 'getDemandMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/demand/metadata',
    'group' => 'documents/demands',
    'file' => 'paths/documents/demands/demand-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getDemandMetadataAttribute' => 
  array (
    'operationId' => 'getDemandMetadataAttribute',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/demand/metadata/attributes',
    'group' => 'documents/demands',
    'file' => 'paths/documents/demands/demand-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getDemandMetadataAttributeById' => 
  array (
    'operationId' => 'getDemandMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/demand/metadata/attributes/{id}',
    'group' => 'documents/demands',
    'file' => 'paths/documents/demands/demand-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getDemandMetadataStateById' => 
  array (
    'operationId' => 'getDemandMetadataStateById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/demand/metadata/states/{id}',
    'group' => 'documents/demands',
    'file' => 'paths/documents/demands/demand-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getDemandPositionById' => 
  array (
    'operationId' => 'getDemandPositionById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => NULL,
    'response_schema' => 'DemandPosition',
    'response_mode' => 'json',
    'path' => '/entity/demand/{id}/positions/{positionId}',
    'group' => 'documents/demands',
    'file' => 'paths/documents/demands/demand-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'getDemandPositions' => 
  array (
    'operationId' => 'getDemandPositions',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
      2 => 'limit',
      3 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'DemandPositionList',
    'response_mode' => 'json',
    'path' => '/entity/demand/{id}/positions',
    'group' => 'documents/demands',
    'file' => 'paths/documents/demands/demand-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getDemandTemplate' => 
  array (
    'operationId' => 'getDemandTemplate',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'Demand',
    'response_mode' => 'json',
    'path' => '/entity/demand/new',
    'group' => 'documents/demands',
    'file' => 'paths/documents/demands/demand-new.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getDiscounts' => 
  array (
    'operationId' => 'getDiscounts',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'limit',
      2 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'DiscountList',
    'response_mode' => 'json',
    'path' => '/entity/discount',
    'group' => 'dictionaries/discounts',
    'file' => 'paths/dictionaries/discounts/discounts.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getEmissionOrderById' => 
  array (
    'operationId' => 'getEmissionOrderById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => NULL,
    'response_schema' => 'EmissionOrder',
    'response_mode' => 'json',
    'path' => '/entity/emissionorder/{id}',
    'group' => 'documents/emissionorders',
    'file' => 'paths/documents/emissionorders/emissionorder-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getEmissionOrderList' => 
  array (
    'operationId' => 'getEmissionOrderList',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
      2 => 'limit',
      3 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'EmissionOrderList',
    'response_mode' => 'json',
    'path' => '/entity/emissionorder',
    'group' => 'documents/emissionorders',
    'file' => 'paths/documents/emissionorders/emissionorders.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getEmissionOrderMetadata' => 
  array (
    'operationId' => 'getEmissionOrderMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/emissionorder/metadata',
    'group' => 'documents/emissionorders',
    'file' => 'paths/documents/emissionorders/emissionorder-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getEmissionOrderMetadataStateById' => 
  array (
    'operationId' => 'getEmissionOrderMetadataStateById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/emissionorder/metadata/states/{id}',
    'group' => 'documents/emissionorders',
    'file' => 'paths/documents/emissionorders/emissionorder-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getEmissionOrderPositionById' => 
  array (
    'operationId' => 'getEmissionOrderPositionById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => NULL,
    'response_schema' => 'EmissionOrderPosition',
    'response_mode' => 'json',
    'path' => '/entity/emissionorder/{id}/positions/{positionId}',
    'group' => 'documents/emissionorders',
    'file' => 'paths/documents/emissionorders/emissionorder-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'getEmissionOrderPositions' => 
  array (
    'operationId' => 'getEmissionOrderPositions',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
      2 => 'limit',
      3 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'EmissionOrderPositionList',
    'response_mode' => 'json',
    'path' => '/entity/emissionorder/{id}/positions',
    'group' => 'documents/emissionorders',
    'file' => 'paths/documents/emissionorders/emissionorder-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getEmployeeById' => 
  array (
    'operationId' => 'getEmployeeById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'Employee',
    'response_mode' => 'json',
    'path' => '/entity/employee/{id}',
    'group' => 'dictionaries/employees',
    'file' => 'paths/dictionaries/employees/employee-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getEmployeeMetadata' => 
  array (
    'operationId' => 'getEmployeeMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'Metadata',
    'response_mode' => 'json',
    'path' => '/entity/employee/metadata',
    'group' => 'common/metadata',
    'file' => 'paths/common/metadata/metadata-employee.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getEmployeeSecurity' => 
  array (
    'operationId' => 'getEmployeeSecurity',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'EmployeeSecurity',
    'response_mode' => 'json',
    'path' => '/entity/employee/{id}/security',
    'group' => 'dictionaries/employees',
    'file' => 'paths/dictionaries/employees/employee-security.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getEmployees' => 
  array (
    'operationId' => 'getEmployees',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
      5 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'EmployeeList',
    'response_mode' => 'json',
    'path' => '/entity/employee',
    'group' => 'dictionaries/employees',
    'file' => 'paths/dictionaries/employees/employees.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getEnterById' => 
  array (
    'operationId' => 'getEnterById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'Enter',
    'response_mode' => 'json',
    'path' => '/entity/enter/{id}',
    'group' => 'documents/enters',
    'file' => 'paths/documents/enters/enter-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getEnterFiles' => 
  array (
    'operationId' => 'getEnterFiles',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'MetaList',
    'response_mode' => 'json',
    'path' => '/entity/enter/{id}/files',
    'group' => 'documents/enters',
    'file' => 'paths/documents/enters/enter-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getEnterList' => 
  array (
    'operationId' => 'getEnterList',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'limit',
      2 => 'offset',
      3 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'EnterList',
    'response_mode' => 'json',
    'path' => '/entity/enter',
    'group' => 'documents/enters',
    'file' => 'paths/documents/enters/enters.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getEnterMetadata' => 
  array (
    'operationId' => 'getEnterMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/enter/metadata',
    'group' => 'documents/enters',
    'file' => 'paths/documents/enters/enter-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getEnterMetadataAttribute' => 
  array (
    'operationId' => 'getEnterMetadataAttribute',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/enter/metadata/attributes',
    'group' => 'documents/enters',
    'file' => 'paths/documents/enters/enter-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getEnterMetadataAttributeById' => 
  array (
    'operationId' => 'getEnterMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/enter/metadata/attributes/{id}',
    'group' => 'documents/enters',
    'file' => 'paths/documents/enters/enter-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getEnterMetadataStateById' => 
  array (
    'operationId' => 'getEnterMetadataStateById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/enter/metadata/states/{id}',
    'group' => 'documents/enters',
    'file' => 'paths/documents/enters/enter-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getEnterPositionById' => 
  array (
    'operationId' => 'getEnterPositionById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'EnterPosition',
    'response_mode' => 'json',
    'path' => '/entity/enter/{id}/positions/{positionId}',
    'group' => 'documents/enters',
    'file' => 'paths/documents/enters/enter-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'getEnterPositions' => 
  array (
    'operationId' => 'getEnterPositions',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'limit',
      2 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'EnterPositionList',
    'response_mode' => 'json',
    'path' => '/entity/enter/{id}/positions',
    'group' => 'documents/enters',
    'file' => 'paths/documents/enters/enter-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getEnterTemplate' => 
  array (
    'operationId' => 'getEnterTemplate',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'Enter',
    'response_mode' => 'json',
    'path' => '/entity/enter/new',
    'group' => 'documents/enters',
    'file' => 'paths/documents/enters/enter-new.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getExpenseItemById' => 
  array (
    'operationId' => 'getExpenseItemById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ExpenseItem',
    'response_mode' => 'json',
    'path' => '/entity/expenseitem/{id}',
    'group' => 'dictionaries/expenseitems',
    'file' => 'paths/dictionaries/expenseitems/expenseitem-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getExpenseItems' => 
  array (
    'operationId' => 'getExpenseItems',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
      5 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ExpenseItemList',
    'response_mode' => 'json',
    'path' => '/entity/expenseitem',
    'group' => 'dictionaries/expenseitems',
    'file' => 'paths/dictionaries/expenseitems/expenseitems.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getFactureInById' => 
  array (
    'operationId' => 'getFactureInById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'FactureIn',
    'response_mode' => 'json',
    'path' => '/entity/facturein/{id}',
    'group' => 'documents/factureins',
    'file' => 'paths/documents/factureins/facturein-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getFactureInMetadata' => 
  array (
    'operationId' => 'getFactureInMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/facturein/metadata',
    'group' => 'documents/factureins',
    'file' => 'paths/documents/factureins/facturein-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getFactureInMetadataAttributeById' => 
  array (
    'operationId' => 'getFactureInMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/facturein/metadata/attributes/{id}',
    'group' => 'documents/factureins',
    'file' => 'paths/documents/factureins/facturein-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getFactureInMetadataAttributes' => 
  array (
    'operationId' => 'getFactureInMetadataAttributes',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/facturein/metadata/attributes',
    'group' => 'documents/factureins',
    'file' => 'paths/documents/factureins/facturein-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getFactureInMetadataStateById' => 
  array (
    'operationId' => 'getFactureInMetadataStateById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/facturein/metadata/states/{id}',
    'group' => 'documents/factureins',
    'file' => 'paths/documents/factureins/facturein-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getFactureInTemplate' => 
  array (
    'operationId' => 'getFactureInTemplate',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'FactureIn',
    'response_mode' => 'json',
    'path' => '/entity/facturein/new',
    'group' => 'documents/factureins',
    'file' => 'paths/documents/factureins/facturein-new.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getFactureIns' => 
  array (
    'operationId' => 'getFactureIns',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
      5 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'FactureInList',
    'response_mode' => 'json',
    'path' => '/entity/facturein',
    'group' => 'documents/factureins',
    'file' => 'paths/documents/factureins/factureins.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getFactureOutById' => 
  array (
    'operationId' => 'getFactureOutById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'FactureOut',
    'response_mode' => 'json',
    'path' => '/entity/factureout/{id}',
    'group' => 'documents/factureouts',
    'file' => 'paths/documents/factureouts/factureout-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getFactureOutMetadata' => 
  array (
    'operationId' => 'getFactureOutMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/factureout/metadata',
    'group' => 'documents/factureouts',
    'file' => 'paths/documents/factureouts/factureout-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getFactureOutMetadataAttributeById' => 
  array (
    'operationId' => 'getFactureOutMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/factureout/metadata/attributes/{id}',
    'group' => 'documents/factureouts',
    'file' => 'paths/documents/factureouts/factureout-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getFactureOutMetadataAttributes' => 
  array (
    'operationId' => 'getFactureOutMetadataAttributes',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/factureout/metadata/attributes',
    'group' => 'documents/factureouts',
    'file' => 'paths/documents/factureouts/factureout-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getFactureOutMetadataStateById' => 
  array (
    'operationId' => 'getFactureOutMetadataStateById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/factureout/metadata/states/{id}',
    'group' => 'documents/factureouts',
    'file' => 'paths/documents/factureouts/factureout-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getFactureOutTemplate' => 
  array (
    'operationId' => 'getFactureOutTemplate',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'FactureOut',
    'response_mode' => 'json',
    'path' => '/entity/factureout/new',
    'group' => 'documents/factureouts',
    'file' => 'paths/documents/factureouts/factureout-new.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getFactureOuts' => 
  array (
    'operationId' => 'getFactureOuts',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
      5 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'FactureOutList',
    'response_mode' => 'json',
    'path' => '/entity/factureout',
    'group' => 'documents/factureouts',
    'file' => 'paths/documents/factureouts/factureouts.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getGroupById' => 
  array (
    'operationId' => 'getGroupById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'Group',
    'response_mode' => 'json',
    'path' => '/entity/group/{id}',
    'group' => 'dictionaries/groups',
    'file' => 'paths/dictionaries/groups/group-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getGroups' => 
  array (
    'operationId' => 'getGroups',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
      5 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'GroupList',
    'response_mode' => 'json',
    'path' => '/entity/group',
    'group' => 'dictionaries/groups',
    'file' => 'paths/dictionaries/groups/groups.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getInternalOrderById' => 
  array (
    'operationId' => 'getInternalOrderById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'InternalOrder',
    'response_mode' => 'json',
    'path' => '/entity/internalorder/{id}',
    'group' => 'documents/internalorders',
    'file' => 'paths/documents/internalorders/internalorder-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getInternalOrderList' => 
  array (
    'operationId' => 'getInternalOrderList',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'limit',
      2 => 'offset',
      3 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'InternalOrderList',
    'response_mode' => 'json',
    'path' => '/entity/internalorder',
    'group' => 'documents/internalorders',
    'file' => 'paths/documents/internalorders/internalorders.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getInternalOrderMetadata' => 
  array (
    'operationId' => 'getInternalOrderMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/internalorder/metadata',
    'group' => 'documents/internalorders',
    'file' => 'paths/documents/internalorders/internalorder-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getInternalOrderMetadataAttribute' => 
  array (
    'operationId' => 'getInternalOrderMetadataAttribute',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/internalorder/metadata/attributes',
    'group' => 'documents/internalorders',
    'file' => 'paths/documents/internalorders/internalorder-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getInternalOrderMetadataAttributeById' => 
  array (
    'operationId' => 'getInternalOrderMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/internalorder/metadata/attributes/{id}',
    'group' => 'documents/internalorders',
    'file' => 'paths/documents/internalorders/internalorder-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getInternalOrderMetadataStateById' => 
  array (
    'operationId' => 'getInternalOrderMetadataStateById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/internalorder/metadata/states/{id}',
    'group' => 'documents/internalorders',
    'file' => 'paths/documents/internalorders/internalorder-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getInternalOrderPositionById' => 
  array (
    'operationId' => 'getInternalOrderPositionById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'InternalOrderPosition',
    'response_mode' => 'json',
    'path' => '/entity/internalorder/{id}/positions/{positionId}',
    'group' => 'documents/internalorders',
    'file' => 'paths/documents/internalorders/internalorder-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'getInternalOrderPositions' => 
  array (
    'operationId' => 'getInternalOrderPositions',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'limit',
      2 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'InternalOrderPositionList',
    'response_mode' => 'json',
    'path' => '/entity/internalorder/{id}/positions',
    'group' => 'documents/internalorders',
    'file' => 'paths/documents/internalorders/internalorder-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getInternalOrderTemplate' => 
  array (
    'operationId' => 'getInternalOrderTemplate',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'InternalOrder',
    'response_mode' => 'json',
    'path' => '/entity/internalorder/new',
    'group' => 'documents/internalorders',
    'file' => 'paths/documents/internalorders/internalorder-new.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getInventoryById' => 
  array (
    'operationId' => 'getInventoryById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'Inventory',
    'response_mode' => 'json',
    'path' => '/entity/inventory/{id}',
    'group' => 'documents/inventories',
    'file' => 'paths/documents/inventories/inventory-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getInventoryFiles' => 
  array (
    'operationId' => 'getInventoryFiles',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'MetaList',
    'response_mode' => 'json',
    'path' => '/entity/inventory/{id}/files',
    'group' => 'documents/inventories',
    'file' => 'paths/documents/inventories/inventory-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getInventoryList' => 
  array (
    'operationId' => 'getInventoryList',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'limit',
      2 => 'offset',
      3 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'InventoryList',
    'response_mode' => 'json',
    'path' => '/entity/inventory',
    'group' => 'documents/inventories',
    'file' => 'paths/documents/inventories/inventories.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getInventoryMetadata' => 
  array (
    'operationId' => 'getInventoryMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/inventory/metadata',
    'group' => 'documents/inventories',
    'file' => 'paths/documents/inventories/inventory-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getInventoryMetadataAttribute' => 
  array (
    'operationId' => 'getInventoryMetadataAttribute',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/inventory/metadata/attributes',
    'group' => 'documents/inventories',
    'file' => 'paths/documents/inventories/inventory-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getInventoryMetadataAttributeById' => 
  array (
    'operationId' => 'getInventoryMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/inventory/metadata/attributes/{id}',
    'group' => 'documents/inventories',
    'file' => 'paths/documents/inventories/inventory-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getInventoryMetadataStateById' => 
  array (
    'operationId' => 'getInventoryMetadataStateById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/inventory/metadata/states/{id}',
    'group' => 'documents/inventories',
    'file' => 'paths/documents/inventories/inventory-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getInventoryPositionById' => 
  array (
    'operationId' => 'getInventoryPositionById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'InventoryPosition',
    'response_mode' => 'json',
    'path' => '/entity/inventory/{id}/positions/{positionId}',
    'group' => 'documents/inventories',
    'file' => 'paths/documents/inventories/inventory-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'getInventoryPositions' => 
  array (
    'operationId' => 'getInventoryPositions',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'limit',
      2 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'InventoryPositionList',
    'response_mode' => 'json',
    'path' => '/entity/inventory/{id}/positions',
    'group' => 'documents/inventories',
    'file' => 'paths/documents/inventories/inventory-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getInventoryTemplate' => 
  array (
    'operationId' => 'getInventoryTemplate',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'Inventory',
    'response_mode' => 'json',
    'path' => '/entity/inventory/new',
    'group' => 'documents/inventories',
    'file' => 'paths/documents/inventories/inventory-new.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getInvoiceInById' => 
  array (
    'operationId' => 'getInvoiceInById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => NULL,
    'response_schema' => 'InvoiceIn',
    'response_mode' => 'json',
    'path' => '/entity/invoicein/{id}',
    'group' => 'documents/invoiceins',
    'file' => 'paths/documents/invoiceins/invoicein-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getInvoiceInFile' => 
  array (
    'operationId' => 'getInvoiceInFile',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'File',
    'response_mode' => 'json',
    'path' => '/entity/invoicein/{id}/files/{fileId}',
    'group' => 'documents/invoiceins',
    'file' => 'paths/documents/invoiceins/invoicein-file-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
  ),
  'getInvoiceInFiles' => 
  array (
    'operationId' => 'getInvoiceInFiles',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'MetaList',
    'response_mode' => 'json',
    'path' => '/entity/invoicein/{id}/files',
    'group' => 'documents/invoiceins',
    'file' => 'paths/documents/invoiceins/invoicein-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getInvoiceInList' => 
  array (
    'operationId' => 'getInvoiceInList',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
      2 => 'limit',
      3 => 'offset',
      4 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'InvoiceInList',
    'response_mode' => 'json',
    'path' => '/entity/invoicein',
    'group' => 'documents/invoiceins',
    'file' => 'paths/documents/invoiceins/invoiceins.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getInvoiceInMetadata' => 
  array (
    'operationId' => 'getInvoiceInMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/invoicein/metadata',
    'group' => 'documents/invoiceins',
    'file' => 'paths/documents/invoiceins/invoicein-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getInvoiceInMetadataAttribute' => 
  array (
    'operationId' => 'getInvoiceInMetadataAttribute',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/invoicein/metadata/attributes',
    'group' => 'documents/invoiceins',
    'file' => 'paths/documents/invoiceins/invoicein-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getInvoiceInMetadataAttributeById' => 
  array (
    'operationId' => 'getInvoiceInMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/invoicein/metadata/attributes/{id}',
    'group' => 'documents/invoiceins',
    'file' => 'paths/documents/invoiceins/invoicein-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getInvoiceInMetadataStateById' => 
  array (
    'operationId' => 'getInvoiceInMetadataStateById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/invoicein/metadata/states/{id}',
    'group' => 'documents/invoiceins',
    'file' => 'paths/documents/invoiceins/invoicein-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getInvoiceInPositionById' => 
  array (
    'operationId' => 'getInvoiceInPositionById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => NULL,
    'response_schema' => 'InvoiceInPosition',
    'response_mode' => 'json',
    'path' => '/entity/invoicein/{id}/positions/{positionId}',
    'group' => 'documents/invoiceins',
    'file' => 'paths/documents/invoiceins/invoicein-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'getInvoiceInPositions' => 
  array (
    'operationId' => 'getInvoiceInPositions',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
      2 => 'limit',
      3 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'InvoiceInPositionList',
    'response_mode' => 'json',
    'path' => '/entity/invoicein/{id}/positions',
    'group' => 'documents/invoiceins',
    'file' => 'paths/documents/invoiceins/invoicein-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getInvoiceInTemplate' => 
  array (
    'operationId' => 'getInvoiceInTemplate',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'InvoiceIn',
    'response_mode' => 'json',
    'path' => '/entity/invoicein/new',
    'group' => 'documents/invoiceins',
    'file' => 'paths/documents/invoiceins/invoicein-new.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getInvoiceOutById' => 
  array (
    'operationId' => 'getInvoiceOutById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => NULL,
    'response_schema' => 'InvoiceOut',
    'response_mode' => 'json',
    'path' => '/entity/invoiceout/{id}',
    'group' => 'documents/invoiceouts',
    'file' => 'paths/documents/invoiceouts/invoiceout-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getInvoiceOutFile' => 
  array (
    'operationId' => 'getInvoiceOutFile',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'File',
    'response_mode' => 'json',
    'path' => '/entity/invoiceout/{id}/files/{fileId}',
    'group' => 'documents/invoiceouts',
    'file' => 'paths/documents/invoiceouts/invoiceout-file-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
  ),
  'getInvoiceOutFiles' => 
  array (
    'operationId' => 'getInvoiceOutFiles',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'MetaList',
    'response_mode' => 'json',
    'path' => '/entity/invoiceout/{id}/files',
    'group' => 'documents/invoiceouts',
    'file' => 'paths/documents/invoiceouts/invoiceout-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getInvoiceOutList' => 
  array (
    'operationId' => 'getInvoiceOutList',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
      2 => 'limit',
      3 => 'offset',
      4 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'InvoiceOutList',
    'response_mode' => 'json',
    'path' => '/entity/invoiceout',
    'group' => 'documents/invoiceouts',
    'file' => 'paths/documents/invoiceouts/invoiceouts.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getInvoiceOutMetadata' => 
  array (
    'operationId' => 'getInvoiceOutMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/invoiceout/metadata',
    'group' => 'documents/invoiceouts',
    'file' => 'paths/documents/invoiceouts/invoiceout-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getInvoiceOutMetadataAttribute' => 
  array (
    'operationId' => 'getInvoiceOutMetadataAttribute',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/invoiceout/metadata/attributes',
    'group' => 'documents/invoiceouts',
    'file' => 'paths/documents/invoiceouts/invoiceout-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getInvoiceOutMetadataAttributeById' => 
  array (
    'operationId' => 'getInvoiceOutMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/invoiceout/metadata/attributes/{id}',
    'group' => 'documents/invoiceouts',
    'file' => 'paths/documents/invoiceouts/invoiceout-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getInvoiceOutMetadataStateById' => 
  array (
    'operationId' => 'getInvoiceOutMetadataStateById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/invoiceout/metadata/states/{id}',
    'group' => 'documents/invoiceouts',
    'file' => 'paths/documents/invoiceouts/invoiceout-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getInvoiceOutPositionById' => 
  array (
    'operationId' => 'getInvoiceOutPositionById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => NULL,
    'response_schema' => 'InvoiceOutPosition',
    'response_mode' => 'json',
    'path' => '/entity/invoiceout/{id}/positions/{positionId}',
    'group' => 'documents/invoiceouts',
    'file' => 'paths/documents/invoiceouts/invoiceout-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'getInvoiceOutPositions' => 
  array (
    'operationId' => 'getInvoiceOutPositions',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
      2 => 'limit',
      3 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'InvoiceOutPositionList',
    'response_mode' => 'json',
    'path' => '/entity/invoiceout/{id}/positions',
    'group' => 'documents/invoiceouts',
    'file' => 'paths/documents/invoiceouts/invoiceout-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getInvoiceOutTemplate' => 
  array (
    'operationId' => 'getInvoiceOutTemplate',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'InvoiceOut',
    'response_mode' => 'json',
    'path' => '/entity/invoiceout/new',
    'group' => 'documents/invoiceouts',
    'file' => 'paths/documents/invoiceouts/invoiceout-new.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getLossById' => 
  array (
    'operationId' => 'getLossById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => NULL,
    'response_schema' => 'Loss',
    'response_mode' => 'json',
    'path' => '/entity/loss/{id}',
    'group' => 'documents/losses',
    'file' => 'paths/documents/losses/loss-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getLossList' => 
  array (
    'operationId' => 'getLossList',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
      2 => 'limit',
      3 => 'offset',
      4 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'LossList',
    'response_mode' => 'json',
    'path' => '/entity/loss',
    'group' => 'documents/losses',
    'file' => 'paths/documents/losses/losses.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getLossMetadata' => 
  array (
    'operationId' => 'getLossMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/loss/metadata',
    'group' => 'documents/losses',
    'file' => 'paths/documents/losses/loss-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getLossMetadataAttribute' => 
  array (
    'operationId' => 'getLossMetadataAttribute',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/loss/metadata/attributes',
    'group' => 'documents/losses',
    'file' => 'paths/documents/losses/loss-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getLossMetadataAttributeById' => 
  array (
    'operationId' => 'getLossMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/loss/metadata/attributes/{id}',
    'group' => 'documents/losses',
    'file' => 'paths/documents/losses/loss-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getLossMetadataStateById' => 
  array (
    'operationId' => 'getLossMetadataStateById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/loss/metadata/states/{id}',
    'group' => 'documents/losses',
    'file' => 'paths/documents/losses/loss-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getLossPositionById' => 
  array (
    'operationId' => 'getLossPositionById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => NULL,
    'response_schema' => 'LossPosition',
    'response_mode' => 'json',
    'path' => '/entity/loss/{id}/positions/{positionId}',
    'group' => 'documents/losses',
    'file' => 'paths/documents/losses/loss-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'getLossPositions' => 
  array (
    'operationId' => 'getLossPositions',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
      2 => 'limit',
      3 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'LossPositionList',
    'response_mode' => 'json',
    'path' => '/entity/loss/{id}/positions',
    'group' => 'documents/losses',
    'file' => 'paths/documents/losses/loss-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getLossTemplate' => 
  array (
    'operationId' => 'getLossTemplate',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'Loss',
    'response_mode' => 'json',
    'path' => '/entity/loss/new',
    'group' => 'documents/losses',
    'file' => 'paths/documents/losses/loss-new.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getMasterRetailStores' => 
  array (
    'operationId' => 'getMasterRetailStores',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
      5 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'RetailStoreList',
    'response_mode' => 'json',
    'path' => '/entity/retailstore/{retailStoreId}/masterRetailStores',
    'group' => 'dictionaries/retailstores',
    'file' => 'paths/dictionaries/retailstores/retailstore-master.yaml',
    'path_params' => 
    array (
      0 => 'retailStoreId',
    ),
  ),
  'getMetadata' => 
  array (
    'operationId' => 'getMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'Metadata',
    'response_mode' => 'json',
    'path' => '/entity/product/metadata',
    'group' => 'common/metadata',
    'file' => 'paths/common/metadata/metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getMoveById' => 
  array (
    'operationId' => 'getMoveById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => NULL,
    'response_schema' => 'Move',
    'response_mode' => 'json',
    'path' => '/entity/move/{id}',
    'group' => 'documents/moves',
    'file' => 'paths/documents/moves/move-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getMoveFiles' => 
  array (
    'operationId' => 'getMoveFiles',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'MetaList',
    'response_mode' => 'json',
    'path' => '/entity/move/{id}/files',
    'group' => 'documents/moves',
    'file' => 'paths/documents/moves/move-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getMoveList' => 
  array (
    'operationId' => 'getMoveList',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
      2 => 'limit',
      3 => 'offset',
      4 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'MoveList',
    'response_mode' => 'json',
    'path' => '/entity/move',
    'group' => 'documents/moves',
    'file' => 'paths/documents/moves/moves.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getMoveMetadata' => 
  array (
    'operationId' => 'getMoveMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/move/metadata',
    'group' => 'documents/moves',
    'file' => 'paths/documents/moves/move-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getMoveMetadataAttribute' => 
  array (
    'operationId' => 'getMoveMetadataAttribute',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/move/metadata/attributes',
    'group' => 'documents/moves',
    'file' => 'paths/documents/moves/move-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getMoveMetadataAttributeById' => 
  array (
    'operationId' => 'getMoveMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/move/metadata/attributes/{id}',
    'group' => 'documents/moves',
    'file' => 'paths/documents/moves/move-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getMoveMetadataStateById' => 
  array (
    'operationId' => 'getMoveMetadataStateById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/move/metadata/states/{id}',
    'group' => 'documents/moves',
    'file' => 'paths/documents/moves/move-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getMovePositionById' => 
  array (
    'operationId' => 'getMovePositionById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => NULL,
    'response_schema' => 'MovePosition',
    'response_mode' => 'json',
    'path' => '/entity/move/{id}/positions/{positionId}',
    'group' => 'documents/moves',
    'file' => 'paths/documents/moves/move-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'getMovePositions' => 
  array (
    'operationId' => 'getMovePositions',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
      2 => 'limit',
      3 => 'offset',
      4 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'MovePositionList',
    'response_mode' => 'json',
    'path' => '/entity/move/{id}/positions',
    'group' => 'documents/moves',
    'file' => 'paths/documents/moves/move-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getMoveTemplate' => 
  array (
    'operationId' => 'getMoveTemplate',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'Move',
    'response_mode' => 'json',
    'path' => '/entity/move/new',
    'group' => 'documents/moves',
    'file' => 'paths/documents/moves/move-new.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getNotificationSettings' => 
  array (
    'operationId' => 'getNotificationSettings',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'NotificationSettings',
    'response_mode' => 'json',
    'path' => '/notification/settings',
    'group' => 'dictionaries/notifications',
    'file' => 'paths/dictionaries/notifications/notification-settings.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getOrganizationAccountById' => 
  array (
    'operationId' => 'getOrganizationAccountById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'Account',
    'response_mode' => 'json',
    'path' => '/entity/organization/{id}/accounts/{accountId}',
    'group' => 'dictionaries/organizations',
    'file' => 'paths/dictionaries/organizations/organization-account-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'accountId',
    ),
  ),
  'getOrganizationAccounts' => 
  array (
    'operationId' => 'getOrganizationAccounts',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'Context',
    'response_mode' => 'json',
    'path' => '/entity/organization/{id}/accounts',
    'group' => 'dictionaries/organizations',
    'file' => 'paths/dictionaries/organizations/organization-accounts.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getOrganizationById' => 
  array (
    'operationId' => 'getOrganizationById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'Organization',
    'response_mode' => 'json',
    'path' => '/entity/organization/{id}',
    'group' => 'dictionaries/organizations',
    'file' => 'paths/dictionaries/organizations/organization-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getOrganizationMetadata' => 
  array (
    'operationId' => 'getOrganizationMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'Metadata',
    'response_mode' => 'json',
    'path' => '/entity/organization/metadata',
    'group' => 'dictionaries/organizations',
    'file' => 'paths/dictionaries/organizations/organization-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getOrganizationMetadataAttributeById' => 
  array (
    'operationId' => 'getOrganizationMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/organization/metadata/attributes/{id}',
    'group' => 'dictionaries/organizations',
    'file' => 'paths/dictionaries/organizations/organization-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getOrganizationMetadataAttributes' => 
  array (
    'operationId' => 'getOrganizationMetadataAttributes',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/organization/metadata/attributes',
    'group' => 'dictionaries/organizations',
    'file' => 'paths/dictionaries/organizations/organization-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getOrganizations' => 
  array (
    'operationId' => 'getOrganizations',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
      5 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'OrganizationList',
    'response_mode' => 'json',
    'path' => '/entity/organization',
    'group' => 'dictionaries/organizations',
    'file' => 'paths/dictionaries/organizations/organizations.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getPaymentInById' => 
  array (
    'operationId' => 'getPaymentInById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'PaymentIn',
    'response_mode' => 'json',
    'path' => '/entity/paymentin/{id}',
    'group' => 'documents/paymentins',
    'file' => 'paths/documents/paymentins/paymentin-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getPaymentInFile' => 
  array (
    'operationId' => 'getPaymentInFile',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'File',
    'response_mode' => 'json',
    'path' => '/entity/paymentin/{id}/files/{fileId}',
    'group' => 'documents/paymentins',
    'file' => 'paths/documents/paymentins/paymentin-file-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
  ),
  'getPaymentInFiles' => 
  array (
    'operationId' => 'getPaymentInFiles',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'MetaList',
    'response_mode' => 'json',
    'path' => '/entity/paymentin/{id}/files',
    'group' => 'documents/paymentins',
    'file' => 'paths/documents/paymentins/paymentin-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getPaymentInList' => 
  array (
    'operationId' => 'getPaymentInList',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'limit',
      2 => 'offset',
      3 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'PaymentInList',
    'response_mode' => 'json',
    'path' => '/entity/paymentin',
    'group' => 'documents/paymentins',
    'file' => 'paths/documents/paymentins/paymentins.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getPaymentInMetadata' => 
  array (
    'operationId' => 'getPaymentInMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/paymentin/metadata',
    'group' => 'documents/paymentins',
    'file' => 'paths/documents/paymentins/paymentin-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getPaymentInMetadataAttribute' => 
  array (
    'operationId' => 'getPaymentInMetadataAttribute',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/paymentin/metadata/attributes',
    'group' => 'documents/paymentins',
    'file' => 'paths/documents/paymentins/paymentin-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getPaymentInMetadataAttributeById' => 
  array (
    'operationId' => 'getPaymentInMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/paymentin/metadata/attributes/{id}',
    'group' => 'documents/paymentins',
    'file' => 'paths/documents/paymentins/paymentin-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getPaymentInMetadataStateById' => 
  array (
    'operationId' => 'getPaymentInMetadataStateById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/paymentin/metadata/states/{id}',
    'group' => 'documents/paymentins',
    'file' => 'paths/documents/paymentins/paymentin-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getPaymentInTemplate' => 
  array (
    'operationId' => 'getPaymentInTemplate',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'PaymentIn',
    'response_mode' => 'json',
    'path' => '/entity/paymentin/new',
    'group' => 'documents/paymentins',
    'file' => 'paths/documents/paymentins/paymentin-new.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getPaymentOutById' => 
  array (
    'operationId' => 'getPaymentOutById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'PaymentOut',
    'response_mode' => 'json',
    'path' => '/entity/paymentout/{id}',
    'group' => 'documents/paymentouts',
    'file' => 'paths/documents/paymentouts/paymentout-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getPaymentOutFile' => 
  array (
    'operationId' => 'getPaymentOutFile',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'File',
    'response_mode' => 'json',
    'path' => '/entity/paymentout/{id}/files/{fileId}',
    'group' => 'documents/paymentouts',
    'file' => 'paths/documents/paymentouts/paymentout-file-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
  ),
  'getPaymentOutFiles' => 
  array (
    'operationId' => 'getPaymentOutFiles',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'MetaList',
    'response_mode' => 'json',
    'path' => '/entity/paymentout/{id}/files',
    'group' => 'documents/paymentouts',
    'file' => 'paths/documents/paymentouts/paymentout-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getPaymentOutList' => 
  array (
    'operationId' => 'getPaymentOutList',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'limit',
      2 => 'offset',
      3 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'PaymentOutList',
    'response_mode' => 'json',
    'path' => '/entity/paymentout',
    'group' => 'documents/paymentouts',
    'file' => 'paths/documents/paymentouts/paymentouts.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getPaymentOutMetadata' => 
  array (
    'operationId' => 'getPaymentOutMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/paymentout/metadata',
    'group' => 'documents/paymentouts',
    'file' => 'paths/documents/paymentouts/paymentout-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getPaymentOutMetadataAttribute' => 
  array (
    'operationId' => 'getPaymentOutMetadataAttribute',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/paymentout/metadata/attributes',
    'group' => 'documents/paymentouts',
    'file' => 'paths/documents/paymentouts/paymentout-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getPaymentOutMetadataAttributeById' => 
  array (
    'operationId' => 'getPaymentOutMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/paymentout/metadata/attributes/{id}',
    'group' => 'documents/paymentouts',
    'file' => 'paths/documents/paymentouts/paymentout-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getPaymentOutMetadataStateById' => 
  array (
    'operationId' => 'getPaymentOutMetadataStateById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/paymentout/metadata/states/{id}',
    'group' => 'documents/paymentouts',
    'file' => 'paths/documents/paymentouts/paymentout-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getPaymentOutTemplate' => 
  array (
    'operationId' => 'getPaymentOutTemplate',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'PaymentOut',
    'response_mode' => 'json',
    'path' => '/entity/paymentout/new',
    'group' => 'documents/paymentouts',
    'file' => 'paths/documents/paymentouts/paymentout-new.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getPersonalDiscountById' => 
  array (
    'operationId' => 'getPersonalDiscountById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'PersonalDiscount',
    'response_mode' => 'json',
    'path' => '/entity/personaldiscount/{id}',
    'group' => 'dictionaries/discounts',
    'file' => 'paths/dictionaries/discounts/personaldiscount-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getPrepaymentReturnById' => 
  array (
    'operationId' => 'getPrepaymentReturnById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => NULL,
    'response_schema' => 'PrepaymentReturn',
    'response_mode' => 'json',
    'path' => '/entity/prepaymentreturn/{id}',
    'group' => 'documents/prepaymentreturns',
    'file' => 'paths/documents/prepaymentreturns/prepaymentreturn-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getPrepaymentReturnList' => 
  array (
    'operationId' => 'getPrepaymentReturnList',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
      2 => 'limit',
      3 => 'offset',
      4 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'PrepaymentReturnList',
    'response_mode' => 'json',
    'path' => '/entity/prepaymentreturn',
    'group' => 'documents/prepaymentreturns',
    'file' => 'paths/documents/prepaymentreturns/prepaymentreturns.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getPrepaymentReturnMetadata' => 
  array (
    'operationId' => 'getPrepaymentReturnMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/prepaymentreturn/metadata',
    'group' => 'documents/prepaymentreturns',
    'file' => 'paths/documents/prepaymentreturns/prepaymentreturn-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getPrepaymentReturnMetadataAttribute' => 
  array (
    'operationId' => 'getPrepaymentReturnMetadataAttribute',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/prepaymentreturn/metadata/attributes',
    'group' => 'documents/prepaymentreturns',
    'file' => 'paths/documents/prepaymentreturns/prepaymentreturn-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getPrepaymentReturnMetadataAttributeById' => 
  array (
    'operationId' => 'getPrepaymentReturnMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/prepaymentreturn/metadata/attributes/{id}',
    'group' => 'documents/prepaymentreturns',
    'file' => 'paths/documents/prepaymentreturns/prepaymentreturn-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getPrepaymentReturnMetadataStateById' => 
  array (
    'operationId' => 'getPrepaymentReturnMetadataStateById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/prepaymentreturn/metadata/states/{id}',
    'group' => 'documents/prepaymentreturns',
    'file' => 'paths/documents/prepaymentreturns/prepaymentreturn-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getPrepaymentReturnPositionById' => 
  array (
    'operationId' => 'getPrepaymentReturnPositionById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => NULL,
    'response_schema' => 'PrepaymentReturnPosition',
    'response_mode' => 'json',
    'path' => '/entity/prepaymentreturn/{id}/positions/{positionId}',
    'group' => 'documents/prepaymentreturns',
    'file' => 'paths/documents/prepaymentreturns/prepaymentreturn-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'getPrepaymentReturnPositions' => 
  array (
    'operationId' => 'getPrepaymentReturnPositions',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
      2 => 'limit',
      3 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'PrepaymentReturnPositionList',
    'response_mode' => 'json',
    'path' => '/entity/prepaymentreturn/{id}/positions',
    'group' => 'documents/prepaymentreturns',
    'file' => 'paths/documents/prepaymentreturns/prepaymentreturn-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getPriceTypeById' => 
  array (
    'operationId' => 'getPriceTypeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'PriceType',
    'response_mode' => 'json',
    'path' => '/context/companysettings/pricetype/{id}',
    'group' => 'dictionaries/pricetypes',
    'file' => 'paths/dictionaries/pricetypes/pricetype-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getPriceTypes' => 
  array (
    'operationId' => 'getPriceTypes',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'PriceType',
    'response_mode' => 'json',
    'path' => '/context/companysettings/pricetype',
    'group' => 'dictionaries/pricetypes',
    'file' => 'paths/dictionaries/pricetypes/pricetypes.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getProcessingById' => 
  array (
    'operationId' => 'getProcessingById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'Processing',
    'response_mode' => 'json',
    'path' => '/entity/processing/{id}',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getProcessingFile' => 
  array (
    'operationId' => 'getProcessingFile',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'File',
    'response_mode' => 'json',
    'path' => '/entity/processing/{id}/files/{fileId}',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-file-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
  ),
  'getProcessingFiles' => 
  array (
    'operationId' => 'getProcessingFiles',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'MetaList',
    'response_mode' => 'json',
    'path' => '/entity/processing/{id}/files',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getProcessingMaterialById' => 
  array (
    'operationId' => 'getProcessingMaterialById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ProcessingMaterial',
    'response_mode' => 'json',
    'path' => '/entity/processing/{id}/materials/{positionId}',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-material-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'getProcessingMaterials' => 
  array (
    'operationId' => 'getProcessingMaterials',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'limit',
      2 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ProcessingMaterialList',
    'response_mode' => 'json',
    'path' => '/entity/processing/{id}/materials',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-materials.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getProcessingMetadata' => 
  array (
    'operationId' => 'getProcessingMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/processing/metadata',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getProcessingMetadataAttribute' => 
  array (
    'operationId' => 'getProcessingMetadataAttribute',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/processing/metadata/attributes',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getProcessingMetadataAttributeById' => 
  array (
    'operationId' => 'getProcessingMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/processing/metadata/attributes/{id}',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getProcessingMetadataStateById' => 
  array (
    'operationId' => 'getProcessingMetadataStateById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/processing/metadata/states/{id}',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getProcessingOrderById' => 
  array (
    'operationId' => 'getProcessingOrderById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ProcessingOrder',
    'response_mode' => 'json',
    'path' => '/entity/processingorder/{id}',
    'group' => 'documents/processingorders',
    'file' => 'paths/documents/processingorders/processingorder-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getProcessingOrderFile' => 
  array (
    'operationId' => 'getProcessingOrderFile',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'File',
    'response_mode' => 'json',
    'path' => '/entity/processingorder/{id}/files/{fileId}',
    'group' => 'documents/processingorders',
    'file' => 'paths/documents/processingorders/processingorder-file-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
  ),
  'getProcessingOrderFiles' => 
  array (
    'operationId' => 'getProcessingOrderFiles',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'MetaList',
    'response_mode' => 'json',
    'path' => '/entity/processingorder/{id}/files',
    'group' => 'documents/processingorders',
    'file' => 'paths/documents/processingorders/processingorder-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getProcessingOrderList' => 
  array (
    'operationId' => 'getProcessingOrderList',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'limit',
      2 => 'offset',
      3 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ProcessingOrderList',
    'response_mode' => 'json',
    'path' => '/entity/processingorder',
    'group' => 'documents/processingorders',
    'file' => 'paths/documents/processingorders/processingorders.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getProcessingOrderMetadata' => 
  array (
    'operationId' => 'getProcessingOrderMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/processingorder/metadata',
    'group' => 'documents/processingorders',
    'file' => 'paths/documents/processingorders/processingorder-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getProcessingOrderMetadataAttribute' => 
  array (
    'operationId' => 'getProcessingOrderMetadataAttribute',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/processingorder/metadata/attributes',
    'group' => 'documents/processingorders',
    'file' => 'paths/documents/processingorders/processingorder-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getProcessingOrderMetadataAttributeById' => 
  array (
    'operationId' => 'getProcessingOrderMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/processingorder/metadata/attributes/{id}',
    'group' => 'documents/processingorders',
    'file' => 'paths/documents/processingorders/processingorder-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getProcessingOrderMetadataStateById' => 
  array (
    'operationId' => 'getProcessingOrderMetadataStateById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/processingorder/metadata/states/{id}',
    'group' => 'documents/processingorders',
    'file' => 'paths/documents/processingorders/processingorder-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getProcessingOrderPositionById' => 
  array (
    'operationId' => 'getProcessingOrderPositionById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ProcessingOrderPosition',
    'response_mode' => 'json',
    'path' => '/entity/processingorder/{id}/positions/{positionId}',
    'group' => 'documents/processingorders',
    'file' => 'paths/documents/processingorders/processingorder-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'getProcessingOrderPositions' => 
  array (
    'operationId' => 'getProcessingOrderPositions',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'limit',
      2 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ProcessingOrderPosition',
    'response_mode' => 'json',
    'path' => '/entity/processingorder/{id}/positions',
    'group' => 'documents/processingorders',
    'file' => 'paths/documents/processingorders/processingorder-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getProcessingOrderTemplate' => 
  array (
    'operationId' => 'getProcessingOrderTemplate',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'ProcessingOrder',
    'response_mode' => 'json',
    'path' => '/entity/processingorder/new',
    'group' => 'documents/processingorders',
    'file' => 'paths/documents/processingorders/processingorder-new.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getProcessingPlanById' => 
  array (
    'operationId' => 'getProcessingPlanById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ProcessingPlan',
    'response_mode' => 'json',
    'path' => '/entity/processingplan/{id}',
    'group' => 'dictionaries/processingplans',
    'file' => 'paths/dictionaries/processingplans/processingplan-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getProcessingPlanFolderById' => 
  array (
    'operationId' => 'getProcessingPlanFolderById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'ProcessingPlanFolder',
    'response_mode' => 'json',
    'path' => '/entity/processingplanfolder/{id}',
    'group' => 'dictionaries/processingPlanFolders',
    'file' => 'paths/dictionaries/processingPlanFolders/processingplanfolders-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getProcessingPlanFolderMetadata' => 
  array (
    'operationId' => 'getProcessingPlanFolderMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'Metadata',
    'response_mode' => 'json',
    'path' => '/entity/processingplanfolder/metadata',
    'group' => 'dictionaries/processingPlanFolders',
    'file' => 'paths/dictionaries/processingPlanFolders/processingplanfolder-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getProcessingPlanFolders' => 
  array (
    'operationId' => 'getProcessingPlanFolders',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ProcessingPlanFolderList',
    'response_mode' => 'json',
    'path' => '/entity/processingplanfolder',
    'group' => 'dictionaries/processingPlanFolders',
    'file' => 'paths/dictionaries/processingPlanFolders/processingplanfolders.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getProcessingPlanMaterialById' => 
  array (
    'operationId' => 'getProcessingPlanMaterialById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ProcessingPlanMaterial',
    'response_mode' => 'json',
    'path' => '/entity/processingplan/{id}/materials/{positionId}',
    'group' => 'dictionaries/processingplans',
    'file' => 'paths/dictionaries/processingplans/processingplan-material-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'getProcessingPlanMaterials' => 
  array (
    'operationId' => 'getProcessingPlanMaterials',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'limit',
      2 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ProcessingPlanMaterialList',
    'response_mode' => 'json',
    'path' => '/entity/processingplan/{id}/materials',
    'group' => 'dictionaries/processingplans',
    'file' => 'paths/dictionaries/processingplans/processingplan-materials.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getProcessingPlanMetadata' => 
  array (
    'operationId' => 'getProcessingPlanMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'Metadata',
    'response_mode' => 'json',
    'path' => '/entity/processingplan/metadata',
    'group' => 'dictionaries/processingplans',
    'file' => 'paths/dictionaries/processingplans/processingplan-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getProcessingPlanMetadataAttribute' => 
  array (
    'operationId' => 'getProcessingPlanMetadataAttribute',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/processingplan/metadata/attributes',
    'group' => 'dictionaries/processingplans',
    'file' => 'paths/dictionaries/processingplans/processingplan-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getProcessingPlanMetadataAttributeById' => 
  array (
    'operationId' => 'getProcessingPlanMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/processingplan/metadata/attributes/{id}',
    'group' => 'dictionaries/processingplans',
    'file' => 'paths/dictionaries/processingplans/processingplan-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getProcessingPlanProductById' => 
  array (
    'operationId' => 'getProcessingPlanProductById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ProcessingPlanProduct',
    'response_mode' => 'json',
    'path' => '/entity/processingplan/{id}/products/{positionId}',
    'group' => 'dictionaries/processingplans',
    'file' => 'paths/dictionaries/processingplans/processingplan-product-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'getProcessingPlanProducts' => 
  array (
    'operationId' => 'getProcessingPlanProducts',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'limit',
      2 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ProcessingPlanProductList',
    'response_mode' => 'json',
    'path' => '/entity/processingplan/{id}/products',
    'group' => 'dictionaries/processingplans',
    'file' => 'paths/dictionaries/processingplans/processingplan-products.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getProcessingPlanStageById' => 
  array (
    'operationId' => 'getProcessingPlanStageById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ProcessingPlanStage',
    'response_mode' => 'json',
    'path' => '/entity/processingplan/{id}/stages/{positionId}',
    'group' => 'dictionaries/processingplans',
    'file' => 'paths/dictionaries/processingplans/processingplan-stage-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'getProcessingPlanStages' => 
  array (
    'operationId' => 'getProcessingPlanStages',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'limit',
      2 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ProcessingPlanStageList',
    'response_mode' => 'json',
    'path' => '/entity/processingplan/{id}/stages',
    'group' => 'dictionaries/processingplans',
    'file' => 'paths/dictionaries/processingplans/processingplan-stages.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getProcessingPlans' => 
  array (
    'operationId' => 'getProcessingPlans',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
      5 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ProcessingPlanList',
    'response_mode' => 'json',
    'path' => '/entity/processingplan',
    'group' => 'dictionaries/processingplans',
    'file' => 'paths/dictionaries/processingplans/processingplans.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getProcessingProcessById' => 
  array (
    'operationId' => 'getProcessingProcessById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ProcessingProcess',
    'response_mode' => 'json',
    'path' => '/entity/processingprocess/{id}',
    'group' => 'dictionaries/processingprocesses',
    'file' => 'paths/dictionaries/processingprocesses/processingprocess-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getProcessingProcessPositionById' => 
  array (
    'operationId' => 'getProcessingProcessPositionById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ProcessingProcessPosition',
    'response_mode' => 'json',
    'path' => '/entity/processingprocess/{id}/positions/{positionId}',
    'group' => 'dictionaries/processingprocesses',
    'file' => 'paths/dictionaries/processingprocesses/processingprocess-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'getProcessingProcessPositions' => 
  array (
    'operationId' => 'getProcessingProcessPositions',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'limit',
      2 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ProcessingProcessPositionList',
    'response_mode' => 'json',
    'path' => '/entity/processingprocess/{id}/positions',
    'group' => 'dictionaries/processingprocesses',
    'file' => 'paths/dictionaries/processingprocesses/processingprocess-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getProcessingProcesses' => 
  array (
    'operationId' => 'getProcessingProcesses',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ProcessingProcessList',
    'response_mode' => 'json',
    'path' => '/entity/processingprocess',
    'group' => 'dictionaries/processingprocesses',
    'file' => 'paths/dictionaries/processingprocesses/processingprocesses.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getProcessingProductById' => 
  array (
    'operationId' => 'getProcessingProductById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ProcessingProduct',
    'response_mode' => 'json',
    'path' => '/entity/processing/{id}/products/{positionId}',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-product-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'getProcessingProducts' => 
  array (
    'operationId' => 'getProcessingProducts',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'limit',
      2 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ProcessingProductList',
    'response_mode' => 'json',
    'path' => '/entity/processing/{id}/products',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-products.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getProcessingStageById' => 
  array (
    'operationId' => 'getProcessingStageById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ProcessingStage',
    'response_mode' => 'json',
    'path' => '/entity/processingstage/{id}',
    'group' => 'dictionaries/processingstages',
    'file' => 'paths/dictionaries/processingstages/processingstage-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getProcessingStages' => 
  array (
    'operationId' => 'getProcessingStages',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ProcessingStageList',
    'response_mode' => 'json',
    'path' => '/entity/processingstage',
    'group' => 'dictionaries/processingstages',
    'file' => 'paths/dictionaries/processingstages/processingstages.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getProcessingTemplate' => 
  array (
    'operationId' => 'getProcessingTemplate',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'Processing',
    'response_mode' => 'json',
    'path' => '/entity/processing/new',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-new.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getProcessings' => 
  array (
    'operationId' => 'getProcessings',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'limit',
      2 => 'offset',
      3 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ProcessingList',
    'response_mode' => 'json',
    'path' => '/entity/processing',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processings.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getProductById' => 
  array (
    'operationId' => 'getProductById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => NULL,
    'response_schema' => 'Product',
    'response_mode' => 'json',
    'path' => '/entity/product/{id}',
    'group' => 'dictionaries/products',
    'file' => 'paths/dictionaries/products/product-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getProductFiles' => 
  array (
    'operationId' => 'getProductFiles',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'MetaList',
    'response_mode' => 'json',
    'path' => '/entity/product/{id}/files',
    'group' => 'dictionaries/products',
    'file' => 'paths/dictionaries/products/product-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getProductFolderById' => 
  array (
    'operationId' => 'getProductFolderById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ProductFolder',
    'response_mode' => 'json',
    'path' => '/entity/productfolder/{id}',
    'group' => 'dictionaries/productFolders',
    'file' => 'paths/dictionaries/productFolders/productFolders-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getProductFolders' => 
  array (
    'operationId' => 'getProductFolders',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
      5 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ProductFolderList',
    'response_mode' => 'json',
    'path' => '/entity/productfolder',
    'group' => 'dictionaries/productFolders',
    'file' => 'paths/dictionaries/productFolders/productFolders.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getProductImages' => 
  array (
    'operationId' => 'getProductImages',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'fields',
      1 => 'limit',
      2 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'MetaList',
    'response_mode' => 'json',
    'path' => '/entity/product/{id}/images',
    'group' => 'dictionaries/products',
    'file' => 'paths/dictionaries/products/product-images.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getProductStoreBalanceById' => 
  array (
    'operationId' => 'getProductStoreBalanceById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'StoreBalance',
    'response_mode' => 'json',
    'path' => '/entity/product/{id}/storebalances/{storeBalanceId}',
    'group' => 'dictionaries/products',
    'file' => 'paths/dictionaries/products/product-storebalance-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'storeBalanceId',
    ),
  ),
  'getProductStoreBalances' => 
  array (
    'operationId' => 'getProductStoreBalances',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'StoreBalanceList',
    'response_mode' => 'json',
    'path' => '/entity/product/{id}/storebalances',
    'group' => 'dictionaries/products',
    'file' => 'paths/dictionaries/products/product-storebalances.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getProductionTaskMetadataAttribute' => 
  array (
    'operationId' => 'getProductionTaskMetadataAttribute',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/productiontask/metadata/attributes',
    'group' => 'documents/productiontasks',
    'file' => 'paths/documents/productiontasks/productiontask-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getProducts' => 
  array (
    'operationId' => 'getProducts',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
      2 => 'filter',
      3 => 'limit',
      4 => 'offset',
      5 => 'order',
      6 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ProductList',
    'response_mode' => 'json',
    'path' => '/entity/product',
    'group' => 'dictionaries/products',
    'file' => 'paths/dictionaries/products/products.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getProjectById' => 
  array (
    'operationId' => 'getProjectById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'Project',
    'response_mode' => 'json',
    'path' => '/entity/project/{id}',
    'group' => 'dictionaries/projects',
    'file' => 'paths/dictionaries/projects/project-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getProjectMetadata' => 
  array (
    'operationId' => 'getProjectMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'Metadata',
    'response_mode' => 'json',
    'path' => '/entity/project/metadata',
    'group' => 'dictionaries/projects',
    'file' => 'paths/dictionaries/projects/project-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getProjectMetadataAttributeById' => 
  array (
    'operationId' => 'getProjectMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/project/metadata/attributes/{id}',
    'group' => 'dictionaries/projects',
    'file' => 'paths/dictionaries/projects/project-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getProjectMetadataAttributes' => 
  array (
    'operationId' => 'getProjectMetadataAttributes',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/project/metadata/attributes',
    'group' => 'dictionaries/projects',
    'file' => 'paths/dictionaries/projects/project-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getProjects' => 
  array (
    'operationId' => 'getProjects',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
      5 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ProjectList',
    'response_mode' => 'json',
    'path' => '/entity/project',
    'group' => 'dictionaries/projects',
    'file' => 'paths/dictionaries/projects/projects.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getPurchaseOrderById' => 
  array (
    'operationId' => 'getPurchaseOrderById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => NULL,
    'response_schema' => 'PurchaseOrder',
    'response_mode' => 'json',
    'path' => '/entity/purchaseorder/{id}',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorder-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getPurchaseOrderList' => 
  array (
    'operationId' => 'getPurchaseOrderList',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
      2 => 'limit',
      3 => 'offset',
      4 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'PurchaseOrderList',
    'response_mode' => 'json',
    'path' => '/entity/purchaseorder',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorders.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getPurchaseOrderMetadata' => 
  array (
    'operationId' => 'getPurchaseOrderMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/purchaseorder/metadata',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorder-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getPurchaseOrderMetadataAttribute' => 
  array (
    'operationId' => 'getPurchaseOrderMetadataAttribute',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/purchaseorder/metadata/attributes',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorder-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getPurchaseOrderMetadataAttributeById' => 
  array (
    'operationId' => 'getPurchaseOrderMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/purchaseorder/metadata/attributes/{id}',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorder-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getPurchaseOrderMetadataStateById' => 
  array (
    'operationId' => 'getPurchaseOrderMetadataStateById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/purchaseorder/metadata/states/{id}',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorder-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getPurchaseOrderNoteById' => 
  array (
    'operationId' => 'getPurchaseOrderNoteById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'EventNote',
    'response_mode' => 'json',
    'path' => '/entity/purchaseorder/{id}/notes/{noteId}',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorder-note-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'noteId',
    ),
  ),
  'getPurchaseOrderNotes' => 
  array (
    'operationId' => 'getPurchaseOrderNotes',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'limit',
      2 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'EventNoteList',
    'response_mode' => 'json',
    'path' => '/entity/purchaseorder/{id}/notes',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorder-notes.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getPurchaseOrderPositionById' => 
  array (
    'operationId' => 'getPurchaseOrderPositionById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => NULL,
    'response_schema' => 'PurchaseOrderPosition',
    'response_mode' => 'json',
    'path' => '/entity/purchaseorder/{id}/positions/{positionId}',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorder-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'getPurchaseOrderPositions' => 
  array (
    'operationId' => 'getPurchaseOrderPositions',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
      2 => 'limit',
      3 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'PurchaseOrderPositionList',
    'response_mode' => 'json',
    'path' => '/entity/purchaseorder/{id}/positions',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorder-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getPurchaseOrderTemplate' => 
  array (
    'operationId' => 'getPurchaseOrderTemplate',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'PurchaseOrder',
    'response_mode' => 'json',
    'path' => '/entity/purchaseorder/new',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorder-new.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getPurchaseReturnById' => 
  array (
    'operationId' => 'getPurchaseReturnById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => NULL,
    'response_schema' => 'PurchaseReturn',
    'response_mode' => 'json',
    'path' => '/entity/purchasereturn/{id}',
    'group' => 'documents/purchasereturns',
    'file' => 'paths/documents/purchasereturns/purchasereturn-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getPurchaseReturnFiles' => 
  array (
    'operationId' => 'getPurchaseReturnFiles',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'MetaList',
    'response_mode' => 'json',
    'path' => '/entity/purchasereturn/{id}/files',
    'group' => 'documents/purchasereturns',
    'file' => 'paths/documents/purchasereturns/purchasereturn-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getPurchaseReturnList' => 
  array (
    'operationId' => 'getPurchaseReturnList',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
      2 => 'limit',
      3 => 'offset',
      4 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'PurchaseReturnList',
    'response_mode' => 'json',
    'path' => '/entity/purchasereturn',
    'group' => 'documents/purchasereturns',
    'file' => 'paths/documents/purchasereturns/purchasereturns.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getPurchaseReturnMetadata' => 
  array (
    'operationId' => 'getPurchaseReturnMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/purchasereturn/metadata',
    'group' => 'documents/purchasereturns',
    'file' => 'paths/documents/purchasereturns/purchasereturn-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getPurchaseReturnMetadataAttribute' => 
  array (
    'operationId' => 'getPurchaseReturnMetadataAttribute',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/purchasereturn/metadata/attributes',
    'group' => 'documents/purchasereturns',
    'file' => 'paths/documents/purchasereturns/purchasereturn-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getPurchaseReturnMetadataAttributeById' => 
  array (
    'operationId' => 'getPurchaseReturnMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/purchasereturn/metadata/attributes/{id}',
    'group' => 'documents/purchasereturns',
    'file' => 'paths/documents/purchasereturns/purchasereturn-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getPurchaseReturnMetadataStateById' => 
  array (
    'operationId' => 'getPurchaseReturnMetadataStateById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/purchasereturn/metadata/states/{id}',
    'group' => 'documents/purchasereturns',
    'file' => 'paths/documents/purchasereturns/purchasereturn-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getPurchaseReturnPositionById' => 
  array (
    'operationId' => 'getPurchaseReturnPositionById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => NULL,
    'response_schema' => 'PurchaseReturnPosition',
    'response_mode' => 'json',
    'path' => '/entity/purchasereturn/{id}/positions/{positionId}',
    'group' => 'documents/purchasereturns',
    'file' => 'paths/documents/purchasereturns/purchasereturn-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'getPurchaseReturnPositions' => 
  array (
    'operationId' => 'getPurchaseReturnPositions',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
      2 => 'limit',
      3 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'PurchaseReturnPositionList',
    'response_mode' => 'json',
    'path' => '/entity/purchasereturn/{id}/positions',
    'group' => 'documents/purchasereturns',
    'file' => 'paths/documents/purchasereturns/purchasereturn-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getPurchaseReturnTemplate' => 
  array (
    'operationId' => 'getPurchaseReturnTemplate',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'PurchaseReturn',
    'response_mode' => 'json',
    'path' => '/entity/purchasereturn/new',
    'group' => 'documents/purchasereturns',
    'file' => 'paths/documents/purchasereturns/purchasereturn-new.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getRegionById' => 
  array (
    'operationId' => 'getRegionById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'Region',
    'response_mode' => 'json',
    'path' => '/entity/region/{id}',
    'group' => 'dictionaries/regions',
    'file' => 'paths/dictionaries/regions/region-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getRegions' => 
  array (
    'operationId' => 'getRegions',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
      5 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'RegionList',
    'response_mode' => 'json',
    'path' => '/entity/region',
    'group' => 'dictionaries/regions',
    'file' => 'paths/dictionaries/regions/regions.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getRetailDemandById' => 
  array (
    'operationId' => 'getRetailDemandById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => NULL,
    'response_schema' => 'RetailDemand',
    'response_mode' => 'json',
    'path' => '/entity/retaildemand/{id}',
    'group' => 'documents/retaildemands',
    'file' => 'paths/documents/retaildemands/retaildemand-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getRetailDemandList' => 
  array (
    'operationId' => 'getRetailDemandList',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
      2 => 'limit',
      3 => 'offset',
      4 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'RetailDemandList',
    'response_mode' => 'json',
    'path' => '/entity/retaildemand',
    'group' => 'documents/retaildemands',
    'file' => 'paths/documents/retaildemands/retaildemands.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getRetailDemandMetadata' => 
  array (
    'operationId' => 'getRetailDemandMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/retaildemand/metadata',
    'group' => 'documents/retaildemands',
    'file' => 'paths/documents/retaildemands/retaildemand-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getRetailDemandMetadataAttribute' => 
  array (
    'operationId' => 'getRetailDemandMetadataAttribute',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/retaildemand/metadata/attributes',
    'group' => 'documents/retaildemands',
    'file' => 'paths/documents/retaildemands/retaildemand-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getRetailDemandMetadataAttributeById' => 
  array (
    'operationId' => 'getRetailDemandMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/retaildemand/metadata/attributes/{id}',
    'group' => 'documents/retaildemands',
    'file' => 'paths/documents/retaildemands/retaildemand-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getRetailDemandMetadataStateById' => 
  array (
    'operationId' => 'getRetailDemandMetadataStateById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/retaildemand/metadata/states/{id}',
    'group' => 'documents/retaildemands',
    'file' => 'paths/documents/retaildemands/retaildemand-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getRetailDemandPositionById' => 
  array (
    'operationId' => 'getRetailDemandPositionById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => NULL,
    'response_schema' => 'RetailDemandPosition',
    'response_mode' => 'json',
    'path' => '/entity/retaildemand/{id}/positions/{positionId}',
    'group' => 'documents/retaildemands',
    'file' => 'paths/documents/retaildemands/retaildemand-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'getRetailDemandPositions' => 
  array (
    'operationId' => 'getRetailDemandPositions',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
      2 => 'limit',
      3 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'RetailDemandPositionList',
    'response_mode' => 'json',
    'path' => '/entity/retaildemand/{id}/positions',
    'group' => 'documents/retaildemands',
    'file' => 'paths/documents/retaildemands/retaildemand-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getRetailDemandTemplate' => 
  array (
    'operationId' => 'getRetailDemandTemplate',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'RetailDemand',
    'response_mode' => 'json',
    'path' => '/entity/retaildemand/new',
    'group' => 'documents/retaildemands',
    'file' => 'paths/documents/retaildemands/retaildemand-new.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getRetailDrawerCashInById' => 
  array (
    'operationId' => 'getRetailDrawerCashInById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'RetailDrawerCashIn',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashin/{id}',
    'group' => 'documents/retaildrawercashins',
    'file' => 'paths/documents/retaildrawercashins/retaildrawercashin-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getRetailDrawerCashInFiles' => 
  array (
    'operationId' => 'getRetailDrawerCashInFiles',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'MetaList',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashin/{id}/files',
    'group' => 'documents/retaildrawercashins',
    'file' => 'paths/documents/retaildrawercashins/retaildrawercashin-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getRetailDrawerCashInList' => 
  array (
    'operationId' => 'getRetailDrawerCashInList',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'limit',
      2 => 'offset',
      3 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'RetailDrawerCashInList',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashin',
    'group' => 'documents/retaildrawercashins',
    'file' => 'paths/documents/retaildrawercashins/retaildrawercashins.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getRetailDrawerCashInMetadata' => 
  array (
    'operationId' => 'getRetailDrawerCashInMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashin/metadata',
    'group' => 'documents/retaildrawercashins',
    'file' => 'paths/documents/retaildrawercashins/retaildrawercashin-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getRetailDrawerCashInMetadataAttribute' => 
  array (
    'operationId' => 'getRetailDrawerCashInMetadataAttribute',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashin/metadata/attributes',
    'group' => 'documents/retaildrawercashins',
    'file' => 'paths/documents/retaildrawercashins/retaildrawercashin-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getRetailDrawerCashInMetadataAttributeById' => 
  array (
    'operationId' => 'getRetailDrawerCashInMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashin/metadata/attributes/{id}',
    'group' => 'documents/retaildrawercashins',
    'file' => 'paths/documents/retaildrawercashins/retaildrawercashin-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getRetailDrawerCashInMetadataStateById' => 
  array (
    'operationId' => 'getRetailDrawerCashInMetadataStateById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashin/metadata/states/{id}',
    'group' => 'documents/retaildrawercashins',
    'file' => 'paths/documents/retaildrawercashins/retaildrawercashin-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getRetailDrawerCashInTemplate' => 
  array (
    'operationId' => 'getRetailDrawerCashInTemplate',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'RetailDrawerCashIn',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashin/new',
    'group' => 'documents/retaildrawercashins',
    'file' => 'paths/documents/retaildrawercashins/retaildrawercashin-new.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getRetailDrawerCashOutById' => 
  array (
    'operationId' => 'getRetailDrawerCashOutById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'RetailDrawerCashOut',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashout/{id}',
    'group' => 'documents/retaildrawercashouts',
    'file' => 'paths/documents/retaildrawercashouts/retaildrawercashout-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getRetailDrawerCashOutFile' => 
  array (
    'operationId' => 'getRetailDrawerCashOutFile',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'File',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashout/{id}/files/{fileId}',
    'group' => 'documents/retaildrawercashouts',
    'file' => 'paths/documents/retaildrawercashouts/retaildrawercashout-file-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'fileId',
    ),
  ),
  'getRetailDrawerCashOutFiles' => 
  array (
    'operationId' => 'getRetailDrawerCashOutFiles',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'MetaList',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashout/{id}/files',
    'group' => 'documents/retaildrawercashouts',
    'file' => 'paths/documents/retaildrawercashouts/retaildrawercashout-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getRetailDrawerCashOutList' => 
  array (
    'operationId' => 'getRetailDrawerCashOutList',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'limit',
      2 => 'offset',
      3 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'RetailDrawerCashOutList',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashout',
    'group' => 'documents/retaildrawercashouts',
    'file' => 'paths/documents/retaildrawercashouts/retaildrawercashouts.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getRetailDrawerCashOutMetadata' => 
  array (
    'operationId' => 'getRetailDrawerCashOutMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashout/metadata',
    'group' => 'documents/retaildrawercashouts',
    'file' => 'paths/documents/retaildrawercashouts/retaildrawercashout-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getRetailDrawerCashOutMetadataAttribute' => 
  array (
    'operationId' => 'getRetailDrawerCashOutMetadataAttribute',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashout/metadata/attributes',
    'group' => 'documents/retaildrawercashouts',
    'file' => 'paths/documents/retaildrawercashouts/retaildrawercashout-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getRetailDrawerCashOutMetadataAttributeById' => 
  array (
    'operationId' => 'getRetailDrawerCashOutMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashout/metadata/attributes/{id}',
    'group' => 'documents/retaildrawercashouts',
    'file' => 'paths/documents/retaildrawercashouts/retaildrawercashout-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getRetailDrawerCashOutMetadataStateById' => 
  array (
    'operationId' => 'getRetailDrawerCashOutMetadataStateById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashout/metadata/states/{id}',
    'group' => 'documents/retaildrawercashouts',
    'file' => 'paths/documents/retaildrawercashouts/retaildrawercashout-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getRetailDrawerCashOutTemplate' => 
  array (
    'operationId' => 'getRetailDrawerCashOutTemplate',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'RetailDrawerCashOut',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashout/new',
    'group' => 'documents/retaildrawercashouts',
    'file' => 'paths/documents/retaildrawercashouts/retaildrawercashout-new.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getRetailSalesReturnById' => 
  array (
    'operationId' => 'getRetailSalesReturnById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => NULL,
    'response_schema' => 'RetailSalesReturn',
    'response_mode' => 'json',
    'path' => '/entity/retailsalesreturn/{id}',
    'group' => 'documents/retailsalesreturns',
    'file' => 'paths/documents/retailsalesreturns/retailsalesreturn-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getRetailSalesReturnMetadata' => 
  array (
    'operationId' => 'getRetailSalesReturnMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/retailsalesreturn/metadata',
    'group' => 'documents/retailsalesreturns',
    'file' => 'paths/documents/retailsalesreturns/retailsalesreturn-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getRetailSalesReturnMetadataAttribute' => 
  array (
    'operationId' => 'getRetailSalesReturnMetadataAttribute',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/retailsalesreturn/metadata/attributes',
    'group' => 'documents/retailsalesreturns',
    'file' => 'paths/documents/retailsalesreturns/retailsalesreturn-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getRetailSalesReturnMetadataAttributeById' => 
  array (
    'operationId' => 'getRetailSalesReturnMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/retailsalesreturn/metadata/attributes/{id}',
    'group' => 'documents/retailsalesreturns',
    'file' => 'paths/documents/retailsalesreturns/retailsalesreturn-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getRetailSalesReturnMetadataStateById' => 
  array (
    'operationId' => 'getRetailSalesReturnMetadataStateById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/retailsalesreturn/metadata/states/{id}',
    'group' => 'documents/retailsalesreturns',
    'file' => 'paths/documents/retailsalesreturns/retailsalesreturn-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getRetailSalesReturnPositionById' => 
  array (
    'operationId' => 'getRetailSalesReturnPositionById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => NULL,
    'response_schema' => 'RetailSalesReturnPosition',
    'response_mode' => 'json',
    'path' => '/entity/retailsalesreturn/{id}/positions/{positionId}',
    'group' => 'documents/retailsalesreturns',
    'file' => 'paths/documents/retailsalesreturns/retailsalesreturn-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'getRetailSalesReturnPositions' => 
  array (
    'operationId' => 'getRetailSalesReturnPositions',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
      2 => 'limit',
      3 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'RetailSalesReturnPositionList',
    'response_mode' => 'json',
    'path' => '/entity/retailsalesreturn/{id}/positions',
    'group' => 'documents/retailsalesreturns',
    'file' => 'paths/documents/retailsalesreturns/retailsalesreturn-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getRetailSalesReturnTemplate' => 
  array (
    'operationId' => 'getRetailSalesReturnTemplate',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'RetailSalesReturn',
    'response_mode' => 'json',
    'path' => '/entity/retailsalesreturn/new',
    'group' => 'documents/retailsalesreturns',
    'file' => 'paths/documents/retailsalesreturns/retailsalesreturn-new.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getRetailSalesReturns' => 
  array (
    'operationId' => 'getRetailSalesReturns',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
      2 => 'limit',
      3 => 'offset',
      4 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'RetailSalesReturnList',
    'response_mode' => 'json',
    'path' => '/entity/retailsalesreturn',
    'group' => 'documents/retailsalesreturns',
    'file' => 'paths/documents/retailsalesreturns/retailsalesreturns.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getRetailShiftById' => 
  array (
    'operationId' => 'getRetailShiftById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'RetailShift',
    'response_mode' => 'json',
    'path' => '/entity/retailshift/{id}',
    'group' => 'documents/retailshifts',
    'file' => 'paths/documents/retailshifts/retailshift-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getRetailShiftMetadata' => 
  array (
    'operationId' => 'getRetailShiftMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/retailshift/metadata',
    'group' => 'documents/retailshifts',
    'file' => 'paths/documents/retailshifts/retailshift-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getRetailShiftMetadataAttribute' => 
  array (
    'operationId' => 'getRetailShiftMetadataAttribute',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/retailshift/metadata/attributes',
    'group' => 'documents/retailshifts',
    'file' => 'paths/documents/retailshifts/retailshift-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getRetailShiftMetadataAttributeById' => 
  array (
    'operationId' => 'getRetailShiftMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/retailshift/metadata/attributes/{id}',
    'group' => 'documents/retailshifts',
    'file' => 'paths/documents/retailshifts/retailshift-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getRetailShifts' => 
  array (
    'operationId' => 'getRetailShifts',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'limit',
      2 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'RetailShiftList',
    'response_mode' => 'json',
    'path' => '/entity/retailshift',
    'group' => 'documents/retailshifts',
    'file' => 'paths/documents/retailshifts/retailshifts.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getRetailStoreById' => 
  array (
    'operationId' => 'getRetailStoreById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'RetailStore',
    'response_mode' => 'json',
    'path' => '/entity/retailstore/{id}',
    'group' => 'dictionaries/retailstores',
    'file' => 'paths/dictionaries/retailstores/retailstore-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getRetailStores' => 
  array (
    'operationId' => 'getRetailStores',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
      5 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'RetailStoreList',
    'response_mode' => 'json',
    'path' => '/entity/retailstore',
    'group' => 'dictionaries/retailstores',
    'file' => 'paths/dictionaries/retailstores/retailstores.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getRoleAdmin' => 
  array (
    'operationId' => 'getRoleAdmin',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'EmployeeRole',
    'response_mode' => 'json',
    'path' => '/entity/role/admin',
    'group' => 'dictionaries/employees',
    'file' => 'paths/dictionaries/employees/role-admin.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getRoleCashier' => 
  array (
    'operationId' => 'getRoleCashier',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'EmployeeRole',
    'response_mode' => 'json',
    'path' => '/entity/role/cashier',
    'group' => 'dictionaries/employees',
    'file' => 'paths/dictionaries/employees/role-cashier.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getRoleIndividual' => 
  array (
    'operationId' => 'getRoleIndividual',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'EmployeeRole',
    'response_mode' => 'json',
    'path' => '/entity/role/individual',
    'group' => 'dictionaries/employees',
    'file' => 'paths/dictionaries/employees/role-individual.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getRoleOwner' => 
  array (
    'operationId' => 'getRoleOwner',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'EmployeeRole',
    'response_mode' => 'json',
    'path' => '/entity/role/owner',
    'group' => 'dictionaries/employees',
    'file' => 'paths/dictionaries/employees/role-owner.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getRoleWorker' => 
  array (
    'operationId' => 'getRoleWorker',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'EmployeeRole',
    'response_mode' => 'json',
    'path' => '/entity/role/worker',
    'group' => 'dictionaries/employees',
    'file' => 'paths/dictionaries/employees/role-worker.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getSalePlatformById' => 
  array (
    'operationId' => 'getSalePlatformById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'SalePlatform',
    'response_mode' => 'json',
    'path' => '/entity/saleplatform/{id}',
    'group' => 'dictionaries/saleplatforms',
    'file' => 'paths/dictionaries/saleplatforms/saleplatform-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getSalePlatforms' => 
  array (
    'operationId' => 'getSalePlatforms',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'filter',
      1 => 'limit',
      2 => 'offset',
      3 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'SalePlatformList',
    'response_mode' => 'json',
    'path' => '/entity/saleplatform',
    'group' => 'dictionaries/saleplatforms',
    'file' => 'paths/dictionaries/saleplatforms/saleplatforms.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getSalesChannelById' => 
  array (
    'operationId' => 'getSalesChannelById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'SalesChannel',
    'response_mode' => 'json',
    'path' => '/entity/saleschannel/{id}',
    'group' => 'dictionaries/saleschannels',
    'file' => 'paths/dictionaries/saleschannels/saleschannel-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getSalesChannels' => 
  array (
    'operationId' => 'getSalesChannels',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
      5 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'SalesChannelList',
    'response_mode' => 'json',
    'path' => '/entity/saleschannel',
    'group' => 'dictionaries/saleschannels',
    'file' => 'paths/dictionaries/saleschannels/saleschannels.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getSalesReturnById' => 
  array (
    'operationId' => 'getSalesReturnById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => NULL,
    'response_schema' => 'SalesReturn',
    'response_mode' => 'json',
    'path' => '/entity/salesreturn/{id}',
    'group' => 'documents/salesreturns',
    'file' => 'paths/documents/salesreturns/salesreturn-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getSalesReturnList' => 
  array (
    'operationId' => 'getSalesReturnList',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
      2 => 'limit',
      3 => 'offset',
      4 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'SalesReturnList',
    'response_mode' => 'json',
    'path' => '/entity/salesreturn',
    'group' => 'documents/salesreturns',
    'file' => 'paths/documents/salesreturns/salesreturns.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getSalesReturnMetadata' => 
  array (
    'operationId' => 'getSalesReturnMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/salesreturn/metadata',
    'group' => 'documents/salesreturns',
    'file' => 'paths/documents/salesreturns/salesreturn-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getSalesReturnMetadataAttribute' => 
  array (
    'operationId' => 'getSalesReturnMetadataAttribute',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/salesreturn/metadata/attributes',
    'group' => 'documents/salesreturns',
    'file' => 'paths/documents/salesreturns/salesreturn-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getSalesReturnMetadataAttributeById' => 
  array (
    'operationId' => 'getSalesReturnMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/salesreturn/metadata/attributes/{id}',
    'group' => 'documents/salesreturns',
    'file' => 'paths/documents/salesreturns/salesreturn-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getSalesReturnMetadataStateById' => 
  array (
    'operationId' => 'getSalesReturnMetadataStateById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/salesreturn/metadata/states/{id}',
    'group' => 'documents/salesreturns',
    'file' => 'paths/documents/salesreturns/salesreturn-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getSalesReturnPositionById' => 
  array (
    'operationId' => 'getSalesReturnPositionById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => NULL,
    'response_schema' => 'SalesReturnPosition',
    'response_mode' => 'json',
    'path' => '/entity/salesreturn/{id}/positions/{positionId}',
    'group' => 'documents/salesreturns',
    'file' => 'paths/documents/salesreturns/salesreturn-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'getSalesReturnPositions' => 
  array (
    'operationId' => 'getSalesReturnPositions',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
      2 => 'limit',
      3 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'SalesReturnPositionList',
    'response_mode' => 'json',
    'path' => '/entity/salesreturn/{id}/positions',
    'group' => 'documents/salesreturns',
    'file' => 'paths/documents/salesreturns/salesreturn-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getSalesReturnTemplate' => 
  array (
    'operationId' => 'getSalesReturnTemplate',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'SalesReturn',
    'response_mode' => 'json',
    'path' => '/entity/salesreturn/new',
    'group' => 'documents/salesreturns',
    'file' => 'paths/documents/salesreturns/salesreturn-new.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getServiceById' => 
  array (
    'operationId' => 'getServiceById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'Service',
    'response_mode' => 'json',
    'path' => '/entity/service/{id}',
    'group' => 'dictionaries/services',
    'file' => 'paths/dictionaries/services/service-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getServiceFiles' => 
  array (
    'operationId' => 'getServiceFiles',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'MetaList',
    'response_mode' => 'json',
    'path' => '/entity/service/{id}/files',
    'group' => 'dictionaries/services',
    'file' => 'paths/dictionaries/services/service-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getServices' => 
  array (
    'operationId' => 'getServices',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
      5 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ServiceList',
    'response_mode' => 'json',
    'path' => '/entity/service',
    'group' => 'dictionaries/services',
    'file' => 'paths/dictionaries/services/services.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getSpecialPriceDiscountById' => 
  array (
    'operationId' => 'getSpecialPriceDiscountById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'SpecialPriceDiscount',
    'response_mode' => 'json',
    'path' => '/entity/specialpricediscount/{id}',
    'group' => 'dictionaries/discounts',
    'file' => 'paths/dictionaries/discounts/specialpricediscount-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getStoreById' => 
  array (
    'operationId' => 'getStoreById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'Store',
    'response_mode' => 'json',
    'path' => '/entity/store/{id}',
    'group' => 'dictionaries/stores',
    'file' => 'paths/dictionaries/stores/store-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getStoreMetadata' => 
  array (
    'operationId' => 'getStoreMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'StoreMetadata',
    'response_mode' => 'json',
    'path' => '/entity/store/metadata',
    'group' => 'dictionaries/stores',
    'file' => 'paths/dictionaries/stores/store-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getStoreMetadataAttribute' => 
  array (
    'operationId' => 'getStoreMetadataAttribute',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/store/metadata/attributes',
    'group' => 'dictionaries/stores',
    'file' => 'paths/dictionaries/stores/store-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getStoreMetadataAttributeById' => 
  array (
    'operationId' => 'getStoreMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/store/metadata/attributes/{id}',
    'group' => 'dictionaries/stores',
    'file' => 'paths/dictionaries/stores/store-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getStoreSlotById' => 
  array (
    'operationId' => 'getStoreSlotById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'StoreSlot',
    'response_mode' => 'json',
    'path' => '/entity/store/{storeId}/slots/{id}',
    'group' => 'dictionaries/stores',
    'file' => 'paths/dictionaries/stores/store-slot-by-id.yaml',
    'path_params' => 
    array (
      0 => 'storeId',
      1 => 'id',
    ),
  ),
  'getStoreSlots' => 
  array (
    'operationId' => 'getStoreSlots',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'StoreSlotList',
    'response_mode' => 'json',
    'path' => '/entity/store/{storeId}/slots',
    'group' => 'dictionaries/stores',
    'file' => 'paths/dictionaries/stores/store-slots.yaml',
    'path_params' => 
    array (
      0 => 'storeId',
    ),
  ),
  'getStoreZoneById' => 
  array (
    'operationId' => 'getStoreZoneById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'StoreZone',
    'response_mode' => 'json',
    'path' => '/entity/store/{storeId}/zones/{id}',
    'group' => 'dictionaries/stores',
    'file' => 'paths/dictionaries/stores/store-zone-by-id.yaml',
    'path_params' => 
    array (
      0 => 'storeId',
      1 => 'id',
    ),
  ),
  'getStoreZones' => 
  array (
    'operationId' => 'getStoreZones',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'StoreZoneList',
    'response_mode' => 'json',
    'path' => '/entity/store/{storeId}/zones',
    'group' => 'dictionaries/stores',
    'file' => 'paths/dictionaries/stores/store-zones.yaml',
    'path_params' => 
    array (
      0 => 'storeId',
    ),
  ),
  'getStores' => 
  array (
    'operationId' => 'getStores',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
      5 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'StoreList',
    'response_mode' => 'json',
    'path' => '/entity/store',
    'group' => 'dictionaries/stores',
    'file' => 'paths/dictionaries/stores/stores.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getSubscription' => 
  array (
    'operationId' => 'getSubscription',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'Subscription',
    'response_mode' => 'json',
    'path' => '/accountSettings/subscription',
    'group' => 'dictionaries/companysettings',
    'file' => 'paths/dictionaries/companysettings/companysubscription.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getSupplyById' => 
  array (
    'operationId' => 'getSupplyById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => NULL,
    'response_schema' => 'Supply',
    'response_mode' => 'json',
    'path' => '/entity/supply/{id}',
    'group' => 'documents/supplies',
    'file' => 'paths/documents/supplies/supply-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getSupplyFiles' => 
  array (
    'operationId' => 'getSupplyFiles',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'MetaList',
    'response_mode' => 'json',
    'path' => '/entity/supply/{id}/files',
    'group' => 'documents/supplies',
    'file' => 'paths/documents/supplies/supply-files.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getSupplyList' => 
  array (
    'operationId' => 'getSupplyList',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
      2 => 'limit',
      3 => 'offset',
      4 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'SupplyList',
    'response_mode' => 'json',
    'path' => '/entity/supply',
    'group' => 'documents/supplies',
    'file' => 'paths/documents/supplies/supplies.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getSupplyMetadata' => 
  array (
    'operationId' => 'getSupplyMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/supply/metadata',
    'group' => 'documents/supplies',
    'file' => 'paths/documents/supplies/supply-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getSupplyMetadataAttribute' => 
  array (
    'operationId' => 'getSupplyMetadataAttribute',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfoList',
    'response_mode' => 'json',
    'path' => '/entity/supply/metadata/attributes',
    'group' => 'documents/supplies',
    'file' => 'paths/documents/supplies/supply-metadata-attribute.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getSupplyMetadataAttributeById' => 
  array (
    'operationId' => 'getSupplyMetadataAttributeById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/supply/metadata/attributes/{id}',
    'group' => 'documents/supplies',
    'file' => 'paths/documents/supplies/supply-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getSupplyMetadataStateById' => 
  array (
    'operationId' => 'getSupplyMetadataStateById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/supply/metadata/states/{id}',
    'group' => 'documents/supplies',
    'file' => 'paths/documents/supplies/supply-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getSupplyPositionById' => 
  array (
    'operationId' => 'getSupplyPositionById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => NULL,
    'response_schema' => 'SupplyPosition',
    'response_mode' => 'json',
    'path' => '/entity/supply/{id}/positions/{positionId}',
    'group' => 'documents/supplies',
    'file' => 'paths/documents/supplies/supply-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'getSupplyPositions' => 
  array (
    'operationId' => 'getSupplyPositions',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
      2 => 'limit',
      3 => 'offset',
    ),
    'request_schema' => NULL,
    'response_schema' => 'SupplyPositionList',
    'response_mode' => 'json',
    'path' => '/entity/supply/{id}/positions',
    'group' => 'documents/supplies',
    'file' => 'paths/documents/supplies/supply-positions.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getSupplyTemplate' => 
  array (
    'operationId' => 'getSupplyTemplate',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'Supply',
    'response_mode' => 'json',
    'path' => '/entity/supply/new',
    'group' => 'documents/supplies',
    'file' => 'paths/documents/supplies/supply-new.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getTaskById' => 
  array (
    'operationId' => 'getTaskById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'Task',
    'response_mode' => 'json',
    'path' => '/entity/task/{id}',
    'group' => 'dictionaries/tasks',
    'file' => 'paths/dictionaries/tasks/task-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getTaskMetadata' => 
  array (
    'operationId' => 'getTaskMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'DocumentMetadata',
    'response_mode' => 'json',
    'path' => '/entity/task/metadata',
    'group' => 'dictionaries/tasks',
    'file' => 'paths/dictionaries/tasks/task-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getTaskNoteById' => 
  array (
    'operationId' => 'getTaskNoteById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'TaskNote',
    'response_mode' => 'json',
    'path' => '/entity/task/{id}/notes/{noteId}',
    'group' => 'dictionaries/tasks',
    'file' => 'paths/dictionaries/tasks/task-note-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'noteId',
    ),
  ),
  'getTaskNotes' => 
  array (
    'operationId' => 'getTaskNotes',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'limit',
      1 => 'offset',
      2 => 'updatedBy',
      3 => 'updatedFrom',
      4 => 'updatedTo',
    ),
    'request_schema' => NULL,
    'response_schema' => 'TaskNoteList',
    'response_mode' => 'json',
    'path' => '/entity/task/{id}/notes',
    'group' => 'dictionaries/tasks',
    'file' => 'paths/dictionaries/tasks/task-notes.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getTasks' => 
  array (
    'operationId' => 'getTasks',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
    ),
    'request_schema' => NULL,
    'response_schema' => 'TaskList',
    'response_mode' => 'json',
    'path' => '/entity/task',
    'group' => 'dictionaries/tasks',
    'file' => 'paths/dictionaries/tasks/tasks.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getTaxRateById' => 
  array (
    'operationId' => 'getTaxRateById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'TaxRate',
    'response_mode' => 'json',
    'path' => '/entity/taxrate/{id}',
    'group' => 'dictionaries/taxrates',
    'file' => 'paths/dictionaries/taxrates/taxrate-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getTaxRates' => 
  array (
    'operationId' => 'getTaxRates',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
      5 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'TaxRateList',
    'response_mode' => 'json',
    'path' => '/entity/taxrate',
    'group' => 'dictionaries/taxrates',
    'file' => 'paths/dictionaries/taxrates/taxrates.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getThingById' => 
  array (
    'operationId' => 'getThingById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'Thing',
    'response_mode' => 'json',
    'path' => '/entity/thing/{id}',
    'group' => 'dictionaries/things',
    'file' => 'paths/dictionaries/things/thing-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getThings' => 
  array (
    'operationId' => 'getThings',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'filter',
      1 => 'limit',
      2 => 'offset',
      3 => 'order',
      4 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'ThingList',
    'response_mode' => 'json',
    'path' => '/entity/thing',
    'group' => 'dictionaries/things',
    'file' => 'paths/dictionaries/things/things.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getUomById' => 
  array (
    'operationId' => 'getUomById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'Uom',
    'response_mode' => 'json',
    'path' => '/entity/uom/{id}',
    'group' => 'dictionaries/uoms',
    'file' => 'paths/dictionaries/uoms/uom-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getUoms' => 
  array (
    'operationId' => 'getUoms',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
      5 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'UomList',
    'response_mode' => 'json',
    'path' => '/entity/uom',
    'group' => 'dictionaries/uoms',
    'file' => 'paths/dictionaries/uoms/uoms.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getUserSettings' => 
  array (
    'operationId' => 'getUserSettings',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'UserSettings',
    'response_mode' => 'json',
    'path' => '/context/usersettings',
    'group' => 'dictionaries/usersettings',
    'file' => 'paths/dictionaries/usersettings/usersettings.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getVariantById' => 
  array (
    'operationId' => 'getVariantById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => NULL,
    'response_schema' => 'Variant',
    'response_mode' => 'json',
    'path' => '/entity/variant/{id}',
    'group' => 'dictionaries/variants',
    'file' => 'paths/dictionaries/variants/variant-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getVariantCharacteristicById' => 
  array (
    'operationId' => 'getVariantCharacteristicById',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'VariantCharacteristic',
    'response_mode' => 'json',
    'path' => '/entity/variant/metadata/characteristics/{id}',
    'group' => 'dictionaries/variants',
    'file' => 'paths/dictionaries/variants/variantcharacteristics-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getVariantCharacteristics' => 
  array (
    'operationId' => 'getVariantCharacteristics',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'Meta',
    'response_mode' => 'json',
    'path' => '/entity/variant/metadata/characteristics',
    'group' => 'dictionaries/variants',
    'file' => 'paths/dictionaries/variants/variantcharacteristics.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getVariantMetadata' => 
  array (
    'operationId' => 'getVariantMetadata',
    'method' => 'GET',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'VariantMetadata',
    'response_mode' => 'json',
    'path' => '/entity/variant/metadata',
    'group' => 'dictionaries/variants',
    'file' => 'paths/dictionaries/variants/variants-metadata.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getVariants' => 
  array (
    'operationId' => 'getVariants',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
      2 => 'filter',
      3 => 'limit',
      4 => 'offset',
      5 => 'order',
      6 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'VariantList',
    'response_mode' => 'json',
    'path' => '/entity/variant',
    'group' => 'dictionaries/variants',
    'file' => 'paths/dictionaries/variants/variants.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getWebhookById' => 
  array (
    'operationId' => 'getWebhookById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'Webhook',
    'response_mode' => 'json',
    'path' => '/entity/webhook/{id}',
    'group' => 'dictionaries/webhooks',
    'file' => 'paths/dictionaries/webhooks/webhook-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getWebhookStockById' => 
  array (
    'operationId' => 'getWebhookStockById',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => NULL,
    'response_schema' => 'WebhookStock',
    'response_mode' => 'json',
    'path' => '/entity/webhookstock/{id}',
    'group' => 'dictionaries/webhookstocks',
    'file' => 'paths/dictionaries/webhookstocks/webhookstock-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'getWebhookStocks' => 
  array (
    'operationId' => 'getWebhookStocks',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
      5 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'WebhookStockList',
    'response_mode' => 'json',
    'path' => '/entity/webhookstock',
    'group' => 'dictionaries/webhookstocks',
    'file' => 'paths/dictionaries/webhookstocks/webhookstocks.yaml',
    'path_params' => 
    array (
    ),
  ),
  'getWebhooks' => 
  array (
    'operationId' => 'getWebhooks',
    'method' => 'GET',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'filter',
      2 => 'limit',
      3 => 'offset',
      4 => 'order',
      5 => 'search',
    ),
    'request_schema' => NULL,
    'response_schema' => 'WebhookList',
    'response_mode' => 'json',
    'path' => '/entity/webhook',
    'group' => 'dictionaries/webhooks',
    'file' => 'paths/dictionaries/webhooks/webhooks.yaml',
    'path_params' => 
    array (
    ),
  ),
  'printLabels' => 
  array (
    'operationId' => 'printLabels',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'LabelPrintRequest',
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/{type}/{id}/export',
    'group' => 'dictionaries/labels',
    'file' => 'paths/dictionaries/labels/labels-print.yaml',
    'path_params' => 
    array (
      0 => 'type',
      1 => 'id',
    ),
  ),
  'recalculateInventoryCalculatedQuantity' => 
  array (
    'operationId' => 'recalculateInventoryCalculatedQuantity',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/rpc/inventory/{id}/recalcCalculatedQuantity',
    'group' => 'documents/inventories',
    'file' => 'paths/documents/inventories/inventory-recalc-calculated-quantity.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'resetEmployeePassword' => 
  array (
    'operationId' => 'resetEmployeePassword',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => NULL,
    'response_mode' => 'empty',
    'path' => '/entity/employee/{id}/access/resetpassword',
    'group' => 'dictionaries/employees',
    'file' => 'paths/dictionaries/employees/employee-access-resetpassword.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateAccumulationDiscount' => 
  array (
    'operationId' => 'updateAccumulationDiscount',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AccumulationDiscount',
    'response_schema' => 'AccumulationDiscount',
    'response_mode' => 'json',
    'path' => '/entity/accumulationdiscount/{id}',
    'group' => 'dictionaries/discounts',
    'file' => 'paths/dictionaries/discounts/accumulationdiscount-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateAssortmentSettings' => 
  array (
    'operationId' => 'updateAssortmentSettings',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AssortmentSettings',
    'response_schema' => 'AssortmentSettings',
    'response_mode' => 'json',
    'path' => '/entity/assortment/settings',
    'group' => 'dictionaries/assortments',
    'file' => 'paths/dictionaries/assortments/assortments-settings.yaml',
    'path_params' => 
    array (
    ),
  ),
  'updateBonusProgram' => 
  array (
    'operationId' => 'updateBonusProgram',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'BonusProgram',
    'response_schema' => 'BonusProgram',
    'response_mode' => 'json',
    'path' => '/entity/bonusprogram/{id}',
    'group' => 'dictionaries/bonusprograms',
    'file' => 'paths/dictionaries/bonusprograms/bonusprogram-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateBonusTransaction' => 
  array (
    'operationId' => 'updateBonusTransaction',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'BonusTransaction',
    'response_schema' => 'BonusTransaction',
    'response_mode' => 'json',
    'path' => '/entity/bonustransaction/{id}',
    'group' => 'dictionaries/bonustransactions',
    'file' => 'paths/dictionaries/bonustransactions/bonustransaction-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateBundle' => 
  array (
    'operationId' => 'updateBundle',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Bundle',
    'response_schema' => 'Bundle',
    'response_mode' => 'json',
    'path' => '/entity/bundle/{id}',
    'group' => 'dictionaries/bundles',
    'file' => 'paths/dictionaries/bundles/bundle-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateBundleComponent' => 
  array (
    'operationId' => 'updateBundleComponent',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'BundleComponent',
    'response_schema' => 'BundleComponent',
    'response_mode' => 'json',
    'path' => '/entity/bundle/{id}/components/{componentId}',
    'group' => 'dictionaries/bundles',
    'file' => 'paths/dictionaries/bundles/bundle-component-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'componentId',
    ),
  ),
  'updateCashIn' => 
  array (
    'operationId' => 'updateCashIn',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'CashIn',
    'response_schema' => 'CashIn',
    'response_mode' => 'json',
    'path' => '/entity/cashin/{id}',
    'group' => 'documents/cashins',
    'file' => 'paths/documents/cashins/cashin-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateCashInMetadataAttributeById' => 
  array (
    'operationId' => 'updateCashInMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/cashin/metadata/attributes/{id}',
    'group' => 'documents/cashins',
    'file' => 'paths/documents/cashins/cashin-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateCashInMetadataStateById' => 
  array (
    'operationId' => 'updateCashInMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/cashin/metadata/states/{id}',
    'group' => 'documents/cashins',
    'file' => 'paths/documents/cashins/cashin-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateCashOut' => 
  array (
    'operationId' => 'updateCashOut',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'CashOut',
    'response_schema' => 'CashOut',
    'response_mode' => 'json',
    'path' => '/entity/cashout/{id}',
    'group' => 'documents/cashouts',
    'file' => 'paths/documents/cashouts/cashout-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateCashOutMetadataAttributeById' => 
  array (
    'operationId' => 'updateCashOutMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/cashout/metadata/attributes/{id}',
    'group' => 'documents/cashouts',
    'file' => 'paths/documents/cashouts/cashout-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateCashOutMetadataStateById' => 
  array (
    'operationId' => 'updateCashOutMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/cashout/metadata/states/{id}',
    'group' => 'documents/cashouts',
    'file' => 'paths/documents/cashouts/cashout-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateCommissionReportIn' => 
  array (
    'operationId' => 'updateCommissionReportIn',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'CommissionReportIn',
    'response_schema' => 'CommissionReportIn',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportin/{id}',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportin-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateCommissionReportInMetadataAttributeById' => 
  array (
    'operationId' => 'updateCommissionReportInMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportin/metadata/attributes/{id}',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportin-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateCommissionReportInMetadataStateById' => 
  array (
    'operationId' => 'updateCommissionReportInMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportin/metadata/states/{id}',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportin-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateCommissionReportInPosition' => 
  array (
    'operationId' => 'updateCommissionReportInPosition',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'CommissionReportInPosition',
    'response_schema' => 'CommissionReportInPosition',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportin/{id}/positions/{positionId}',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportin-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'updateCommissionReportInReturnedPosition' => 
  array (
    'operationId' => 'updateCommissionReportInReturnedPosition',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'CommissionReportInReturnedPosition',
    'response_schema' => 'CommissionReportInReturnedPosition',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportin/{id}/returntocommissionerpositions/{positionId}',
    'group' => 'documents/commissionreportins',
    'file' => 'paths/documents/commissionreportins/commissionreportin-returntocommissionerposition-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'updateCommissionReportOut' => 
  array (
    'operationId' => 'updateCommissionReportOut',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'CommissionReportOut',
    'response_schema' => 'CommissionReportOut',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportout/{id}',
    'group' => 'documents/commissionreportouts',
    'file' => 'paths/documents/commissionreportouts/commissionreportout-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateCommissionReportOutMetadataAttributeById' => 
  array (
    'operationId' => 'updateCommissionReportOutMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportout/metadata/attributes/{id}',
    'group' => 'documents/commissionreportouts',
    'file' => 'paths/documents/commissionreportouts/commissionreportout-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateCommissionReportOutMetadataStateById' => 
  array (
    'operationId' => 'updateCommissionReportOutMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportout/metadata/states/{id}',
    'group' => 'documents/commissionreportouts',
    'file' => 'paths/documents/commissionreportouts/commissionreportout-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateCommissionReportOutPosition' => 
  array (
    'operationId' => 'updateCommissionReportOutPosition',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'CommissionReportOutPosition',
    'response_schema' => 'CommissionReportOutPosition',
    'response_mode' => 'json',
    'path' => '/entity/commissionreportout/{id}/positions/{positionId}',
    'group' => 'documents/commissionreportouts',
    'file' => 'paths/documents/commissionreportouts/commissionreportout-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'updateCompanySettings' => 
  array (
    'operationId' => 'updateCompanySettings',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'CompanySettings',
    'response_schema' => 'CompanySettings',
    'response_mode' => 'json',
    'path' => '/context/companysettings',
    'group' => 'dictionaries/companysettings',
    'file' => 'paths/dictionaries/companysettings/companysettings.yaml',
    'path_params' => 
    array (
    ),
  ),
  'updateConsignment' => 
  array (
    'operationId' => 'updateConsignment',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Consignment',
    'response_schema' => 'Consignment',
    'response_mode' => 'json',
    'path' => '/entity/consignment/{id}',
    'group' => 'dictionaries/consignments',
    'file' => 'paths/dictionaries/consignments/consignment-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateConsignmentMetadataAttribute' => 
  array (
    'operationId' => 'updateConsignmentMetadataAttribute',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/consignment/metadata/attributes/{id}',
    'group' => 'dictionaries/consignments',
    'file' => 'paths/dictionaries/consignments/consignment-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateContract' => 
  array (
    'operationId' => 'updateContract',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Contract',
    'response_schema' => 'Contract',
    'response_mode' => 'json',
    'path' => '/entity/contract/{id}',
    'group' => 'dictionaries/contracts',
    'file' => 'paths/dictionaries/contracts/contract-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateContractMetadataAttribute' => 
  array (
    'operationId' => 'updateContractMetadataAttribute',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/contract/metadata/attributes/{id}',
    'group' => 'dictionaries/contracts',
    'file' => 'paths/dictionaries/contracts/contract-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateContractMetadataStateById' => 
  array (
    'operationId' => 'updateContractMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => NULL,
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/contract/metadata/states/{id}',
    'group' => 'dictionaries/contracts',
    'file' => 'paths/dictionaries/contracts/contract-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateCounterparty' => 
  array (
    'operationId' => 'updateCounterparty',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Counterparty',
    'response_schema' => 'Counterparty',
    'response_mode' => 'json',
    'path' => '/entity/counterparty/{id}',
    'group' => 'dictionaries/counterparties',
    'file' => 'paths/dictionaries/counterparties/counterparty-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateCounterpartyAccount' => 
  array (
    'operationId' => 'updateCounterpartyAccount',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Account',
    'response_schema' => 'Account',
    'response_mode' => 'json',
    'path' => '/entity/counterparty/{id}/accounts/{accountId}',
    'group' => 'dictionaries/counterparties',
    'file' => 'paths/dictionaries/counterparties/counterparty-account-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'accountId',
    ),
  ),
  'updateCounterpartyContactPerson' => 
  array (
    'operationId' => 'updateCounterpartyContactPerson',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'ContactPerson',
    'response_schema' => 'ContactPerson',
    'response_mode' => 'json',
    'path' => '/entity/counterparty/{id}/contactpersons/{contactPersonId}',
    'group' => 'dictionaries/counterparties',
    'file' => 'paths/dictionaries/counterparties/counterparty-contactperson-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'contactPersonId',
    ),
  ),
  'updateCounterpartyNote' => 
  array (
    'operationId' => 'updateCounterpartyNote',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Note',
    'response_schema' => 'Note',
    'response_mode' => 'json',
    'path' => '/entity/counterparty/{id}/notes/{noteId}',
    'group' => 'dictionaries/counterparties',
    'file' => 'paths/dictionaries/counterparties/counterparty-note-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'noteId',
    ),
  ),
  'updateCountry' => 
  array (
    'operationId' => 'updateCountry',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Country',
    'response_schema' => 'Country',
    'response_mode' => 'json',
    'path' => '/entity/country/{id}',
    'group' => 'dictionaries/countries',
    'file' => 'paths/dictionaries/countries/country-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateCurrency' => 
  array (
    'operationId' => 'updateCurrency',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Currency',
    'response_schema' => 'Currency',
    'response_mode' => 'json',
    'path' => '/entity/currency/{id}',
    'group' => 'dictionaries/currencies',
    'file' => 'paths/dictionaries/currencies/currency-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateCustomEntity' => 
  array (
    'operationId' => 'updateCustomEntity',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'CustomEntity',
    'response_schema' => 'CustomEntity',
    'response_mode' => 'json',
    'path' => '/entity/customentity/{id}',
    'group' => 'dictionaries/customentities',
    'file' => 'paths/dictionaries/customentities/customentity-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateCustomEntityElement' => 
  array (
    'operationId' => 'updateCustomEntityElement',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'CustomEntityElement',
    'response_schema' => 'CustomEntityElement',
    'response_mode' => 'json',
    'path' => '/entity/customentity/{metadataId}/{id}',
    'group' => 'dictionaries/customentities',
    'file' => 'paths/dictionaries/customentities/customentity-element-by-id.yaml',
    'path_params' => 
    array (
      0 => 'metadataId',
      1 => 'id',
    ),
  ),
  'updateCustomerOrder' => 
  array (
    'operationId' => 'updateCustomerOrder',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => 'CustomerOrder',
    'response_schema' => 'CustomerOrder',
    'response_mode' => 'json',
    'path' => '/entity/customerorder/{id}',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorder-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateCustomerOrderMetadataAttributeById' => 
  array (
    'operationId' => 'updateCustomerOrderMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/customerorder/metadata/attributes/{id}',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorder-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateCustomerOrderMetadataStateById' => 
  array (
    'operationId' => 'updateCustomerOrderMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/customerorder/metadata/states/{id}',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorder-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateCustomerOrderNote' => 
  array (
    'operationId' => 'updateCustomerOrderNote',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'EventNote',
    'response_schema' => 'EventNote',
    'response_mode' => 'json',
    'path' => '/entity/customerorder/{id}/notes/{noteId}',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorder-note-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'noteId',
    ),
  ),
  'updateCustomerOrderPosition' => 
  array (
    'operationId' => 'updateCustomerOrderPosition',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => 'CustomerOrderPosition',
    'response_schema' => 'CustomerOrderPosition',
    'response_mode' => 'json',
    'path' => '/entity/customerorder/{id}/positions/{positionId}',
    'group' => 'documents/customerorders',
    'file' => 'paths/documents/customerorders/customerorder-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'updateDemand' => 
  array (
    'operationId' => 'updateDemand',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => 'Demand',
    'response_schema' => 'Demand',
    'response_mode' => 'json',
    'path' => '/entity/demand/{id}',
    'group' => 'documents/demands',
    'file' => 'paths/documents/demands/demand-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateDemandMetadataAttributeById' => 
  array (
    'operationId' => 'updateDemandMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/demand/metadata/attributes/{id}',
    'group' => 'documents/demands',
    'file' => 'paths/documents/demands/demand-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateDemandMetadataStateById' => 
  array (
    'operationId' => 'updateDemandMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/demand/metadata/states/{id}',
    'group' => 'documents/demands',
    'file' => 'paths/documents/demands/demand-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateDemandPosition' => 
  array (
    'operationId' => 'updateDemandPosition',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => 'DemandPosition',
    'response_schema' => 'DemandPosition',
    'response_mode' => 'json',
    'path' => '/entity/demand/{id}/positions/{positionId}',
    'group' => 'documents/demands',
    'file' => 'paths/documents/demands/demand-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'updateDiscountRoundingById' => 
  array (
    'operationId' => 'updateDiscountRoundingById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Discount',
    'response_schema' => 'Discount',
    'response_mode' => 'json',
    'path' => '/entity/discount/{id}',
    'group' => 'dictionaries/discounts',
    'file' => 'paths/dictionaries/discounts/discount-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateEmissionOrder' => 
  array (
    'operationId' => 'updateEmissionOrder',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => 'EmissionOrder',
    'response_schema' => 'EmissionOrder',
    'response_mode' => 'json',
    'path' => '/entity/emissionorder/{id}',
    'group' => 'documents/emissionorders',
    'file' => 'paths/documents/emissionorders/emissionorder-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateEmissionOrderMetadataStateById' => 
  array (
    'operationId' => 'updateEmissionOrderMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/emissionorder/metadata/states/{id}',
    'group' => 'documents/emissionorders',
    'file' => 'paths/documents/emissionorders/emissionorder-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateEmissionOrderPosition' => 
  array (
    'operationId' => 'updateEmissionOrderPosition',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => 'EmissionOrderPosition',
    'response_schema' => 'EmissionOrderPosition',
    'response_mode' => 'json',
    'path' => '/entity/emissionorder/{id}/positions/{positionId}',
    'group' => 'documents/emissionorders',
    'file' => 'paths/documents/emissionorders/emissionorder-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'updateEmployee' => 
  array (
    'operationId' => 'updateEmployee',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Employee',
    'response_schema' => 'Employee',
    'response_mode' => 'json',
    'path' => '/entity/employee/{id}',
    'group' => 'dictionaries/employees',
    'file' => 'paths/dictionaries/employees/employee-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateEmployeeSecurity' => 
  array (
    'operationId' => 'updateEmployeeSecurity',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'EmployeeSecurity',
    'response_schema' => 'EmployeeSecurity',
    'response_mode' => 'json',
    'path' => '/entity/employee/{id}/security',
    'group' => 'dictionaries/employees',
    'file' => 'paths/dictionaries/employees/employee-security.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateEnter' => 
  array (
    'operationId' => 'updateEnter',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Enter',
    'response_schema' => 'Enter',
    'response_mode' => 'json',
    'path' => '/entity/enter/{id}',
    'group' => 'documents/enters',
    'file' => 'paths/documents/enters/enter-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateEnterMetadataAttributeById' => 
  array (
    'operationId' => 'updateEnterMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/enter/metadata/attributes/{id}',
    'group' => 'documents/enters',
    'file' => 'paths/documents/enters/enter-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateEnterMetadataStateById' => 
  array (
    'operationId' => 'updateEnterMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/enter/metadata/states/{id}',
    'group' => 'documents/enters',
    'file' => 'paths/documents/enters/enter-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateEnterPosition' => 
  array (
    'operationId' => 'updateEnterPosition',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'EnterPosition',
    'response_schema' => 'EnterPosition',
    'response_mode' => 'json',
    'path' => '/entity/enter/{id}/positions/{positionId}',
    'group' => 'documents/enters',
    'file' => 'paths/documents/enters/enter-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'updateExpenseItem' => 
  array (
    'operationId' => 'updateExpenseItem',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ExpenseItem',
    'response_schema' => 'ExpenseItem',
    'response_mode' => 'json',
    'path' => '/entity/expenseitem/{id}',
    'group' => 'dictionaries/expenseitems',
    'file' => 'paths/dictionaries/expenseitems/expenseitem-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateFactureIn' => 
  array (
    'operationId' => 'updateFactureIn',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'FactureIn',
    'response_schema' => 'FactureIn',
    'response_mode' => 'json',
    'path' => '/entity/facturein/{id}',
    'group' => 'documents/factureins',
    'file' => 'paths/documents/factureins/facturein-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateFactureInMetadataAttributeById' => 
  array (
    'operationId' => 'updateFactureInMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/facturein/metadata/attributes/{id}',
    'group' => 'documents/factureins',
    'file' => 'paths/documents/factureins/facturein-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateFactureInMetadataStateById' => 
  array (
    'operationId' => 'updateFactureInMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/facturein/metadata/states/{id}',
    'group' => 'documents/factureins',
    'file' => 'paths/documents/factureins/facturein-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateFactureOut' => 
  array (
    'operationId' => 'updateFactureOut',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'FactureOut',
    'response_schema' => 'FactureOut',
    'response_mode' => 'json',
    'path' => '/entity/factureout/{id}',
    'group' => 'documents/factureouts',
    'file' => 'paths/documents/factureouts/factureout-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateFactureOutMetadataAttributeById' => 
  array (
    'operationId' => 'updateFactureOutMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/factureout/metadata/attributes/{id}',
    'group' => 'documents/factureouts',
    'file' => 'paths/documents/factureouts/factureout-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateFactureOutMetadataStateById' => 
  array (
    'operationId' => 'updateFactureOutMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/factureout/metadata/states/{id}',
    'group' => 'documents/factureouts',
    'file' => 'paths/documents/factureouts/factureout-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateGroup' => 
  array (
    'operationId' => 'updateGroup',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Group',
    'response_schema' => 'Group',
    'response_mode' => 'json',
    'path' => '/entity/group/{id}',
    'group' => 'dictionaries/groups',
    'file' => 'paths/dictionaries/groups/group-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateInternalOrder' => 
  array (
    'operationId' => 'updateInternalOrder',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'InternalOrder',
    'response_schema' => 'InternalOrder',
    'response_mode' => 'json',
    'path' => '/entity/internalorder/{id}',
    'group' => 'documents/internalorders',
    'file' => 'paths/documents/internalorders/internalorder-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateInternalOrderMetadataAttributeById' => 
  array (
    'operationId' => 'updateInternalOrderMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/internalorder/metadata/attributes/{id}',
    'group' => 'documents/internalorders',
    'file' => 'paths/documents/internalorders/internalorder-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateInternalOrderMetadataStateById' => 
  array (
    'operationId' => 'updateInternalOrderMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/internalorder/metadata/states/{id}',
    'group' => 'documents/internalorders',
    'file' => 'paths/documents/internalorders/internalorder-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateInternalOrderPosition' => 
  array (
    'operationId' => 'updateInternalOrderPosition',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'InternalOrderPosition',
    'response_schema' => 'InternalOrderPosition',
    'response_mode' => 'json',
    'path' => '/entity/internalorder/{id}/positions/{positionId}',
    'group' => 'documents/internalorders',
    'file' => 'paths/documents/internalorders/internalorder-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'updateInventory' => 
  array (
    'operationId' => 'updateInventory',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Inventory',
    'response_schema' => 'Inventory',
    'response_mode' => 'json',
    'path' => '/entity/inventory/{id}',
    'group' => 'documents/inventories',
    'file' => 'paths/documents/inventories/inventory-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateInventoryMetadataAttributeById' => 
  array (
    'operationId' => 'updateInventoryMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/inventory/metadata/attributes/{id}',
    'group' => 'documents/inventories',
    'file' => 'paths/documents/inventories/inventory-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateInventoryMetadataStateById' => 
  array (
    'operationId' => 'updateInventoryMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/inventory/metadata/states/{id}',
    'group' => 'documents/inventories',
    'file' => 'paths/documents/inventories/inventory-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateInventoryPosition' => 
  array (
    'operationId' => 'updateInventoryPosition',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'InventoryPosition',
    'response_schema' => 'InventoryPosition',
    'response_mode' => 'json',
    'path' => '/entity/inventory/{id}/positions/{positionId}',
    'group' => 'documents/inventories',
    'file' => 'paths/documents/inventories/inventory-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'updateInvoiceIn' => 
  array (
    'operationId' => 'updateInvoiceIn',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => 'InvoiceIn',
    'response_schema' => 'InvoiceIn',
    'response_mode' => 'json',
    'path' => '/entity/invoicein/{id}',
    'group' => 'documents/invoiceins',
    'file' => 'paths/documents/invoiceins/invoicein-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateInvoiceInMetadataAttributeById' => 
  array (
    'operationId' => 'updateInvoiceInMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/invoicein/metadata/attributes/{id}',
    'group' => 'documents/invoiceins',
    'file' => 'paths/documents/invoiceins/invoicein-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateInvoiceInMetadataStateById' => 
  array (
    'operationId' => 'updateInvoiceInMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/invoicein/metadata/states/{id}',
    'group' => 'documents/invoiceins',
    'file' => 'paths/documents/invoiceins/invoicein-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateInvoiceInPosition' => 
  array (
    'operationId' => 'updateInvoiceInPosition',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => 'InvoiceInPosition',
    'response_schema' => 'InvoiceInPosition',
    'response_mode' => 'json',
    'path' => '/entity/invoicein/{id}/positions/{positionId}',
    'group' => 'documents/invoiceins',
    'file' => 'paths/documents/invoiceins/invoicein-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'updateInvoiceOut' => 
  array (
    'operationId' => 'updateInvoiceOut',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => 'InvoiceOut',
    'response_schema' => 'InvoiceOut',
    'response_mode' => 'json',
    'path' => '/entity/invoiceout/{id}',
    'group' => 'documents/invoiceouts',
    'file' => 'paths/documents/invoiceouts/invoiceout-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateInvoiceOutMetadataAttributeById' => 
  array (
    'operationId' => 'updateInvoiceOutMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/invoiceout/metadata/attributes/{id}',
    'group' => 'documents/invoiceouts',
    'file' => 'paths/documents/invoiceouts/invoiceout-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateInvoiceOutMetadataStateById' => 
  array (
    'operationId' => 'updateInvoiceOutMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/invoiceout/metadata/states/{id}',
    'group' => 'documents/invoiceouts',
    'file' => 'paths/documents/invoiceouts/invoiceout-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateInvoiceOutPosition' => 
  array (
    'operationId' => 'updateInvoiceOutPosition',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => 'InvoiceOutPosition',
    'response_schema' => 'InvoiceOutPosition',
    'response_mode' => 'json',
    'path' => '/entity/invoiceout/{id}/positions/{positionId}',
    'group' => 'documents/invoiceouts',
    'file' => 'paths/documents/invoiceouts/invoiceout-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'updateLoss' => 
  array (
    'operationId' => 'updateLoss',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => 'Loss',
    'response_schema' => 'Loss',
    'response_mode' => 'json',
    'path' => '/entity/loss/{id}',
    'group' => 'documents/losses',
    'file' => 'paths/documents/losses/loss-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateLossMetadataAttributeById' => 
  array (
    'operationId' => 'updateLossMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/loss/metadata/attributes/{id}',
    'group' => 'documents/losses',
    'file' => 'paths/documents/losses/loss-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateLossMetadataStateById' => 
  array (
    'operationId' => 'updateLossMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/loss/metadata/states/{id}',
    'group' => 'documents/losses',
    'file' => 'paths/documents/losses/loss-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateLossPosition' => 
  array (
    'operationId' => 'updateLossPosition',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => 'LossPosition',
    'response_schema' => 'LossPosition',
    'response_mode' => 'json',
    'path' => '/entity/loss/{id}/positions/{positionId}',
    'group' => 'documents/losses',
    'file' => 'paths/documents/losses/loss-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'updateMove' => 
  array (
    'operationId' => 'updateMove',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => 'Move',
    'response_schema' => 'Move',
    'response_mode' => 'json',
    'path' => '/entity/move/{id}',
    'group' => 'documents/moves',
    'file' => 'paths/documents/moves/move-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateMoveMetadataAttributeById' => 
  array (
    'operationId' => 'updateMoveMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/move/metadata/attributes/{id}',
    'group' => 'documents/moves',
    'file' => 'paths/documents/moves/move-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateMoveMetadataStateById' => 
  array (
    'operationId' => 'updateMoveMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/move/metadata/states/{id}',
    'group' => 'documents/moves',
    'file' => 'paths/documents/moves/move-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateMovePosition' => 
  array (
    'operationId' => 'updateMovePosition',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => 'MovePosition',
    'response_schema' => 'MovePosition',
    'response_mode' => 'json',
    'path' => '/entity/move/{id}/positions/{positionId}',
    'group' => 'documents/moves',
    'file' => 'paths/documents/moves/move-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'updateNotificationSettings' => 
  array (
    'operationId' => 'updateNotificationSettings',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'NotificationSettings',
    'response_schema' => 'NotificationSettings',
    'response_mode' => 'json',
    'path' => '/notification/settings',
    'group' => 'dictionaries/notifications',
    'file' => 'paths/dictionaries/notifications/notification-settings.yaml',
    'path_params' => 
    array (
    ),
  ),
  'updateOrganization' => 
  array (
    'operationId' => 'updateOrganization',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Organization',
    'response_schema' => 'Organization',
    'response_mode' => 'json',
    'path' => '/entity/organization/{id}',
    'group' => 'dictionaries/organizations',
    'file' => 'paths/dictionaries/organizations/organization-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateOrganizationAccount' => 
  array (
    'operationId' => 'updateOrganizationAccount',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Account',
    'response_schema' => 'Account',
    'response_mode' => 'json',
    'path' => '/entity/organization/{id}/accounts/{accountId}',
    'group' => 'dictionaries/organizations',
    'file' => 'paths/dictionaries/organizations/organization-account-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'accountId',
    ),
  ),
  'updateOrganizationAccounts' => 
  array (
    'operationId' => 'updateOrganizationAccounts',
    'method' => 'POST',
    'query_params' => 
    array (
    ),
    'request_schema' => 'Account',
    'response_schema' => 'Account',
    'response_mode' => 'json',
    'path' => '/entity/organization/{id}/accounts',
    'group' => 'dictionaries/organizations',
    'file' => 'paths/dictionaries/organizations/organization-accounts.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateOrganizationMetadataAttributeById' => 
  array (
    'operationId' => 'updateOrganizationMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/organization/metadata/attributes/{id}',
    'group' => 'dictionaries/organizations',
    'file' => 'paths/dictionaries/organizations/organization-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updatePaymentIn' => 
  array (
    'operationId' => 'updatePaymentIn',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'PaymentIn',
    'response_schema' => 'PaymentIn',
    'response_mode' => 'json',
    'path' => '/entity/paymentin/{id}',
    'group' => 'documents/paymentins',
    'file' => 'paths/documents/paymentins/paymentin-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updatePaymentInMetadataAttributeById' => 
  array (
    'operationId' => 'updatePaymentInMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/paymentin/metadata/attributes/{id}',
    'group' => 'documents/paymentins',
    'file' => 'paths/documents/paymentins/paymentin-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updatePaymentInMetadataStateById' => 
  array (
    'operationId' => 'updatePaymentInMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/paymentin/metadata/states/{id}',
    'group' => 'documents/paymentins',
    'file' => 'paths/documents/paymentins/paymentin-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updatePaymentOut' => 
  array (
    'operationId' => 'updatePaymentOut',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'PaymentOut',
    'response_schema' => 'PaymentOut',
    'response_mode' => 'json',
    'path' => '/entity/paymentout/{id}',
    'group' => 'documents/paymentouts',
    'file' => 'paths/documents/paymentouts/paymentout-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updatePaymentOutMetadataAttributeById' => 
  array (
    'operationId' => 'updatePaymentOutMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/paymentout/metadata/attributes/{id}',
    'group' => 'documents/paymentouts',
    'file' => 'paths/documents/paymentouts/paymentout-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updatePaymentOutMetadataStateById' => 
  array (
    'operationId' => 'updatePaymentOutMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/paymentout/metadata/states/{id}',
    'group' => 'documents/paymentouts',
    'file' => 'paths/documents/paymentouts/paymentout-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updatePersonalDiscount' => 
  array (
    'operationId' => 'updatePersonalDiscount',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'PersonalDiscount',
    'response_schema' => 'PersonalDiscount',
    'response_mode' => 'json',
    'path' => '/entity/personaldiscount/{id}',
    'group' => 'dictionaries/discounts',
    'file' => 'paths/dictionaries/discounts/personaldiscount-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updatePrepaymentReturnMetadataAttributeById' => 
  array (
    'operationId' => 'updatePrepaymentReturnMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/prepaymentreturn/metadata/attributes/{id}',
    'group' => 'documents/prepaymentreturns',
    'file' => 'paths/documents/prepaymentreturns/prepaymentreturn-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updatePrepaymentReturnMetadataStateById' => 
  array (
    'operationId' => 'updatePrepaymentReturnMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/prepaymentreturn/metadata/states/{id}',
    'group' => 'documents/prepaymentreturns',
    'file' => 'paths/documents/prepaymentreturns/prepaymentreturn-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateProcessing' => 
  array (
    'operationId' => 'updateProcessing',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Processing',
    'response_schema' => 'Processing',
    'response_mode' => 'json',
    'path' => '/entity/processing/{id}',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateProcessingMaterial' => 
  array (
    'operationId' => 'updateProcessingMaterial',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ProcessingMaterial',
    'response_schema' => 'ProcessingMaterial',
    'response_mode' => 'json',
    'path' => '/entity/processing/{id}/materials/{positionId}',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-material-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'updateProcessingMetadataAttributeById' => 
  array (
    'operationId' => 'updateProcessingMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/processing/metadata/attributes/{id}',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateProcessingMetadataStateById' => 
  array (
    'operationId' => 'updateProcessingMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/processing/metadata/states/{id}',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateProcessingOrder' => 
  array (
    'operationId' => 'updateProcessingOrder',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ProcessingOrder',
    'response_schema' => 'ProcessingOrder',
    'response_mode' => 'json',
    'path' => '/entity/processingorder/{id}',
    'group' => 'documents/processingorders',
    'file' => 'paths/documents/processingorders/processingorder-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateProcessingOrderMetadataAttributeById' => 
  array (
    'operationId' => 'updateProcessingOrderMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/processingorder/metadata/attributes/{id}',
    'group' => 'documents/processingorders',
    'file' => 'paths/documents/processingorders/processingorder-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateProcessingOrderMetadataStateById' => 
  array (
    'operationId' => 'updateProcessingOrderMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/processingorder/metadata/states/{id}',
    'group' => 'documents/processingorders',
    'file' => 'paths/documents/processingorders/processingorder-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateProcessingOrderPosition' => 
  array (
    'operationId' => 'updateProcessingOrderPosition',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ProcessingOrderPosition',
    'response_schema' => 'ProcessingOrderPosition',
    'response_mode' => 'json',
    'path' => '/entity/processingorder/{id}/positions/{positionId}',
    'group' => 'documents/processingorders',
    'file' => 'paths/documents/processingorders/processingorder-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'updateProcessingPlan' => 
  array (
    'operationId' => 'updateProcessingPlan',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ProcessingPlan',
    'response_schema' => 'ProcessingPlan',
    'response_mode' => 'json',
    'path' => '/entity/processingplan/{id}',
    'group' => 'dictionaries/processingplans',
    'file' => 'paths/dictionaries/processingplans/processingplan-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateProcessingPlanFolder' => 
  array (
    'operationId' => 'updateProcessingPlanFolder',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'ProcessingPlanFolder',
    'response_schema' => 'ProcessingPlanFolder',
    'response_mode' => 'json',
    'path' => '/entity/processingplanfolder/{id}',
    'group' => 'dictionaries/processingPlanFolders',
    'file' => 'paths/dictionaries/processingPlanFolders/processingplanfolders-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateProcessingPlanMaterial' => 
  array (
    'operationId' => 'updateProcessingPlanMaterial',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ProcessingPlanMaterial',
    'response_schema' => 'ProcessingPlanMaterial',
    'response_mode' => 'json',
    'path' => '/entity/processingplan/{id}/materials/{positionId}',
    'group' => 'dictionaries/processingplans',
    'file' => 'paths/dictionaries/processingplans/processingplan-material-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'updateProcessingPlanMetadataAttributeById' => 
  array (
    'operationId' => 'updateProcessingPlanMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/processingplan/metadata/attributes/{id}',
    'group' => 'dictionaries/processingplans',
    'file' => 'paths/dictionaries/processingplans/processingplan-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateProcessingPlanProduct' => 
  array (
    'operationId' => 'updateProcessingPlanProduct',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ProcessingPlanProduct',
    'response_schema' => 'ProcessingPlanProduct',
    'response_mode' => 'json',
    'path' => '/entity/processingplan/{id}/products/{positionId}',
    'group' => 'dictionaries/processingplans',
    'file' => 'paths/dictionaries/processingplans/processingplan-product-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'updateProcessingPlanStage' => 
  array (
    'operationId' => 'updateProcessingPlanStage',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ProcessingPlanStage',
    'response_schema' => 'ProcessingPlanStage',
    'response_mode' => 'json',
    'path' => '/entity/processingplan/{id}/stages/{positionId}',
    'group' => 'dictionaries/processingplans',
    'file' => 'paths/dictionaries/processingplans/processingplan-stage-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'updateProcessingProcess' => 
  array (
    'operationId' => 'updateProcessingProcess',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ProcessingProcess',
    'response_schema' => 'ProcessingProcess',
    'response_mode' => 'json',
    'path' => '/entity/processingprocess/{id}',
    'group' => 'dictionaries/processingprocesses',
    'file' => 'paths/dictionaries/processingprocesses/processingprocess-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateProcessingProcessPosition' => 
  array (
    'operationId' => 'updateProcessingProcessPosition',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ProcessingProcessPosition',
    'response_schema' => 'ProcessingProcessPosition',
    'response_mode' => 'json',
    'path' => '/entity/processingprocess/{id}/positions/{positionId}',
    'group' => 'dictionaries/processingprocesses',
    'file' => 'paths/dictionaries/processingprocesses/processingprocess-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'updateProcessingProduct' => 
  array (
    'operationId' => 'updateProcessingProduct',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ProcessingProduct',
    'response_schema' => 'ProcessingProduct',
    'response_mode' => 'json',
    'path' => '/entity/processing/{id}/products/{positionId}',
    'group' => 'documents/processings',
    'file' => 'paths/documents/processings/processing-product-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'updateProcessingStage' => 
  array (
    'operationId' => 'updateProcessingStage',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ProcessingStage',
    'response_schema' => 'ProcessingStage',
    'response_mode' => 'json',
    'path' => '/entity/processingstage/{id}',
    'group' => 'dictionaries/processingstages',
    'file' => 'paths/dictionaries/processingstages/processingstage-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateProduct' => 
  array (
    'operationId' => 'updateProduct',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Product',
    'response_schema' => 'Product',
    'response_mode' => 'json',
    'path' => '/entity/product/{id}',
    'group' => 'dictionaries/products',
    'file' => 'paths/dictionaries/products/product-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateProductFolder' => 
  array (
    'operationId' => 'updateProductFolder',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'ProductFolder',
    'response_schema' => 'ProductFolder',
    'response_mode' => 'json',
    'path' => '/entity/productfolder/{id}',
    'group' => 'dictionaries/productFolders',
    'file' => 'paths/dictionaries/productFolders/productFolders-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateProductStoreBalance' => 
  array (
    'operationId' => 'updateProductStoreBalance',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'StoreBalance',
    'response_schema' => 'StoreBalance',
    'response_mode' => 'json',
    'path' => '/entity/product/{id}/storebalances/{storeBalanceId}',
    'group' => 'dictionaries/products',
    'file' => 'paths/dictionaries/products/product-storebalance-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'storeBalanceId',
    ),
  ),
  'updateProject' => 
  array (
    'operationId' => 'updateProject',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Project',
    'response_schema' => 'Project',
    'response_mode' => 'json',
    'path' => '/entity/project/{id}',
    'group' => 'dictionaries/projects',
    'file' => 'paths/dictionaries/projects/project-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateProjectMetadataAttribute' => 
  array (
    'operationId' => 'updateProjectMetadataAttribute',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/project/metadata/attributes/{id}',
    'group' => 'dictionaries/projects',
    'file' => 'paths/dictionaries/projects/project-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updatePurchaseOrder' => 
  array (
    'operationId' => 'updatePurchaseOrder',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => 'PurchaseOrder',
    'response_schema' => 'PurchaseOrder',
    'response_mode' => 'json',
    'path' => '/entity/purchaseorder/{id}',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorder-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updatePurchaseOrderMetadataAttributeById' => 
  array (
    'operationId' => 'updatePurchaseOrderMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/purchaseorder/metadata/attributes/{id}',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorder-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updatePurchaseOrderMetadataStateById' => 
  array (
    'operationId' => 'updatePurchaseOrderMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/purchaseorder/metadata/states/{id}',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorder-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updatePurchaseOrderNote' => 
  array (
    'operationId' => 'updatePurchaseOrderNote',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'EventNote',
    'response_schema' => 'EventNote',
    'response_mode' => 'json',
    'path' => '/entity/purchaseorder/{id}/notes/{noteId}',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorder-note-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'noteId',
    ),
  ),
  'updatePurchaseOrderPosition' => 
  array (
    'operationId' => 'updatePurchaseOrderPosition',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => 'PurchaseOrderPosition',
    'response_schema' => 'PurchaseOrderPosition',
    'response_mode' => 'json',
    'path' => '/entity/purchaseorder/{id}/positions/{positionId}',
    'group' => 'documents/purchaseorders',
    'file' => 'paths/documents/purchaseorders/purchaseorder-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'updatePurchaseReturn' => 
  array (
    'operationId' => 'updatePurchaseReturn',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => 'PurchaseReturn',
    'response_schema' => 'PurchaseReturn',
    'response_mode' => 'json',
    'path' => '/entity/purchasereturn/{id}',
    'group' => 'documents/purchasereturns',
    'file' => 'paths/documents/purchasereturns/purchasereturn-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updatePurchaseReturnMetadataAttributeById' => 
  array (
    'operationId' => 'updatePurchaseReturnMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/purchasereturn/metadata/attributes/{id}',
    'group' => 'documents/purchasereturns',
    'file' => 'paths/documents/purchasereturns/purchasereturn-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updatePurchaseReturnMetadataStateById' => 
  array (
    'operationId' => 'updatePurchaseReturnMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/purchasereturn/metadata/states/{id}',
    'group' => 'documents/purchasereturns',
    'file' => 'paths/documents/purchasereturns/purchasereturn-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updatePurchaseReturnPosition' => 
  array (
    'operationId' => 'updatePurchaseReturnPosition',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => 'PurchaseReturnPosition',
    'response_schema' => 'PurchaseReturnPosition',
    'response_mode' => 'json',
    'path' => '/entity/purchasereturn/{id}/positions/{positionId}',
    'group' => 'documents/purchasereturns',
    'file' => 'paths/documents/purchasereturns/purchasereturn-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'updateRetailDemand' => 
  array (
    'operationId' => 'updateRetailDemand',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => 'RetailDemand',
    'response_schema' => 'RetailDemand',
    'response_mode' => 'json',
    'path' => '/entity/retaildemand/{id}',
    'group' => 'documents/retaildemands',
    'file' => 'paths/documents/retaildemands/retaildemand-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateRetailDemandMetadataAttributeById' => 
  array (
    'operationId' => 'updateRetailDemandMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/retaildemand/metadata/attributes/{id}',
    'group' => 'documents/retaildemands',
    'file' => 'paths/documents/retaildemands/retaildemand-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateRetailDemandMetadataStateById' => 
  array (
    'operationId' => 'updateRetailDemandMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/retaildemand/metadata/states/{id}',
    'group' => 'documents/retaildemands',
    'file' => 'paths/documents/retaildemands/retaildemand-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateRetailDemandPosition' => 
  array (
    'operationId' => 'updateRetailDemandPosition',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => 'RetailDemandPosition',
    'response_schema' => 'RetailDemandPosition',
    'response_mode' => 'json',
    'path' => '/entity/retaildemand/{id}/positions/{positionId}',
    'group' => 'documents/retaildemands',
    'file' => 'paths/documents/retaildemands/retaildemand-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'updateRetailDrawerCashIn' => 
  array (
    'operationId' => 'updateRetailDrawerCashIn',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'RetailDrawerCashIn',
    'response_schema' => 'RetailDrawerCashIn',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashin/{id}',
    'group' => 'documents/retaildrawercashins',
    'file' => 'paths/documents/retaildrawercashins/retaildrawercashin-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateRetailDrawerCashInMetadataAttributeById' => 
  array (
    'operationId' => 'updateRetailDrawerCashInMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashin/metadata/attributes/{id}',
    'group' => 'documents/retaildrawercashins',
    'file' => 'paths/documents/retaildrawercashins/retaildrawercashin-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateRetailDrawerCashInMetadataStateById' => 
  array (
    'operationId' => 'updateRetailDrawerCashInMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashin/metadata/states/{id}',
    'group' => 'documents/retaildrawercashins',
    'file' => 'paths/documents/retaildrawercashins/retaildrawercashin-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateRetailDrawerCashOut' => 
  array (
    'operationId' => 'updateRetailDrawerCashOut',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'RetailDrawerCashOut',
    'response_schema' => 'RetailDrawerCashOut',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashout/{id}',
    'group' => 'documents/retaildrawercashouts',
    'file' => 'paths/documents/retaildrawercashouts/retaildrawercashout-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateRetailDrawerCashOutMetadataAttributeById' => 
  array (
    'operationId' => 'updateRetailDrawerCashOutMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashout/metadata/attributes/{id}',
    'group' => 'documents/retaildrawercashouts',
    'file' => 'paths/documents/retaildrawercashouts/retaildrawercashout-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateRetailDrawerCashOutMetadataStateById' => 
  array (
    'operationId' => 'updateRetailDrawerCashOutMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/retaildrawercashout/metadata/states/{id}',
    'group' => 'documents/retaildrawercashouts',
    'file' => 'paths/documents/retaildrawercashouts/retaildrawercashout-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateRetailSalesReturn' => 
  array (
    'operationId' => 'updateRetailSalesReturn',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => 'RetailSalesReturn',
    'response_schema' => 'RetailSalesReturn',
    'response_mode' => 'json',
    'path' => '/entity/retailsalesreturn/{id}',
    'group' => 'documents/retailsalesreturns',
    'file' => 'paths/documents/retailsalesreturns/retailsalesreturn-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateRetailSalesReturnMetadataAttributeById' => 
  array (
    'operationId' => 'updateRetailSalesReturnMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/retailsalesreturn/metadata/attributes/{id}',
    'group' => 'documents/retailsalesreturns',
    'file' => 'paths/documents/retailsalesreturns/retailsalesreturn-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateRetailSalesReturnMetadataStateById' => 
  array (
    'operationId' => 'updateRetailSalesReturnMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/retailsalesreturn/metadata/states/{id}',
    'group' => 'documents/retailsalesreturns',
    'file' => 'paths/documents/retailsalesreturns/retailsalesreturn-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateRetailSalesReturnPosition' => 
  array (
    'operationId' => 'updateRetailSalesReturnPosition',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => 'RetailSalesReturnPosition',
    'response_schema' => 'RetailSalesReturnPosition',
    'response_mode' => 'json',
    'path' => '/entity/retailsalesreturn/{id}/positions/{positionId}',
    'group' => 'documents/retailsalesreturns',
    'file' => 'paths/documents/retailsalesreturns/retailsalesreturn-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'updateRetailShift' => 
  array (
    'operationId' => 'updateRetailShift',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'RetailShift',
    'response_schema' => 'RetailShift',
    'response_mode' => 'json',
    'path' => '/entity/retailshift/{id}',
    'group' => 'documents/retailshifts',
    'file' => 'paths/documents/retailshifts/retailshift-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateRetailShiftMetadataAttributeById' => 
  array (
    'operationId' => 'updateRetailShiftMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/retailshift/metadata/attributes/{id}',
    'group' => 'documents/retailshifts',
    'file' => 'paths/documents/retailshifts/retailshift-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateRetailStore' => 
  array (
    'operationId' => 'updateRetailStore',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'RetailStore',
    'response_schema' => 'RetailStore',
    'response_mode' => 'json',
    'path' => '/entity/retailstore/{id}',
    'group' => 'dictionaries/retailstores',
    'file' => 'paths/dictionaries/retailstores/retailstore-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateSalesChannel' => 
  array (
    'operationId' => 'updateSalesChannel',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'SalesChannel',
    'response_schema' => 'SalesChannel',
    'response_mode' => 'json',
    'path' => '/entity/saleschannel/{id}',
    'group' => 'dictionaries/saleschannels',
    'file' => 'paths/dictionaries/saleschannels/saleschannel-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateSalesReturn' => 
  array (
    'operationId' => 'updateSalesReturn',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => 'SalesReturn',
    'response_schema' => 'SalesReturn',
    'response_mode' => 'json',
    'path' => '/entity/salesreturn/{id}',
    'group' => 'documents/salesreturns',
    'file' => 'paths/documents/salesreturns/salesreturn-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateSalesReturnMetadataAttributeById' => 
  array (
    'operationId' => 'updateSalesReturnMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/salesreturn/metadata/attributes/{id}',
    'group' => 'documents/salesreturns',
    'file' => 'paths/documents/salesreturns/salesreturn-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateSalesReturnMetadataStateById' => 
  array (
    'operationId' => 'updateSalesReturnMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/salesreturn/metadata/states/{id}',
    'group' => 'documents/salesreturns',
    'file' => 'paths/documents/salesreturns/salesreturn-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateSalesReturnPosition' => 
  array (
    'operationId' => 'updateSalesReturnPosition',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => 'SalesReturnPosition',
    'response_schema' => 'SalesReturnPosition',
    'response_mode' => 'json',
    'path' => '/entity/salesreturn/{id}/positions/{positionId}',
    'group' => 'documents/salesreturns',
    'file' => 'paths/documents/salesreturns/salesreturn-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'updateService' => 
  array (
    'operationId' => 'updateService',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Service',
    'response_schema' => 'Service',
    'response_mode' => 'json',
    'path' => '/entity/service/{id}',
    'group' => 'dictionaries/services',
    'file' => 'paths/dictionaries/services/service-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateSpecialPriceDiscount' => 
  array (
    'operationId' => 'updateSpecialPriceDiscount',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'SpecialPriceDiscount',
    'response_schema' => 'SpecialPriceDiscount',
    'response_mode' => 'json',
    'path' => '/entity/specialpricediscount/{id}',
    'group' => 'dictionaries/discounts',
    'file' => 'paths/dictionaries/discounts/specialpricediscount-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateStore' => 
  array (
    'operationId' => 'updateStore',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Store',
    'response_schema' => 'Store',
    'response_mode' => 'json',
    'path' => '/entity/store/{id}',
    'group' => 'dictionaries/stores',
    'file' => 'paths/dictionaries/stores/store-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateStoreSlot' => 
  array (
    'operationId' => 'updateStoreSlot',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'StoreSlot',
    'response_schema' => 'StoreSlot',
    'response_mode' => 'json',
    'path' => '/entity/store/{storeId}/slots/{id}',
    'group' => 'dictionaries/stores',
    'file' => 'paths/dictionaries/stores/store-slot-by-id.yaml',
    'path_params' => 
    array (
      0 => 'storeId',
      1 => 'id',
    ),
  ),
  'updateStoreZone' => 
  array (
    'operationId' => 'updateStoreZone',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'StoreZone',
    'response_schema' => 'StoreZone',
    'response_mode' => 'json',
    'path' => '/entity/store/{storeId}/zones/{id}',
    'group' => 'dictionaries/stores',
    'file' => 'paths/dictionaries/stores/store-zone-by-id.yaml',
    'path_params' => 
    array (
      0 => 'storeId',
      1 => 'id',
    ),
  ),
  'updateSupply' => 
  array (
    'operationId' => 'updateSupply',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => 'Supply',
    'response_schema' => 'Supply',
    'response_mode' => 'json',
    'path' => '/entity/supply/{id}',
    'group' => 'documents/supplies',
    'file' => 'paths/documents/supplies/supply-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateSupplyMetadataAttributeById' => 
  array (
    'operationId' => 'updateSupplyMetadataAttributeById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'AttributeMetaInfo',
    'response_schema' => 'AttributeMetaInfo',
    'response_mode' => 'json',
    'path' => '/entity/supply/metadata/attributes/{id}',
    'group' => 'documents/supplies',
    'file' => 'paths/documents/supplies/supply-metadata-attribute-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateSupplyMetadataStateById' => 
  array (
    'operationId' => 'updateSupplyMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/supply/metadata/states/{id}',
    'group' => 'documents/supplies',
    'file' => 'paths/documents/supplies/supply-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateSupplyPosition' => 
  array (
    'operationId' => 'updateSupplyPosition',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
      1 => 'fields',
    ),
    'request_schema' => 'SupplyPosition',
    'response_schema' => 'SupplyPosition',
    'response_mode' => 'json',
    'path' => '/entity/supply/{id}/positions/{positionId}',
    'group' => 'documents/supplies',
    'file' => 'paths/documents/supplies/supply-position-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'positionId',
    ),
  ),
  'updateTask' => 
  array (
    'operationId' => 'updateTask',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Task',
    'response_schema' => 'Task',
    'response_mode' => 'json',
    'path' => '/entity/task/{id}',
    'group' => 'dictionaries/tasks',
    'file' => 'paths/dictionaries/tasks/task-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateTaskMetadataStateById' => 
  array (
    'operationId' => 'updateTaskMetadataStateById',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'State',
    'response_schema' => 'State',
    'response_mode' => 'json',
    'path' => '/entity/task/metadata/states/{id}',
    'group' => 'dictionaries/tasks',
    'file' => 'paths/dictionaries/tasks/task-metadata-state-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateTaskNote' => 
  array (
    'operationId' => 'updateTaskNote',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'TaskNote',
    'response_schema' => 'TaskNote',
    'response_mode' => 'json',
    'path' => '/entity/task/{id}/notes/{noteId}',
    'group' => 'dictionaries/tasks',
    'file' => 'paths/dictionaries/tasks/task-note-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
      1 => 'noteId',
    ),
  ),
  'updateTaxRate' => 
  array (
    'operationId' => 'updateTaxRate',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'TaxRate',
    'response_schema' => 'TaxRate',
    'response_mode' => 'json',
    'path' => '/entity/taxrate/{id}',
    'group' => 'dictionaries/taxrates',
    'file' => 'paths/dictionaries/taxrates/taxrate-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateUom' => 
  array (
    'operationId' => 'updateUom',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Uom',
    'response_schema' => 'Uom',
    'response_mode' => 'json',
    'path' => '/entity/uom/{id}',
    'group' => 'dictionaries/uoms',
    'file' => 'paths/dictionaries/uoms/uom-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateUserSettings' => 
  array (
    'operationId' => 'updateUserSettings',
    'method' => 'PUT',
    'query_params' => 
    array (
    ),
    'request_schema' => 'UserSettings',
    'response_schema' => 'UserSettings',
    'response_mode' => 'json',
    'path' => '/context/usersettings',
    'group' => 'dictionaries/usersettings',
    'file' => 'paths/dictionaries/usersettings/usersettings.yaml',
    'path_params' => 
    array (
    ),
  ),
  'updateVariant' => 
  array (
    'operationId' => 'updateVariant',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Variant',
    'response_schema' => 'Variant',
    'response_mode' => 'json',
    'path' => '/entity/variant/{id}',
    'group' => 'dictionaries/variants',
    'file' => 'paths/dictionaries/variants/variant-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateWebhook' => 
  array (
    'operationId' => 'updateWebhook',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'Webhook',
    'response_schema' => 'Webhook',
    'response_mode' => 'json',
    'path' => '/entity/webhook/{id}',
    'group' => 'dictionaries/webhooks',
    'file' => 'paths/dictionaries/webhooks/webhook-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
  'updateWebhookStock' => 
  array (
    'operationId' => 'updateWebhookStock',
    'method' => 'PUT',
    'query_params' => 
    array (
      0 => 'expand',
    ),
    'request_schema' => 'WebhookStock',
    'response_schema' => 'WebhookStock',
    'response_mode' => 'json',
    'path' => '/entity/webhookstock/{id}',
    'group' => 'dictionaries/webhookstocks',
    'file' => 'paths/dictionaries/webhookstocks/webhookstock-by-id.yaml',
    'path_params' => 
    array (
      0 => 'id',
    ),
  ),
);
