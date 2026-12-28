<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FacebookInboundUnknownContent\Raw;
use \InfobipSDK\Enums\FacebookInboundContentType;
use \SDKRuntime\Models\DTO;

final class FacebookInboundUnknownContent extends DTO
{
    public FacebookInboundContentType $type;

    public Raw $raw;
}
