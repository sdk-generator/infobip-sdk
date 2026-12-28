<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post;

use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Media extends DTO
{
    #[RequestOnly]
    public string $caption;

    #[RequestOnly]
    public string $url;
}
