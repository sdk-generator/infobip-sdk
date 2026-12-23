<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\WhatsAppMessageContentType;
use \SDKRuntime\Models\DTO;

final class WhatsAppImageMessageContent extends DTO
{
    public WhatsAppMessageContentType $type;

    public string $caption;

    public string $url;
}
