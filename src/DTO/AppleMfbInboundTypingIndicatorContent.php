<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{AppleMfbInboundEventContentType, TypingIndicatorType};
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundTypingIndicatorContent extends DTO
{
    public AppleMfbInboundEventContentType $type;

    public Context2 $context;

    public TypingIndicatorType $typingIndicatorType;
}
