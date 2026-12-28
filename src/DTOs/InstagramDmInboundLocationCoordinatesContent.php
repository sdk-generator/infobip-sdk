<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\InstagramDmInboundContentType;
use \SDKRuntime\Models\DTO;

final class InstagramDmInboundLocationCoordinatesContent extends DTO
{
    public InstagramDmInboundContentType $type;

    public float $latitude;

    public float $longitude;
}
