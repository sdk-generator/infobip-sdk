<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\UrlType;
use \SDKRuntime\Models\DTO;

final class UrlContent extends DTO
{
    public UrlType $type;

    public string $url;
}
