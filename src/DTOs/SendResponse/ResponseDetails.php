<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\SendResponse;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseDetails extends DTO
{
    #[Required]
    public string $messageId;

    #[Required]
    public SingleMessageStatus $status;

    #[Required]
    public string $to;
}
