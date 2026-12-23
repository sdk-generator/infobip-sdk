<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ButtonFacebookTemplatePayloadButtons;
use \InfobipSDK\Enums\FacebookTemplatePayloadType;
use \SDKRuntime\Attributes\{Items, Length};
use \SDKRuntime\Models\DTO;

final class ButtonFacebookTemplatePayload extends DTO
{
    public FacebookTemplatePayloadType $type;

    #[Items(min: 1, max: 2147483647)]
    public ButtonFacebookTemplatePayloadButtons $buttons;

    #[Length(min: 1)]
    public string $text;
}
