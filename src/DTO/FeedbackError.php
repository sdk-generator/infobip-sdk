<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\ResourceOrderType;
use \SDKRuntime\Models\DTO;

final class FeedbackError extends DTO
{
    public string $countryCode;

    public string $details;

    public string $key;

    public string $reason;

    public ResourceOrderType $resourceRequestType;
}
