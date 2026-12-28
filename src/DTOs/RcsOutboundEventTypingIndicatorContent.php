<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RcsOutboundEventContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsOutboundEventTypingIndicatorContent extends DTO
{
    #[Required]
    public RcsOutboundEventContentType $type;
}
