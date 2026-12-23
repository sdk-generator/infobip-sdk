<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Status;
use \SDKRuntime\Models\DTO;

final class BulkStatus extends DTO
{
    public string $bulkId;

    public string $startTime;

    public Status $status;
}
