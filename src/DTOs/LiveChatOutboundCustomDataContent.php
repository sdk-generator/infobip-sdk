<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LiveChatOutboundCustomDataContent\CustomData;
use \InfobipSDK\Enums\LiveChatOutboundContentType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class LiveChatOutboundCustomDataContent extends DTO
{
    public LiveChatOutboundContentType $type;

    #[Length(min: 0, max: 4096)]
    public string $agentMessage;

    public CustomData $customData;

    #[Length(min: 0, max: 4096)]
    public string $userMessage;
}
