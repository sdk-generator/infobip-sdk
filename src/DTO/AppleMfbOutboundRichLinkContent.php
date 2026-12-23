<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\AppleMfbOutboundMessageContentType;
use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundRichLinkContent extends DTO
{
    public AppleMfbOutboundMessageContentType $type;

    #[Pattern('')]
    public string $imageUrl;

    #[Length(min: 0, max: 200)]
    public string $linkTitle;

    #[Pattern(''), Length(min: 1)]
    public string $linkUrl;

    #[Pattern('')]
    public string $videoUrl;
}
