<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\LineOa\Resource1\Logs\Get;

use \InfobipSDK\Enums\LineOa\Resource1\Logs\Get\ActionType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class UriAction extends DTO
{
    #[Required]
    public ActionType $type;

    public AltUri $altUri;

    #[Required, Length(min: 0, max: 20)]
    public string $label;

    #[Required, Pattern('http(s)?://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?|^tel:(\\+)?(\\d)+(\\-\\d+)*$|line?://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 0, max: 1000)]
    public string $uri;
}
