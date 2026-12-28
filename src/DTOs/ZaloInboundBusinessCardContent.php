<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ZaloInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ZaloInboundBusinessCardContent extends DTO
{
    public ZaloInboundContentType $type;

    public string $avatar;

    #[Required, Length(min: 1)]
    public string $name;

    public string $qrCodeUrl;
}
