<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class OutboundCallConversationResponseApiModel extends DTO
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
