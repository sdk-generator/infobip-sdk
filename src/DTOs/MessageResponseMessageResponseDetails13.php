<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class MessageResponseMessageResponseDetails13 extends DTO
{
    public string $destination;

    public stdClass $details;

    public string $messageId;

    public MessageStatus $status;
}
