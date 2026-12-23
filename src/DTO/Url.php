<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\AddressType;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Url extends DTO
{
    #[RequestOnly]
    public AddressType $type;

    #[RequestOnly]
    public string $url;
}
