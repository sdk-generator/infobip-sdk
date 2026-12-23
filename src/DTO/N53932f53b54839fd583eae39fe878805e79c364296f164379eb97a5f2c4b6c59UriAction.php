<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ActionType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59UriAction extends DTO
{
    #[Required]
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ActionType $type;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59AltUri $altUri;

    #[Length(min: 0, max: 20)]
    public string $label;

    #[Pattern('http(s)?://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?|^tel:(\\+)?(\\d)+(\\-\\d+)*$|line?://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 0, max: 1000)]
    public string $uri;
}
