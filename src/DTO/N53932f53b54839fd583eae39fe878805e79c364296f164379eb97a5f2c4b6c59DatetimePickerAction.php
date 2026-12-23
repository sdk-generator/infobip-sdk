<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ActionType,
    N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59DatetimePickerMode
};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59DatetimePickerAction extends DTO
{
    #[Required]
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ActionType $type;

    #[Length(min: 0, max: 300)]
    public string $data;

    public string $initial;

    #[Length(min: 0, max: 20)]
    public string $label;

    public string $max;

    public string $min;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59DatetimePickerMode $mode;
}
