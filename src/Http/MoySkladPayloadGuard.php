<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Http;

use JsonException;
use PkmStudio\MoySkladClient\Exceptions\MoySkladException;

/**
 * Проверяет ограничения МойСклад на размер тела и размер JSON-массивов до отправки запроса.
 */
class MoySkladPayloadGuard
{
    /**
     * @param  array<string, mixed>  $payload
     */
    public function guard(array $payload): void
    {
        if ($payload === []) {
            return;
        }

        $this->guardArrayItems($payload);
        $this->guardJsonBytes($payload);
    }

    /**
     * @param  array<mixed>  $payload
     */
    private function guardArrayItems(array $payload): void
    {
        $maxItems = (int) config('moysklad-client.payload.max_array_items', 1000);

        $this->assertListSizes($payload, $maxItems);
    }

    /**
     * @param  array<mixed>  $value
     */
    private function assertListSizes(array $value, int $maxItems): void
    {
        if (array_is_list($value) && count($value) > $maxItems) {
            throw new MoySkladException(
                "МойСклад: payload содержит массив из ".count($value)." элементов, максимум {$maxItems}."
            );
        }

        foreach ($value as $item) {
            if (is_array($item)) {
                $this->assertListSizes($item, $maxItems);
            }
        }
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function guardJsonBytes(array $payload): void
    {
        $maxBytes = (int) config('moysklad-client.payload.max_bytes', 20 * 1024 * 1024);

        try {
            $json = json_encode($payload, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
        } catch (JsonException $e) {
            throw new MoySkladException('МойСклад: payload не удалось сериализовать в JSON.', previous: $e);
        }

        $bytes = strlen($json);
        if ($bytes > $maxBytes) {
            throw new MoySkladException(
                "МойСклад: payload занимает {$bytes} байт, максимум {$maxBytes}."
            );
        }
    }
}
