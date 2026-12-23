<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\CallsMessageContentType;
use \SDKRuntime\Models\DTO;

final class CallsHangUpMessageContent extends DTO
{
    public CallsMessageContentType $type;
}
