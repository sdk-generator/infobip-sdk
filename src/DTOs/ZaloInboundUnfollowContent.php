<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ZaloInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ZaloInboundUnfollowContent extends DTO
{
    public ZaloInboundContentType $type;

    #[Required, Length(min: 1)]
    public string $source;
}
