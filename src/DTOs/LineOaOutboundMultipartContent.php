<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LineOaOutboundMultipartContent\Parts;
use \InfobipSDK\Enums\LineOaOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class LineOaOutboundMultipartContent extends DTO
{
    #[Required]
    public LineOaOutboundContentType $type;

    #[Length(min: 1, max: 5)]
    public Parts $parts;
}
