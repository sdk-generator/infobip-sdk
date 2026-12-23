<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\WhatsAppHeaderType;
use \SDKRuntime\Models\DTO;

final class WhatsAppImageHeader extends DTO
{
    public WhatsAppHeaderType $type;

    public string $url;
}
