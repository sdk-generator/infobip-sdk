<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Type26;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class RequestContactInfoButtonApiData extends DTO
{
    public Type26 $type;

    #[ResponseOnly]
    public string $text;
}
