<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LineOaOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class LineOaOutboundStickerContent extends DTO
{
    #[Required]
    public LineOaOutboundContentType $type;

    #[Length(min: 1)]
    public string $packageId;

    #[Length(min: 1)]
    public string $stickerId;
}
