<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ConfirmLineTemplatePayloadActions;
use \InfobipSDK\Enums\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineTemplatePayloadType;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ConfirmLineTemplatePayload extends DTO
{
    #[Required]
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineTemplatePayloadType $type;

    #[Items(min: 2, max: 2)]
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ConfirmLineTemplatePayloadActions $actions;

    #[Length(min: 0, max: 240)]
    public string $text;
}
