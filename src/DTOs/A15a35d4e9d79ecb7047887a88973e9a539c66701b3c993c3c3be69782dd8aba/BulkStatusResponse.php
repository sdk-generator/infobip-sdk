<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\A15a35d4e9d79ecb7047887a88973e9a539c66701b3c993c3c3be69782dd8aba;

/**
 * BulkStatusResponse
 *
 * Bulk status response object.
 */
final class BulkStatusResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'status',
    ];

    /**
     * Unique ID of the bulk.
     */
    public string $bulkId;
    public \InfobipSDK\Enums\BulkStatusEnum $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'bulkId' => is_string($value) ? $this->bulkId = $value : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = \InfobipSDK\Enums\BulkStatusEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
