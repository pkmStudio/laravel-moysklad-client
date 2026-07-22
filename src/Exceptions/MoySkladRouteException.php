<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Exceptions;

final class MoySkladRouteException extends \InvalidArgumentException
{
    public static function unknownOperation(string $operationId): self
    {
        return new self("Неизвестная операция МойСклад: {$operationId}.");
    }

    public static function missingPathParameter(string $operationId, string $parameter): self
    {
        return new self("Для операции {$operationId} не передан path-параметр {$parameter}.");
    }

    public static function unknownRoute(string $method, string $path): self
    {
        return new self("Неизвестный маршрут МойСклад: {$method} {$path}.");
    }
}
