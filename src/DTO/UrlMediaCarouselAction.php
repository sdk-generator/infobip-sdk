<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\UrlMediaCarouselActionCards;
use \InfobipSDK\Enums\WhatsAppCarouselActionType;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class UrlMediaCarouselAction extends DTO
{
    #[Required]
    public WhatsAppCarouselActionType $type;

    #[Items(min: 2, max: 10)]
    public UrlMediaCarouselActionCards $cards;
}
