<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\BulkStatus;
use \SDKRuntime\Models\DTO;

final class PublicCnamStorageStatus extends DTO
{
    public string $reason;

    public BulkStatus $status;
}
