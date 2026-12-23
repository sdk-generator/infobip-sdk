<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class OutboundMessageReference extends DTO
{
    public string $bulkId;

    public string $outboundMessageId;

    public string $sendAt;
}
