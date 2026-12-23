<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{APIError400Resources, APIError400Violations};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class APIError400 extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public string $description;

    #[Required]
    public string $errorCode;

    public APIError400Resources $resources;

    #[Required]
    public APIError400Violations $violations;
}
