<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Format;
use \SDKRuntime\Attributes\{Pattern, RequestOnly};
use \SDKRuntime\Models\DTO;

final class DocumentHeaderApiData extends DTO
{
    public Format $format;

    #[RequestOnly, Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?')]
    public string $example;
}
