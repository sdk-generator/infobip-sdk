<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ResourceOrderFeedbackErrorArray;
use \SDKRuntime\Models\DTO;

final class RcsSenderResourceOrderFeedbackApiDoc extends DTO
{
    public ResourceOrderFeedbackErrorArray $errors;

    public string $externalRequirementKey;

    public string $requirementKey;
}
