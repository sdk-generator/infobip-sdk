<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CatalogButtonApiDataType;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class RequestContactInfoButtonApiData extends DTO
{
    public CatalogButtonApiDataType $type;

    #[ResponseOnly]
    public string $text;
}
