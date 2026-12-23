<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsSenderResourceOrderFeedbackApiDocErrors;
use \SDKRuntime\Models\DTO;

final class RcsSenderResourceOrderFeedbackApiDoc extends DTO
{
    public RcsSenderResourceOrderFeedbackApiDocErrors $errors;

    public string $externalRequirementKey;

    public string $requirementKey;
}
