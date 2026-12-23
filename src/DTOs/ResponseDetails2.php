<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseDetails2 extends DTO
{
    #[Required]
    public string $messageId;

    #[Required]
    public SingleMessageStatus3 $status;

    #[Required]
    public string $to;
}
