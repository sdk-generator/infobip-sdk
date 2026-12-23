<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\AlphaWebhookFeedbackApiDocErrors;
use \SDKRuntime\Models\DTO;

final class AlphaWebhookFeedbackApiDoc extends DTO
{
    public AlphaWebhookFeedbackApiDocErrors $errors;

    public string $requirementKey;
}
