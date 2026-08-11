<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Http;

/**
 * @deprecated Используйте RedisMoySkladRateLimiter. Класс оставлен как BC alias.
 *
 * Redis-backed limiter больше не является обязательной реализацией по умолчанию:
 * service provider выбирает limiter по `moysklad-client.rate_limit.driver`.
 */
class MoySkladRateLimiter extends RedisMoySkladRateLimiter {}
