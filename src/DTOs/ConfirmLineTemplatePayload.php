<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ConfirmLineTemplatePayload\Actions;
use \InfobipSDK\Enums\LineTemplatePayloadType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ConfirmLineTemplatePayload extends DTO
{
    #[Required]
    public LineTemplatePayloadType $type;

    #[Required, Length(min: 2, max: 2)]
    public Actions $actions;

    #[Required, Length(min: 0, max: 240)]
    public string $text;
}
