<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `Subscriptions` из Remap 1.2.
 */
final readonly class SubscriptionsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Получить Подписку компании.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `accountSettings/subscription`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET accountSettings/subscription` через Laravel transport.
     * 4. Возвращает ответ как `SubscriptionDto`.
     *
     * @return SubscriptionDto
     */
    public function getSubscription(): \PkmStudio\MoySkladClient\DTOs\Generated\SubscriptionDto
    {
        $response = $this->operation(
            'getSubscription',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\SubscriptionDto::class, $response);
    }

}
