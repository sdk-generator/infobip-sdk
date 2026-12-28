<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RichContentFreeFormButtonType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class RichContentFreeFormAppLinkButton extends DTO
{
    public RichContentFreeFormButtonType $type;

    #[Required, Length(min: 1, max: 8)]
    public string $name;

    #[Length(min: 1, max: 500)]
    public string $schemeAndroid;

    #[Length(min: 1, max: 500)]
    public string $schemeIos;

    #[Length(min: 1, max: 500)]
    public string $urlMobile;

    #[Length(min: 1, max: 500)]
    public string $urlPc;
}
