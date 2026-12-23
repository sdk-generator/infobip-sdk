<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Status3;
use \SDKRuntime\Models\DTO;

final class StatusResponse2 extends DTO
{
    public Status3 $Status;

    public string $message;
}
