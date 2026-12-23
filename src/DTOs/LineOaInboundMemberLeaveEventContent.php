<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\LineOaInboundContentType;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class LineOaInboundMemberLeaveEventContent extends DTO
{
    #[Required]
    public LineOaInboundContentType $type;

    #[Items(min: 1)]
    public Strings $members;

    public int $timestamp;
}
