<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ZaloInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ZaloInboundResponseButtonContent extends DTO
{
    public ZaloInboundContentType $type;

    #[Required, Length(min: 1)]
    public string $buttonText;

    #[Required, Length(min: 1)]
    public string $buttonType;

    #[Required, Length(min: 1)]
    public string $eventName;

    #[Required]
    public string $submitTime;

    #[Required, Length(min: 1)]
    public string $trackingId;
}
