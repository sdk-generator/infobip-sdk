<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Sms\Resource1\Logs\Get;

use \InfobipSDK\Collections\Sms\Resource1\Logs\Get\LogArray;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class LogsResponse extends DTO
{
    #[ResponseOnly]
    public LogArray $results;
}
