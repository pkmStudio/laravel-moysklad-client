<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Employees\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `Employee` Remap 1.2.
 *
 * Хранит сотрудника: ФИО, контакты, логин, доступ, отдел, владельца, оклад,
 * кассиров, фотографию, доп. поля и metadata.
 */
final readonly class EmployeeDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $group
     * @param array<string, mixed> $owner
     * @param array<string, mixed> $salary
     * @param array<int, array<string, mixed>> $cashiers
     * @param array<string, mixed> $image
     * @param array<int, array<string, mixed>> $attributes
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public ?string $name = null,
        public ?string $externalCode = null,
        public ?bool $archived = null,
        public ?string $created = null,
        public ?string $updated = null,
        public ?string $description = null,
        public ?string $email = null,
        public ?string $phone = null,
        public ?string $firstName = null,
        public ?string $middleName = null,
        public ?string $lastName = null,
        public ?string $fullName = null,
        public ?string $shortFio = null,
        public ?bool $shared = null,
        public array $group = [],
        public array $owner = [],
        public ?string $inn = null,
        public ?string $position = null,
        public ?string $uid = null,
        public array $salary = [],
        public array $cashiers = [],
        public array $image = [],
        public array $attributes = [],
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            accountId: isset($data['accountId']) ? (string) $data['accountId'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            externalCode: isset($data['externalCode']) ? (string) $data['externalCode'] : null,
            archived: isset($data['archived']) ? (bool) $data['archived'] : null,
            created: isset($data['created']) ? (string) $data['created'] : null,
            updated: isset($data['updated']) ? (string) $data['updated'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            email: isset($data['email']) ? (string) $data['email'] : null,
            phone: isset($data['phone']) ? (string) $data['phone'] : null,
            firstName: isset($data['firstName']) ? (string) $data['firstName'] : null,
            middleName: isset($data['middleName']) ? (string) $data['middleName'] : null,
            lastName: isset($data['lastName']) ? (string) $data['lastName'] : null,
            fullName: isset($data['fullName']) ? (string) $data['fullName'] : null,
            shortFio: isset($data['shortFio']) ? (string) $data['shortFio'] : null,
            shared: isset($data['shared']) ? (bool) $data['shared'] : null,
            group: self::arrayValue($data, 'group'),
            owner: self::arrayValue($data, 'owner'),
            inn: isset($data['inn']) ? (string) $data['inn'] : null,
            position: isset($data['position']) ? (string) $data['position'] : null,
            uid: isset($data['uid']) ? (string) $data['uid'] : null,
            salary: self::arrayValue($data, 'salary'),
            cashiers: self::arrayValue($data, 'cashiers'),
            image: self::arrayValue($data, 'image'),
            attributes: self::arrayValue($data, 'attributes'),
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'name',
                'externalCode',
                'archived',
                'created',
                'updated',
                'description',
                'email',
                'phone',
                'firstName',
                'middleName',
                'lastName',
                'fullName',
                'shortFio',
                'shared',
                'group',
                'owner',
                'inn',
                'position',
                'uid',
                'salary',
                'cashiers',
                'image',
                'attributes',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'id' => $this->id,
            'accountId' => $this->accountId,
            'name' => $this->name,
            'externalCode' => $this->externalCode,
            'archived' => $this->archived,
            'created' => $this->created,
            'updated' => $this->updated,
            'description' => $this->description,
            'email' => $this->email,
            'phone' => $this->phone,
            'firstName' => $this->firstName,
            'middleName' => $this->middleName,
            'lastName' => $this->lastName,
            'fullName' => $this->fullName,
            'shortFio' => $this->shortFio,
            'shared' => $this->shared,
            'group' => $this->group,
            'owner' => $this->owner,
            'inn' => $this->inn,
            'position' => $this->position,
            'uid' => $this->uid,
            'salary' => $this->salary,
            'cashiers' => $this->cashiers,
            'image' => $this->image,
            'attributes' => $this->attributes,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }

    /**
     * @return array<mixed>
     */
    private static function arrayValue(array $data, string $key): array
    {
        return isset($data[$key]) && is_array($data[$key]) ? $data[$key] : [];
    }
}
