<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ZaloOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ZaloOutboundTextContent extends DTO
{
    #[Required]
    public ZaloOutboundContentType $type;

    #[Required, Length(min: 0, max: 2000)]
    public string $text;
}
