<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ImageHeaderApiDataFormat;
use \SDKRuntime\Attributes\{Pattern, RequestOnly};
use \SDKRuntime\Models\DTO;

final class ImageHeaderApiData extends DTO
{
    public ImageHeaderApiDataFormat $format;

    #[RequestOnly, Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?')]
    public string $example;
}
