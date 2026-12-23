<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LogResponseMmsUnificationLogMmsOutboundContentResults;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class LogResponseMmsUnificationLogMmsOutboundContent extends DTO
{
    #[ResponseOnly]
    public CursorPageInfo $cursor;

    public LogResponseMmsUnificationLogMmsOutboundContentResults $results;
}
