<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class APIErrorViolations extends DTO
{
    #[Required]
    public string $property;

    #[Required]
    public string $violation;
}
