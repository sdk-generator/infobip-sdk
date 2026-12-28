<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post;

use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class ContactName extends DTO
{
    #[RequestOnly]
    public string $name;

    #[RequestOnly]
    public string $parentUserId;

    #[RequestOnly]
    public string $phoneNumber;

    #[RequestOnly]
    public string $userId;

    #[RequestOnly]
    public string $username;
}
