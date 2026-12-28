<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ApiErrorViolation extends DTO
{
    public string $property;

    public string $violation;
}
