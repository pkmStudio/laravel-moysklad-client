<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Contracts;

use Stringable;

/**
 * Общий контракт filter builder'ов Remap 1.2.
 */
interface MoySkladFilterInterface extends Stringable
{
    /**
     * Возвращает строку filter query-параметра МойСклад.
     */
    public function __toString(): string;
}
