<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ZaloInboundContentType;
use \SDKRuntime\Models\DTO;

final class ZaloInboundLocationContent extends DTO
{
    public ZaloInboundContentType $type;

    public float $latitude;

    public float $longitude;
}
