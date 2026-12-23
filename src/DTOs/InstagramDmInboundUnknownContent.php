<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\InstagramDmInboundUnknownContentRaw;
use \InfobipSDK\Enums\InstagramDmInboundContentType;
use \SDKRuntime\Models\DTO;

final class InstagramDmInboundUnknownContent extends DTO
{
    public InstagramDmInboundContentType $type;

    public InstagramDmInboundUnknownContentRaw $raw;
}
