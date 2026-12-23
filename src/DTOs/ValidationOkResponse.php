<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ValidationOkResponseSkippableViolations;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ValidationOkResponse extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public string $description;

    public ValidationOkResponseSkippableViolations $skippableViolations;
}
