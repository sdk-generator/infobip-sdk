<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\WhatsAppOutboundEventContentType;
use \SDKRuntime\Models\DTO;

final class WhatsAppOutboundEventTypingIndicatorContent extends DTO
{
    public string $messageId;

    public WhatsAppOutboundEventContentType $type;
}
