<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LineOaInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class LineOaInboundImageContent extends DTO
{
    #[Required]
    public LineOaInboundContentType $type;

    public LineOaInboundAttachment $moAttachment;

    #[Length(min: 1)]
    public string $replyToken;

    public int $timestamp;
}
