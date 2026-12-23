<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class MessageResponseMessageResponseDetails12 extends DTO
{
    public string $destination;

    public stdClass $details;

    public string $messageId;

    public MessageStatus $status;
}
