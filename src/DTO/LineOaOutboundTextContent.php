<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\LineOaOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class LineOaOutboundTextContent extends DTO
{
    #[Required]
    public LineOaOutboundContentType $type;

    #[Length(min: 0, max: 5000)]
    public string $text;
}
