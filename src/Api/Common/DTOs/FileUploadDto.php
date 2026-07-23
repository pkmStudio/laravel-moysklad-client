<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Common\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO payload'а загрузки файла Remap 1.2.
 *
 * Хранит имя файла и base64-содержимое, которое отправляется в файловые методы
 * сущностей.
 */
final readonly class FileUploadDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public string $filename,
        public string $content,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            filename: (string) ($data['filename'] ?? ''),
            content: (string) ($data['content'] ?? ''),
            additionalProperties: array_diff_key($data, array_flip(['filename', 'content'])),
        );
    }

    public function toArray(): array
    {
        return array_merge($this->additionalProperties, [
            'filename' => $this->filename,
            'content' => $this->content,
        ]);
    }
}
