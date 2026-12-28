<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SendRequest extends DTO
{
    public string $bulkId;

    #[Required]
    public RinglessVoicemailMessage $message;
}
