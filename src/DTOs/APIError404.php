<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{APIErrorResourcesArray, APIErrorViolationsArray};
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
    public APIErrorResourcesArray $resources;

    #[Required]
    public APIErrorViolationsArray $violations;
}
