# План полной поддержки API МойСклад Remap 1.2

Дата актуализации: 2026-08-11.

## Цель

Сделать `pkmstudio/moysklad-client` полным Laravel-friendly SDK для МойСклад Remap 1.2.

Источник истины для полноты: OpenAPI-спецификация Remap 1.2.

Для локальной сверки и пересборки manifest путь к клону спеки передается явно:

- через аргумент `php bin/build-remap-route-manifest.php <path-to-api-remap-1.2-openapi-specification>`;
- или через env `REMAP_OPENAPI_SPEC_PATH`.

Официальная PHP SDK используется только как справочник по naming/style там, где она покрывает группу:

Важно: локальная PHP SDK не равна полной OpenAPI-спецификации.

- В OpenAPI найдено `1141` уникальных `operationId`.
- В PHP SDK docs найден `361` endpoint-метод.
- Все `361` метода PHP SDK есть в OpenAPI.
- В OpenAPI есть еще `780` операций, которых нет в PHP SDK.
- Значит полноту SDK нужно мерить по OpenAPI, а не по PHP SDK.

## Текущий статус проекта

Новый DTO-first слой изолирован в `src/Api` и разложен по разделам OpenAPI:

- `src/Api/Common/DTOs` - общие DTO и collections API-слоя;
- `src/Api/Dictionaries/{Group}` - API-класс справочника в корне группы;
- `src/Api/Dictionaries/{Group}/DTOs` - DTO справочника;
- `src/Api/Dictionaries/{Group}/Filters` - filter builders справочника;
- `src/Api/Documents/{Group}` - API-класс документа в корне группы;
- `src/Api/Documents/{Group}/DTOs` - DTO документа;
- `src/Api/Documents/{Group}/Filters` - filter builders документа.
- `docs` - пользовательская документация SDK: быстрый старт, концепции Remap, документы, API index, архитектура и миграция.

Корень `src` оставлен для инфраструктуры Laravel-пакета:

- `src/Contracts` - публичные extension contracts;
- `src/Http` - transport, request/response, serializer;
- `src/Events`, `src/Jobs`, `src/Exceptions`, `src/Notifications` - инфраструктура интеграции;
- `src/OpenApi` - route registry и tooling;
- `src/Facade` - Laravel facade;
- `src/Legacy/Endpoints` - старый array-based слой для обратной совместимости.

Текущие числа:

- `src/Api/Dictionaries`: 41 API-класс.
- `src/Api/Documents`: 32 API-класса групп документов и общий document foundation.
- Публичных методов нового API-слоя: 1186.
- Покрытых операций OpenAPI: 1141 из 1141.
- DTO в `src/Api/*/*/DTOs`: 250.
- Filter builders: 67.
- Contract interfaces в `src/Api/*/*/Contracts`: 62.

Legacy слой `src/Legacy/Endpoints` временно оставлен для обратной совместимости и не считается полным SDK-покрытием.

## Уже реализовано

Полностью закрыто по `operationId` OpenAPI:

- `dictionaries/products`
- `dictionaries/assortments`
- `dictionaries/productFolders`
- `dictionaries/bundles`
- `dictionaries/bonusprograms`
- `dictionaries/bonustransactions`
- `dictionaries/discounts`
- `dictionaries/webhooks`
- `dictionaries/webhookstocks`
- `dictionaries/taxrates`
- `dictionaries/saleschannels`
- `dictionaries/expenseitems`
- `dictionaries/saleplatforms`
- `dictionaries/labels`
- `dictionaries/notifications`
- `dictionaries/usersettings`
- `dictionaries/consignments`
- `dictionaries/contracts`
- `dictionaries/employees`
- `dictionaries/processingPlanFolders`
- `dictionaries/processingplans`
- `dictionaries/processingprocesses`
- `dictionaries/processingstages`
- `dictionaries/projects`
- `dictionaries/tasks`
- `dictionaries/customentities`
- `dictionaries/currencies`
- `dictionaries/uoms`
- `dictionaries/countries`
- `dictionaries/regions`
- `dictionaries/retailstores`
- `dictionaries/groups`
- `dictionaries/pricetypes`
- `dictionaries/companysettings`
- `dictionaries/stores`
- `dictionaries/cashiers`
- `dictionaries/things`
- `dictionaries/counterparties`
- `dictionaries/organizations`
- `dictionaries/services`
- `dictionaries/variants`
- `documents/cashins`
- `documents/cashouts`
- `documents/commissionreportins`
- `documents/commissionreportouts`
- `documents/customerorders`
- `documents/demands`
- `documents/emissionorders`
- `documents/enters`
- `documents/factureins`
- `documents/factureouts`
- `documents/internalorders`
- `documents/inventories`
- `documents/invoiceins`
- `documents/invoiceouts`
- `documents/losses`
- `documents/moves`
- `documents/paymentins`
- `documents/paymentouts`
- `documents/prepaymentreturns`
- `documents/prepayments`
- `documents/processingorders`
- `documents/processings`
- `documents/productiontasks`
- `documents/purchaseorders`
- `documents/purchasereturns`
- `documents/retaildemands`
- `documents/retaildrawercashins`
- `documents/retaildrawercashouts`
- `documents/retailsalesreturns`
- `documents/retailshifts`
- `documents/salesreturns`
- `documents/supplies`

Для отдельных мест допускается явный alias имени SDK-метода к `operationId` OpenAPI, если имя SDK лучше отражает форму ответа. Сейчас `StoresApi::getStoreMetadataAttributes()` покрывает OpenAPI-операцию `getStoreMetadataAttribute`.

Текущие API accessors:

- `productsApi()`
- `assortmentsApi()`
- `productFoldersApi()`
- `bundlesApi()`
- `bonusProgramsApi()`
- `bonusTransactionsApi()`
- `discountsApi()`
- `webhooksApi()`
- `webhookStocksApi()`
- `taxRatesApi()`
- `salesChannelsApi()`
- `expenseItemsApi()`
- `salePlatformsApi()`
- `labelsApi()`
- `notificationsApi()`
- `userSettingsApi()`
- `consignmentsApi()`
- `contractsApi()`
- `employeesApi()`
- `processingPlanFoldersApi()`
- `processingPlansApi()`
- `processingProcessesApi()`
- `processingStagesApi()`
- `projectsApi()`
- `tasksApi()`
- `cashInsApi()`
- `cashOutsApi()`
- `commissionReportInsApi()`
- `commissionReportOutsApi()`
- `customerOrdersApi()`
- `demandsApi()`
- `emissionOrdersApi()`
- `entersApi()`
- `factureInsApi()`
- `factureOutsApi()`
- `internalOrdersApi()`
- `inventoriesApi()`
- `invoiceInsApi()`
- `invoiceOutsApi()`
- `lossesApi()`
- `movesApi()`
- `paymentInsApi()`
- `paymentOutsApi()`
- `prepaymentReturnsApi()`
- `prepaymentsApi()`
- `processingOrdersApi()`
- `processingsApi()`
- `productionTasksApi()`
- `purchaseOrdersApi()`
- `purchaseReturnsApi()`
- `retailDemandsApi()`
- `retailDrawerCashInsApi()`
- `retailDrawerCashOutsApi()`
- `retailSalesReturnsApi()`
- `retailShiftsApi()`
- `salesReturnsApi()`
- `suppliesApi()`
- `customEntitiesApi()`
- `currenciesApi()`
- `uomsApi()`
- `countriesApi()`
- `regionsApi()`
- `retailStoresApi()`
- `groupsApi()`
- `priceTypesApi()`
- `companySettingsApi()`
- `servicesApi()`
- `variantsApi()`
- `thingsApi()`
- `storesApi()`
- `cashiersApi()`
- `counterpartiesApi()`
- `organizationsApi()`

Текущая проверка после последнего кода:

- `./vendor/bin/pest` -> 427 тестов passed, 2 skipped, 1353 assertions.
- `REMAP_OPENAPI_SPEC_PATH=/path/to/api-remap-1.2-openapi-specification ./vendor/bin/pest tests/Api/OpenApiCoverageTest.php` должен подтверждать `1141/1141` operationId при наличии локального клона спеки.

## Release Hardening После Полного Coverage

Полнота route coverage закрыта, но перед публичным релизом остаются задачи качества SDK:

- Довести `Contracts/*ApiInterface` до всех dictionaries, где они еще отсутствуют: `Bundles`, `Counterparties`, `Countries`, `Currencies`, `Organizations`, `ProductFolders`, `Products`, `Regions`, `Services`, `Stores`, `Uoms`.
- Описать batch oneOf responses отдельными DTO для частичных ошибок: `BatchResultDto`, `DeleteRowResultDto`, `StateRowResultDto`.
- Пройти generated PHPDoc и заменить generic-фразы на summary/description из OpenAPI там, где они плохо объясняют метод.
- Добавить query validation helpers для частых ограничений Remap: `limit`, `expand` depth, `fields`, batch size.
- Расширить contract-style тесты для batch delete, metadata states batch, files и positions по route manifest.
- Продолжать наполнять `docs/` примерами по группам, если появятся реальные user сценарии.

## Матрица покрытия OpenAPI

Колонка "Сейчас" показывает точные совпадения наших публичных методов с `operationId` OpenAPI.

| Группа OpenAPI | Операций | Сейчас | Статус |
|---|---:|---:|---|
| `common/metadata` | 2 | 2 | закрыто |
| `dictionaries/assortments` | 4 | 4 | закрыто |
| `dictionaries/bonusprograms` | 6 | 6 | закрыто |
| `dictionaries/bonustransactions` | 6 | 6 | закрыто |
| `dictionaries/bundles` | 13 | 13 | закрыто |
| `dictionaries/cashiers` | 2 | 2 | закрыто |
| `dictionaries/companysettings` | 4 | 4 | закрыто |
| `dictionaries/consignments` | 13 | 13 | закрыто |
| `dictionaries/contracts` | 16 | 16 | закрыто |
| `dictionaries/counterparties` | 26 | 26 | закрыто |
| `dictionaries/countries` | 7 | 7 | закрыто |
| `dictionaries/currencies` | 7 | 7 | закрыто |
| `dictionaries/customentities` | 9 | 9 | закрыто |
| `dictionaries/discounts` | 14 | 14 | закрыто |
| `dictionaries/employees` | 17 | 17 | закрыто |
| `dictionaries/expenseitems` | 7 | 7 | закрыто |
| `dictionaries/groups` | 5 | 5 | закрыто |
| `dictionaries/labels` | 1 | 1 | закрыто |
| `dictionaries/notifications` | 2 | 2 | закрыто |
| `dictionaries/organizations` | 19 | 19 | закрыто |
| `dictionaries/pricetypes` | 4 | 4 | закрыто |
| `dictionaries/processingPlanFolders` | 8 | 8 | закрыто |
| `dictionaries/processingplans` | 28 | 28 | закрыто |
| `dictionaries/processingprocesses` | 14 | 14 | закрыто |
| `dictionaries/processingstages` | 7 | 7 | закрыто |
| `dictionaries/productFolders` | 7 | 7 | закрыто |
| `dictionaries/products` | 20 | 20 | закрыто |
| `dictionaries/projects` | 13 | 13 | закрыто |
| `dictionaries/regions` | 2 | 2 | закрыто |
| `dictionaries/retailstores` | 9 | 9 | закрыто |
| `dictionaries/saleplatforms` | 2 | 2 | закрыто |
| `dictionaries/saleschannels` | 7 | 7 | закрыто |
| `dictionaries/services` | 10 | 10 | закрыто |
| `dictionaries/stores` | 23 | 23 | закрыто |
| `dictionaries/tasks` | 19 | 19 | закрыто |
| `dictionaries/taxrates` | 7 | 7 | закрыто |
| `dictionaries/things` | 2 | 2 | закрыто |
| `dictionaries/uoms` | 7 | 7 | закрыто |
| `dictionaries/usersettings` | 2 | 2 | закрыто |
| `dictionaries/variants` | 11 | 11 | закрыто |
| `dictionaries/webhooks` | 7 | 7 | закрыто |
| `dictionaries/webhookstocks` | 7 | 7 | закрыто |
| `documents/cashins` | 19 | 19 | закрыто |
| `documents/cashouts` | 19 | 19 | закрыто |
| `documents/commissionreportins` | 31 | 31 | закрыто |
| `documents/commissionreportouts` | 28 | 28 | закрыто |
| `documents/customerorders` | 31 | 31 | закрыто |
| `documents/demands` | 24 | 24 | закрыто |
| `documents/emissionorders` | 14 | 14 | закрыто |
| `documents/enters` | 29 | 29 | закрыто |
| `documents/factureins` | 19 | 19 | закрыто |
| `documents/factureouts` | 19 | 19 | закрыто |
| `documents/internalorders` | 26 | 26 | закрыто |
| `documents/inventories` | 30 | 30 | закрыто |
| `documents/invoiceins` | 28 | 28 | закрыто |
| `documents/invoiceouts` | 28 | 28 | закрыто |
| `documents/losses` | 24 | 24 | закрыто |
| `documents/moves` | 27 | 27 | закрыто |
| `documents/paymentins` | 23 | 23 | закрыто |
| `documents/paymentouts` | 23 | 23 | закрыто |
| `documents/prepaymentreturns` | 16 | 16 | закрыто |
| `documents/prepayments` | 1 | 1 | закрыто |
| `documents/processingorders` | 30 | 30 | закрыто |
| `documents/processings` | 35 | 35 | закрыто |
| `documents/productiontasks` | 2 | 2 | закрыто |
| `documents/purchaseorders` | 31 | 31 | закрыто |
| `documents/purchasereturns` | 29 | 29 | закрыто |
| `documents/retaildemands` | 25 | 25 | закрыто |
| `documents/retaildrawercashins` | 22 | 22 | закрыто |
| `documents/retaildrawercashouts` | 23 | 23 | закрыто |
| `documents/retailsalesreturns` | 23 | 23 | закрыто |
| `documents/retailshifts` | 13 | 13 | закрыто |
| `documents/salesreturns` | 24 | 24 | закрыто |
| `documents/supplies` | 29 | 29 | закрыто |

## Архитектурный принцип

Не возвращаться к публичному "пустому generated DTO" подходу.

Для каждой группы идем итеративно:

1. Берем OpenAPI path group.
2. Читаем schemas, requestBody, response schemas, parameters.
3. Сверяем docs для фильтров и особенностей поведения.
4. Делаем явные DTO с полями из схемы.
5. Делаем filter builder для документированных фильтруемых полей.
6. Делаем API-класс с методами по `operationId`.
7. Добавляем accessor в `MoySkladClientSdk` и facade.
8. Добавляем тесты на method/path/query/body/DTO hydration.
9. Прогоняем `tests/Api` и полный `vendor/bin/pest`.
10. Делаем отдельный коммит на русском.

## Интерфейсы и extension points

Сейчас есть интерфейсы:

- `MoySkladClientInterface`
- `MoySkladDtoInterface`
- `MoySkladNotifierInterface`
- `MoySkladRateLimiterInterface`
- `MoySkladCircuitBreakerInterface`
- `MoySkladCacheRepositoryInterface`
- `MoySkladPayloadSerializerInterface`
- `MoySkladFilterInterface`

Инфраструктурные extension points уже выделены в контракты и привязаны в service provider. Дальше нужно добавлять интерфейсы там, где пользователь пакета реально может подменять поведение API-групп, route manifest и batch/pagination сценариев.

### Нужно добавить

1. `MoySkladApiInterface`
   - Маркерный интерфейс для всех group API классов.
   - Нужен для типизации registry/factory и пользовательских decorators.

2. Интерфейсы для крупных API-групп
   - Например `ProductsApiInterface`, `CounterpartiesApiInterface`, `OrganizationsApiInterface`.
   - Не обязательно делать их для всех 74 групп сразу вручную.
   - Правило: когда группа реализуется, вместе с ней добавляется ее interface.
   - API-класс должен `implements XxxApiInterface`.

3. `MoySkladApiFactoryInterface`
   - Создает API-группы из `MoySkladClientInterface`.
   - Позволит пользователю пакета заменить конкретную группу на decorator или расширение.

4. `MoySkladRouteRegistryInterface`
   - Доступ к route manifest по `operationId`.
   - Нужен для тестов полноты, debug tooling и будущего generic client.

5. `MoySkladQueryBuilderInterface`
   - Общий контракт для query builders, если появятся не только filter builders.
   - Для текущих filter builders добавлен `MoySkladFilterInterface`.

6. `MoySkladDtoFactoryInterface`
   - Гидратация DTO по class-string или schema key.
   - Полезно для пользовательских DTO/decorators, если стандартный DTO нужно заменить.

7. `MoySkladPaginatorInterface`
    - Для generic list routes и stream/iterate сценариев.

8. `MoySkladBatchExecutorInterface`
    - Для chunking batch payloads по 1000 элементов, retry частичных ошибок и единых batch сценариев.

### Где интерфейсы не нужны

- На каждый DTO отдельный interface не нужен.
  - Достаточно `MoySkladDtoInterface`.
  - Иначе будет много бесполезных контрактов без реальной расширяемости.
- На каждый filter builder отдельный interface не нужен.
  - Достаточно общего `MoySkladQueryBuilderInterface`/`MoySkladFilterInterface`.
- На каждую маленькую value object модель отдельный interface не нужен.

### Рекомендуемый порядок внедрения интерфейсов

1. Инфраструктурные интерфейсы введены:
   - `MoySkladRateLimiterInterface`
   - `MoySkladCircuitBreakerInterface`
   - `MoySkladCacheRepositoryInterface`
   - `MoySkladPayloadSerializerInterface`
   - `MoySkladFilterInterface`
2. `MoySkladRouteRegistryInterface` и route manifest добавлены.
3. Затем добавить `MoySkladApiFactoryInterface`.
4. Затем добавлять group API interfaces вместе с каждой новой группой.
5. Для уже сделанных групп добавить interfaces отдельными коммитами, не смешивая с новыми route groups.

## Route manifest

Committed manifest построен из OpenAPI и лежит в `resources/remap-1.2/routes.php`.

Пересборка:

```bash
php bin/build-remap-route-manifest.php <path-to-api-remap-1.2-openapi-specification>
```

Manifest хранит:

- `operationId`
- HTTP method
- path
- path params
- query params
- request DTO/schema
- response DTO/schema
- response mode
- group

Текущие проверки:

- `resources/remap-1.2/routes.php` содержит `1141` операций.
- `MoySkladRouteRegistryInterface` дает доступ к operation/group lookup.
- `tests/OpenApi/RouteManifestTest.php` падает, если локальная OpenAPI-спецификация добавила/удалила `operationId` или изменила method/path/group.
- manifest не является публичной заменой ручных API-классов; он нужен для проверки полноты, debug и будущих generic helpers.

## DTO policy

DTO должны быть настоящими, а не пустыми заглушками.

Правила:

- Основные поля из OpenAPI schema становятся readonly constructor properties.
- Неизвестные/новые поля сохраняются в `additionalProperties`, чтобы SDK не ломался при расширении API.
- Вложенные сущности типизируются отдельными DTO, когда они уже реализованы или критичны для UX.
- Сложные вложенные графы, которые еще не реализованы, временно остаются `array`, но с PHPDoc.
- List DTO содержат `MetaListDto` и `MoySkladDtoCollection<T>`.
- Batch responses возвращают typed collections, где это возможно.
- Ошибки batch/delete должны иметь отдельные DTO, а не теряться в массиве.

## Filter policy

Для каждой группы нужен `XxxFilter`.

Правила:

- Явные методы только для полей, у которых фильтрация описана в docs.
- `where(string $field, string $operator, string|int|float|bool $value)` остается для редких условий.
- Нужны helper-методы для типовых сравнений дат:
  - `updatedAfter`
  - `updatedBefore`
  - `createdAfter`
  - `createdBefore`
- Нужно добавить экранирование значений filter, если в значении есть спецсимволы Remap.
- Общий контракт `MoySkladFilterInterface extends Stringable` добавлен, текущие filter builders его реализуют.

## Закрытые этапы покрытия

### Контроль текущего слоя

Выполнено:

- `StoresApi::getStoreMetadataAttributes()` покрывает OpenAPI-операцию `getStoreMetadataAttribute` через явный alias в тесте покрытия.
- `ProductsApi::getMetadata()` и `EmployeesApi::getEmployeeMetadata()` закрывают общий блок `common/metadata`.
- Тест полноты сверяет все подключенные группы с локальной OpenAPI-спецификацией.
- README обновлен под DTO-first слой и структуру по разделам OpenAPI.

Осталось проверить отдельно:

1. `StoresApi::getStoreMetadataAttributeById()` по OpenAPI и docs: сейчас возвращается `AttributeMetaInfoListDto`, потому что так было прочитано из схемы.

### Инфраструктура и manifest

Выполнено:

- Добавлен `bin/build-remap-route-manifest.php`.
- Сформирован committed manifest `resources/remap-1.2/routes.php` на `1141` операций.
- Добавлен `MoySkladRouteRegistryInterface` и default registry.
- Добавлены инфраструктурные интерфейсы для rate limiter, circuit breaker, cache, payload serializer и filter builders.
- Redis guards сделаны опциональными через `moysklad-client.rate_limit.driver` (`auto|redis|none`).

### Справочники

Выполнено:

- Все `41` группы `dictionaries/*` закрыты по `operationId` OpenAPI.
- Для групп добавлены API-классы, DTO/List DTO, filter builders, interfaces, accessors и route/hydration tests.

### Документы

Выполнено:

- Все `32` группы `documents/*` закрыты по `operationId` OpenAPI.
- Добавлен общий document foundation: DTO-гидратация, list DTO, `EventNoteDto`, общий `DocumentFilter`, общий executor.
- Для документов добавлены предметные DTO из OpenAPI schemas, позиции/материалы/продукты/list DTO, filter builders, interfaces, accessors и smoke route tests.

## Транспорт и ограничения API

Уже реализовано в текущем пакете:

- `MoySkladRequest` / `MoySkladResponse`.
- `MoySkladResponseMode`.
- Retry для `429`, внутреннего кода `1073` и `5xx`.
- Circuit breaker для auth/server.
- Redis rate/concurrency guards.
- Payload guard: max bytes и max array items.
- Optional GET cache.
- Events.
- Null client.

Нужно проверить и усилить:

- Единый paginator/iterator для всех list routes.
- Общий batch executor с chunking по 1000.
- Query builder с валидацией:
  - `expand` depth <= 3;
  - `fields` single value;
  - `limit <= 100` при `expand/fields`, где это требуется документацией.
- File download/redirect сценарии.
- File upload payload convenience.
- Единая обработка batch row errors.

## Документация

README уже переведен на русский и обновлен под текущие `*Api()` accessors.

Нужно добавить позже:

- полный список API-групп после route manifest;
- migration guide с legacy endpoints на DTO API;
- cookbook:
  - создать товар;
  - найти товар по артикулу через filter;
  - создать контрагента со счетом;
  - создать заказ покупателя с позициями;
  - загрузить файл;
  - пройти все страницы list route;
  - выполнить batch create/update/delete.

## Definition of Done для полного SDK

SDK можно считать полным, когда:

1. Все `1141` `operationId` из локальной OpenAPI-спецификации имеют публичный метод в `src/Api/Dictionaries`, `src/Api/Documents` или общем metadata-покрытии.
2. Для каждой группы есть accessor в `MoySkladClientSdk` и facade PHPDoc.
3. Для request/response body есть явные DTO или обоснованный shared/raw DTO.
4. Для каждой группы с фильтрами есть filter builder.
5. Route manifest test подтверждает отсутствие пропущенных операций.
6. Все API route tests проходят.
7. Legacy endpoints остаются совместимыми или имеют documented migration path.
8. README и migration guide отражают фактическое покрытие.

## Коммит-политика

- Коммиты делать по группам или инфраструктурным блокам.
- Сообщения коммитов писать на русском.
- Не смешивать в одном коммите новую API-группу, README и инфраструктурные refactor.
- После каждой группы запускать:
  - `./vendor/bin/pest tests/Api`
  - `./vendor/bin/pest`

## Источники

- OpenAPI specification Remap 1.2.
- Документация Remap 1.2.
- Официальный PHP SDK reference.
- Официальная документация: https://dev.moysklad.ru/doc/api/remap/1.2/
