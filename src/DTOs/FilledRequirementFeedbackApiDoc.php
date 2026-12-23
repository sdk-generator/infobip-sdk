<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\FeedbackCode;
use \SDKRuntime\Models\DTO;

final class FilledRequirementFeedbackApiDoc extends DTO
{
    public FeedbackCode $code;

    public string $feedback;

    public string $key;
}
