<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Rcs\Resource2\Messages\Post;

use \InfobipSDK\Enums\MmsOutboundSegmentType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class MmsOutboundLinkSegment extends DTO
{
    #[Required]
    public MmsOutboundSegmentType $type;

    public string $contentId;

    public string $contentType;

    #[Required, Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1)]
    public string $contentUrl;
}
