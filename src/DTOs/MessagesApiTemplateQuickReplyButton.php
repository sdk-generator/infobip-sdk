<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiTemplateButtonType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiTemplateQuickReplyButton extends DTO
{
    #[Required]
    public MessagesApiTemplateButtonType $type;

    #[Required, Length(min: 1)]
    public string $postbackData;
}
