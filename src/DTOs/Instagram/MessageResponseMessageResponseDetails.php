<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Instagram;

use \stdClass;
use \InfobipSDK\DTOs\MessageStatus;
use \SDKRuntime\Models\DTO;

final class MessageResponseMessageResponseDetails extends DTO
{
    public string $destination;

    public stdClass $details;

    public string $messageId;

    public MessageStatus $status;
}
