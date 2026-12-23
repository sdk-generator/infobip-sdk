<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class InboundMessageBase extends DTO
{
    #[RequestOnly]
    public string $from;

    #[RequestOnly]
    public string $messageId;

    #[RequestOnly]
    public Price4 $price;

    #[RequestOnly]
    public string $receivedAt;

    #[RequestOnly]
    public string $to;
}
