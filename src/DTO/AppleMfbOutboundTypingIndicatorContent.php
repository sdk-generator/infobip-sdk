<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{Type17, TypingIndicatorType};
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundTypingIndicatorContent extends DTO
{
    public Type17 $type;

    public TypingIndicatorType $typingIndicatorType;
}
