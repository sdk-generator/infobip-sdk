<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ViberInboundMessageContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ViberInboundTextContent extends DTO
{
    #[Required, Length(min: 1)]
    public string $text;

    public string $trackingData;

    #[Required]
    public ViberInboundMessageContentType $type;
}
