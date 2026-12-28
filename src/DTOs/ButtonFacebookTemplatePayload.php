<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ButtonFacebookTemplatePayload\Buttons;
use \InfobipSDK\Enums\FacebookTemplatePayloadType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ButtonFacebookTemplatePayload extends DTO
{
    public FacebookTemplatePayloadType $type;

    #[Required, Length(min: 1, max: 2147483647)]
    public Buttons $buttons;

    #[Required, Length(min: 1)]
    public string $text;
}
