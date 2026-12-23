<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ZaloInboundUnknownContentRaw;
use \InfobipSDK\Enums\ZaloInboundContentType;
use \SDKRuntime\Models\DTO;

final class ZaloInboundUnknownContent extends DTO
{
    public ZaloInboundContentType $type;

    public ZaloInboundUnknownContentRaw $raw;
}
