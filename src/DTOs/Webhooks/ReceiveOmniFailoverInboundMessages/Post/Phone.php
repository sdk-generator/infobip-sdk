<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post;

use \InfobipSDK\Enums\PhoneType;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Phone extends DTO
{
    #[RequestOnly]
    public string $phone;

    #[RequestOnly]
    public PhoneType $type;

    #[RequestOnly]
    public string $waId;
}
