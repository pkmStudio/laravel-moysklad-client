# План полной поддержки API МойСклад Remap 1.2

Дата актуализации: 2026-07-23.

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
- `src/Api/Documents/{Group}` - будущий API-класс документа в корне группы;
- `src/Api/Documents/{Group}/DTOs` - будущие DTO документа;
- `src/Api/Documents/{Group}/Filters` - будущие filter builders документа.

Корень `src` оставлен для инфраструктуры Laravel-пакета:

- `src/Contracts` - публичные extension contracts;
- `src/Http` - transport, request/response, serializer;
- `src/Events`, `src/Jobs`, `src/Exceptions`, `src/Notifications` - инфраструктура интеграции;
- `src/OpenApi` - route registry и tooling;
- `src/Facade` - Laravel facade;
- `src/Legacy/Endpoints` - старый array-based слой для обратной совместимости.

Текущие числа:

- `src/Api/Dictionaries`: 41 API-классов.
- Публичных методов нового API-слоя: 399.
- Покрытых операций OpenAPI: 395.
- Ручных DTO: 138.
- Filter builders: 34.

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

- `REMAP_OPENAPI_SPEC_PATH=/home/user/projects/api-remap-1.2-openapi-specification ./vendor/bin/pest tests/Api` -> 236 тестов, 910 assertions.
- `REMAP_OPENAPI_SPEC_PATH=/home/user/projects/api-remap-1.2-openapi-specification ./vendor/bin/pest` -> 300 тестов, 4463 assertions.

## Матрица покрытия OpenAPI

Колонка "Сейчас" показывает точные совпадения наших публичных методов с `operationId` OpenAPI.

| Группа OpenAPI | Операций | Сейчас | Статус |
|---|---:|---:|---|
| `common/metadata` | 2 | 1 | частично |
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
| `documents/cashins` | 19 | 0 | не начато |
| `documents/cashouts` | 19 | 0 | не начато |
| `documents/commissionreportins` | 31 | 0 | не начато |
| `documents/commissionreportouts` | 28 | 0 | не начато |
| `documents/customerorders` | 31 | 0 | не начато |
| `documents/demands` | 24 | 0 | не начато |
| `documents/emissionorders` | 14 | 0 | не начато |
| `documents/enters` | 29 | 0 | не начато |
| `documents/factureins` | 19 | 0 | не начато |
| `documents/factureouts` | 19 | 0 | не начато |
| `documents/internalorders` | 26 | 0 | не начато |
| `documents/inventories` | 30 | 0 | не начато |
| `documents/invoiceins` | 28 | 0 | не начато |
| `documents/invoiceouts` | 28 | 0 | не начато |
| `documents/losses` | 24 | 0 | не начато |
| `documents/moves` | 27 | 0 | не начато |
| `documents/paymentins` | 23 | 0 | не начато |
| `documents/paymentouts` | 23 | 0 | не начато |
| `documents/prepaymentreturns` | 16 | 0 | не начато |
| `documents/prepayments` | 1 | 0 | не начато |
| `documents/processingorders` | 30 | 0 | не начато |
| `documents/processings` | 35 | 0 | не начато |
| `documents/productiontasks` | 2 | 0 | не начато |
| `documents/purchaseorders` | 31 | 0 | не начато |
| `documents/purchasereturns` | 29 | 0 | не начато |
| `documents/retaildemands` | 25 | 0 | не начато |
| `documents/retaildrawercashins` | 22 | 0 | не начато |
| `documents/retaildrawercashouts` | 23 | 0 | не начато |
| `documents/retailsalesreturns` | 23 | 0 | не начато |
| `documents/retailshifts` | 13 | 0 | не начато |
| `documents/salesreturns` | 24 | 0 | не начато |
| `documents/supplies` | 29 | 0 | не начато |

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

## Порядок следующих работ

### Блок 0. Контроль текущего слоя

Выполнено:

- `StoresApi::getStoreMetadataAttributes()` покрывает OpenAPI-операцию `getStoreMetadataAttribute` через явный alias в тесте покрытия.
- Тест полноты для уже закрытых групп добавлен: OpenAPI `operationId` группы должен совпадать с методами API-класса или явным alias в тесте.
- README обновлен под DTO-first слой и структуру по разделам OpenAPI.

Осталось проверить отдельно:

1. `StoresApi::getStoreMetadataAttributeById()` по OpenAPI и docs: сейчас возвращается `AttributeMetaInfoListDto`, потому что так было прочитано из схемы.

### Блок 1. Интерфейсы инфраструктуры

Выполнено:

- `MoySkladRateLimiterInterface`.
- `MoySkladCircuitBreakerInterface`.
- `MoySkladCacheRepositoryInterface`.
- `MoySkladPayloadSerializerInterface`.
- `MoySkladFilterInterface`.
- Тесты на binding в service provider.

### Блок 2. Route manifest и тест полноты

Выполнено:

- Добавлен `bin/build-remap-route-manifest.php`.
- Сформирован committed manifest `resources/remap-1.2/routes.php`.
- Добавлен `MoySkladRouteRegistryInterface` и default registry.
- Добавлен тест:
  - OpenAPI operations count = manifest operations count.
  - manifest method/path/group совпадают с локальной OpenAPI-спецификацией.
  - route registry возвращает операции по `operationId` и группе.

Осталось в следующих блоках:

1. Использовать manifest для выбора следующей незакрытой группы.
2. Добавить статус групп в manifest или отдельный coverage report, если понадобится автоматическая отчетность.

### Блок 3. Оставшиеся простые справочники

Приоритет: закрыть справочники без сложных позиций документов.

1. `dictionaries/saleplatforms` - 2 операции.
2. `dictionaries/labels` - 1 операция.
3. `dictionaries/notifications` - 2 операции.
4. `dictionaries/usersettings` - 2 операции.

Критерий готовности каждой группы:

- API class.
- Interface для API class.
- DTO/list DTO в подпапке `DTOs`.
- Filter в подпапке `Filters`, если есть фильтруемые поля.
- Accessor в SDK/facade.
- Route tests.
- DTO hydration tests.
- Коммит на русском.

### Блок 4. Сотрудники и права

1. `dictionaries/employees` - 17 операций.
2. Security DTO.
3. Role DTO.
4. Activate/deactivate/reset password operations.
5. Проверить, какие методы требуют нестандартные payload/response.

### Блок 5. Договоры, проекты, задачи и производство

1. `dictionaries/contracts` - 16 операций.
2. `dictionaries/projects` - 13 операций.
3. `dictionaries/tasks` - 19 операций.
4. `dictionaries/processingPlanFolders` - 8 операций.
5. `dictionaries/processingplans` - 28 операций.
6. `dictionaries/processingprocesses` - 14 операций.
7. `dictionaries/processingstages` - 7 операций.

### Блок 6. Документы первой очереди

Начать с документов, которые уже есть в legacy/business сценариях.

1. `documents/customerorders` - 31 операция.
2. `documents/purchaseorders` - 31 операция.
3. `documents/internalorders` - 26 операций.
4. `documents/demands` - 24 операции.
5. `documents/supplies` - 29 операций.

Для каждого документа почти всегда нужны:

- основной DTO документа;
- list DTO;
- metadata DTO;
- state DTO/metadata state operations;
- positions DTO/list;
- files, если есть;
- template method, если есть;
- batch create/update/delete;
- filter builder.

### Блок 7. Остальные документы

1. `documents/cashins` - 19 операций.
2. `documents/cashouts` - 19 операций.
3. `documents/paymentins` - 23 операции.
4. `documents/paymentouts` - 23 операции.
5. `documents/invoiceins` - 28 операций.
6. `documents/invoiceouts` - 28 операций.
7. `documents/commissionreportins` - 31 операция.
8. `documents/commissionreportouts` - 28 операций.
9. `documents/enters` - 29 операций.
10. `documents/moves` - 27 операций.
11. `documents/losses` - 24 операции.
12. `documents/inventories` - 30 операций.
13. `documents/purchasereturns` - 29 операций.
14. `documents/salesreturns` - 24 операции.
15. `documents/retaildemands` - 25 операций.
16. `documents/retaildrawercashins` - 22 операции.
17. `documents/retaildrawercashouts` - 23 операции.
18. `documents/retailsalesreturns` - 23 операции.
19. `documents/retailshifts` - 13 операций.
20. `documents/factureins` - 19 операций.
21. `documents/factureouts` - 19 операций.
22. `documents/prepaymentreturns` - 16 операций.
23. `documents/prepayments` - 1 операция.
24. `documents/emissionorders` - 14 операций.
25. `documents/processingorders` - 30 операций.
26. `documents/processings` - 35 операций.
27. `documents/productiontasks` - 2 операции.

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

1. Все `1141` `operationId` из локальной OpenAPI-спецификации имеют публичный метод в `src/Api/Dictionaries` или `src/Api/Documents`.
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
