<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MmsUnificationLogMmsOutboundContentArray;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class LogResponseMmsUnificationLogMmsOutboundContent extends DTO
{
    #[ResponseOnly]
    public CursorPageInfo $cursor;

    public MmsUnificationLogMmsOutboundContentArray $results;
}
