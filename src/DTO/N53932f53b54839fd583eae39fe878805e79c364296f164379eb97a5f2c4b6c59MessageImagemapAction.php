<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ImagemapActionType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59MessageImagemapAction extends DTO
{
    #[Required]
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ImagemapActionType $type;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59Area $area;

    #[Length(min: 0, max: 400)]
    public string $text;
}
