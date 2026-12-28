<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Calls\StatusResponse\Status;
use \SDKRuntime\Models\DTO;

final class BulkStatus extends DTO
{
    public string $bulkId;

    public string $startTime;

    public Status $status;
}
