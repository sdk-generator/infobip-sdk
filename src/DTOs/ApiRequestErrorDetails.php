<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ApiRequestErrorDetails\ValidationErrors;
use \SDKRuntime\Models\DTO;

final class ApiRequestErrorDetails extends DTO
{
    public string $messageId;

    public string $text;

    public ValidationErrors $validationErrors;
}
