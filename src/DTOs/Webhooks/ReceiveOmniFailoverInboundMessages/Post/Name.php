<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post;

use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Name extends DTO
{
    #[RequestOnly]
    public string $firstName;

    #[RequestOnly]
    public string $formattedName;

    #[RequestOnly]
    public string $lastName;

    #[RequestOnly]
    public string $middleName;

    #[RequestOnly]
    public string $namePrefix;

    #[RequestOnly]
    public string $nameSuffix;
}
