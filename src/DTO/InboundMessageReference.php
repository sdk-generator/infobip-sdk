<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class InboundMessageReference extends DTO
{
    public string $inboundMessageId;
}
