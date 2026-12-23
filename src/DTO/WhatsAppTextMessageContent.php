<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\WhatsAppMessageContentType;
use \SDKRuntime\Models\DTO;

final class WhatsAppTextMessageContent extends DTO
{
    public WhatsAppMessageContentType $type;

    public bool $showPreview;

    public string $text;
}
