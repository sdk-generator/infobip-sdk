<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Type5;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Email extends DTO
{
    #[RequestOnly]
    public string $email;

    #[RequestOnly]
    public Type5 $type;
}
