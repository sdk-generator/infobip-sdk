<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62SingleMessageInfo extends DTO
{
    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62SingleMessageStatus $status;

    public string $to;
}
