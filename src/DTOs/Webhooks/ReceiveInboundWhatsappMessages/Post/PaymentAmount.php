<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveInboundWhatsappMessages\Post;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class PaymentAmount extends DTO
{
    #[Required, Format('int32'), Range(min: 1)]
    public int $offset;

    #[Required, Format('int32'), Range(min: 1)]
    public int $value;
}
