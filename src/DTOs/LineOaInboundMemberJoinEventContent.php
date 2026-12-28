<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\LineOaInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class LineOaInboundMemberJoinEventContent extends DTO
{
    #[Required]
    public LineOaInboundContentType $type;

    #[Required, Length(min: 1)]
    public Strings $members;

    #[Required, Length(min: 1)]
    public string $replyToken;

    #[Required]
    public int $timestamp;
}
