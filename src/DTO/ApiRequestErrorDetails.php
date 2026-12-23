<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\ApiRequestErrorDetailsValidationErrors;
use \SDKRuntime\Models\DTO;

final class ApiRequestErrorDetails extends DTO
{
    public string $messageId;

    public string $text;

    public ApiRequestErrorDetailsValidationErrors $validationErrors;
}
