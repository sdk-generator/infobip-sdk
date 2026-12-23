<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FeedbackErrorsErrors;
use \SDKRuntime\Models\DTO;

final class FeedbackErrors extends DTO
{
    public FeedbackErrorsErrors $errors;
}
