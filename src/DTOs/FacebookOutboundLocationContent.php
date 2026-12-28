<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\FacebookOutboundContentType;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class FacebookOutboundLocationContent extends DTO
{
    #[Required]
    public FacebookOutboundContentType $type;

    public string $address;

    #[Required, Range(min: -90, max: 90)]
    public float $latitude;

    #[Required, Range(min: -180, max: 180)]
    public float $longitude;

    public string $name;
}
