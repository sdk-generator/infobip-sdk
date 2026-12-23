<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{RichContentFreeFormButtonTarget, RichContentFreeFormButtonType};
use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class TextAndImageFreeFormUrlButton extends DTO
{
    public RichContentFreeFormButtonType $type;

    #[Length(min: 1, max: 14)]
    public string $name;

    public RichContentFreeFormButtonTarget $target;

    #[Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1, max: 500)]
    public string $urlMobile;

    #[Length(min: 1, max: 500)]
    public string $urlPc;
}
