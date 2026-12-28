<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class RcsIsTypingEventContent extends DTO
{
    #[Wire('type')]
    public const string TYPE = 'TYPING_INDICATOR';
}
