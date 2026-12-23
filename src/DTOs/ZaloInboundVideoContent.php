<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ZaloInboundContentType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class ZaloInboundVideoContent extends DTO
{
    public ZaloInboundContentType $type;

    public string $description;

    public string $thumbnail;

    #[Length(min: 1)]
    public string $url;
}
