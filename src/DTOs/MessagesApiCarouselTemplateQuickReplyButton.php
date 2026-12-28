<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiCarouselTemplateButtonType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiCarouselTemplateQuickReplyButton extends DTO
{
    #[Required]
    public MessagesApiCarouselTemplateButtonType $type;

    #[Required, Length(min: 1)]
    public string $postbackData;
}
