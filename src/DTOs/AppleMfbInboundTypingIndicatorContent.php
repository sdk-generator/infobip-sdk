<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{Type17, TypingIndicatorType};
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundTypingIndicatorContent extends DTO
{
    public Type17 $type;

    public Context2 $context;

    public TypingIndicatorType $typingIndicatorType;
}
