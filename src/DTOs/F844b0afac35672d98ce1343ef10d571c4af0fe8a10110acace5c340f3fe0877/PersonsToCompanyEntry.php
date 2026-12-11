<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\F844b0afac35672d98ce1343ef10d571c4af0fe8a10110acace5c340f3fe0877;

/**
 * PersonsToCompanyEntry
 */
final class PersonsToCompanyEntry extends \SDKGenerator\Runtime\DTO
{
    public \InfobipSDK\DTOs\F844b0afac35672d98ce1343ef10d571c4af0fe8a10110acace5c340f3fe0877\PersonsToCompanyEntry\QueryDTO $query;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'query' => $value instanceof \stdClass ? $this->query = new \InfobipSDK\DTOs\F844b0afac35672d98ce1343ef10d571c4af0fe8a10110acace5c340f3fe0877\PersonsToCompanyEntry\QueryDTO($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
