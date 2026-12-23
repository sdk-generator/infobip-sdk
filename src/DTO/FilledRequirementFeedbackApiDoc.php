<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\FeedbackCode;
use \SDKRuntime\Models\DTO;

final class FilledRequirementFeedbackApiDoc extends DTO
{
    public FeedbackCode $code;

    public string $feedback;

    public string $key;
}
