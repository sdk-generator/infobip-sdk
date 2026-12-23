<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundImagemapContentActions;
use \InfobipSDK\Enums\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundContentType;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundImagemapContent extends DTO
{
    #[Required]
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundContentType $type;

    #[Items(min: 1, max: 50)]
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundImagemapContentActions $actions;

    #[Length(min: 0, max: 400)]
    public string $altText;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59BaseSize $baseSize;

    #[Length(min: 0, max: 1000)]
    public string $baseUrl;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59Video $video;
}
