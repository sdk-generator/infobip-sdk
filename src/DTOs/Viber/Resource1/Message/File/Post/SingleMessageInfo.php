<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Viber\Resource1\Message\File\Post;

use \InfobipSDK\DTOs\SingleMessageStatus;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class SingleMessageInfo extends DTO
{
    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public SingleMessageStatus $status;

    public string $to;
}
