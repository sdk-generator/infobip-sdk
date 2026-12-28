<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post;

use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Organization extends DTO
{
    #[RequestOnly]
    public string $company;

    #[RequestOnly]
    public string $department;

    #[RequestOnly]
    public string $title;
}
