<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RequestContactInfoButtonApiDataType;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class RequestContactInfoButtonApiData extends DTO
{
    public RequestContactInfoButtonApiDataType $type;

    #[ResponseOnly]
    public string $text;
}
