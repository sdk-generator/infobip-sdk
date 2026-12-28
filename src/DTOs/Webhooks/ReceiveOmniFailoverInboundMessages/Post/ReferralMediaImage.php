<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post;

use \InfobipSDK\Enums\Webhooks\ReceiveOmniFailoverInboundMessages\Post\MediaType;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class ReferralMediaImage extends DTO
{
    public MediaType $type;

    #[RequestOnly]
    public string $url;
}
