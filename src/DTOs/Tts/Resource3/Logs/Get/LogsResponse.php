<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Tts\Resource3\Logs\Get;

use \InfobipSDK\Collections\LogsReportArray;
use \SDKRuntime\Models\DTO;

final class LogsResponse extends DTO
{
    public LogsReportArray $results;
}
