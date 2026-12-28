<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{ZaloOutboundContentType, ZaloReactIcon};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ZaloOutboundReactionContent extends DTO
{
    #[Required]
    public ZaloOutboundContentType $type;

    #[Required]
    public ZaloReactIcon $reactIcon;

    #[Required, Length(min: 0, max: 50)]
    public string $reactMessageId;
}
