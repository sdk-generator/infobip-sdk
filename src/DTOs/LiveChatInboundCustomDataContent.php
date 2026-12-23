<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LiveChatInboundCustomDataContentCustomData;
use \InfobipSDK\Enums\LiveChatInboundContentType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class LiveChatInboundCustomDataContent extends DTO
{
    public LiveChatInboundContentType $type;

    #[Length(min: 0, max: 4096)]
    public string $agentMessage;

    public LiveChatInboundCustomDataContentCustomData $customData;

    #[Length(min: 0, max: 4096)]
    public string $userMessage;
}
