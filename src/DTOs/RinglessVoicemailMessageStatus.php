<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RinglessVoicemailMessageStatus extends DTO
{
    #[Required]
    public string $messageId;

    #[Required]
    public MessageStatus $status;

    #[Required]
    public string $to;
}
