<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ConfirmLineTemplatePayloadActions;
use \InfobipSDK\Enums\LineTemplatePayloadType;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class ConfirmLineTemplatePayload extends DTO
{
    #[Required]
    public LineTemplatePayloadType $type;

    #[Items(min: 2, max: 2)]
    public ConfirmLineTemplatePayloadActions $actions;

    #[Length(min: 0, max: 240)]
    public string $text;
}
