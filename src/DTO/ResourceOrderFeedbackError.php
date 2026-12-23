<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ResourceOrderFeedbackError extends DTO
{
    public string $details;

    public string $key;

    public string $reason;
}
