<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\QuickReplyMediaCarouselActionCards;
use \InfobipSDK\Enums\MediaCarouselActionType;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class QuickReplyMediaCarouselAction extends DTO
{
    #[Required]
    public MediaCarouselActionType $type;

    #[Items(min: 2, max: 10)]
    public QuickReplyMediaCarouselActionCards $cards;
}
