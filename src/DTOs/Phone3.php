<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Phone3 extends DTO
{
    #[RequestOnly]
    public string $phone;

    #[RequestOnly]
    public string $type;

    #[RequestOnly]
    public string $waId;
}
