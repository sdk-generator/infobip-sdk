<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Webhooks\ReceiveMessagesAppleMfbIncomingMessages\Post\Context;
use \InfobipSDK\Enums\TypingIndicatorType;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundTypingIndicatorContent extends DTO
{
    #[Wire('type')]
    public const string TYPE = 'TYPING_INDICATOR';

    #[Required]
    public Context $context;

    #[Required]
    public TypingIndicatorType $typingIndicatorType;
}
