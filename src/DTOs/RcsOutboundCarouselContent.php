<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Ott\Rcs\Resource1\Message\Post\CardContentArray;
use \InfobipSDK\Collections\RcsOutboundCarouselContent\Suggestions;
use \InfobipSDK\Enums\{RcsOutboundMessageContentType, Width};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class RcsOutboundCarouselContent extends DTO
{
    #[Required]
    public Width $cardWidth;

    #[Required, Length(min: 2, max: 10)]
    public CardContentArray $contents;

    #[Length(min: 0, max: 11)]
    public Suggestions $suggestions;

    #[Required]
    public RcsOutboundMessageContentType $type;
}
