<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\LiveChatOutboundContentType;
use \SDKRuntime\Models\DTO;

final class LiveChatOutboundAiAgentResponseContent extends DTO
{
    public LiveChatOutboundContentType $type;

    public string $content;
}
