<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LogTikTokOutboundMessageContentArray;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class LogResponseLogTikTokOutboundMessageContent extends DTO
{
    #[ResponseOnly]
    public CursorPageInfo $cursor;

    public LogTikTokOutboundMessageContentArray $results;
}
