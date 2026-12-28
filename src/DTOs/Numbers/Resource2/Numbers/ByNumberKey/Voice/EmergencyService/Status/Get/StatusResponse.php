<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Numbers\Resource2\Numbers\ByNumberKey\Voice\EmergencyService\Status\Get;

use \InfobipSDK\Enums\Calls\Resource1\Bulks\ByBulkId\Get\Status;
use \SDKRuntime\Models\DTO;

final class StatusResponse extends DTO
{
    public string $reason;

    public Status $status;
}
