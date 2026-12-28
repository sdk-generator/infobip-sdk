<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\WhatsAppInboundMessageContentType;
use \SDKRuntime\Models\DTO;

final class WhatsAppAudioInboundMessageContent extends DTO
{
    public WhatsAppInboundMessageContentType $type;

    public string $caption;

    public string $url;
}
