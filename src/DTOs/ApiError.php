<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{ApiErrorResources, ApiErrorViolations};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ApiError extends DTO
{
    #[Required, Length(min: 1)]
    public string $action;

    #[Required, Length(min: 1)]
    public string $description;

    #[Required, Length(min: 1)]
    public string $errorCode;

    #[Required]
    public ApiErrorResources $resources;

    #[Required]
    public ApiErrorViolations $violations;
}
