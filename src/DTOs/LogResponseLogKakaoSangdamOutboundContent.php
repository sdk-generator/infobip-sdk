<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LogResponseLogKakaoSangdamOutboundContentResults;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class LogResponseLogKakaoSangdamOutboundContent extends DTO
{
    #[ResponseOnly]
    public CursorPageInfo $cursor;

    public LogResponseLogKakaoSangdamOutboundContentResults $results;
}
