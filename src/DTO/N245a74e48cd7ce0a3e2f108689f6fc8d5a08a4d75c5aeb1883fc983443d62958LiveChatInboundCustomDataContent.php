<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N245a74e48cd7ce0a3e2f108689f6fc8d5a08a4d75c5aeb1883fc983443d62958LiveChatInboundCustomDataContentCustomData;
use \InfobipSDK\Enums\N245a74e48cd7ce0a3e2f108689f6fc8d5a08a4d75c5aeb1883fc983443d62958LiveChatInboundContentType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N245a74e48cd7ce0a3e2f108689f6fc8d5a08a4d75c5aeb1883fc983443d62958LiveChatInboundCustomDataContent extends DTO
{
    public N245a74e48cd7ce0a3e2f108689f6fc8d5a08a4d75c5aeb1883fc983443d62958LiveChatInboundContentType $type;

    #[Length(min: 0, max: 4096)]
    public string $agentMessage;

    public N245a74e48cd7ce0a3e2f108689f6fc8d5a08a4d75c5aeb1883fc983443d62958LiveChatInboundCustomDataContentCustomData $customData;

    #[Length(min: 0, max: 4096)]
    public string $userMessage;
}
