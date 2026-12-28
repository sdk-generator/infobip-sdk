<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ApiErrorViolationArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ValidationBadResponse extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public string $description;

    public ApiErrorViolationArray $skippableViolations;

    #[Required]
    public ApiErrorViolationArray $violations;
}
