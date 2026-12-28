<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Calls\Resource1\Bulks\ByBulkId\Get\Status;
use \SDKRuntime\Models\DTO;

final class PublicCnamDeliveryStatus extends DTO
{
    public string $reason;

    public Status $status;
}
