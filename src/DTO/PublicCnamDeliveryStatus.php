<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\BulkStatus;
use \SDKRuntime\Models\DTO;

final class PublicCnamDeliveryStatus extends DTO
{
    public string $reason;

    public BulkStatus $status;
}
