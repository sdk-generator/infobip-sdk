<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiTemplateCarouselCardArray;
use \InfobipSDK\Enums\MessagesApiTemplateBodyType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiTemplateCarouselBody extends DTO
{
    #[Required]
    public MessagesApiTemplateBodyType $type;

    #[Required, Length(min: 1)]
    public MessagesApiTemplateCarouselCardArray $cards;
}
