<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LogsResponse3Results;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class LogsResponse3 extends DTO
{
    #[ResponseOnly]
    public LogsResponse3Results $results;
}
