<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Type16;
use \SDKRuntime\Attributes\{Length, Pattern, RequestOnly, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaCopyCodeDefaultButtonApiData extends DTO
{
    public Type16 $type;

    #[RequestOnly, Pattern('^[a-z0-9]*$'), Length(min: 1, max: 20)]
    public string $example;

    #[ResponseOnly]
    public string $text;
}
