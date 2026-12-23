<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OmniResponseDetails extends DTO
{
    public string $messageId;

    public Status7 $status;

    public To $to;
}
