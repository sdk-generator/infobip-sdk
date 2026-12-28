<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Omni\Resource1\Advanced\Post;

use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Email extends DTO
{
    #[RequestOnly]
    public string $email;

    #[RequestOnly]
    public string $type;
}
