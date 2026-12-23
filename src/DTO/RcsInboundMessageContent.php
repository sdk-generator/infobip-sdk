<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\RcsInboundMessageContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsInboundMessageContent extends DTO
{
    #[Required]
    public RcsInboundMessageContentType $type;
}
