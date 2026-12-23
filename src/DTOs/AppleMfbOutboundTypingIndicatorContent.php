<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{AppleMfbOutboundTypingIndicatorContentType, TypingIndicatorType};
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundTypingIndicatorContent extends DTO
{
    public AppleMfbOutboundTypingIndicatorContentType $type;

    public TypingIndicatorType $typingIndicatorType;
}
