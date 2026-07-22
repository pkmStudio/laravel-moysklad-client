<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Enums;

/**
 * Режим обработки успешного ответа МойСклад.
 */
enum MoySkladResponseMode: string
{
    case Json = 'json';
    case Empty = 'empty';
    case Binary = 'binary';
    case Redirect = 'redirect';
}
