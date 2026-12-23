<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ZaloInboundContentType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class ZaloInboundStickerContent extends DTO
{
    public ZaloInboundContentType $type;

    #[Length(min: 1)]
    public string $id;

    #[Length(min: 1)]
    public string $url;
}
