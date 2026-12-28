<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\SmsMessageRequestOptions;

use \SDKRuntime\Models\DTO;

final class Tracking extends DTO
{
    public string $conversionTrackingName;

    public bool $useConversionTracking;
}
