<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\AppleMfbInboundEventContentType;
use \SDKRuntime\Models\DTO;

final class WhatsAppOutboundEventTypingIndicatorContent extends DTO
{
    public string $messageId;

    public AppleMfbInboundEventContentType $type;
}
