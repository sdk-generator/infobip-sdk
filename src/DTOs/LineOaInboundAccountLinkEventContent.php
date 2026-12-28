<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LineOaInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class LineOaInboundAccountLinkEventContent extends DTO
{
    #[Required]
    public LineOaInboundContentType $type;

    #[Required, Length(min: 1)]
    public string $nonce;

    #[Required, Length(min: 1)]
    public string $replyToken;

    #[Required, Length(min: 1)]
    public string $result;

    #[Required]
    public int $timestamp;
}
