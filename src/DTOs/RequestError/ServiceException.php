<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\RequestError;

use \InfobipSDK\Collections\ValidationErrorArray;
use \SDKRuntime\Models\DTO;

final class ServiceException extends DTO
{
    public ?string $messageId;

    public ?string $text;

    public ?ValidationErrorArray $validationErrors;
}
