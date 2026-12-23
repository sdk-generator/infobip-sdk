<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\LineOaOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class LineOaOutboundImageContent extends DTO
{
    #[Required]
    public LineOaOutboundContentType $type;

    #[Length(min: 0, max: 1000)]
    public string $thumbnailUrl;

    #[Length(min: 0, max: 1000)]
    public string $url;
}
