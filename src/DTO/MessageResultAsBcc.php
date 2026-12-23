<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class MessageResultAsBcc extends DTO
{
    public string $bcc;

    public string $messageId;
}
