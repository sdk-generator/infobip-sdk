<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ItemListElement extends DTO
{
    public string $schemeAndroid;

    public string $schemeIOS;

    #[Required]
    public string $title;

    #[Required, Pattern(''), Length(min: 0, max: 250)]
    public string $url;

    #[Required, Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1)]
    public string $urlMobile;

    public string $urlPC;
}
