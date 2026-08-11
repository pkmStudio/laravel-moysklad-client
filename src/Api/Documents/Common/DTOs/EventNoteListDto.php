<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Common\DTOs;

/**
 * DTO списка `EventNoteList` Remap 1.2.
 *
 * Хранит постраничный список комментариев документа в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<EventNoteDto> $rows
 */
final readonly class EventNoteListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = EventNoteDto::class;
}
