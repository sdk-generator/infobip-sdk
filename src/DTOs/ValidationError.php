<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ValidationError extends DTO
{
    public ?string $error;

    public ?string $fieldName;
}
