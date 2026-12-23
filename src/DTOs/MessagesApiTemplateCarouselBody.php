<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiTemplateCarouselBodyCards;
use \InfobipSDK\Enums\MessagesApiTemplateBodyType;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiTemplateCarouselBody extends DTO
{
    #[Required]
    public MessagesApiTemplateBodyType $type;

    #[Items(min: 1)]
    public MessagesApiTemplateCarouselBodyCards $cards;
}
