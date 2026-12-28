<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LogFacebookOutboundContentArray;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class LogResponseLogFacebookOutboundContent extends DTO
{
    #[ResponseOnly]
    public CursorPageInfo $cursor;

    public LogFacebookOutboundContentArray $results;
}
