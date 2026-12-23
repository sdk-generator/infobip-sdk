<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MultiProductButtonApiDataType;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class MultiProductButtonApiData extends DTO
{
    public MultiProductButtonApiDataType $type;

    #[ResponseOnly]
    public string $text;
}
