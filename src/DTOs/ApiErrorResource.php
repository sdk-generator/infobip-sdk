<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ApiErrorResource extends DTO
{
    public string $name;

    public string $url;
}
