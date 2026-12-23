<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\AlphaResourceOrderFeedbackApiDocErrors;
use \SDKRuntime\Models\DTO;

final class AlphaResourceOrderFeedbackApiDoc extends DTO
{
    public AlphaResourceOrderFeedbackApiDocErrors $errors;

    public string $requirementKey;
}
