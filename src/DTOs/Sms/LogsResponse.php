<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Sms;

use \InfobipSDK\Collections\Sms\LogArray;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class LogsResponse extends DTO
{
    #[ResponseOnly]
    public LogArray $results;
}
