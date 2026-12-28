<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LineOaInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class LineOaInboundBeaconEventContent extends DTO
{
    #[Required]
    public LineOaInboundContentType $type;

    public string $dm;

    #[Required, Length(min: 1)]
    public string $hwid;

    #[Required, Length(min: 1)]
    public string $replyToken;

    #[Required]
    public int $timestamp;
}
