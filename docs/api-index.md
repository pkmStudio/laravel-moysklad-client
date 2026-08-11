# API Index

SDK повторяет разделы OpenAPI внутри `src/Api`.

## Dictionaries

| Accessor | Раздел Remap |
|---|---|
| `assortmentsApi()` | `dictionaries/assortments` |
| `productsApi()` | `dictionaries/products` |
| `productFoldersApi()` | `dictionaries/productFolders` |
| `bundlesApi()` | `dictionaries/bundles` |
| `bonusProgramsApi()` | `dictionaries/bonusprograms` |
| `bonusTransactionsApi()` | `dictionaries/bonustransactions` |
| `discountsApi()` | `dictionaries/discounts` |
| `webhooksApi()` | `dictionaries/webhooks` |
| `webhookStocksApi()` | `dictionaries/webhookstocks` |
| `taxRatesApi()` | `dictionaries/taxrates` |
| `salesChannelsApi()` | `dictionaries/saleschannels` |
| `expenseItemsApi()` | `dictionaries/expenseitems` |
| `salePlatformsApi()` | `dictionaries/saleplatforms` |
| `labelsApi()` | `dictionaries/labels` |
| `notificationsApi()` | `dictionaries/notifications` |
| `userSettingsApi()` | `dictionaries/usersettings` |
| `consignmentsApi()` | `dictionaries/consignments` |
| `contractsApi()` | `dictionaries/contracts` |
| `employeesApi()` | `dictionaries/employees` |
| `processingPlanFoldersApi()` | `dictionaries/processingPlanFolders` |
| `processingPlansApi()` | `dictionaries/processingplans` |
| `processingProcessesApi()` | `dictionaries/processingprocesses` |
| `processingStagesApi()` | `dictionaries/processingstages` |
| `projectsApi()` | `dictionaries/projects` |
| `customEntitiesApi()` | `dictionaries/customentities` |
| `currenciesApi()` | `dictionaries/currencies` |
| `uomsApi()` | `dictionaries/uoms` |
| `countriesApi()` | `dictionaries/countries` |
| `regionsApi()` | `dictionaries/regions` |
| `retailStoresApi()` | `dictionaries/retailstores` |
| `groupsApi()` | `dictionaries/groups` |
| `priceTypesApi()` | `dictionaries/pricetypes` |
| `companySettingsApi()` | `dictionaries/companysettings` |
| `servicesApi()` | `dictionaries/services` |
| `variantsApi()` | `dictionaries/variants` |
| `thingsApi()` | `dictionaries/things` |
| `storesApi()` | `dictionaries/stores` |
| `cashiersApi()` | `dictionaries/cashiers` |
| `counterpartiesApi()` | `dictionaries/counterparties` |
| `organizationsApi()` | `dictionaries/organizations` |
| `tasksApi()` | `dictionaries/tasks` |

## Documents

| Accessor | Раздел Remap |
|---|---|
| `cashInsApi()` | `documents/cashins` |
| `cashOutsApi()` | `documents/cashouts` |
| `commissionReportInsApi()` | `documents/commissionreportins` |
| `commissionReportOutsApi()` | `documents/commissionreportouts` |
| `customerOrdersApi()` | `documents/customerorders` |
| `demandsApi()` | `documents/demands` |
| `emissionOrdersApi()` | `documents/emissionorders` |
| `entersApi()` | `documents/enters` |
| `factureInsApi()` | `documents/factureins` |
| `factureOutsApi()` | `documents/factureouts` |
| `internalOrdersApi()` | `documents/internalorders` |
| `inventoriesApi()` | `documents/inventories` |
| `invoiceInsApi()` | `documents/invoiceins` |
| `invoiceOutsApi()` | `documents/invoiceouts` |
| `lossesApi()` | `documents/losses` |
| `movesApi()` | `documents/moves` |
| `paymentInsApi()` | `documents/paymentins` |
| `paymentOutsApi()` | `documents/paymentouts` |
| `prepaymentReturnsApi()` | `documents/prepaymentreturns` |
| `prepaymentsApi()` | `documents/prepayments` |
| `processingOrdersApi()` | `documents/processingorders` |
| `processingsApi()` | `documents/processings` |
| `productionTasksApi()` | `documents/productiontasks` |
| `purchaseOrdersApi()` | `documents/purchaseorders` |
| `purchaseReturnsApi()` | `documents/purchasereturns` |
| `retailDemandsApi()` | `documents/retaildemands` |
| `retailDrawerCashInsApi()` | `documents/retaildrawercashins` |
| `retailDrawerCashOutsApi()` | `documents/retaildrawercashouts` |
| `retailSalesReturnsApi()` | `documents/retailsalesreturns` |
| `retailShiftsApi()` | `documents/retailshifts` |
| `salesReturnsApi()` | `documents/salesreturns` |
| `suppliesApi()` | `documents/supplies` |

## Coverage

Текущее покрытие: `1141/1141` unique OpenAPI `operationId`.

Для сверки используется:

```bash
REMAP_OPENAPI_SPEC_PATH=/path/to/api-remap-1.2-openapi-specification ./vendor/bin/pest tests/Api/OpenApiCoverageTest.php
```
