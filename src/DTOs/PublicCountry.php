<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PublicCountry extends DTO
{
    public string $code;

    public string $name;
}
