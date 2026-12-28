<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class MessageResponseSmsMessageResponseDetails extends DTO
{
    public string $destination;

    public SmsMessageResponseDetails $details;

    public string $messageId;

    public MessageStatus $status;
}
