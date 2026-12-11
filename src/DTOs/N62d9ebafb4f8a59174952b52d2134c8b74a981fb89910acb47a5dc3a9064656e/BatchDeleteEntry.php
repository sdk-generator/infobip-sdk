<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N62d9ebafb4f8a59174952b52d2134c8b74a981fb89910acb47a5dc3a9064656e;

/**
 * BatchDeleteEntry
 */
final class BatchDeleteEntry extends \SDKGenerator\Runtime\DTO
{
    public \InfobipSDK\DTOs\N62d9ebafb4f8a59174952b52d2134c8b74a981fb89910acb47a5dc3a9064656e\BatchDeleteEntry\QueryDTO $query;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'query' => $value instanceof \stdClass ? $this->query = new \InfobipSDK\DTOs\N62d9ebafb4f8a59174952b52d2134c8b74a981fb89910acb47a5dc3a9064656e\BatchDeleteEntry\QueryDTO($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
