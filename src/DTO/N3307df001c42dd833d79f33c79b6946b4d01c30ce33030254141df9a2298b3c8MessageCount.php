<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, RequestOnly};
use \SDKRuntime\Models\DTO;

final class N3307df001c42dd833d79f33c79b6946b4d01c30ce33030254141df9a2298b3c8MessageCount extends DTO
{
    #[RequestOnly, Format('int32')]
    public int $messageCount;

    #[RequestOnly, Format('int32')]
    public int $pendingMessageCount;
}
