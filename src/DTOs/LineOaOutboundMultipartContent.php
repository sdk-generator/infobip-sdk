<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LineOaOutboundMultipartContentParts;
use \InfobipSDK\Enums\LineOaOutboundContentType;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class LineOaOutboundMultipartContent extends DTO
{
    #[Required]
    public LineOaOutboundContentType $type;

    #[Items(min: 1, max: 5)]
    public LineOaOutboundMultipartContentParts $parts;
}
