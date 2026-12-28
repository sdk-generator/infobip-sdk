<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{RichContentFreeFormButtonTarget, RichContentFreeFormButtonType};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class RichContentFreeFormUrlButton extends DTO
{
    public RichContentFreeFormButtonType $type;

    #[Required, Length(min: 1, max: 8)]
    public string $name;

    public RichContentFreeFormButtonTarget $target;

    #[Required, Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1, max: 500)]
    public string $urlMobile;

    #[Length(min: 1, max: 500)]
    public string $urlPc;
}
