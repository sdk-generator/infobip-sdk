<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Tts\Resource3\Advanced\Post;

use \SDKRuntime\Models\DTO;

final class ResponseDetails extends DTO
{
    public string $messageId;

    public SingleMessageStatus $status;

    public string $to;
}
