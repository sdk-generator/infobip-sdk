<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\SimpleAppleMessagesForBusinessEvents;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FormatAwareAppleMessagesForBusinessEvents extends DTO
{
    #[Required]
    public SimpleAppleMessagesForBusinessEvents $event;

    #[Required]
    public string $format;
}
