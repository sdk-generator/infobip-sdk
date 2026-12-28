<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Omni\Resource1\Advanced\Post\Status;
use \SDKRuntime\Models\DTO;

final class OmniResponseDetails extends DTO
{
    public string $messageId;

    public Status $status;

    public To $to;
}
