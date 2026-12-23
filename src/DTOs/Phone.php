<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Type7;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Phone extends DTO
{
    #[RequestOnly]
    public string $phone;

    #[RequestOnly]
    public Type7 $type;

    #[RequestOnly]
    public string $waId;
}
