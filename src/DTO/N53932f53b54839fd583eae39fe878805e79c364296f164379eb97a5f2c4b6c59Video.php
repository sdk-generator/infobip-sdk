<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59Video extends DTO
{
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59Area $area;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ExternalLink $externalLink;

    #[Length(min: 0, max: 1000)]
    public string $originalContentUrl;

    #[Length(min: 0, max: 1000)]
    public string $previewImageUrl;
}
