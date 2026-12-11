<?php

declare(strict_types=1);

namespace InfobipSDK\Requests\AllOfBatchPeopleUpdateBody;

final class UpdateBodyPeopleRequest extends \SDKGenerator\Runtime\DTO
{
    public \InfobipSDK\Requests\AllOfBatchPeopleUpdateBody\PeopleItem\PeopleItemQueryRequest $query;
    public \InfobipSDK\Requests\AllOfBatchPeopleUpdateBody\PeopleItem\PeopleItemUpdateRequest $update;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'query' => $value instanceof \stdClass ? $this->query = new \InfobipSDK\Requests\AllOfBatchPeopleUpdateBody\PeopleItem\PeopleItemQueryRequest($value) : parent::assignMember($name, $value),
            'update' => $value instanceof \stdClass ? $this->update = new \InfobipSDK\Requests\AllOfBatchPeopleUpdateBody\PeopleItem\PeopleItemUpdateRequest($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
