<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LineOaInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class LineOaInboundStickerContent extends DTO
{
    #[Required]
    public LineOaInboundContentType $type;

    #[Required]
    public LineOaInboundAttachment $moAttachment;

    #[Required, Length(min: 1)]
    public string $packageId;

    #[Required, Length(min: 1)]
    public string $replyToken;

    #[Required, Length(min: 1)]
    public string $stickerId;

    public string $stickerResourceType;

    #[Required]
    public int $timestamp;
}
