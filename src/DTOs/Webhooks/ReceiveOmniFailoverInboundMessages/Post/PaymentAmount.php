<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class PaymentAmount extends DTO
{
    #[Required, Range(min: 1)]
    public int $offset;

    #[Required, Range(min: 1)]
    public int $value;
}
