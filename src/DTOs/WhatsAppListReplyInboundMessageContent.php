<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\WhatsAppInboundMessageContentType;
use \SDKRuntime\Models\DTO;

final class WhatsAppListReplyInboundMessageContent extends DTO
{
    public WhatsAppInboundMessageContentType $type;

    public string $description;

    public string $id;

    public string $title;
}
