<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class InteractiveVoiceButtonContent extends DTO
{
    public InteractiveVoiceButtonMessageActionWhatsAppContent $action;

    #[Required]
    public InteractiveBodyWhatsAppContent $body;
}
