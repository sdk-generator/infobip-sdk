<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\WhatsAppMessageContentType;
use \SDKRuntime\Models\DTO;

final class WhatsAppLocationMessageContent extends DTO
{
    public WhatsAppMessageContentType $type;

    public string $address;

    public float $latitude;

    public float $longitude;

    public string $name;
}
