<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Type18;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class RequestContactInfoButtonApiData extends DTO
{
    public Type18 $type;

    #[ResponseOnly]
    public string $text;
}
