<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Format;
use \SDKRuntime\Attributes\{Length, RequestOnly};
use \SDKRuntime\Models\DTO;

final class F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaTextHeaderApiData extends DTO
{
    public Format $format;

    #[RequestOnly, Length(min: 1)]
    public string $example;

    #[Length(min: 1)]
    public string $text;
}
