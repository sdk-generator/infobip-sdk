<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ZaloInboundContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ZaloInboundLocationContent extends DTO
{
    public ZaloInboundContentType $type;

    #[Required]
    public float $latitude;

    #[Required]
    public float $longitude;
}
