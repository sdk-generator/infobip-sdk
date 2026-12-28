<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\VoiceClientType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OutboundCallConversationRequestApiModel extends DTO
{
    #[Required]
    public string $agentId;

    #[Required]
    public string $from;

    #[Required]
    public string $to;

    public VoiceClientType $voiceClientType;
}
