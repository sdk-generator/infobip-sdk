<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cRichContentFreeFormButtonType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbAppLinkTextAndImageButton extends DTO
{
    #[Required]
    public N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cRichContentFreeFormButtonType $type;

    #[Length(min: 1, max: 14)]
    public string $name;

    #[Length(min: 1, max: 500)]
    public string $schemeAndroid;

    #[Length(min: 1, max: 500)]
    public string $schemeIos;

    #[Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1, max: 500)]
    public string $urlMobile;

    #[Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1, max: 500)]
    public string $urlPc;
}
