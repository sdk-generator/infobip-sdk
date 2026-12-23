<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\StatusCode;
use \SDKRuntime\Models\DTO;

final class StatusResponse2 extends DTO
{
    public StatusCode $Status;

    public string $message;
}
