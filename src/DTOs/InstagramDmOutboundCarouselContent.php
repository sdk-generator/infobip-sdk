<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\InstagramDmOutboundCarouselContentElements;
use \InfobipSDK\Enums\InstagramDmOutboundContentType;
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class InstagramDmOutboundCarouselContent extends DTO
{
    public InstagramDmOutboundContentType $type;

    #[Items(min: 1, max: 10)]
    public InstagramDmOutboundCarouselContentElements $elements;
}
