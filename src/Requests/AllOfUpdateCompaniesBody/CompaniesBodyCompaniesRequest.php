<?php

declare(strict_types=1);

namespace InfobipSDK\Requests\AllOfUpdateCompaniesBody;

final class CompaniesBodyCompaniesRequest extends \SDKGenerator\Runtime\DTO
{
    public \InfobipSDK\Requests\AllOfUpdateCompaniesBody\CompaniesItem\CompaniesItemQueryRequest $query;
    public \InfobipSDK\Requests\AllOfUpdateCompaniesBody\CompaniesItem\CompaniesItemUpdateRequest $update;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'query' => $value instanceof \stdClass ? $this->query = new \InfobipSDK\Requests\AllOfUpdateCompaniesBody\CompaniesItem\CompaniesItemQueryRequest($value) : parent::assignMember($name, $value),
            'update' => $value instanceof \stdClass ? $this->update = new \InfobipSDK\Requests\AllOfUpdateCompaniesBody\CompaniesItem\CompaniesItemUpdateRequest($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
