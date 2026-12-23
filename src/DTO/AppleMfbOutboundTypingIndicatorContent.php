<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{AppleMfbInboundEventContentType, TypingIndicatorType};
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundTypingIndicatorContent extends DTO
{
    public AppleMfbInboundEventContentType $type;

    public TypingIndicatorType $typingIndicatorType;
}
