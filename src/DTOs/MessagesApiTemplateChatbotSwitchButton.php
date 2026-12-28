<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiTemplateButtonType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiTemplateChatbotSwitchButton extends DTO
{
    #[Required]
    public MessagesApiTemplateButtonType $type;

    #[Length(min: 0, max: 50)]
    public string $chatEvent;

    #[Length(min: 0, max: 50)]
    public string $chatExtra;

    #[Required, Length(min: 0, max: 28)]
    public string $text;
}
