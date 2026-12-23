<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\QuickReplyMediaCarouselActionCards;
use \InfobipSDK\Enums\WhatsAppCarouselActionType;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class QuickReplyMediaCarouselAction extends DTO
{
    #[Required]
    public WhatsAppCarouselActionType $type;

    #[Items(min: 2, max: 10)]
    public QuickReplyMediaCarouselActionCards $cards;
}
