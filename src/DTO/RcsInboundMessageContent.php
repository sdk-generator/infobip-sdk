<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\RcsInboundContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsInboundMessageContent extends DTO
{
    #[Required]
    public RcsInboundContentType $type;
}
