<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ViberOutboundCarouselContentCards;
use \InfobipSDK\Enums\ViberOutboundContentType;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class ViberOutboundCarouselContent extends DTO
{
    #[Required]
    public ViberOutboundContentType $type;

    #[Items(min: 2, max: 10)]
    public ViberOutboundCarouselContentCards $cards;

    #[Length(min: 0, max: 1000)]
    public string $text;
}
