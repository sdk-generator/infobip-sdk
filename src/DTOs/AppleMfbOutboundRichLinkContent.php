<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\AppleMfbOutboundAppClipContentType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundRichLinkContent extends DTO
{
    #[Required]
    public AppleMfbOutboundAppClipContentType $type;

    #[Pattern('')]
    public string $imageUrl;

    #[Length(min: 0, max: 200)]
    public string $linkTitle;

    #[Required, Pattern(''), Length(min: 1)]
    public string $linkUrl;

    #[Pattern('')]
    public string $videoUrl;
}
