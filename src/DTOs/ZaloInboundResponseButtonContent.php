<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ZaloInboundContentType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class ZaloInboundResponseButtonContent extends DTO
{
    public ZaloInboundContentType $type;

    #[Length(min: 1)]
    public string $buttonText;

    #[Length(min: 1)]
    public string $buttonType;

    #[Length(min: 1)]
    public string $eventName;

    public string $submitTime;

    #[Length(min: 1)]
    public string $trackingId;
}
