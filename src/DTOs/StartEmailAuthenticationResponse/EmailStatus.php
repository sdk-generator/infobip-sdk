<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\StartEmailAuthenticationResponse;

use \SDKRuntime\Models\DTO;

final class EmailStatus extends DTO
{
    public string $description;

    public string $name;
}
