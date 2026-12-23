<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ApiRequestError4;

use \SDKRuntime\Models\DTO;

final class ServiceException extends DTO
{
    public string $messageId;

    public string $text;
}
