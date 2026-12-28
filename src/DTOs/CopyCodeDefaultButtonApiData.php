<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CatalogButtonApiDataType;
use \SDKRuntime\Attributes\{Length, Pattern, RequestOnly, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class CopyCodeDefaultButtonApiData extends DTO
{
    public CatalogButtonApiDataType $type;

    #[RequestOnly, Pattern('^[a-z0-9]*$'), Length(min: 1, max: 20)]
    public string $example;

    #[ResponseOnly]
    public string $text;
}
