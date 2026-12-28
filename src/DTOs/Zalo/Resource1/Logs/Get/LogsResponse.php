<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Zalo\Resource1\Logs\Get;

use \InfobipSDK\Collections\Zalo\Resource1\Logs\Get\LogArray;
use \SDKRuntime\Models\DTO;

final class LogsResponse extends DTO
{
    public LogArray $results;
}
