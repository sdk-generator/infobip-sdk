<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiTemplateCarouselCardHeaderType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiTemplateCarouselCardImageHeader extends DTO
{
    #[Required]
    public MessagesApiTemplateCarouselCardHeaderType $type;

    #[Required, Pattern(''), Length(min: 1)]
    public string $url;
}
