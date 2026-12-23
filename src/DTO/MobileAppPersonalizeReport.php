<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MobileAppPersonalizeReport extends DTO
{
    #[Required]
    public string $timestamp;

    #[Required]
    public string $type;

    public EventPayloadMobileAppRawPayload $payload;
}
