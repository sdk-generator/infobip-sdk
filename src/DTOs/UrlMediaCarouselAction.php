<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\UrlMediaCarouselActionCards;
use \InfobipSDK\Enums\MediaCarouselActionType;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class UrlMediaCarouselAction extends DTO
{
    #[Required]
    public MediaCarouselActionType $type;

    #[Items(min: 2, max: 10)]
    public UrlMediaCarouselActionCards $cards;
}
