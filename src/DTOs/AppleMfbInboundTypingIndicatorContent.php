<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{AppleMfbInboundTypingIndicatorContentType, TypingIndicatorType};
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundTypingIndicatorContent extends DTO
{
    public AppleMfbInboundTypingIndicatorContentType $type;

    public Context2 $context;

    public TypingIndicatorType $typingIndicatorType;
}
