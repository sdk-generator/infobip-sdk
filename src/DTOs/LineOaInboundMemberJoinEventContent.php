<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\LineOaInboundContentType;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class LineOaInboundMemberJoinEventContent extends DTO
{
    #[Required]
    public LineOaInboundContentType $type;

    #[Items(min: 1)]
    public Strings $members;

    #[Length(min: 1)]
    public string $replyToken;

    public int $timestamp;
}
