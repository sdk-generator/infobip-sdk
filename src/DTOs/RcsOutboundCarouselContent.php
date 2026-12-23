<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{RcsOutboundCarouselContentContents, RcsOutboundCarouselContentSuggestions};
use \InfobipSDK\Enums\{RcsOutboundMessageContentType, Width};
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class RcsOutboundCarouselContent extends DTO
{
    #[Required]
    public Width $cardWidth;

    #[Required, Items(min: 2, max: 10)]
    public RcsOutboundCarouselContentContents $contents;

    #[Items(min: 0, max: 11)]
    public RcsOutboundCarouselContentSuggestions $suggestions;

    #[Required]
    public RcsOutboundMessageContentType $type;
}
