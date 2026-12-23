<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\StatusCode;
use \SDKRuntime\Models\DTO;

final class StatusCodeResponse extends DTO
{
    public string $message;

    public StatusCode $statusCode;
}
