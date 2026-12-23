<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Type5;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Url extends DTO
{
    #[RequestOnly]
    public Type5 $type;

    #[RequestOnly]
    public string $url;
}
