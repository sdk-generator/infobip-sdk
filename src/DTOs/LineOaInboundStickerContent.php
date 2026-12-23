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

    public LineOaInboundAttachment $moAttachment;

    #[Length(min: 1)]
    public string $packageId;

    #[Length(min: 1)]
    public string $replyToken;

    #[Length(min: 1)]
    public string $stickerId;

    public string $stickerResourceType;

    public int $timestamp;
}
