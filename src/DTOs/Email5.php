<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Email5 extends DTO
{
    #[RequestOnly]
    public string $email;

    #[RequestOnly]
    public string $type;
}
