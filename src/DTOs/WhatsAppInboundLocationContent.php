<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\WhatsAppInboundContentType;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class WhatsAppInboundLocationContent extends DTO
{
    #[Required]
    public WhatsAppInboundContentType $type;

    public string $address;

    public Context4 $context;

    #[Range(min: -90, max: 90)]
    public float $latitude;

    #[Range(min: -180, max: 180)]
    public float $longitude;

    public string $name;

    public Referral2 $referral;

    public string $url;
}
