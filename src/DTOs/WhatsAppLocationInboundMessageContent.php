<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\WhatsAppInboundMessageContentType;
use \SDKRuntime\Models\DTO;

final class WhatsAppLocationInboundMessageContent extends DTO
{
    public WhatsAppInboundMessageContentType $type;

    public string $address;

    public float $latitude;

    public float $longitude;

    public string $name;

    public string $url;
}
