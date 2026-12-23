<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\CallsInboundMessageContentType;
use \SDKRuntime\Models\DTO;

final class CallsStartCallInboundMessageContent extends DTO
{
    public CallsInboundMessageContentType $type;
}
