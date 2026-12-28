<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Ccaas\Voice;

use \InfobipSDK\Enums\Ccaas\StatusResponse\Status;
use \SDKRuntime\Models\DTO;

final class StatusResponse extends DTO
{
    public Status $Status;

    public string $message;
}
