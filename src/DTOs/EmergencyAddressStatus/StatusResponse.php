<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\EmergencyAddressStatus;

use \InfobipSDK\Enums\Calls\StatusResponse\Status;
use \SDKRuntime\Models\DTO;

final class StatusResponse extends DTO
{
    public string $reason;

    public Status $status;
}
