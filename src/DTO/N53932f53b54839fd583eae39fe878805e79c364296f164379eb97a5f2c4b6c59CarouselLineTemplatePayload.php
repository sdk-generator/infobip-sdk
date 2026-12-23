<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CarouselLineTemplatePayloadColumns;
use \InfobipSDK\Enums\{
    N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59AspectRatio,
    N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ImageSize,
    N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineTemplatePayloadType
};
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CarouselLineTemplatePayload extends DTO
{
    #[Required]
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineTemplatePayloadType $type;

    #[Items(min: 1, max: 10)]
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CarouselLineTemplatePayloadColumns $columns;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59AspectRatio $imageAspectRatio;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ImageSize $imageSize;
}
