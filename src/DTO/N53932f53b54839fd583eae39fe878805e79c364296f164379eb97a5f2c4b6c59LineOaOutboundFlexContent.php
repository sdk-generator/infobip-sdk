<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundContentType;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundFlexContent extends DTO
{
    #[Required]
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundContentType $type;

    #[Length(min: 0, max: 400)]
    public string $altText;

    #[Discriminator('type', ['BUBBLE' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59BubbleContainer::class, 'CAROUSEL' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CarouselContainer::class])]
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59BubbleContainer|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CarouselContainer $contents;
}
