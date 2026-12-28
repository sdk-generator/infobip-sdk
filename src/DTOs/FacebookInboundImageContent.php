<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\FacebookInboundContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FacebookInboundImageContent extends DTO
{
    public FacebookInboundContentType $type;

    #[Required]
    public string $stickerId;

    public string $url;
}
