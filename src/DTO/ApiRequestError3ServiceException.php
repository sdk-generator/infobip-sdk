<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ApiRequestError3ServiceException extends DTO
{
    public string $messageId;

    public string $text;
}
