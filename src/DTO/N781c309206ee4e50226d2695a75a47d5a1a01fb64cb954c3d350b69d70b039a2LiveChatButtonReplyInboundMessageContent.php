<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N245a74e48cd7ce0a3e2f108689f6fc8d5a08a4d75c5aeb1883fc983443d62958LiveChatButtonResponsePayloadType,
    N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2LiveChatInboundMessageContentType
};
use \SDKRuntime\Models\DTO;

final class N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2LiveChatButtonReplyInboundMessageContent extends DTO
{
    public N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2LiveChatInboundMessageContentType $type;

    public N245a74e48cd7ce0a3e2f108689f6fc8d5a08a4d75c5aeb1883fc983443d62958LiveChatButtonResponsePayloadType $buttonPayloadType;

    public string $payload;

    public string $text;
}
