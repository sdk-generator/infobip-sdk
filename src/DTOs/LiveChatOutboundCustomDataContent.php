<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LiveChatOutboundCustomDataContentCustomData;
use \InfobipSDK\Enums\LiveChatOutboundContentType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class LiveChatOutboundCustomDataContent extends DTO
{
    public LiveChatOutboundContentType $type;

    #[Length(min: 0, max: 4096)]
    public string $agentMessage;

    public LiveChatOutboundCustomDataContentCustomData $customData;

    #[Length(min: 0, max: 4096)]
    public string $userMessage;
}
