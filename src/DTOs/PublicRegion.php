<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PublicRegion extends DTO
{
    public string $code;

    public string $countryCode;

    public string $name;
}
