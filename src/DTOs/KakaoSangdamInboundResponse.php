<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\InboundMessageKakaoSangdamInboundContentArray;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class KakaoSangdamInboundResponse extends DTO
{
    #[Format('int32')]
    public int $messageCount;

    #[Format('int32')]
    public int $pendingMessageCount;

    public InboundMessageKakaoSangdamInboundContentArray $results;
}
