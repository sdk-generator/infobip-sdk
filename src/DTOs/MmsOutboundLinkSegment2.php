<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MmsOutboundSegmentType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class MmsOutboundLinkSegment2 extends DTO
{
    #[Required]
    public MmsOutboundSegmentType $type;

    #[Length(min: 0, max: 255)]
    public string $contentId;

    public string $contentType;

    #[Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1)]
    public string $contentUrl;
}
