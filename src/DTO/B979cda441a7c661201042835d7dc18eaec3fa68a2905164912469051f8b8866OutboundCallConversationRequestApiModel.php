<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866VoiceClientType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866OutboundCallConversationRequestApiModel extends DTO
{
    #[Required]
    public string $agentId;

    #[Required]
    public string $from;

    #[Required]
    public string $to;

    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866VoiceClientType $voiceClientType;
}
