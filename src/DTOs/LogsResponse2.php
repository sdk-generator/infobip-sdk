<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LogsResponse2Results;
use \SDKRuntime\Models\DTO;

final class LogsResponse2 extends DTO
{
    public LogsResponse2Results $results;
}
