<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\TikTokOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TikTokOutboundSharePostContent extends DTO
{
    #[Required]
    public TikTokOutboundContentType $type;

    #[Required, Length(min: 1)]
    public string $postId;
}
