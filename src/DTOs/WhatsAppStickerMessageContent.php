<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\WhatsAppMessageContentType;
use \SDKRuntime\Models\DTO;

final class WhatsAppStickerMessageContent extends DTO
{
    public WhatsAppMessageContentType $type;

    public string $url;
}
