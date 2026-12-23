<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LiveChatOutboundContentType;
use \SDKRuntime\Models\DTO;

final class LiveChatOutboundAiAgentResponseContent extends DTO
{
    public LiveChatOutboundContentType $type;

    public string $content;
}
