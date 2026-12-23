<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class MessageResultAsCc extends DTO
{
    public string $cc;

    public string $messageId;
}
