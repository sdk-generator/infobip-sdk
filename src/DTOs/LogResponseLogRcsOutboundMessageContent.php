<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LogResponseLogRcsOutboundMessageContentResults;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class LogResponseLogRcsOutboundMessageContent extends DTO
{
    #[ResponseOnly]
    public CursorPageInfo $cursor;

    public LogResponseLogRcsOutboundMessageContentResults $results;
}
