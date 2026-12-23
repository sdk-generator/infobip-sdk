<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{APIError404Resources, APIError404Violations};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class APIError404 extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public string $description;

    #[Required]
    public string $errorCode;

    #[Required]
    public APIError404Resources $resources;

    #[Required]
    public APIError404Violations $violations;
}
