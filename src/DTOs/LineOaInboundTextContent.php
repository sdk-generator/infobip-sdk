<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LineOaInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class LineOaInboundTextContent extends DTO
{
    #[Required]
    public LineOaInboundContentType $type;

    #[Required, Length(min: 1)]
    public string $replyToken;

    #[Required, Length(min: 1)]
    public string $text;

    #[Required]
    public int $timestamp;
}
