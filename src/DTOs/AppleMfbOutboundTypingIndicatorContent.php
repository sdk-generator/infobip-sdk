<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\TypingIndicatorType;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundTypingIndicatorContent extends DTO
{
    #[Wire('type')]
    public const string TYPE = 'TYPING_INDICATOR';

    #[Required]
    public TypingIndicatorType $typingIndicatorType;
}
