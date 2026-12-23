<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{LiveChatButtonResponsePayloadType, LiveChatInboundMessageContentType};
use \SDKRuntime\Models\DTO;

final class LiveChatButtonReplyInboundMessageContent extends DTO
{
    public LiveChatInboundMessageContentType $type;

    public LiveChatButtonResponsePayloadType $buttonPayloadType;

    public string $payload;

    public string $text;
}
