<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\WhatsAppSenderRegistrationStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class WhatsAppSenderRegistrationResponse extends DTO
{
    #[Required]
    public WhatsAppSenderRegistrationStatus $status;
}
