<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessageResultAsCc extends DTO
{
    #[Required]
    public Status $status;

    public string $cc;

    public string $messageId;
}
