<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\FacebookInboundContentType;
use \SDKRuntime\Models\DTO;

final class FacebookInboundImageContent extends DTO
{
    public FacebookInboundContentType $type;

    public string $stickerId;

    public string $url;
}
