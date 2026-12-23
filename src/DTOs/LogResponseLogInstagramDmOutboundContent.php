<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LogResponseLogInstagramDmOutboundContentResults;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class LogResponseLogInstagramDmOutboundContent extends DTO
{
    #[ResponseOnly]
    public CursorPageInfo $cursor;

    public LogResponseLogInstagramDmOutboundContentResults $results;
}
