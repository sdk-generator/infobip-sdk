<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\TikTokOutboundEventContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TikTokOutboundEventTypingIndicatorContent extends DTO
{
    #[Required]
    public TikTokOutboundEventContentType $type;
}
