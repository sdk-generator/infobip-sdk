<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post\Price;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class MoReportBase extends DTO
{
    #[RequestOnly]
    public string $callbackData;

    #[RequestOnly]
    public string $from;

    #[RequestOnly]
    public string $messageId;

    #[RequestOnly]
    public string $pairedMessageId;

    #[RequestOnly]
    public Price $price;

    #[RequestOnly]
    public string $receivedAt;

    #[RequestOnly]
    public string $to;
}
