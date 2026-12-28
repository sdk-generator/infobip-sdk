<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CallsInboundMessageContentType;
use \SDKRuntime\Models\DTO;

final class CallsDtmfInboundMessageContent extends DTO
{
    public CallsInboundMessageContentType $type;

    public string $text;

    public bool $timeout;
}
