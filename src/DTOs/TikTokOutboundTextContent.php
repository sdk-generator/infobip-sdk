<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\TikTokOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TikTokOutboundTextContent extends DTO
{
    #[Required]
    public TikTokOutboundContentType $type;

    public string $replyToMessageId;

    #[Required, Length(min: 0, max: 6000)]
    public string $text;
}
