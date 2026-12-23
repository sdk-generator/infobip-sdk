<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\WhatsAppInboundMessageContentType;
use \SDKRuntime\Models\DTO;

final class WhatsAppButtonReplyInboundMessageContent extends DTO
{
    public WhatsAppInboundMessageContentType $type;

    public string $id;

    public string $title;
}
