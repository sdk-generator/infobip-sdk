<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\AppleMfbOutboundRichLinkContentType;
use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundRichLinkContent extends DTO
{
    public AppleMfbOutboundRichLinkContentType $type;

    #[Pattern('')]
    public string $imageUrl;

    #[Length(min: 0, max: 200)]
    public string $linkTitle;

    #[Pattern(''), Length(min: 1)]
    public string $linkUrl;

    #[Pattern('')]
    public string $videoUrl;
}
