<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\WhatsAppMessageContentType;
use \SDKRuntime\Models\DTO;

final class WhatsAppVideoMessageContent extends DTO
{
    public WhatsAppMessageContentType $type;

    public string $caption;

    public string $url;
}
