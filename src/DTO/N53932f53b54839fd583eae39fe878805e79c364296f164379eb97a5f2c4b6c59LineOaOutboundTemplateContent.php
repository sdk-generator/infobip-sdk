<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundContentType;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundTemplateContent extends DTO
{
    #[Required]
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundContentType $type;

    #[Length(min: 0, max: 400)]
    public string $altText;

    #[Discriminator('type', ['BUTTONS' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ButtonsLineTemplatePayload::class, 'CAROUSEL' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CarouselLineTemplatePayload::class, 'CONFIRM' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ConfirmLineTemplatePayload::class, 'IMAGE_CAROUSEL' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ImageCarouselLineTemplatePayload::class])]
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ButtonsLineTemplatePayload|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CarouselLineTemplatePayload|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ConfirmLineTemplatePayload|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ImageCarouselLineTemplatePayload $template;
}
