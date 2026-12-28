<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ApiExceptionApiRequestErrorDetails extends DTO
{
    public string $messageId;

    public string $text;
}
