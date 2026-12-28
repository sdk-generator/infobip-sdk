<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LogKakaoChinguOutboundContentArray;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class LogResponseLogKakaoChinguOutboundContent extends DTO
{
    #[ResponseOnly]
    public CursorPageInfo $cursor;

    public LogKakaoChinguOutboundContentArray $results;
}
