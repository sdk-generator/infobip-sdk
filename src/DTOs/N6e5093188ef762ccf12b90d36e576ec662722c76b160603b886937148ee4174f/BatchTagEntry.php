<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N6e5093188ef762ccf12b90d36e576ec662722c76b160603b886937148ee4174f;

/**
 * BatchTagEntry
 */
final class BatchTagEntry extends \SDKGenerator\Runtime\DTO
{
    public \InfobipSDK\DTOs\N6e5093188ef762ccf12b90d36e576ec662722c76b160603b886937148ee4174f\BatchTagEntry\QueryDTO $query;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'query' => $value instanceof \stdClass ? $this->query = new \InfobipSDK\DTOs\N6e5093188ef762ccf12b90d36e576ec662722c76b160603b886937148ee4174f\BatchTagEntry\QueryDTO($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
