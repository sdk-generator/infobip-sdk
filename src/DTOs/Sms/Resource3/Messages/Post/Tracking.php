<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Sms\Resource3\Messages\Post;

use \SDKRuntime\Models\DTO;

final class Tracking extends DTO
{
    public string $conversionTrackingName;

    public bool $useConversionTracking;
}
