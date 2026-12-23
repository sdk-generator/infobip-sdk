<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Url2 extends DTO
{
    #[RequestOnly]
    public string $type;

    #[RequestOnly]
    public string $url;
}
