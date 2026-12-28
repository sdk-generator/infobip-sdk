<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessageResultAsBcc extends DTO
{
    #[Required]
    public Status $status;

    public string $bcc;

    public string $messageId;
}
