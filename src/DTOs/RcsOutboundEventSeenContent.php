<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RcsOutboundEventContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class RcsOutboundEventSeenContent extends DTO
{
    #[Required, Length(min: 1)]
    public string $messageId;

    #[Required]
    public RcsOutboundEventContentType $type;
}
