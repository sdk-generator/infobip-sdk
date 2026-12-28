<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post;

use \InfobipSDK\Enums\EmailType;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Email extends DTO
{
    #[RequestOnly]
    public string $email;

    #[RequestOnly]
    public EmailType $type;
}
