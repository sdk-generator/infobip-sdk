<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\LiveChatInboundMessageContentType;
use \SDKRuntime\Models\DTO;

final class LiveChatDocumentInboundMessageContent extends DTO
{
    public LiveChatInboundMessageContentType $type;

    public string $caption;

    public string $url;
}
