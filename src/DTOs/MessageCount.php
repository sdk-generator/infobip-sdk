<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, RequestOnly};
use \SDKRuntime\Models\DTO;

final class MessageCount extends DTO
{
    #[RequestOnly, Format('int32')]
    public int $messageCount;

    #[RequestOnly, Format('int32')]
    public int $pendingMessageCount;
}
