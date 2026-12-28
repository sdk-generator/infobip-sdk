<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\WhatsAppMessageContentType;
use \SDKRuntime\Models\DTO;

final class WhatsAppUrlButtonMessageContent extends DTO
{
    public WhatsAppMessageContentType $type;

    public string $body;

    public string $displayText;

    public string $footer;

    public string $header;

    public string $url;
}
