<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{ValidationBadResponseSkippableViolations, ValidationBadResponseViolations};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ValidationBadResponse extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public string $description;

    public ValidationBadResponseSkippableViolations $skippableViolations;

    #[Required]
    public ValidationBadResponseViolations $violations;
}
