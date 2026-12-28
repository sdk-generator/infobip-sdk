<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SmsLogSmsMessageContentArray;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class LogResponseSmsLogSmsMessageContent extends DTO
{
    #[ResponseOnly]
    public CursorPageInfo $cursor;

    public SmsLogSmsMessageContentArray $results;
}
