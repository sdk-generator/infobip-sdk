<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class MessageResultAsTo extends DTO
{
    public string $messageId;

    public string $to;
}
