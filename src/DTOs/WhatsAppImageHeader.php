<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\WhatsAppHeaderType;
use \SDKRuntime\Models\DTO;

final class WhatsAppImageHeader extends DTO
{
    public WhatsAppHeaderType $type;

    public string $url;
}
