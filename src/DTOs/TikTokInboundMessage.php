<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\InboundMessageTikTokInboundContentArray;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class TikTokInboundMessage extends DTO
{
    #[Format('int32')]
    public int $messageCount;

    #[Format('int32')]
    public int $pendingMessageCount;

    public InboundMessageTikTokInboundContentArray $results;
}
