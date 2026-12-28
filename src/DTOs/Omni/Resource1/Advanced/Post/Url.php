<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Omni\Resource1\Advanced\Post;

use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Url extends DTO
{
    #[RequestOnly]
    public string $type;

    #[RequestOnly]
    public string $url;
}
