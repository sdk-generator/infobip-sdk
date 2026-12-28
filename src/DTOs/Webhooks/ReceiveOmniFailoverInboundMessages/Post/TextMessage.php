<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post;

use \InfobipSDK\Enums\Webhooks\ReceiveOmniFailoverInboundMessages\Post\MoMessage\Type;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class TextMessage extends DTO
{
    public Type $type;

    #[RequestOnly]
    public string $pairedMessageId;

    #[RequestOnly]
    public string $text;

    #[RequestOnly]
    public string $trackingData;
}
