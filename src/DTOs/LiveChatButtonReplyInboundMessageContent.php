<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{ButtonPayloadType, LiveChatInboundMessageContentType};
use \SDKRuntime\Models\DTO;

final class LiveChatButtonReplyInboundMessageContent extends DTO
{
    public LiveChatInboundMessageContentType $type;

    public ButtonPayloadType $buttonPayloadType;

    public string $payload;

    public string $text;
}
