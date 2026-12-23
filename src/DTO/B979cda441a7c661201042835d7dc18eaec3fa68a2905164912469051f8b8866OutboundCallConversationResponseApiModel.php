<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866OutboundCallConversationResponseApiModel extends DTO
{
    #[Required]
    public string $agentId;

    #[ResponseOnly]
    public string $conversationId;

    #[Required]
    public string $from;

    #[Required]
    public string $to;
}
