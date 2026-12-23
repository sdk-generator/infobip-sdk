<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class RinglessVoicemailDestination extends DTO
{
    public string $messageId;

    #[Required, Pattern('\\+?[1-9]\\d{7,14}'), Length(min: 1)]
    public string $to;
}
