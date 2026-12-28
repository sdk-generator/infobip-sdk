<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LineOaInboundContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class LineOaInboundLeaveEventContent extends DTO
{
    #[Required]
    public LineOaInboundContentType $type;

    #[Required]
    public int $timestamp;
}
