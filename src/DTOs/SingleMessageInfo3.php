<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class SingleMessageInfo3 extends DTO
{
    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public SingleMessageStatus4 $status;

    public string $to;
}
