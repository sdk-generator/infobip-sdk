<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ServiceException2 extends DTO
{
    public string $messageId;

    public string $text;
}
