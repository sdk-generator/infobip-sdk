<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ActionType3;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class UriAction2 extends DTO
{
    #[Required]
    public ActionType3 $type;

    public AltUri2 $altUri;

    #[Length(min: 0, max: 20)]
    public string $label;

    #[Pattern('http(s)?://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?|^tel:(\\+)?(\\d)+(\\-\\d+)*$|line?://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 0, max: 1000)]
    public string $uri;
}
