<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ResourceOrderFeedbackErrorArray;
use \SDKRuntime\Models\DTO;

final class AlphaWebhookFeedbackApiDoc extends DTO
{
    public ResourceOrderFeedbackErrorArray $errors;

    public string $requirementKey;
}
