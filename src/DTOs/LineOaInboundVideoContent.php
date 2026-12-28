<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LineOaInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class LineOaInboundVideoContent extends DTO
{
    #[Required]
    public LineOaInboundContentType $type;

    public int $duration;

    #[Required]
    public LineOaInboundAttachment $moAttachment;

    #[Required, Length(min: 1)]
    public string $replyToken;

    #[Required]
    public int $timestamp;
}
