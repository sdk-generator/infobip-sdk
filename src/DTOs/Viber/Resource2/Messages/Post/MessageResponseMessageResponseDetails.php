<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Viber\Resource2\Messages\Post;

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
