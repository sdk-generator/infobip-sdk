<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\RcsWebhookFeedbackApiDocErrors;
use \SDKRuntime\Models\DTO;

final class RcsWebhookFeedbackApiDoc extends DTO
{
    public RcsWebhookFeedbackApiDocErrors $errors;

    public string $externalRequirementKey;

    public string $requirementKey;
}
