<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\AddressType;
use \SDKRuntime\Models\DTO;

final class UrlContent extends DTO
{
    public AddressType $type;

    public string $url;
}
