<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ActionAfterSubmissionType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ActionAfterSubmission extends DTO
{
    #[Required]
    public ActionAfterSubmissionType $type;

    #[Required]
    public string $value;
}
