<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post;

use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Context extends DTO
{
    #[RequestOnly]
    public string $from;

    #[RequestOnly]
    public string $id;

    public ReferredProduct $referredProduct;
}
