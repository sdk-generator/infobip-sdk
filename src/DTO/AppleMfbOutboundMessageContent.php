<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\AppleMfbOutboundMessageContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundMessageContent extends DTO
{
    #[Required]
    public AppleMfbOutboundMessageContentType $type;
}
