<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class MessageResultAsBcc extends DTO
{
    public string $bcc;

    public string $messageId;
}
