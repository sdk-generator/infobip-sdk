<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FacebookInboundUnknownContentRaw;
use \InfobipSDK\Enums\FacebookInboundContentType;
use \SDKRuntime\Models\DTO;

final class FacebookInboundUnknownContent extends DTO
{
    public FacebookInboundContentType $type;

    public FacebookInboundUnknownContentRaw $raw;
}
