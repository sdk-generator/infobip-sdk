<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post;

use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Identity extends DTO
{
    #[RequestOnly]
    public bool $acknowledged;

    #[RequestOnly]
    public string $createdAt;

    #[RequestOnly]
    public string $hash;
}
