<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ServiceExceptionValidationErrors;
use \SDKRuntime\Models\DTO;

final class ServiceException extends DTO
{
    public ?string $messageId;

    public ?string $text;

    public ?ServiceExceptionValidationErrors $validationErrors;
}
